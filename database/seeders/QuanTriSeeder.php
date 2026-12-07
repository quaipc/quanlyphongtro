<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class QuanTriSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['email' => 'admin@example.com'], [
            'ho_ten'     => 'Quản trị viên',
            'sdt'        => '0900000001',
            'mat_khau'   => '12345678',
            'vai_tro'    => 'quan_tri',
            'trang_thai' => 'hoat_dong',
        ]);
    }
}
