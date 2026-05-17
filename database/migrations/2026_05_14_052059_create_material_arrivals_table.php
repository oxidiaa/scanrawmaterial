<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_arrivals', function (Blueprint $table) {
            $table->id();
            $table->date('arrival_date');
            $table->string('document_number');
            $table->string('material_type'); // Import / Export
            $table->foreignId('raw_material_id')->constrained('raw_materials')->onDelete('cascade');
            $table->string('supplier')->nullable();
            $table->decimal('qty', 15, 2);
            $table->string('unit');
            $table->string('batch_number')->nullable();
            $table->string('barcode_number')->nullable();
            $table->foreignId('rack_location_id')->nullable()->constrained('rack_locations')->onDelete('set null');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_arrivals');
    }
};
