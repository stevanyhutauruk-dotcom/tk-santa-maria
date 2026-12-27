<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [
            [
                'nama' => 'Administrator TK',
                'username' => 'admin',
                'password' => 'admin123',
            ],
            [
                'nama' => 'Operator Sekolah',
                'username' => 'operator',
                'password' => 'admin123',
            ],
        ];

        foreach ($akun as $data) {
            Admin::updateOrCreate(
                ['username' => $data['username']],
                [
                    'nama' => $data['nama'],
                    'password' => Hash::make($data['password']),
                ]
            );
        }

        $this->command?->info('Akun admin siap: admin / admin123 dan operator / admin123');
    }
}