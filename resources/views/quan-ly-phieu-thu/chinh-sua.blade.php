<!DOCTYPE html>
<html lang="vi" class="h-full bg-zinc-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chỉnh Sửa Phiếu Thu #PT-{{ str_pad($phieuThu->maPhieuThu, 4, '0', STR_PAD_LEFT) }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/quan-ly-phieu-thu.css') }}?v=5">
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
                        <a href="{{ route('tong-quan.chu-tro') }}" class="px-3 py-1.5 rounded-lg text-xs font-medium text-zinc-600 hover:bg-zinc-100">Tổng quan</a>
                        <a href="{{ route('phong-tro.danh-sach') }}" class="px-3 py-1.5 rounded-lg text-xs font-medium text-zinc-600 hover:bg-zinc-100">Quản lý phòng</a>
                        <a href="{{ route('khach-thue.danh-sach') }}" class="px-3 py-1.5 rounded-lg text-xs font-medium text-zinc-600 hover:bg-zinc-100">Khách thuê</a>
                        <a href="{{ route('hop-dong.danh-sach') }}" class="px-3 py-1.5 rounded-lg text-xs font-medium text-zinc-600 hover:bg-zinc-100">Hợp đồng</a>
                        <a href="{{ route('khach-o-cung.danh-sach') }}" class="px-3 py-1.5 rounded-lg text-xs font-medium text-zinc-600 hover:bg-zinc-100">Khách ở cùng</a>
                        <a href="{{ route('lich-su-luu-tru.danh-sach') }}" class="px-3 py-1.5 rounded-lg text-xs font-medium text-zinc-600 hover:bg-zinc-100">Lịch sử lưu trú</a>
                        <a href="{{ route('dich-vu.danh-sach') }}" class="px-3 py-1.5 rounded-lg text-xs font-medium bg-zinc-900 text-white">Dịch vụ</a>
                    </nav>
                </div>

                <div class="flex items-center gap-4">
                    <div class="text-right hidden sm:block">
                        <div class="text-xs font-medium text-zinc-900">{{ Auth::user()->email }}</div>
                        <span class="nhan-trang-thai nhan-trang-thai-thanh-cong">Chủ trọ</span>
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

        <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-5">
            @php
                $hd = $phieuThu->hopDong;
                $phong = optional($hd)->phongTro;
                $khach = optional($hd)->khachThue;
                $kyHienThi = str_pad($phieuThu->thang, 2, '0', STR_PAD_LEFT) . '/' . $phieuThu->nam;
                $daThanhToan = $phieuThu->trangThai === \App\Models\PhieuThu::TRANG_THAI_DA_THANH_TOAN;
            @endphp

            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                <div class="space-y-1.5">
                    <a href="{{ route('phieu-thu.danh-sach', ['thang' => $phieuThu->thang, 'nam' => $phieuThu->nam]) }}"
                        class="inline-flex items-center gap-1.5 text-xs font-medium text-zinc-500 hover:text-zinc-900 transition-colors">
                        <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                        <span>Phiếu thu kỳ {{ $kyHienThi }}</span>
                    </a>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h2 class="text-xl font-semibold text-zinc-900 tabular-nums">
                            Chỉnh sửa trực tiếp Phiếu thu #PT-{{ str_pad($phieuThu->maPhieuThu, 4, '0', STR_PAD_LEFT) }}
                        </h2>
                        @if ($daThanhToan)
                            <span class="nhan-trang-thai nhan-trang-thai-thanh-cong">Đã thanh toán</span>
                        @else
                            <span class="nhan-trang-thai nhan-trang-thai-nguy-hiem">Chưa thanh toán</span>
                        @endif
                    </div>
                    <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-zinc-500">
                        <span>Phòng <strong class="font-medium text-zinc-900">{{ optional($phong)->soPhong ?? '-' }}</strong></span>
                        <span>·</span>
                        <span class="tabular-nums">Kỳ <strong class="font-medium text-zinc-900">{{ $kyHienThi }}</strong></span>
                        <span>·</span>
                        <span>Khách đại diện: <strong class="font-medium text-zinc-900">{{ optional($khach)->hoTen ?? '-' }}</strong></span>
                    </div>
                </div>

                <a href="{{ route('phieu-thu.xuat-phieu', $phieuThu->maPhieuThu) }}"
                    class="inline-flex items-center gap-1.5 h-9 px-3.5 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-50 shrink-0 self-start sm:self-auto">
                    <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6v-8z"></path>
                    </svg>
                    <span>Xem bản in phiếu</span>
                </a>
            </div>

            @if ($errors->any())
                <div class="hop-thong-bao px-4 py-3 rounded-xl border border-red-200 bg-red-50 text-red-800 text-xs space-y-1">
                    @foreach ($errors->all() as $loi)
                        <div>- {{ $loi }}</div>
                    @endforeach
                </div>
            @endif

            <form id="bieuMauChinhSuaTrucTiepPhieu" action="{{ route('phieu-thu.cap-nhat', $phieuThu->maPhieuThu) }}" method="POST" class="khung-bieu-mau-dep space-y-5">
                @csrf
                @method('PUT')

                <!-- BẢNG KÊ & GỠ BỎ / CHỈNH SỬA TRỰC TIẾP TỪNG DÒNG DỊCH VỤ TRÊN PHIẾU THU -->
                <section class="bg-white border border-zinc-200 rounded-xl overflow-hidden shadow-xs">
                    <div class="px-5 py-4 bg-white border-b border-zinc-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <h3 class="text-sm font-semibold text-zinc-900">1. Khoản dịch vụ trên phiếu</h3>
                        <label class="inline-flex items-center gap-2 text-xs cursor-pointer">
                            <input type="checkbox" name="capNhatDangKyPhong" value="1" checked
                                class="w-4 h-4 rounded border-zinc-300">
                            <span class="font-medium text-zinc-700">Áp dụng thay đổi dịch vụ cho các tháng sau</span>
                        </label>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-zinc-200 text-xs">
                            <thead class="bg-white text-zinc-500 font-medium text-[11px]">
                                <tr>
                                    <th class="px-5 py-2.5 text-left">Tính trong phiếu</th>
                                    <th class="px-4 py-2.5 text-left">Chỉ số / Số lượng</th>
                                    <th class="px-4 py-2.5 text-center">Chế độ phí</th>
                                    <th class="px-4 py-2.5 text-right">Đơn giá (đ)</th>
                                    <th class="px-5 py-2.5 text-right">Thành tiền dòng</th>
                                </tr>
                            </thead>
                            <tbody id="bangDongDichVuPhieuSua" class="divide-y divide-zinc-100 bg-white">
                                @foreach ($danhSachDichVu as $dv)
                                    @php
                                        $maDv = $dv->maDichVu;
                                        $sd = $chiTietDichVuMap->get($maDv);
                                        $coTrongPhieu = (bool) $sd;
                                        $laMienPhi = $sd ? (bool) $sd->laMienPhi : false;
                                        $soLuong = $sd ? (float) $sd->soLuong : ($dv->loaiTinhPhi === 'THEO_CHI_SO' ? 0 : 1);
                                        $donGia = $laMienPhi ? 0 : ($sd ? (int) $sd->donGiaApDung : (int) $dv->donGia);
                                    @endphp
                                    <tr data-dong-dv-phieu="{{ $maDv }}" data-loai="{{ $dv->loaiTinhPhi }}" class="{{ $coTrongPhieu ? '' : 'opacity-50' }}">
                                        <td>
                                            <input type="hidden" name="dichVuPhieu[{{ $maDv }}][apDung]" value="0">
                                            <label class="inline-flex items-center gap-2.5 cursor-pointer">
                                                <input type="checkbox" name="dichVuPhieu[{{ $maDv }}][apDung]" value="1"
                                                    {{ $coTrongPhieu ? 'checked' : '' }}
                                                    class="o-tich-dv-phieu rounded border-zinc-300">
                                                <span>
                                                    <strong class="font-medium text-zinc-900">{{ $dv->tenDichVu }}</strong>
                                                    <span class="text-[11px] text-zinc-500">({{ $dv->donViTinh }})</span>
                                                </span>
                                            </label>
                                        </td>

                                        <td>
                                            @if ($dv->loaiTinhPhi === 'THEO_CHI_SO')
                                                <div class="flex items-center gap-2">
                                                    <input type="number" step="0.01" min="0" name="dichVuPhieu[{{ $maDv }}][chiSoCu]"
                                                        aria-label="Chỉ số cũ {{ $dv->tenDichVu }}" placeholder="Cũ"
                                                        value="{{ $sd && $sd->chiSoCu !== null ? rtrim(rtrim($sd->chiSoCu, '0'), '.') : 0 }}"
                                                        class="o-cu-phieu w-24 text-right tabular-nums">
                                                    <span class="text-zinc-400" aria-hidden="true">→</span>
                                                    <input type="number" step="0.01" min="0" name="dichVuPhieu[{{ $maDv }}][chiSoMoi]"
                                                        aria-label="Chỉ số mới {{ $dv->tenDichVu }}" placeholder="Mới"
                                                        value="{{ $sd && $sd->chiSoMoi !== null ? rtrim(rtrim($sd->chiSoMoi, '0'), '.') : 0 }}"
                                                        class="o-moi-phieu w-24 text-right tabular-nums">
                                                </div>
                                            @else
                                                <input type="number" step="0.01" min="0" name="dichVuPhieu[{{ $maDv }}][soLuong]"
                                                    aria-label="Số lượng {{ $dv->tenDichVu }}"
                                                    value="{{ rtrim(rtrim(number_format($soLuong, 2, '.', ''), '0'), '.') }}"
                                                    class="o-sl-phieu w-24 text-right tabular-nums">
                                            @endif
                                        </td>

                                        <td class="text-center">
                                            <select name="dichVuPhieu[{{ $maDv }}][laMienPhi]" aria-label="Chế độ phí {{ $dv->tenDichVu }}"
                                                class="o-mien-phi-phieu min-w-[120px]">
                                                <option value="0" {{ !$laMienPhi ? 'selected' : '' }}>Tính phí</option>
                                                <option value="1" {{ $laMienPhi ? 'selected' : '' }}>Miễn phí HĐ</option>
                                            </select>
                                        </td>

                                        <td class="text-right">
                                            <input type="number" min="0" step="100" name="dichVuPhieu[{{ $maDv }}][donGiaApDung]"
                                                aria-label="Đơn giá {{ $dv->tenDichVu }}"
                                                value="{{ $donGia }}"
                                                data-gia-goc="{{ (int) $dv->donGia }}"
                                                {{ $laMienPhi ? 'readonly' : '' }}
                                                class="o-gia-phieu w-28 text-right tabular-nums">
                                        </td>

                                        <td class="text-right font-semibold text-zinc-900 tabular-nums whitespace-nowrap thanh-tien-dong-phieu">
                                            {{ $coTrongPhieu ? number_format($sd->thanhTien, 0, ',', '.') : '0' }} đ
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- KHOẢN PHÁT SINH / DỊCH VỤ NGOÀI DANH MỤC (CHỈ ÁP DỤNG RIÊNG CHO PHIẾU NÀY) -->
                <section id="khungKhoanPhatSinhPhieu" class="bg-white border border-zinc-200 rounded-xl overflow-hidden shadow-xs">
                    <input type="hidden" name="coGuiKhoanPhatSinh" value="1">

                    <div class="px-5 py-4 bg-white border-b border-zinc-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <h3 class="text-sm font-semibold text-zinc-900">2. Khoản phát sinh ngoài danh mục</h3>
                        <button type="button" id="nutThemKhoanPhatSinh" class="nut-hanh-dong-phu-phieu shrink-0">
                            <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            <span>Thêm khoản ngoài danh mục</span>
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-zinc-200 text-xs">
                            <thead class="bg-white text-zinc-500 font-medium text-[11px]">
                                <tr>
                                    <th class="px-4 py-2.5 text-left">Tên dịch vụ / Khoản thu</th>
                                    <th class="px-3 py-2.5 text-left">Đơn vị</th>
                                    <th class="px-3 py-2.5 text-right">Số lượng</th>
                                    <th class="px-3 py-2.5 text-right">Đơn giá (đ)</th>
                                    <th class="px-3 py-2.5 text-left">Ghi chú</th>
                                    <th class="px-4 py-2.5 text-right">Thành tiền</th>
                                    <th class="px-3 py-2.5 text-right">Xóa</th>
                                </tr>
                            </thead>
                            <tbody id="bangKhoanPhatSinhPhieu" class="divide-y divide-zinc-100 bg-white">
                                @forelse ($phieuThu->khoanPhatSinh as $chiSoPs => $kps)
                                    <tr data-dong-phat-sinh="1">
                                        <td class="px-4 py-2.5">
                                            <input type="text" name="khoanPhatSinh[{{ $chiSoPs }}][tenKhoan]" maxlength="150"
                                                value="{{ $kps->tenKhoan }}" placeholder="Ví dụ: Thay ổ khóa cửa"
                                                class="o-ten-ps w-full min-w-[160px] px-2.5 py-1.5 bg-zinc-50 border border-zinc-300 rounded-lg">
                                        </td>
                                        <td class="px-3 py-2.5">
                                            <input type="text" name="khoanPhatSinh[{{ $chiSoPs }}][donViTinh]" maxlength="50"
                                                value="{{ $kps->donViTinh ?: 'lần' }}" placeholder="lần"
                                                class="w-20 px-2.5 py-1.5 bg-zinc-50 border border-zinc-300 rounded-lg">
                                        </td>
                                        <td class="px-3 py-2.5 text-right">
                                            <input type="number" step="0.01" min="0" name="khoanPhatSinh[{{ $chiSoPs }}][soLuong]"
                                                value="{{ rtrim(rtrim(number_format($kps->soLuong, 2, '.', ''), '0'), '.') }}"
                                                class="o-sl-ps w-20 px-2.5 py-1.5 bg-zinc-50 border border-zinc-300 rounded-lg text-right tabular-nums">
                                        </td>
                                        <td class="px-3 py-2.5 text-right">
                                            <input type="number" step="1000" min="0" name="khoanPhatSinh[{{ $chiSoPs }}][donGia]"
                                                value="{{ (int) $kps->donGia }}"
                                                class="o-gia-ps w-28 px-2.5 py-1.5 bg-zinc-50 border border-zinc-300 rounded-lg text-right tabular-nums">
                                        </td>
                                        <td class="px-3 py-2.5">
                                            <input type="text" name="khoanPhatSinh[{{ $chiSoPs }}][ghiChu]" maxlength="255"
                                                value="{{ $kps->ghiChu }}" placeholder="Ghi chú thêm..."
                                                class="w-full min-w-[120px] px-2.5 py-1.5 bg-zinc-50 border border-zinc-300 rounded-lg">
                                        </td>
                                        <td class="px-4 py-2.5 text-right font-bold text-zinc-900 tabular-nums thanh-tien-dong-ps whitespace-nowrap">
                                            {{ number_format($kps->thanhTien, 0, ',', '.') }} đ
                                        </td>
                                        <td class="text-right">
                                            <button type="button" class="nut-thao-tac nut-thao-tac-xoa nut-xoa-dong-phat-sinh">
                                                Xóa
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr id="dongTrongPhatSinh">
                                        <td colspan="7" class="py-6 text-center text-zinc-500">
                                            Chưa có khoản phát sinh ngoài danh mục.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- TIỀN PHÒNG, KHOẢN ĐIỀU CHỈNH KHIẾU NẠI & LÝ DO -->
                <section class="bg-white border border-zinc-200 rounded-xl p-6 shadow-xs space-y-5 text-xs">
                    <h3 class="text-sm font-semibold text-zinc-900">3. Tiền phòng, điều chỉnh &amp; xác nhận</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div>
                            <label for="tienPhongChinhSua" class="block">Tiền thuê phòng (đ) <span class="text-red-500">*</span></label>
                            <input type="number" min="0" step="1000" name="tienPhong" id="tienPhongChinhSua" required
                                value="{{ (int) $phieuThu->tienPhong }}"
                                class="w-full text-right tabular-nums">
                        </div>

                        <div>
                            <label for="tienDieuChinhSua" class="block">Cộng / Trừ điều chỉnh (đ)</label>
                            <input type="number" step="1000" name="tienDieuChinh" id="tienDieuChinhSua"
                                value="{{ (int) ($phieuThu->tienDieuChinh ?? 0) }}"
                                placeholder="-100000"
                                class="w-full text-right tabular-nums">
                        </div>

                        <div>
                            <label for="hanThanhToanChinhSua" class="block">Hạn thanh toán</label>
                            <input type="date" name="hanThanhToan" id="hanThanhToanChinhSua"
                                value="{{ $phieuThu->hanThanhToan ? \Carbon\Carbon::parse($phieuThu->hanThanhToan)->format('Y-m-d') : '' }}"
                                class="w-full tabular-nums">
                        </div>

                        <div>
                            <label for="trangThaiChinhSua" class="block">Trạng thái phiếu</label>
                            <select name="trangThai" id="trangThaiChinhSua" class="w-full">
                                <option value="CHUA_THANH_TOAN" {{ $phieuThu->trangThai === 'CHUA_THANH_TOAN' ? 'selected' : '' }}>Chưa thanh toán</option>
                                <option value="DA_THANH_TOAN" {{ $phieuThu->trangThai === 'DA_THANH_TOAN' ? 'selected' : '' }}>Đã thanh toán</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="lyDoDieuChinhInput" class="block">
                            Lý do chỉnh sửa <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="lyDoDieuChinh" id="lyDoDieuChinhInput" required maxlength="200"
                            value="{{ old('lyDoDieuChinh', $lyDoHienTai) }}"
                            placeholder="Nhập lý do điều chỉnh phiếu thu..."
                            class="w-full">
                    </div>

                    <div class="khung-tong-ket-phieu flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-xs text-zinc-600">
                            <div>
                                <span>Dịch vụ danh mục:</span>
                                <strong id="tongDichVuXemTruoc" class="text-zinc-900 font-semibold tabular-nums ml-1">0 đ</strong>
                            </div>
                            <div>
                                <span>Phát sinh ngoài danh mục:</span>
                                <strong id="tongPhatSinhXemTruoc" class="text-zinc-900 font-semibold tabular-nums ml-1">{{ number_format($phieuThu->tongTienPhatSinh ?? 0, 0, ',', '.') }} đ</strong>
                            </div>
                        </div>
                        <div class="sm:text-right">
                            <span class="block text-[11px] font-medium text-zinc-500">Tổng phải trả sau chỉnh sửa</span>
                            <span id="tongPhaiTraXemTruoc" class="text-xl font-semibold text-zinc-900 tabular-nums">{{ number_format($phieuThu->tongTienPhaiTra, 0, ',', '.') }} đ</span>
                        </div>
                    </div>

                    <div class="thanh-tac-vu-form-phieu flex items-center justify-end gap-2 pt-4 border-t border-zinc-100">
                        <a href="{{ route('phieu-thu.danh-sach', ['thang' => $phieuThu->thang, 'nam' => $phieuThu->nam]) }}"
                            class="rounded-lg border border-zinc-300 bg-white text-zinc-700 font-medium hover:bg-zinc-50">
                            Hủy
                        </a>
                        <button type="submit"
                            class="rounded-lg bg-zinc-900 text-white font-medium hover:bg-zinc-800">
                            Lưu chỉnh sửa phiếu thu
                        </button>
                    </div>
                </section>
            </form>
        </main>
    </div>
</body>
</html>
