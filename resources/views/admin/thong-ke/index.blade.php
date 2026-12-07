@php
    $tien = fn ($v) => number_format($v, 0, ',', '.') . ' đ';
    $phanTram = fn ($so) => $tongPhong > 0 ? round($so * 100 / $tongPhong) : 0;
    $nhanHd = ['cho_ky' => 'Chờ ký', 'hieu_luc' => 'Đang hiệu lực', 'cho_thanh_ly' => 'Chờ thanh lý', 'da_thanh_ly' => 'Đã thanh lý', 'da_huy' => 'Đã hủy'];
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Thống kê toàn hệ thống</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <div class="rounded-lg bg-white p-5 shadow-sm"><p class="text-sm text-gray-500">Chủ trọ hoạt động</p><p class="mt-1 text-2xl font-bold">{{ $soChuTro }}</p></div>
                <div class="rounded-lg bg-white p-5 shadow-sm"><p class="text-sm text-gray-500">Khách hoạt động</p><p class="mt-1 text-2xl font-bold">{{ $soKhach }}</p></div>
                <div class="rounded-lg bg-white p-5 shadow-sm"><p class="text-sm text-gray-500">Nhà trọ</p><p class="mt-1 text-2xl font-bold">{{ $soNhaTro }}</p></div>
                <div class="rounded-lg bg-white p-5 shadow-sm"><p class="text-sm text-gray-500">Phòng</p><p class="mt-1 text-2xl font-bold">{{ $tongPhong }}</p></div>
                <a href="{{ route('admin.tai-khoan.index', ['trang_thai' => 'cho_duyet']) }}" class="rounded-lg bg-white p-5 shadow-sm hover:shadow-md">
                    <p class="text-sm text-gray-500">Tài khoản chờ duyệt</p>
                    <p class="mt-1 text-2xl font-bold {{ $choDuyet > 0 ? 'text-amber-600' : '' }}">{{ $choDuyet }}</p>
                </a>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <h3 class="mb-3 font-semibold text-gray-900">Tình trạng phòng</h3>
                    @foreach ([['Đang thuê (gồm chờ trả phòng)', $dangThue, 'bg-blue-500'], ['Trống', $trong, 'bg-green-500'], ['Đã giữ chỗ', $giuCho, 'bg-yellow-400'], ['Bảo trì', $baoTri, 'bg-gray-400']] as [$nhan, $so, $mau])
                        <div class="mb-3">
                            <div class="mb-1 flex justify-between text-sm"><span>{{ $nhan }}</span><span class="font-medium">{{ $so }} ({{ $phanTram($so) }}%)</span></div>
                            <div class="h-2 rounded bg-gray-100"><div class="h-2 rounded {{ $mau }}" style="width: {{ $phanTram($so) }}%"></div></div>
                        </div>
                    @endforeach
                </div>

                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <h3 class="mb-3 font-semibold text-gray-900">Hợp đồng</h3>
                    <dl class="divide-y divide-gray-100 text-sm">
                        @foreach ($nhanHd as $ma => $nhan)
                            <div class="flex justify-between py-2"><dt class="text-gray-500">{{ $nhan }}</dt><dd class="font-medium">{{ $demHopDong[$ma] ?? 0 }}</dd></div>
                        @endforeach
                    </dl>
                    <p class="mt-3 text-xs text-gray-500">Tài khoản bị khóa: {{ $biKhoa }}. Quản trị viên chỉ xem, không sửa dữ liệu của chủ trọ.</p>
                </div>
            </div>

            <div class="rounded-lg bg-white p-6 shadow-sm">
                <form method="GET" class="mb-4 flex flex-wrap items-end gap-3">
                    <h3 class="mr-auto font-semibold text-gray-900">Doanh thu tổng hợp theo tháng</h3>
                    <input type="date" name="tu" value="{{ $tu->format('Y-m-d') }}" class="rounded-md border-gray-300 text-sm shadow-sm">
                    <input type="date" name="den" value="{{ $den->format('Y-m-d') }}" class="rounded-md border-gray-300 text-sm shadow-sm">
                    <button class="rounded-md bg-gray-800 px-4 py-2 text-xs font-semibold uppercase text-white hover:bg-gray-700">Xem</button>
                </form>
                @if ($errors->any())
                    <p class="mb-3 text-sm text-red-700">{{ $errors->first() }}</p>
                @endif
                <p class="mb-3 text-xs text-gray-500">Doanh thu là tiền thực thu từ hóa đơn của mọi chủ trọ (chuyển khoản, tiền mặt, trừ cọc), tính theo tháng thu tiền.</p>
                <table class="min-w-full text-sm">
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($theoThang as $thang => $tong)
                            <tr>
                                <td class="w-28 py-2 pr-4 font-medium">{{ \Illuminate\Support\Carbon::createFromFormat('Y-m-d', $thang . '-01')->format('m/Y') }}</td>
                                <td class="w-44 py-2 pr-4 text-right">{{ $tien($tong) }}</td>
                                <td class="py-2"><div class="h-3 rounded bg-gray-100"><div class="h-3 rounded bg-green-500" style="width: {{ round($tong * 100 / $maxThang) }}%"></div></div></td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot><tr class="border-t border-gray-300 font-semibold"><td class="py-2 pr-4">Tổng</td><td class="py-2 pr-4 text-right">{{ $tien($tongDoanhThu) }}</td><td></td></tr></tfoot>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
