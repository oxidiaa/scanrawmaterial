<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clustering_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('raw_material_id')->constrained('raw_materials')->onDelete('cascade');
            $table->decimal('total_usage', 15, 2)->default(0);
            $table->integer('usage_frequency')->default(0);
            $table->decimal('average_monthly_usage', 15, 2)->default(0);
            $table->integer('days_since_last_usage')->default(0);
            $table->integer('cluster')->nullable(); // Numeric cluster ID
            $table->string('cluster_name')->nullable(); // Fast, Medium, Slow
            $table->text('recommendation')->nullable();
            $table->date('period_start')->nullable();
            $table->date('period_end')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clustering_results');
    }
};
