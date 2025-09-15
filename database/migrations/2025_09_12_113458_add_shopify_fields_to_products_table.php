<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::table('products', function (Blueprint $table) {
            $table->string('sku')->nullable()->after('description');
            $table->unsignedBigInteger('shopify_product_id')->nullable()->after('sku');
            $table->integer('inventory_quantity')->default(0)->after('shopify_product_id');
            $table->string('vendor')->nullable()->after('inventory_quantity');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['sku', 'shopify_product_id', 'inventory_quantity', 'vendor']);
        });
    }
};
