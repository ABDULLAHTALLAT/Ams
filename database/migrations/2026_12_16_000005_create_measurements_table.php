<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * القياسات الجسمية (الطول، الوزن، الدهون، المحيطات...). الأدمن بيضيفها
 * والداشبورد بتعرض آخر قياسين للمقارنة.
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('measurements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained()->cascadeOnDelete();
            $table->date('measured_at')->index();
            $table->decimal('height', 5, 1)->nullable();
            $table->decimal('weight', 5, 1)->nullable();
            $table->decimal('body_fat', 4, 1)->nullable();
            $table->decimal('muscle_mass', 5, 1)->nullable();
            $table->decimal('chest', 5, 1)->nullable();
            $table->decimal('waist', 5, 1)->nullable();
            $table->decimal('hips', 5, 1)->nullable();
            $table->decimal('arm', 5, 1)->nullable();
            $table->decimal('thigh', 5, 1)->nullable();
            $table->unsignedSmallInteger('resting_hr')->nullable();
            $table->string('note')->nullable();
            $table->timestamps();
            $table->unique(['player_id', 'measured_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('measurements');
    }
};
