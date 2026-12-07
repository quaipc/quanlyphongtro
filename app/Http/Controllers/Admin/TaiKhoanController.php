<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TaiKhoanController extends Controller
{
    public function index(Request $request)
    {
        $taiKhoan = User::whereIn('vai_tro', ['khach', 'chu_tro'])
            ->when($request->vai_tro, fn ($q, $v) => $q->where('vai_tro', $v))
            ->when($request->trang_thai, fn ($q, $v) => $q->where('trang_thai', $v))
            ->when($request->q, function ($q, $v) {
                $k = '%' . addcslashes(trim($v), '%_\\') . '%';
                $q->where(fn ($w) => $w->where('ho_ten', 'like', $k)->orWhere('email', 'like', $k)->orWhere('sdt', 'like', $k));
            })
            ->orderByRaw("FIELD(trang_thai, 'cho_duyet', 'hoat_dong', 'bi_khoa')")
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.tai-khoan.index', compact('taiKhoan'));
    }

    // Duyệt qua thủ tục sp_duyet_tai_khoan để chủ trọ được tạo sẵn dịch vụ Điện, Nước, Rác, Internet (QT27).
    // Không đổi trạng thái trực tiếp, nếu không chủ trọ sẽ không có dịch vụ để tính tiền.
    // Thủ tục tự mở giao dịch nên không bọc trong giao dịch khác.
    public function duyet(User $taiKhoan): RedirectResponse
    {
        // Khách tự động hoạt động khi đăng ký; chỉ tài khoản chủ trọ cần duyệt (QT25)
        if ($taiKhoan->vai_tro !== 'chu_tro') {
            return back()->with('loi', 'Chỉ cần duyệt tài khoản chủ trọ. Khách tự động hoạt động khi đăng ký.');
        }
        if ($taiKhoan->trang_thai !== 'cho_duyet') {
            return back()->with('loi', 'Tài khoản này không ở trạng thái chờ duyệt.');
        }

        try {
            DB::statement('CALL sp_duyet_tai_khoan(?)', [$taiKhoan->id]);
        } catch (QueryException $e) {
            $info = $e->errorInfo ?? [];

            return back()->with('loi', (($info[0] ?? null) === '45000' && !empty($info[2]))
                ? $info[2]
                : 'Không duyệt được tài khoản. Vui lòng thử lại.');
        }

        return back()->with('status', $taiKhoan->vai_tro === 'chu_tro'
            ? "Đã duyệt chủ trọ {$taiKhoan->ho_ten} và tạo sẵn 4 dịch vụ mặc định (Điện, Nước, Rác, Internet)."
            : "Đã duyệt tài khoản {$taiKhoan->ho_ten}.");
    }

    // Khóa không hủy hợp đồng hay yêu cầu đang có; tài khoản bị khóa không đăng nhập được (QT25)
    public function khoa(User $taiKhoan): RedirectResponse
    {
        if (!in_array($taiKhoan->vai_tro, ['khach', 'chu_tro'], true)) {
            return back()->with('loi', 'Chỉ khóa được tài khoản khách hoặc chủ trọ.');
        }
        if ($taiKhoan->trang_thai !== 'hoat_dong') {
            return back()->with('loi', 'Chỉ khóa được tài khoản đang hoạt động.');
        }

        $taiKhoan->update(['trang_thai' => 'bi_khoa']);

        return back()->with('status', "Đã khóa tài khoản {$taiKhoan->ho_ten}.");
    }

    public function moKhoa(User $taiKhoan): RedirectResponse
    {
        if (!in_array($taiKhoan->vai_tro, ['khach', 'chu_tro'], true) || $taiKhoan->trang_thai !== 'bi_khoa') {
            return back()->with('loi', 'Chỉ mở khóa được tài khoản đang bị khóa.');
        }

        $taiKhoan->update(['trang_thai' => 'hoat_dong']);

        return back()->with('status', "Đã mở khóa tài khoản {$taiKhoan->ho_ten}.");
    }

    // Đặt lại mật khẩu cho khách hoặc chủ trọ khi họ quên (UC32). Mật khẩu mới được mã băm; quản trị viên báo cho người dùng ngoài hệ thống.
    public function matKhau(User $taiKhoan)
    {
        abort_unless(in_array($taiKhoan->vai_tro, ['khach', 'chu_tro'], true), 404);

        return view('admin.tai-khoan.mat-khau', compact('taiKhoan'));
    }

    public function datLaiMatKhau(Request $request, User $taiKhoan): RedirectResponse
    {
        abort_unless(in_array($taiKhoan->vai_tro, ['khach', 'chu_tro'], true), 404);

        $data = $request->validate([
            'mat_khau_moi' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::defaults()],
        ], [], ['mat_khau_moi' => 'mật khẩu mới']);

        $taiKhoan->update(['mat_khau' => $data['mat_khau_moi']]);   // được mã băm tự động

        return redirect()->route('admin.tai-khoan.index')
            ->with('status', "Đã đặt lại mật khẩu cho {$taiKhoan->ho_ten}. Hãy báo mật khẩu mới cho họ; họ có thể đổi lại ở trang Hồ sơ.");
    }
}
