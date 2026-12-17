<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * أرقام اللاعب في اللعبة (مباريات / بطولات). المقاييس الخاصة بكل رياضة
 * بتتخزن في عمود metrics بصيغة JSON علشان النظام يشتغل مع أي رياضة.
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained()->cascadeOnDelete();
            $table->date('played_at')->index();
            $table->string('competition')->nullable();    // اسم البطولة / الدوري
            $table->string('opponent')->nullable();       // المنافس
            $table->string('result', 10)->nullable();     // win | draw | loss
            $table->string('score')->nullable();          // النتيجة مثل 3-1
            $table->unsignedSmallInteger('minutes')->nullable();
            $table->decimal('rating', 3, 1)->nullable();  // تقييم المدرب 1-10
            $table->unsignedSmallInteger('rank')->nullable();
            $table->string('medal', 10)->nullable();      // gold | silver | bronze
            $table->json('metrics')->nullable();
            $table->string('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_stats');
    }
};
