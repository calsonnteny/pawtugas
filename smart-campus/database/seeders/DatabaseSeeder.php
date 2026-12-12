<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $p = Hash::make('password');
        User::create(['name' => 'Admin Akademik', 'email' => 'admin@campus.test', 'password' => $p, 'role' => 'admin', 'nim_nip' => 'ADM001']);
        User::create(['name' => 'Dr. Budi Santoso', 'email' => 'dosen@campus.test', 'password' => $p, 'role' => 'dosen', 'nim_nip' => '198001012005']);
        User::create(['name' => 'Siti Mahasiswa', 'email' => 'mhs@campus.test', 'password' => $p, 'role' => 'mahasiswa', 'nim_nip' => '2210001']);
    }
}
