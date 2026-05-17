<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_exports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('raw_material_id')->constrained('raw_materials')->onDelete('cascade');
            $table->string('customer_target')->nullable();
            $table->decimal('qty', 10, 2);
            $table->foreignId('rack_location_id')->nullable()->constrained('rack_locations')->onDelete('set null');
            $table->date('last_arrival_date')->nullable();
            $table->string('status')->default('Aman'); // Aman, Menipis, Habis
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_exports');
    }
};
