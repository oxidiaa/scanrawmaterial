<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_usages', function (Blueprint $table) {
            $table->id();
            $table->date('usage_date');
            $table->foreignId('raw_material_id')->constrained('raw_materials')->onDelete('cascade');
            $table->string('material_type'); // Import / Export
            $table->decimal('qty', 15, 2);
            $table->string('unit');
            $table->string('production_line')->nullable();
            $table->string('pic_name')->nullable();
            $table->foreignId('rack_location_id')->nullable()->constrained('rack_locations')->onDelete('set null');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_usages');
    }
};
