<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\Product;

class ShopifyController extends Controller
{
    /**
     * Sync all products (simple synchronous implementation).
     * For many products use jobs/queues and rate limiting.
     */
    public function syncProducts()
    {
        $products = Product::all();

        foreach ($products as $product) {
            // ensure we have an SKU
            if (empty($product->sku)) {
                $product->sku = $this->generateSku($product);
                $product->save();
            }

            $this->syncSingleProduct($product);

            // small sleep to avoid trivial rate-limit bursts (adjust for production)
            usleep(500000); // 0.5s
        }

        return response()->json(['status' => 'Products synced successfully']);
    }

    /**
     * Sync a single product: create on Shopify or update if shopify_product_id exists
     */
public function syncSingleProduct(Product $product, $shopifyImages = [])
{
      $payload = [
        'product' => [
            'title' => $product->name,
            'body_html' => $product->description ?? '',
            'vendor' => $product->vendor ?? 'Default Vendor',
            'product_type' => $product->category,
            'tags' => $product->subcategory ?? '',
            'variants' => [[
                'price' => (string) $product->price,
                'sku' => $product->sku ?? $this->generateSku($product),
                'inventory_quantity' => $product->inventory_quantity ?? 0,
            ]],
            'images' => $shopifyImages, // ✅ Attach images here
        ],
    ];

    $domain = env('SHOPIFY_DOMAIN');
    $token = env('SHOPIFY_ADMIN_TOKEN');

    try {
        if ($product->shopify_product_id) {
            $url = "https://{$domain}/admin/api/2025-07/products/{$product->shopify_product_id}.json";
            $response = Http::withHeaders([
                'X-Shopify-Access-Token' => $token,
                'Content-Type' => 'application/json',
            ])->put($url, $payload);
        } else {
            $url = "https://{$domain}/admin/api/2025-07/products.json";
            $response = Http::withHeaders([
                'X-Shopify-Access-Token' => $token,
                'Content-Type' => 'application/json',
            ])->post($url, $payload);

            if ($response->successful()) {
                $resp = $response->json();
                $shopifyId = data_get($resp, 'product.id');
                if ($shopifyId) {
                    $product->shopify_product_id = $shopifyId;
                    $product->save();
                }
            }
        }

        if ($response->failed()) {
            Log::error('Shopify Sync Error', [
                'product_id' => $product->id,
                'response' => $response->body(),
            ]);
        }

        return $response->json();
    } catch (\Exception $e) {
        Log::error('Shopify Sync Exception', [
            'product_id' => $product->id,
            'message' => $e->getMessage()
        ]);

        return response()->json(['error' => 'Exception during Shopify sync'], 500);
    }
}

    /**
     * Small SKU generator: uses short slug + DB id
     */
    protected function generateSku(Product $product)
    {
        // safe slug of the name, max 8 chars
        $slug = strtoupper(Str::slug(substr($product->name ?? 'item', 0, 12), ''));
        $slug = preg_replace('/[^A-Z0-9]/', '', $slug);
        $idPart = $product->id ?? time();
        return $slug . '-' . $idPart;
    }
}
