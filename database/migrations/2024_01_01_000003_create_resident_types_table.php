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
        Schema::create('resident_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Type name (e.g., Kepala Keluarga, Anggota Keluarga)');
            $table->text('description')->nullable()->comment('Type description');
            $table->boolean('is_active')->default(true)->comment('Status active/inactive');
            $table->timestamps();
            
            $table->index('name');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resident_types');
    }
};