<!DOCTYPE html>
<html lang="vi" class="h-full bg-zinc-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Quản Lý Phiếu Thu - Hệ Thống Quản Lý Nhà Trọ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/quan-ly-phieu-thu.css') }}?v=6">
    <script src="{{ asset('js/quan-ly-phieu-thu.js') }}?v=5" defer></script>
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
                            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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

        <!-- MAIN -->
        <main class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-5">
            @include('partials.thanh-tab-dich-vu', ['tabHienTai' => 'phieu-thu', 'thang' => $thang, 'nam' => $nam])

            <!-- TIÊU ĐỀ & NÚT PHÁT SINH HÀNG LOẠT CUỐI THÁNG -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                <h2 class="text-xl font-semibold text-zinc-900 tabular-nums">
                    Quản Lý Phiếu Thu · Kỳ {{ str_pad($thang, 2, '0', STR_PAD_LEFT) }}/{{ $nam }}
                </h2>

                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <button type="button" id="nutMoModalLapPhieuThu"
                        class="inline-flex items-center justify-center gap-1.5 h-9 px-4 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors shadow-xs">
                        <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span>Phát sinh phiếu thu tháng {{ $thang }}/{{ $nam }}</span>
                    </button>
                </div>
            </div>

            <!-- THÔNG BÁO -->
            @if (session('thongBaoThanhCong'))
                <div class="hop-thong-bao px-4 py-3 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 text-xs font-medium">
                    {{ session('thongBaoThanhCong') }}
                </div>
            @endif

            @if (session('thongBaoLoi') || $errors->any())
                <div class="hop-thong-bao px-4 py-3 rounded-xl border border-red-200 bg-red-50 text-red-800 text-xs space-y-1">
                    @if (session('thongBaoLoi'))
                        <div class="font-medium">{{ session('thongBaoLoi') }}</div>
                    @endif
                    @foreach ($errors->all() as $loi)
                        <div>- {{ $loi }}</div>
                    @endforeach
                </div>
            @endif

            @if ($soHopDongChuaLapPhieu > 0)
                <div class="thong-bao-ky-phieu shadow-xs text-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="text-zinc-700">
                        Còn <strong class="text-zinc-900 tabular-nums">{{ $soHopDongChuaLapPhieu }} phòng</strong> đang thuê chưa phát sinh phiếu thu kỳ
                        <span class="font-medium text-zinc-900 tabular-nums">{{ str_pad($thang, 2, '0', STR_PAD_LEFT) }}/{{ $nam }}</span>.
                    </div>
                    <form action="{{ route('phieu-thu.lap-theo-ky') }}" method="POST" class="shrink-0">
                        @csrf
                        <input type="hidden" name="thang" value="{{ $thang }}">
                        <input type="hidden" name="nam" value="{{ $nam }}">
                        <input type="hidden" name="hanThanhToan" value="{{ $hanThanhToanMacDinh }}">
                        <button type="submit" class="nut-hanh-dong-phu-phieu">
                            Phát sinh tự động tất cả phòng
                        </button>
                    </form>
                </div>
            @endif

            <!-- THẺ KPI KỲ -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white border border-zinc-200 rounded-xl px-5 py-4 shadow-xs flex flex-col justify-between">
                    <div class="text-xs font-medium text-zinc-500">Phiếu thu kỳ {{ str_pad($thang, 2, '0', STR_PAD_LEFT) }}/{{ $nam }}</div>
                    <div class="text-2xl font-semibold text-zinc-900 mt-1.5 tabular-nums">{{ $tongSoPhieuKy }} phiếu</div>
                    <div class="text-[11px] text-zinc-500 mt-1.5 tabular-nums">Đã thu {{ $soPhieuDaThanhToanKy }} · Chưa thu {{ $soPhieuChuaThanhToanKy }}</div>
                </div>
                <div class="bg-white border border-zinc-200 rounded-xl px-5 py-4 shadow-xs flex flex-col justify-between">
                    <div class="text-xs font-medium text-zinc-500">Tổng phải thu</div>
                    <div class="text-2xl font-semibold text-zinc-900 mt-1.5 tabular-nums">{{ number_format($tongTienPhaiThuKy, 0, ',', '.') }} đ</div>
                    <div class="text-[11px] text-zinc-500 mt-1.5 tabular-nums">Kỳ {{ str_pad($thang, 2, '0', STR_PAD_LEFT) }}/{{ $nam }}</div>
                </div>
                <div class="bg-white border border-zinc-200 rounded-xl px-5 py-4 shadow-xs flex flex-col justify-between">
                    <div class="text-xs font-medium text-zinc-500">Đã thu thực tế</div>
                    <div class="text-2xl font-semibold text-zinc-900 mt-1.5 tabular-nums">{{ number_format($tongTienDaThuKy, 0, ',', '.') }} đ</div>
                    <div class="text-[11px] text-zinc-500 mt-1.5 tabular-nums">{{ $soPhieuDaThanhToanKy }} phiếu hoàn tất</div>
                </div>
                <div class="bg-white border border-zinc-200 rounded-xl px-5 py-4 shadow-xs flex flex-col justify-between">
                    <div class="text-xs font-medium text-zinc-500">Chưa thanh toán</div>
                    <div class="text-2xl font-semibold text-zinc-900 mt-1.5 tabular-nums">{{ number_format($tongCongNoKy, 0, ',', '.') }} đ</div>
                    <div class="text-[11px] text-zinc-500 mt-1.5 tabular-nums">{{ $soPhieuChuaThanhToanKy }} phiếu chờ thu</div>
                </div>
            </div>

            <!-- BỘ LỌC THEO KỲ, TRẠNG THÁI, PHÒNG -->
            <div class="bg-white border border-zinc-200 rounded-xl px-4 py-3 shadow-xs">
                <form action="{{ route('phieu-thu.danh-sach') }}" method="GET" class="bo-loc-phieu-thu flex flex-wrap items-center gap-2.5 text-xs">
                    <div class="flex items-center gap-2">
                        <label for="locThang" class="font-medium text-zinc-600 whitespace-nowrap">Kỳ:</label>
                        <select name="thang" id="locThang" class="tabular-nums">
                            @for ($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ (int) $thang === $m ? 'selected' : '' }}>
                                    Tháng {{ str_pad($m, 2, '0', STR_PAD_LEFT) }}
                                </option>
                            @endfor
                        </select>
                        <select name="nam" id="locNam" aria-label="Năm thu phí" class="tabular-nums">
                            @for ($y = now()->year - 2; $y <= now()->year + 1; $y++)
                                <option value="{{ $y }}" {{ (int) $nam === $y ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <select name="trangThai" aria-label="Trạng thái thanh toán">
                        <option value="">Tất cả trạng thái</option>
                        <option value="CHUA_THANH_TOAN" {{ request('trangThai') === 'CHUA_THANH_TOAN' ? 'selected' : '' }}>Chưa thanh toán</option>
                        <option value="DA_THANH_TOAN" {{ request('trangThai') === 'DA_THANH_TOAN' ? 'selected' : '' }}>Đã thanh toán</option>
                    </select>

                    <select name="maHopDong" aria-label="Lọc theo phòng">
                        <option value="">Tất cả phòng</option>
                        @foreach ($danhSachHopDongHieuLuc as $hdLoc)
                            <option value="{{ $hdLoc->maHopDong }}" {{ (string) request('maHopDong') === (string) $hdLoc->maHopDong ? 'selected' : '' }}>
                                Phòng {{ optional($hdLoc->phongTro)->soPhong }} ({{ optional($hdLoc->khachThue)->hoTen }})
                            </option>
                        @endforeach
                    </select>

                    <input type="text" name="tuKhoa" value="{{ request('tuKhoa') }}"
                        placeholder="Tìm theo số phòng, tên hoặc SĐT..."
                        class="flex-1 min-w-[200px]">

                    <button type="submit"
                        class="rounded-lg border border-zinc-300 bg-white text-zinc-700 font-medium hover:bg-zinc-100 transition-colors">
                        Lọc
                    </button>

                    @if (request()->anyFilled(['trangThai', 'maHopDong', 'tuKhoa']))
                        <a href="{{ route('phieu-thu.danh-sach', ['thang' => $thang, 'nam' => $nam]) }}"
                            class="rounded-lg text-zinc-500 hover:text-zinc-900 font-medium transition-colors">
                            Xóa lọc
                        </a>
                    @endif
                </form>
            </div>

            <!-- BẢNG DANH SÁCH PHIẾU THU -->
            @if ($danhSachPhieuThu->isEmpty())
                <div class="bg-white border border-zinc-200 rounded-xl p-12 text-center shadow-xs">
                    <div class="text-sm font-semibold text-zinc-900">
                        Chưa có phiếu thu nào trong kỳ {{ str_pad($thang, 2, '0', STR_PAD_LEFT) }}/{{ $nam }}
                    </div>
                </div>
            @else
                <div class="bg-white border border-zinc-200 rounded-xl overflow-hidden shadow-xs">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-zinc-200 text-xs">
                            <thead class="bg-zinc-50 text-zinc-500 font-medium text-[11px] border-b border-zinc-200">
                                <tr>
                                    <th scope="col" class="px-4 py-2.5 text-left whitespace-nowrap">Mã phiếu</th>
                                    <th scope="col" class="px-4 py-2.5 text-left whitespace-nowrap">Phòng</th>
                                    <th scope="col" class="px-4 py-2.5 text-left whitespace-nowrap">Khách thuê</th>
                                    <th scope="col" class="px-4 py-2.5 text-right whitespace-nowrap">Tiền phòng</th>
                                    <th scope="col" class="px-4 py-2.5 text-left whitespace-nowrap">Dịch vụ</th>
                                    <th scope="col" class="px-4 py-2.5 text-right whitespace-nowrap">Tổng tiền</th>
                                    <th scope="col" class="px-4 py-2.5 text-center whitespace-nowrap">Trạng thái</th>
                                    <th scope="col" class="px-4 py-2.5 text-right whitespace-nowrap sticky right-0 bg-zinc-50 z-10 shadow-[-6px_0_10px_-4px_rgba(0,0,0,0.06)]">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-200 bg-white">
                                @foreach ($danhSachPhieuThu as $pt)
                                    @php
                                        $hd = $pt->hopDong;
                                        $phong = optional($hd)->phongTro;
                                        $khach = optional($hd)->khachThue;
                                        $daThanhToan = $pt->trangThai === \App\Models\PhieuThu::TRANG_THAI_DA_THANH_TOAN;
                                        $kyHienThi = str_pad($pt->thang, 2, '0', STR_PAD_LEFT) . '/' . $pt->nam;
                                        $moTaKyHan = 'Kỳ ' . $kyHienThi . ($pt->hanThanhToan ? ' · Hạn ' . \Carbon\Carbon::parse($pt->hanThanhToan)->format('d/m/Y') : '');
                                        $soPhongPt = $phong ? (string) $phong->soPhong : '';
                                        $nhanPhongPt = $soPhongPt !== ''
                                            ? (stripos($soPhongPt, 'P') === 0 ? $soPhongPt : 'P.' . $soPhongPt)
                                            : '-';
                                        $tenKhachPt = optional($khach)->hoTen ?? '-';
                                        $tienDieuChinh = (int) ($pt->tienDieuChinh ?? 0);
                                        $coGhiChuDieuChinh = strpos((string) $pt->ghiChu, \App\Http\Controllers\PhieuThuController::TIEN_TO_KHI_DIEU_CHINH) === 0;
                                    @endphp
                                    <tr class="hover:bg-zinc-50/80 transition-colors group">
                                        <td class="whitespace-nowrap" title="{{ $moTaKyHan }}">
                                            <div class="inline-flex items-center gap-1.5 flex-nowrap">
                                                <button type="button"
                                                    data-xem-chi-tiet-phieu="{{ $pt->maPhieuThu }}"
                                                    class="font-semibold text-zinc-900 hover:text-sky-700 hover:underline text-left tabular-nums">
                                                    #PT-{{ str_pad($pt->maPhieuThu, 4, '0', STR_PAD_LEFT) }}
                                                </button>
                                                @if ($coGhiChuDieuChinh || $tienDieuChinh !== 0)
                                                    <span class="the-thong-tin the-thong-tin-them">Đã sửa tay</span>
                                                @endif
                                            </div>
                                        </td>

                                        <td class="whitespace-nowrap" title="{{ $hd ? '#HD-' . str_pad($hd->maHopDong, 4, '0', STR_PAD_LEFT) : '' }}">
                                            @if ($phong)
                                                <a href="{{ route('phong-tro.chi-tiet', $phong->maPhong) }}" class="font-semibold text-zinc-900 hover:text-sky-700 hover:underline tabular-nums">
                                                    {{ $nhanPhongPt }}
                                                </a>
                                            @else
                                                <span class="text-zinc-400">-</span>
                                            @endif
                                        </td>

                                        <td class="whitespace-nowrap">
                                            <span class="font-medium text-zinc-800 o-cat-gon" title="{{ $tenKhachPt }}">{{ $tenKhachPt }}</span>
                                        </td>

                                        <td class="whitespace-nowrap text-right font-medium text-zinc-700 tabular-nums">
                                            {{ number_format($pt->tienPhong, 0, ',', '.') }} đ
                                        </td>

                                        <td class="whitespace-nowrap">
                                            <div class="inline-flex items-center gap-1.5 flex-nowrap">
                                                <span class="font-medium text-zinc-700 tabular-nums">
                                                    {{ number_format($pt->tongTienDichVu, 0, ',', '.') }} đ
                                                </span>
                                                @if ((int) ($pt->tongTienPhatSinh ?? 0) > 0)
                                                    <span class="the-thong-tin tabular-nums">Phát sinh: +{{ number_format($pt->tongTienPhatSinh, 0, ',', '.') }} đ</span>
                                                @endif
                                                @if ($tienDieuChinh !== 0)
                                                    <span class="the-thong-tin the-thong-tin-them tabular-nums">Điều chỉnh: {{ $tienDieuChinh > 0 ? '+' : '-' }}{{ number_format(abs($tienDieuChinh), 0, ',', '.') }} đ</span>
                                                @endif
                                            </div>
                                        </td>

                                        <td class="whitespace-nowrap text-right font-semibold text-[13px] text-zinc-900 tabular-nums">
                                            {{ number_format($pt->tongTienPhaiTra, 0, ',', '.') }} đ
                                        </td>

                                        <td class="whitespace-nowrap text-center">
                                            @if ($daThanhToan)
                                                <span class="nhan-trang-thai nhan-trang-thai-thanh-cong">Đã thanh toán</span>
                                            @else
                                                <span class="nhan-trang-thai nhan-trang-thai-nguy-hiem">Chưa thanh toán</span>
                                            @endif
                                        </td>

                                        <td class="whitespace-nowrap text-right sticky right-0 bg-white z-10">
                                            <div class="nhom-thao-tac">
                                                @if (!$daThanhToan)
                                                    <button type="button"
                                                        data-mo-thanh-toan="1"
                                                        data-ma-phieu="{{ $pt->maPhieuThu }}"
                                                        data-so-phong="{{ optional($phong)->soPhong }}"
                                                        data-ho-ten="{{ optional($khach)->hoTen }}"
                                                        data-ky="{{ $kyHienThi }}"
                                                        data-tong-tien="{{ number_format($pt->tongTienPhaiTra, 0, ',', '.') }} đ"
                                                        data-ghi-chu="{{ $pt->ghiChu }}"
                                                        class="nut-thao-tac nut-thao-tac-chinh">
                                                        <span>Thu tiền</span>
                                                    </button>
                                                @endif

                                                <button type="button"
                                                    data-xem-chi-tiet-phieu="{{ $pt->maPhieuThu }}"
                                                    class="nut-thao-tac">
                                                    <span>Chi tiết</span>
                                                </button>

                                                <a href="{{ route('phieu-thu.chinh-sua', $pt->maPhieuThu) }}"
                                                    class="nut-thao-tac nut-thao-tac-sua">
                                                    <span>Sửa</span>
                                                </a>

                                                @if (!$daThanhToan)
                                                    <a href="{{ route('phieu-thu.xuat-phieu', $pt->maPhieuThu) }}"
                                                        class="nut-thao-tac">
                                                        <span>Phiếu báo</span>
                                                    </a>

                                                    <form action="{{ route('phieu-thu.xoa', $pt->maPhieuThu) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="nut-thao-tac nut-thao-tac-xoa">
                                                            <span>Xóa</span>
                                                        </button>
                                                    </form>
                                                @else
                                                    <a href="{{ route('phieu-thu.xuat-phieu', ['maPhieuThu' => $pt->maPhieuThu, 'loai' => 'hoa-don']) }}"
                                                        class="nut-thao-tac">
                                                        <span>Hóa đơn</span>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if ($danhSachPhieuThu->hasPages())
                        <div class="chan-phan-trang-phieu px-5 py-3 bg-white">
                            @include('partials.phan-trang-nhanh', ['paginator' => $danhSachPhieuThu])
                        </div>
                    @endif
                </div>
            @endif
        </main>
    </div>

    <!-- MODAL XEM CHI TIẾT PHIẾU THU (NẠP THEO YÊU CẦU KHI BẤM VÀO) -->
    <div id="modalChiTietPhieuThu" role="dialog" aria-modal="true" class="hop-thoai-modal modal-an fixed inset-0 z-50 bg-zinc-900/60 backdrop-blur-xs items-center justify-center p-4">
        <div class="chuyen-dong-modal bg-white rounded-2xl border border-zinc-200 shadow-2xl max-w-2xl w-full max-h-[90vh] flex flex-col overflow-hidden">
            <div class="px-6 py-4 bg-zinc-50 border-b border-zinc-200 flex items-center justify-between gap-4 shrink-0">
                <div>
                    <h3 id="tieuDeChiTietPhieu" class="text-sm font-semibold text-zinc-900">Chi tiết Phiếu thu</h3>
                    <p id="moTaChiTietPhieu" class="text-[11px] text-zinc-500 mt-0.5"></p>
                </div>
                <button type="button" data-dong-modal class="nut-dong-modal" aria-label="Đóng hộp thoại">
                    <svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <div id="noiDungChiTietPhieu" class="px-6 py-5 overflow-y-auto flex-1 text-xs space-y-4">
                <div class="py-8 text-center text-zinc-400">Đang tải chi tiết phiếu thu...</div>
            </div>

            <div class="px-6 py-3.5 bg-zinc-50 border-t border-zinc-200 flex items-center justify-between gap-2 shrink-0">
                <div class="flex items-center gap-2">
                    <a id="linkChinhSuaTuModal" href="#"
                        class="px-3.5 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-50">
                        Chỉnh sửa phiếu
                    </a>
                    <a id="linkInPhieuTuModal" href="#"
                        class="px-3.5 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800">
                        Xem bản in
                    </a>
                </div>
                <button type="button" data-dong-modal
                    class="px-4 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-50">
                    Đóng
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL PHÁT SINH HÀNG LOẠT PHIẾU THU CUỐI THÁNG -->
    <div id="modalLapPhieuThu" role="dialog" aria-modal="true" class="hop-thoai-modal modal-an fixed inset-0 z-50 bg-zinc-900/60 backdrop-blur-xs items-center justify-center p-4">
        <div class="chuyen-dong-modal khung-bieu-mau-dep bg-white rounded-2xl border border-zinc-200 shadow-2xl max-w-lg w-full flex flex-col overflow-hidden">
            <div class="px-6 py-4 bg-zinc-50 border-b border-zinc-200 flex items-center justify-between gap-4 shrink-0">
                <div>
                    <h3 class="text-sm font-semibold text-zinc-900">Phát sinh tự động Phiếu thu kỳ {{ str_pad($thang, 2, '0', STR_PAD_LEFT) }}/{{ $nam }}</h3>
                </div>
                <button type="button" data-dong-modal class="nut-dong-modal" aria-label="Đóng hộp thoại">
                    <svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form action="{{ route('phieu-thu.lap-theo-ky') }}" method="POST" class="flex flex-col flex-1 overflow-hidden">
                @csrf
                <div class="px-6 py-5 space-y-4 text-xs">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="thangLapPhieu" class="block font-medium text-zinc-700 mb-1">Tháng <span class="text-red-500">*</span></label>
                            <select name="thang" id="thangLapPhieu" required
                                class="w-full px-3 py-2 bg-zinc-50 border border-zinc-200 rounded-lg text-zinc-900 focus:bg-white">
                                @for ($m = 1; $m <= 12; $m++)
                                    <option value="{{ $m }}" {{ (int) $thang === $m ? 'selected' : '' }}>
                                        Tháng {{ str_pad($m, 2, '0', STR_PAD_LEFT) }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label for="namLapPhieu" class="block font-medium text-zinc-700 mb-1">Năm <span class="text-red-500">*</span></label>
                            <input type="number" name="nam" id="namLapPhieu" min="2020" max="2100" required value="{{ $nam }}"
                                class="w-full px-3 py-2 bg-zinc-50 border border-zinc-200 rounded-lg text-zinc-900 tabular-nums focus:bg-white">
                        </div>
                    </div>

                    <div>
                        <label for="hopDongLapPhieu" class="block font-medium text-zinc-700 mb-1">Phạm vi chạy</label>
                        <select name="maHopDong" id="hopDongLapPhieu"
                            class="w-full px-3 py-2 bg-zinc-50 border border-zinc-200 rounded-lg text-zinc-900 focus:bg-white">
                            <option value="">Tất cả phòng đang thuê ({{ $danhSachHopDongHieuLuc->count() }} phòng - chạy hàng loạt)</option>
                            @foreach ($danhSachHopDongHieuLuc as $hdChon)
                                <option value="{{ $hdChon->maHopDong }}">
                                    Phòng {{ optional($hdChon->phongTro)->soPhong }} ({{ optional($hdChon->khachThue)->hoTen }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="hanThanhToanLap" class="block font-medium text-zinc-700 mb-1">Hạn thanh toán</label>
                        <input type="date" name="hanThanhToan" id="hanThanhToanLap" value="{{ $hanThanhToanMacDinh }}"
                            class="w-full px-3 py-2 bg-zinc-50 border border-zinc-200 rounded-lg text-zinc-900 focus:bg-white">
                    </div>

                    <div>
                        <label for="ghiChuLapPhieu" class="block font-medium text-zinc-700 mb-1">Ghi chú phiếu thông báo</label>
                        <input type="text" name="ghiChu" id="ghiChuLapPhieu"
                            value="Tiền phòng và dịch vụ tháng {{ str_pad($thang, 2, '0', STR_PAD_LEFT) }}/{{ $nam }}"
                            class="w-full px-3 py-2 bg-zinc-50 border border-zinc-200 rounded-lg text-zinc-900 focus:bg-white">
                    </div>
                </div>

                <div class="px-6 py-3.5 bg-zinc-50 border-t border-zinc-200 flex items-center justify-end gap-2">
                    <button type="button" data-dong-modal
                        class="px-4 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-50 transition-colors">
                        Hủy
                    </button>
                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors">
                        Chạy phát sinh phiếu thu
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL XÁC NHẬN THANH TOÁN PHIẾU THU -->
    <div id="modalXacNhanThanhToan" role="dialog" aria-modal="true" class="hop-thoai-modal modal-an fixed inset-0 z-50 bg-zinc-900/60 backdrop-blur-xs items-center justify-center p-4">
        <div class="chuyen-dong-modal khung-bieu-mau-dep bg-white rounded-2xl border border-zinc-200 shadow-2xl max-w-md w-full flex flex-col overflow-hidden">
            <div class="px-6 py-4 bg-zinc-50 border-b border-zinc-200 flex items-center justify-between gap-4 shrink-0">
                <div>
                    <h3 class="text-sm font-semibold text-zinc-900">Xác nhận khách đã thanh toán</h3>
                    <p id="thongTinPhieuThanhToan" class="text-[11px] text-zinc-500 mt-0.5"></p>
                </div>
                <button type="button" data-dong-modal class="nut-dong-modal" aria-label="Đóng hộp thoại">
                    <svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="bieuMauXacNhanThanhToan" action="" method="POST" class="flex flex-col flex-1 overflow-hidden">
                @csrf
                @method('PATCH')
                <div class="px-6 py-5 space-y-4 text-xs">
                    <div class="px-4 py-3 rounded-lg bg-zinc-50 border border-zinc-200 flex items-center justify-between">
                        <span class="text-zinc-600 font-medium">Tổng số tiền thu</span>
                        <strong id="soTienPhaiThuModal" class="text-base font-bold text-zinc-900 tabular-nums">0 đ</strong>
                    </div>

                    <div>
                        <label for="phuongThucThanhToan" class="block font-medium text-zinc-700 mb-1">Phương thức thanh toán <span class="text-red-500">*</span></label>
                        <select name="phuongThucThanhToan" id="phuongThucThanhToan" required
                            class="w-full px-3 py-2 bg-zinc-50 border border-zinc-200 rounded-lg text-zinc-900 focus:bg-white">
                            <option value="CHUYEN_KHOAN">Chuyển khoản ngân hàng</option>
                            <option value="TIEN_MAT">Tiền mặt</option>
                        </select>
                    </div>

                    <div>
                        <label for="ngayThanhToan" class="block font-medium text-zinc-700 mb-1">Ngày thanh toán</label>
                        <input type="date" name="ngayThanhToan" id="ngayThanhToan" value="{{ date('Y-m-d') }}"
                            class="w-full px-3 py-2 bg-zinc-50 border border-zinc-200 rounded-lg text-zinc-900 focus:bg-white">
                    </div>

                    <div>
                        <label for="ghiChuThanhToan" class="block font-medium text-zinc-700 mb-1">Ghi chú thanh toán</label>
                        <input type="text" name="ghiChu" id="ghiChuThanhToan" placeholder="Ví dụ: Đã nhận chuyển khoản VCB..."
                            class="w-full px-3 py-2 bg-zinc-50 border border-zinc-200 rounded-lg text-zinc-900 focus:bg-white">
                    </div>
                </div>

                <div class="px-6 py-3.5 bg-zinc-50 border-t border-zinc-200 flex items-center justify-end gap-2">
                    <button type="button" data-dong-modal
                        class="px-4 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-50 transition-colors">
                        Hủy
                    </button>
                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors">
                        Xác nhận Đã thanh toán
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
