<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * متابعة الجاهزية اليومية (نوم، إرهاق، ألم عضلي، مزاج، RPE).
 * اللاعب بيسجلها بنفسه، والمدرب بيشوف المتوسط في التقرير.
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wellness_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained()->cascadeOnDelete();
            $table->date('date')->index();
            $table->decimal('sleep_hours', 3, 1)->nullable();
            $table->unsignedTinyInteger('sleep_quality')->nullable();  // 1-5
            $table->unsignedTinyInteger('soreness')->nullable();       // 1-5 (5 = ألم شديد)
            $table->unsignedTinyInteger('fatigue')->nullable();        // 1-5 (5 = إرهاق شديد)
            $table->unsignedTinyInteger('mood')->nullable();           // 1-5
            $table->unsignedTinyInteger('rpe')->nullable();            // 1-10 مجهود آخر تمرين
            $table->string('note')->nullable();
            $table->timestamps();
            $table->unique(['player_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wellness_logs');
    }
};
