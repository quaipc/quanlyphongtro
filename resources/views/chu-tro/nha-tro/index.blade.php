@php $user = auth()->user(); @endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Nhà trọ và thông tin nhận tiền</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl space-y-6 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800">{{ session('status') }}</div>
            @endif
            @if (session('loi'))
                <div class="rounded-md bg-red-50 p-4 text-sm text-red-800">{{ session('loi') }}</div>
            @endif
            @if ($errors->any())
                <div class="rounded-md bg-red-50 p-4 text-sm text-red-800">{{ $errors->first() }}</div>
            @endif

            {{-- Thông tin nhận tiền --}}
            <form method="POST" action="{{ route('chutro.nhan-tien.update') }}" class="rounded-lg bg-white p-6 shadow-sm">
                @csrf @method('PUT')
                <div class="mb-1 flex items-center justify-between">
                    <h3 class="font-semibold text-gray-900">Thông tin nhận tiền</h3>
                    @if ($user->daKhaiNhanTien())
                        <span class="rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800">Đã khai đủ</span>
                    @else
                        <span class="rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-800">Chưa khai đủ</span>
                    @endif
                </div>
                <p class="mb-4 text-sm text-gray-500">Khách chuyển tiền cọc và tiền phòng vào tài khoản này. Chưa khai đủ thì phòng của bạn chưa hiển thị với khách.</p>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div>
                        <x-input-label for="ngan_hang" value="Ngân hàng" />
                        <x-text-input id="ngan_hang" name="ngan_hang" type="text" class="mt-1 block w-full" :value="old('ngan_hang', $user->ngan_hang)" required />
                    </div>
                    <div>
                        <x-input-label for="so_tai_khoan" value="Số tài khoản" />
                        <x-text-input id="so_tai_khoan" name="so_tai_khoan" type="text" class="mt-1 block w-full" :value="old('so_tai_khoan', $user->so_tai_khoan)" required />
                    </div>
                    <div>
                        <x-input-label for="chu_tai_khoan" value="Chủ tài khoản" />
                        <x-text-input id="chu_tai_khoan" name="chu_tai_khoan" type="text" class="mt-1 block w-full" :value="old('chu_tai_khoan', $user->chu_tai_khoan)" required />
                    </div>
                </div>
                <div class="mt-4"><x-primary-button>Lưu thông tin nhận tiền</x-primary-button></div>
            </form>

            {{-- Danh sách nhà trọ --}}
            <div class="rounded-lg bg-white shadow-sm">
                <h3 class="border-b border-gray-100 px-6 py-4 font-semibold text-gray-900">Nhà trọ của bạn</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-left text-xs font-semibold uppercase text-gray-500">
                            <tr>
                                <th class="px-4 py-3">Tên nhà trọ</th>
                                <th class="px-4 py-3">Địa chỉ</th>
                                <th class="px-4 py-3">Số phòng</th>
                                <th class="px-4 py-3 text-right">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($nhaTro as $nt)
                                <tr>
                                    <td class="px-4 py-3"><input form="sua-{{ $nt->id }}" type="text" name="ten" value="{{ $nt->ten }}" maxlength="100" required class="w-full rounded-md border-gray-300 text-sm shadow-sm"></td>
                                    <td class="px-4 py-3"><input form="sua-{{ $nt->id }}" type="text" name="dia_chi" value="{{ $nt->dia_chi }}" maxlength="255" required class="w-full rounded-md border-gray-300 text-sm shadow-sm"></td>
                                    <td class="px-4 py-3">{{ $nt->phong_count }}</td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <button form="sua-{{ $nt->id }}" class="text-indigo-600 hover:underline">Lưu</button>
                                        @if ($nt->phong_count === 0)
                                            <form method="POST" action="{{ route('chutro.nha-tro.destroy', $nt) }}" class="ml-3 inline"
                                                  onsubmit="return confirm('Xóa nhà trọ {{ $nt->ten }}?')">
                                                @csrf @method('DELETE')
                                                <button class="text-red-600 hover:underline">Xóa</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-4 py-8 text-center text-gray-500">Bạn chưa có nhà trọ nào. Hãy thêm nhà trọ để bắt đầu thêm phòng.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @foreach ($nhaTro as $nt)
                    <form method="POST" action="{{ route('chutro.nha-tro.update', $nt) }}" id="sua-{{ $nt->id }}">@csrf @method('PUT')</form>
                @endforeach

                <form method="POST" action="{{ route('chutro.nha-tro.store') }}" class="grid grid-cols-1 gap-3 border-t border-gray-100 p-4 sm:grid-cols-[1fr_2fr_auto]">
                    @csrf
                    <input type="text" name="ten" value="{{ old('ten') }}" maxlength="100" required placeholder="Tên nhà trọ" class="rounded-md border-gray-300 text-sm shadow-sm">
                    <input type="text" name="dia_chi" value="{{ old('dia_chi') }}" maxlength="255" required placeholder="Địa chỉ (số nhà, đường, quận...)" class="rounded-md border-gray-300 text-sm shadow-sm">
                    <button class="rounded-md bg-gray-800 px-4 py-2 text-xs font-semibold uppercase text-white hover:bg-gray-700">Thêm nhà trọ</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
