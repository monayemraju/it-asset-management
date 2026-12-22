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
    Schema::create('purchase_items', function (Blueprint $table) {
        $table->id();

        $table->foreignId('purchase_id')
            ->constrained('purchases')
            ->cascadeOnDelete();

        $table->foreignId('category_id')
            ->constrained('asset_categories')
            ->restrictOnDelete();

        $table->foreignId('asset_id')
            ->nullable()
            ->constrained('assets')
            ->nullOnDelete();

        $table->string('item_name');
        $table->unsignedInteger('quantity');

        $table->decimal('unit_price', 12, 2);
        $table->decimal('subtotal', 12, 2);

        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('purchase_items');
    }
};
