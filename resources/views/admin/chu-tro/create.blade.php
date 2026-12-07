<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tạo tài khoản chủ trọ</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-xl space-y-4 sm:px-6 lg:px-8">
            @if (session('loi'))
                <div class="rounded-md bg-red-50 p-4 text-sm text-red-800">{{ session('loi') }}</div>
            @endif

            <form method="POST" action="{{ route('admin.chu-tro.store') }}" class="space-y-5 rounded-lg bg-white p-6 shadow-sm">
                @csrf
                <p class="text-sm text-gray-600">Tài khoản được duyệt ngay và có sẵn 4 dịch vụ mặc định (Điện, Nước, Rác, Internet). Chủ trọ tự khai nhà trọ và thông tin nhận tiền sau khi đăng nhập.</p>

                <div>
                    <x-input-label for="ho_ten" value="Họ và tên" />
                    <x-text-input id="ho_ten" name="ho_ten" type="text" class="mt-1 block w-full" :value="old('ho_ten')" required autofocus />
                    <x-input-error :messages="$errors->get('ho_ten')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="sdt" value="Số điện thoại" />
                    <x-text-input id="sdt" name="sdt" type="text" class="mt-1 block w-full" :value="old('sdt')" required />
                    <x-input-error :messages="$errors->get('sdt')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="email" value="Email (dùng để đăng nhập)" />
                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email')" required />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="mat_khau" value="Mật khẩu ban đầu" />
                    <x-text-input id="mat_khau" name="mat_khau" type="text" class="mt-1 block w-full" :value="old('mat_khau')" required autocomplete="off" />
                    <p class="mt-1 text-xs text-gray-500">Báo mật khẩu này cho chủ trọ; họ đổi lại ở trang Hồ sơ.</p>
                    <x-input-error :messages="$errors->get('mat_khau')" class="mt-2" />
                </div>

                <div class="flex items-center gap-4">
                    <x-primary-button>Tạo chủ trọ</x-primary-button>
                    <a href="{{ route('admin.chu-tro.index') }}" class="text-sm text-gray-600 underline">Hủy</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
