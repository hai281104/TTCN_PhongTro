<!DOCTYPE html>
<html lang="vi" class="h-full bg-zinc-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cổng Khách Thuê - Quản Lý Nhà Trọ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/tong-quan.css') }}">
    <script src="{{ asset('js/xem-truoc-anh-va-phong-to.js') }}" defer></script>
    <script src="{{ asset('js/tong-quan.js') }}" defer></script>
</head>
<body class="h-full font-sans antialiased text-zinc-900 bg-zinc-50" data-mo-modal-mac-dinh="{{ session('moModalKhach', '') }}">
    <div class="min-h-full">
        <header class="bg-white border-b border-zinc-200 sticky top-0 z-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-zinc-900 text-white flex items-center justify-center font-bold text-sm shadow-xs">
                        KT
                    </div>
                    <div>
                        <h1 class="text-base font-semibold text-zinc-900 leading-tight">Quản Lý Nhà Trọ</h1>
                        <p class="text-xs text-zinc-500">Cổng Dành Cho Khách Thuê</p>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 sm:gap-3">
                    <div class="text-right hidden sm:block">
                        <div class="text-sm font-medium text-zinc-900">
                            {{ $khachThue ? $khachThue->hoTen : Auth::user()->email }}
                        </div>
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-sky-50 text-sky-700 border border-sky-200">
                            Khách thuê
                        </span>
                    </div>

                    <button type="button" data-mo-modal-khach="modalDoiMatKhau"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-zinc-300 bg-white hover:bg-zinc-100 text-zinc-700 text-xs font-medium transition-colors shadow-xs">
                        <span>Đổi mật khẩu</span>
                    </button>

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

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
            @php
                $urlChanDungToi = $khachThue ? $khachThue->layUrlAnh('chan-dung') : null;
                $urlCccdTruocToi = $khachThue ? $khachThue->layUrlAnh('cccd-mat-truoc') : null;
                $urlCccdSauToi = $khachThue ? $khachThue->layUrlAnh('cccd-mat-sau') : null;
                $bangGioiTinh = ['NAM' => 'Nam', 'NU' => 'Nữ', 'KHAC' => 'Khác'];
            @endphp

            @if (session('thongBaoThanhCong'))
                <div class="p-4 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 text-xs font-medium">
                    {{ session('thongBaoThanhCong') }}
                </div>
            @endif

            @if (session('thongBaoLoi') || $errors->any())
                <div class="p-4 rounded-xl border border-red-200 bg-red-50 text-red-800 text-xs space-y-1">
                    @if (session('thongBaoLoi'))
                        <div class="font-medium">{{ session('thongBaoLoi') }}</div>
                    @endif
                    @foreach ($errors->all() as $loi)
                        <div>- {{ $loi }}</div>
                    @endforeach
                </div>
            @endif

            <div class="bg-white border border-zinc-200 rounded-xl p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-semibold text-zinc-900">
                        Xin chào, {{ $khachThue ? $khachThue->hoTen : Auth::user()->email }}!
                    </h2>
                </div>

                @if ($phongTro)
                    <div class="flex items-center gap-2 self-start md:self-auto">
                        <span class="text-xs text-zinc-500 font-medium">Trạng thái phòng:</span>
                        <span class="inline-flex items-center px-2.5 py-1 rounded text-xs font-semibold bg-sky-50 text-sky-700 border border-sky-200">
                            Phòng {{ $phongTro->soPhong }} - Đang thuê
                        </span>
                    </div>
                @endif
            </div>

            @if ($khachThue && $hopDong && $phongTro)
                <!-- Thống kê nhanh -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white border border-zinc-200 rounded-xl p-5 shadow-xs">
                        <div class="text-xs font-medium text-zinc-500 uppercase tracking-wider">Phòng đang thuê</div>
                        <div class="text-2xl font-bold text-zinc-900 mt-2">
                            Phòng {{ $phongTro->soPhong }}
                        </div>
                        <div class="text-xs text-zinc-500 mt-1">
                            Bắt đầu: {{ \Carbon\Carbon::parse($hopDong->ngayBatDau)->format('d/m/Y') }}
                        </div>
                    </div>

                    <div class="bg-white border border-zinc-200 rounded-xl p-5 shadow-xs">
                        <div class="text-xs font-medium text-zinc-500 uppercase tracking-wider">Giá thuê phòng</div>
                        <div class="text-2xl font-bold text-zinc-900 mt-2 tabular-nums">
                            {{ number_format($hopDong->giaThueChot, 0, ',', '.') }} đ
                        </div>
                    </div>

                    <div class="bg-white border border-zinc-200 rounded-xl p-5 shadow-xs">
                        <div class="text-xs font-medium text-zinc-500 uppercase tracking-wider">Tiền cọc giữ chỗ</div>
                        <div class="text-2xl font-bold text-zinc-900 mt-2 tabular-nums">
                            {{ number_format($hopDong->tienDatCoc, 0, ',', '.') }} đ
                        </div>
                    </div>

                    <div class="bg-white border border-zinc-200 rounded-xl p-5 shadow-xs">
                        <div class="text-xs font-medium text-zinc-500 uppercase tracking-wider">Phiếu thu tháng này</div>
                        @if ($phieuThuChuaThanhToan)
                            <div class="text-2xl font-bold text-zinc-900 mt-2 tabular-nums">
                                {{ number_format($phieuThuChuaThanhToan->tongTienPhaiTra, 0, ',', '.') }} đ
                            </div>
                            <div class="text-xs text-zinc-500 mt-1 font-medium">
                                Hạn nộp: {{ $phieuThuChuaThanhToan->hanThanhToan ? \Carbon\Carbon::parse($phieuThuChuaThanhToan->hanThanhToan)->format('d/m/Y') : 'Chưa có' }}
                            </div>
                        @else
                            <div class="text-2xl font-bold text-zinc-900 mt-2 tabular-nums">
                                0 đ
                            </div>
                            <div class="text-xs text-zinc-500 mt-1 font-medium">
                                Đã hoàn tất mọi khoản phí
                            </div>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                    <div class="space-y-6">

                        <!-- Thông tin hợp đồng -->
                        <div class="bg-white border border-zinc-200 rounded-xl p-6 shadow-xs">
                            <div class="flex items-center justify-between pb-3 border-b border-zinc-100 mb-4">
                                <h3 class="text-sm font-semibold text-zinc-900 uppercase tracking-wider">Thông tin hợp đồng thuê</h3>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Đang có hiệu lực
                                </span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                                <div>
                                    <span class="text-zinc-500 block">Mã hợp đồng:</span>
                                    <strong class="text-zinc-900 font-medium">#HD-{{ str_pad($hopDong->maHopDong, 4, '0', STR_PAD_LEFT) }}</strong>
                                </div>
                                <div>
                                    <span class="text-zinc-500 block">Số phòng thuê:</span>
                                    <strong class="text-zinc-900 font-medium">Phòng {{ $phongTro->soPhong }}</strong>
                                </div>
                                <div>
                                    <span class="text-zinc-500 block">Ngày bắt đầu thuê:</span>
                                    <span class="text-zinc-800 font-medium">{{ \Carbon\Carbon::parse($hopDong->ngayBatDau)->format('d/m/Y') }}</span>
                                </div>
                                <div>
                                    <span class="text-zinc-500 block">Ngày hết hạn dự kiến:</span>
                                    <span class="text-zinc-800 font-medium">{{ $hopDong->ngayKetThuc ? \Carbon\Carbon::parse($hopDong->ngayKetThuc)->format('d/m/Y') : 'Không thời hạn' }}</span>
                                </div>
                                <div>
                                    <span class="text-zinc-500 block">Giá thuê chốt mỗi tháng:</span>
                                    <strong class="text-zinc-900 tabular-nums">{{ number_format($hopDong->giaThueChot, 0, ',', '.') }} đ</strong>
                                </div>
                                <div>
                                    <span class="text-zinc-500 block">Tiền đặt cọc:</span>
                                    <strong class="text-zinc-900 tabular-nums">{{ number_format($hopDong->tienDatCoc, 0, ',', '.') }} đ</strong>
                                </div>
                            </div>

                            @if ($phongTro->ghiChu)
                                <div class="mt-4 pt-3 border-t border-zinc-100 text-xs">
                                    <span class="text-zinc-500 block mb-1">Ghi chú phòng trọ:</span>
                                    <p class="p-2.5 bg-zinc-50 rounded-lg border border-zinc-200 text-zinc-700">{{ $phongTro->ghiChu }}</p>
                                </div>
                            @endif
                        </div>

                        <!-- Chỉ số điện nước gần nhất -->
                        <div class="bg-white border border-zinc-200 rounded-xl p-6 shadow-xs">
                            <h3 class="text-sm font-semibold text-zinc-900 uppercase tracking-wider mb-4">Chỉ số điện nước gần nhất</h3>

                            @if ($suDungDienNuocMoiNhat->isNotEmpty() && $kyMoiNhat)
                                <div class="p-4 bg-zinc-50 rounded-lg border border-zinc-200 space-y-3">
                                    <div class="text-xs text-zinc-500">
                                        Kỳ ghi nhận: <strong class="text-zinc-900">{{ str_pad($kyMoiNhat['thang'], 2, '0', STR_PAD_LEFT) }}/{{ $kyMoiNhat['nam'] }}</strong>
                                        @if (!empty($kyMoiNhat['ngayGhiNhan']))
                                            (Ghi ngày {{ \Carbon\Carbon::parse($kyMoiNhat['ngayGhiNhan'])->format('d/m/Y') }})
                                        @endif
                                    </div>

                                    <div class="grid grid-cols-2 gap-4 pt-2 border-t border-zinc-200">
                                        @foreach ($suDungDienNuocMoiNhat as $sd)
                                            <div>
                                                <span class="text-xs font-medium text-zinc-700 block mb-1">{{ optional($sd->dichVu)->tenDichVu ?? 'Dịch vụ' }}</span>
                                                <div class="text-xs text-zinc-600 space-y-0.5">
                                                    <div>Số cũ: <span class="tabular-nums font-medium text-zinc-900">{{ rtrim(rtrim($sd->chiSoCu, '0'), '.') }}</span></div>
                                                    <div>Số mới: <span class="tabular-nums font-medium text-zinc-900">{{ rtrim(rtrim($sd->chiSoMoi, '0'), '.') }}</span></div>
                                                    <div class="pt-1 text-sky-700 font-semibold">
                                                        Tiêu thụ: {{ rtrim(rtrim($sd->soLuong, '0'), '.') }} {{ optional($sd->dichVu)->donViTinh ?? '' }}
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <p class="text-xs text-zinc-500 p-4 bg-zinc-50 rounded-lg border border-zinc-200 text-center">
                                    Chưa có bản ghi chỉ số điện nước nào trong hệ thống.
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="space-y-6">

                        <!-- Hồ sơ cá nhân -->
                        <div class="bg-white border border-zinc-200 rounded-xl p-6 shadow-xs space-y-4">
                            <div class="flex items-center justify-between gap-2 pb-3 border-b border-zinc-100">
                                <h3 class="text-sm font-semibold text-zinc-900 uppercase tracking-wider">
                                    Thông tin người đại diện hợp đồng
                                </h3>
                                <button type="button" data-mo-modal-khach="modalCapNhatAnhCaNhan"
                                    class="px-2.5 py-1 rounded-lg border border-zinc-300 bg-white hover:bg-zinc-100 text-zinc-700 text-[11px] font-medium transition-colors shrink-0">
                                    Chụp / Đổi ảnh
                                </button>
                            </div>

                            <div class="flex items-center gap-3.5">
                                @if ($urlChanDungToi)
                                    <img src="{{ $urlChanDungToi }}" alt="{{ $khachThue->hoTen }}"
                                        data-phong-to-anh="{{ $urlChanDungToi }}"
                                        data-tieu-de-anh="Ảnh chân dung - {{ $khachThue->hoTen }}"
                                        class="w-14 h-14 rounded-2xl object-cover border border-zinc-200 shrink-0 cursor-zoom-in">
                                @else
                                    <div class="w-14 h-14 rounded-2xl bg-zinc-900 text-white flex items-center justify-center font-bold text-lg shrink-0">
                                        {{ mb_strtoupper(mb_substr($khachThue->hoTen, 0, 1, 'UTF-8'), 'UTF-8') }}
                                    </div>
                                @endif
                                <div class="text-xs min-w-0">
                                    <div class="text-sm font-semibold text-zinc-900 truncate">{{ $khachThue->hoTen }}</div>
                                    <div class="text-zinc-500 truncate">{{ Auth::user()->email }}</div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                                <div>
                                    <span class="text-zinc-500 block">Số CCCD / CMND:</span>
                                    <span class="text-zinc-800 font-medium tabular-nums">{{ $khachThue->soCCCD ?: 'Chưa có CCCD' }}</span>
                                </div>
                                <div>
                                    <span class="text-zinc-500 block">Số điện thoại:</span>
                                    <span class="text-zinc-800 font-medium tabular-nums">{{ $khachThue->soDienThoai ?: 'Chưa cập nhật' }}</span>
                                </div>
                                <div class="sm:col-span-2">
                                    <span class="text-zinc-500 block">Địa chỉ thường trú:</span>
                                    <span class="text-zinc-800">{{ $khachThue->diaChi ?: 'Chưa cập nhật' }}</span>
                                </div>
                            </div>

                            @if ($urlCccdTruocToi || $urlCccdSauToi)
                                <div class="flex items-center gap-2 pt-2 border-t border-zinc-100 text-[11px]">
                                    @if ($urlCccdTruocToi)
                                        <button type="button" data-phong-to-anh="{{ $urlCccdTruocToi }}" data-tieu-de-anh="CCCD mặt trước"
                                            class="px-2.5 py-1 rounded-lg border border-zinc-200 bg-zinc-50 hover:bg-zinc-100 text-zinc-700 font-medium">
                                            Xem CCCD mặt trước
                                        </button>
                                    @endif
                                    @if ($urlCccdSauToi)
                                        <button type="button" data-phong-to-anh="{{ $urlCccdSauToi }}" data-tieu-de-anh="CCCD mặt sau"
                                            class="px-2.5 py-1 rounded-lg border border-zinc-200 bg-zinc-50 hover:bg-zinc-100 text-zinc-700 font-medium">
                                            Xem CCCD mặt sau
                                        </button>
                                    @endif
                                </div>
                            @endif
                        </div>
                        <!-- Thông tin phòng thuê -->
                        <div class="bg-white border border-zinc-200 rounded-xl p-6 shadow-xs">
                            <div class="flex items-center justify-between pb-3 border-b border-zinc-100 mb-4">
                                <h3 class="text-sm font-semibold text-zinc-900 uppercase tracking-wider">Thể loại & Quy mô phòng ở</h3>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-zinc-100 text-zinc-800 border border-zinc-200">
                                    {{ $phongTro->loaiPhong ? $phongTro->loaiPhong->tenLoaiPhong : 'Chưa phân loại' }}
                                </span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                                <div>
                                    <span class="text-zinc-500 block">Số người ở thực tế:</span>
                                    <strong class="text-zinc-900 text-sm font-bold tabular-nums">{{ $hopDong->soLuongNguoi ?? 1 }} người</strong>
                                </div>
                                <div>
                                    <span class="text-zinc-500 block">Sức chứa tối đa:</span>
                                    <span class="text-zinc-800 font-semibold tabular-nums">{{ $phongTro->soNguoiToiDa }} người</span>
                                </div>
                                <div>
                                    <span class="text-zinc-500 block">Diện tích phòng:</span>
                                    <span class="text-zinc-800 font-medium">{{ $phongTro->loaiPhong && $phongTro->loaiPhong->dienTich ? $phongTro->loaiPhong->dienTich . ' m²' : '-' }}</span>
                                </div>
                                <div>
                                    <span class="text-zinc-500 block">Ký kết hợp đồng:</span>
                                    <span class="text-emerald-700 font-medium">1 đại diện ký chính thức</span>
                                </div>
                            </div>

                            @if ($phongTro->loaiPhong && $phongTro->loaiPhong->moTa)
                                <div class="mt-4 pt-3 border-t border-zinc-100 text-xs">
                                    <span class="text-zinc-500 block mb-1">Mô tả thể loại phòng:</span>
                                    <p class="p-2.5 bg-zinc-50 rounded-lg border border-zinc-200 text-zinc-700">{{ $phongTro->loaiPhong->moTa }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Thành viên phòng & khai báo ở cùng -->
                <div class="bg-white border border-zinc-200 rounded-xl p-6 shadow-xs space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-zinc-100">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="text-sm font-semibold text-zinc-900 uppercase tracking-wider">
                                Thành viên phòng &amp; Khai báo người ở cùng
                            </h3>
                            <span class="the-thong-tin tabular-nums">{{ $danhSachCuDan->count() }}/{{ $phongTro->soNguoiToiDa }} người</span>
                        </div>

                        @if (!$laNguoiDaiDien)
                            <span class="the-thong-tin the-thong-tin-them self-start sm:self-auto">
                                Chỉ người đứng tên hợp đồng được gửi khai báo
                            </span>
                        @elseif (!$khachThue->choPhepTuKhaiBao)
                            <span class="nhan-trang-thai nhan-trang-thai-nguy-hiem self-start sm:self-auto">
                                Quyền tự khai báo đang bị khóa
                            </span>
                        @elseif ($conChoTrong)
                            <button type="button" data-mo-modal-khach="modalKhaiBaoOCung"
                                class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors shadow-xs self-start sm:self-auto">
                                <span>+ Khai báo người ở cùng</span>
                            </button>
                        @else
                            <span class="the-thong-tin the-thong-tin-them self-start sm:self-auto">
                                Phòng đã đủ sức chứa
                            </span>
                        @endif
                    </div>

                    <div class="p-3 rounded-lg bg-zinc-50 border border-zinc-200 text-[11px] text-zinc-600 leading-relaxed">
                        <strong class="text-zinc-800">Quy định phân quyền:</strong> Khách thuê đứng tên hợp đồng chỉ có quyền gửi khai báo người ở cùng chờ duyệt và xem thông tin, <strong>không có quyền xóa</strong> (kể cả khi nhập sai hoặc người ở cùng chuyển đi). Khi có sai sót hoặc thay đổi cư trú, vui lòng liên hệ chủ trọ để kiểm duyệt và cập nhật.
                    </div>

                    @if (!$khachThue->choPhepTuKhaiBao)
                        <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs">
                            Chủ trọ đã khóa quyền tự khai báo người ở cùng của tài khoản này.
                            @if ($khachThue->lyDoKhoaKhaiBao)
                                <strong>Lý do:</strong> {{ $khachThue->lyDoKhoaKhaiBao }}.
                            @endif
                            Vui lòng liên hệ trực tiếp chủ trọ khi cần bổ sung thành viên.
                        </div>
                    @endif

                    <!-- Cư dân chính thức -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 text-xs">
                        @foreach ($danhSachCuDan as $cd)
                            @php
                                $kCd = $cd->khachThue;
                                $laDaiDienCd = (int) $cd->maKhach === (int) $hopDong->maKhach;
                                $avtCd = $kCd ? $kCd->layUrlAnh('chan-dung') : null;
                            @endphp
                            <div class="p-3 rounded-xl border border-zinc-200 bg-zinc-50 flex items-center gap-3">
                                @if ($avtCd)
                                    <img src="{{ $avtCd }}" alt="{{ $cd->tenHienThi }}"
                                        data-phong-to-anh="{{ $avtCd }}"
                                        data-tieu-de-anh="Ảnh chân dung - {{ $cd->tenHienThi }}"
                                        class="w-10 h-10 rounded-full object-cover border border-zinc-200 shrink-0 cursor-zoom-in">
                                @else
                                    <span class="anh-dai-dien-chu w-10 h-10 rounded-full text-xs">
                                        {{ mb_strtoupper(mb_substr($cd->tenHienThi, 0, 1, 'UTF-8'), 'UTF-8') }}
                                    </span>
                                @endif
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        <strong class="text-zinc-900 truncate">{{ $cd->tenHienThi }}</strong>
                                        <span class="{{ $laDaiDienCd ? 'the-thong-tin' : 'the-thong-tin the-thong-tin-them' }}">
                                            {{ $laDaiDienCd ? 'Đại diện' : ($cd->quanHeVoiNguoiKy ?: 'Ở cùng') }}
                                        </span>
                                    </div>
                                    <div class="text-[11px] text-zinc-500 tabular-nums mt-0.5 truncate">
                                        {{ $cd->sdtHienThi ?: 'Chưa có SĐT' }} · {{ $cd->cccdHienThi ?: 'Chưa có CCCD' }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Yêu cầu khai báo đã gửi -->
                    <div class="space-y-2.5 pt-2 border-t border-zinc-100">
                        <h4 class="text-xs font-semibold text-zinc-800 uppercase tracking-wider">
                            Yêu cầu khai báo đã gửi ({{ $danhSachKhaiBao->count() }})
                        </h4>

                        @if ($danhSachKhaiBao->isNotEmpty())
                            <div class="overflow-x-auto rounded-lg border border-zinc-200">
                                <table class="min-w-full divide-y divide-zinc-200 text-xs">
                                    <thead class="bg-zinc-50 text-zinc-600 font-medium text-left">
                                        <tr>
                                            <th class="px-3.5 py-2.5">Họ và tên</th>
                                            <th class="px-3.5 py-2.5">Quan hệ</th>
                                            <th class="px-3.5 py-2.5">Số điện thoại</th>
                                            <th class="px-3.5 py-2.5">Ảnh</th>
                                            <th class="px-3.5 py-2.5 text-center">Trạng thái</th>
                                            <th class="px-3.5 py-2.5">Phản hồi từ chủ trọ</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-zinc-200 bg-white">
                                        @foreach ($danhSachKhaiBao as $kb)
                                            @php
                                                $kbAvt = $kb->layUrlAnh('chan-dung');
                                                $kbTruoc = $kb->layUrlAnh('cccd-mat-truoc');
                                                $kbSau = $kb->layUrlAnh('cccd-mat-sau');
                                                $moTaKb = ($bangGioiTinh[$kb->gioiTinh] ?? 'Nam') . ' · NS: ' . ($kb->ngaySinh ? $kb->ngaySinh->format('d/m/Y') : '-');
                                            @endphp
                                            <tr>
                                                <td class="px-3.5 py-2.5" title="{{ $moTaKb }}">
                                                    <span class="font-semibold text-zinc-900 o-cat-gon">{{ $kb->hoTen }}</span>
                                                </td>
                                                <td class="px-3.5 py-2.5">
                                                    <span class="the-thong-tin">{{ $kb->quanHeVoiNguoiKy }}</span>
                                                </td>
                                                <td class="px-3.5 py-2.5 text-zinc-700 tabular-nums" title="CCCD: {{ $kb->soCCCD ?: 'Chưa có' }}">
                                                    {{ $kb->soDienThoai ?: '-' }}
                                                </td>
                                                <td class="px-3.5 py-2.5">
                                                    <div class="inline-flex items-center gap-1.5 flex-nowrap">
                                                        @if ($kbAvt)
                                                            <button type="button" data-phong-to-anh="{{ $kbAvt }}" data-tieu-de-anh="Chân dung - {{ $kb->hoTen }}"
                                                                class="the-thong-tin cursor-pointer hover:text-zinc-900">Chân dung</button>
                                                        @endif
                                                        @if ($kbTruoc)
                                                            <button type="button" data-phong-to-anh="{{ $kbTruoc }}" data-tieu-de-anh="CCCD trước - {{ $kb->hoTen }}"
                                                                class="the-thong-tin cursor-pointer hover:text-zinc-900">CCCD trước</button>
                                                        @endif
                                                        @if ($kbSau)
                                                            <button type="button" data-phong-to-anh="{{ $kbSau }}" data-tieu-de-anh="CCCD sau - {{ $kb->hoTen }}"
                                                                class="the-thong-tin cursor-pointer hover:text-zinc-900">CCCD sau</button>
                                                        @endif
                                                        @if (!$kbAvt && !$kbTruoc && !$kbSau)
                                                            <span class="text-zinc-400">-</span>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td class="px-3.5 py-2.5 text-center">
                                                    @if ($kb->trangThaiDuyet === 'CHO_DUYET')
                                                        <span class="nhan-trang-thai nhan-trang-thai-canh-bao">Chờ duyệt</span>
                                                    @elseif ($kb->trangThaiDuyet === 'DA_DUYET')
                                                        <span class="nhan-trang-thai nhan-trang-thai-thanh-cong">Đã xác nhận</span>
                                                    @else
                                                        <span class="nhan-trang-thai nhan-trang-thai-nguy-hiem" title="{{ $kb->lyDoTuChoi ?: 'Không xác nhận' }}">Không xác nhận</span>
                                                    @endif
                                                </td>
                                                <td class="px-3.5 py-2.5 text-zinc-600 text-[11px]">
                                                    @if ($kb->trangThaiDuyet === 'CHO_DUYET')
                                                        <span class="text-zinc-500">Đang chờ chủ trọ xác nhận</span>
                                                    @elseif ($kb->trangThaiDuyet === 'DA_DUYET')
                                                        <span class="text-emerald-700">Đã thêm vào phòng{{ $kb->ngayDuyet ? ' (' . $kb->ngayDuyet->format('d/m/Y') . ')' : '' }}</span>
                                                    @else
                                                        <span class="text-red-700">{{ $kb->lyDoTuChoi ?: 'Chủ trọ không xác nhận yêu cầu này' }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="p-4 text-center text-xs text-zinc-500 bg-zinc-50 rounded-lg border border-zinc-200">
                                Chưa có yêu cầu khai báo người ở cùng nào được gửi.
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Lịch sử phiếu thu -->
                <div class="bg-white border border-zinc-200 rounded-xl p-6 shadow-xs">
                    <div class="flex items-center justify-between pb-3 border-b border-zinc-100 mb-4">
                        <div>
                            <h3 class="text-sm font-semibold text-zinc-900 uppercase tracking-wider">Lịch sử phiếu thu tiền phòng</h3>
                        </div>
                    </div>

                    @if ($danhSachPhieuThu->count() > 0)
                        <div class="overflow-x-auto rounded-lg border border-zinc-200">
                            <table class="min-w-full divide-y divide-zinc-200 text-xs">
                                <thead class="bg-zinc-50 text-zinc-600 font-medium text-left">
                                    <tr>
                                        <th scope="col" class="px-4 py-3">Kỳ thu tiền</th>
                                        <th scope="col" class="px-4 py-3">Ngày lập</th>
                                        <th scope="col" class="px-4 py-3">Hạn thanh toán</th>
                                        <th scope="col" class="px-4 py-3 text-right">Tổng phải trả</th>
                                        <th scope="col" class="px-4 py-3 text-center">Trạng thái</th>
                                        <th scope="col" class="px-4 py-3 text-right">Chi tiết</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-zinc-200 bg-white">
                                    @foreach ($danhSachPhieuThu as $pt)
                                        <tr class="hover:bg-zinc-50/70 transition-colors">
                                            <td class="px-4 py-3 font-semibold text-zinc-900">
                                                Tháng {{ str_pad($pt->thang, 2, '0', STR_PAD_LEFT) }}/{{ $pt->nam }}
                                            </td>
                                            <td class="px-4 py-3 text-zinc-600">
                                                {{ $pt->ngayLap ? \Carbon\Carbon::parse($pt->ngayLap)->format('d/m/Y') : '-' }}
                                            </td>
                                            <td class="px-4 py-3 text-zinc-600">
                                                {{ $pt->hanThanhToan ? \Carbon\Carbon::parse($pt->hanThanhToan)->format('d/m/Y') : '-' }}
                                            </td>
                                            <td class="px-4 py-3 text-right font-bold text-zinc-900 tabular-nums">
                                                {{ number_format($pt->tongTienPhaiTra, 0, ',', '.') }} đ
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                @if ($pt->trangThai === 'DA_THANH_TOAN')
                                                    <span class="nhan-trang-thai nhan-trang-thai-thanh-cong">Đã thanh toán</span>
                                                @else
                                                    <span class="nhan-trang-thai nhan-trang-thai-nguy-hiem">Chưa thanh toán</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 text-right">
                                                <button type="button"
                                                    data-hanh-dong="xem-chi-tiet-hoa-don"
                                                    data-ma-hoa-don="{{ $pt->maPhieuThu }}"
                                                    class="nut-thao-tac">
                                                    Chi tiết
                                                </button>
                                            </td>
                                        </tr>

                                        <!-- Chi tiết khoản phí (ẩn/hiện khi bấm) -->
                                        <tr id="chiTietHoaDon-{{ $pt->maPhieuThu }}" class="hidden bg-zinc-50 chuyen-dong-chi-tiet">
                                            <td colspan="6" class="px-4 py-3">
                                                <div class="rounded-lg border border-zinc-200 bg-white p-3 space-y-2">
                                                    <div class="text-xs font-semibold text-zinc-800">
                                                        Các khoản tính tiền trong phiếu thu tháng {{ str_pad($pt->thang, 2, '0', STR_PAD_LEFT) }}/{{ $pt->nam }}:
                                                    </div>

                                                    <table class="min-w-full divide-y divide-zinc-100 text-xs">
                                                        <thead class="text-zinc-500 font-medium text-left">
                                                            <tr>
                                                                <th class="py-1">Nội dung</th>
                                                                <th class="py-1 text-right">Số lượng</th>
                                                                <th class="py-1 text-right">Đơn giá</th>
                                                                <th class="py-1 text-right">Thành tiền</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="divide-y divide-zinc-100">
                                                            <tr>
                                                                <td class="py-1.5 text-zinc-800 font-medium">Tiền thuê phòng {{ $phongTro->soPhong }}</td>
                                                                <td class="py-1.5 text-right tabular-nums text-zinc-600">1</td>
                                                                <td class="py-1.5 text-right tabular-nums text-zinc-600">{{ number_format($pt->tienPhong, 0, ',', '.') }} đ</td>
                                                                <td class="py-1.5 text-right tabular-nums font-semibold text-zinc-900">{{ number_format($pt->tienPhong, 0, ',', '.') }} đ</td>
                                                            </tr>
                                                            @foreach ($pt->chiTietDichVu as $sd)
                                                                <tr>
                                                                    <td class="py-1.5 text-zinc-800 font-medium">
                                                                        {{ optional($sd->dichVu)->tenDichVu ?? 'Dịch vụ' }}
                                                                        @if ($sd->chiSoCu !== null && $sd->chiSoMoi !== null)
                                                                            <span class="text-[11px] text-zinc-500 font-normal">({{ rtrim(rtrim($sd->chiSoCu, '0'), '.') }} {{ rtrim(rtrim($sd->chiSoMoi, '0'), '.') }})</span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="py-1.5 text-right tabular-nums text-zinc-600">{{ rtrim(rtrim($sd->soLuong, '0'), '.') }} {{ optional($sd->dichVu)->donViTinh ?? '' }}</td>
                                                                    <td class="py-1.5 text-right tabular-nums text-zinc-600">{{ number_format($sd->donGiaApDung, 0, ',', '.') }} đ</td>
                                                                    <td class="py-1.5 text-right tabular-nums font-semibold text-zinc-900">{{ number_format($sd->thanhTien, 0, ',', '.') }} đ</td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                        <tfoot>
                                                            <tr class="border-t border-zinc-200 font-bold text-zinc-900">
                                                                <td colspan="3" class="pt-2 text-right">Tổng cộng phải trả:</td>
                                                                <td class="pt-2 text-right tabular-nums">{{ number_format($pt->tongTienPhaiTra, 0, ',', '.') }} đ</td>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-6 text-center text-xs text-zinc-500 bg-zinc-50 rounded-lg border border-zinc-200">
                            Hiện chưa có phiếu thu nào được phát hành cho hợp đồng của bạn.
                        </div>
                    @endif
                </div>

            @else
                <!-- Chưa có hợp đồng hiệu lực -->
                <div class="bg-white border border-zinc-200 rounded-xl p-8 shadow-xs text-center max-w-xl mx-auto space-y-3">
                    <div class="w-12 h-12 rounded-full bg-zinc-100 text-zinc-600 flex items-center justify-center mx-auto">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-base font-semibold text-zinc-900">Chưa có hợp đồng thuê phòng hiệu lực</h3>
                    <p class="text-xs text-zinc-600 leading-relaxed">
                        Tài khoản <strong class="text-zinc-900">{{ Auth::user()->email }}</strong> của bạn hiện chưa được liên kết với một hợp đồng phòng trọ đang có hiệu lực trong hệ thống.
                    </p>
                    <p class="text-xs text-zinc-500">
                        Vui lòng liên hệ với chủ trọ để được kiểm tra và kích hoạt thông tin phòng trọ của bạn.
                    </p>
                </div>
            @endif

        </main>
    </div>

    <!-- Modal đổi mật khẩu -->
    <div id="modalDoiMatKhau" role="dialog" aria-modal="true" class="hop-thoai-modal modal-an fixed inset-0 z-50 items-center justify-center p-4">
        <div class="chuyen-dong-modal bg-white rounded-2xl border border-zinc-200 shadow-2xl max-w-md w-full p-6">
            <div class="flex items-center justify-between gap-4 pb-3 border-b border-zinc-100 mb-4">
                <h3 class="text-sm font-semibold text-zinc-900">Đổi mật khẩu đăng nhập</h3>
                <button type="button" data-dong-modal class="nut-dong-modal" aria-label="Đóng hộp thoại">
                    <svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <form action="{{ route('tai-khoan.doi-mat-khau') }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label for="matKhauHienTai" class="block font-medium text-zinc-700 mb-1">Mật khẩu hiện tại <span class="text-red-500">*</span></label>
                    <input type="password" name="matKhauHienTai" id="matKhauHienTai" required autocomplete="current-password" class="w-full">
                </div>
                <div>
                    <label for="matKhauMoi" class="block font-medium text-zinc-700 mb-1">Mật khẩu mới <span class="text-red-500">*</span></label>
                    <input type="password" name="matKhauMoi" id="matKhauMoi" required minlength="6" autocomplete="new-password" placeholder="Tối thiểu 6 ký tự" class="w-full">
                </div>
                <div>
                    <label for="matKhauMoiXacNhan" class="block font-medium text-zinc-700 mb-1">Nhập lại mật khẩu mới <span class="text-red-500">*</span></label>
                    <input type="password" name="matKhauMoi_confirmation" id="matKhauMoiXacNhan" required minlength="6" autocomplete="new-password" class="w-full">
                </div>
                <div class="flex items-center justify-end gap-2 pt-3 border-t border-zinc-100">
                    <button type="button" data-dong-modal class="rounded-lg border border-zinc-300 bg-white text-zinc-700 font-medium">
                        Hủy
                    </button>
                    <button type="submit" class="rounded-lg bg-zinc-900 text-white font-medium">
                        Lưu mật khẩu
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if ($khachThue)
        <!-- Modal cập nhật ảnh cá nhân -->
        <div id="modalCapNhatAnhCaNhan" role="dialog" aria-modal="true" class="hop-thoai-modal modal-an fixed inset-0 z-50 items-center justify-center p-4">
            <div class="chuyen-dong-modal bg-white rounded-2xl border border-zinc-200 shadow-2xl max-w-2xl w-full max-h-[92vh] flex flex-col overflow-hidden">
                <div class="px-6 py-4 bg-zinc-50 border-b border-zinc-200 flex items-center justify-between gap-4 shrink-0">
                    <h3 class="text-sm font-semibold text-zinc-900">Cập nhật ảnh chân dung &amp; CCCD</h3>
                    <button type="button" data-dong-modal class="nut-dong-modal" aria-label="Đóng hộp thoại">
                        <svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form action="{{ route('khach-thue.cap-nhat-anh-ca-nhan') }}" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 min-h-0 overflow-hidden text-xs">
                    @csrf
                    <div class="px-6 py-5 overflow-y-auto flex-1">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                            @include('partials.o-tai-anh-ho-so', [
                                'tenTruong' => 'anhChanDung',
                                'idGoc' => 'anhChanDungCaNhan',
                                'nhan' => 'Ảnh chân dung',
                                'cheDoCamera' => 'user',
                                'urlHienTai' => $urlChanDungToi,
                            ])
                            @include('partials.o-tai-anh-ho-so', [
                                'tenTruong' => 'anhCCCDMatTruoc',
                                'idGoc' => 'anhCccdTruocCaNhan',
                                'nhan' => 'CCCD mặt trước',
                                'cheDoCamera' => 'environment',
                                'urlHienTai' => $urlCccdTruocToi,
                            ])
                            @include('partials.o-tai-anh-ho-so', [
                                'tenTruong' => 'anhCCCDMatSau',
                                'idGoc' => 'anhCccdSauCaNhan',
                                'nhan' => 'CCCD mặt sau',
                                'cheDoCamera' => 'environment',
                                'urlHienTai' => $urlCccdSauToi,
                            ])
                        </div>
                    </div>
                    <div class="px-6 py-3.5 bg-zinc-50 border-t border-zinc-200 flex items-center justify-end gap-2 shrink-0">
                        <button type="button" data-dong-modal class="rounded-lg border border-zinc-300 bg-white text-zinc-700 font-medium">
                            Hủy
                        </button>
                        <button type="submit" class="rounded-lg bg-zinc-900 text-white font-medium">
                            Lưu hình ảnh
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if ($khachThue && $hopDong && $laNguoiDaiDien && $khachThue->choPhepTuKhaiBao && $conChoTrong)
        <!-- Modal khai báo người ở cùng -->
        <div id="modalKhaiBaoOCung" role="dialog" aria-modal="true" class="hop-thoai-modal modal-an fixed inset-0 z-50 items-center justify-center p-4">
            <div class="chuyen-dong-modal hop-thoai-rong bg-white rounded-2xl border border-zinc-200 shadow-2xl max-w-5xl w-full max-h-[92vh] flex flex-col overflow-hidden">
                <div class="px-6 py-4 bg-zinc-50 border-b border-zinc-200 flex items-center justify-between gap-4 shrink-0">
                    <h3 class="text-sm font-semibold text-zinc-900">Khai báo người ở cùng</h3>
                    <button type="button" data-dong-modal class="nut-dong-modal" aria-label="Đóng hộp thoại">
                        <svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form action="{{ route('khach-thue.khai-bao-o-cung.tao-moi') }}" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 min-h-0 overflow-hidden">
                    @csrf
                    <div class="px-6 py-5 overflow-y-auto flex-1 text-xs">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
                        <div class="lg:col-span-7 bg-zinc-50 border border-zinc-200 rounded-xl p-4 space-y-3">
                            <div class="font-semibold text-zinc-900">1. Thông tin người ở cùng</div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div class="sm:col-span-2">
                                    <label for="kbHoTen" class="block font-medium text-zinc-700 mb-1">Họ và tên <span class="text-red-500">*</span></label>
                                    <input type="text" name="hoTen" id="kbHoTen" value="{{ old('hoTen') }}" required placeholder="Ví dụ: Nguyễn Minh An" class="w-full">
                                </div>
                                <div>
                                    <label for="kbGioiTinh" class="block font-medium text-zinc-700 mb-1">Giới tính <span class="text-red-500">*</span></label>
                                    <select name="gioiTinh" id="kbGioiTinh" required class="w-full">
                                        <option value="NAM" {{ old('gioiTinh') === 'NAM' ? 'selected' : '' }}>Nam</option>
                                        <option value="NU" {{ old('gioiTinh') === 'NU' ? 'selected' : '' }}>Nữ</option>
                                        <option value="KHAC" {{ old('gioiTinh') === 'KHAC' ? 'selected' : '' }}>Khác</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div>
                                    <label for="kbNgaySinh" class="block font-medium text-zinc-700 mb-1">Ngày sinh <span class="text-red-500">*</span></label>
                                    <input type="date" name="ngaySinh" id="kbNgaySinh" value="{{ old('ngaySinh') }}" required class="w-full">
                                </div>
                                <div>
                                    <label for="kbQuanHe" class="block font-medium text-zinc-700 mb-1">Quan hệ <span class="text-red-500">*</span></label>
                                    <select name="quanHeVoiNguoiKy" id="kbQuanHe" required class="w-full">
                                        @foreach ($danhSachLoaiQuanHe as $loaiQh)
                                            <option value="{{ $loaiQh }}" {{ old('quanHeVoiNguoiKy', 'Bạn cùng phòng') === $loaiQh ? 'selected' : '' }}>{{ $loaiQh }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="kbNgayVaoO" class="block font-medium text-zinc-700 mb-1">Ngày vào ở</label>
                                    <input type="date" name="ngayVaoO" id="kbNgayVaoO" value="{{ old('ngayVaoO', date('Y-m-d')) }}" class="w-full">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label for="kbSoCCCD" class="block font-medium text-zinc-700 mb-1">Số CCCD</label>
                                    <input type="text" name="soCCCD" id="kbSoCCCD" value="{{ old('soCCCD') }}" maxlength="12" placeholder="Tùy chọn (12 chữ số)" class="w-full tabular-nums">
                                </div>
                                <div>
                                    <label for="kbSoDienThoai" class="block font-medium text-zinc-700 mb-1">Số điện thoại</label>
                                    <input type="text" name="soDienThoai" id="kbSoDienThoai" value="{{ old('soDienThoai') }}" maxlength="15" placeholder="Tùy chọn" class="w-full tabular-nums">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label for="kbNgheNghiep" class="block font-medium text-zinc-700 mb-1">Nghề nghiệp / Trường học</label>
                                    <input type="text" name="ngheNghiep" id="kbNgheNghiep" value="{{ old('ngheNghiep') }}" class="w-full">
                                </div>
                                <div>
                                    <label for="kbDiaChi" class="block font-medium text-zinc-700 mb-1">Địa chỉ thường trú</label>
                                    <input type="text" name="diaChi" id="kbDiaChi" value="{{ old('diaChi') }}" class="w-full">
                                </div>
                            </div>

                            <div>
                                <label for="kbGhiChu" class="block font-medium text-zinc-700 mb-1">Ghi chú</label>
                                <input type="text" name="ghiChu" id="kbGhiChu" value="{{ old('ghiChu') }}" placeholder="Tùy chọn" class="w-full">
                            </div>
                        </div>

                        <div class="lg:col-span-5 bg-zinc-50 border border-zinc-200 rounded-xl p-4 space-y-3">
                            <div class="font-semibold text-zinc-900">2. Ảnh chân dung &amp; CCCD</div>
                            <div class="luoi-anh-cot-ben">
                                @include('partials.o-tai-anh-ho-so', [
                                    'tenTruong' => 'anhChanDung',
                                    'idGoc' => 'kbAnhChanDungMoi',
                                    'nhan' => 'Ảnh chân dung',
                                    'cheDoCamera' => 'user',
                                ])
                                @include('partials.o-tai-anh-ho-so', [
                                    'tenTruong' => 'anhCCCDMatTruoc',
                                    'idGoc' => 'kbAnhCccdTruocMoi',
                                    'nhan' => 'CCCD mặt trước',
                                    'cheDoCamera' => 'environment',
                                ])
                                @include('partials.o-tai-anh-ho-so', [
                                    'tenTruong' => 'anhCCCDMatSau',
                                    'idGoc' => 'kbAnhCccdSauMoi',
                                    'nhan' => 'CCCD mặt sau',
                                    'cheDoCamera' => 'environment',
                                ])
                            </div>
                        </div>
                        </div>
                    </div>
                    <div class="px-6 py-3.5 bg-zinc-50 border-t border-zinc-200 flex items-center justify-end gap-2 shrink-0">
                        <button type="button" data-dong-modal class="rounded-lg border border-zinc-300 bg-white text-zinc-700 font-medium">
                            Hủy
                        </button>
                        <button type="submit" class="rounded-lg bg-zinc-900 text-white font-medium">
                            Gửi duyệt
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @include('partials.modal-phong-to-anh')
</body>
</html>
