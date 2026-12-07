@php
    $nhanVaiTro = ['khach' => 'Khách thuê', 'chu_tro' => 'Chủ trọ'];
    $nhanTt = ['cho_duyet' => 'Chờ duyệt', 'hoat_dong' => 'Hoạt động', 'bi_khoa' => 'Bị khóa'];
@endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tài khoản</h2>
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
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Tìm tên, email, số điện thoại"
                       class="w-64 rounded-md border-gray-300 text-sm shadow-sm">
                <select name="vai_tro" class="rounded-md border-gray-300 text-sm shadow-sm">
                    <option value="">Mọi vai trò</option>
                    @foreach ($nhanVaiTro as $ma => $nhan)
                        <option value="{{ $ma }}" @selected(request('vai_tro') === $ma)>{{ $nhan }}</option>
                    @endforeach
                </select>
                <select name="trang_thai" class="rounded-md border-gray-300 text-sm shadow-sm">
                    <option value="">Mọi trạng thái</option>
                    @foreach ($nhanTt as $ma => $nhan)
                        <option value="{{ $ma }}" @selected(request('trang_thai') === $ma)>{{ $nhan }}</option>
                    @endforeach
                </select>
                <button class="rounded-md bg-gray-800 px-4 py-2 text-xs font-semibold uppercase text-white hover:bg-gray-700">Lọc</button>
                @if (request()->hasAny(['q', 'vai_tro', 'trang_thai']))
                    <a href="{{ route('admin.tai-khoan.index') }}" class="self-center text-sm text-gray-600 underline">Xóa lọc</a>
                @endif
            </form>

            <div class="overflow-x-auto rounded-lg bg-white shadow-sm">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-xs font-semibold uppercase text-gray-500">
                        <tr>
                            <th class="px-4 py-3">Họ tên</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Số điện thoại</th>
                            <th class="px-4 py-3">Vai trò</th>
                            <th class="px-4 py-3">Trạng thái</th>
                            <th class="px-4 py-3">Đăng ký</th>
                            <th class="px-4 py-3 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($taiKhoan as $tk)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $tk->ho_ten }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $tk->email }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $tk->sdt }}</td>
                                <td class="px-4 py-3">{{ $nhanVaiTro[$tk->vai_tro] ?? $tk->vai_tro }}</td>
                                <td class="px-4 py-3">@include('partials.badge', ['tt' => $tk->trang_thai, 'nhan' => $nhanTt[$tk->trang_thai] ?? $tk->trang_thai])</td>
                                <td class="px-4 py-3 text-gray-500">{{ optional($tk->created_at)->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    @if ($tk->trang_thai === 'cho_duyet' && $tk->vai_tro === 'chu_tro')
                                        <form method="POST" action="{{ route('admin.tai-khoan.duyet', $tk) }}" class="inline"
                                              onsubmit="return confirm('Duyệt tài khoản {{ $tk->ho_ten }}?')">
                                            @csrf
                                            <button class="font-medium text-green-700 hover:underline">Duyệt</button>
                                        </form>
                                    @elseif ($tk->trang_thai === 'hoat_dong')
                                        <form method="POST" action="{{ route('admin.tai-khoan.khoa', $tk) }}" class="inline"
                                              onsubmit="return confirm('Khóa tài khoản {{ $tk->ho_ten }}? Họ sẽ không đăng nhập được. Hợp đồng và yêu cầu đang có vẫn giữ nguyên.')">
                                            @csrf
                                            <button class="text-red-600 hover:underline">Khóa</button>
                                        </form>
                                    @elseif ($tk->trang_thai === 'bi_khoa')
                                        <form method="POST" action="{{ route('admin.tai-khoan.mo-khoa', $tk) }}" class="inline"
                                              onsubmit="return confirm('Mở khóa tài khoản {{ $tk->ho_ten }}?')">
                                            @csrf
                                            <button class="text-indigo-600 hover:underline">Mở khóa</button>
                                        </form>
                                    @endif
                                    <a href="{{ route('admin.tai-khoan.mat-khau', $tk) }}" class="ml-3 text-gray-600 hover:underline">Đặt lại mật khẩu</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">Không có tài khoản nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $taiKhoan->links() }}
        </div>
    </div>
</x-app-layout>
