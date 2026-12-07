<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Báo lỗi từ người dùng</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800">{{ session('status') }}</div>
            @endif

            <form method="GET" class="flex flex-wrap items-end gap-3 rounded-lg bg-white p-4 shadow-sm">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Tìm tiêu đề, tên hoặc email người gửi" class="w-72 rounded-md border-gray-300 text-sm shadow-sm">
                <select name="trang_thai" class="rounded-md border-gray-300 text-sm shadow-sm">
                    <option value="">Mọi trạng thái</option>
                    @foreach (\App\Models\BaoLoi::NHAN as $ma => $nhan)
                        <option value="{{ $ma }}" @selected(request('trang_thai') === $ma)>{{ $nhan }}</option>
                    @endforeach
                </select>
                <button class="rounded-md bg-gray-800 px-4 py-2 text-xs font-semibold uppercase text-white hover:bg-gray-700">Lọc</button>
                @if (request()->hasAny(['q', 'trang_thai']))
                    <a href="{{ route('admin.bao-loi.index') }}" class="self-center text-sm text-gray-600 underline">Xóa lọc</a>
                @endif
            </form>

            <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs font-semibold uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Tiêu đề</th>
                            <th class="px-4 py-3">Người gửi</th>
                            <th class="px-4 py-3">Vai trò</th>
                            <th class="px-4 py-3">Ngày gửi</th>
                            <th class="px-4 py-3">Trạng thái</th>
                            <th class="px-4 py-3 text-right"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($baoLoi as $bl)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $bl->tieu_de }}</td>
                                <td class="px-4 py-3">{{ $bl->nguoiGui->ho_ten }} <span class="text-gray-500">{{ $bl->nguoiGui->email }}</span></td>
                                <td class="px-4 py-3">{{ $bl->nguoiGui->vai_tro === 'chu_tro' ? 'Chủ trọ' : 'Khách thuê' }}</td>
                                <td class="px-4 py-3">{{ $bl->ngay_gui->format('H:i d/m/Y') }}</td>
                                <td class="px-4 py-3">@include('partials.badge', ['tt' => $bl->trang_thai, 'nhan' => $bl->nhan()])</td>
                                <td class="px-4 py-3 text-right"><a href="{{ route('admin.bao-loi.show', $bl) }}" class="text-indigo-600 hover:underline">Xử lý</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">Chưa có báo lỗi nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $baoLoi->links() }}
        </div>
    </div>
</x-app-layout>
