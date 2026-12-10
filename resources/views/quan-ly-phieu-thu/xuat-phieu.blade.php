<!DOCTYPE html>
<html lang="vi" class="h-full bg-zinc-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        {{ $laHoaDon ? 'Hóa đơn thu tiền phòng & dịch vụ' : 'Phiếu thông báo tiền trọ' }}
        #PT-{{ str_pad($phieuThu->maPhieuThu, 4, '0', STR_PAD_LEFT) }}
    </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/quan-ly-phieu-thu.css') }}">
    <script src="{{ asset('js/quan-ly-phieu-thu.js') }}" defer></script>
</head>
<body class="h-full font-sans antialiased text-zinc-900 bg-zinc-50 py-8 px-4">
    @php
        $hd = $phieuThu->hopDong;
        $phong = optional($hd)->phongTro;
        $khach = optional($hd)->khachThue;
        $kyHienThi = str_pad($phieuThu->thang, 2, '0', STR_PAD_LEFT) . '/' . $phieuThu->nam;
        $tienDieuChinh = (int) ($phieuThu->tienDieuChinh ?? 0);
    @endphp

    <!-- THANH CÔNG CỤ IN (ẨN KHI IN) -->
    <div class="an-khi-in max-w-3xl mx-auto mb-5 flex items-center justify-between gap-3">
        <a href="{{ route('phieu-thu.danh-sach', ['thang' => $phieuThu->thang, 'nam' => $phieuThu->nam]) }}"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-100 transition-colors shadow-xs">
            <span>Quay lại Quản lý Phiếu thu</span>
        </a>

        <button type="button" id="nutInPhieuThu"
            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors shadow-xs">
            <span>In / Lưu PDF {{ $laHoaDon ? 'Hóa đơn' : 'Phiếu thông báo' }}</span>
        </button>
    </div>

    <!-- CHỨNG TỪ PHIẾU BÁO / HÓA ĐƠN -->
    <div class="khung-in-phieu max-w-3xl mx-auto bg-white border border-zinc-200 rounded-2xl p-8 shadow-sm space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-5 border-b border-zinc-200">
            <div>
                <div class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">Hệ Thống Quản Lý Nhà Trọ</div>
                <h1 class="text-xl font-bold text-zinc-900 mt-1">
                    {{ $laHoaDon ? 'HÓA ĐƠN THU TIỀN PHÒNG & DỊCH VỤ' : 'PHIẾU THÔNG BÁO TIỀN TRỌ HÀNG THÁNG' }}
                </h1>
                <p class="text-xs text-zinc-500 mt-1">
                    @if ($laHoaDon)
                        Xuất trực tiếp từ Phiếu thu #PT-{{ str_pad($phieuThu->maPhieuThu, 4, '0', STR_PAD_LEFT) }} đã thanh toán.
                    @else
                        Phiếu thông báo số tiền cần thanh toán cho kỳ {{ $kyHienThi }}. Hóa đơn chính thức sẽ được xuất sau khi hoàn tất thanh toán.
                    @endif
                </p>
            </div>

            <div class="text-left sm:text-right shrink-0 space-y-1">
                <div class="text-xs font-bold text-zinc-900">Mã phiếu: #PT-{{ str_pad($phieuThu->maPhieuThu, 4, '0', STR_PAD_LEFT) }}</div>
                <div class="text-xs text-zinc-600">Kỳ thu tiền: <strong>Tháng {{ $kyHienThi }}</strong></div>
                <div>
                    @if ($laHoaDon)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            ĐÃ THANH TOÁN
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-red-50 text-red-700 border border-red-200">
                            CHƯA THANH TOÁN
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs bg-zinc-50 p-4 rounded-xl border border-zinc-200">
            <div class="space-y-1.5">
                <div><span class="text-zinc-500">Phòng thuê:</span> <strong class="text-zinc-900">Phòng {{ optional($phong)->soPhong ?? '-' }}</strong> ({{ optional($phong)->tang ?: 'Tầng 1' }})</div>
                <div><span class="text-zinc-500">Hợp đồng:</span> <strong class="text-zinc-900">#HD-{{ str_pad($phieuThu->maHopDong, 4, '0', STR_PAD_LEFT) }}</strong></div>
                <div><span class="text-zinc-500">Người đại diện:</span> <strong class="text-zinc-900">{{ optional($khach)->hoTen ?? '-' }}</strong></div>
            </div>
            <div class="space-y-1.5">
                <div><span class="text-zinc-500">Số điện thoại:</span> <span class="text-zinc-800 tabular-nums">{{ optional($khach)->soDienThoai ?: '-' }}</span></div>
                <div><span class="text-zinc-500">Ngày lập phiếu:</span> <span class="text-zinc-800 tabular-nums">{{ $phieuThu->ngayLap ? \Carbon\Carbon::parse($phieuThu->ngayLap)->format('d/m/Y') : '-' }}</span></div>
                <div><span class="text-zinc-500">Hạn thanh toán:</span> <span class="text-zinc-800 tabular-nums">{{ $phieuThu->hanThanhToan ? \Carbon\Carbon::parse($phieuThu->hanThanhToan)->format('d/m/Y') : '-' }}</span></div>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border border-zinc-200">
            <table class="min-w-full divide-y divide-zinc-200 text-xs">
                <thead class="bg-zinc-50 text-zinc-600 font-semibold">
                    <tr>
                        <th class="px-4 py-2.5 text-left">Khoản thu / Dịch vụ</th>
                        <th class="px-4 py-2.5 text-center">Chỉ số / Chi tiết</th>
                        <th class="px-4 py-2.5 text-right">Số lượng</th>
                        <th class="px-4 py-2.5 text-right">Đơn giá</th>
                        <th class="px-4 py-2.5 text-right">Thành tiền</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 bg-white">
                    <tr>
                        <td class="px-4 py-3 font-semibold text-zinc-900">Tiền thuê phòng {{ optional($phong)->soPhong ?? '' }}</td>
                        <td class="px-4 py-3 text-center text-zinc-500">Kỳ tháng {{ $kyHienThi }}</td>
                        <td class="px-4 py-3 text-right tabular-nums text-zinc-700">1 tháng</td>
                        <td class="px-4 py-3 text-right tabular-nums text-zinc-700">{{ number_format($phieuThu->tienPhong, 0, ',', '.') }} đ</td>
                        <td class="px-4 py-3 text-right tabular-nums font-bold text-zinc-900">{{ number_format($phieuThu->tienPhong, 0, ',', '.') }} đ</td>
                    </tr>

                    @foreach ($chiTietDichVu as $sd)
                        @php
                            $dv = $sd->dichVu;
                        @endphp
                        <tr>
                            <td class="px-4 py-3 font-medium text-zinc-900">
                                {{ optional($dv)->tenDichVu ?? 'Dịch vụ' }}
                                @if ($sd->laMienPhi)
                                    <span class="ml-1 px-1.5 py-0.5 rounded bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10px] font-semibold">
                                        Miễn phí theo HĐ
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center text-zinc-600 tabular-nums">
                                @if ($sd->chiSoCu !== null && $sd->chiSoMoi !== null)
                                    {{ rtrim(rtrim($sd->chiSoCu, '0'), '.') }} {{ rtrim(rtrim($sd->chiSoMoi, '0'), '.') }}
                                @else
                                    {{ optional($dv)->loaiTinhPhi === 'CO_DINH' ? 'Trọn gói tháng' : 'Theo số lượng' }}
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums text-zinc-700">
                                {{ rtrim(rtrim($sd->soLuong, '0'), '.') }} {{ optional($dv)->donViTinh ?? '' }}
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums text-zinc-700">
                                {{ $sd->laMienPhi ? 'Miễn phí' : number_format($sd->donGiaApDung, 0, ',', '.') . ' đ' }}
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums font-semibold text-zinc-900">
                                {{ number_format($sd->thanhTien, 0, ',', '.') }} đ
                            </td>
                        </tr>
                    @endforeach

                    @if (isset($danhSachPhatSinh) && $danhSachPhatSinh->isNotEmpty())
                        @foreach ($danhSachPhatSinh as $kps)
                            <tr class="bg-sky-50/30">
                                <td class="px-4 py-3 font-medium text-zinc-900">
                                    {{ $kps->tenKhoan }}
                                    <span class="ml-1 px-1.5 py-0.5 rounded bg-sky-50 border border-sky-200 text-sky-700 text-[10px] font-semibold">
                                        Ngoài danh mục
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center text-zinc-600">
                                    {{ $kps->ghiChu ?: 'Khoản phát sinh lẻ' }}
                                </td>
                                <td class="px-4 py-3 text-right tabular-nums text-zinc-700">
                                    {{ rtrim(rtrim($kps->soLuong, '0'), '.') }} {{ $kps->donViTinh ?: 'lần' }}
                                </td>
                                <td class="px-4 py-3 text-right tabular-nums text-zinc-700">
                                    {{ number_format($kps->donGia, 0, ',', '.') }} đ
                                </td>
                                <td class="px-4 py-3 text-right tabular-nums font-semibold text-zinc-900">
                                    {{ number_format($kps->thanhTien, 0, ',', '.') }} đ
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
                <tfoot class="bg-zinc-50 border-t border-zinc-200">
                    <tr>
                        <td colspan="4" class="px-4 py-2 text-right text-zinc-600">Tiền thuê phòng:</td>
                        <td class="px-4 py-2 text-right tabular-nums font-medium text-zinc-900">{{ number_format($phieuThu->tienPhong, 0, ',', '.') }} đ</td>
                    </tr>
                    <tr>
                        <td colspan="4" class="px-4 py-2 text-right text-zinc-600">Tổng tiền dịch vụ:</td>
                        <td class="px-4 py-2 text-right tabular-nums font-medium text-zinc-900">{{ number_format($phieuThu->tongTienDichVu, 0, ',', '.') }} đ</td>
                    </tr>
                    @if ((int) ($phieuThu->tongTienPhatSinh ?? 0) > 0)
                        <tr>
                            <td colspan="4" class="px-4 py-2 text-right text-zinc-600">Khoản phát sinh ngoài danh mục:</td>
                            <td class="px-4 py-2 text-right tabular-nums font-medium text-zinc-900">{{ number_format($phieuThu->tongTienPhatSinh, 0, ',', '.') }} đ</td>
                        </tr>
                    @endif
                    @if ($tienDieuChinh !== 0)
                        <tr class="bg-amber-50/60">
                            <td colspan="4" class="px-4 py-2 text-right font-medium text-amber-900">Điều chỉnh thủ công (giải quyết khiếu nại):</td>
                            <td class="px-4 py-2 text-right tabular-nums font-semibold text-amber-900">
                                {{ $tienDieuChinh > 0 ? '+' : '-' }}{{ number_format(abs($tienDieuChinh), 0, ',', '.') }} đ
                            </td>
                        </tr>
                    @endif
                    <tr class="border-t border-zinc-200">
                        <td colspan="4" class="px-4 py-3 text-right text-sm font-bold text-zinc-900">TỔNG CỘNG PHẢI TRẢ:</td>
                        <td class="px-4 py-3 text-right text-base font-bold text-emerald-700 tabular-nums">
                            {{ number_format($phieuThu->tongTienPhaiTra, 0, ',', '.') }} đ
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if ($laHoaDon)
            <div class="p-4 rounded-xl bg-emerald-50/70 border border-emerald-200 text-xs text-emerald-900 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <strong>Xác nhận đã thu tiền đủ:</strong>
                    {{ number_format($phieuThu->tongTienPhaiTra, 0, ',', '.') }} đ
                    ({{ $phieuThu->phuongThucThanhToan === 'CHUYEN_KHOAN' ? 'Chuyển khoản ngân hàng' : 'Tiền mặt' }})
                </div>
                <div class="tabular-nums">
                    Ngày thanh toán: <strong>{{ $phieuThu->ngayThanhToan ? \Carbon\Carbon::parse($phieuThu->ngayThanhToan)->format('d/m/Y') : '-' }}</strong>
                </div>
            </div>
        @endif

        @if ($phieuThu->ghiChu)
            <div class="text-xs text-zinc-600">
                <span class="font-medium text-zinc-700">Ghi chú:</span> {{ $phieuThu->ghiChu }}
            </div>
        @endif

        <div class="grid grid-cols-2 gap-8 pt-6 text-center text-xs">
            <div>
                <div class="font-semibold text-zinc-900">Khách thuê phòng</div>
                <div class="text-[11px] text-zinc-400 mt-1">(Ký và ghi rõ họ tên)</div>
                <div class="mt-12 font-medium text-zinc-800">{{ optional($khach)->hoTen ?? '' }}</div>
            </div>
            <div>
                <div class="font-semibold text-zinc-900">Chủ trọ / Người lập phiếu</div>
                <div class="text-[11px] text-zinc-400 mt-1">(Ký và xác nhận)</div>
                <div class="mt-12 font-medium text-zinc-800">Quản lý nhà trọ</div>
            </div>
        </div>
    </div>
</body>
</html>
