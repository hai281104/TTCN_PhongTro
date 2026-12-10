<!DOCTYPE html>
<html lang="vi" class="h-full bg-zinc-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tra Cứu Lịch Sử Khách Thuê - Hệ Thống Quản Lý Nhà Trọ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/quan-ly-lich-su-luu-tru.css') }}">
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
            <!-- TIÊU ĐỀ TRANG -->
            <div class="bg-white border border-zinc-200 rounded-xl p-5 shadow-xs">
                <h2 class="text-xl font-bold text-zinc-900">Quản Lý &amp; Tra Cứu Lịch Sử Khách Thuê</h2>
            </div>

            <!-- BỘ LỌC & TÌM KIẾM KHÁCH THUÊ -->
            <section id="boLocLichSuLuuTru" class="bg-white border border-zinc-200 rounded-xl p-5 shadow-xs">
                <form action="{{ route('lich-su-luu-tru.danh-sach') }}" method="GET" class="space-y-4 text-xs">
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3.5">
                        <div class="sm:col-span-4">
                            <label for="hoTenTimKiem" class="block font-medium text-zinc-700 mb-1">
                                Họ tên khách thuê (tìm gần đúng)
                            </label>
                            <input type="text" name="hoTen" id="hoTenTimKiem" value="{{ request('hoTen', request('tuKhoa')) }}"
                                placeholder="Ví dụ: Nguyễn, Hằng, Minh..."
                                class="w-full px-3.5 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white">
                        </div>

                        <div class="sm:col-span-3">
                            <label for="soCccdTimKiem" class="block font-medium text-zinc-700 mb-1">
                                Số CMND / CCCD
                            </label>
                            <input type="text" name="soCCCD" id="soCccdTimKiem" value="{{ request('soCCCD') }}"
                                placeholder="Nhập đầy đủ hoặc một phần số CCCD..."
                                class="w-full px-3.5 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 tabular-nums focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="gioiTinhLichSu" class="block font-medium text-zinc-700 mb-1">Giới tính</label>
                            <select name="gioiTinh" id="gioiTinhLichSu"
                                class="w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white">
                                <option value="">Tất cả</option>
                                <option value="NAM" {{ request('gioiTinh') === 'NAM' ? 'selected' : '' }}>Nam</option>
                                <option value="NU" {{ request('gioiTinh') === 'NU' ? 'selected' : '' }}>Nữ</option>
                                <option value="KHAC" {{ request('gioiTinh') === 'KHAC' ? 'selected' : '' }}>Khác</option>
                            </select>
                        </div>

                        <div class="sm:col-span-3">
                            <label class="block font-medium text-zinc-700 mb-1">Độ tuổi (Từ - Đến)</label>
                            <div class="grid grid-cols-2 gap-2">
                                <input type="number" name="tuTuoi" id="tuTuoiLichSu" min="0" max="120" value="{{ request('tuTuoi') }}"
                                    placeholder="Từ tuổi"
                                    class="w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 tabular-nums focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white">
                                <input type="number" name="denTuoi" id="denTuoiLichSu" min="0" max="120" value="{{ request('denTuoi') }}"
                                    placeholder="Đến tuổi"
                                    class="w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 tabular-nums focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3.5 items-end">
                        <div class="sm:col-span-4">
                            <label for="maPhongLichSu" class="block font-medium text-zinc-700 mb-1">Lọc theo phòng đã / đang ở</label>
                            <select name="maPhong" id="maPhongLichSu"
                                class="w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white">
                                <option value="">-- Tất cả các phòng --</option>
                                @foreach ($danhSachPhong as $phongLoc)
                                    <option value="{{ $phongLoc->maPhong }}" {{ (string) request('maPhong') === (string) $phongLoc->maPhong ? 'selected' : '' }}>
                                        Phòng {{ $phongLoc->soPhong }}{{ $phongLoc->tang ? ' (' . $phongLoc->tang . ')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="sm:col-span-4">
                            <label for="trangThaiCuTruLichSu" class="block font-medium text-zinc-700 mb-1">Tình trạng lưu trú</label>
                            <select name="trangThaiCuTru" id="trangThaiCuTruLichSu"
                                class="w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white">
                                <option value="">-- Cả đang ở &amp; đã rời đi --</option>
                                <option value="DANG_O" {{ request('trangThaiCuTru') === 'DANG_O' ? 'selected' : '' }}>Đang lưu trú hiện tại</option>
                                <option value="DA_ROI_DI" {{ request('trangThaiCuTru') === 'DA_ROI_DI' ? 'selected' : '' }}>Đã từng ở &amp; đã rời phòng</option>
                            </select>
                        </div>

                        <div class="sm:col-span-4 flex items-center gap-2">
                            <button type="submit"
                                class="flex-1 px-4 py-2 rounded-lg bg-zinc-900 text-white font-medium hover:bg-zinc-800 transition-colors">
                                Tìm kiếm lịch sử khách thuê
                            </button>
                            @if ($daTimKiem)
                                <a href="{{ route('lich-su-luu-tru.danh-sach') }}"
                                    class="px-3.5 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-600 font-medium hover:bg-zinc-100 transition-colors">
                                    Đặt lại
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </section>

            <!-- KẾT QUẢ TRA CỨU (KHÔNG LOAD ALL KHI CHƯA TÌM KIẾM) -->
            @if (!$daTimKiem)
                <section id="trangThaiChuaTraCuu" class="bg-white border border-zinc-200 rounded-xl p-12 text-center shadow-xs">
                    <div class="text-sm font-semibold text-zinc-900">
                        Nhập tiêu chí tìm kiếm ở trên để tra cứu lịch sử lưu trú
                    </div>
                </section>
            @else
                <section id="khungBangLichSuLuuTru" class="bg-white border border-zinc-200 rounded-xl overflow-hidden shadow-xs">
                    <div class="px-5 py-3.5 bg-zinc-50 border-b border-zinc-200 flex items-center justify-between gap-2">
                        <div>
                            <h3 class="text-sm font-semibold text-zinc-900">Kết quả tìm kiếm khách thuê có lịch sử lưu trú</h3>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-zinc-100 border border-zinc-200 text-[11px] font-medium text-zinc-700 tabular-nums shrink-0">
                            Tìm thấy {{ $danhSachKhachKetQua->total() }} khách thuê
                        </span>
                    </div>

                    @if ($danhSachKhachKetQua->isEmpty())
                        <div class="p-12 text-center">
                            <div class="text-sm font-semibold text-zinc-900">Không tìm thấy khách thuê nào khớp với bộ lọc</div>
                        </div>
                    @else
                        @php
                            $bangGioiTinh = ['NAM' => 'Nam', 'NU' => 'Nữ', 'KHAC' => 'Khác'];
                        @endphp
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-zinc-200 text-xs">
                                <thead class="bg-zinc-50 text-zinc-500 font-medium text-[11px] border-b border-zinc-200">
                                    <tr>
                                        <th scope="col" class="px-4 py-2.5 text-left whitespace-nowrap">Khách thuê</th>
                                        <th scope="col" class="px-4 py-2.5 text-center whitespace-nowrap">Tuổi</th>
                                        <th scope="col" class="px-4 py-2.5 text-left whitespace-nowrap">Số CCCD</th>
                                        <th scope="col" class="px-4 py-2.5 text-left whitespace-nowrap">Phòng đã ở</th>
                                        <th scope="col" class="px-4 py-2.5 text-center whitespace-nowrap">Số đợt</th>
                                        <th scope="col" class="px-4 py-2.5 text-right whitespace-nowrap">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-zinc-200 bg-white">
                                    @foreach ($danhSachKhachKetQua as $khach)
                                        @php
                                            $tuoi = $khach->ngaySinh ? \Carbon\Carbon::parse($khach->ngaySinh)->age : null;
                                            $cacPhongTomTat = $khach->lichSuCuTru
                                                ->map(fn ($ct) => optional(optional($ct->hopDong)->phongTro)->soPhong)
                                                ->filter()
                                                ->unique()
                                                ->values();
                                            $dangOHienTai = $khach->lichSuCuTru->contains(fn ($ct) => $ct->ngayRoiDi === null);
                                        @endphp
                                        <tr class="hover:bg-zinc-50/80 transition-colors">
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <a href="{{ route('lich-su-luu-tru.chi-tiet', array_merge(['maKhach' => $khach->maKhach], request()->query())) }}"
                                                    class="font-bold text-zinc-900 hover:text-sky-700 hover:underline o-cat-gon"
                                                    title="{{ $khach->diaChi ? $khach->hoTen . ' — ' . $khach->diaChi : $khach->hoTen }}">
                                                    {{ $khach->hoTen }}
                                                </a>
                                            </td>

                                            <td class="px-4 py-3 text-center whitespace-nowrap tabular-nums text-zinc-700"
                                                title="{{ $khach->ngaySinh ? 'Ngày sinh: ' . \Carbon\Carbon::parse($khach->ngaySinh)->format('d/m/Y') : '' }}">
                                                {{ $bangGioiTinh[$khach->gioiTinh] ?? 'Nam' }} · {{ $tuoi !== null ? $tuoi . ' tuổi' : '-' }}
                                            </td>

                                            <td class="px-4 py-3 whitespace-nowrap tabular-nums font-medium text-zinc-900"
                                                title="SĐT: {{ $khach->soDienThoai ?: '-' }}">
                                                {{ $khach->soCCCD ?: '-' }}
                                            </td>

                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <div class="inline-flex flex-nowrap items-center gap-1.5">
                                                    @foreach ($cacPhongTomTat as $sp)
                                                        <span class="the-thong-tin">Phòng {{ $sp }}</span>
                                                    @endforeach
                                                    @if ($dangOHienTai)
                                                        <span class="nhan-trang-thai nhan-trang-thai-thanh-cong">Đang lưu trú</span>
                                                    @else
                                                        <span class="nhan-trang-thai nhan-trang-thai-trung-tinh">Đã rời đi</span>
                                                    @endif
                                                </div>
                                            </td>

                                            <td class="px-4 py-3 text-center whitespace-nowrap tabular-nums font-semibold text-zinc-800">
                                                {{ $khach->lich_su_cu_tru_count }} đợt
                                            </td>

                                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                                <a href="{{ route('lich-su-luu-tru.chi-tiet', array_merge(['maKhach' => $khach->maKhach], request()->query())) }}"
                                                    class="nut-thao-tac nut-thao-tac-chinh"
                                                    title="Xem chi tiết lịch sử">
                                                    <span>Xem lịch sử</span>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if ($danhSachKhachKetQua->hasPages())
                            <div class="px-4 py-3 border-t border-zinc-200 bg-zinc-50/50">
                                @include('partials.phan-trang-nhanh', ['paginator' => $danhSachKhachKetQua])
                            </div>
                        @endif
                    @endif
                </section>
            @endif
        </main>
    </div>
</body>
</html>
