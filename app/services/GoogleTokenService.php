<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Psr\Cache\InvalidArgumentException;

class GoogleTokenService
{
    private Client $client;

    public function __construct()
    {
        $this->client = new Client(['timeout' => 30]);
    }

    /**
     * Retourne un token d’accès Google valide, stocké en cache.
     *
     * @return string
     * @throws GuzzleException|InvalidArgumentException
     */
    public function getValidAccessToken(): string
    {
        return Cache::remember('google_access_token', 3500, function () {
            return $this->refreshAccessToken();
        });
    }

    /**
     * Rafraîchit le token d’accès via l’API OAuth2 de Google.
     *
     * @return string
     * @throws GuzzleException
     */
    private function refreshAccessToken(): string
    {
        try {
            $response = $this->client->post('https://oauth2.googleapis.com/token', [
                'form_params' => [
                    'client_id'     => config('services.google_merchant.client_id'),
                    'client_secret' => config('services.google_merchant.client_secret'),
                    'refresh_token' => config('services.google_merchant.refresh_token'),
                    'grant_type'    => 'refresh_token',
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            if (empty($data['access_token'])) {
                throw new \RuntimeException('Google response missing access_token');
            }

            // Mettre en cache selon l'expiration réelle
            try {
                Cache::put(
                    'google_access_token',
                    $data['access_token'],
                    now()->addSeconds($data['expires_in'] - 60)
                );
            } catch (InvalidArgumentException $e) {
                Log::warning('Cache put failed for google_access_token', ['error' => $e->getMessage()]);
            }

            Log::info('Google access token refreshed successfully');

            return $data['access_token'];

        } catch (GuzzleException $e) {
            Log::error('Failed to refresh Google token', [
                'message'  => $e->getMessage(),
                'response' => method_exists($e, 'getResponse') ? (string)$e->getResponse()->getBody() : null,
            ]);
            throw $e;
        }
    }
}
