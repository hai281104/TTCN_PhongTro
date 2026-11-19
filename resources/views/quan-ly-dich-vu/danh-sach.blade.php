<!DOCTYPE html>
<html lang="vi" class="h-full bg-zinc-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Quản Lý Danh Mục Dịch Vụ - Hệ Thống Quản Lý Nhà Trọ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/quan-ly-dich-vu.css') }}">
    <script src="{{ asset('js/quan-ly-dich-vu.js') }}" defer></script>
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
            @include('partials.thanh-tab-dich-vu', ['tabHienTai' => 'danh-muc'])

            <!-- TIÊU ĐỀ & THAO TÁC -->
            <div class="bg-white border border-zinc-200 rounded-xl p-5 shadow-xs">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-zinc-900">Quản Lý Danh Mục Dịch Vụ</h2>
                        <p class="text-xs text-zinc-500 mt-1">
                            Quản lý tập trung Điện, Nước, Internet, Rác, Giữ xe và các dịch vụ phát sinh theo 3 nhóm tính phí.
                            Khi thay đổi đơn giá ở đây, các tháng cũ đã chốt vẫn bảo toàn đơn giá tại thời điểm chốt.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <a href="{{ route('su-dung-dich-vu.danh-sach') }}"
                            class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-50 transition-colors shadow-xs">
                            <span>Đi tới Sử dụng dịch vụ &rarr;</span>
                        </a>
                        <button type="button" id="nutMoModalThemDichVu"
                            class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors shadow-xs">
                            <span>+ Thêm dịch vụ mới</span>
                        </button>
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
                        <div>&bull; {{ $loi }}</div>
                    @endforeach
                </div>
            @endif

            <!-- THẺ KPI -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-xs">
                    <div class="text-xs text-zinc-500">Tổng dịch vụ trong danh mục</div>
                    <div class="text-2xl font-bold text-zinc-900 mt-1 tabular-nums">{{ $tongDichVu }}</div>
                    <div class="text-[11px] text-zinc-400 mt-1">Đang áp dụng: {{ $soDangApDung }} dịch vụ</div>
                </div>
                <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-xs">
                    <div class="text-xs text-zinc-500">Theo chỉ số đồng hồ</div>
                    <div class="text-2xl font-bold text-sky-700 mt-1 tabular-nums">{{ $soTheoChiSo }}</div>
                    <div class="text-[11px] text-zinc-400 mt-1">Điện, Nước (chỉ số mới - cũ)</div>
                </div>
                <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-xs">
                    <div class="text-xs text-zinc-500">Theo số lượng</div>
                    <div class="text-2xl font-bold text-amber-700 mt-1 tabular-nums">{{ $soTheoSoLuong }}</div>
                    <div class="text-[11px] text-zinc-400 mt-1">Giữ xe, đầu người...</div>
                </div>
                <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-xs">
                    <div class="text-xs text-zinc-500">Cố định hàng tháng</div>
                    <div class="text-2xl font-bold text-emerald-700 mt-1 tabular-nums">{{ $soCoDinh }}</div>
                    <div class="text-[11px] text-zinc-400 mt-1">Wi-Fi, Rác, Vệ sinh...</div>
                </div>
            </div>

            <!-- BỘ LỌC TÌM KIẾM -->
            <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-xs">
                <form action="{{ route('dich-vu.danh-sach') }}" method="GET" class="flex flex-wrap items-center gap-3">
                    <input type="text" name="tuKhoa" value="{{ request('tuKhoa') }}"
                        placeholder="Tìm theo tên dịch vụ hoặc đơn vị tính..."
                        class="flex-1 min-w-[220px] px-3.5 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-xs text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white">

                    <select name="loaiTinhPhi"
                        class="px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-xs text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white">
                        <option value="">Tất cả loại tính phí</option>
                        @foreach ($danhSachLoaiTinhPhi as $maLoai => $moTaLoai)
                            <option value="{{ $maLoai }}" {{ request('loaiTinhPhi') === $maLoai ? 'selected' : '' }}>
                                {{ $moTaLoai }}
                            </option>
                        @endforeach
                    </select>

                    <select name="trangThai"
                        class="px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-xs text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white">
                        <option value="">Tất cả trạng thái</option>
                        <option value="1" {{ request('trangThai') === '1' ? 'selected' : '' }}>Đang áp dụng</option>
                        <option value="0" {{ request('trangThai') === '0' ? 'selected' : '' }}>Ngưng áp dụng</option>
                    </select>

                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors">
                        Lọc
                    </button>
                    @if (request()->anyFilled(['tuKhoa', 'loaiTinhPhi', 'trangThai']))
                        <a href="{{ route('dich-vu.danh-sach') }}"
                            class="px-3 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-600 text-xs font-medium hover:bg-zinc-100 transition-colors">
                            Xóa lọc
                        </a>
                    @endif
                </form>
            </div>

            <!-- BẢNG DANH MỤC DỊCH VỤ -->
            @if ($danhSachDichVu->isEmpty())
                <div class="bg-white border border-zinc-200 rounded-xl p-12 text-center shadow-xs space-y-2">
                    <div class="text-sm font-semibold text-zinc-900">Không tìm thấy dịch vụ nào phù hợp</div>
                    <p class="text-xs text-zinc-500">Thử thay đổi bộ lọc hoặc nhấn "+ Thêm dịch vụ mới".</p>
                </div>
            @else
                <div class="bg-white border border-zinc-200 rounded-xl overflow-hidden shadow-xs">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-zinc-200 text-xs">
                            <thead class="bg-zinc-50 text-zinc-500 font-medium text-[11px] border-b border-zinc-200">
                                <tr>
                                    <th scope="col" class="px-4 py-2.5 text-left whitespace-nowrap">Tên dịch vụ</th>
                                    <th scope="col" class="px-4 py-2.5 text-left whitespace-nowrap">Loại tính phí</th>
                                    <th scope="col" class="px-4 py-2.5 text-left whitespace-nowrap">Đơn vị tính</th>
                                    <th scope="col" class="px-4 py-2.5 text-right whitespace-nowrap">Đơn giá hiện hành</th>
                                    <th scope="col" class="px-4 py-2.5 text-center whitespace-nowrap">Số kỳ đã ghi nhận</th>
                                    <th scope="col" class="px-4 py-2.5 text-center whitespace-nowrap">Trạng thái</th>
                                    <th scope="col" class="px-4 py-2.5 text-right whitespace-nowrap">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-200 bg-white">
                                @foreach ($danhSachDichVu as $dv)
                                    <tr class="hover:bg-zinc-50/80 transition-colors">
                                        <td class="px-4 py-3 whitespace-nowrap font-semibold text-zinc-900">
                                            {{ $dv->tenDichVu }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            @if ($dv->loaiTinhPhi === 'THEO_CHI_SO')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-sky-50 text-sky-700 border border-sky-200">
                                                    Theo chỉ số đồng hồ
                                                </span>
                                            @elseif ($dv->loaiTinhPhi === 'THEO_SO_LUONG')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                                    Theo số lượng
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-indigo-50 text-indigo-700 border border-indigo-200">
                                                    Cố định hàng tháng
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-zinc-700">
                                            {{ $dv->donViTinh }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-right font-bold text-zinc-900 tabular-nums">
                                            {{ number_format($dv->donGia, 0, ',', '.') }} đ
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-center tabular-nums text-zinc-600">
                                            {{ $dv->su_dung_dich_vu_count }} lượt
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-center">
                                            @if ($dv->dangApDung)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    Đang áp dụng
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-zinc-100 text-zinc-500 border border-zinc-200">
                                                    Ngưng áp dụng
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-right">
                                            <div class="nhom-thao-tac">
                                                <button type="button"
                                                    data-hanh-dong="sua-dich-vu"
                                                    data-ma-dich-vu="{{ $dv->maDichVu }}"
                                                    data-ten-dich-vu="{{ $dv->tenDichVu }}"
                                                    data-loai-tinh-phi="{{ $dv->loaiTinhPhi }}"
                                                    data-don-vi-tinh="{{ $dv->donViTinh }}"
                                                    data-don-gia="{{ (int) $dv->donGia }}"
                                                    data-dang-ap-dung="{{ $dv->dangApDung ? '1' : '0' }}"
                                                    class="nut-thao-tac nut-thao-tac-sua">
                                                    <span>Sửa</span>
                                                </button>

                                                <form action="{{ route('dich-vu.doi-trang-thai', $dv->maDichVu) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                        class="nut-thao-tac {{ $dv->dangApDung ? 'nut-thao-tac-canh-bao' : 'nut-thao-tac-chinh' }}">
                                                        <span>{{ $dv->dangApDung ? 'Ngưng' : 'Áp dụng' }}</span>
                                                    </button>
                                                </form>

                                                @if ($dv->su_dung_dich_vu_count === 0)
                                                    <form action="{{ route('dich-vu.xoa', $dv->maDichVu) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="nut-thao-tac nut-thao-tac-xoa">
                                                            <span>Xóa</span>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </main>
    </div>

    <!-- MODAL THÊM DỊCH VỤ MỚI -->
    <div id="modalThemDichVu" class="hop-thoai-modal modal-an fixed inset-0 z-50 bg-zinc-900/60 backdrop-blur-xs items-center justify-center p-4">
        <div class="chuyen-dong-modal khung-bieu-mau-dep bg-white rounded-2xl border border-zinc-200 shadow-2xl max-w-lg w-full flex flex-col overflow-hidden">
            <div class="px-6 py-4 bg-zinc-50 border-b border-zinc-200 flex items-center justify-between gap-4 shrink-0">
                <div>
                    <h3 class="text-sm font-semibold text-zinc-900">Thêm dịch vụ mới</h3>
                    <p class="text-[11px] text-zinc-500 mt-0.5">Khai báo tên, đơn vị tính và cách tính tiền tự động</p>
                </div>
                <button type="button" data-dong-modal class="w-8 h-8 rounded-lg text-zinc-400 hover:text-zinc-700 hover:bg-zinc-200/60 flex items-center justify-center">
                    &times;
                </button>
            </div>

            <form action="{{ route('dich-vu.tao-moi') }}" method="POST" class="flex flex-col flex-1 overflow-hidden">
                @csrf
                <div class="px-6 py-5 space-y-4 text-xs">
                    <div>
                        <label for="tenDichVuThem" class="block font-medium text-zinc-700 mb-1">Tên dịch vụ <span class="text-red-500">*</span></label>
                        <input type="text" name="tenDichVu" id="tenDichVuThem" required placeholder="Ví dụ: Điện, Nước, Wi-Fi, Giữ xe máy..."
                            class="w-full px-3 py-2 bg-zinc-50 border border-zinc-200 rounded-lg text-zinc-900 focus:bg-white">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="loaiTinhPhiThem" class="block font-medium text-zinc-700 mb-1">Loại tính phí <span class="text-red-500">*</span></label>
                            <select name="loaiTinhPhi" id="loaiTinhPhiThem" required
                                class="w-full px-3 py-2 bg-zinc-50 border border-zinc-200 rounded-lg text-zinc-900 focus:bg-white">
                                @foreach ($danhSachLoaiTinhPhi as $maLoai => $moTaLoai)
                                    <option value="{{ $maLoai }}">{{ $moTaLoai }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="donViTinhThem" class="block font-medium text-zinc-700 mb-1">Đơn vị tính <span class="text-red-500">*</span></label>
                            <input type="text" name="donViTinh" id="donViTinhThem" required value="kWh" placeholder="kWh, m3, phòng/tháng..."
                                class="w-full px-3 py-2 bg-zinc-50 border border-zinc-200 rounded-lg text-zinc-900 focus:bg-white">
                        </div>
                    </div>

                    <div>
                        <label for="donGiaThem" class="block font-medium text-zinc-700 mb-1">Đơn giá hiện hành (đ) <span class="text-red-500">*</span></label>
                        <input type="text" inputmode="numeric" name="donGia" id="donGiaThem" required placeholder="Ví dụ: 3.500"
                            class="dinh-dang-tien w-full px-3 py-2 bg-zinc-50 border border-zinc-200 rounded-lg text-zinc-900 tabular-nums focus:bg-white">
                    </div>

                    <div class="flex items-center gap-2 pt-1">
                        <input type="hidden" name="dangApDung" value="0">
                        <input type="checkbox" name="dangApDung" id="dangApDungThem" value="1" checked
                            class="rounded border-zinc-300 text-zinc-900">
                        <label for="dangApDungThem" class="text-zinc-700 font-medium">Áp dụng ngay cho các kỳ chốt sổ sắp tới</label>
                    </div>
                </div>

                <div class="px-6 py-3.5 bg-zinc-50 border-t border-zinc-200 flex items-center justify-end gap-2">
                    <button type="button" data-dong-modal
                        class="px-4 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-50 transition-colors">
                        Hủy
                    </button>
                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors">
                        Lưu dịch vụ
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL SỬA DỊCH VỤ -->
    <div id="modalSuaDichVu" class="hop-thoai-modal modal-an fixed inset-0 z-50 bg-zinc-900/60 backdrop-blur-xs items-center justify-center p-4">
        <div class="chuyen-dong-modal khung-bieu-mau-dep bg-white rounded-2xl border border-zinc-200 shadow-2xl max-w-lg w-full flex flex-col overflow-hidden">
            <div class="px-6 py-4 bg-zinc-50 border-b border-zinc-200 flex items-center justify-between gap-4 shrink-0">
                <div>
                    <h3 class="text-sm font-semibold text-zinc-900">Cập nhật thông tin dịch vụ</h3>
                    <p class="text-[11px] text-zinc-500 mt-0.5">Đổi đơn giá không làm sai lệch số liệu các tháng cũ đã chốt</p>
                </div>
                <button type="button" data-dong-modal class="w-8 h-8 rounded-lg text-zinc-400 hover:text-zinc-700 hover:bg-zinc-200/60 flex items-center justify-center">
                    &times;
                </button>
            </div>

            <form id="bieuMauSuaDichVu" action="" method="POST" class="flex flex-col flex-1 overflow-hidden">
                @csrf
                @method('PUT')
                <div class="px-6 py-5 space-y-4 text-xs">
                    <div>
                        <label for="tenDichVuSua" class="block font-medium text-zinc-700 mb-1">Tên dịch vụ <span class="text-red-500">*</span></label>
                        <input type="text" name="tenDichVu" id="tenDichVuSua" required
                            class="w-full px-3 py-2 bg-zinc-50 border border-zinc-200 rounded-lg text-zinc-900 focus:bg-white">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="loaiTinhPhiSua" class="block font-medium text-zinc-700 mb-1">Loại tính phí <span class="text-red-500">*</span></label>
                            <select name="loaiTinhPhi" id="loaiTinhPhiSua" required
                                class="w-full px-3 py-2 bg-zinc-50 border border-zinc-200 rounded-lg text-zinc-900 focus:bg-white">
                                @foreach ($danhSachLoaiTinhPhi as $maLoai => $moTaLoai)
                                    <option value="{{ $maLoai }}">{{ $moTaLoai }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="donViTinhSua" class="block font-medium text-zinc-700 mb-1">Đơn vị tính <span class="text-red-500">*</span></label>
                            <input type="text" name="donViTinh" id="donViTinhSua" required
                                class="w-full px-3 py-2 bg-zinc-50 border border-zinc-200 rounded-lg text-zinc-900 focus:bg-white">
                        </div>
                    </div>

                    <div>
                        <label for="donGiaSua" class="block font-medium text-zinc-700 mb-1">Đơn giá hiện hành (đ) <span class="text-red-500">*</span></label>
                        <input type="text" inputmode="numeric" name="donGia" id="donGiaSua" required
                            class="dinh-dang-tien w-full px-3 py-2 bg-zinc-50 border border-zinc-200 rounded-lg text-zinc-900 tabular-nums focus:bg-white">
                    </div>

                    <div class="flex items-center gap-2 pt-1">
                        <input type="hidden" name="dangApDung" value="0">
                        <input type="checkbox" name="dangApDung" id="dangApDungSua" value="1"
                            class="rounded border-zinc-300 text-zinc-900">
                        <label for="dangApDungSua" class="text-zinc-700 font-medium">Đang áp dụng</label>
                    </div>
                </div>

                <div class="px-6 py-3.5 bg-zinc-50 border-t border-zinc-200 flex items-center justify-end gap-2">
                    <button type="button" data-dong-modal
                        class="px-4 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-50 transition-colors">
                        Hủy
                    </button>
                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors">
                        Cập nhật dịch vụ
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

