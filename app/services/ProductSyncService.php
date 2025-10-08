<?php
namespace App\Services;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

use Illuminate\Support\Str;

class ProductSyncService
{
    protected string $endpoint = 'https://medhant.devaito.com/api/fetch-all-products';

    /**
     * Charge tous les produits depuis l’API externe et les importe.
     */
    public function importAll(): int
    {
        $response = Http::get($this->endpoint);
        $data = $response->json('products', []);

        $count = 0;
        foreach ($data as $item) {
            // Upsert produit
            $product = Product::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name'            => $item['name'],
                    'description'     => $item['description'] ?? null,
                    'image'           => $item['image'],
                    'price'           => (float) $item['price'],
                    'currency'        => $item['devise'],
                    'url'             => $item['url'],
                    'discount_type'   => $item['discount_type'],
                    'discount_amount' => $item['discount_amount'] ?? 0,
                    'brand_name'      => $item['brand_name'] ?? null,
                    'brand_logo'      => $item['brand_logo'] ?? null,
                    'stock'           => $item['stock'] ?? 0,
                    'is_active'       => true,
                ]
            );

            // Sync catégories
            $categoryIds = [];
            foreach ($item['categories'] as $cat) {
                $category = Category::firstOrCreate(
                    ['slug' => Str::slug($cat['name'])],
                    ['name' => $cat['name']]
                );
                $categoryIds[] = $category->id;
            }
            $product->categories()->sync($categoryIds);

            $count++;
        }

        return $count;
    }
}
