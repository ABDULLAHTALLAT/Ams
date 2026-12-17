<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * البذر الرئيسي: حساب الأدمن + بيانات تجريبية.
 * لو مش عايز بيانات تجريبية على السيرفر الحقيقي: احذف سطر DemoSeeder.
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // حساب الأدمن (المدرب) - الإيميل وكلمة السر من ملف .env
        User::updateOrCreate(
            ['email' => env('AMS_ADMIN_EMAIL', 'admin@ams.test')],
            [
                'name'      => env('AMS_COACH_NAME', 'Coach Amir Badea'),
                'password'  => env('AMS_ADMIN_PASSWORD', 'password'),
                'role'      => 'admin',
                'is_active' => true,
            ]
        );

        $this->call(DemoSeeder::class);
    }
}
