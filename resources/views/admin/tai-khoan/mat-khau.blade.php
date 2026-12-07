<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Đặt lại mật khẩu</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-xl space-y-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('admin.tai-khoan.dat-lai', $taiKhoan) }}" class="space-y-5 rounded-lg bg-white p-6 shadow-sm"
                  onsubmit="return confirm('Đặt lại mật khẩu cho {{ $taiKhoan->ho_ten }}?')">
                @csrf

                <div class="rounded-md bg-gray-50 p-4 text-sm text-gray-700">
                    <p>Tài khoản: <strong>{{ $taiKhoan->ho_ten }}</strong> ({{ $taiKhoan->email }})</p>
                    <p>Vai trò: {{ $taiKhoan->vai_tro === 'chu_tro' ? 'Chủ trọ' : 'Khách thuê' }}</p>
                </div>

                <div>
                    <x-input-label for="mat_khau_moi" value="Mật khẩu mới" />
                    <x-text-input id="mat_khau_moi" name="mat_khau_moi" type="password" class="mt-1 block w-full" required autocomplete="new-password" autofocus />
                    <x-input-error :messages="$errors->get('mat_khau_moi')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="mat_khau_moi_confirmation" value="Nhập lại mật khẩu mới" />
                    <x-text-input id="mat_khau_moi_confirmation" name="mat_khau_moi_confirmation" type="password" class="mt-1 block w-full" required autocomplete="new-password" />
                </div>
                <p class="text-xs text-gray-500">Sau khi đặt lại, hãy báo mật khẩu mới cho người dùng ngoài hệ thống. Họ có thể tự đổi lại ở trang Hồ sơ.</p>

                <div class="flex items-center gap-4">
                    <x-primary-button>Đặt lại mật khẩu</x-primary-button>
                    <a href="{{ route('admin.tai-khoan.index') }}" class="text-sm text-gray-600 underline">Hủy</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
