<?php

namespace App\Providers;

use App\Models\AnhPhong;
use App\Models\DichVu;
use App\Models\HoaDon;
use App\Models\HopDong;
use App\Models\LichXem;
use App\Models\NhaTro;
use App\Models\Phong;
use App\Models\SuCo;
use App\Models\ThanhToan;
use App\Models\YeuCauGiuCho;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Các thủ tục trong cơ sở dữ liệu nhận mã số từ ứng dụng và không tự kiểm tra người gọi có phải chủ của dữ liệu.
        // Vì vậy mọi đường dẫn trong khu chủ trọ (tên route bắt đầu bằng "chutro.") chỉ tìm thấy dữ liệu
        // thuộc nhà trọ của chính chủ trọ đang đăng nhập; dữ liệu của chủ trọ khác trả về 404.
        $gioiHan = [
            'phong'     => [Phong::class,         fn ($q, $uid) => $q->cuaChuTro($uid)],
            'anhPhong'  => [AnhPhong::class,      fn ($q, $uid) => $q->whereHas('phong', fn ($p) => $p->cuaChuTro($uid))],
            'nhaTro'    => [NhaTro::class,        fn ($q, $uid) => $q->where('chu_tro_id', $uid)],
            'dichVu'    => [DichVu::class,        fn ($q, $uid) => $q->cuaChuTro($uid)],
            'yeuCau'    => [YeuCauGiuCho::class,  fn ($q, $uid) => $q->cuaChuTro($uid)],
            'lichXem'   => [LichXem::class,       fn ($q, $uid) => $q->cuaChuTro($uid)],
            'hopDong'   => [HopDong::class,       fn ($q, $uid) => $q->cuaChuTro($uid)],
            'hoaDon'    => [HoaDon::class,        fn ($q, $uid) => $q->cuaChuTro($uid)],
            'thanhToan' => [ThanhToan::class,     fn ($q, $uid) => $q->cuaChuTro($uid)],
            'suCo'      => [SuCo::class,          fn ($q, $uid) => $q->cuaChuTro($uid)],
        ];

        foreach ($gioiHan as $ten => [$lop, $loc]) {
            Route::bind($ten, function ($giaTri, $route) use ($lop, $loc) {
                $truyVan = $lop::query();

                if (str_starts_with((string) $route->getName(), 'chutro.')) {
                    $loc($truyVan, optional(auth()->user())->id);
                }

                return $truyVan->where($truyVan->getModel()->getRouteKeyName(), $giaTri)->firstOrFail();
            });
        }
    }
}
