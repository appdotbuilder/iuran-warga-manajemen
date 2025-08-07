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
        Schema::create('payment_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Payment category name (e.g., Iuran Kebersihan, Iuran Keamanan)');
            $table->text('description')->nullable()->comment('Category description');
            $table->decimal('amount', 12, 2)->comment('Default payment amount');
            $table->boolean('is_active')->default(true)->comment('Status active/inactive');
            $table->timestamps();
            
            $table->index('name');
            $table->index('is_active');
            $table->index(['is_active', 'amount']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_categories');
    }
};