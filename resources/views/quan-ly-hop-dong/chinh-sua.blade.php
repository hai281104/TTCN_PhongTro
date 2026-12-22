<!DOCTYPE html>
<html lang="vi" class="h-full bg-zinc-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Chỉnh Sửa Hợp Đồng #HD-{{ str_pad($hopDong->maHopDong, 4, '0', STR_PAD_LEFT) }} - Quản Lý Nhà Trọ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/quan-ly-hop-dong.css') }}">
    <script src="{{ asset('js/xem-truoc-anh-va-phong-to.js') }}" defer></script>
    <script src="{{ asset('js/them-nhanh-khach.js') }}" defer></script>
    <script src="{{ asset('js/quan-ly-hop-dong.js') }}" defer></script>
</head>
<body class="h-full font-sans antialiased text-zinc-900 bg-zinc-50">
    <div class="min-h-full">
        <header class="bg-white border-b border-zinc-200 sticky top-0 z-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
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
                            class="px-3 py-1.5 rounded-lg text-xs font-medium bg-zinc-900 text-white">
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

        <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
            @php
                $laChoHieuLuc = $hopDong->trangThaiHD === \App\Models\HopDong::TRANG_THAI_CHO_HIEU_LUC;
            @endphp

            @if (session('thongBaoThanhCong'))
                <div class="p-4 rounded-xl border border-emerald-200 bg-emerald-50/70 text-emerald-800 text-xs flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span>{{ session('thongBaoThanhCong') }}</span>
                    </div>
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

            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-4">
                    <a href="{{ route('hop-dong.danh-sach') }}"
                        class="inline-flex items-center gap-1.5 text-xs font-medium text-zinc-600 hover:text-zinc-900 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        <span>Danh sách hợp đồng</span>
                    </a>
                    <span class="text-zinc-300">|</span>
                    <a href="{{ route('hop-dong.chi-tiet', $hopDong->maHopDong) }}"
                        class="text-xs font-medium text-sky-700 hover:underline">
                        Xem chi tiết hợp đồng
                    </a>
                </div>

                @if ($hopDong->dangHieuLuc())
                    <button type="button"
                        data-hanh-dong="mo-modal-ket-thuc"
                        data-ma-hop-dong="{{ $hopDong->maHopDong }}"
                        data-so-phong="{{ optional($hopDong->phongTro)->soPhong }}"
                        data-tien-coc="{{ $hopDong->tienDatCoc }}"
                        class="px-3.5 py-1.5 rounded-lg border border-red-200 bg-white text-red-600 text-xs font-medium hover:bg-red-50 transition-colors shadow-xs">
                        Thanh lý hợp đồng
                    </button>
                @endif
            </div>

            <!-- Form sửa thông tin hợp đồng -->
            <section id="khungChinhSuaHopDong" class="bg-white border border-zinc-200 rounded-xl p-6 shadow-xs space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 pb-4 border-b border-zinc-100">
                    <div>
                        <div class="flex items-center gap-2.5 flex-wrap">
                            <h2 class="text-xl font-bold text-zinc-900">
                                Chỉnh Sửa Hợp Đồng #HD-{{ str_pad($hopDong->maHopDong, 4, '0', STR_PAD_LEFT) }}
                            </h2>
                            @if ($hopDong->trangThaiHD === 'HIEU_LUC')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Đang hiệu lực
                                </span>
                            @elseif ($hopDong->trangThaiHD === 'SAP_HET_HAN')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                    Sắp hết hạn
                                </span>
                            @elseif ($laChoHieuLuc)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-sky-50 text-sky-700 border border-sky-200">
                                    Chờ hiệu lực
                                </span>
                            @endif
                        </div>
                        <p class="text-xs text-zinc-500 mt-1">
                            Phòng: <strong class="text-zinc-900">Phòng {{ optional($hopDong->phongTro)->soPhong }}</strong>
                            ({{ optional(optional($hopDong->phongTro)->loaiPhong)->tenLoaiPhong ?? 'Chưa phân loại' }} · Tối đa {{ optional($hopDong->phongTro)->soNguoiToiDa ?? 1 }} người) |
                            Người đại diện: <strong class="text-zinc-900">{{ optional($hopDong->khachThue)->hoTen }}</strong>
                            ({{ optional($hopDong->khachThue)->soDienThoai ?: 'Chưa có SĐT' }})
                        </p>
                    </div>
                </div>

                <form id="bieuMauCapNhatHopDong" action="{{ route('hop-dong.cap-nhat', $hopDong->maHopDong) }}" method="POST" class="space-y-4 text-xs">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                        <div>
                            <label for="ngayBatDauSuaHD" class="block font-medium text-zinc-700 mb-1">Ngày bắt đầu tính tiền</label>
                            @if ($laChoHieuLuc)
                                <input type="date" name="ngayBatDau" id="ngayBatDauSuaHD" required
                                    value="{{ old('ngayBatDau', $hopDong->ngayBatDau ? \Carbon\Carbon::parse($hopDong->ngayBatDau)->format('Y-m-d') : '') }}"
                                    class="w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 tabular-nums focus:bg-white focus:outline-none focus:ring-1 focus:ring-zinc-900">
                            @else
                                <input type="text" id="ngayBatDauSuaHD" readonly
                                    value="{{ $hopDong->ngayBatDau ? \Carbon\Carbon::parse($hopDong->ngayBatDau)->format('d/m/Y') : '-' }}"
                                    class="w-full px-3 py-2 bg-zinc-100 border border-zinc-200 rounded-lg text-zinc-600 tabular-nums cursor-not-allowed">
                            @endif
                        </div>

                        <div>
                            <label for="ngayKetThucSuaHD" class="block font-medium text-zinc-700 mb-1">
                                Ngày kết thúc / dự kiến trả
                                <span id="dauBatBuocNgayKetThucSuaHD" class="{{ old('trangThaiHD', $hopDong->trangThaiHD) === 'SAP_HET_HAN' ? '' : 'hidden' }} text-red-500">*</span>
                            </label>
                            <input type="date" name="ngayKetThuc" id="ngayKetThucSuaHD"
                                min="{{ $hopDong->ngayBatDau ? \Carbon\Carbon::parse($hopDong->ngayBatDau)->format('Y-m-d') : '' }}"
                                value="{{ old('ngayKetThuc', $hopDong->ngayKetThuc ? \Carbon\Carbon::parse($hopDong->ngayKetThuc)->format('Y-m-d') : '') }}"
                                class="w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 tabular-nums focus:bg-white focus:outline-none focus:ring-1 focus:ring-zinc-900">
                        </div>

                        <div>
                            <label for="giaThueChotSuaHD" class="block font-medium text-zinc-700 mb-1">
                                Giá thuê chốt (đ/tháng) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" name="giaThueChot" id="giaThueChotSuaHD" required
                                value="{{ old('giaThueChot', number_format($hopDong->giaThueChot, 0, ',', '.')) }}"
                                class="dinh-dang-tien w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 tabular-nums focus:bg-white focus:outline-none focus:ring-1 focus:ring-zinc-900">
                        </div>

                        <div>
                            <label for="tienDatCocSuaHD" class="block font-medium text-zinc-700 mb-1">
                                Tiền đặt cọc (đ) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" name="tienDatCoc" id="tienDatCocSuaHD" required
                                value="{{ old('tienDatCoc', number_format($hopDong->tienDatCoc, 0, ',', '.')) }}"
                                class="dinh-dang-tien w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 tabular-nums focus:bg-white focus:outline-none focus:ring-1 focus:ring-zinc-900">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-start">
                        @if (!$laChoHieuLuc)
                            <div class="md:col-span-4">
                                <label for="trangThaiHDSua" class="block font-medium text-zinc-700 mb-1">Trạng thái hợp đồng</label>
                                <select name="trangThaiHD" id="trangThaiHDSua"
                                    class="w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 focus:bg-white focus:outline-none focus:ring-1 focus:ring-zinc-900">
                                    <option value="HIEU_LUC" {{ old('trangThaiHD', $hopDong->trangThaiHD) === 'HIEU_LUC' ? 'selected' : '' }}>Đang hiệu lực</option>
                                    <option value="SAP_HET_HAN" {{ old('trangThaiHD', $hopDong->trangThaiHD) === 'SAP_HET_HAN' ? 'selected' : '' }}>Sắp hết hạn (phòng chuyển Sắp trả)</option>
                                </select>
                            </div>
                        @endif

                        <div class="{{ $laChoHieuLuc ? 'md:col-span-12' : 'md:col-span-8' }}">
                            <label for="ghiChuSuaHD" class="block font-medium text-zinc-700 mb-1">Ghi chú điều khoản hợp đồng</label>
                            <input type="text" name="ghiChu" id="ghiChuSuaHD" maxlength="255"
                                value="{{ old('ghiChu', $hopDong->ghiChu) }}"
                                placeholder="Ghi chú thêm về thỏa thuận, phụ lục hợp đồng..."
                                class="w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 focus:bg-white focus:outline-none focus:ring-1 focus:ring-zinc-900">
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-zinc-100">
                        <a href="{{ route('hop-dong.chi-tiet', $hopDong->maHopDong) }}"
                            class="px-3.5 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-50 transition-colors">
                            Quay lại chi tiết
                        </a>
                        <button type="submit"
                            class="px-4 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors shadow-xs">
                            Lưu thay đổi hợp đồng
                        </button>
                    </div>
                </form>
            </section>

            <!-- Quản lý người ở cùng -->
            @include('quan-ly-hop-dong.partials.quan-ly-nguoi-o-cung')
        </main>
    </div>

    <!-- Modal thanh lý hợp đồng -->
    <div id="modalKetThucHopDong" role="dialog" aria-modal="true" class="hop-thoai-modal modal-an fixed inset-0 z-50 bg-zinc-900/50 backdrop-blur-xs items-center justify-center p-4">
        <div class="chuyen-dong-modal bg-white rounded-xl border border-zinc-200 shadow-xl max-w-md w-full p-6">
            <div class="flex items-center justify-between pb-3 border-b border-zinc-100 mb-4">
                <h3 class="text-sm font-semibold text-zinc-900">Thanh Lý / Kết Thúc Hợp Đồng</h3>
                <button type="button" data-dong-modal class="nut-dong-modal" aria-label="Đóng hộp thoại">
                    <svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <p class="text-xs text-zinc-600 mb-4">
                Bạn đang thực hiện kết thúc hợp đồng thuê <strong class="text-zinc-900">Phòng {{ optional($hopDong->phongTro)->soPhong }}</strong>. Toàn bộ người đang cư trú sẽ được chốt ngày rời đi và lưu vào lịch sử.
            </p>

            <form id="bieuMauKetThucHopDong" action="{{ route('hop-dong.ket-thuc', $hopDong->maHopDong) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="space-y-4 text-xs">
                    <div>
                        <label for="inputNgayKetThuc" class="block font-medium text-zinc-700 mb-1">
                            Ngày trả phòng / Kết thúc hợp đồng <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="ngayKetThuc" id="inputNgayKetThuc" required value="{{ date('Y-m-d') }}"
                            class="w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white">
                    </div>

                    <div>
                        <label for="inputTienHoanCoc" class="block font-medium text-zinc-700 mb-1">
                            Số tiền cọc hoàn trả lại cho khách (đ)
                        </label>
                        <input type="text" inputmode="numeric" name="tienHoanCoc" id="inputTienHoanCoc" placeholder="0" value="{{ number_format($hopDong->tienDatCoc, 0, ',', '.') }}"
                            class="dinh-dang-tien w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white tabular-nums">
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end gap-2 pt-4 border-t border-zinc-100">
                    <button type="button" data-dong-modal
                        class="px-3.5 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-50 transition-colors">
                        Hủy
                    </button>
                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-red-600 text-white text-xs font-medium hover:bg-red-700 transition-colors shadow-xs">
                        Xác nhận thanh lý
                    </button>
                </div>
            </form>
        </div>
    </div>

    @include('partials.modal-them-nhanh-khach')
    @include('partials.modal-phong-to-anh')
</body>
</html>
