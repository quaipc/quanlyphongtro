<?php

namespace App\Http\Controllers;

use App\Models\BaoLoi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

// Khách và chủ trọ báo lỗi phần mềm cho quản trị viên. Khách vãng lai và tài khoản bị khóa không gửi được (qua middleware).
class BaoLoiController extends Controller
{
    public function index(Request $request)
    {
        $baoLoi = BaoLoi::where('nguoi_gui_id', $request->user()->id)
            ->orderByDesc('id')
            ->paginate(10);

        return view('bao-loi.index', compact('baoLoi'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tieu_de' => ['required', 'string', 'max:150'],
            'mo_ta'   => ['required', 'string', 'max:3000'],
            'anh'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ], [], ['tieu_de' => 'tiêu đề', 'mo_ta' => 'mô tả', 'anh' => 'ảnh chụp màn hình']);

        BaoLoi::create([
            'nguoi_gui_id' => $request->user()->id,
            'tieu_de'      => $data['tieu_de'],
            'mo_ta'        => $data['mo_ta'],
            'anh_chup'     => $request->file('anh') ? $request->file('anh')->store('bao-loi', 'local') : null,
        ]);

        return back()->with('status', 'Đã gửi báo lỗi. Quản trị viên sẽ xem và phản hồi.');
    }

    // Ảnh chụp màn hình lưu riêng tư: chỉ người gửi và quản trị viên xem được
    public function anh(Request $request, BaoLoi $baoLoi)
    {
        $user = $request->user();

        abort_unless($user->laQuanTri() || $baoLoi->nguoi_gui_id === $user->id, 403);
        abort_unless($baoLoi->anh_chup && Storage::disk('local')->exists($baoLoi->anh_chup), 404);

        return response()->file(Storage::disk('local')->path($baoLoi->anh_chup));
    }
}
