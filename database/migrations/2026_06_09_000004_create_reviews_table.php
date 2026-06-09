<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('reviewable_id');
            $table->string('reviewable_type');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedTinyInteger('rating')->default(0);
            $table->string('title')->nullable();
            $table->text('body')->nullable();
            $table->boolean('status')->default(false)->index();
            $table->boolean('verified')->default(false)->index();
            $table->unsignedBigInteger('reply_to')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['reviewable_id', 'reviewable_type']);
            $table->foreign('reply_to')->references('id')->on('reviews')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
