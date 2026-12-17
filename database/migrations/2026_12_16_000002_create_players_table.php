<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * جدول اللاعبين: الملف الشخصي الكامل للاعب (يضيفه الأدمن).
 * كل لاعب ممكن يكون له حساب دخول (user_id) علشان يشوف الداشبورد بتاعته.
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->string('code', 20)->unique();              // كود اللاعب مثل P-0001
            $table->string('name');                            // الاسم بالعربي
            $table->string('name_en')->nullable();             // الاسم بالإنجليزي
            $table->string('sport', 30)->default('fitness')->index();
            $table->string('position', 60)->nullable();        // المركز / التخصص
            $table->string('level', 20)->default('beginner');
            $table->string('gender', 10)->default('male');
            $table->date('birth_date')->nullable();
            $table->string('training_type', 20)->default('private');
            $table->string('phone', 30)->nullable();
            $table->string('parent_phone', 30)->nullable();
            $table->unsignedSmallInteger('jersey_number')->nullable();
            $table->string('dominant_side', 10)->nullable();   // right | left | both
            $table->string('photo')->nullable();
            $table->string('status', 20)->default('active')->index();
            $table->text('medical_notes')->nullable();         // إصابات / ملاحظات طبية
            $table->text('goals')->nullable();                 // أهداف اللاعب
            $table->unsignedSmallInteger('package_total')->default(0); // عدد حصص الباقة
            $table->date('package_start')->nullable();          // بداية احتساب الباقة
            $table->date('joined_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};
