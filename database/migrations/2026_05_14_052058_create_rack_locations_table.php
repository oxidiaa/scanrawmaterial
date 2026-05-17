<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rack_locations', function (Blueprint $table) {
            $table->id();
            $table->string('rack_number');
            $table->string('warehouse_area');
            $table->string('material_type'); // Import / Export
            $table->integer('capacity')->nullable();
            $table->text('notes')->nullable();
            $table->string('barcode')->nullable()->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rack_locations');
    }
};
