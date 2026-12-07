<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Báo lỗi phần mềm</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl space-y-6 sm:px-6 lg:px-8">
            @if (session('status') && auth()->user()->laChuTro())
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="rounded-md bg-red-50 p-4 text-sm text-red-800">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('bao-loi.store') }}" enctype="multipart/form-data" class="space-y-4 rounded-lg bg-white p-6 shadow-sm">
                @csrf
                <h3 class="font-semibold text-gray-900">Gửi báo lỗi mới</h3>
                <p class="text-sm text-gray-500">Gặp lỗi khi dùng website? Mô tả lỗi để quản trị viên xử lý. Có thể đính kèm ảnh chụp màn hình.</p>

                <div>
                    <x-input-label for="tieu_de" value="Tiêu đề" />
                    <x-text-input id="tieu_de" name="tieu_de" type="text" class="mt-1 block w-full" :value="old('tieu_de')" maxlength="150" required />
                </div>
                <div>
                    <x-input-label for="mo_ta" value="Mô tả lỗi (bạn đã làm gì, thấy gì)" />
                    <textarea id="mo_ta" name="mo_ta" rows="5" maxlength="3000" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('mo_ta') }}</textarea>
                </div>
                <div>
                    <x-input-label for="anh" value="Ảnh chụp màn hình (không bắt buộc, tối đa 3MB)" />
                    <input id="anh" name="anh" type="file" accept="image/jpeg,image/png,image/webp" class="mt-1 block w-full text-sm text-gray-700">
                </div>
                <x-primary-button>Gửi báo lỗi</x-primary-button>
            </form>

            <div class="rounded-lg bg-white shadow-sm">
                <h3 class="border-b border-gray-100 px-6 py-4 font-semibold text-gray-900">Báo lỗi đã gửi</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-left text-xs font-semibold uppercase text-gray-500">
                            <tr>
                                <th class="px-4 py-3">Tiêu đề</th>
                                <th class="px-4 py-3">Ngày gửi</th>
                                <th class="px-4 py-3">Trạng thái</th>
                                <th class="px-4 py-3">Phản hồi của quản trị viên</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($baoLoi as $bl)
                                <tr class="align-top">
                                    <td class="px-4 py-3">
                                        <p class="font-medium">{{ $bl->tieu_de }}</p>
                                        <p class="text-gray-500">{{ \Illuminate\Support\Str::limit($bl->mo_ta, 120) }}</p>
                                        @if ($bl->anh_chup)
                                            <a href="{{ route('bao-loi.anh', $bl) }}" target="_blank" class="text-xs text-indigo-600 underline">Xem ảnh đính kèm</a>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">{{ $bl->ngay_gui->format('H:i d/m/Y') }}</td>
                                    <td class="px-4 py-3">@include('partials.badge', ['tt' => $bl->trang_thai, 'nhan' => $bl->nhan()])</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $bl->phan_hoi ?: '—' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-4 py-8 text-center text-gray-500">Bạn chưa gửi báo lỗi nào.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            {{ $baoLoi->links() }}
        </div>
    </div>
</x-app-layout>
