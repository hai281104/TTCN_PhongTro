<!DOCTYPE html>
<html lang="vi" class="h-full bg-zinc-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Nhà Trọ - Trang Chủ Trọ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/tong-quan.css') }}">
    <script src="{{ asset('js/tong-quan.js') }}" defer></script>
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
                            class="px-3 py-1.5 rounded-lg text-xs font-medium bg-zinc-900 text-white">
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
                            class="px-3 py-1.5 rounded-lg text-xs font-medium text-zinc-600 hover:text-zinc-900 hover:bg-zinc-100 transition-colors">
                            Dịch vụ
                        </a>
                    </nav>
                </div>

                <div class="flex items-center gap-4">
                    <div class="text-right hidden sm:block">
                        <div class="text-sm font-medium text-zinc-900">{{ Auth::user()->email }}</div>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                            Chủ trọ
                        </span>
                    </div>

                    <form action="{{ route('dang-xuat') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-zinc-300 bg-white hover:bg-zinc-100 text-zinc-700 text-xs font-medium transition-colors shadow-xs">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                <polyline points="16 17 21 12 16 7"></polyline>
                                <line x1="21" y1="12" x2="9" y2="12"></line>
                            </svg>
                            <span>Đăng xuất</span>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <!-- NỘI DUNG CHÍNH -->
        <main class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
            <!-- BANNER CHÀO MỪNG -->
            <div class="bg-white border border-zinc-200 rounded-xl p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-semibold text-zinc-900">Xin chào, Chủ trọ!</h2>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('phong-tro.danh-sach') }}"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors shadow-xs">
                        <span>Quản lý phòng trọ</span>
                    </a>
                    <a href="{{ route('khach-thue.danh-sach') }}"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-50 transition-colors shadow-xs">
                        <span>Hồ sơ khách thuê</span>
                    </a>
                </div>
            </div>

            @if (!empty($soKhaiBaoChoDuyet) && $soKhaiBaoChoDuyet > 0)
                <div class="thong-bao-cho-duyet px-5 py-3 flex flex-wrap items-center justify-between gap-3 text-xs">
                    <span>
                        Có <strong class="text-zinc-900 tabular-nums">{{ $soKhaiBaoChoDuyet }}</strong> khai báo người ở cùng đang chờ kiểm duyệt.
                    </span>
                    <a href="{{ route('khai-bao-o-cung.danh-sach') }}" class="nut-thao-tac nut-thao-tac-chinh">
                        <span>Xem &amp; duyệt</span>
                    </a>
                </div>
            @endif

            <!-- CÁC THẺ THỐNG KÊ (DỮ LIỆU TỪ CONTROLLER / DATABASE) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <!-- Tổng số phòng -->
                <a href="{{ route('phong-tro.danh-sach') }}" class="bg-white border border-zinc-200 rounded-xl p-5 shadow-xs hover:border-zinc-300 transition-all block">
                    <div class="text-xs font-medium text-zinc-500 uppercase tracking-wider">Tổng số phòng</div>
                    <div class="text-2xl font-bold text-zinc-900 mt-2 tabular-nums">{{ $tongSoPhong }}</div>
                </a>

                <!-- Phòng đang thuê -->
                <a href="{{ route('phong-tro.danh-sach', ['trangThaiPhong' => 'DANG_THUE']) }}" class="bg-white border border-zinc-200 rounded-xl p-5 shadow-xs hover:border-zinc-300 transition-all block">
                    <div class="text-xs font-medium text-zinc-500 uppercase tracking-wider">Phòng đang thuê</div>
                    <div class="text-2xl font-bold text-zinc-900 mt-2 tabular-nums">{{ $phongDangThue }}</div>
                </a>

                <!-- Phòng trống -->
                <a href="{{ route('phong-tro.danh-sach', ['trangThaiPhong' => 'TRONG']) }}" class="bg-white border border-zinc-200 rounded-xl p-5 shadow-xs hover:border-zinc-300 transition-all block">
                    <div class="text-xs font-medium text-zinc-500 uppercase tracking-wider">Phòng trống</div>
                    <div class="text-2xl font-bold text-zinc-900 mt-2 tabular-nums">{{ $phongTrong }}</div>
                </a>

                <!-- Hồ sơ khách thuê -->
                <a href="{{ route('khach-thue.danh-sach') }}" class="bg-white border border-zinc-200 rounded-xl p-5 shadow-xs hover:border-zinc-300 transition-all block">
                    <div class="text-xs font-medium text-zinc-500 uppercase tracking-wider">Khách thuê</div>
                    <div class="text-2xl font-bold text-zinc-900 mt-2 tabular-nums">{{ $tongKhachThue }}</div>
                </a>

                <!-- Công nợ chưa thu -->
                <div class="bg-white border border-zinc-200 rounded-xl p-5 shadow-xs block">
                    <div class="text-xs font-medium text-zinc-500 uppercase tracking-wider">Công nợ chưa thu</div>
                    <div class="text-2xl font-bold text-zinc-900 mt-2 tabular-nums">
                        {{ number_format($tongTienNo, 0, ',', '.') }} đ
                    </div>
                    <div class="text-xs text-zinc-500 mt-1 font-medium">
                        {{ $soPhieuThuChuaThanhToan }} phiếu thu chưa trả
                    </div>
                </div>
            </div>

            <!-- BẢNG PHÒNG TRỌ VÀ TRẠNG THÁI GẦN NHẤT -->
            <div class="bg-white border border-zinc-200 rounded-xl p-6 shadow-xs">
                <div class="flex items-center justify-between pb-3 border-b border-zinc-100 mb-4">
                    <div>
                        <h3 class="text-sm font-semibold text-zinc-900 uppercase tracking-wider">Theo dõi phòng trọ</h3>
                    </div>
                    <a href="{{ route('phong-tro.danh-sach') }}" class="text-xs font-medium text-zinc-600 hover:text-zinc-900 transition-colors">
                        Xem tất cả phòng
                    </a>
                </div>

                @if ($danhSachPhongGanDay->count() > 0)
                    <div class="overflow-x-auto rounded-lg border border-zinc-200">
                        <table class="min-w-full divide-y divide-zinc-200 text-xs">
                            <thead class="bg-zinc-50 text-zinc-600 font-medium text-left">
                                <tr>
                                    <th scope="col" class="px-4 py-3">Phòng</th>
                                    <th scope="col" class="px-4 py-3">Loại phòng</th>
                                    <th scope="col" class="px-4 py-3 text-right">Giá thuê</th>
                                    <th scope="col" class="px-4 py-3 text-center">Trạng thái</th>
                                    <th scope="col" class="px-4 py-3">Khách thuê</th>
                                    <th scope="col" class="px-4 py-3 text-right">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-200 bg-white">
                                @foreach ($danhSachPhongGanDay as $phong)
                                    <tr class="hover:bg-zinc-50 transition-colors">
                                        <td class="px-4 py-3 font-bold text-zinc-900">
                                            Phòng {{ $phong->soPhong }}
                                        </td>
                                        <td class="px-4 py-3 text-zinc-700" title="Tối đa {{ $phong->soNguoiToiDa }} người">
                                            <span class="the-thong-tin">
                                                {{ $phong->loaiPhong ? $phong->loaiPhong->tenLoaiPhong : 'Chưa phân loại' }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right tabular-nums text-zinc-800">
                                            {{ number_format($phong->donGiaMacDinh, 0, ',', '.') }} đ
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            @if ($phong->trangThaiPhong === 'TRONG')
                                                <span class="nhan-trang-thai nhan-trang-thai-thanh-cong">Trống</span>
                                            @elseif ($phong->trangThaiPhong === 'DANG_THUE')
                                                <span class="nhan-trang-thai nhan-trang-thai-thong-tin">Đang thuê</span>
                                            @elseif ($phong->trangThaiPhong === 'SAP_TRA')
                                                <span class="nhan-trang-thai nhan-trang-thai-sap-tra">Sắp trả</span>
                                            @elseif ($phong->trangThaiPhong === 'SAP_THUE')
                                                <span class="nhan-trang-thai nhan-trang-thai-cho">Sắp thuê</span>
                                            @else
                                                <span class="nhan-trang-thai nhan-trang-thai-canh-bao">Đang sửa chữa</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-zinc-700">
                                            @if ($phong->hopDongHieuLuc && $phong->hopDongHieuLuc->khachThue)
                                                @php
                                                    $khachTongQuan = $phong->hopDongHieuLuc->khachThue;
                                                    $moTaKhachTongQuan = trim($khachTongQuan->hoTen . ($khachTongQuan->soDienThoai ? ' · ' . $khachTongQuan->soDienThoai : ''));
                                                @endphp
                                                <span class="font-medium text-zinc-900 o-cat-gon" title="{{ $moTaKhachTongQuan }}">{{ $khachTongQuan->hoTen }}</span>
                                            @else
                                                <span class="text-zinc-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            <a href="{{ route('phong-tro.chi-tiet', $phong->maPhong) }}" class="nut-thao-tac">
                                                <span>Chi tiết</span>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-6 text-center text-xs text-zinc-500 bg-zinc-50 rounded-lg border border-zinc-200">
                        Chưa có dữ liệu phòng trọ nào.
                    </div>
                @endif
            </div>
        </main>
    </div>
</body>
</html>
