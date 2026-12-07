<x-guest-layout>
    <h1 class="text-2xl font-bold">Tạo tài khoản</h1>
    <p class="mb-6 mt-1 text-sm text-gray-500">Khách thuê dùng được ngay. Tài khoản chủ trọ cần quản trị viên duyệt trước khi đăng nhập.</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <x-input-label value="Bạn đăng ký với vai trò" />
            <div class="mt-2 grid grid-cols-2 gap-3">
                <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-gray-300 p-3 text-sm has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50">
                    <input type="radio" name="vai_tro" value="khach" @checked(old('vai_tro', 'khach') === 'khach') class="text-indigo-600">
                    <span>Tôi muốn thuê phòng</span>
                </label>
                <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-gray-300 p-3 text-sm has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50">
                    <input type="radio" name="vai_tro" value="chu_tro" @checked(old('vai_tro') === 'chu_tro') class="text-indigo-600">
                    <span>Tôi cho thuê phòng</span>
                </label>
            </div>
            <x-input-error :messages="$errors->get('vai_tro')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="ho_ten" value="Họ và tên" />
            <x-text-input id="ho_ten" class="mt-1 block w-full" type="text" name="ho_ten" :value="old('ho_ten')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('ho_ten')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="sdt" value="Số điện thoại" />
            <x-text-input id="sdt" class="mt-1 block w-full" type="text" name="sdt" :value="old('sdt')" required autocomplete="tel" />
            <x-input-error :messages="$errors->get('sdt')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Mật khẩu" />
            <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Nhập lại mật khẩu" />
            <x-text-input id="password_confirmation" class="mt-1 block w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-6 flex items-center justify-between">
            <a class="text-sm text-gray-600 underline hover:text-gray-900" href="{{ route('login') }}">Đã có tài khoản?</a>
            <x-primary-button>Đăng ký</x-primary-button>
        </div>
    </form>
</x-guest-layout>
