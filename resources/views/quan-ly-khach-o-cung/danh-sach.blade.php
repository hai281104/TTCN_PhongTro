<!DOCTYPE html>
<html lang="vi" class="h-full bg-zinc-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Quản Lý Khách Ở Cùng - Hệ Thống Quản Lý Nhà Trọ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/quan-ly-khach-o-cung.css') }}">
    <script src="{{ asset('js/them-nhanh-khach.js') }}" defer></script>
    <script src="{{ asset('js/quan-ly-khach-o-cung.js') }}" defer></script>
</head>
<body class="h-full font-sans antialiased text-zinc-900 bg-zinc-50">
    <div class="min-h-full">
        <!-- HEADER -->
        <header class="bg-white border-b border-zinc-200 sticky top-0 z-20">
            <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-zinc-900 text-white flex items-center justify-center font-bold text-sm shadow-xs">
                            QL
                        </div>
                        <div>
                            <h1 class="text-base font-semibold text-zinc-900 leading-tight">Quản Lý Nhà Trọ</h1>
                            <p class="text-xs text-zinc-500">Cổng Quản Trị Chủ Trọ</p>
                        </div>
                    </div>

                    <nav class="hidden md:flex items-center gap-2 pl-4 border-l border-zinc-200">
                        <a href="{{ route('tong-quan.chu-tro') }}"
                            class="px-3 py-1.5 rounded-lg text-xs font-medium text-zinc-600 hover:text-zinc-900 hover:bg-zinc-100 transition-colors">
                            Tổng quan
                        </a>
                        <a href="{{ route('phong-tro.danh-sach') }}"
                            class="px-3 py-1.5 rounded-lg text-xs font-medium text-zinc-600 hover:text-zinc-900 hover:bg-zinc-100 transition-colors">
                            Quản lý phòng
                        </a>
                        <a href="{{ route('khach-thue.danh-sach') }}"
                            class="px-3 py-1.5 rounded-lg text-xs font-medium text-zinc-600 hover:text-zinc-900 hover:bg-zinc-100 transition-colors">
                            Khách thuê
                        </a>
                        <a href="{{ route('hop-dong.danh-sach') }}"
                            class="px-3 py-1.5 rounded-lg text-xs font-medium text-zinc-600 hover:text-zinc-900 hover:bg-zinc-100 transition-colors">
                            Hợp đồng
                        </a>
                        <a href="{{ route('khach-o-cung.danh-sach') }}"
                            class="px-3 py-1.5 rounded-lg text-xs font-medium bg-zinc-900 text-white">
                            Khách ở cùng
                        </a>
                        <a href="{{ route('dich-vu.danh-sach') }}"
                            class="px-3 py-1.5 rounded-lg text-xs font-medium text-zinc-600 hover:text-zinc-900 hover:bg-zinc-100 transition-colors">
                            Dịch vụ
                        </a>
                    </nav>
                </div>

                <div class="flex items-center gap-4">
                    <div class="text-right hidden sm:block">
                        <div class="text-xs font-medium text-zinc-900">{{ Auth::user()->email }}</div>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                            Chủ trọ
                        </span>
                    </div>

                    <form action="{{ route('dang-xuat') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-zinc-300 bg-white hover:bg-zinc-100 text-zinc-700 text-xs font-medium transition-colors shadow-xs">
                            <span>Đăng xuất</span>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <!-- MAIN -->
        <main class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
            <!-- TIÊU ĐỀ & NÚT THAO TÁC -->
            <div class="bg-white border border-zinc-200 rounded-xl p-5 shadow-xs">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-zinc-900">Quản Lý Khách Ở Cùng</h2>
                        <p class="text-xs text-zinc-500 mt-1">
                            Chọn người ở cùng từ hồ sơ khách thuê (hoặc thêm nhanh khách mới) vào các phòng đang thuê còn chỗ trống.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <a href="#khungLichSuCuTru"
                            class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-50 transition-colors shadow-xs">
                            <span>Xem lịch sử ở phòng ({{ $tongLuotDaRoiDi }} lượt đã rời đi)</span>
                        </a>

                        <button type="button" id="nutMoModalThemOCung"
                            class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors shadow-xs">
                            <span>+ Thêm khách ở cùng</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- THÔNG BÁO -->
            @if (session('thongBaoThanhCong'))
                <div class="p-4 rounded-xl border border-emerald-200 bg-emerald-50/70 text-emerald-800 text-xs flex items-center justify-between">
                    <span>{{ session('thongBaoThanhCong') }}</span>
                </div>
            @endif

            @if (session('thongBaoLoi') || $errors->any())
                <div class="p-4 rounded-xl border border-red-200 bg-red-50/70 text-red-800 text-xs space-y-1">
                    @if (session('thongBaoLoi'))
                        <div>{{ session('thongBaoLoi') }}</div>
                    @endif
                    @foreach ($errors->all() as $loi)
                        <div>&bull; {{ $loi }}</div>
                    @endforeach
                </div>
            @endif

            <!-- THẺ KPI -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-xs">
                    <div class="text-xs text-zinc-500">Hợp đồng đang hiệu lực</div>
                    <div class="text-2xl font-bold text-zinc-900 mt-1 tabular-nums">{{ $soHopDongHieuLuc }}</div>
                    <div class="text-[11px] text-zinc-400 mt-1">Phòng đang có người đại diện thuê</div>
                </div>
                <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-xs">
                    <div class="text-xs text-zinc-500">Tổng số khách đang ở cùng</div>
                    <div class="text-2xl font-bold text-sky-700 mt-1 tabular-nums">{{ $tongNguoiOCung }}</div>
                    <div class="text-[11px] text-zinc-400 mt-1">Bạn cùng phòng đang cư trú</div>
                </div>
                <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-xs">
                    <div class="text-xs text-zinc-500">Phòng đang thuê còn chỗ ghép</div>
                    <div class="text-2xl font-bold text-emerald-700 mt-1 tabular-nums">{{ $soPhongConCho }}</div>
                    <div class="text-[11px] text-zinc-400 mt-1">Chưa chạm mức sức chứa tối đa</div>
                </div>
            </div>

            <!-- BỘ LỌC TÌM KIẾM -->
            <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-xs">
                <form action="{{ route('khach-o-cung.danh-sach') }}" method="GET" class="flex flex-wrap items-center gap-3">
                    <input type="text" name="tuKhoa" value="{{ request('tuKhoa') }}"
                        placeholder="Tìm theo số phòng, tên người đại diện, hoặc tên/CCCD/SĐT cư dân..."
                        class="flex-1 min-w-[240px] px-3.5 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-xs text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white">

                    <select name="maPhong"
                        class="px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-xs text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white">
                        <option value="">Tất cả các phòng</option>
                        @foreach ($danhSachPhong as $phongLoc)
                            <option value="{{ $phongLoc->maPhong }}" {{ (string) request('maPhong') === (string) $phongLoc->maPhong ? 'selected' : '' }}>
                                Phòng {{ $phongLoc->soPhong }}{{ $phongLoc->tang ? ' (' . $phongLoc->tang . ')' : '' }}
                            </option>
                        @endforeach
                    </select>

                    <select name="trangThaiCuTru"
                        class="px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-xs text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white">
                        <option value="">Tất cả lịch sử &amp; đang ở</option>
                        <option value="DANG_O" {{ request('trangThaiCuTru') === 'DANG_O' ? 'selected' : '' }}>Đang cư trú</option>
                        <option value="DA_ROI_DI" {{ request('trangThaiCuTru') === 'DA_ROI_DI' ? 'selected' : '' }}>Đã rời đi</option>
                    </select>

                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors">
                        Tìm kiếm
                    </button>
                    @if (request()->anyFilled(['tuKhoa', 'maPhong', 'trangThaiCuTru']))
                        <a href="{{ route('khach-o-cung.danh-sach') }}"
                            class="px-3 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-600 text-xs font-medium hover:bg-zinc-100 transition-colors">
                            Xóa lọc
                        </a>
                    @endif
                </form>
            </div>

            <!-- DANH SÁCH DẠNG BẢNG HÀNG NGANG: PHÒNG / HỢP ĐỒNG & KHÁCH Ở CÙNG -->
            @if ($danhSachHopDong->isEmpty())
                <div class="bg-white border border-zinc-200 rounded-xl p-12 text-center shadow-xs space-y-2">
                    <div class="text-sm font-semibold text-zinc-900">Chưa có hợp đồng đang hiệu lực phù hợp</div>
                    <p class="text-xs text-zinc-500">Hãy ký hợp đồng tại mục <strong>Hợp đồng</strong> trước khi thêm người ở cùng.</p>
                </div>
            @else
                <div class="bg-white border border-zinc-200 rounded-xl overflow-hidden shadow-xs">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-zinc-200 text-xs">
                            <thead class="bg-zinc-50 text-zinc-500 font-medium text-[11px] border-b border-zinc-200">
                                <tr>
                                    <th scope="col" class="px-3 py-2.5 text-left whitespace-nowrap">Phòng & Hợp đồng</th>
                                    <th scope="col" class="px-3 py-2.5 text-left whitespace-nowrap">Đại diện ký HĐ</th>
                                    <th scope="col" class="px-3 py-2.5 text-center whitespace-nowrap">Sức chứa</th>
                                    <th scope="col" class="px-3 py-2.5 text-left whitespace-nowrap">Danh sách khách đang ở cùng</th>
                                    <th scope="col" class="px-3.5 py-2.5 text-right whitespace-nowrap sticky right-0 bg-zinc-50 z-10 shadow-[-6px_0_10px_-4px_rgba(0,0,0,0.06)]">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-200 bg-white">
                                @foreach ($danhSachHopDong as $hd)
                                    @php
                                        $soNguoiHienTai = $hd->cuTruHienTai->count();
                                        $soNguoiToiDa = optional($hd->phongTro)->soNguoiToiDa ?? 1;
                                        $conCho = $soNguoiHienTai < $soNguoiToiDa;
                                        $danhSachOCung = $hd->cuTruHienTai->filter(fn ($ct) => (int) $ct->maKhach !== (int) $hd->maKhach);
                                    @endphp
                                    <tr class="hover:bg-zinc-50/80 transition-colors group">
                                        <td class="px-3 py-2 whitespace-nowrap">
                                            <div class="inline-flex items-baseline gap-1.5">
                                                <a href="{{ route('phong-tro.chi-tiet', $hd->maPhong) }}" class="font-bold text-zinc-900 hover:underline">
                                                    P.{{ optional($hd->phongTro)->soPhong }}
                                                </a>
                                                <a href="{{ route('hop-dong.chi-tiet', $hd->maHopDong) }}" class="text-[11px] text-zinc-500 hover:text-zinc-900 hover:underline">
                                                    (#HD-{{ str_pad($hd->maHopDong, 4, '0', STR_PAD_LEFT) }})
                                                </a>
                                            </div>
                                        </td>

                                        <td class="px-3 py-2 whitespace-nowrap">
                                            @if ($hd->khachThue)
                                                <a href="{{ route('khach-thue.chi-tiet', $hd->maKhach) }}" class="font-medium text-zinc-900 hover:underline">
                                                    {{ $hd->khachThue->hoTen }}
                                                </a>
                                                <span class="text-[11px] text-zinc-400 tabular-nums ml-1">({{ $hd->khachThue->soDienThoai ?: '—' }})</span>
                                            @else
                                                <span class="text-zinc-400 italic">—</span>
                                            @endif
                                        </td>

                                        <td class="px-3 py-2 whitespace-nowrap text-center">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold tabular-nums {{ $conCho ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-zinc-100 text-zinc-700 border border-zinc-200' }}">
                                                {{ $soNguoiHienTai }} / {{ $soNguoiToiDa }} người
                                            </span>
                                        </td>

                                        <td class="px-3 py-2 whitespace-nowrap">
                                            @if ($danhSachOCung->isNotEmpty())
                                                <div class="inline-flex items-center gap-2 flex-nowrap">
                                                    @foreach ($danhSachOCung as $ct)
                                                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-zinc-50 border border-zinc-200">
                                                            <span class="font-semibold text-zinc-900">{{ $ct->tenHienThi }}</span>
                                                            @if ($ct->sdtHienThi)
                                                                <span class="text-[11px] text-zinc-500 tabular-nums">({{ $ct->sdtHienThi }})</span>
                                                            @endif
                                                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-zinc-200/70 text-zinc-700">{{ $ct->quanHeVoiNguoiKy ?: ($ct->ghiChu ?: 'Ở cùng') }}</span>

                                                            <button type="button" data-hanh-dong="sua-o-cung"
                                                                data-ma-o-cung="{{ $ct->maCuTru }}"
                                                                data-ho-ten="{{ $ct->tenHienThi }}"
                                                                data-quan-he="{{ $ct->quanHeVoiNguoiKy ?: $ct->ghiChu }}"
                                                                data-ngay-vao="{{ $ct->ngayVaoO ? \Carbon\Carbon::parse($ct->ngayVaoO)->format('Y-m-d') : '' }}"
                                                                class="nut-thao-tac nut-thao-tac-sua">
                                                                <span>✎ Sửa</span>
                                                            </button>

                                                            <form action="{{ route('khach-o-cung.roi-phong', $ct->maCuTru) }}" method="POST" class="inline">
                                                                @csrf
                                                                @method('PATCH')
                                                                <button type="submit"
                                                                    class="nut-thao-tac nut-thao-tac-xoa">
                                                                    <span>Báo rời đi</span>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="text-zinc-400 italic text-[11px]">Chỉ có người đại diện</span>
                                            @endif
                                        </td>

                                        <td class="px-3.5 py-2 whitespace-nowrap text-right sticky right-0 bg-white group-hover:bg-zinc-50 z-10 shadow-[-6px_0_10px_-4px_rgba(0,0,0,0.06)]">
                                            <div class="nhom-thao-tac">
                                                @if ($conCho)
                                                    <button type="button"
                                                        data-them-o-cung-hop-dong="{{ $hd->maHopDong }}"
                                                        class="nut-thao-tac nut-thao-tac-chinh">
                                                        <span>+ Thêm ở cùng</span>
                                                    </button>
                                                @else
                                                    <span class="px-2 py-1 rounded bg-zinc-100 text-zinc-400 text-[11px]">Đủ người</span>
                                                @endif

                                                <a href="{{ route('hop-dong.chi-tiet', $hd->maHopDong) }}"
                                                    class="nut-thao-tac">
                                                    <span>Hợp đồng</span>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-3">
                    @include('partials.phan-trang-nhanh', ['paginator' => $danhSachHopDong])
                </div>
            @endif

            <!-- BẢNG LỊCH SỬ NGƯỜI Ở THEO PHÒNG & TRA CỨU TẠM TRÚ (CCCD) -->
            <section id="khungLichSuCuTru" class="bg-white border border-zinc-200 rounded-xl overflow-hidden shadow-xs">
                <div class="px-5 py-4 border-b border-zinc-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2 bg-zinc-50/70">
                    <div>
                        <h3 class="text-sm font-semibold text-zinc-900">Lịch sử người ở theo phòng &amp; Tra cứu tạm trú (CCCD)</h3>
                        <p class="text-[11px] text-zinc-500 mt-0.5">
                            Toàn bộ lượt vào ở và rời đi được bảo toàn lịch sử (không xóa cứng) phục vụ đối chiếu công an / tạm trú.
                        </p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-zinc-100 border border-zinc-200 text-[11px] font-medium text-zinc-700 shrink-0">
                        Tổng {{ $danhSachLichSuCuTru->total() }} lượt cư trú
                    </span>
                </div>

                @if ($danhSachLichSuCuTru->isEmpty())
                    <div class="p-8 text-center text-xs text-zinc-500">
                        Không có bản ghi lịch sử cư trú nào phù hợp với điều kiện lọc hiện tại.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-zinc-200 text-xs">
                            <thead class="bg-zinc-50 text-zinc-500 font-medium text-[11px] border-b border-zinc-200">
                                <tr>
                                    <th scope="col" class="px-4 py-2.5 text-left whitespace-nowrap">Phòng &amp; Hợp đồng</th>
                                    <th scope="col" class="px-4 py-2.5 text-left whitespace-nowrap">Họ và tên cư dân</th>
                                    <th scope="col" class="px-4 py-2.5 text-left whitespace-nowrap">Số CCCD &amp; SĐT</th>
                                    <th scope="col" class="px-4 py-2.5 text-left whitespace-nowrap">Vai trò / Quan hệ</th>
                                    <th scope="col" class="px-4 py-2.5 text-left whitespace-nowrap">Ngày vào ở</th>
                                    <th scope="col" class="px-4 py-2.5 text-left whitespace-nowrap">Ngày rời đi</th>
                                    <th scope="col" class="px-4 py-2.5 text-center whitespace-nowrap">Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-200 bg-white">
                                @foreach ($danhSachLichSuCuTru as $ct)
                                    @php
                                        $hdCt = $ct->hopDong;
                                        $phongCt = optional($hdCt)->phongTro;
                                        $laDaiDien = $hdCt && (int) $ct->maKhach === (int) $hdCt->maKhach;
                                    @endphp
                                    <tr class="hover:bg-zinc-50/70 transition-colors">
                                        <td class="px-4 py-2.5 whitespace-nowrap">
                                            @if ($phongCt)
                                                <a href="{{ route('phong-tro.chi-tiet', $phongCt->maPhong) }}" class="font-bold text-zinc-900 hover:underline">
                                                    P.{{ $phongCt->soPhong }}
                                                </a>
                                            @else
                                                <span class="font-bold text-zinc-900">—</span>
                                            @endif
                                            @if ($hdCt)
                                                <a href="{{ route('hop-dong.chi-tiet', $hdCt->maHopDong) }}" class="text-[11px] text-sky-700 hover:underline ml-1">
                                                    #HD-{{ str_pad($hdCt->maHopDong, 4, '0', STR_PAD_LEFT) }}
                                                </a>
                                            @endif
                                        </td>
                                        <td class="px-4 py-2.5 whitespace-nowrap">
                                            @if ($ct->khachThue)
                                                <a href="{{ route('khach-thue.chi-tiet', $ct->maKhach) }}" class="font-semibold text-zinc-900 hover:text-sky-700 hover:underline">
                                                    {{ $ct->tenHienThi }}
                                                </a>
                                            @else
                                                <span class="font-semibold text-zinc-900">{{ $ct->tenHienThi }}</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-2.5 whitespace-nowrap tabular-nums text-zinc-700">
                                            <div>CCCD: <strong>{{ $ct->cccdHienThi ?: '—' }}</strong></div>
                                            <div class="text-[11px] text-zinc-500">SĐT: {{ $ct->sdtHienThi ?: '—' }}</div>
                                        </td>
                                        <td class="px-4 py-2.5 text-zinc-700">
                                            @if ($laDaiDien)
                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-indigo-50 text-indigo-700 border border-indigo-200">
                                                    Người đại diện
                                                </span>
                                            @else
                                                <span>{{ $ct->quanHeVoiNguoiKy ?: 'Bạn cùng phòng' }}</span>
                                            @endif
                                            @if ($ct->ghiChu && $ct->ghiChu !== $ct->quanHeVoiNguoiKy)
                                                <div class="text-[11px] text-zinc-500 mt-0.5">{{ $ct->ghiChu }}</div>
                                            @endif
                                        </td>
                                        <td class="px-4 py-2.5 whitespace-nowrap tabular-nums text-zinc-600">
                                            {{ $ct->ngayVaoO ? \Carbon\Carbon::parse($ct->ngayVaoO)->format('d/m/Y') : '—' }}
                                        </td>
                                        <td class="px-4 py-2.5 whitespace-nowrap tabular-nums text-zinc-600">
                                            {{ $ct->ngayRoiDi ? \Carbon\Carbon::parse($ct->ngayRoiDi)->format('d/m/Y') : 'Đang ở' }}
                                        </td>
                                        <td class="px-4 py-2.5 text-center whitespace-nowrap">
                                            @if ($ct->ngayRoiDi === null)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    Đang cư trú
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-zinc-100 text-zinc-600 border border-zinc-200">
                                                    Đã rời đi
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="px-4 py-3 border-t border-zinc-200 bg-zinc-50/50">
                        @include('partials.phan-trang-nhanh', ['paginator' => $danhSachLichSuCuTru])
                    </div>
                @endif
            </section>
        </main>
    </div>

    <!-- MODAL THÊM KHÁCH Ở CÙNG -->
    <div id="modalThemNguoiOCung" class="hop-thoai-modal modal-an fixed inset-0 z-50 bg-zinc-900/60 backdrop-blur-xs items-center justify-center p-4">
        <div class="chuyen-dong-modal khung-bieu-mau-dep bg-white rounded-2xl border border-zinc-200 shadow-2xl max-w-2xl w-full max-h-[92vh] flex flex-col overflow-hidden">
            <!-- Đầu hộp thoại -->
            <div class="px-6 py-4 bg-zinc-50 border-b border-zinc-200 flex items-center justify-between gap-4 shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-xl bg-zinc-900 text-white flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-sm font-semibold text-zinc-900 leading-tight">Thêm khách ở cùng vào phòng</h3>
                        <p class="text-[11px] text-zinc-500 mt-0.5 truncate">
                            Chỉ hiển thị phòng đang thuê còn chỗ trống; lấy thông tin từ hồ sơ khách thuê hoặc thêm mới nhanh.
                        </p>
                    </div>
                </div>
                <button type="button" data-dong-modal title="Đóng hộp thoại"
                    class="w-8 h-8 rounded-lg text-zinc-400 hover:text-zinc-700 hover:bg-zinc-200/60 flex items-center justify-center transition-colors shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="bieuMauThemOCung" action="{{ route('khach-o-cung.tao-moi') }}" method="POST" novalidate class="flex flex-col flex-1 min-h-0 overflow-hidden">
                @csrf

                <!-- Thân hộp thoại có thể cuộn -->
                <div id="noiDungModalThemOCung" class="px-6 py-5 overflow-y-auto flex-1 space-y-4 text-xs">
                    <div id="loiBieuMauThemOCung" class="hidden p-3 rounded-xl border border-red-200 bg-red-50 text-red-700 text-xs space-y-1"></div>

                    <!-- BƯỚC 1: CHỌN PHÒNG ĐANG THUÊ CÒN CHỖ TRỐNG -->
                    <div class="bg-zinc-50 rounded-xl border border-zinc-200 p-4 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="w-5 h-5 rounded-full bg-zinc-900 text-white text-[10px] font-bold inline-flex items-center justify-center shrink-0">1</span>
                                <span class="font-semibold text-zinc-900">
                                    Chọn phòng đang thuê còn chỗ trống <span class="text-red-500">*</span>
                                </span>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-medium {{ $danhSachHopDongConCho->isNotEmpty() ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                {{ $danhSachHopDongConCho->count() }} phòng còn chỗ
                            </span>
                        </div>

                        <div class="relative hop-chon-tim-kiem" id="hopChonPhongOCung">
                            <input type="hidden" name="maHopDong" id="maHopDongOCung"
                                data-du-lieu-phong='@json($duLieuPhongConCho)'
                                value="">

                            <button type="button"
                                class="nut-kich-hoat-chon w-full px-3.5 py-2 text-left flex items-center justify-between gap-2">
                                <span class="nhan-hien-thi text-zinc-400 truncate">Chọn phòng đang thuê còn chỗ trống...</span>
                                <svg class="bieu-tuong-mui-ten w-4 h-4 text-zinc-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div class="bang-lua-chon hidden absolute left-0 right-0 z-40 mt-1.5 flex flex-col overflow-hidden">
                                <div class="p-2.5 border-b border-zinc-100 bg-zinc-50">
                                    <div class="relative">
                                        <input type="text"
                                            class="o-nhap-tim-kiem w-full px-3 py-1.5 pl-8 bg-white border border-zinc-200 rounded-lg text-xs text-zinc-900 placeholder:text-zinc-400"
                                            placeholder="Gõ số phòng, tầng hoặc tên người đại diện...">
                                        <svg class="w-3.5 h-3.5 text-zinc-400 absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                        </svg>
                                    </div>
                                </div>

                                <div class="danh-sach-muc overflow-y-auto max-h-52 divide-y divide-zinc-100">
                                    @foreach ($danhSachHopDongConCho as $hd)
                                        @php
                                            $soPhong = optional($hd->phongTro)->soPhong ?: '—';
                                            $tangPhong = optional($hd->phongTro)->tang ?: 'Tầng 1';
                                            $tenLoaiPhong = optional(optional($hd->phongTro)->loaiPhong)->tenLoaiPhong ?: 'Tiêu chuẩn';
                                            $tenDaiDien = optional($hd->khachThue)->hoTen ?: 'Chưa rõ';
                                            $soNguoiHienTai = $hd->cuTruHienTai->count();
                                            $soNguoiToiDa = optional($hd->phongTro)->soNguoiToiDa ?? 1;
                                            $soChoConTrong = max(0, $soNguoiToiDa - $soNguoiHienTai);
                                        @endphp
                                        <div class="muc-lua-chon cursor-pointer flex items-center justify-between gap-3"
                                            data-gia-tri="{{ $hd->maHopDong }}"
                                            data-nhan="Phòng {{ $soPhong }} · {{ $tangPhong }} — Còn {{ $soChoConTrong }}/{{ $soNguoiToiDa }} chỗ"
                                            data-tim-kiem="Phòng {{ $soPhong }} {{ $soPhong }} {{ $tangPhong }} {{ $tenLoaiPhong }} {{ $tenDaiDien }}">
                                            <div class="min-w-0">
                                                <div class="flex items-center gap-1.5 flex-wrap">
                                                    <span class="font-semibold text-zinc-900">Phòng {{ $soPhong }}</span>
                                                    <span class="px-1.5 py-0.5 rounded bg-zinc-100 text-zinc-600 text-[10px] font-medium">{{ $tangPhong }}</span>
                                                </div>
                                                <div class="text-[11px] text-zinc-500 mt-0.5 truncate">
                                                    {{ $tenLoaiPhong }} &middot; Đại diện: {{ $tenDaiDien }}
                                                </div>
                                            </div>
                                            <div class="text-right shrink-0 space-y-0.5">
                                                <div>
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-semibold">
                                                        Còn {{ $soChoConTrong }}/{{ $soNguoiToiDa }} chỗ
                                                    </span>
                                                </div>
                                                <div class="text-[11px] font-medium text-zinc-700 tabular-nums">
                                                    {{ number_format($hd->giaThueChot, 0, ',', '.') }} đ
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="thong-bao-khong-tim-thay hidden p-4 text-center text-xs text-zinc-400 italic">
                                    Không tìm thấy phòng phù hợp
                                </div>
                            </div>
                        </div>

                        @if ($danhSachHopDongConCho->isEmpty())
                            <div class="p-3 rounded-lg border border-amber-200 bg-amber-50 text-amber-800 text-[11px]">
                                Tất cả phòng đang thuê hiện đã đủ số người tối đa.
                            </div>
                        @endif

                        <!-- Khung xem thông tin chi tiết phòng đã chọn -->
                        <div id="khungThongTinPhongChon" class="hidden the-xem-truoc-phong bg-white rounded-xl border border-zinc-200 p-3.5 space-y-3"></div>
                    </div>

                    <!-- BƯỚC 2: CHỌN KHÁCH THUÊ Ở CÙNG -->
                    <div class="bg-zinc-50 rounded-xl border border-zinc-200 p-4 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="w-5 h-5 rounded-full bg-zinc-900 text-white text-[10px] font-bold inline-flex items-center justify-center shrink-0">2</span>
                                <span class="font-semibold text-zinc-900">
                                    Chọn khách thuê ở cùng <span class="text-red-500">*</span>
                                </span>
                            </div>
                            <span id="demKhachCoTheThem" class="text-[11px] text-zinc-500 font-medium">
                                {{ $danhSachKhachCoTheThem->count() }} hồ sơ sẵn có
                            </span>
                        </div>

                        <div class="flex items-stretch gap-2">
                            <div class="relative hop-chon-tim-kiem flex-1 min-w-0" id="hopChonKhachOCung">
                                <input type="hidden" name="maKhach" id="maKhachOCungThem"
                                    data-du-lieu-khach='@json($duLieuKhachCoTheThem)'
                                    value="">

                                <button type="button"
                                    class="nut-kich-hoat-chon w-full px-3.5 py-2 text-left flex items-center justify-between gap-2">
                                    <span class="nhan-hien-thi text-zinc-400 truncate">Chọn khách thuê chưa ở phòng nào...</span>
                                    <svg class="bieu-tuong-mui-ten w-4 h-4 text-zinc-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>

                                <div class="bang-lua-chon hidden absolute left-0 right-0 z-40 mt-1.5 flex flex-col overflow-hidden">
                                    <div class="p-2.5 border-b border-zinc-100 bg-zinc-50">
                                        <div class="relative">
                                            <input type="text"
                                                class="o-nhap-tim-kiem w-full px-3 py-1.5 pl-8 bg-white border border-zinc-200 rounded-lg text-xs text-zinc-900 placeholder:text-zinc-400"
                                                placeholder="Gõ họ tên, SĐT hoặc số CCCD...">
                                            <svg class="w-3.5 h-3.5 text-zinc-400 absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                            </svg>
                                        </div>
                                    </div>

                                    <div class="danh-sach-muc overflow-y-auto max-h-52 divide-y divide-zinc-100">
                                        @php
                                            $bangGioiTinh = ['NAM' => 'Nam', 'NU' => 'Nữ', 'KHAC' => 'Khác'];
                                        @endphp
                                        @foreach ($danhSachKhachCoTheThem as $k)
                                            @php
                                                $cacTuTen = preg_split('/\s+/u', trim((string) $k->hoTen), -1, PREG_SPLIT_NO_EMPTY);
                                                $tuCuoi = $cacTuTen ? end($cacTuTen) : $k->hoTen;
                                                $chuCaiDau = mb_strtoupper(mb_substr((string) $tuCuoi, 0, 1, 'UTF-8'), 'UTF-8');
                                                $gioiTinhHienThi = $bangGioiTinh[$k->gioiTinh] ?? 'Nam';
                                                $ngaySinhHienThi = $k->ngaySinh ? \Carbon\Carbon::parse($k->ngaySinh)->format('d/m/Y') : 'Chưa rõ';
                                                $nhanKhach = $k->hoTen . ($k->soDienThoai ? ' · ' . $k->soDienThoai : '');
                                            @endphp
                                            <div class="muc-lua-chon cursor-pointer flex items-center justify-between gap-3"
                                                data-gia-tri="{{ $k->maKhach }}"
                                                data-nhan="{{ $nhanKhach }}"
                                                data-tim-kiem="{{ $k->hoTen }} {{ $k->soDienThoai }} {{ $k->soCCCD }}">
                                                <div class="flex items-center gap-2.5 min-w-0">
                                                    <span class="anh-dai-dien-chu">{{ $chuCaiDau }}</span>
                                                    <div class="min-w-0">
                                                        <div class="font-semibold text-zinc-900 truncate">{{ $k->hoTen }}</div>
                                                        <div class="text-[11px] text-zinc-500">{{ $gioiTinhHienThi }} &middot; {{ $ngaySinhHienThi }}</div>
                                                    </div>
                                                </div>
                                                <div class="text-right shrink-0">
                                                    @php
                                                        $coSdt = trim((string) $k->soDienThoai) !== '';
                                                        $coCccd = trim((string) $k->soCCCD) !== '';
                                                    @endphp
                                                    @if ($coSdt && $coCccd)
                                                        <div class="text-[11px] font-medium text-zinc-800 tabular-nums">{{ $k->soDienThoai }}</div>
                                                        <div class="text-[10px] text-zinc-500 tabular-nums">CCCD: {{ $k->soCCCD }}</div>
                                                    @elseif ($coSdt && !$coCccd)
                                                        <div class="text-[11px] font-medium text-zinc-800 tabular-nums">{{ $k->soDienThoai }}</div>
                                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-[10px] font-medium">
                                                            Thiếu CCCD
                                                        </span>
                                                    @elseif (!$coSdt && $coCccd)
                                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-[10px] font-medium">
                                                            Thiếu SĐT
                                                        </span>
                                                        <div class="text-[10px] text-zinc-500 tabular-nums mt-0.5">CCCD: {{ $k->soCCCD }}</div>
                                                    @else
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-[10px] font-medium">
                                                            Thiếu SĐT &amp; CCCD
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="thong-bao-khong-tim-thay hidden p-4 text-center text-xs text-zinc-400 italic">
                                        Không tìm thấy khách thuê phù hợp
                                    </div>

                                    <div class="p-2 border-t border-zinc-100 bg-zinc-50">
                                        <button type="button" data-mo-them-nhanh-khach="maKhachOCungThem" data-bat-buoc-dinh-danh="1"
                                            class="w-full py-1.5 px-3 rounded-lg text-left text-[11px] font-semibold text-sky-700 hover:bg-white transition-colors">
                                            + Không thấy khách? Thêm hồ sơ khách thuê mới
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <button type="button"
                                data-mo-them-nhanh-khach="maKhachOCungThem"
                                data-bat-buoc-dinh-danh="1"
                                title="Thêm hồ sơ khách thuê mới"
                                class="nut-them-khach-nhanh inline-flex items-center gap-1.5 px-3.5 text-xs whitespace-nowrap shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                <span>Khách mới</span>
                            </button>
                        </div>

                        <div data-thong-bao-them-nhanh="maKhachOCungThem"
                            class="hidden px-3 py-1.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-medium"></div>

                        <!-- Khung xem thông tin chi tiết khách thuê đã chọn -->
                        <div id="khungThongTinKhachChon" class="hidden the-xem-truoc-khach bg-white rounded-xl border border-zinc-200 p-3.5 space-y-2.5"></div>
                    </div>

                    <!-- BƯỚC 3: THÔNG TIN CƯ TRÚ -->
                    <div class="bg-zinc-50 rounded-xl border border-zinc-200 p-4 space-y-3">
                        <div class="flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full bg-zinc-900 text-white text-[10px] font-bold inline-flex items-center justify-center shrink-0">3</span>
                            <span class="font-semibold text-zinc-900">Thông tin cư trú</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div class="space-y-2">
                                <div>
                                    <label for="quanHeOCung" class="block font-medium text-zinc-700 mb-1">Quan hệ với người đại diện</label>
                                    <input type="text" name="quanHeVoiNguoiKy" id="quanHeOCung" placeholder="Ví dụ: Bạn cùng phòng, Vợ/Chồng..."
                                        class="w-full px-3 py-2 bg-white border border-zinc-200 rounded-lg text-zinc-900">
                                </div>
                                <div class="flex flex-wrap gap-1.5">
                                    <button type="button" data-goi-y-quan-he="Bạn cùng phòng" class="chip-goi-y-quan-he">Bạn cùng phòng</button>
                                    <button type="button" data-goi-y-quan-he="Anh/Chị/Em" class="chip-goi-y-quan-he">Anh/Chị/Em</button>
                                    <button type="button" data-goi-y-quan-he="Vợ/Chồng" class="chip-goi-y-quan-he">Vợ/Chồng</button>
                                    <button type="button" data-goi-y-quan-he="Đồng nghiệp" class="chip-goi-y-quan-he">Đồng nghiệp</button>
                                </div>
                            </div>

                            <div>
                                <label for="ngayVaoOOCung" class="block font-medium text-zinc-700 mb-1">Ngày vào ở</label>
                                <input type="date" name="ngayVaoO" id="ngayVaoOOCung" value="{{ date('Y-m-d') }}"
                                    class="w-full px-3 py-2 bg-white border border-zinc-200 rounded-lg text-zinc-900">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Chân hộp thoại cố định -->
                <div class="px-6 py-3.5 bg-zinc-50 border-t border-zinc-200 flex items-center justify-between gap-3 shrink-0">
                    <span class="text-[11px] text-zinc-500">Các trường có dấu <span class="text-red-500">*</span> là bắt buộc</span>
                    <div class="flex items-center gap-2">
                        <button type="button" data-dong-modal
                            class="px-4 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-50 transition-colors">
                            Hủy
                        </button>
                        <button type="submit" id="nutLuuKhachOCung"
                            class="px-4 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors">
                            Lưu khách ở cùng
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL SỬA KHÁCH Ở CÙNG -->
    <div id="modalSuaNguoiOCung" class="hop-thoai-modal modal-an fixed inset-0 z-50 bg-zinc-900/60 backdrop-blur-xs items-center justify-center p-4">
        <div class="chuyen-dong-modal khung-bieu-mau-dep bg-white rounded-2xl border border-zinc-200 shadow-2xl max-w-2xl w-full max-h-[92vh] flex flex-col overflow-hidden">
            <div class="px-6 py-4 bg-zinc-50 border-b border-zinc-200 flex items-center justify-between gap-4 shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-xl bg-zinc-900 text-white flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-sm font-semibold text-zinc-900 leading-tight">Cập nhật thông tin khách ở cùng</h3>
                        <p class="text-[11px] text-zinc-500 mt-0.5 truncate">Thay đổi quan hệ với người đại diện hoặc ngày vào ở của cư dân</p>
                    </div>
                </div>
                <button type="button" data-dong-modal title="Đóng hộp thoại"
                    class="w-8 h-8 rounded-lg text-zinc-400 hover:text-zinc-700 hover:bg-zinc-200/60 flex items-center justify-center transition-colors shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="bieuMauSuaOCung" action="" method="POST" class="flex flex-col flex-1 min-h-0 overflow-hidden">
                @csrf
                @method('PUT')

                <div class="px-6 py-5 overflow-y-auto flex-1 space-y-4 text-xs">
                    <div class="bg-zinc-50 rounded-xl border border-zinc-200 p-4 space-y-3.5">
                        <div>
                            <label for="hoTenOCungSua" class="block font-medium text-zinc-700 mb-1">Họ và tên cư dân</label>
                            <input type="text" id="hoTenOCungSua" readonly
                                class="w-full px-3 py-2 bg-zinc-100 border border-zinc-200 rounded-lg text-zinc-600 cursor-not-allowed">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label for="quanHeOCungSua" class="block font-medium text-zinc-700 mb-1">Quan hệ với người đại diện</label>
                                <input type="text" name="quanHeVoiNguoiKy" id="quanHeOCungSua"
                                    class="w-full px-3 py-2 bg-white border border-zinc-200 rounded-lg text-zinc-900">
                            </div>
                            <div>
                                <label for="ngayVaoOOCungSua" class="block font-medium text-zinc-700 mb-1">Ngày vào ở</label>
                                <input type="date" name="ngayVaoO" id="ngayVaoOOCungSua"
                                    class="w-full px-3 py-2 bg-white border border-zinc-200 rounded-lg text-zinc-900">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="px-6 py-3.5 bg-zinc-50 border-t border-zinc-200 flex items-center justify-end gap-2 shrink-0">
                    <button type="button" data-dong-modal
                        class="px-4 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-50 transition-colors">
                        Hủy
                    </button>
                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors">
                        Cập nhật
                    </button>
                </div>
            </form>
        </div>
    </div>

    @include('partials.modal-them-nhanh-khach')
</body>
</html>
