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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resident_id')->constrained();
            $table->foreignId('payment_category_id')->constrained();
            $table->decimal('amount', 12, 2)->comment('Payment amount');
            $table->enum('method', ['cash', 'transfer'])->comment('Payment method');
            $table->string('period', 7)->comment('Payment period (YYYY-MM format)');
            $table->date('payment_date')->comment('Payment date');
            $table->text('notes')->nullable()->comment('Payment notes');
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            
            $table->index('period');
            $table->index('payment_date');
            $table->index('method');
            $table->index(['resident_id', 'period']);
            $table->index(['payment_category_id', 'period']);
            $table->unique(['resident_id', 'payment_category_id', 'period']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};