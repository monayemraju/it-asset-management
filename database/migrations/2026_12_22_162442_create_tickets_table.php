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
    Schema::create('tickets', function (Blueprint $table) {
        $table->id();

        $table->foreignId('employee_id')
            ->constrained('employees')
            ->restrictOnDelete();

        $table->foreignId('asset_id')
            ->nullable()
            ->constrained('assets')
            ->nullOnDelete();

        $table->foreignId('assigned_to')
            ->nullable()
            ->constrained('users')
            ->nullOnDelete();

        $table->string('subject');
        $table->text('description');

        $table->string('priority', 20)->default('medium');
        $table->string('status', 20)->default('open');

        $table->dateTime('resolved_at')->nullable();

        $table->timestamps();
    });
}

        public function down(): void
        {
            Schema::dropIfExists('tickets');
        }
};
