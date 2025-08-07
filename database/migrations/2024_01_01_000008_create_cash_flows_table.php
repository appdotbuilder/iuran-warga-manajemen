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
        Schema::create('cash_flows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cash_flow_category_id')->constrained();
            $table->decimal('amount', 12, 2)->comment('Transaction amount');
            $table->string('description')->comment('Transaction description');
            $table->date('transaction_date')->comment('Transaction date');
            $table->text('notes')->nullable()->comment('Additional notes');
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            
            $table->index('transaction_date');
            $table->index('cash_flow_category_id');
            $table->index(['transaction_date', 'cash_flow_category_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_flows');
    }
};