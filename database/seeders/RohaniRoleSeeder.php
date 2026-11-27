<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RohaniRoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate(
            ['name' => 'Admin Rohani', 'guard_name' => 'web'],
            ['kode' => 'ADMIN_ROHANI', 'status' => 'active', 'deskripsi' => 'Admin yang menerima laporan dan memverifikasi permohonan bimbingan rohani']
        );
    }
}
