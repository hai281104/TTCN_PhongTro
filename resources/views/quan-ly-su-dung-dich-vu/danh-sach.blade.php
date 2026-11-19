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

            <!-- TIÊU ĐỀ & CHUYỂN TRANG -->
            <div class="bg-white border border-zinc-200 rounded-xl p-5 shadow-xs">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-zinc-900">
                            Quản Lý Sử Dụng Dịch Vụ — Kỳ {{ str_pad($thang, 2, '0', STR_PAD_LEFT) }}/{{ $nam }}
                        </h2>
                        <p class="text-xs text-zinc-500 mt-1">
                            Ghi nhận đồng loạt Điện, Nước (tự lấy chỉ số mới kỳ {{ str_pad($thangTruoc, 2, '0', STR_PAD_LEFT) }}/{{ $namTruoc }} làm chỉ số cũ),
                            Giữ xe và dịch vụ cố định theo từng phòng. Dữ liệu tự động đồng bộ sang Phiếu thu chưa thanh toán.
                        </p>
                    </div>

                    <a href="{{ route('dich-vu.danh-sach') }}"
                        class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-50 transition-colors shadow-xs shrink-0">
                        <span>Quản lý danh mục dịch vụ &rarr;</span>
                    </a>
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

            <!-- CHỌN KỲ & BỘ LỌC -->
            <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-xs">
                <form action="{{ route('su-dung-dich-vu.danh-sach') }}" method="GET" class="flex flex-wrap items-center gap-3 text-xs">
                    <div class="flex items-center gap-2">
                        <label for="chonThang" class="font-medium text-zinc-700 whitespace-nowrap">Kỳ thu:</label>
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
                        <option value="">Tất cả phòng đang thuê</option>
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
                        Xem kỳ
                    </button>
                    @if (request()->anyFilled(['maHopDong', 'tuKhoa']))
                        <a href="{{ route('su-dung-dich-vu.danh-sach', ['thang' => $thang, 'nam' => $nam]) }}"
                            class="px-3 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-600 font-medium hover:bg-zinc-100 transition-colors">
                            Xóa lọc
                        </a>
                    @endif
                </form>
            </div>

            <!-- THẺ KPI KỲ ĐANG CHỌN -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-xs">
                    <div class="text-xs text-zinc-500">Tiến độ chốt sổ kỳ {{ str_pad($thang, 2, '0', STR_PAD_LEFT) }}/{{ $nam }}</div>
                    <div class="text-2xl font-bold text-zinc-900 mt-1 tabular-nums">{{ $soPhongDaChot }} / {{ $tongSoPhongKy }} phòng</div>
                    <div class="text-[11px] text-zinc-400 mt-1">Số phòng đã ghi nhận dịch vụ</div>
                </div>
                <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-xs">
                    <div class="text-xs text-zinc-500">Tổng tiền dịch vụ kỳ này</div>
                    <div class="text-2xl font-bold text-emerald-700 mt-1 tabular-nums">{{ number_format($tongTienDichVuKy, 0, ',', '.') }} đ</div>
                    <div class="text-[11px] text-zinc-400 mt-1">Cộng dồn Điện, Nước, Wi-Fi, Rác, Xe</div>
                </div>
                <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-xs">
                    <div class="text-xs text-zinc-500">Tổng điện tiêu thụ</div>
                    <div class="text-2xl font-bold text-sky-700 mt-1 tabular-nums">{{ rtrim(rtrim(number_format($tongDienTieuThu, 2, ',', '.'), '0'), ',') }} kWh</div>
                    <div class="text-[11px] text-zinc-400 mt-1">Toàn nhà trọ trong kỳ</div>
                </div>
                <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-xs">
                    <div class="text-xs text-zinc-500">Tổng nước tiêu thụ</div>
                    <div class="text-2xl font-bold text-indigo-700 mt-1 tabular-nums">{{ rtrim(rtrim(number_format($tongNuocTieuThu, 2, ',', '.'), '0'), ',') }} m³</div>
                    <div class="text-[11px] text-zinc-400 mt-1">Toàn nhà trọ trong kỳ</div>
                </div>
            </div>

            <!-- DANH SÁCH SỬ DỤNG DỊCH VỤ THEO TỪNG PHÒNG -->
            @if ($danhSachHopDong->isEmpty())
                <div class="bg-white border border-zinc-200 rounded-xl p-12 text-center shadow-xs space-y-2">
                    <div class="text-sm font-semibold text-zinc-900">Không có phòng / hợp đồng nào phù hợp trong kỳ này</div>
                    <p class="text-xs text-zinc-500">Thử đổi kỳ tháng/năm hoặc lập hợp đồng thuê phòng mới.</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($danhSachHopDong as $hd)
                        @php
                            $phieuThuKy = $hd->phieuThu->first();
                            $daThanhToan = $phieuThuKy && $phieuThuKy->trangThai === \App\Models\PhieuThu::TRANG_THAI_DA_THANH_TOAN;
                            $tongTienPhongNay = $hd->suDungDichVu->sum('thanhTien');
                        @endphp
                        <div class="bg-white border border-zinc-200 rounded-xl overflow-hidden shadow-xs">
                            <div class="px-5 py-3.5 bg-zinc-50 border-b border-zinc-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <a href="{{ route('phong-tro.chi-tiet', $hd->maPhong) }}" class="text-sm font-bold text-zinc-900 hover:underline">
                                        Phòng {{ optional($hd->phongTro)->soPhong }}
                                    </a>
                                    <span class="text-xs text-zinc-500">
                                        <a href="{{ route('hop-dong.chi-tiet', $hd->maHopDong) }}" class="text-sky-700 hover:underline">
                                            #HD-{{ str_pad($hd->maHopDong, 4, '0', STR_PAD_LEFT) }}
                                        </a>
                                        &middot; Đại diện: <strong class="text-zinc-800">{{ optional($hd->khachThue)->hoTen ?? '—' }}</strong>
                                    </span>

                                    @if ($daThanhToan)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Phiếu thu đã thanh toán (Đã khóa sửa)
                                        </span>
                                    @elseif ($hd->suDungDichVu->isNotEmpty())
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-sky-50 text-sky-700 border border-sky-200">
                                            Đã chốt {{ $hd->suDungDichVu->count() }} dịch vụ
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                            Chưa chốt kỳ {{ str_pad($thang, 2, '0', STR_PAD_LEFT) }}/{{ $nam }}
                                        </span>
                                    @endif
                                </div>

                                <div class="flex items-center gap-3 shrink-0">
                                    <div class="text-right text-xs">
                                        <span class="text-zinc-500">Tổng dịch vụ:</span>
                                        <strong class="text-zinc-900 tabular-nums ml-1">{{ number_format($tongTienPhongNay, 0, ',', '.') }} đ</strong>
                                    </div>

                                    @if (!$daThanhToan)
                                        <button type="button"
                                            data-mo-chot-so="{{ $hd->maHopDong }}"
                                            class="px-3.5 py-1.5 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors">
                                            {{ $hd->suDungDichVu->isNotEmpty() ? 'Cập nhật chỉ số' : 'Chốt chỉ số & dịch vụ' }}
                                        </button>
                                    @else
                                        <span class="px-3 py-1.5 rounded-lg bg-zinc-100 border border-zinc-200 text-zinc-400 text-xs font-medium">
                                            Đã khóa sổ
                                        </span>
                                    @endif
                                </div>
                            </div>

                            @if ($hd->suDungDichVu->isNotEmpty())
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-zinc-200 text-xs">
                                        <thead class="bg-white text-zinc-500 font-medium text-[11px]">
                                            <tr>
                                                <th class="px-5 py-2 text-left">Dịch vụ</th>
                                                <th class="px-4 py-2 text-left">Cách tính</th>
                                                <th class="px-4 py-2 text-right">Chỉ số cũ &rarr; mới</th>
                                                <th class="px-4 py-2 text-right">Số lượng sử dụng</th>
                                                <th class="px-4 py-2 text-right">Đơn giá chốt</th>
                                                <th class="px-4 py-2 text-right">Thành tiền</th>
                                                @if (!$daThanhToan)
                                                    <th class="px-5 py-2 text-right">Thao tác</th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-zinc-100 bg-white">
                                            @foreach ($hd->suDungDichVu as $sd)
                                                @php
                                                    $dvItem = $sd->dichVu;
                                                @endphp
                                                <tr class="hover:bg-zinc-50/70">
                                                    <td class="px-5 py-2.5 font-semibold text-zinc-900">
                                                        {{ optional($dvItem)->tenDichVu ?? 'Dịch vụ' }}
                                                    </td>
                                                    <td class="px-4 py-2.5 text-zinc-600">
                                                        @if (optional($dvItem)->loaiTinhPhi === 'THEO_CHI_SO')
                                                            Theo chỉ số
                                                        @elseif (optional($dvItem)->loaiTinhPhi === 'THEO_SO_LUONG')
                                                            Theo số lượng
                                                        @else
                                                            Cố định tháng
                                                        @endif
                                                    </td>
                                                    <td class="px-4 py-2.5 text-right text-zinc-600 tabular-nums">
                                                        @if ($sd->chiSoCu !== null && $sd->chiSoMoi !== null)
                                                            {{ rtrim(rtrim($sd->chiSoCu, '0'), '.') }} &rarr; {{ rtrim(rtrim($sd->chiSoMoi, '0'), '.') }}
                                                        @else
                                                            —
                                                        @endif
                                                    </td>
                                                    <td class="px-4 py-2.5 text-right font-medium text-zinc-900 tabular-nums">
                                                        {{ rtrim(rtrim($sd->soLuong, '0'), '.') }} {{ optional($dvItem)->donViTinh ?? '' }}
                                                    </td>
                                                    <td class="px-4 py-2.5 text-right text-zinc-700 tabular-nums">
                                                        {{ number_format($sd->donGiaApDung, 0, ',', '.') }} đ
                                                    </td>
                                                    <td class="px-4 py-2.5 text-right font-bold text-zinc-900 tabular-nums">
                                                        {{ number_format($sd->thanhTien, 0, ',', '.') }} đ
                                                    </td>
                                                    @if (!$daThanhToan)
                                                        <td class="px-5 py-2.5 text-right">
                                                            <form action="{{ route('su-dung-dich-vu.xoa', $sd->maSuDung) }}" method="POST" class="inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="nut-thao-tac nut-thao-tac-xoa">
                                                                    <span>Xóa</span>
                                                                </button>
                                                            </form>
                                                        </td>
                                                    @endif
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="px-5 py-4 text-xs text-zinc-500 flex items-center justify-between">
                                    <span>Chưa chốt dữ liệu sử dụng dịch vụ cho kỳ {{ str_pad($thang, 2, '0', STR_PAD_LEFT) }}/{{ $nam }}.</span>
                                    <button type="button" data-mo-chot-so="{{ $hd->maHopDong }}"
                                        class="text-sky-700 font-medium hover:underline">
                                        Bấm để nhập nhanh từ kỳ trước &rarr;
                                    </button>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </main>
    </div>

    <div id="duLieuChotSoJson" class="hidden" data-du-lieu='@json($duLieuChotSoTheoHopDong)'></div>

    <!-- MODAL CHỐT CHỈ SỐ & SỬ DỤNG DỊCH VỤ CHO PHÒNG -->
    <div id="modalChotSoDichVu" class="hop-thoai-modal modal-an fixed inset-0 z-50 bg-zinc-900/60 backdrop-blur-xs items-center justify-center p-4">
        <div class="chuyen-dong-modal khung-bieu-mau-dep bg-white rounded-2xl border border-zinc-200 shadow-2xl max-w-4xl w-full max-h-[92vh] flex flex-col overflow-hidden">
            <div class="px-6 py-4 bg-zinc-50 border-b border-zinc-200 flex items-center justify-between gap-4 shrink-0">
                <div>
                    <h3 id="tieuDeModalChotSo" class="text-sm font-semibold text-zinc-900">Chốt dịch vụ phòng</h3>
                    <p id="moTaModalChotSo" class="text-[11px] text-zinc-500 mt-0.5"></p>
                </div>
                <button type="button" data-dong-modal class="w-8 h-8 rounded-lg text-zinc-400 hover:text-zinc-700 hover:bg-zinc-200/60 flex items-center justify-center shrink-0">
                    &times;
                </button>
            </div>

            <form id="bieuMauChotSo" action="{{ route('su-dung-dich-vu.chot-so') }}" method="POST" class="flex flex-col flex-1 min-h-0 overflow-hidden">
                @csrf
                <input type="hidden" name="maHopDong" id="maHopDongChotSo" value="">
                <input type="hidden" name="thang" value="{{ $thang }}">
                <input type="hidden" name="nam" value="{{ $nam }}">

                <div class="px-6 py-5 overflow-y-auto flex-1 space-y-4 text-xs">
                    <div id="loiChotSoDichVu" class="hidden p-3 rounded-xl border border-red-200 bg-red-50 text-red-700 text-xs space-y-1"></div>

                    <div class="overflow-x-auto rounded-xl border border-zinc-200">
                        <table class="min-w-full divide-y divide-zinc-200 text-xs">
                            <thead class="bg-zinc-50 text-zinc-500 font-medium text-[11px]">
                                <tr>
                                    <th class="px-3 py-2.5 text-left">Dịch vụ</th>
                                    <th class="px-3 py-2.5 text-left">Chỉ số / Số lượng nhập</th>
                                    <th class="px-3 py-2.5 text-right whitespace-nowrap">Sản lượng tính phí</th>
                                    <th class="px-3 py-2.5 text-right whitespace-nowrap">Đơn giá chốt (đ)</th>
                                    <th class="px-3 py-2.5 text-right whitespace-nowrap">Thành tiền</th>
                                </tr>
                            </thead>
                            <tbody id="danhSachDongChotSo" class="divide-y divide-zinc-200 bg-white"></tbody>
                        </table>
                    </div>
                </div>

                <div class="px-6 py-3.5 bg-zinc-50 border-t border-zinc-200 flex items-center justify-between gap-4 shrink-0">
                    <div class="text-xs">
                        <span class="text-zinc-500">Tổng tiền dịch vụ dự kiến:</span>
                        <strong id="tongTienDuKienChotSo" class="text-sm text-emerald-700 tabular-nums ml-1">0 đ</strong>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="button" data-dong-modal
                            class="px-4 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-50 transition-colors">
                            Hủy
                        </button>
                        <button type="submit"
                            class="px-4 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors">
                            Lưu chốt sổ kỳ {{ str_pad($thang, 2, '0', STR_PAD_LEFT) }}/{{ $nam }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

