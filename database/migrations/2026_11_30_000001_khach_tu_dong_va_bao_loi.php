<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Khách tự động hoạt động khi đăng ký (chỉ chủ trọ cần quản trị viên duyệt); chỉ mục tài khoản; bảng báo lỗi hệ thống.
return new class extends Migration
{
    public function up(): void
    {
        // Khách đã đăng ký trước đây và đang kẹt ở "chờ duyệt" thì cho hoạt động
        DB::table('nguoi_dung')->where('vai_tro', 'khach')->where('trang_thai', 'cho_duyet')->update(['trang_thai' => 'hoat_dong']);

        Schema::table('nguoi_dung', function (Blueprint $t) {
            $t->index(['vai_tro', 'trang_thai'], 'idx_nguoi_dung_vai_tro_tt');
        });

        Schema::create('bao_loi', function (Blueprint $t) {
            $t->increments('id');
            $t->unsignedInteger('nguoi_gui_id');
            $t->string('tieu_de', 150);
            $t->text('mo_ta');
            $t->string('anh_chup')->nullable()->comment('Đường dẫn ảnh chụp màn hình (không bắt buộc)');
            $t->enum('trang_thai', ['moi', 'dang_xu_ly', 'da_xu_ly'])->default('moi');
            $t->text('phan_hoi')->nullable();
            $t->unsignedInteger('nguoi_xu_ly_id')->nullable()->comment('Quản trị viên xử lý');
            $t->dateTime('ngay_gui')->useCurrent();
            $t->foreign('nguoi_gui_id', 'fk_bao_loi_nguoi_gui')->references('id')->on('nguoi_dung');
            $t->foreign('nguoi_xu_ly_id', 'fk_bao_loi_nguoi_xu_ly')->references('id')->on('nguoi_dung');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bao_loi');
        Schema::table('nguoi_dung', function (Blueprint $t) {
            $t->dropIndex('idx_nguoi_dung_vai_tro_tt');
        });
    }
};
