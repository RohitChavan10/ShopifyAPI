<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
           return response()->json(
        Product::where('user_id', $request->user()->id)->get()
    );
    }

public function store(Request $request)
{
    $data = $request->validate([
        'name' => 'required|string|max:100',
        'price' => 'required|numeric',
        'image' => 'nullable|image|max:2048',
        'description' => 'nullable|string',
        'sku' => 'nullable|string|max:50',
        'category' => 'nullable|string|max:255',
        'subcategory' => 'nullable|string|max:255',
    ]);

    $data['user_id'] = $request->user()->id;

    $shopifyImages = [];

    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $imageData = base64_encode(file_get_contents($file->getRealPath()));
        $imageName = $file->getClientOriginalName();

        $shopifyImages = [
            [
                'attachment' => $imageData,
                'filename' => $imageName,
            ]
        ];

        // Save file locally and store URL
        $data['image_url'] = '/storage/' . $file->store('products', 'public');
    }

    $product = Product::create($data);

    // Sync to Shopify
    app(\App\Http\Controllers\ShopifyController::class)
        ->syncSingleProduct($product, $shopifyImages);

    // Refresh product to include stored image_url
    $product->refresh();

    return response()->json([
        'message' => 'Product created successfully',
        'product' => $product
    ], 201);
}


    public function show(Product $product) { }

    public function update(Request $request, Product $product)
    {
        $this->authorize('update', $product); // optional

        $data = $request->validate([
            'name' => 'sometimes|required|string|max:100',
            'price' => 'sometimes|required|numeric',
            'image_url' => 'nullable|url',
            'description' => 'nullable|string',
            'sku' => 'nullable|string|max:50',
             'category'    => 'nullable|string|max:255',
            'subcategory' => 'nullable|string|max:255',
        ]);

        $product->update($data);

        // Sync update to Shopify
        app(\App\Http\Controllers\ShopifyController::class)->syncSingleProduct($product);

        return response()->json([
            'message' => 'Product updated successfully',
            'product' => $product
        ]);
    }

    public function destroy(Product $product)
    {
        $this->authorize('delete', $product); // optional

        if ($product->shopify_product_id) {
            $domain = env('SHOPIFY_DOMAIN');
            $token = env('SHOPIFY_ADMIN_TOKEN');

            \Illuminate\Support\Facades\Http::withHeaders([
                'X-Shopify-Access-Token' => $token,
            ])->delete("https://{$domain}/admin/api/2025-07/products/{$product->shopify_product_id}.json");
        }

        $product->delete();

        return response()->json(['message' => 'Product deleted successfully']);
    }
}
