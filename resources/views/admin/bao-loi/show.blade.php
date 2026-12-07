<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Báo lỗi: {{ $baoLoi->tieu_de }}</h2>
            @include('partials.badge', ['tt' => $baoLoi->trang_thai, 'nhan' => $baoLoi->nhan()])
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl space-y-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="rounded-md bg-red-50 p-4 text-sm text-red-800">{{ $errors->first() }}</div>
            @endif

            <div class="rounded-lg bg-white p-6 shadow-sm">
                <p class="text-sm text-gray-500">
                    {{ $baoLoi->nguoiGui->ho_ten }} ({{ $baoLoi->nguoiGui->email }}, {{ $baoLoi->nguoiGui->vai_tro === 'chu_tro' ? 'chủ trọ' : 'khách thuê' }})
                    · gửi lúc {{ $baoLoi->ngay_gui->format('H:i d/m/Y') }}
                </p>
                <p class="mt-3 whitespace-pre-line text-gray-800">{{ $baoLoi->mo_ta }}</p>
                @if ($baoLoi->anh_chup)
                    <a href="{{ route('bao-loi.anh', $baoLoi) }}" target="_blank" class="mt-3 inline-block text-sm text-indigo-600 underline">Xem ảnh chụp màn hình</a>
                @endif
                @if ($baoLoi->nguoiXuLy)
                    <p class="mt-3 text-xs text-gray-500">Người xử lý gần nhất: {{ $baoLoi->nguoiXuLy->ho_ten }}</p>
                @endif
            </div>

            <form method="POST" action="{{ route('admin.bao-loi.cap-nhat', $baoLoi) }}" class="space-y-4 rounded-lg bg-white p-6 shadow-sm">
                @csrf @method('PUT')
                <div>
                    <x-input-label for="trang_thai" value="Trạng thái" />
                    <select id="trang_thai" name="trang_thai" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @foreach (\App\Models\BaoLoi::NHAN as $ma => $nhan)
                            <option value="{{ $ma }}" @selected(old('trang_thai', $baoLoi->trang_thai) === $ma)>{{ $nhan }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="phan_hoi" value="Phản hồi cho người gửi" />
                    <textarea id="phan_hoi" name="phan_hoi" rows="4" maxlength="3000" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('phan_hoi', $baoLoi->phan_hoi) }}</textarea>
                </div>
                <div class="flex items-center gap-4">
                    <x-primary-button>Lưu</x-primary-button>
                    <a href="{{ route('admin.bao-loi.index') }}" class="text-sm text-gray-600 underline">Quay lại</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
