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
        Schema::create('residents', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Resident full name');
            $table->string('phone')->nullable()->comment('Phone number');
            $table->string('address')->comment('Resident address');
            $table->string('house_number')->comment('House number in RT');
            $table->foreignId('resident_type_id')->constrained();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_active')->default(true)->comment('Status active/inactive');
            $table->timestamps();
            
            $table->index('name');
            $table->index('house_number');
            $table->index('is_active');
            $table->index(['resident_type_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('residents');
    }
};