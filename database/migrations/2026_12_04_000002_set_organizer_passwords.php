<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Задание 1.3: обновить двух первых организаторов, чтобы можно было войти
 * demo1@worldskills.org / demopass1 и demo2@worldskills.org / demopass2.
 * Пароль хранится в виде bcrypt-хеша в колонке password_hash.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('organizers')->where('id', 1)->update([
            'email' => 'demo1@worldskills.org',
            'password_hash' => Hash::make('demopass1'),
        ]);
        DB::table('organizers')->where('id', 2)->update([
            'email' => 'demo2@worldskills.org',
            'password_hash' => Hash::make('demopass2'),
        ]);
    }

    public function down(): void
    {
        DB::table('organizers')->whereIn('id', [1, 2])->update(['password_hash' => '']);
    }
};
