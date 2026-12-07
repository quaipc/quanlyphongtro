<?php

namespace App\Http\Controllers\ChuTro;

use App\Http\Controllers\Controller;
use App\Models\NhaTro;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NhaTroController extends Controller
{
    public function index()
    {
        $nhaTro = NhaTro::where('chu_tro_id', auth()->id())->withCount('phong')->orderBy('ten')->get();

        return view('chu-tro.nha-tro.index', compact('nhaTro'));
    }

    public function store(Request $request): RedirectResponse
    {
        // Nhà trọ chỉ gắn với tài khoản có vai trò chủ trọ
        abort_unless($request->user()->laChuTro(), 403);

        $data = $request->validate([
            'ten'     => ['required', 'string', 'max:100', Rule::unique('nha_tro', 'ten')->where('chu_tro_id', $request->user()->id)],
            'dia_chi' => ['required', 'string', 'max:255'],
        ], [], ['ten' => 'tên nhà trọ', 'dia_chi' => 'địa chỉ']);

        NhaTro::create($data + ['chu_tro_id' => $request->user()->id]);

        return back()->with('status', 'Đã thêm nhà trọ.');
    }

    public function update(Request $request, NhaTro $nhaTro): RedirectResponse
    {
        $data = $request->validate([
            'ten'     => ['required', 'string', 'max:100', Rule::unique('nha_tro', 'ten')->where('chu_tro_id', $request->user()->id)->ignore($nhaTro->id)],
            'dia_chi' => ['required', 'string', 'max:255'],
        ], [], ['ten' => 'tên nhà trọ', 'dia_chi' => 'địa chỉ']);

        $nhaTro->update($data);

        return back()->with('status', 'Đã cập nhật nhà trọ.');
    }

    public function destroy(NhaTro $nhaTro): RedirectResponse
    {
        if ($nhaTro->phong()->exists()) {
            return back()->with('loi', "Nhà trọ {$nhaTro->ten} đã có phòng nên không xóa được.");
        }

        $nhaTro->delete();

        return back()->with('status', 'Đã xóa nhà trọ.');
    }

    // Thông tin nhận tiền: tiền cọc và tiền phòng chuyển vào tài khoản này (QT26)
    public function capNhatNhanTien(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ngan_hang'     => ['required', 'string', 'max:100'],
            'so_tai_khoan'  => ['required', 'regex:/^[0-9]{6,30}$/'],
            'chu_tai_khoan' => ['required', 'string', 'max:100'],
        ], [
            'so_tai_khoan.regex' => 'Số tài khoản chỉ gồm chữ số (6 đến 30 chữ số).',
        ], ['ngan_hang' => 'ngân hàng', 'so_tai_khoan' => 'số tài khoản', 'chu_tai_khoan' => 'chủ tài khoản']);

        $request->user()->update($data);

        return back()->with('status', 'Đã lưu thông tin nhận tiền.');
    }
}
