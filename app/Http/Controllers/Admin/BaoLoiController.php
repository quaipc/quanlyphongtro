<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BaoLoi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BaoLoiController extends Controller
{
    public function index(Request $request)
    {
        $baoLoi = BaoLoi::with('nguoiGui')
            ->when($request->trang_thai, fn ($q, $v) => $q->where('trang_thai', $v))
            ->when($request->q, function ($q, $v) {
                $k = '%' . addcslashes(trim($v), '%_\\') . '%';
                $q->where(function ($w) use ($k) {
                    $w->where('tieu_de', 'like', $k)
                      ->orWhereHas('nguoiGui', fn ($n) => $n->where('ho_ten', 'like', $k)->orWhere('email', 'like', $k));
                });
            })
            ->orderByRaw("FIELD(trang_thai, 'moi', 'dang_xu_ly', 'da_xu_ly')")
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.bao-loi.index', compact('baoLoi'));
    }

    public function show(BaoLoi $baoLoi)
    {
        $baoLoi->load(['nguoiGui', 'nguoiXuLy']);

        return view('admin.bao-loi.show', compact('baoLoi'));
    }

    // Đổi trạng thái và ghi phản hồi; hệ thống ghi người xử lý
    public function capNhat(Request $request, BaoLoi $baoLoi): RedirectResponse
    {
        $data = $request->validate([
            'trang_thai' => ['required', 'in:moi,dang_xu_ly,da_xu_ly'],
            'phan_hoi'   => ['nullable', 'string', 'max:3000'],
        ], [], ['trang_thai' => 'trạng thái', 'phan_hoi' => 'phản hồi']);

        $baoLoi->update($data + ['nguoi_xu_ly_id' => $request->user()->id]);

        return back()->with('status', 'Đã cập nhật báo lỗi.');
    }
}
