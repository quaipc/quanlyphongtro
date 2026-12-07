<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HopDong;
use App\Models\NhaTro;
use App\Models\Phong;
use App\Models\ThanhToan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

// Chỉ xem: quản trị viên không sửa dữ liệu hợp đồng hay hóa đơn của chủ trọ.
class ThongKeController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'tu'  => ['nullable', 'date'],
            'den' => ['nullable', 'date', 'after_or_equal:tu'],
        ], ['den.after_or_equal' => 'Ngày kết thúc phải sau hoặc bằng ngày bắt đầu.'], ['tu' => 'từ ngày', 'den' => 'đến ngày']);

        $den = $request->filled('den') ? Carbon::parse($request->den)->startOfDay() : now()->startOfDay();
        $tu = $request->filled('tu') ? Carbon::parse($request->tu)->startOfDay() : $den->copy()->subMonthsNoOverflow(5)->startOfMonth();

        $dsThang = [];
        for ($d = $tu->copy()->startOfMonth(); $d->lte($den); $d->addMonthsNoOverflow(1)) {
            $dsThang[] = $d->format('Y-m');
        }
        if (count($dsThang) > 24) {
            return back()->withInput()->withErrors(['den' => 'Chỉ xem được tối đa 24 tháng mỗi lần.']);
        }

        // Doanh thu tổng hợp: tiền thực thu từ hóa đơn của mọi chủ trọ, theo tháng thu tiền
        $thu = ThanhToan::where('loai', 'hoa_don')
            ->where('trang_thai', 'da_xac_nhan')
            ->whereBetween('ngay_tt', [$tu->copy()->startOfDay(), $den->copy()->endOfDay()])
            ->selectRaw("DATE_FORMAT(ngay_tt, '%Y-%m') AS thang, SUM(so_tien) AS tong")
            ->groupBy('thang')
            ->pluck('tong', 'thang');

        $theoThang = [];
        foreach ($dsThang as $t) {
            $theoThang[$t] = (int) ($thu[$t] ?? 0);
        }
        $tongDoanhThu = array_sum($theoThang);
        $maxThang = max(1, max($theoThang ?: [0]));

        $demPhong = Phong::selectRaw('trang_thai, COUNT(*) AS so')->groupBy('trang_thai')->pluck('so', 'trang_thai');
        $tongPhong = (int) $demPhong->sum();
        $trong = (int) ($demPhong['trong'] ?? 0);
        $dangThue = (int) ($demPhong['dang_thue'] ?? 0) + (int) ($demPhong['cho_tra_phong'] ?? 0);
        $giuCho = (int) ($demPhong['da_giu_cho'] ?? 0);
        $baoTri = (int) ($demPhong['bao_tri'] ?? 0);

        $soChuTro = User::where('vai_tro', 'chu_tro')->where('trang_thai', 'hoat_dong')->count();
        $soKhach = User::where('vai_tro', 'khach')->where('trang_thai', 'hoat_dong')->count();
        $choDuyet = User::whereIn('vai_tro', ['khach', 'chu_tro'])->where('trang_thai', 'cho_duyet')->count();
        $biKhoa = User::whereIn('vai_tro', ['khach', 'chu_tro'])->where('trang_thai', 'bi_khoa')->count();
        $soNhaTro = NhaTro::count();
        $demHopDong = HopDong::selectRaw('trang_thai, COUNT(*) AS so')->groupBy('trang_thai')->pluck('so', 'trang_thai');

        return view('admin.thong-ke.index', compact(
            'tu', 'den', 'theoThang', 'tongDoanhThu', 'maxThang',
            'tongPhong', 'trong', 'dangThue', 'giuCho', 'baoTri',
            'soChuTro', 'soKhach', 'choDuyet', 'biKhoa', 'soNhaTro', 'demHopDong'
        ));
    }
}
