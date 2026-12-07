@php
    $tien = fn ($v) => number_format($v, 0, ',', '.') . ' đ';
    $nhanTt = ['cho_duyet' => 'Chờ duyệt', 'hoat_dong' => 'Hoạt động', 'bi_khoa' => 'Bị khóa'];
@endphp
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Chủ trọ: {{ $chuTro->ho_ten }}</h2>
            @include('partials.badge', ['tt' => $chuTro->trang_thai, 'nhan' => $nhanTt[$chuTro->trang_thai] ?? $chuTro->trang_thai])
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl space-y-6 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-md bg-green-50 p-4 text-sm text-green-800">{{ session('status') }}</div>
            @endif

            <div class="rounded-lg bg-white p-6 shadow-sm">
                <dl class="grid grid-cols-1 gap-3 text-sm sm:grid-cols-2">
                    <div><dt class="text-gray-500">Email</dt><dd class="font-medium">{{ $chuTro->email }}</dd></div>
                    <div><dt class="text-gray-500">Số điện thoại</dt><dd class="font-medium">{{ $chuTro->sdt }}</dd></div>
                    <div><dt class="text-gray-500">Thông tin nhận tiền</dt><dd class="font-medium">{{ $chuTro->daKhaiNhanTien() ? 'Đã khai đủ' : 'Chưa khai đủ (phòng chưa hiển thị với khách)' }}</dd></div>
                    <div><dt class="text-gray-500">Ngày đăng ký</dt><dd class="font-medium">{{ optional($chuTro->created_at)->format('d/m/Y') }}</dd></div>
                </dl>
                <div class="mt-4 flex gap-4 text-sm">
                    <a href="{{ route('admin.tai-khoan.mat-khau', $chuTro) }}" class="text-gray-600 underline">Đặt lại mật khẩu</a>
                    <a href="{{ route('admin.tai-khoan.index', ['q' => $chuTro->email]) }}" class="text-gray-600 underline">Khóa hoặc mở khóa ở trang Tài khoản</a>
                </div>
            </div>

            @if ($thongKe)
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                    <div class="rounded-lg bg-white p-5 shadow-sm"><p class="text-sm text-gray-500">Nhà trọ</p><p class="mt-1 text-2xl font-bold">{{ $thongKe->so_nha_tro }}</p></div>
                    <div class="rounded-lg bg-white p-5 shadow-sm"><p class="text-sm text-gray-500">Phòng</p><p class="mt-1 text-2xl font-bold">{{ $thongKe->so_phong }}</p></div>
                    <div class="rounded-lg bg-white p-5 shadow-sm"><p class="text-sm text-gray-500">Đang thuê</p><p class="mt-1 text-2xl font-bold">{{ $thongKe->so_phong_dang_thue }}</p></div>
                    <div class="rounded-lg bg-white p-5 shadow-sm"><p class="text-sm text-gray-500">Hợp đồng hiệu lực</p><p class="mt-1 text-2xl font-bold">{{ $thongKe->so_hop_dong_hieu_luc }}</p></div>
                </div>
            @endif

            <div class="rounded-lg bg-white shadow-sm">
                <h3 class="border-b border-gray-100 px-6 py-4 font-semibold text-gray-900">Nhà trọ</h3>
                <table class="min-w-full divide-y divide-gray-100 text-sm">
                    <thead class="text-left text-xs font-semibold uppercase text-gray-500">
                        <tr><th class="px-6 py-2">Tên</th><th class="px-6 py-2">Địa chỉ</th><th class="px-6 py-2 text-right">Phòng</th><th class="px-6 py-2 text-right">Đang thuê</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($nhaTro as $nt)
                            <tr>
                                <td class="px-6 py-2 font-medium">{{ $nt->ten }}</td>
                                <td class="px-6 py-2 text-gray-600">{{ $nt->dia_chi }}</td>
                                <td class="px-6 py-2 text-right">{{ $nt->phong_count }}</td>
                                <td class="px-6 py-2 text-right">{{ $nt->phong_dang_thue_count }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-6 py-6 text-center text-gray-500">Chưa có nhà trọ.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="rounded-lg bg-white p-6 shadow-sm">
                <h3 class="mb-1 font-semibold text-gray-900">Doanh thu 12 tháng gần nhất</h3>
                <p class="mb-3 text-xs text-gray-500">Tổng các khoản thanh toán hóa đơn đã xác nhận trong tháng, không tính tiền cọc.</p>
                <table class="min-w-full text-sm">
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($dsThang as $t)
                            @php $v = $theoThang[$t] ?? 0; @endphp
                            <tr>
                                <td class="w-24 py-2 pr-4 font-medium">{{ \Illuminate\Support\Carbon::createFromFormat('Y-m-d', $t . '-01')->format('m/Y') }}</td>
                                <td class="w-40 py-2 pr-4 text-right">{{ $tien($v) }}</td>
                                <td class="py-2"><div class="h-3 rounded bg-gray-100"><div class="h-3 rounded bg-green-500" style="width: {{ round($v * 100 / $maxThang) }}%"></div></div></td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot><tr class="border-t border-gray-300 font-semibold"><td class="py-2 pr-4">Tổng</td><td class="py-2 pr-4 text-right">{{ $tien($tongDoanhThu) }}</td><td></td></tr></tfoot>
                </table>
            </div>

            <a href="{{ route('admin.chu-tro.index') }}" class="text-sm text-gray-600 underline">&larr; Danh sách chủ trọ</a>
        </div>
    </div>
</x-app-layout>
