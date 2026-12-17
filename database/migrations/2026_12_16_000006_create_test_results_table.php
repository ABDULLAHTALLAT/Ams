<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * نتائج الاختبارات البدنية (CMJ، سرعة، تحمل، FMS ...).
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('test_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained()->cascadeOnDelete();
            $table->string('test_key', 30);
            $table->decimal('value', 9, 2);
            $table->date('tested_at')->index();
            $table->timestamps();
            $table->index(['player_id', 'test_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('test_results');
    }
};
