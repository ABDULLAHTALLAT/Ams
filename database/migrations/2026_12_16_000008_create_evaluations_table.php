<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * تقييمات المدرب للاعب (نقاط القوة، نقاط التطوير، تركيز المرحلة القادمة).
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained()->cascadeOnDelete();
            $table->date('evaluated_at')->index();
            $table->string('title');
            $table->unsignedTinyInteger('rating')->nullable();   // 1 - 10
            $table->text('strengths')->nullable();
            $table->text('improvements')->nullable();
            $table->text('next_focus')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
