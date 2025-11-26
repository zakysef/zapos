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
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->enum('type', ['percent_discount', 'fixed_discount', 'buy_x_get_y', 'min_purchase'])->index();
            $table->json('rules')->nullable(); // Store complex rules
            $table->decimal('discount_value', 10, 2)->nullable(); // For simple percent/fixed discount
            $table->decimal('min_purchase_amount', 15, 2)->nullable(); // Minimum purchase for eligibility
            $table->integer('buy_quantity')->nullable(); // For buy X get Y
            $table->integer('get_quantity')->nullable(); // For buy X get Y
            $table->foreignId('applicable_product_id')->nullable()->constrained('products')->onDelete('cascade'); // Specific product for buy X get Y
            $table->dateTime('start_date')->nullable();
            $table->dateTime('end_date')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->integer('priority')->default(0); // Higher priority applied first
            $table->boolean('stackable')->default(false); // Can combine with other promos
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};
