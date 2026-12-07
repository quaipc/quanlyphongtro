<?php

namespace Database\Seeders;

use App\Models\NhaTro;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Tài khoản quản trị viên: phải đặt rõ trạng thái hoạt động, nếu không (mặc định chờ duyệt) sẽ không đăng nhập được
        User::firstOrCreate(['email' => 'admin@example.com'], [
            'ho_ten'     => 'Quản trị viên',
            'sdt'        => '0900000001',
            'mat_khau'   => '12345678',
            'vai_tro'    => 'quan_tri',
            'trang_thai' => 'hoat_dong',
        ]);

        // Chủ trọ mẫu: tạo ở trạng thái chờ duyệt rồi duyệt bằng thủ tục để có sẵn 4 dịch vụ mặc định (QT27)
        if (!User::where('email', 'chutro@example.com')->exists()) {
            $chuTro = User::create([
                'ho_ten'        => 'Chủ trọ',
                'email'         => 'chutro@example.com',
                'sdt'           => '0900000000',
                'mat_khau'      => '12345678',
                'vai_tro'       => 'chu_tro',
                'trang_thai'    => 'cho_duyet',
                'ngan_hang'     => 'Vietcombank',
                'so_tai_khoan'  => '0123456789',
                'chu_tai_khoan' => 'CHU TRO MAU',
            ]);

            DB::statement('CALL sp_duyet_tai_khoan(?)', [$chuTro->id]);

            NhaTro::create([
                'chu_tro_id' => $chuTro->id,
                'ten'        => config('phongtro.ten') ?: 'Nhà trọ mẫu',
                'dia_chi'    => config('phongtro.dia_chi') ?: 'Chưa cập nhật',
            ]);
        }
    }
}
