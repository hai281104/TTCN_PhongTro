<!DOCTYPE html>
<html lang="vi" class="h-full bg-zinc-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi Tiết Lịch Sử Lưu Trú - {{ $khachThue->hoTen }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/quan-ly-lich-su-luu-tru.css') }}">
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
                            class="px-3 py-1.5 rounded-lg text-xs font-medium text-zinc-600 hover:text-zinc-900 hover:bg-zinc-100 transition-colors">
                            Khách ở cùng
                        </a>
                        <a href="{{ route('lich-su-luu-tru.danh-sach') }}"
                            class="px-3 py-1.5 rounded-lg text-xs font-medium bg-zinc-900 text-white">
                            Lịch sử lưu trú
                        </a>
                        <a href="{{ route('dich-vu.danh-sach') }}"
                            class="px-3 py-1.5 rounded-lg text-xs font-medium text-zinc-600 hover:text-zinc-900 hover:bg-zinc-100 transition-colors">
                            Dịch vụ
                        </a>
                    </nav>
                </div>

                <div class="flex items-center gap-4">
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

        <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
            @php
                $bangGioiTinh = ['NAM' => 'Nam', 'NU' => 'Nữ', 'KHAC' => 'Khác'];
            @endphp

            <div class="flex items-center justify-between gap-3">
                <a href="{{ route('lich-su-luu-tru.danh-sach', request()->query()) }}"
                    class="inline-flex items-center gap-1.5 text-xs font-medium text-zinc-600 hover:text-zinc-900 transition-colors">
                    <span>Quay lại tra cứu lịch sử khách thuê</span>
                </a>
                <a href="{{ route('khach-thue.chi-tiet', $khachThue->maKhach) }}"
                    class="px-3.5 py-1.5 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-50 transition-colors shadow-xs">
                    Mở hồ sơ khách thuê
                </a>
            </div>

            <!-- Thông tin cá nhân -->
            <section class="bg-white border border-zinc-200 rounded-xl p-6 shadow-xs space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-4 border-b border-zinc-100">
                    <div>
                        <h2 class="text-xl font-bold text-zinc-900">{{ $khachThue->hoTen }}</h2>
                        <p class="text-xs text-zinc-500 mt-1">
                            {{ $bangGioiTinh[$khachThue->gioiTinh] ?? 'Nam' }}
                            -
                            Ngày sinh: <strong class="text-zinc-700 tabular-nums">{{ $khachThue->ngaySinh ? \Carbon\Carbon::parse($khachThue->ngaySinh)->format('d/m/Y') : '-' }}</strong>
                            @if ($tuoiHienTai !== null)
                                ({{ $tuoiHienTai }} tuổi)
                            @endif
                        </p>
                    </div>

                    <div class="flex items-center gap-2 shrink-0 text-xs">
                        <span class="px-3 py-1 rounded-full bg-zinc-100 border border-zinc-200 font-semibold text-zinc-800 tabular-nums">
                            {{ count($chiTietCacDot) }} đợt lưu trú - {{ $soPhongDaO }} phòng - {{ $tongNgayTichLuy }} ngày
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 text-xs">
                    <div>
                        <span class="text-zinc-500 block">Số CMND / CCCD</span>
                        <strong class="text-zinc-900 tabular-nums">{{ $khachThue->soCCCD ?: 'Chưa cập nhật' }}</strong>
                    </div>
                    <div>
                        <span class="text-zinc-500 block">Số điện thoại</span>
                        <strong class="text-zinc-900 tabular-nums">{{ $khachThue->soDienThoai ?: 'Chưa cập nhật' }}</strong>
                    </div>
                    <div>
                        <span class="text-zinc-500 block">Nghề nghiệp</span>
                        <span class="text-zinc-800 font-medium">{{ $khachThue->ngheNghiep ?: 'Chưa cập nhật' }}</span>
                    </div>
                    <div>
                        <span class="text-zinc-500 block">Quê quán / Địa chỉ</span>
                        <span class="text-zinc-800 font-medium">{{ $khachThue->diaChi ?: 'Chưa cập nhật' }}</span>
                    </div>
                </div>
            </section>

            <!-- Tóm tắt xác minh lưu trú -->
            <section id="ketLuanXacMinhCaNhan" class="rounded-xl border p-5 shadow-xs space-y-3 text-xs {{ count($chiTietCacDot) > 0 ? 'bg-emerald-50/70 border-emerald-200 text-emerald-950' : 'bg-zinc-50 border-zinc-200 text-zinc-800' }}">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h3 class="text-xs font-semibold uppercase tracking-wider">
                        Kết luận xác minh lưu trú (Phục vụ kiểm tra / Công an)
                    </h3>
                    @if (count($chiTietCacDot) > 0)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800 border border-emerald-300">
                            CÓ — Từng / đang ở tại nhà trọ
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-zinc-200 text-zinc-700 border border-zinc-300">
                            KHÔNG — Chưa từng lưu trú tại nhà trọ
                        </span>
                    @endif
                </div>

                @if (count($chiTietCacDot) > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="bg-white/90 rounded-lg border border-emerald-200 p-3">
                            <span class="text-zinc-500 block">1. Có từng ở tại nhà trọ hay không?</span>
                            <strong class="text-emerald-800 mt-0.5 block">
                                CÓ — Đã ghi nhận {{ count($chiTietCacDot) }} đợt lưu trú tại {{ $soPhongDaO }} phòng (tổng {{ $tongNgayTichLuy }} ngày).
                            </strong>
                        </div>
                        <div class="bg-white/90 rounded-lg border border-emerald-200 p-3">
                            <span class="text-zinc-500 block mb-1">2. Các khoảng thời gian đã lưu trú:</span>
                            <ul class="space-y-1 tabular-nums">
                                @foreach ($chiTietCacDot as $mucTomTat)
                                    @php
                                        $dotTt = $mucTomTat['banGhi'];
                                        $spTt = optional($mucTomTat['phong'])->soPhong ?: '?';
                                    @endphp
                                    <li class="text-zinc-900 font-medium">
                                        Phòng {{ $spTt }}:
                                        {{ $dotTt->ngayVaoO ? \Carbon\Carbon::parse($dotTt->ngayVaoO)->format('d/m/Y') : '-' }}
                                        đến
                                        {{ $dotTt->ngayRoiDi ? \Carbon\Carbon::parse($dotTt->ngayRoiDi)->format('d/m/Y') : 'Hiện tại' }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @else
                    <div class="bg-white rounded-lg border border-zinc-200 p-3 text-zinc-700">
                        Cá nhân <strong>{{ $khachThue->hoTen }}</strong> chưa từng được ghi nhận lưu trú ở bất kỳ phòng nào tại nhà trọ.
                    </div>
                @endif
            </section>

            <!-- Chi tiết các đợt lưu trú -->
            <section id="danhSachDotLuuTruChiTiet" class="space-y-4">
                <h3 class="text-sm font-semibold text-zinc-900 uppercase tracking-wider">
                    Chi tiết lịch sử lưu trú (Thời gian ở, Phòng đã ở &amp; Người ở chung)
                </h3>

                @forelse ($chiTietCacDot as $muc)
                    @php
                        $dot = $muc['banGhi'];
                        $phong = $muc['phong'];
                        $hd = $muc['hopDong'];
                        $dangO = $dot->ngayRoiDi === null;
                        $nguoiOChung = $muc['danhSachNguoiOChung'];
                    @endphp
                    <div class="bg-white border border-zinc-200 rounded-xl p-5 shadow-xs space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-zinc-100">
                            <div class="flex items-center gap-2.5 flex-wrap">
                                @if ($phong)
                                    <a href="{{ route('phong-tro.chi-tiet', $phong->maPhong) }}"
                                        class="text-base font-bold text-zinc-900 hover:underline">
                                        Phòng {{ $phong->soPhong }}
                                    </a>
                                    <span class="px-2 py-0.5 rounded bg-zinc-100 text-zinc-600 text-xs font-medium">
                                        {{ $phong->tang ?: 'Tầng 1' }}
                                    </span>
                                    <span class="text-xs text-zinc-500">
                                        {{ optional($phong->loaiPhong)->tenLoaiPhong ?: 'Tiêu chuẩn' }}
                                    </span>
                                @else
                                    <span class="text-base font-bold text-zinc-900">Phòng không xác định</span>
                                @endif

                                @if ($hd)
                                    <a href="{{ route('hop-dong.chi-tiet', $hd->maHopDong) }}"
                                        class="text-xs text-sky-700 hover:underline font-medium">
                                        (#HD-{{ str_pad($hd->maHopDong, 4, '0', STR_PAD_LEFT) }})
                                    </a>
                                @endif
                            </div>

                            @if ($dangO)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 self-start sm:self-center">
                                    Đang lưu trú hiện tại
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-zinc-100 text-zinc-600 border border-zinc-200 self-start sm:self-center">
                                    Đã rời phòng
                                </span>
                            @endif
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs bg-zinc-50 rounded-xl border border-zinc-200 p-3.5">
                            <div>
                                <span class="text-zinc-500 block">Thời gian ở (Từ ngày đến ngày)</span>
                                <strong class="text-zinc-900 tabular-nums mt-0.5 block">
                                    {{ $dot->ngayVaoO ? \Carbon\Carbon::parse($dot->ngayVaoO)->format('d/m/Y') : '-' }}
                                    đến
                                    {{ $dot->ngayRoiDi ? \Carbon\Carbon::parse($dot->ngayRoiDi)->format('d/m/Y') : 'Hiện tại' }}
                                </strong>
                            </div>
                            <div>
                                <span class="text-zinc-500 block">Tổng thời gian lưu trú</span>
                                <strong class="text-zinc-900 mt-0.5 block">{{ $muc['thoiGianMoTa'] }}</strong>
                            </div>
                            <div>
                                <span class="text-zinc-500 block">Vai trò trong đợt ở</span>
                                <span class="font-medium text-zinc-800 mt-0.5 block">{{ $muc['vaiTroHienThi'] }}</span>
                            </div>
                        </div>

                        <!-- Người ở chung phòng -->
                        <div class="space-y-2">
                            <div class="text-xs font-semibold text-zinc-800">
                                Ở chung phòng với ({{ count($nguoiOChung) }} người):
                            </div>

                            @if (empty($nguoiOChung))
                                <div class="px-3.5 py-2.5 rounded-lg bg-zinc-50 border border-zinc-200 text-xs text-zinc-500 italic">
                                    Ở một mình trong khoảng thời gian này (không có người ở chung phòng).
                                </div>
                            @else
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                    @foreach ($nguoiOChung as $banChung)
                                        <div class="rounded-lg border border-zinc-200 bg-white px-3.5 py-2.5 flex items-start justify-between gap-2 text-xs">
                                            <div class="min-w-0">
                                                <a href="{{ route('lich-su-luu-tru.chi-tiet', $banChung['maKhach']) }}"
                                                    class="font-bold text-zinc-900 hover:text-sky-700 hover:underline">
                                                    {{ $banChung['hoTen'] }}
                                                </a>
                                                <div class="text-[11px] text-zinc-500 mt-0.5">
                                                    {{ $banChung['vaiTro'] }} - SĐT: <span class="tabular-nums">{{ $banChung['soDienThoai'] }}</span>
                                                </div>
                                                <div class="text-[11px] text-zinc-500 tabular-nums mt-0.5">
                                                    Thời gian ở chung: <strong class="text-zinc-700">{{ $banChung['thoiGianChung'] }}</strong>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="bg-white border border-zinc-200 rounded-xl p-8 text-center text-xs text-zinc-500">
                        Khách thuê này chưa có bản ghi lịch sử lưu trú nào.
                    </div>
                @endforelse
            </section>
        </main>
    </div>
</body>
</html>
