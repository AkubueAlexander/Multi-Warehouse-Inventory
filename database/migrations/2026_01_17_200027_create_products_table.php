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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string(column: 'name')->nullable();
            $table->string(column: 'code')->nullable();
            $table->json(column: 'image')->nullable();
            $table->unsignedBigInteger(column: 'category_id')->nullable();
            $table->foreignId('brand_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedBigInteger(column: 'warehouse_id')->nullable();
            $table->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('price', 10, 2)->nullable();
            $table->integer(column: 'stock_alert')->default(0);
            $table->text(column: 'note')->nullable();
            $table->integer(column: 'product_qty')->default(0);
            $table->decimal('discount', 10, 2)->default(0.00);
            $table->string(column: 'status')->default('pending');
            $table->string(column: 'active')->default('1');
            $table->timestamps();


            $table->foreign('category_id')->references('id')->on
            ('product_categories')->onDelete('cascade');

            $table->foreign('warehouse_id')->references('id')->on
            ('ware_houses')->onDelete('cascade');           

            

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
