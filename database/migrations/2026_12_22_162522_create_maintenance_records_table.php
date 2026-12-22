<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('maintenance_records', function (Blueprint $table) {
        $table->id();

        $table->foreignId('asset_id')
            ->constrained('assets')
            ->restrictOnDelete();

        $table->foreignId('performed_by')
            ->nullable()
            ->constrained('users')
            ->nullOnDelete();

        $table->foreignId('vendor_id')
            ->nullable()
            ->constrained('vendors')
            ->nullOnDelete();

        $table->string('maintenance_type', 30);
        $table->text('description');
        $table->decimal('cost', 12, 2)->nullable();

        $table->date('maintenance_date');
        $table->string('status', 20)->default('pending');

        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('maintenance_records');
    }
};
