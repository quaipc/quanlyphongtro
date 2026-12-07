<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    // Dùng: ->middleware('role:chu_tro') hoặc 'role:khach,chu_tro,quan_tri'.
    // Tài khoản không còn "hoạt động" (bị khóa hoặc chờ duyệt) bị đăng xuất ngay (QT25).
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $user = $request->user();

        if (!$user) {
            abort(403);
        }

        if ($user->trang_thai !== 'hoat_dong') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => $user->trang_thai === 'bi_khoa'
                    ? 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên.'
                    : 'Tài khoản đang chờ quản trị viên duyệt.',
            ]);
        }

        if (!in_array($user->vai_tro, $roles, true)) {
            abort(403);
        }

        return $next($request);
    }
}
