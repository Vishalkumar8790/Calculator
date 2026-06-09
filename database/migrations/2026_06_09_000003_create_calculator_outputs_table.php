<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calculator_outputs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calculator_id')->constrained('calculators')->cascadeOnDelete();
            $table->string('name');
            $table->string('label')->nullable();
            $table->text('formula')->nullable();
            $table->string('unit')->nullable();
            $table->text('description')->nullable();
            $table->integer('order_index')->default(0);
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calculator_outputs');
    }
};
