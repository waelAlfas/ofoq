<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // حساب المدير الأول: القيم من ملف .env (غيّرها قبل أي نشر)
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@ofoq.test')],
            [
                'name' => env('ADMIN_NAME', 'مدير النظام'),
                'password' => env('ADMIN_PASSWORD', 'password'),
            ],
        );

        $this->call([
            ServiceSeeder::class,
            ProjectSeeder::class,
        ]);
    }
}
