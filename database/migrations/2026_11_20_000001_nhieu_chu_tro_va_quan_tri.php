<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Chuyển hệ thống sang nhiều chủ trọ, mỗi chủ trọ nhiều nhà trọ, có quản trị viên và duyệt tài khoản (QT24 đến QT27).
// Dữ liệu đang có được giữ lại: mọi tài khoản cũ thành "hoạt động", phòng và dịch vụ cũ gán cho chủ trọ đầu tiên.
return new class extends Migration
{
    public function up(): void
    {
        // ----- 1. Tài khoản: vai trò quản trị, trạng thái, thông tin nhận tiền -----
        DB::statement("ALTER TABLE nguoi_dung MODIFY vai_tro ENUM('quan_tri','chu_tro','khach') NOT NULL DEFAULT 'khach'");

        Schema::table('nguoi_dung', function (Blueprint $t) {
            $t->enum('trang_thai', ['cho_duyet', 'hoat_dong', 'bi_khoa'])->default('cho_duyet')->after('vai_tro')
              ->comment('Tài khoản mới chờ quản trị viên duyệt; bị khóa thì không đăng nhập được');
            $t->string('ngan_hang', 100)->nullable()->after('trang_thai')->comment('Thông tin nhận tiền, chỉ dùng cho chủ trọ');
            $t->string('so_tai_khoan', 30)->nullable()->after('ngan_hang');
            $t->string('chu_tai_khoan', 100)->nullable()->after('so_tai_khoan');
        });

        // Tài khoản đã có từ trước đều đang hoạt động
        DB::table('nguoi_dung')->update(['trang_thai' => 'hoat_dong']);

        // Chủ trọ cũ: lấy thông tin nhận tiền đã cấu hình trong .env (nếu có)
        $nganHang = config('phongtro.chuyen_khoan.ngan_hang');
        $soTk = config('phongtro.chuyen_khoan.so_tai_khoan');
        $chuTk = config('phongtro.chuyen_khoan.chu_tai_khoan');
        $chuaCauHinh = fn ($v) => blank($v) || str_contains((string) $v, 'chưa cấu hình');
        if (!$chuaCauHinh($nganHang) && !$chuaCauHinh($soTk) && !$chuaCauHinh($chuTk)) {
            DB::table('nguoi_dung')->where('vai_tro', 'chu_tro')->update([
                'ngan_hang' => $nganHang, 'so_tai_khoan' => $soTk, 'chu_tai_khoan' => $chuTk,
            ]);
        }

        // ----- 2. Nhà trọ -----
        Schema::create('nha_tro', function (Blueprint $t) {
            $t->increments('id');
            $t->unsignedInteger('chu_tro_id')->comment('Cần tài khoản có vai_tro = chu_tro, do ứng dụng kiểm tra');
            $t->string('ten', 100);
            $t->string('dia_chi', 255);
            $t->unique(['chu_tro_id', 'ten'], 'uq_nha_tro');
            $t->foreign('chu_tro_id', 'fk_nha_tro_chu_tro')->references('id')->on('nguoi_dung');
        });

        $nhaTroDau = null;
        $chuTroDau = null;
        foreach (DB::table('nguoi_dung')->where('vai_tro', 'chu_tro')->orderBy('id')->get() as $c) {
            $id = DB::table('nha_tro')->insertGetId([
                'chu_tro_id' => $c->id,
                'ten'        => config('phongtro.ten') ?: 'Nhà trọ',
                'dia_chi'    => config('phongtro.dia_chi') ?: 'Chưa cập nhật',
            ]);
            $nhaTroDau ??= $id;
            $chuTroDau ??= $c->id;
        }

        // ----- 3. Phòng thuộc nhà trọ; mã phòng duy nhất trong nhà trọ -----
        Schema::table('phong', function (Blueprint $t) {
            $t->unsignedInteger('nha_tro_id')->nullable()->after('id');
        });
        if (DB::table('phong')->exists()) {
            if (!$nhaTroDau) {
                throw new \RuntimeException('Đang có phòng nhưng chưa có tài khoản chủ trọ nào để gán nhà trọ.');
            }
            DB::table('phong')->update(['nha_tro_id' => $nhaTroDau]);
        }
        Schema::table('phong', function (Blueprint $t) {
            $t->dropUnique('phong_ma_phong_unique');
        });
        DB::statement('ALTER TABLE phong MODIFY nha_tro_id INT UNSIGNED NOT NULL');
        Schema::table('phong', function (Blueprint $t) {
            $t->unique(['nha_tro_id', 'ma_phong'], 'uq_phong_ma');
            $t->foreign('nha_tro_id', 'fk_phong_nha_tro')->references('id')->on('nha_tro');
        });

        // ----- 4. Dịch vụ riêng từng chủ trọ -----
        Schema::table('dich_vu', function (Blueprint $t) {
            $t->unsignedInteger('chu_tro_id')->nullable()->after('id');
        });
        if (DB::table('dich_vu')->exists()) {
            if (!$chuTroDau) {
                throw new \RuntimeException('Đang có dịch vụ nhưng chưa có tài khoản chủ trọ nào để gán.');
            }
            DB::table('dich_vu')->update(['chu_tro_id' => $chuTroDau]);
        }
        Schema::table('dich_vu', function (Blueprint $t) {
            $t->dropUnique('dich_vu_ten_unique');
        });
        DB::statement('ALTER TABLE dich_vu MODIFY chu_tro_id INT UNSIGNED NOT NULL');
        Schema::table('dich_vu', function (Blueprint $t) {
            $t->unique(['chu_tro_id', 'ten'], 'uq_dich_vu');
            $t->foreign('chu_tro_id', 'fk_dv_chu_tro')->references('id')->on('nguoi_dung');
        });
    }

    public function down(): void
    {
        // Không hỗ trợ quay lui: dữ liệu nhiều chủ trọ không thể gộp lại thành một chủ trọ an toàn.
    }
};
