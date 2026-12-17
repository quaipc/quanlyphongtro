<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NhaTro;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules;

// Chỉ xem: quản trị viên không sửa dữ liệu hợp đồng hay hóa đơn của chủ trọ.
class ChuTroController extends Controller
{
    public function index(Request $request)
    {
        // View v_thong_ke_chu_tro: số nhà trọ, phòng, phòng đang thuê, hợp đồng hiệu lực của từng chủ trọ
        $chuTro = DB::table('v_thong_ke_chu_tro')
            ->when($request->trang_thai, fn ($q, $v) => $q->where('trang_thai_tai_khoan', $v))
            ->when($request->q, function ($q, $v) {
                $k = '%' . addcslashes(trim($v), '%_\\') . '%';
                $q->where(fn ($w) => $w->where('ho_ten', 'like', $k)->orWhere('email', 'like', $k));
            })
            ->orderBy('ho_ten')
            ->paginate(15)
            ->withQueryString();

        // Doanh thu 3 tháng gần nhất, chỉ tính cho các chủ trọ đang hiện trên trang
        $dsThang = [];
        for ($i = 2; $i >= 0; $i--) {
            $dsThang[] = now()->startOfMonth()->subMonthsNoOverflow($i)->format('Y-m');
        }
        $doanhThu = $this->doanhThuTheoThang(collect($chuTro->items())->pluck('chu_tro_id')->all(), $dsThang);

        return view('admin.chu-tro.index', compact('chuTro', 'dsThang', 'doanhThu'));
    }

    public function show(User $chuTro)
    {
        abort_unless($chuTro->vai_tro === 'chu_tro', 404);

        $thongKe = DB::table('v_thong_ke_chu_tro')->where('chu_tro_id', $chuTro->id)->first();

        $nhaTro = NhaTro::where('chu_tro_id', $chuTro->id)
            ->withCount('phong')
            ->withCount(['phong as phong_dang_thue_count' => fn ($q) => $q->whereIn('trang_thai', ['dang_thue', 'cho_tra_phong'])])
            ->orderBy('ten')
            ->get();

        $dsThang = [];
        for ($i = 11; $i >= 0; $i--) {
            $dsThang[] = now()->startOfMonth()->subMonthsNoOverflow($i)->format('Y-m');
        }
        $theoThang = $this->doanhThuTheoThang([$chuTro->id], $dsThang)[$chuTro->id] ?? [];
        $tongDoanhThu = array_sum($theoThang);
        $maxThang = max(1, max($theoThang ?: [0]));

        return view('admin.chu-tro.show', compact('chuTro', 'thongKe', 'nhaTro', 'dsThang', 'theoThang', 'tongDoanhThu', 'maxThang'));
    }

    public function create()
    {
        return view('admin.chu-tro.create');
    }

    // Tạo chủ trọ trực tiếp: tài khoản hoạt động ngay và có sẵn 4 dịch vụ mặc định (dùng thủ tục sp_duyet_tai_khoan, QT27)
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ho_ten'   => ['required', 'string', 'max:100'],
            'sdt'      => ['required', 'string', 'max:15'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:150', 'unique:' . User::class],
            'mat_khau' => ['required', Rules\Password::defaults()],
        ], [], ['ho_ten' => 'họ tên', 'sdt' => 'số điện thoại', 'mat_khau' => 'mật khẩu ban đầu']);

        $chuTro = User::create([
            'ho_ten'     => $data['ho_ten'],
            'sdt'        => $data['sdt'],
            'email'      => $data['email'],
            'mat_khau'   => $data['mat_khau'],     // được mã băm tự động
            'vai_tro'    => 'chu_tro',
            'trang_thai' => 'cho_duyet',
        ]);

        try {
            DB::statement('CALL sp_duyet_tai_khoan(?)', [$chuTro->id]);
        } catch (QueryException $e) {
            $chuTro->delete();

            return back()->withInput()->with('loi', 'Không tạo được chủ trọ. Vui lòng thử lại.');
        }

        return redirect()->route('admin.chu-tro.show', $chuTro)
            ->with('status', 'Đã tạo chủ trọ và tạo sẵn 4 dịch vụ mặc định. Hãy báo mật khẩu ban đầu cho chủ trọ (chủ trọ đổi lại ở trang Hồ sơ).');
    }

    // Doanh thu: tổng các khoản thanh toán hóa đơn đã xác nhận trong tháng, không tính tiền cọc (QT30)
    private function doanhThuTheoThang(array $chuTroIds, array $dsThang): array
    {
        $ketQua = [];
        if (!$chuTroIds) {
            return $ketQua;
        }

        $tu = Carbon::createFromFormat('Y-m-d', $dsThang[0] . '-01')->startOfDay();
        $den = now()->endOfDay();

        $dong = DB::table('thanh_toan')
            ->join('hoa_don', 'hoa_don.id', '=', 'thanh_toan.hoa_don_id')
            ->join('hop_dong', 'hop_dong.id', '=', 'hoa_don.hop_dong_id')
            ->join('phong', 'phong.id', '=', 'hop_dong.phong_id')
            ->join('nha_tro', 'nha_tro.id', '=', 'phong.nha_tro_id')
            ->where('thanh_toan.loai', 'hoa_don')
            ->where('thanh_toan.trang_thai', 'da_xac_nhan')
            ->whereBetween('thanh_toan.ngay_tt', [$tu, $den])
            ->whereIn('nha_tro.chu_tro_id', $chuTroIds)
            ->selectRaw("nha_tro.chu_tro_id AS cid, DATE_FORMAT(thanh_toan.ngay_tt, '%Y-%m') AS thang, SUM(thanh_toan.so_tien) AS tong")
            // Nhóm theo biểu thức đầy đủ: bảng hoa_don cũng có cột tên "thang", nên không nhóm theo bí danh "thang"
            ->groupByRaw("nha_tro.chu_tro_id, DATE_FORMAT(thanh_toan.ngay_tt, '%Y-%m')")
            ->get();

        foreach ($chuTroIds as $id) {
            foreach ($dsThang as $t) {
                $ketQua[$id][$t] = 0;
            }
        }
        foreach ($dong as $r) {
            if (isset($ketQua[$r->cid][$r->thang])) {
                $ketQua[$r->cid][$r->thang] = (int) $r->tong;
            }
        }

        return $ketQua;
    }
}
