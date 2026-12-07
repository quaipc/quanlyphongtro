@php
    $tien = fn ($v) => number_format($v, 0, ',', '.') . ' đ';
    $nhanTt = ['cho_duyet' => 'Chờ duyệt', 'hoat_dong' => 'Hoạt động', 'bi_khoa' => 'Bị khóa'];
@endphp
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Chủ trọ</h2>
            <a href="{{ route('admin.chu-tro.create') }}" class="inline-flex items-center rounded-md bg-gray-800 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-gray-700">+ Tạo chủ trọ</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800">{{ session('status') }}</div>
            @endif
            @if (session('loi'))
                <div class="rounded-md bg-red-50 p-4 text-sm text-red-800">{{ session('loi') }}</div>
            @endif

            <form method="GET" class="flex flex-wrap items-end gap-3 rounded-lg bg-white p-4 shadow-sm">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Tìm tên hoặc email" class="w-64 rounded-md border-gray-300 text-sm shadow-sm">
                <select name="trang_thai" class="rounded-md border-gray-300 text-sm shadow-sm">
                    <option value="">Mọi trạng thái</option>
                    @foreach ($nhanTt as $ma => $nhan)
                        <option value="{{ $ma }}" @selected(request('trang_thai') === $ma)>{{ $nhan }}</option>
                    @endforeach
                </select>
                <button class="rounded-md bg-gray-800 px-4 py-2 text-xs font-semibold uppercase text-white hover:bg-gray-700">Lọc</button>
                @if (request()->hasAny(['q', 'trang_thai']))
                    <a href="{{ route('admin.chu-tro.index') }}" class="self-center text-sm text-gray-600 underline">Xóa lọc</a>
                @endif
            </form>

            <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs font-semibold uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Chủ trọ</th>
                            <th class="px-4 py-3">Trạng thái</th>
                            <th class="px-4 py-3 text-right">Nhà trọ</th>
                            <th class="px-4 py-3 text-right">Phòng</th>
                            <th class="px-4 py-3 text-right">Đang thuê</th>
                            <th class="px-4 py-3 text-right">HĐ hiệu lực</th>
                            @foreach ($dsThang as $t)
                                <th class="px-4 py-3 text-right">DT {{ \Illuminate\Support\Carbon::createFromFormat('Y-m-d', $t . '-01')->format('m/Y') }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($chuTro as $c)
                            <tr>
                                <td class="px-4 py-3">
                                    <a href="{{ route('admin.chu-tro.show', $c->chu_tro_id) }}" class="font-medium text-indigo-600 hover:underline">{{ $c->ho_ten }}</a>
                                    <p class="text-gray-500">{{ $c->email }}</p>
                                </td>
                                <td class="px-4 py-3">@include('partials.badge', ['tt' => $c->trang_thai_tai_khoan, 'nhan' => $nhanTt[$c->trang_thai_tai_khoan] ?? $c->trang_thai_tai_khoan])</td>
                                <td class="px-4 py-3 text-right">{{ $c->so_nha_tro }}</td>
                                <td class="px-4 py-3 text-right">{{ $c->so_phong }}</td>
                                <td class="px-4 py-3 text-right">{{ $c->so_phong_dang_thue }}</td>
                                <td class="px-4 py-3 text-right">{{ $c->so_hop_dong_hieu_luc }}</td>
                                @foreach ($dsThang as $t)
                                    <td class="px-4 py-3 text-right">{{ $tien($doanhThu[$c->chu_tro_id][$t] ?? 0) }}</td>
                                @endforeach
                            </tr>
                        @empty
                            <tr><td colspan="{{ 6 + count($dsThang) }}" class="px-4 py-8 text-center text-gray-500">Không có chủ trọ nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <p class="text-xs text-gray-500">Doanh thu (DT) là tổng các khoản thanh toán hóa đơn đã xác nhận trong tháng, không tính tiền cọc. Số liệu chỉ để xem.</p>
            {{ $chuTro->links() }}
        </div>
    </div>
</x-app-layout>
