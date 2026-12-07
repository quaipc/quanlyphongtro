<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    // Người đăng ký chọn vai trò khách hoặc chủ trọ. Không cho tự đăng ký quản trị viên.
    // Cột trạng thái mặc định trong cơ sở dữ liệu là "chờ duyệt", nên ứng dụng phải đặt rõ:
    //  - khách: "hoạt động" ngay để dùng được liền sau khi đăng ký;
    //  - chủ trọ: giữ "chờ duyệt" cho đến khi quản trị viên duyệt (QT25).
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'vai_tro'  => ['required', 'in:khach,chu_tro'],
            'ho_ten'   => ['required', 'string', 'max:100'],
            'sdt'      => ['required', 'string', 'max:15'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:150', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $laKhach = $request->vai_tro === 'khach';

        $user = User::create([
            'ho_ten'     => $request->ho_ten,
            'sdt'        => $request->sdt,
            'email'      => $request->email,
            'mat_khau'   => Hash::make($request->password),
            'vai_tro'    => $request->vai_tro,
            'trang_thai' => $laKhach ? 'hoat_dong' : 'cho_duyet',
        ]);

        if ($laKhach) {
            Auth::login($user);

            return redirect()->route('trang-chu')->with('status', 'Đăng ký thành công. Chào mừng bạn đến với ' . config('phongtro.ten') . '!');
        }

        return redirect()->route('login')->with('status', 'Đăng ký thành công. Tài khoản chủ trọ đang chờ quản trị viên duyệt, bạn sẽ đăng nhập được sau khi được duyệt.');
    }
}
