<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * مواعيد تواجد اللاعب: اللاعب نفسه بيحدد أيام حضوره وساعة كام.
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('availabilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('weekday');      // 0 = الأحد ... 6 = السبت
            $table->time('start_time');
            $table->time('end_time')->nullable();
            $table->string('note')->nullable();
            $table->timestamps();
            $table->unique(['player_id', 'weekday']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('availabilities');
    }
};
