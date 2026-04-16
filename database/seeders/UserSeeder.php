<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@sekolah.sch.id'],
            [
                'name'     => 'Administrator',
                'password' => Hash::make('sekolah123'),
                'role'     => 'admin',
                'nis'      => null,
                'kelas'    => null,
            ]
        );

        User::updateOrCreate(
            ['email' => 'budi@siswa.sch.id'],
            [
                'name'     => 'Budi Santoso',
                'password' => Hash::make('siswa123'),
                'role'     => 'siswa',
                'nis'      => '2024001',
                'kelas'    => 'XI RPL 1',
            ]
        );
    }
}
