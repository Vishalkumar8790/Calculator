<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calculator_inputs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calculator_id')->constrained('calculators')->cascadeOnDelete();
            $table->string('name');
            $table->string('label')->nullable();
            $table->string('type');
            $table->string('placeholder')->nullable();
            $table->json('options')->nullable();
            $table->string('validation_rules')->nullable();
            $table->integer('order_index')->default(0);
            $table->boolean('required')->default(false);
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calculator_inputs');
    }
};
