<!DOCTYPE html>
<html lang="vi" class="h-full bg-zinc-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Quản Lý Phiếu Thu - Hệ Thống Quản Lý Nhà Trọ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/quan-ly-phieu-thu.css') }}">
    <script src="{{ asset('js/quan-ly-phieu-thu.js') }}" defer></script>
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
            @include('partials.thanh-tab-dich-vu', ['tabHienTai' => 'phieu-thu', 'thang' => $thang, 'nam' => $nam])

            <!-- TIÊU ĐỀ & THAO TÁC CHÍNH -->
            <div class="bg-white border border-zinc-200 rounded-xl p-5 shadow-xs">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-zinc-900">
                            Quản Lý Phiếu Thu — Kỳ {{ str_pad($thang, 2, '0', STR_PAD_LEFT) }}/{{ $nam }}
                        </h2>
                        <p class="text-xs text-zinc-500 mt-1">
                            Cuối tháng gom tự động Tiền phòng + Sử dụng dịch vụ để lập <strong>Phiếu thu (Chưa thanh toán)</strong> gửi khách thông báo.
                            Khi khách trả tiền mới xác nhận <strong>Đã thanh toán</strong> và <strong>Xuất hóa đơn</strong> từ phiếu thu nếu khách yêu cầu.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <a href="{{ route('su-dung-dich-vu.danh-sach', ['thang' => $thang, 'nam' => $nam]) }}"
                            class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-50 transition-colors shadow-xs">
                            <span>Sử dụng dịch vụ kỳ {{ str_pad($thang, 2, '0', STR_PAD_LEFT) }}/{{ $nam }}</span>
                        </a>
                        <button type="button" id="nutMoModalLapPhieuThu"
                            class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors shadow-xs">
                            <span>+ Lập phiếu thu tháng {{ $thang }}/{{ $nam }}</span>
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

            @if ($soHopDongChuaLapPhieu > 0)
                <div class="p-4 rounded-xl border border-amber-200 bg-amber-50/80 text-amber-900 text-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <strong>Lưu ý kỳ {{ str_pad($thang, 2, '0', STR_PAD_LEFT) }}/{{ $nam }}:</strong>
                        Hiện còn <strong>{{ $soHopDongChuaLapPhieu }}</strong> hợp đồng đang hiệu lực chưa được lập phiếu thu trong tháng này.
                    </div>
                    <form action="{{ route('phieu-thu.lap-theo-ky') }}" method="POST" class="shrink-0">
                        @csrf
                        <input type="hidden" name="thang" value="{{ $thang }}">
                        <input type="hidden" name="nam" value="{{ $nam }}">
                        <input type="hidden" name="hanThanhToan" value="{{ $hanThanhToanMacDinh }}">
                        <button type="submit"
                            class="px-3.5 py-1.5 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors">
                            Lập nhanh toàn bộ phiếu thu tháng {{ $thang }}/{{ $nam }}
                        </button>
                    </form>
                </div>
            @endif

            <!-- THẺ KPI KỲ -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-xs">
                    <div class="text-xs text-zinc-500">Phiếu thu kỳ {{ str_pad($thang, 2, '0', STR_PAD_LEFT) }}/{{ $nam }}</div>
                    <div class="text-2xl font-bold text-zinc-900 mt-1 tabular-nums">{{ $tongSoPhieuKy }} phiếu</div>
                    <div class="text-[11px] text-zinc-400 mt-1">
                        Đã thanh toán: {{ $soPhieuDaThanhToanKy }} &middot; Chưa thu: {{ $soPhieuChuaThanhToanKy }}
                    </div>
                </div>
                <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-xs">
                    <div class="text-xs text-zinc-500">Tổng tiền phải thu kỳ này</div>
                    <div class="text-2xl font-bold text-zinc-900 mt-1 tabular-nums">{{ number_format($tongTienPhaiThuKy, 0, ',', '.') }} đ</div>
                    <div class="text-[11px] text-zinc-400 mt-1">Tiền phòng + Tổng dịch vụ kỳ</div>
                </div>
                <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-xs">
                    <div class="text-xs text-zinc-500">Đã thu thực tế</div>
                    <div class="text-2xl font-bold text-emerald-700 mt-1 tabular-nums">{{ number_format($tongTienDaThuKy, 0, ',', '.') }} đ</div>
                    <div class="text-[11px] text-zinc-400 mt-1">{{ $soPhieuDaThanhToanKy }} phiếu đã xác nhận trả</div>
                </div>
                <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-xs">
                    <div class="text-xs text-zinc-500">Chưa thanh toán (công nợ)</div>
                    <div class="text-2xl font-bold text-red-600 mt-1 tabular-nums">{{ number_format($tongCongNoKy, 0, ',', '.') }} đ</div>
                    <div class="text-[11px] text-zinc-400 mt-1">{{ $soPhieuChuaThanhToanKy }} phiếu đang chờ khách trả</div>
                </div>
            </div>

            <!-- BỘ LỌC THEO KỲ, TRẠNG THÁI, PHÒNG -->
            <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-xs">
                <form action="{{ route('phieu-thu.danh-sach') }}" method="GET" class="flex flex-wrap items-center gap-3 text-xs">
                    <div class="flex items-center gap-2">
                        <label for="locThang" class="font-medium text-zinc-700 whitespace-nowrap">Kỳ phiếu thu:</label>
                        <select name="thang" id="locThang"
                            class="px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white">
                            @for ($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ (int) $thang === $m ? 'selected' : '' }}>
                                    Tháng {{ str_pad($m, 2, '0', STR_PAD_LEFT) }}
                                </option>
                            @endfor
                        </select>
                        <select name="nam" id="locNam"
                            class="px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white tabular-nums">
                            @for ($y = now()->year - 2; $y <= now()->year + 1; $y++)
                                <option value="{{ $y }}" {{ (int) $nam === $y ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>
                            @endfor
                        </select>
                    </div>

                    <select name="trangThai"
                        class="px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white">
                        <option value="">Tất cả trạng thái</option>
                        <option value="CHUA_THANH_TOAN" {{ request('trangThai') === 'CHUA_THANH_TOAN' ? 'selected' : '' }}>Chưa thanh toán</option>
                        <option value="DA_THANH_TOAN" {{ request('trangThai') === 'DA_THANH_TOAN' ? 'selected' : '' }}>Đã thanh toán</option>
                    </select>

                    <select name="maHopDong"
                        class="px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white">
                        <option value="">Tất cả các phòng</option>
                        @foreach ($danhSachHopDongHieuLuc as $hdLoc)
                            <option value="{{ $hdLoc->maHopDong }}" {{ (string) request('maHopDong') === (string) $hdLoc->maHopDong ? 'selected' : '' }}>
                                Phòng {{ optional($hdLoc->phongTro)->soPhong }} ({{ optional($hdLoc->khachThue)->hoTen }})
                            </option>
                        @endforeach
                    </select>

                    <input type="text" name="tuKhoa" value="{{ request('tuKhoa') }}"
                        placeholder="Tìm theo số phòng, tên hoặc SĐT khách..."
                        class="flex-1 min-w-[200px] px-3.5 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white">

                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-zinc-900 text-white font-medium hover:bg-zinc-800 transition-colors">
                        Xem phiếu thu
                    </button>

                    @if (request()->anyFilled(['trangThai', 'maHopDong', 'tuKhoa']))
                        <a href="{{ route('phieu-thu.danh-sach', ['thang' => $thang, 'nam' => $nam]) }}"
                            class="px-3 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-600 font-medium hover:bg-zinc-100 transition-colors">
                            Xóa lọc
                        </a>
                    @endif
                </form>
            </div>

            <!-- BẢNG DANH SÁCH PHIẾU THU -->
            @if ($danhSachPhieuThu->isEmpty())
                <div class="bg-white border border-zinc-200 rounded-xl p-12 text-center shadow-xs space-y-2">
                    <div class="text-sm font-semibold text-zinc-900">
                        Chưa có phiếu thu nào phù hợp trong kỳ {{ str_pad($thang, 2, '0', STR_PAD_LEFT) }}/{{ $nam }}
                    </div>
                    <p class="text-xs text-zinc-500">
                        Nhấn <strong>+ Lập phiếu thu tháng {{ $thang }}/{{ $nam }}</strong> để hệ thống tự gom tiền phòng và dịch vụ thành phiếu thông báo thu tiền.
                    </p>
                </div>
            @else
                <div class="bg-white border border-zinc-200 rounded-xl overflow-hidden shadow-xs">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-zinc-200 text-xs">
                            <thead class="bg-zinc-50 text-zinc-500 font-medium text-[11px] border-b border-zinc-200">
                                <tr>
                                    <th scope="col" class="px-4 py-2.5 text-left whitespace-nowrap">Mã phiếu &amp; Kỳ</th>
                                    <th scope="col" class="px-4 py-2.5 text-left whitespace-nowrap">Phòng &amp; Đại diện</th>
                                    <th scope="col" class="px-4 py-2.5 text-right whitespace-nowrap">Tiền phòng</th>
                                    <th scope="col" class="px-4 py-2.5 text-left whitespace-nowrap">Tiền dịch vụ &amp; Chi tiết</th>
                                    <th scope="col" class="px-4 py-2.5 text-right whitespace-nowrap">Tổng phải trả</th>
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
                                    @endphp
                                    <tr class="hover:bg-zinc-50/80 transition-colors group">
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <div class="font-bold text-zinc-900">#PT-{{ str_pad($pt->maPhieuThu, 4, '0', STR_PAD_LEFT) }}</div>
                                            <div class="text-[11px] text-zinc-500">
                                                Kỳ {{ $kyHienThi }}
                                                @if ($pt->ngayLap)
                                                    &middot; Lập {{ \Carbon\Carbon::parse($pt->ngayLap)->format('d/m') }}
                                                @endif
                                            </div>
                                            @if ($pt->hanThanhToan)
                                                <div class="text-[10px] text-zinc-400">Hạn: {{ \Carbon\Carbon::parse($pt->hanThanhToan)->format('d/m/Y') }}</div>
                                            @endif
                                        </td>

                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <div>
                                                @if ($phong)
                                                    <a href="{{ route('phong-tro.chi-tiet', $phong->maPhong) }}" class="font-bold text-zinc-900 hover:underline">
                                                        P.{{ $phong->soPhong }}
                                                    </a>
                                                @else
                                                    <span class="font-bold text-zinc-900">—</span>
                                                @endif
                                                @if ($hd)
                                                    <a href="{{ route('hop-dong.chi-tiet', $hd->maHopDong) }}" class="text-[11px] text-sky-700 hover:underline ml-1">
                                                        (#HD-{{ str_pad($hd->maHopDong, 4, '0', STR_PAD_LEFT) }})
                                                    </a>
                                                @endif
                                            </div>
                                            <div class="text-[11px] text-zinc-600 mt-0.5">
                                                @if ($khach)
                                                    <a href="{{ route('khach-thue.chi-tiet', $khach->maKhach) }}" class="hover:underline">
                                                        {{ $khach->hoTen }}
                                                    </a>
                                                    <span class="text-zinc-400 tabular-nums">({{ $khach->soDienThoai ?: '—' }})</span>
                                                @endif
                                            </div>
                                        </td>

                                        <td class="px-4 py-3 whitespace-nowrap text-right font-medium text-zinc-900 tabular-nums">
                                            {{ number_format($pt->tienPhong, 0, ',', '.') }} đ
                                        </td>

                                        <td class="px-4 py-3">
                                            <div class="font-semibold text-zinc-900 tabular-nums">
                                                {{ number_format($pt->tongTienDichVu, 0, ',', '.') }} đ
                                            </div>
                                            @if ($pt->chiTietDichVu && $pt->chiTietDichVu->isNotEmpty())
                                                <div class="flex flex-wrap gap-1 mt-1">
                                                    @foreach ($pt->chiTietDichVu as $sd)
                                                        <span class="px-1.5 py-0.5 rounded bg-zinc-50 border border-zinc-200 text-[10px] text-zinc-700 tabular-nums">
                                                            {{ optional($sd->dichVu)->tenDichVu ?? 'DV' }}:
                                                            {{ number_format($sd->thanhTien, 0, ',', '.') }}đ
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @else
                                                <div class="text-[10px] text-zinc-400 italic mt-0.5">Chưa có dòng dịch vụ</div>
                                            @endif
                                        </td>

                                        <td class="px-4 py-3 whitespace-nowrap text-right font-bold text-sm text-zinc-900 tabular-nums">
                                            {{ number_format($pt->tongTienPhaiTra, 0, ',', '.') }} đ
                                        </td>

                                        <td class="px-4 py-3 whitespace-nowrap text-center">
                                            @if ($daThanhToan)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    Đã thanh toán
                                                </span>
                                                <div class="text-[10px] text-zinc-500 mt-1 tabular-nums">
                                                    {{ $pt->ngayThanhToan ? \Carbon\Carbon::parse($pt->ngayThanhToan)->format('d/m/Y') : '' }}
                                                    @if ($pt->phuongThucThanhToan)
                                                        &middot; {{ $pt->phuongThucThanhToan === 'CHUYEN_KHOAN' ? 'Chuyển khoản' : 'Tiền mặt' }}
                                                    @endif
                                                </div>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-red-50 text-red-700 border border-red-200">
                                                    Chưa thanh toán
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-4 py-3 whitespace-nowrap text-right sticky right-0 bg-white group-hover:bg-zinc-50 z-10 shadow-[-6px_0_10px_-4px_rgba(0,0,0,0.06)]">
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
                                                        <span>Xác nhận thu tiền</span>
                                                    </button>

                                                    <a href="{{ route('phieu-thu.xuat-phieu', $pt->maPhieuThu) }}"
                                                        class="nut-thao-tac">
                                                        <span>Phiếu báo tiền</span>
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
                                                        class="nut-thao-tac nut-thao-tac-sua">
                                                        <span>Xuất hóa đơn</span>
                                                    </a>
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

    <!-- MODAL LẬP PHIẾU THU KỲ -->
    <div id="modalLapPhieuThu" class="hop-thoai-modal modal-an fixed inset-0 z-50 bg-zinc-900/60 backdrop-blur-xs items-center justify-center p-4">
        <div class="chuyen-dong-modal khung-bieu-mau-dep bg-white rounded-2xl border border-zinc-200 shadow-2xl max-w-lg w-full flex flex-col overflow-hidden">
            <div class="px-6 py-4 bg-zinc-50 border-b border-zinc-200 flex items-center justify-between gap-4 shrink-0">
                <div>
                    <h3 class="text-sm font-semibold text-zinc-900">Lập phiếu thu kỳ {{ str_pad($thang, 2, '0', STR_PAD_LEFT) }}/{{ $nam }}</h3>
                    <p class="text-[11px] text-zinc-500 mt-0.5">
                        Hệ thống tự gom Giá thuê thỏa thuận + Tổng tiền Sử dụng dịch vụ của kỳ để tạo Phiếu thu (Chưa thanh toán).
                    </p>
                </div>
                <button type="button" data-dong-modal class="w-8 h-8 rounded-lg text-zinc-400 hover:text-zinc-700 hover:bg-zinc-200/60 flex items-center justify-center shrink-0">
                    &times;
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
                        <label for="hopDongLapPhieu" class="block font-medium text-zinc-700 mb-1">Phạm vi lập phiếu thu</label>
                        <select name="maHopDong" id="hopDongLapPhieu"
                            class="w-full px-3 py-2 bg-zinc-50 border border-zinc-200 rounded-lg text-zinc-900 focus:bg-white">
                            <option value="">Tất cả hợp đồng đang hiệu lực ({{ $danhSachHopDongHieuLuc->count() }} phòng)</option>
                            @foreach ($danhSachHopDongHieuLuc as $hdChon)
                                @php
                                    $tongDvDuKien = $tongDichVuTheoHopDong->get($hdChon->maHopDong, 0);
                                    $phieuDaCo = $phieuThuTheoHopDongMap->get($hdChon->maHopDong);
                                    $trangThaiChu = $phieuDaCo
                                        ? ($phieuDaCo->trangThai === 'DA_THANH_TOAN' ? ' [Đã thanh toán]' : ' [Đã lập - cập nhật lại]')
                                        : ' [Chưa lập]';
                                @endphp
                                <option value="{{ $hdChon->maHopDong }}">
                                    P.{{ optional($hdChon->phongTro)->soPhong }} ({{ optional($hdChon->khachThue)->hoTen }}) — Phòng {{ number_format($hdChon->giaThueChot, 0, ',', '.') }}đ + DV {{ number_format($tongDvDuKien, 0, ',', '.') }}đ{{ $trangThaiChu }}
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
                        Tạo / Cập nhật phiếu thu
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL XÁC NHẬN THANH TOÁN PHIẾU THU -->
    <div id="modalXacNhanThanhToan" class="hop-thoai-modal modal-an fixed inset-0 z-50 bg-zinc-900/60 backdrop-blur-xs items-center justify-center p-4">
        <div class="chuyen-dong-modal khung-bieu-mau-dep bg-white rounded-2xl border border-zinc-200 shadow-2xl max-w-md w-full flex flex-col overflow-hidden">
            <div class="px-6 py-4 bg-zinc-50 border-b border-zinc-200 flex items-center justify-between gap-4 shrink-0">
                <div>
                    <h3 class="text-sm font-semibold text-zinc-900">Xác nhận khách đã thanh toán</h3>
                    <p id="thongTinPhieuThanhToan" class="text-[11px] text-zinc-500 mt-0.5"></p>
                </div>
                <button type="button" data-dong-modal class="w-8 h-8 rounded-lg text-zinc-400 hover:text-zinc-700 hover:bg-zinc-200/60 flex items-center justify-center shrink-0">
                    &times;
                </button>
            </div>

            <form id="bieuMauXacNhanThanhToan" action="" method="POST" class="flex flex-col flex-1 overflow-hidden">
                @csrf
                @method('PATCH')
                <div class="px-6 py-5 space-y-4 text-xs">
                    <div class="p-3.5 rounded-xl bg-emerald-50/70 border border-emerald-200 flex items-center justify-between">
                        <span class="text-emerald-800 font-medium">Tổng số tiền thu:</span>
                        <strong id="soTienPhaiThuModal" class="text-base font-bold text-emerald-700 tabular-nums">0 đ</strong>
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

