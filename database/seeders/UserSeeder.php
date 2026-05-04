<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $pass = Hash::make('password');

        User::firstOrCreate(
            ['email' => 'admin@ridepay.id'],
            ['name' => 'Super Admin', 'password' => $pass, 'role' => 'admin', 'phone' => '08123456789']
        );
        User::firstOrCreate(
            ['email' => 'marketing@ridepay.id'],
            ['name' => 'Marketing Satu', 'password' => $pass, 'role' => 'marketing', 'phone' => '08123456788']
        );
        User::firstOrCreate(
            ['email' => 'ceo@ridepay.id'],
            ['name' => 'Owner RidePay', 'password' => $pass, 'role' => 'ceo', 'phone' => '08123456787']
        );
        User::firstOrCreate(
            ['email' => 'kurir@ridepay.id'],
            ['name' => 'Anto Kurir', 'password' => $pass, 'role' => 'kurir', 'phone' => '08123456780']
        );
        User::firstOrCreate(
            ['email' => 'budi@ridepay.id'],
            ['name' => 'Budi Kurir', 'password' => $pass, 'role' => 'kurir', 'phone' => '08123456781']
        );
        User::firstOrCreate(
            ['email' => 'cahyo@ridepay.id'],
            ['name' => 'Cahyo Kurir', 'password' => $pass, 'role' => 'kurir', 'phone' => '08123456782']
        );
    }
}
