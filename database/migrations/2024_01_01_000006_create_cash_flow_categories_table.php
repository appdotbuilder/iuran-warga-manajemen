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
        Schema::create('cash_flow_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Cash flow category name (e.g., Sumbangan, Pengeluaran Rutin)');
            $table->text('description')->nullable()->comment('Category description');
            $table->enum('type', ['income', 'expense'])->comment('Type: income or expense');
            $table->boolean('is_active')->default(true)->comment('Status active/inactive');
            $table->timestamps();
            
            $table->index('name');
            $table->index('type');
            $table->index('is_active');
            $table->index(['type', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_flow_categories');
    }
};