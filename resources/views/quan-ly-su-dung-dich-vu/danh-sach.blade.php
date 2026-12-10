<!DOCTYPE html>
<html lang="vi" class="h-full bg-zinc-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Quản Lý Sử Dụng Dịch Vụ - Hệ Thống Quản Lý Nhà Trọ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/quan-ly-su-dung-dich-vu.css') }}">
    <script src="{{ asset('js/quan-ly-su-dung-dich-vu.js') }}" defer></script>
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

                    <nav class="hidden md:flex items-center gap-1.5 pl-4 border-l border-zinc-200">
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
                            class="px-3 py-1.5 rounded-lg text-xs font-medium text-zinc-600 hover:text-zinc-900 hover:bg-zinc-100 transition-colors">
                            Khách ở cùng
                        </a>
                        <a href="{{ route('lich-su-luu-tru.danh-sach') }}"
                            class="px-3 py-1.5 rounded-lg text-xs font-medium text-zinc-600 hover:text-zinc-900 hover:bg-zinc-100 transition-colors">
                            Lịch sử lưu trú
                        </a>
                        <a href="{{ route('dich-vu.danh-sach') }}"
                            class="px-3 py-1.5 rounded-lg text-xs font-medium bg-zinc-900 text-white">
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
            @include('partials.thanh-tab-dich-vu', ['tabHienTai' => 'su-dung', 'thang' => $thang, 'nam' => $nam])

            <!-- TIÊU ĐỀ -->
            <div class="bg-white border border-zinc-200 rounded-xl p-5 shadow-xs">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-zinc-900">
                            Quản Lý Sử Dụng Dịch Vụ Theo Phòng - Kỳ {{ str_pad($thang, 2, '0', STR_PAD_LEFT) }}/{{ $nam }}
                        </h2>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        @if ($hopDongDangChon)
                            <a href="{{ route('su-dung-dich-vu.danh-sach', ['thang' => $thang, 'nam' => $nam]) }}"
                                class="px-3.5 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-50 transition-colors shadow-xs">
                                Danh sách tất cả phòng
                            </a>
                        @endif
                        <a href="{{ route('phieu-thu.danh-sach', ['thang' => $thang, 'nam' => $nam]) }}"
                            class="px-3.5 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors shadow-xs">
                            Đi tới Phiếu thu kỳ {{ str_pad($thang, 2, '0', STR_PAD_LEFT) }}/{{ $nam }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- THÔNG BÁO -->
            @if (session('thongBaoThanhCong'))
                <div class="p-4 rounded-xl border border-emerald-200 bg-emerald-50/70 text-emerald-800 text-xs">
                    {{ session('thongBaoThanhCong') }}
                </div>
            @endif

            @if (session('thongBaoLoi') || $errors->any())
                <div class="p-4 rounded-xl border border-red-200 bg-red-50/70 text-red-800 text-xs space-y-1">
                    @if (session('thongBaoLoi'))
                        <div>{{ session('thongBaoLoi') }}</div>
                    @endif
                    @foreach ($errors->all() as $loi)
                        <div>- {{ $loi }}</div>
                    @endforeach
                </div>
            @endif

            <!-- CHỌN KỲ & CHỌN PHÒNG CỤ THỂ -->
            <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-xs">
                <form action="{{ route('su-dung-dich-vu.danh-sach') }}" method="GET" class="flex flex-wrap items-center gap-3 text-xs">
                    <div class="flex items-center gap-2">
                        <label for="chonThang" class="font-medium text-zinc-700 whitespace-nowrap">Kỳ chốt:</label>
                        <select name="thang" id="chonThang"
                            class="px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white">
                            @for ($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ (int) $thang === $m ? 'selected' : '' }}>
                                    Tháng {{ str_pad($m, 2, '0', STR_PAD_LEFT) }}
                                </option>
                            @endfor
                        </select>
                        <select name="nam" id="chonNam"
                            class="px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white tabular-nums">
                            @for ($y = now()->year - 2; $y <= now()->year + 1; $y++)
                                <option value="{{ $y }}" {{ (int) $nam === $y ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <select name="maHopDong"
                        class="px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white">
                        <option value="">-- Chọn phòng để thiết lập / cập nhật dịch vụ --</option>
                        @foreach ($danhSachHopDongLoc as $hdLoc)
                            <option value="{{ $hdLoc->maHopDong }}" {{ (string) request('maHopDong') === (string) $hdLoc->maHopDong ? 'selected' : '' }}>
                                Phòng {{ optional($hdLoc->phongTro)->soPhong }} ({{ optional($hdLoc->khachThue)->hoTen }})
                            </option>
                        @endforeach
                    </select>

                    <input type="text" name="tuKhoa" value="{{ request('tuKhoa') }}"
                        placeholder="Tìm theo số phòng hoặc tên người đại diện..."
                        class="flex-1 min-w-[200px] px-3.5 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white">

                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-zinc-900 text-white font-medium hover:bg-zinc-800 transition-colors">
                        Mở / Lọc
                    </button>
                    @if (request()->anyFilled(['maHopDong', 'tuKhoa']))
                        <a href="{{ route('su-dung-dich-vu.danh-sach', ['thang' => $thang, 'nam' => $nam]) }}"
                            class="px-3 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-600 font-medium hover:bg-zinc-100 transition-colors">
                            Đặt lại
                        </a>
                    @endif
                </form>
            </div>

            <!-- THẺ KPI TÓM TẮT KỲ -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-xs">
                    <div class="text-xs text-zinc-500">Tiến độ chốt sổ kỳ {{ str_pad($thang, 2, '0', STR_PAD_LEFT) }}/{{ $nam }}</div>
                    <div class="text-2xl font-bold text-zinc-900 mt-1 tabular-nums">{{ $soPhongDaChot }} / {{ $tongSoPhongKy }} phòng</div>
                </div>
                <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-xs">
                    <div class="text-xs text-zinc-500">Tổng tiền dịch vụ kỳ này</div>
                    <div class="text-2xl font-bold text-zinc-900 mt-1 tabular-nums">{{ number_format($tongTienDichVuKy, 0, ',', '.') }} đ</div>
                </div>
                <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-xs">
                    <div class="text-xs text-zinc-500">Danh mục dịch vụ đang áp dụng</div>
                    <div class="text-2xl font-bold text-zinc-900 mt-1 tabular-nums">{{ $danhSachDichVu->count() }} dịch vụ</div>
                </div>
            </div>

            @if ($hopDongDangChon)
                <!-- GIAO DIỆN CHI TIẾT RIÊNG CHO 1 PHÒNG CỤ THỂ ĐƯỢC CHỌN -->
                @php
                    $phongChon = $hopDongDangChon->phongTro;
                @endphp
                <div id="khungQuanLyDichVuPhong" class="space-y-6">
                    <!-- KHỐI A: ĐĂNG KÝ DỊCH VỤ PHÒNG ĐANG SỬ DỤNG (GIỮ NGUYÊN QUA CÁC THÁNG & PHÂN BIỆT MIỄN PHÍ HĐ) -->
                    <section id="khungDangKyDichVuPhong" class="bg-white border border-zinc-200 rounded-xl shadow-xs overflow-hidden">
                        <div class="px-5 py-4 bg-zinc-50 border-b border-zinc-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h3 class="text-base font-bold text-zinc-900">
                                        1. Thiết lập dịch vụ đang sử dụng - Phòng {{ optional($phongChon)->soPhong }}
                                    </h3>
                                    <span class="px-2 py-0.5 rounded bg-zinc-200/70 text-zinc-700 text-[11px] font-medium">
                                        Giữ nguyên tự động qua các tháng
                                    </span>
                                </div>
                                <p class="text-xs text-zinc-500 mt-1">
                                    Khách đại diện: <strong class="text-zinc-800">{{ optional($hopDongDangChon->khachThue)->hoTen ?? '-' }}</strong>.
                                    Chỉ cần cập nhật tại đây khi khách thay đổi nhu cầu (thêm/bớt xe, đăng ký mới hoặc ngưng dịch vụ).
                                </p>
                            </div>
                        </div>

                        <form action="{{ route('su-dung-dich-vu.luu-dang-ky') }}" method="POST" class="khung-bieu-mau-dep">
                            @csrf
                            <input type="hidden" name="maHopDong" value="{{ $hopDongDangChon->maHopDong }}">
                            <input type="hidden" name="thang" value="{{ $thang }}">
                            <input type="hidden" name="nam" value="{{ $nam }}">

                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-zinc-200 text-xs">
                                    <thead class="bg-white text-zinc-500 font-medium text-[11px]">
                                        <tr>
                                            <th class="px-5 py-2.5 text-left">Sử dụng</th>
                                            <th class="px-4 py-2.5 text-left">Tên dịch vụ &amp; Cách tính</th>
                                            <th class="px-4 py-2.5 text-left">Định mức hàng tháng</th>
                                            <th class="px-4 py-2.5 text-left">Hình thức thu phí (Tính phí / Miễn phí HĐ)</th>
                                            <th class="px-4 py-2.5 text-right">Đơn giá áp dụng cho phòng</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-zinc-100 bg-white">
                                        @foreach ($bangCauHinhDichVuPhong as $muc)
                                            @php
                                                $dv = $muc['dichVu'];
                                                $maDv = $dv->maDichVu;
                                                $giaHienThi = $muc['donGiaThoaThuan'] !== null ? (int) $muc['donGiaThoaThuan'] : (int) $dv->donGia;
                                            @endphp
                                            <tr data-dong-dang-ky="{{ $maDv }}" class="hover:bg-zinc-50/70">
                                                <td class="px-5 py-3">
                                                    <input type="hidden" name="dangKy[{{ $maDv }}][dangSuDung]" value="0">
                                                    <label class="inline-flex items-center gap-2 cursor-pointer">
                                                        <input type="checkbox" name="dangKy[{{ $maDv }}][dangSuDung]" value="1"
                                                            {{ $muc['dangSuDung'] ? 'checked' : '' }}
                                                            class="o-dang-ky-su-dung rounded border-zinc-300 text-zinc-900">
                                                        <span class="font-medium text-zinc-800">{{ $muc['dangSuDung'] ? 'Đang dùng' : 'Không dùng' }}</span>
                                                    </label>
                                                </td>
                                                <td class="px-4 py-3">
                                                    <div class="font-semibold text-zinc-900">{{ $dv->tenDichVu }}</div>
                                                    <div class="text-[11px] text-zinc-500">
                                                        @if ($dv->loaiTinhPhi === 'THEO_CHI_SO')
                                                            Theo chỉ số đồng hồ ({{ $dv->donViTinh }})
                                                        @elseif ($dv->loaiTinhPhi === 'THEO_SO_LUONG')
                                                            Theo số lượng ({{ $dv->donViTinh }})
                                                        @else
                                                            Cố định hàng tháng ({{ $dv->donViTinh }})
                                                        @endif
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3">
                                                    @if ($dv->loaiTinhPhi === 'THEO_SO_LUONG')
                                                        <div class="flex items-center gap-1.5">
                                                            <input type="number" step="1" min="0" name="dangKy[{{ $maDv }}][soLuongDangKy]"
                                                                value="{{ rtrim(rtrim(number_format($muc['soLuongDangKy'], 2, '.', ''), '0'), '.') }}"
                                                                class="w-20 px-2.5 py-1.5 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 tabular-nums">
                                                            <span class="text-zinc-500">{{ $dv->donViTinh }}</span>
                                                        </div>
                                                    @elseif ($dv->loaiTinhPhi === 'CO_DINH')
                                                        <input type="hidden" name="dangKy[{{ $maDv }}][soLuongDangKy]" value="1">
                                                        <span class="text-zinc-600">1 {{ $dv->donViTinh }}</span>
                                                    @else
                                                        <input type="hidden" name="dangKy[{{ $maDv }}][soLuongDangKy]" value="1">
                                                        <span class="text-zinc-500 italic">Chốt theo đồng hồ cuối kỳ</span>
                                                    @endif
                                                </td>
                                                <td class="px-4 py-3">
                                                    <select name="dangKy[{{ $maDv }}][laMienPhi]"
                                                        class="o-chon-mien-phi-dk px-2.5 py-1.5 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900">
                                                        <option value="0" {{ !$muc['laMienPhi'] ? 'selected' : '' }}>Dịch vụ tính phí</option>
                                                        <option value="1" {{ $muc['laMienPhi'] ? 'selected' : '' }}>Miễn phí theo hợp đồng (0 đ)</option>
                                                    </select>
                                                </td>
                                                <td class="px-4 py-3 text-right">
                                                    <div class="khung-gia-dang-ky inline-flex items-center justify-end gap-1.5">
                                                        <input type="number" min="0" step="100" name="dangKy[{{ $maDv }}][donGiaThoaThuan]"
                                                            value="{{ $muc['laMienPhi'] ? 0 : $giaHienThi }}"
                                                            data-gia-danh-muc="{{ (int) $dv->donGia }}"
                                                            {{ $muc['laMienPhi'] ? 'readonly' : '' }}
                                                            class="o-gia-thoa-thuan w-28 px-2.5 py-1.5 border border-zinc-300 rounded-lg text-right tabular-nums {{ $muc['laMienPhi'] ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'bg-zinc-50 text-zinc-900' }}">
                                                        <span class="text-zinc-500">đ</span>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="px-5 py-3.5 bg-zinc-50 border-t border-zinc-200 flex items-center justify-end gap-3">
                                <button type="submit"
                                    class="px-4 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors">
                                    Lưu danh sách dịch vụ phòng đang dùng
                                </button>
                            </div>
                        </form>
                    </section>

                    <!-- KHỐI B: CHỐT CHỈ SỐ & SỬ DỤNG DỊCH VỤ KỲ THÁNG/NĂM CỦA PHÒNG NÀY -->
                    <section id="khungChotSoPhongChon" class="bg-white border border-zinc-200 rounded-xl shadow-xs overflow-hidden">
                        <div class="px-5 py-4 bg-zinc-50 border-b border-zinc-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h3 class="text-base font-bold text-zinc-900">
                                        2. Chốt chỉ số &amp; sản lượng kỳ {{ str_pad($thang, 2, '0', STR_PAD_LEFT) }}/{{ $nam }} - Phòng {{ optional($phongChon)->soPhong }}
                                    </h3>
                                    @if ($daKhoaPhieuPhongChon)
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-semibold">
                                            Phiếu thu #PT-{{ str_pad($phieuThuPhongChon->maPhieuThu, 4, '0', STR_PAD_LEFT) }} đã thanh toán (Đã khóa sổ)
                                        </span>
                                    @elseif ($phieuThuPhongChon)
                                        <a href="{{ route('phieu-thu.chinh-sua', $phieuThuPhongChon->maPhieuThu) }}"
                                            class="px-2 py-0.5 rounded-full bg-sky-50 border border-sky-200 text-sky-700 text-[11px] font-semibold hover:underline">
                                            Phiếu thu #PT-{{ str_pad($phieuThuPhongChon->maPhieuThu, 4, '0', STR_PAD_LEFT) }}: {{ number_format($phieuThuPhongChon->tongTienPhaiTra, 0, ',', '.') }} đ
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <form id="bieuMauChotSo" action="{{ route('su-dung-dich-vu.chot-so') }}" method="POST" class="khung-bieu-mau-dep">
                            @csrf
                            <input type="hidden" name="maHopDong" value="{{ $hopDongDangChon->maHopDong }}">
                            <input type="hidden" name="thang" value="{{ $thang }}">
                            <input type="hidden" name="nam" value="{{ $nam }}">
                            <input type="hidden" name="giuKhungPhong" value="1">

                            <div id="loiChotSoDichVu" class="hidden m-4 p-3 rounded-xl border border-red-200 bg-red-50 text-red-700 text-xs space-y-1"></div>

                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-zinc-200 text-xs">
                                    <thead class="bg-white text-zinc-500 font-medium text-[11px]">
                                        <tr>
                                            <th class="px-5 py-2.5 text-left">Áp dụng kỳ này</th>
                                            <th class="px-4 py-2.5 text-left">Chỉ số / Số lượng sử dụng</th>
                                            <th class="px-4 py-2.5 text-center">Chế độ phí</th>
                                            <th class="px-4 py-2.5 text-right">Sản lượng</th>
                                            <th class="px-4 py-2.5 text-right">Đơn giá chốt (đ)</th>
                                            <th class="px-5 py-2.5 text-right">Thành tiền</th>
                                        </tr>
                                    </thead>
                                    <tbody id="danhSachDongChotSo" class="divide-y divide-zinc-100 bg-white">
                                        @foreach ($bangCauHinhDichVuPhong as $muc)
                                            @php
                                                $dv = $muc['dichVu'];
                                                $maDv = $dv->maDichVu;
                                                $tichChon = $muc['tichChonChotKy'];
                                                $mienPhi = $muc['laMienPhi'];
                                            @endphp
                                            <tr data-ma-dv="{{ $maDv }}"
                                                data-loai-tinh-phi="{{ $dv->loaiTinhPhi }}"
                                                data-don-vi="{{ $dv->donViTinh }}"
                                                class="{{ $tichChon ? '' : 'opacity-50' }}">
                                                <td class="px-5 py-3">
                                                    <input type="hidden" name="dichVu[{{ $maDv }}][apDung]" value="0">
                                                    <input type="hidden" name="dichVu[{{ $maDv }}][laMienPhi]" value="{{ $mienPhi ? '1' : '0' }}" class="o-an-mien-phi-ky">
                                                    <label class="inline-flex items-center gap-2 cursor-pointer">
                                                        <input type="checkbox" name="dichVu[{{ $maDv }}][apDung]" value="1"
                                                            {{ $tichChon ? 'checked' : '' }}
                                                            {{ $daKhoaPhieuPhongChon ? 'disabled' : '' }}
                                                            class="o-chon-ap-dung rounded border-zinc-300 text-zinc-900">
                                                        <span>
                                                            <strong class="text-zinc-900">{{ $dv->tenDichVu }}</strong>
                                                            <span class="text-[11px] text-zinc-500">({{ $dv->donViTinh }})</span>
                                                        </span>
                                                    </label>
                                                </td>

                                                <td class="px-4 py-3">
                                                    @if ($dv->loaiTinhPhi === 'THEO_CHI_SO')
                                                        <div class="flex items-center gap-2 max-w-xs">
                                                            <div>
                                                                <span class="block text-[10px] text-zinc-400">Chỉ số cũ</span>
                                                                <input type="number" step="0.01" min="0" name="dichVu[{{ $maDv }}][chiSoCu]"
                                                                    value="{{ $muc['chiSoCu'] !== null ? rtrim(rtrim(number_format($muc['chiSoCu'], 2, '.', ''), '0'), '.') : 0 }}"
                                                                    {{ $daKhoaPhieuPhongChon ? 'readonly' : '' }}
                                                                    class="o-chi-so-cu w-24 px-2.5 py-1.5 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 tabular-nums">
                                                            </div>
                                                            <span class="text-zinc-400 mt-3">-</span>
                                                            <div>
                                                                <span class="block text-[10px] text-zinc-400">Chỉ số mới</span>
                                                                <input type="number" step="0.01" min="0" name="dichVu[{{ $maDv }}][chiSoMoi]"
                                                                    value="{{ $muc['chiSoMoi'] !== null ? rtrim(rtrim(number_format($muc['chiSoMoi'], 2, '.', ''), '0'), '.') : 0 }}"
                                                                    {{ $daKhoaPhieuPhongChon ? 'readonly' : '' }}
                                                                    class="o-chi-so-moi w-24 px-2.5 py-1.5 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 tabular-nums">
                                                            </div>
                                                        </div>
                                                    @else
                                                        <div class="max-w-[130px]">
                                                            <span class="block text-[10px] text-zinc-400">Số lượng</span>
                                                            <input type="number" step="0.01" min="0" name="dichVu[{{ $maDv }}][soLuong]"
                                                                value="{{ rtrim(rtrim(number_format($muc['soLuongKy'], 2, '.', ''), '0'), '.') }}"
                                                                {{ $daKhoaPhieuPhongChon ? 'readonly' : '' }}
                                                                class="o-so-luong w-full px-2.5 py-1.5 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 tabular-nums">
                                                        </div>
                                                    @endif
                                                </td>

                                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                                    @if ($mienPhi)
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10px] font-semibold">
                                                            Miễn phí theo HĐ
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-zinc-100 border border-zinc-200 text-zinc-700 text-[10px] font-medium">
                                                            Tính phí
                                                        </span>
                                                    @endif
                                                </td>

                                                <td class="px-4 py-3 text-right font-semibold text-zinc-800 tabular-nums whitespace-nowrap hien-thi-so-luong">
                                                    {{ rtrim(rtrim(number_format($muc['soLuongKy'], 2, '.', ''), '0'), '.') }} {{ $dv->donViTinh }}
                                                </td>

                                                <td class="px-4 py-3 text-right">
                                                    <input type="number" min="0" step="100" name="dichVu[{{ $maDv }}][donGiaApDung]"
                                                        value="{{ (int) $muc['donGiaKy'] }}"
                                                        {{ ($daKhoaPhieuPhongChon || $mienPhi) ? 'readonly' : '' }}
                                                        class="o-don-gia w-28 px-2.5 py-1.5 border border-zinc-300 rounded-lg text-right tabular-nums {{ $mienPhi ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'bg-zinc-50 text-zinc-900' }}">
                                                </td>

                                                <td class="px-5 py-3 text-right font-bold text-zinc-900 tabular-nums whitespace-nowrap hien-thi-thanh-tien">
                                                    {{ number_format($muc['thanhTienKy'], 0, ',', '.') }} đ
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="px-5 py-3.5 bg-zinc-50 border-t border-zinc-200 flex items-center justify-between gap-4">
                                <div class="text-xs">
                                    <span class="text-zinc-500">Tổng tiền dịch vụ kỳ này:</span>
                                    <strong id="tongTienDuKienChotSo" class="text-sm text-emerald-700 tabular-nums ml-1">0 đ</strong>
                                </div>

                                @if (!$daKhoaPhieuPhongChon)
                                    <button type="submit"
                                        class="px-4 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors">
                                        Lưu chốt sổ kỳ {{ str_pad($thang, 2, '0', STR_PAD_LEFT) }}/{{ $nam }}
                                    </button>
                                @endif
                            </div>
                        </form>
                    </section>
                </div>
            @else
                <!-- MÀN HÌNH CHÍNH: DANH SÁCH TÓM TẮT CÁC PHÒNG ĐANG THUÊ (CÓ PHÂN TRANG, KHÔNG TẢI TRÀN LỊCH SỬ) -->
                @if ($danhSachHopDong->isEmpty())
                    <div class="bg-white border border-zinc-200 rounded-xl p-12 text-center shadow-xs">
                        <div class="text-sm font-semibold text-zinc-900">Không có phòng đang thuê nào phù hợp</div>
                    </div>
                @else
                    <section id="bangDanhSachPhongDichVu" class="bg-white border border-zinc-200 rounded-xl overflow-hidden shadow-xs">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-zinc-200 text-xs">
                                <thead class="bg-zinc-50 text-zinc-500 font-medium text-[11px] border-b border-zinc-200">
                                    <tr>
                                        <th class="px-4 py-2.5 text-left whitespace-nowrap">Phòng</th>
                                        <th class="px-4 py-2.5 text-left whitespace-nowrap">Khách đại diện</th>
                                        <th class="px-4 py-2.5 text-left whitespace-nowrap">Gói dịch vụ</th>
                                        <th class="px-4 py-2.5 text-center whitespace-nowrap">Trạng thái</th>
                                        <th class="px-4 py-2.5 text-right whitespace-nowrap">Tiền dịch vụ</th>
                                        <th class="px-4 py-2.5 text-right whitespace-nowrap">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-zinc-200 bg-white">
                                    @foreach ($danhSachHopDong as $hd)
                                        @php
                                            $soDvDangDung = (int) $hd->so_dv_dang_dung_count;
                                            $soDvMienPhi = (int) $hd->so_dv_mien_phi_count;
                                            $soDvTinhPhi = max(0, $soDvDangDung - $soDvMienPhi);
                                            $soDaChotKy = (int) $hd->so_dv_da_chot_ky_count;
                                            $tongDvKy = (float) ($hd->tong_tien_dv_ky ?? 0);
                                            $phieuKy = $hd->phieuThu->first();
                                            $tenKhachDv = optional($hd->khachThue)->hoTen ?? '-';
                                        @endphp
                                        <tr class="hover:bg-zinc-50/80 transition-colors">
                                            <td class="px-4 py-3 whitespace-nowrap" title="#HD-{{ str_pad($hd->maHopDong, 4, '0', STR_PAD_LEFT) }}">
                                                <a href="{{ route('su-dung-dich-vu.danh-sach', ['thang' => $thang, 'nam' => $nam, 'maHopDong' => $hd->maHopDong]) }}"
                                                    class="font-bold text-zinc-900 hover:text-sky-700 hover:underline">
                                                    Phòng {{ optional($hd->phongTro)->soPhong }}
                                                </a>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap font-medium text-zinc-800">
                                                <span class="o-cat-gon" title="{{ $tenKhachDv }}">{{ $tenKhachDv }}</span>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <div class="inline-flex items-center gap-1.5 flex-nowrap">
                                                    <span class="the-thong-tin tabular-nums">{{ $soDvTinhPhi }} tính phí</span>
                                                    @if ($soDvMienPhi > 0)
                                                        <span class="the-thong-tin the-thong-tin-them tabular-nums" title="{{ $soDvMienPhi }} miễn phí theo hợp đồng">{{ $soDvMienPhi }} miễn phí</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 text-center whitespace-nowrap">
                                                @if ($phieuKy && $phieuKy->trangThai === 'DA_THANH_TOAN')
                                                    <span class="text-xs font-medium text-zinc-800">Đã thanh toán</span>
                                                @elseif ($soDaChotKy > 0)
                                                    <span class="text-xs font-medium text-zinc-700">Đã chốt {{ $soDaChotKy }} mục</span>
                                                @else
                                                    <span class="text-xs text-zinc-500">Chưa chốt</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 text-right font-bold text-zinc-900 tabular-nums whitespace-nowrap">
                                                {{ number_format($tongDvKy, 0, ',', '.') }} đ
                                            </td>
                                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                                <a href="{{ route('su-dung-dich-vu.danh-sach', ['thang' => $thang, 'nam' => $nam, 'maHopDong' => $hd->maHopDong]) }}"
                                                    class="nut-thao-tac nut-thao-tac-chinh"
                                                    title="Thiết lập và chốt số kỳ {{ str_pad($thang, 2, '0', STR_PAD_LEFT) }}/{{ $nam }}">
                                                    <span>Chốt số</span>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if ($danhSachHopDong->hasPages())
                            <div class="px-4 py-3 border-t border-zinc-200 bg-zinc-50/50">
                                @include('partials.phan-trang-nhanh', ['paginator' => $danhSachHopDong])
                            </div>
                        @endif
                    </section>
                @endif
            @endif
        </main>
    </div>
</body>
</html>
