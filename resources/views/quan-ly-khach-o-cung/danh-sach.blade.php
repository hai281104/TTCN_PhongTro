<!DOCTYPE html>
<html lang="vi" class="h-full bg-zinc-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Quản Lý Khách Ở Cùng - Hệ Thống Quản Lý Nhà Trọ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/quan-ly-khach-o-cung.css') }}">
    <script src="{{ asset('js/xem-truoc-anh-va-phong-to.js') }}" defer></script>
    <script src="{{ asset('js/them-nhanh-khach.js') }}" defer></script>
    <script src="{{ asset('js/quan-ly-khach-o-cung.js') }}" defer></script>
</head>
<body class="h-full font-sans antialiased text-zinc-900 bg-zinc-50">
    <div class="min-h-full">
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
                            class="px-3 py-1.5 rounded-lg text-xs font-medium bg-zinc-900 text-white">
                            Khách ở cùng
                        </a>
                        <a href="{{ route('lich-su-luu-tru.danh-sach') }}"
                            class="px-3 py-1.5 rounded-lg text-xs font-medium text-zinc-600 hover:text-zinc-900 hover:bg-zinc-100 transition-colors">
                            Lịch sử lưu trú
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

        <main class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
            @php
                $bangGioiTinhHienThi = ['NAM' => 'Nam', 'NU' => 'Nữ', 'KHAC' => 'Khác'];
            @endphp

            <div class="bg-white border border-zinc-200 rounded-xl p-5 shadow-xs space-y-4">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex flex-wrap items-center gap-3">
                        <h2 class="text-xl font-bold text-zinc-900">Quản Lý Khách Ở Cùng</h2>
                        <div class="nhom-tab-phan-doan">
                            <a href="{{ route('khach-o-cung.danh-sach') }}" class="muc-tab-phan-doan dang-hoat-dong">
                                Danh sách phòng
                            </a>
                            <a href="{{ route('khai-bao-o-cung.danh-sach') }}" class="muc-tab-phan-doan">
                                <span>Duyệt khai báo</span>
                                @if ($soKhaiBaoChoDuyet > 0)
                                    <span class="so-dem-tab">{{ $soKhaiBaoChoDuyet }}</span>
                                @endif
                            </a>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        @if ($hopDongDangChon)
                            <a href="{{ route('khach-o-cung.danh-sach', request()->except('maHopDong')) }}"
                                class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-50 transition-colors shadow-xs">
                                <span>Danh sách tất cả phòng</span>
                            </a>
                        @endif

                        <button type="button" id="nutMoModalThemOCung"
                            class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors shadow-xs">
                            <span>+ Thêm khách ở cùng</span>
                        </button>
                    </div>
                </div>
            </div>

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
                        <div>- {{ $loi }}</div>
                    @endforeach
                </div>
            @endif

            <!-- Thống kê -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-xs">
                    <div class="text-xs text-zinc-500">Phòng đang thuê (HĐ hiệu lực)</div>
                    <div class="text-2xl font-bold text-zinc-900 mt-1 tabular-nums">{{ $soHopDongHieuLuc }}</div>
                </div>
                <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-xs">
                    <div class="text-xs text-zinc-500">Tổng số khách đang ở cùng</div>
                    <div class="text-2xl font-bold text-zinc-900 mt-1 tabular-nums">{{ $tongNguoiOCung }}</div>
                </div>
                <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-xs">
                    <div class="text-xs text-zinc-500">Phòng đang thuê còn chỗ ghép</div>
                    <div class="text-2xl font-bold text-zinc-900 mt-1 tabular-nums">{{ $soPhongConCho }}</div>
                </div>
            </div>

            <!-- Bộ lọc -->
            <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-xs">
                <form action="{{ route('khach-o-cung.danh-sach') }}" method="GET" class="flex flex-wrap items-center gap-3">
                    <input type="text" name="tuKhoa" value="{{ request('tuKhoa') }}"
                        placeholder="Tìm theo số phòng, tên khách thuê chính, hoặc tên/CCCD/SĐT khách ở cùng..."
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

                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors">
                        Lọc danh sách
                    </button>
                    @if (request()->anyFilled(['tuKhoa', 'maPhong']))
                        <a href="{{ route('khach-o-cung.danh-sach') }}"
                            class="px-3 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-600 text-xs font-medium hover:bg-zinc-100 transition-colors">
                            Xóa lọc
                        </a>
                    @endif
                </form>
            </div>

            @if ($hopDongDangChon)
                <!-- Chi tiết 1 phòng đang chọn -->
                @php
                    $phongChon = $hopDongDangChon->phongTro;
                    $khachChinh = $hopDongDangChon->khachThue;
                    $cuTruKhachChinh = $hopDongDangChon->cuTruHienTai->first(fn ($ct) => (int) $ct->maKhach === (int) $hopDongDangChon->maKhach);
                    $danhSachOCung = $hopDongDangChon->cuTruHienTai->filter(fn ($ct) => (int) $ct->maKhach !== (int) $hopDongDangChon->maKhach)->values();
                    $lichSuOCungDaRoiDi = $hopDongDangChon->lichSuCuTru
                        ? $hopDongDangChon->lichSuCuTru->filter(fn ($ct) => $ct->ngayRoiDi !== null)->values()
                        : collect();
                    $soNguoiHienTai = $hopDongDangChon->cuTruHienTai->count();
                    $soNguoiToiDa = optional($phongChon)->soNguoiToiDa ?? 1;
                    $soChoConTrong = max(0, $soNguoiToiDa - $soNguoiHienTai);
                    $conCho = $soChoConTrong > 0;
                @endphp
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                    <!-- Danh sách chọn nhanh phòng -->
                    <section id="khungDanhSachPhongOCung" aria-label="Danh sách phòng đang thuê"
                        class="lg:col-span-4 bg-white border border-zinc-200 rounded-xl shadow-xs overflow-hidden">
                        <div class="px-4 py-3.5 bg-zinc-50 border-b border-zinc-200 flex items-center justify-between gap-2">
                            <h3 class="text-xs font-semibold text-zinc-900 uppercase tracking-wider">Chọn phòng đang thuê</h3>
                            <span class="text-[11px] text-zinc-500 tabular-nums">{{ $danhSachHopDong->total() }} phòng</span>
                        </div>
                        <div class="divide-y divide-zinc-100 max-h-[620px] overflow-y-auto">
                            @foreach ($danhSachHopDong as $hd)
                                @php
                                    $dangChon = (int) $hd->maHopDong === (int) $hopDongDangChon->maHopDong;
                                    $soHienTaiHd = (int) $hd->cu_tru_hien_tai_count;
                                    $soToiDaHd = optional($hd->phongTro)->soNguoiToiDa ?? 1;
                                @endphp
                                <a href="{{ route('khach-o-cung.danh-sach', array_merge(request()->query(), ['maHopDong' => $hd->maHopDong])) }}"
                                    data-chon-hop-dong="{{ $hd->maHopDong }}"
                                    class="muc-phong-tach-biet block px-4 py-3 transition-colors {{ $dangChon ? 'dang-chon' : 'hover:bg-zinc-50' }}">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-bold text-zinc-900">Phòng {{ optional($hd->phongTro)->soPhong }}</span>
                                        <span class="text-[11px] font-medium tabular-nums text-zinc-600">
                                            {{ $soHienTaiHd }}/{{ $soToiDaHd }} người
                                        </span>
                                    </div>
                                    <div class="text-[11px] text-zinc-500 mt-0.5 flex items-center justify-between gap-2">
                                        <span class="truncate">{{ optional($hd->khachThue)->hoTen ?? '-' }}</span>
                                        <span class="shrink-0">{{ (int) $hd->so_khach_o_cung_count }} ở cùng</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </section>

                    <!-- Chi tiết phòng đang chọn -->
                    <section id="khungChiTietKhachOCung" data-khung-chi-tiet-hd="{{ $hopDongDangChon->maHopDong }}"
                        aria-label="Chi tiết khách đang ở phòng {{ optional($phongChon)->soPhong }}"
                        class="lg:col-span-8 space-y-4">

                        <!-- Thông tin phòng & khách thuê chính -->
                        <div class="bg-white border border-zinc-200 rounded-xl p-5 shadow-xs space-y-4">
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 pb-4 border-b border-zinc-100">
                                <div>
                                    <div class="flex items-center gap-2.5 flex-wrap">
                                        <h3 class="text-lg font-bold text-zinc-900">
                                            Chi tiết cư trú - Phòng {{ optional($phongChon)->soPhong }}
                                        </h3>
                                        <span class="px-2 py-0.5 rounded bg-zinc-100 text-zinc-700 text-xs font-medium">
                                            {{ optional($phongChon)->tang ?: 'Tầng 1' }}
                                        </span>
                                        <span class="text-xs font-medium text-zinc-600 tabular-nums">
                                            {{ $conCho ? 'Còn trống ' . $soChoConTrong . ' chỗ (' . $soNguoiHienTai . '/' . $soNguoiToiDa . ' người)' : 'Đã đủ sức chứa (' . $soNguoiHienTai . '/' . $soNguoiToiDa . ' người)' }}
                                        </span>
                                    </div>
                                    <div class="text-xs text-zinc-500 mt-1 flex flex-wrap items-center gap-2">
                                        <span>{{ optional(optional($phongChon)->loaiPhong)->tenLoaiPhong ?: 'Tiêu chuẩn' }}</span>
                                        <span>|</span>
                                        <a href="{{ route('hop-dong.chi-tiet', $hopDongDangChon->maHopDong) }}" class="text-sky-700 hover:underline font-medium">
                                            Hợp đồng #HD-{{ str_pad($hopDongDangChon->maHopDong, 4, '0', STR_PAD_LEFT) }}
                                        </a>
                                        <span>|</span>
                                        <a href="{{ route('phong-tro.chi-tiet', $hopDongDangChon->maPhong) }}" class="text-zinc-700 hover:underline">
                                            Chi tiết phòng
                                        </a>
                                    </div>
                                </div>

                                <div class="shrink-0">
                                    @if ($conCho)
                                        <button type="button"
                                            data-them-o-cung-hop-dong="{{ $hopDongDangChon->maHopDong }}"
                                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors shadow-xs">
                                            <span>+ Thêm khách ở cùng vào phòng</span>
                                        </button>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1.5 rounded-lg bg-zinc-100 border border-zinc-200 text-zinc-500 text-xs font-medium">
                                            Phòng đã đủ người
                                        </span>
                                    @endif
                                </div>
                            </div>

                            @php
                                $avtChinh = $khachChinh ? $khachChinh->layUrlAnh('chan-dung') : null;
                                $cccdChinhUrl = $khachChinh ? ($khachChinh->layUrlAnh('cccd-mat-truoc') ?: $khachChinh->layUrlAnh('cccd-mat-sau')) : null;
                            @endphp
                            <div class="rounded-xl bg-zinc-50 border border-zinc-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    @if ($avtChinh)
                                        <img src="{{ $avtChinh }}" alt="{{ optional($khachChinh)->hoTen }}"
                                            data-phong-to-anh="{{ $avtChinh }}"
                                            data-tieu-de-anh="Ảnh chân dung - {{ optional($khachChinh)->hoTen }}"
                                            class="w-11 h-11 rounded-full object-cover border border-zinc-200 shrink-0 cursor-zoom-in">
                                    @endif
                                    <div class="space-y-1 min-w-0">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-zinc-900 text-white uppercase tracking-wide">
                                                Khách thuê chính
                                            </span>
                                            @if ($khachChinh)
                                                <a href="{{ route('khach-thue.chi-tiet', $khachChinh->maKhach) }}"
                                                    class="text-sm font-bold text-zinc-900 hover:underline">
                                                    {{ $khachChinh->hoTen }}
                                                </a>
                                            @else
                                                <span class="text-sm font-bold text-zinc-900">-</span>
                                            @endif
                                            @if ($cccdChinhUrl)
                                                <button type="button" data-phong-to-anh="{{ $cccdChinhUrl }}"
                                                    data-tieu-de-anh="Ảnh CCCD - {{ optional($khachChinh)->hoTen }}"
                                                    class="px-1.5 py-0.5 rounded text-[10px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100">
                                                    Xem CCCD
                                                </button>
                                            @endif
                                        </div>
                                        <div class="text-xs text-zinc-600 flex flex-wrap items-center gap-x-3 gap-y-1 tabular-nums">
                                            <span>SĐT: <strong>{{ optional($khachChinh)->soDienThoai ?: '-' }}</strong></span>
                                            <span>|</span>
                                            <span>CCCD: <strong>{{ optional($khachChinh)->soCCCD ?: '-' }}</strong></span>
                                            @if ($cuTruKhachChinh && $cuTruKhachChinh->ngayVaoO)
                                                <span>|</span>
                                                <span>Vào ở: {{ \Carbon\Carbon::parse($cuTruKhachChinh->ngayVaoO)->format('d/m/Y') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                @if ($khachChinh)
                                    <a href="{{ route('khach-thue.chi-tiet', $khachChinh->maKhach) }}"
                                        class="px-3 py-1.5 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-100 transition-colors shrink-0 self-start sm:self-center">
                                        Hồ sơ khách chính
                                    </a>
                                @endif
                            </div>

                            @if ($hopDongDangChon->khaiBaoChoDuyet && $hopDongDangChon->khaiBaoChoDuyet->isNotEmpty())
                                <div class="thong-bao-cho-duyet px-4 py-2.5 flex flex-wrap items-center justify-between gap-2 text-xs">
                                    <span>
                                        Có <strong class="text-zinc-900 tabular-nums">{{ $hopDongDangChon->khaiBaoChoDuyet->count() }}</strong> khai báo người ở cùng chờ xác nhận.
                                    </span>
                                    <a href="{{ route('khai-bao-o-cung.danh-sach', ['maHopDong' => $hopDongDangChon->maHopDong]) }}" class="nut-thao-tac nut-thao-tac-chinh">
                                        <span>Kiểm duyệt</span>
                                    </a>
                                </div>
                            @endif
                        </div>

                        <!-- Danh sách khách ở cùng -->
                        <div class="bg-white border border-zinc-200 rounded-xl shadow-xs overflow-hidden">
                            <div class="px-5 py-3.5 bg-zinc-50 border-b border-zinc-200 flex items-center justify-between gap-2">
                                <div>
                                    <h4 class="text-sm font-semibold text-zinc-900">
                                        Danh sách khách đang ở cùng - Phòng {{ optional($phongChon)->soPhong }}
                                    </h4>
                                </div>
                                <span class="text-xs font-medium text-zinc-600 tabular-nums">
                                    {{ $danhSachOCung->count() }} người ở cùng
                                </span>
                            </div>

                            @if ($danhSachOCung->isEmpty())
                                <div class="p-10 text-center space-y-2.5">
                                    <div class="text-xs font-semibold text-zinc-800">
                                        Phòng {{ optional($phongChon)->soPhong }} hiện chỉ có khách thuê chính, chưa có người ở cùng
                                    </div>
                                    @if ($conCho)
                                        <div class="pt-1">
                                            <button type="button"
                                                data-them-o-cung-hop-dong="{{ $hopDongDangChon->maHopDong }}"
                                                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg border border-zinc-300 bg-white text-zinc-800 text-xs font-medium hover:bg-zinc-50 transition-colors">
                                                <span>+ Thêm người ở cùng vào phòng này</span>
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-zinc-200 text-xs">
                                        <thead class="bg-zinc-50 text-zinc-500 font-medium text-[11px]">
                                            <tr>
                                                <th class="px-4 py-2.5 text-left">Họ và tên</th>
                                                <th class="px-4 py-2.5 text-left">Số điện thoại</th>
                                                <th class="px-4 py-2.5 text-left">Quan hệ</th>
                                                <th class="px-4 py-2.5 text-left">Ngày vào ở</th>
                                                <th class="px-4 py-2.5 text-right">Thao tác</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-zinc-200 bg-white">
                                            @foreach ($danhSachOCung as $ct)
                                                @php
                                                    $khachOCung = $ct->khachThue;
                                                    $gioiTinhCt = $khachOCung ? ($bangGioiTinhHienThi[$khachOCung->gioiTinh] ?? 'Nam') : '-';
                                                    $ngaySinhCt = ($khachOCung && $khachOCung->ngaySinh)
                                                        ? \Carbon\Carbon::parse($khachOCung->ngaySinh)->format('d/m/Y')
                                                        : '-';
                                                    $quanHeCt = $ct->quanHeVoiNguoiKy ?: ($ct->ghiChu ?: 'Bạn cùng phòng');
                                                    $avtCt = $khachOCung ? $khachOCung->layUrlAnh('chan-dung') : null;
                                                    $cccdCtUrl = $khachOCung ? ($khachOCung->layUrlAnh('cccd-mat-truoc') ?: $khachOCung->layUrlAnh('cccd-mat-sau')) : null;
                                                @endphp
                                                <tr class="hover:bg-zinc-50/70">
                                                    <td class="px-4 py-3" title="{{ $gioiTinhCt }} · NS: {{ $ngaySinhCt }}">
                                                        <div class="flex items-center gap-2.5">
                                                            @if ($avtCt)
                                                                <img src="{{ $avtCt }}" alt="{{ $ct->tenHienThi }}"
                                                                    data-phong-to-anh="{{ $avtCt }}"
                                                                    data-tieu-de-anh="Ảnh chân dung - {{ $ct->tenHienThi }}"
                                                                    class="w-7 h-7 rounded-full object-cover border border-zinc-200 shrink-0 cursor-zoom-in">
                                                            @else
                                                                <span class="w-7 h-7 rounded-full bg-zinc-800 text-white text-[10px] font-bold inline-flex items-center justify-center shrink-0">
                                                                    {{ mb_strtoupper(mb_substr($ct->tenHienThi, 0, 1, 'UTF-8'), 'UTF-8') }}
                                                                </span>
                                                            @endif
                                                            <div class="flex items-center gap-1.5 flex-wrap min-w-0">
                                                                @if ($khachOCung)
                                                                    <a href="{{ route('khach-thue.chi-tiet', $ct->maKhach) }}"
                                                                        class="font-bold text-zinc-900 hover:text-sky-700 hover:underline o-cat-gon">
                                                                        {{ $ct->tenHienThi }}
                                                                    </a>
                                                                    @if ($khachOCung->laTreNho())
                                                                        <span class="px-1.5 py-0.5 rounded text-[10px] bg-zinc-100 text-zinc-600 border border-zinc-200">Trẻ nhỏ</span>
                                                                    @endif
                                                                @else
                                                                    <span class="font-bold text-zinc-900 o-cat-gon">{{ $ct->tenHienThi }}</span>
                                                                @endif
                                                                @if ($cccdCtUrl)
                                                                    <button type="button" data-phong-to-anh="{{ $cccdCtUrl }}"
                                                                        data-tieu-de-anh="Ảnh CCCD - {{ $ct->tenHienThi }}"
                                                                        class="px-1.5 py-0.5 rounded text-[10px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100">
                                                                        Ảnh CCCD
                                                                    </button>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="px-4 py-3 tabular-nums text-zinc-700" title="CCCD: {{ $ct->cccdHienThi ?: 'Chưa có CCCD' }}">
                                                        <div>{{ $ct->sdtHienThi ?: '-' }}</div>
                                                        @if (!$ct->cccdHienThi)
                                                            <div class="text-[10px] text-zinc-400">Chưa có CCCD</div>
                                                        @endif
                                                    </td>
                                                    <td class="px-4 py-3">
                                                        <span class="the-thong-tin">{{ $quanHeCt }}</span>
                                                    </td>
                                                    <td class="px-4 py-3 tabular-nums text-zinc-700">
                                                        {{ $ct->ngayVaoO ? \Carbon\Carbon::parse($ct->ngayVaoO)->format('d/m/Y') : '-' }}
                                                    </td>
                                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                                        <div class="nhom-thao-tac">
                                                            <button type="button" data-hanh-dong="sua-o-cung"
                                                                data-ma-o-cung="{{ $ct->maCuTru }}"
                                                                data-ho-ten="{{ $ct->tenHienThi }}"
                                                                data-quan-he="{{ $quanHeCt }}"
                                                                data-ngay-vao="{{ $ct->ngayVaoO ? \Carbon\Carbon::parse($ct->ngayVaoO)->format('Y-m-d') : '' }}"
                                                                class="nut-thao-tac nut-thao-tac-sua"
                                                                title="Sửa quan hệ">
                                                                <span>Sửa</span>
                                                            </button>

                                                            <button type="button" data-hanh-dong="go-o-cung"
                                                                data-ma-o-cung="{{ $ct->maCuTru }}"
                                                                data-ho-ten="{{ $ct->tenHienThi }}"
                                                                data-so-phong="{{ optional($phongChon)->soPhong }}"
                                                                data-ten-khach-chinh="{{ optional($khachChinh)->hoTen }}"
                                                                data-ngay-vao="{{ $ct->ngayVaoO ? \Carbon\Carbon::parse($ct->ngayVaoO)->format('Y-m-d') : date('Y-m-d') }}"
                                                                class="nut-thao-tac nut-thao-tac-xoa"
                                                                title="Gỡ ở cùng">
                                                                <span>Gỡ</span>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>

                        <!-- Lịch sử người đã rời phòng -->
                        <div id="khungLichSuRoiDiPhongOCung" class="bg-white border border-zinc-200 rounded-xl shadow-xs overflow-hidden">
                            <div class="px-5 py-3.5 bg-zinc-50 border-b border-zinc-200 flex items-center justify-between gap-2">
                                <h4 class="text-sm font-semibold text-zinc-900">
                                    Lịch sử người đã rời đi - Phòng {{ optional($phongChon)->soPhong }}
                                </h4>
                                <span class="text-xs font-medium text-zinc-600 tabular-nums">
                                    {{ $lichSuOCungDaRoiDi->count() }} lượt đã rời đi
                                </span>
                            </div>

                            @if ($lichSuOCungDaRoiDi->isEmpty())
                                <div class="p-6 text-center text-xs text-zinc-500">
                                    Chưa có người nào rời đi theo hợp đồng này. Khi gỡ người ở cùng, hệ thống sẽ lưu lại đầy đủ thời gian đã ở tại đây.
                                </div>
                            @else
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-zinc-200 text-xs">
                                        <thead class="bg-zinc-50 text-zinc-500 font-medium text-[11px]">
                                            <tr>
                                                <th class="px-4 py-2.5 text-left">Họ và tên</th>
                                                <th class="px-4 py-2.5 text-left">Quan hệ / Ghi chú</th>
                                                <th class="px-4 py-2.5 text-left">Từ ngày</th>
                                                <th class="px-4 py-2.5 text-left">Đến ngày</th>
                                                <th class="px-4 py-2.5 text-center">Trạng thái</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-zinc-200 bg-white">
                                            @foreach ($lichSuOCungDaRoiDi as $ctCu)
                                                <tr class="hover:bg-zinc-50/70">
                                                    <td class="px-4 py-2.5 font-semibold text-zinc-900">
                                                        <a href="{{ route('lich-su-luu-tru.chi-tiet', $ctCu->maKhach) }}" class="hover:text-sky-700 hover:underline">
                                                            {{ $ctCu->tenHienThi }}
                                                        </a>
                                                    </td>
                                                    <td class="px-4 py-2.5 text-zinc-700">
                                                        <span>{{ $ctCu->quanHeVoiNguoiKy ?: 'Bạn cùng phòng' }}</span>
                                                        @if ($ctCu->ghiChu && $ctCu->ghiChu !== $ctCu->quanHeVoiNguoiKy)
                                                            <span class="text-zinc-500"> - {{ $ctCu->ghiChu }}</span>
                                                        @endif
                                                    </td>
                                                    <td class="px-4 py-2.5 tabular-nums text-zinc-600">
                                                        {{ $ctCu->ngayVaoO ? \Carbon\Carbon::parse($ctCu->ngayVaoO)->format('d/m/Y') : '-' }}
                                                    </td>
                                                    <td class="px-4 py-2.5 tabular-nums text-zinc-600">
                                                        {{ $ctCu->ngayRoiDi ? \Carbon\Carbon::parse($ctCu->ngayRoiDi)->format('d/m/Y') : '-' }}
                                                    </td>
                                                    <td class="px-4 py-2.5 text-center">
                                                        <span class="nhan-trang-thai nhan-trang-thai-trung-tinh">Đã rời đi</span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </section>
                </div>
            @else
                <!-- Danh sách các phòng đang thuê -->
                @if ($danhSachHopDong->isEmpty())
                    <div class="bg-white border border-zinc-200 rounded-xl p-12 text-center shadow-xs">
                        <div class="text-sm font-semibold text-zinc-900">Chưa có phòng đang thuê nào phù hợp</div>
                    </div>
                @else
                    <section id="khungDanhSachPhongOCung" aria-label="Bảng danh sách phòng đang thuê"
                        class="bg-white border border-zinc-200 rounded-xl overflow-hidden shadow-xs">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-zinc-200 text-xs">
                                <thead class="bg-zinc-50 text-zinc-500 font-medium text-[11px] border-b border-zinc-200">
                                    <tr>
                                        <th scope="col" class="px-4 py-2.5 text-left whitespace-nowrap">Phòng</th>
                                        <th scope="col" class="px-4 py-2.5 text-left whitespace-nowrap">Loại phòng</th>
                                        <th scope="col" class="px-4 py-2.5 text-left whitespace-nowrap">Khách đại diện</th>
                                        <th scope="col" class="px-4 py-2.5 text-center whitespace-nowrap">Sức chứa</th>
                                        <th scope="col" class="px-4 py-2.5 text-center whitespace-nowrap">Ở cùng</th>
                                        <th scope="col" class="px-4 py-2.5 text-right whitespace-nowrap">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-zinc-200 bg-white">
                                    @foreach ($danhSachHopDong as $hd)
                                        @php
                                            $phong = $hd->phongTro;
                                            $soNguoiHienTai = (int) $hd->cu_tru_hien_tai_count;
                                            $soNguoiToiDa = optional($phong)->soNguoiToiDa ?? 1;
                                            $conCho = $soNguoiHienTai < $soNguoiToiDa;
                                            $soOCung = (int) $hd->so_khach_o_cung_count;
                                            $moTaKhachChinh = trim((optional($hd->khachThue)->hoTen ?? '-') . (optional($hd->khachThue)->soDienThoai ? ' · ' . $hd->khachThue->soDienThoai : ''));
                                        @endphp
                                        <tr class="hover:bg-zinc-50/80 transition-colors">
                                            <td class="px-4 py-3 whitespace-nowrap" title="#HD-{{ str_pad($hd->maHopDong, 4, '0', STR_PAD_LEFT) }}">
                                                <a href="{{ route('khach-o-cung.danh-sach', ['maHopDong' => $hd->maHopDong]) }}"
                                                    class="font-bold text-zinc-900 hover:text-sky-700 hover:underline">
                                                    Phòng {{ optional($phong)->soPhong }}
                                                </a>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap text-zinc-600" title="{{ optional($phong)->tang ?: 'Tầng 1' }}">
                                                <span class="o-cat-gon">{{ optional(optional($phong)->loaiPhong)->tenLoaiPhong ?: 'Tiêu chuẩn' }}</span>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <span class="font-medium text-zinc-900 o-cat-gon" title="{{ $moTaKhachChinh }}">{{ optional($hd->khachThue)->hoTen ?? '-' }}</span>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap text-center tabular-nums">
                                                <span class="font-semibold text-zinc-900">{{ $soNguoiHienTai }}</span><span class="text-zinc-400">/{{ $soNguoiToiDa }}</span>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                                @if ($soOCung > 0)
                                                    <span class="text-xs font-medium text-zinc-700 tabular-nums">{{ $soOCung }} người</span>
                                                @else
                                                    <span class="text-xs text-zinc-400">-</span>
                                                @endif
                                                @if ((int) ($hd->khai_bao_cho_duyet_count ?? 0) > 0)
                                                    <a href="{{ route('khai-bao-o-cung.danh-sach', ['maHopDong' => $hd->maHopDong]) }}"
                                                        class="nhan-trang-thai nhan-trang-thai-canh-bao ml-1.5">
                                                        +{{ $hd->khai_bao_cho_duyet_count }} chờ duyệt
                                                    </a>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap text-right">
                                                <div class="nhom-thao-tac">
                                                    <a href="{{ route('khach-o-cung.danh-sach', ['maHopDong' => $hd->maHopDong]) }}"
                                                        class="nut-thao-tac nut-thao-tac-chinh"
                                                        title="Chi tiết khách ở cùng">
                                                        <span>Chi tiết</span>
                                                    </a>
                                                    @if ($conCho)
                                                        <button type="button"
                                                            data-them-o-cung-hop-dong="{{ $hd->maHopDong }}"
                                                            class="nut-thao-tac">
                                                            <span>+ Thêm</span>
                                                        </button>
                                                    @endif
                                                </div>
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

    <!-- Modal thêm khách ở cùng -->
    <div id="modalThemNguoiOCung" role="dialog" aria-modal="true" class="hop-thoai-modal modal-an fixed inset-0 z-50 bg-zinc-900/60 backdrop-blur-xs items-center justify-center p-4">
        <div class="chuyen-dong-modal hop-thoai-rong khung-bieu-mau-dep bg-white rounded-2xl border border-zinc-200 shadow-2xl max-w-5xl w-full max-h-[92vh] flex flex-col overflow-hidden">
            <div class="px-6 py-4 bg-zinc-50 border-b border-zinc-200 flex items-center justify-between gap-4 shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-xl bg-zinc-900 text-white flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-sm font-semibold text-zinc-900 leading-tight">Thêm khách ở cùng vào phòng</h3>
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

                <div id="noiDungModalThemOCung" class="px-6 py-5 overflow-y-auto flex-1 space-y-4 text-xs">
                    <div id="loiBieuMauThemOCung" class="hidden p-3 rounded-xl border border-red-200 bg-red-50 text-red-700 text-xs space-y-1"></div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-start">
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
                                            $soPhong = optional($hd->phongTro)->soPhong ?: '-';
                                            $tangPhong = optional($hd->phongTro)->tang ?: 'Tầng 1';
                                            $tenLoaiPhong = optional(optional($hd->phongTro)->loaiPhong)->tenLoaiPhong ?: 'Tiêu chuẩn';
                                            $tenDaiDien = optional($hd->khachThue)->hoTen ?: 'Chưa rõ';
                                            $soNguoiHienTai = $hd->cuTruHienTai->count();
                                            $soNguoiToiDa = optional($hd->phongTro)->soNguoiToiDa ?? 1;
                                            $soChoConTrong = max(0, $soNguoiToiDa - $soNguoiHienTai);
                                        @endphp
                                        <div class="muc-lua-chon cursor-pointer flex items-center justify-between gap-3"
                                            data-gia-tri="{{ $hd->maHopDong }}"
                                            data-nhan="Phòng {{ $soPhong }} - {{ $tangPhong }} - Còn {{ $soChoConTrong }}/{{ $soNguoiToiDa }} chỗ"
                                            data-tim-kiem="Phòng {{ $soPhong }} {{ $soPhong }} {{ $tangPhong }} {{ $tenLoaiPhong }} {{ $tenDaiDien }}">
                                            <div class="min-w-0">
                                                <div class="flex items-center gap-1.5 flex-wrap">
                                                    <span class="font-semibold text-zinc-900">Phòng {{ $soPhong }}</span>
                                                    <span class="px-1.5 py-0.5 rounded bg-zinc-100 text-zinc-600 text-[10px] font-medium">{{ $tangPhong }}</span>
                                                </div>
                                                <div class="text-[11px] text-zinc-500 mt-0.5 truncate">
                                                    {{ $tenLoaiPhong }} - Đại diện: {{ $tenDaiDien }}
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

                        <div id="khungThongTinPhongChon" class="hidden the-xem-truoc-phong bg-white rounded-xl border border-zinc-200 p-3.5 space-y-3"></div>
                    </div>

                    <div class="bg-zinc-50 rounded-xl border border-zinc-200 p-4 space-y-3">
                        <div class="flex items-center justify-between gap-2 flex-wrap">
                            <div class="flex items-center gap-2">
                                <span class="w-5 h-5 rounded-full bg-zinc-900 text-white text-[10px] font-bold inline-flex items-center justify-center shrink-0">2</span>
                                <span class="font-semibold text-zinc-900">
                                    Chọn khách thuê ở cùng <span class="text-red-500">*</span>
                                </span>
                            </div>
                            <span id="demKhachCoTheThem" class="text-[11px] text-zinc-500 font-medium">
                                Chọn phòng trước để lọc người liên kết
                            </span>
                        </div>

                        <div class="flex items-stretch gap-2">
                            <div class="relative hop-chon-tim-kiem flex-1 min-w-0" id="hopChonKhachOCung">
                                <input type="hidden" name="maKhach" id="maKhachOCungThem"
                                    data-du-lieu-khach="{}"
                                    value="">

                                <button type="button"
                                    class="nut-kich-hoat-chon w-full px-3.5 py-2 text-left flex items-center justify-between gap-2">
                                    <span class="nhan-hien-thi text-zinc-400 truncate">Chọn người có mối quan hệ với khách chính...</span>
                                    <svg class="bieu-tuong-mui-ten w-4 h-4 text-zinc-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>

                                <div class="bang-lua-chon hidden absolute left-0 right-0 z-40 mt-1.5 flex flex-col overflow-hidden">
                                    <div class="p-2 border-b border-zinc-100 bg-zinc-50 space-y-2">
                                        <div class="grid grid-cols-2 gap-1 rounded-lg bg-zinc-200/70 p-0.5 text-[11px]">
                                            <button type="button" data-pham-vi-khach="lien_ket"
                                                class="nut-pham-vi-khach px-2.5 py-1 rounded-md font-semibold bg-white text-zinc-900 shadow-2xs transition-colors">
                                                Người có quan hệ (<span id="soLuongKhachLienKet">0</span>)
                                            </button>
                                            <button type="button" data-pham-vi-khach="nguoi_ngoai"
                                                class="nut-pham-vi-khach px-2.5 py-1 rounded-md font-medium text-zinc-600 hover:text-zinc-900 transition-colors">
                                                Tìm người ngoài
                                            </button>
                                        </div>

                                        <div class="relative">
                                            <input type="text"
                                                class="o-nhap-tim-kiem w-full px-3 py-1.5 pl-8 bg-white border border-zinc-200 rounded-lg text-xs text-zinc-900 placeholder:text-zinc-400"
                                                placeholder="Gõ họ tên, SĐT hoặc số CCCD...">
                                            <svg class="w-3.5 h-3.5 text-zinc-400 absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                            </svg>
                                        </div>
                                    </div>

                                    <div class="danh-sach-muc overflow-y-auto max-h-52 divide-y divide-zinc-100"></div>

                                    <div class="thong-bao-khong-tim-thay hidden p-4 text-center text-xs text-zinc-500 space-y-2">
                                        <div id="noiDungTrongKhachOCung">Chưa có người nào được gắn mối quan hệ với khách thuê chính.</div>
                                        <button type="button" id="nutChuyenTimNguoiNgoai"
                                            class="hidden px-3 py-1 rounded-lg border border-zinc-300 bg-white text-zinc-800 text-[11px] font-medium hover:bg-zinc-100">
                                            Tìm trong danh sách người ngoài
                                        </button>
                                    </div>

                                    <div id="ghiChuGioiHanKetQua" class="hidden px-3 py-1.5 text-[10px] text-zinc-500 bg-zinc-50 border-t border-zinc-100 text-center">
                                        Đang hiển thị tối đa 20 kết quả đầu tiên. Gõ thêm tên, SĐT hoặc CCCD để thu hẹp.
                                    </div>

                                    <div class="p-2 border-t border-zinc-100 bg-zinc-50">
                                        <button type="button" data-mo-them-nhanh-khach="maKhachOCungThem" data-bat-buoc-dinh-danh="0"
                                            class="w-full py-1.5 px-3 rounded-lg text-left text-[11px] font-semibold text-sky-700 hover:bg-white transition-colors">
                                            + Chưa có trong hệ thống? Thêm hồ sơ khách mới (không bắt buộc CCCD)
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <button type="button"
                                data-mo-them-nhanh-khach="maKhachOCungThem"
                                data-bat-buoc-dinh-danh="0"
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

                        <div id="khungThongTinKhachChon" class="hidden the-xem-truoc-khach bg-white rounded-xl border border-zinc-200 p-3.5 space-y-2.5"></div>
                    </div>
                    </div>

                    <div class="bg-zinc-50 rounded-xl border border-zinc-200 p-4 space-y-3">
                        <div class="flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full bg-zinc-900 text-white text-[10px] font-bold inline-flex items-center justify-center shrink-0">3</span>
                            <span class="font-semibold text-zinc-900">Thông tin cư trú</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div class="space-y-2">
                                <div>
                                    <label for="quanHeOCung" class="block font-medium text-zinc-700 mb-1">Quan hệ với khách thuê chính</label>
                                    <input type="text" name="quanHeVoiNguoiKy" id="quanHeOCung" placeholder="Ví dụ: Bạn cùng phòng, Vợ/Chồng..."
                                        class="w-full px-3 py-2 bg-white border border-zinc-200 rounded-lg text-zinc-900">
                                </div>
                                <div class="flex flex-wrap gap-1.5">
                                    <button type="button" data-goi-y-quan-he="Con" class="chip-goi-y-quan-he">Con</button>
                                    <button type="button" data-goi-y-quan-he="Vợ/Chồng" class="chip-goi-y-quan-he">Vợ/Chồng</button>
                                    <button type="button" data-goi-y-quan-he="Cha/Mẹ" class="chip-goi-y-quan-he">Cha/Mẹ</button>
                                    <button type="button" data-goi-y-quan-he="Anh/Chị/Em" class="chip-goi-y-quan-he">Anh/Chị/Em</button>
                                    <button type="button" data-goi-y-quan-he="Bạn cùng phòng" class="chip-goi-y-quan-he">Bạn cùng phòng</button>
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

                <div class="px-6 py-3.5 bg-zinc-50 border-t border-zinc-200 flex items-center justify-end gap-3 shrink-0">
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

    <!-- Modal sửa khách ở cùng -->
    <div id="modalSuaNguoiOCung" role="dialog" aria-modal="true" class="hop-thoai-modal modal-an fixed inset-0 z-50 bg-zinc-900/60 backdrop-blur-xs items-center justify-center p-4">
        <div class="chuyen-dong-modal khung-bieu-mau-dep bg-white rounded-2xl border border-zinc-200 shadow-2xl max-w-2xl w-full max-h-[92vh] flex flex-col overflow-hidden">
            <div class="px-6 py-4 bg-zinc-50 border-b border-zinc-200 flex items-center justify-between gap-4 shrink-0">
                <div>
                    <h3 class="text-sm font-semibold text-zinc-900 leading-tight">Cập nhật thông tin khách ở cùng</h3>
                </div>
                <button type="button" data-dong-modal class="nut-dong-modal" aria-label="Đóng hộp thoại">
                    <svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                            <label for="hoTenOCungSua" class="block font-medium text-zinc-700 mb-1">Họ và tên khách ở cùng</label>
                            <input type="text" id="hoTenOCungSua" readonly
                                class="w-full px-3 py-2 bg-zinc-100 border border-zinc-200 rounded-lg text-zinc-600 cursor-not-allowed">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label for="quanHeOCungSua" class="block font-medium text-zinc-700 mb-1">Quan hệ với khách thuê chính</label>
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
                        Lưu cập nhật
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal gỡ khách ở cùng -->
    <div id="modalGoKhachOCung" role="dialog" aria-modal="true" class="hop-thoai-modal modal-an fixed inset-0 z-50 bg-zinc-900/60 backdrop-blur-xs items-center justify-center p-4">
        <div class="chuyen-dong-modal khung-bieu-mau-dep bg-white rounded-2xl border border-zinc-200 shadow-2xl max-w-lg w-full flex flex-col overflow-hidden">
            <div class="px-6 py-4 bg-zinc-50 border-b border-zinc-200 flex items-center justify-between gap-4 shrink-0">
                <div>
                    <h3 class="text-sm font-semibold text-zinc-900">Gỡ mối quan hệ khách ở cùng</h3>
                    <p id="moTaGoOCung" class="text-[11px] text-zinc-500 mt-0.5"></p>
                </div>
                <button type="button" data-dong-modal class="nut-dong-modal" aria-label="Đóng hộp thoại">
                    <svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="bieuMauGoOCung" action="" method="POST" class="flex flex-col flex-1 overflow-hidden">
                @csrf
                @method('DELETE')

                <div class="px-6 py-5 space-y-4 text-xs">
                    <div class="p-3.5 rounded-xl bg-emerald-50/70 border border-emerald-200 text-emerald-900 text-[11px] leading-relaxed">
                        <strong>Cơ chế xóa mềm lưu lịch sử:</strong> Thao tác này không xóa dữ liệu khỏi cơ sở dữ liệu.
                        Hệ thống chốt ngày kết thúc ở để lưu vết người này đã từng ở cùng phòng của <strong id="tenKhachChinhGoOCung">-</strong> (từ ngày vào ở đến ngày rời đi), đồng thời giữ nguyên toàn bộ hồ sơ khách thuê.
                    </div>

                    <div id="khungNgayRoiGoOCung">
                        <label for="ngayRoiDiGoOCung" class="block font-medium text-zinc-700 mb-1">
                            Ngày kết thúc ở cùng (lưu vào Lịch sử lưu trú) <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="ngayRoiDi" id="ngayRoiDiGoOCung" required value="{{ date('Y-m-d') }}"
                            class="w-full px-3 py-2 bg-zinc-50 border border-zinc-200 rounded-lg text-zinc-900 tabular-nums focus:bg-white">
                    </div>

                    <div>
                        <label for="ghiChuGoOCung" class="block font-medium text-zinc-700 mb-1">Ghi chú / Lý do chuyển đi (tùy chọn)</label>
                        <input type="text" name="ghiChu" id="ghiChuGoOCung" maxlength="255" placeholder="Ví dụ: Đã chuyển sang phòng khác, chuyển công tác..."
                            class="w-full px-3 py-2 bg-zinc-50 border border-zinc-200 rounded-lg text-zinc-900 focus:bg-white">
                    </div>
                </div>

                <div class="px-6 py-3.5 bg-zinc-50 border-t border-zinc-200 flex items-center justify-end gap-2 shrink-0">
                    <button type="button" data-dong-modal
                        class="px-4 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-50 transition-colors">
                        Hủy
                    </button>
                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-red-600 text-white text-xs font-medium hover:bg-red-700 transition-colors">
                        Xác nhận gỡ ở cùng
                    </button>
                </div>
            </form>
        </div>
    </div>

    @include('partials.modal-them-nhanh-khach')
    @include('partials.modal-phong-to-anh')
</body>
</html>
