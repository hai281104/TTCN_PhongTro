<!DOCTYPE html>
<html lang="vi" class="h-full bg-zinc-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Hợp Đồng #HD-{{ str_pad($hopDong->maHopDong, 4, '0', STR_PAD_LEFT) }} - Quản Lý Nhà Trọ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/quan-ly-hop-dong.css') }}">
    <script src="{{ asset('js/xem-truoc-anh-va-phong-to.js') }}" defer></script>
    <script src="{{ asset('js/them-nhanh-khach.js') }}" defer></script>
    <script src="{{ asset('js/quan-ly-hop-dong.js') }}" defer></script>
</head>
<body class="h-full font-sans antialiased text-zinc-900 bg-zinc-50">
    <div class="min-h-full">
        <!-- HEADER -->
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

        <!-- MAIN -->
        <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

            <!-- THÔNG BÁO -->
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

            <!-- THANH ĐIỀU HƯỚNG QUAY LẠI & HÀNH ĐỘNG -->
            <div class="flex items-center justify-between">
                <a href="{{ route('hop-dong.danh-sach') }}"
                    class="inline-flex items-center gap-1.5 text-xs font-medium text-zinc-600 hover:text-zinc-900 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    <span>Quay lại danh sách hợp đồng</span>
                </a>

                @if ($hopDong->dangHieuLuc())
                    <div class="flex items-center gap-2">
                        <button type="button"
                            data-hanh-dong="mo-modal-ket-thuc"
                            data-ma-hop-dong="{{ $hopDong->maHopDong }}"
                            data-so-phong="{{ optional($hopDong->phongTro)->soPhong }}"
                            data-tien-coc="{{ $hopDong->tienDatCoc }}"
                            class="px-3.5 py-1.5 rounded-lg bg-red-600 text-white text-xs font-medium hover:bg-red-700 transition-colors shadow-xs">
                            Thanh lý hợp đồng
                        </button>
                    </div>
                @endif
            </div>

            <!-- THẺ TỔNG QUAN HỢP ĐỒNG -->
            <div class="bg-white border border-zinc-200 rounded-xl p-6 shadow-xs">
                <div class="flex items-start justify-between pb-4 border-b border-zinc-100 mb-4">
                    <div>
                        <div class="flex items-center gap-3">
                            <h2 class="text-xl font-bold text-zinc-900">
                                Hợp Đồng #HD-{{ str_pad($hopDong->maHopDong, 4, '0', STR_PAD_LEFT) }}
                            </h2>
                            @if ($hopDong->trangThaiHD === 'HIEU_LUC')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Đang hiệu lực
                                </span>
                            @elseif ($hopDong->trangThaiHD === 'SAP_HET_HAN')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                    Sắp hết hạn
                                </span>
                            @elseif ($hopDong->trangThaiHD === 'CHO_HIEU_LUC')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-sky-50 text-sky-700 border border-sky-200">
                                    Chờ hiệu lực
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-zinc-100 text-zinc-600 border border-zinc-200">
                                    Đã thanh lý
                                </span>
                            @endif
                        </div>
                        <p class="text-xs text-zinc-500 mt-1">
                            Lập cho phòng: <strong class="text-zinc-900">Phòng {{ optional($hopDong->phongTro)->soPhong }}</strong> |
                            Thể loại: <strong class="text-zinc-800">{{ optional(optional($hopDong->phongTro)->loaiPhong)->tenLoaiPhong ?? 'Chưa phân loại' }}</strong> |
                            Người đại diện: <strong class="text-zinc-900">{{ optional($hopDong->khachThue)->hoTen }}</strong>
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 text-xs">
                    <div>
                        <span class="text-zinc-500 block">Giá thuê chốt mỗi tháng:</span>
                        <strong class="text-zinc-900 text-sm tabular-nums">{{ number_format($hopDong->giaThueChot, 0, ',', '.') }} đ</strong>
                    </div>
                    <div>
                        <span class="text-zinc-500 block">Tiền đặt cọc giữ chỗ:</span>
                        <strong class="text-emerald-700 text-sm tabular-nums">{{ number_format($hopDong->tienDatCoc, 0, ',', '.') }} đ</strong>
                    </div>
                    <div>
                        <span class="text-zinc-500 block">Ngày bắt đầu tính tiền:</span>
                        <span class="text-zinc-800 font-medium">{{ \Carbon\Carbon::parse($hopDong->ngayBatDau)->format('d/m/Y') }}</span>
                    </div>
                    <div>
                        <span class="text-zinc-500 block">Ngày kết thúc / trả phòng:</span>
                        <span class="text-zinc-800 font-medium">{{ $hopDong->ngayKetThuc ? \Carbon\Carbon::parse($hopDong->ngayKetThuc)->format('d/m/Y') : '(Vô thời hạn)' }}</span>
                    </div>
                </div>

                @if ($hopDong->ghiChu)
                    <div class="mt-4 pt-3 border-t border-zinc-100 text-xs">
                        <span class="text-zinc-500 block mb-1">Ghi chú điều khoản:</span>
                        <p class="p-2.5 bg-zinc-50 rounded border border-zinc-200 text-zinc-700">{{ $hopDong->ghiChu }}</p>
                    </div>
                @endif

                @if ($hopDong->trangThaiHD === 'DA_THANH_LY')
                    <div class="mt-4 pt-3 border-t border-zinc-100 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs bg-zinc-50 p-3 rounded-lg border border-zinc-200">
                        <div>
                            <span class="text-zinc-500 block">Trạng thái:</span>
                            <span class="font-medium text-zinc-700">Hợp đồng đã hoàn tất thanh lý</span>
                        </div>
                        <div>
                            <span class="text-zinc-500 block">Tiền cọc đã hoàn lại:</span>
                            <strong class="text-zinc-900 tabular-nums">{{ number_format($hopDong->tienHoanCoc ?? 0, 0, ',', '.') }} đ</strong>
                        </div>
                    </div>
                @endif
            </div>

            <!-- 2 CỘT: PHÒNG & KHÁCH THUÊ ĐẠI DIỆN -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- THÔNG TIN PHÒNG & THỂ LOẠI -->
                <div class="bg-white border border-zinc-200 rounded-xl p-6 shadow-xs">
                    <div class="flex items-center justify-between pb-3 border-b border-zinc-100 mb-4">
                        <h3 class="text-sm font-semibold text-zinc-900 uppercase tracking-wider">Thông tin phòng trọ</h3>
                        @if ($hopDong->phongTro)
                            <a href="{{ route('phong-tro.chi-tiet', $hopDong->maPhong) }}" class="text-xs text-sky-700 hover:underline">
                                Xem chi tiết phòng
                            </a>
                        @endif
                    </div>

                    @if ($hopDong->phongTro)
                        <div class="space-y-3 text-xs">
                            <div class="flex justify-between">
                                <span class="text-zinc-500">Số phòng:</span>
                                <strong class="text-zinc-900 font-semibold">Phòng {{ $hopDong->phongTro->soPhong }}</strong>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-zinc-500">Thể loại phòng:</span>
                                <span class="font-medium text-zinc-800">{{ optional($hopDong->phongTro->loaiPhong)->tenLoaiPhong ?? 'Chưa phân loại' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-zinc-500">Sức chứa tối đa:</span>
                                <span class="font-medium text-zinc-800">{{ $hopDong->phongTro->soNguoiToiDa }} người</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-zinc-500">Số người ở thực tế:</span>
                                <span class="font-bold text-sky-700">{{ $hopDong->soLuongNguoi ?? 1 }} người</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-zinc-500">Đơn giá niêm yết:</span>
                                <span class="tabular-nums font-medium text-zinc-800">{{ number_format($hopDong->phongTro->donGiaMacDinh, 0, ',', '.') }} đ</span>
                            </div>
                            @if ($hopDong->phongTro->ghiChu)
                                <div class="pt-2 border-t border-zinc-100">
                                    <span class="text-zinc-500 block mb-1">Đặc điểm phòng:</span>
                                    <p class="p-2.5 bg-zinc-50 rounded border border-zinc-200 text-zinc-700">{{ $hopDong->phongTro->ghiChu }}</p>
                                </div>
                            @endif
                        </div>
                    @else
                        <p class="text-xs text-zinc-500">Thông tin phòng không tồn tại.</p>
                    @endif
                </div>

                <!-- THÔNG TIN NGƯỜI ĐẠI DIỆN DUY NHẤT -->
                <div class="bg-white border border-zinc-200 rounded-xl p-6 shadow-xs">
                    <div class="flex items-center justify-between pb-3 border-b border-zinc-100 mb-4">
                        <h3 class="text-sm font-semibold text-zinc-900 uppercase tracking-wider">Khách thuê đại diện ký hợp đồng</h3>
                        @if ($hopDong->khachThue)
                            <a href="{{ route('khach-thue.chi-tiet', $hopDong->maKhach) }}" class="text-xs text-sky-700 hover:underline">
                                Xem hồ sơ khách
                            </a>
                        @endif
                    </div>

                    @if ($hopDong->khachThue)
                        <div class="space-y-3 text-xs">
                            <div class="flex justify-between">
                                <span class="text-zinc-500">Họ và tên:</span>
                                <strong class="text-zinc-900 font-semibold">{{ $hopDong->khachThue->hoTen }}</strong>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-zinc-500">Số CCCD:</span>
                                <span class="font-medium text-zinc-800">{{ $hopDong->khachThue->soCCCD }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-zinc-500">Số điện thoại:</span>
                                <span class="font-medium text-zinc-800">{{ $hopDong->khachThue->soDienThoai }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-zinc-500">Địa chỉ thường trú:</span>
                                <span class="text-zinc-700 text-right">{{ $hopDong->khachThue->diaChi ?: 'Chưa cập nhật' }}</span>
                            </div>
                            @if ($hopDong->khachThue->nguoiDung)
                                <div class="pt-2 border-t border-zinc-100 flex justify-between">
                                    <span class="text-zinc-500">Tài khoản đăng nhập:</span>
                                    <span class="text-zinc-800">{{ $hopDong->khachThue->nguoiDung->email }}</span>
                                </div>
                            @endif
                        </div>
                    @else
                        <p class="text-xs text-zinc-500">Hồ sơ khách thuê không tồn tại.</p>
                    @endif
                </div>
            </div>

            <!-- BƯỚC 4: CƯ DÂN & LỊCH SỬ CƯ TRÚ TRONG HỢP ĐỒNG -->
            <div class="bg-white border border-zinc-200 rounded-xl p-6 shadow-xs space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-zinc-100">
                    <div>
                        <h3 class="text-sm font-semibold text-zinc-900 uppercase tracking-wider">
                            Người đang cư trú trong phòng ({{ $hopDong->cuTruHienTai ? $hopDong->cuTruHienTai->count() : 0 }} người)
                        </h3>
                        <p class="text-xs text-zinc-500 mt-0.5">
                            Quy mô hiện tại: <strong class="text-zinc-900">{{ $hopDong->layTongSoNguoiHienTai() }} / {{ optional($hopDong->phongTro)->soNguoiToiDa ?? 1 }} người</strong>.
                        </p>
                    </div>
                    <a href="{{ route('khach-o-cung.danh-sach') }}" class="text-xs font-medium text-sky-700 hover:underline">
                        Đi tới Quản lý khách ở cùng
                    </a>
                </div>

                @if ($hopDong->cuTruHienTai && $hopDong->cuTruHienTai->isNotEmpty())
                    <div class="overflow-x-auto rounded-lg border border-zinc-200">
                        <table class="min-w-full divide-y divide-zinc-200 text-xs">
                            <thead class="bg-zinc-50 text-zinc-600 font-medium text-left">
                                <tr>
                                    <th class="px-4 py-2.5">Họ và tên</th>
                                    <th class="px-4 py-2.5">CCCD & SĐT</th>
                                    <th class="px-4 py-2.5">Quan hệ với người ký</th>
                                    <th class="px-4 py-2.5">Ngày vào ở</th>
                                    @if ($hopDong->dangHieuLuc())
                                        <th class="px-4 py-2.5 text-right">Thao tác</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-200 bg-white">
                                @foreach ($hopDong->cuTruHienTai as $ct)
                                    @php
                                        $kCt = $ct->khachThue;
                                        $avtHd = $kCt ? $kCt->layUrlAnh('chan-dung') : null;
                                        $cccdHd = $kCt ? ($kCt->layUrlAnh('cccd-mat-truoc') ?: $kCt->layUrlAnh('cccd-mat-sau')) : null;
                                    @endphp
                                    <tr class="hover:bg-zinc-50">
                                        <td class="px-4 py-2.5 font-semibold text-zinc-900">
                                            <div class="flex items-center gap-2">
                                                @if ($avtHd)
                                                    <img src="{{ $avtHd }}" alt="{{ $ct->tenHienThi }}"
                                                        data-phong-to-anh="{{ $avtHd }}"
                                                        data-tieu-de-anh="Ảnh chân dung - {{ $ct->tenHienThi }}"
                                                        class="w-7 h-7 rounded-full object-cover border border-zinc-200 cursor-zoom-in shrink-0">
                                                @endif
                                                <span>{{ $ct->tenHienThi }}</span>
                                                @if ((int) $ct->maKhach === (int) $hopDong->maKhach)
                                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-indigo-50 text-indigo-700 border border-indigo-200">Đại diện</span>
                                                @endif
                                                @if ($cccdHd)
                                                    <button type="button" data-phong-to-anh="{{ $cccdHd }}"
                                                        data-tieu-de-anh="Ảnh CCCD - {{ $ct->tenHienThi }}"
                                                        class="px-1.5 py-0.5 rounded text-[10px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100">
                                                        Ảnh CCCD
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-4 py-2.5 text-zinc-600 tabular-nums">
                                            {{ $ct->cccdHienThi ?: 'Chưa có CCCD' }} · {{ $ct->sdtHienThi ?: 'Chưa có SĐT' }}
                                        </td>
                                        <td class="px-4 py-2.5 text-zinc-700">{{ $ct->quanHeVoiNguoiKy ?: ($ct->ghiChu ?: 'Bạn cùng phòng') }}</td>
                                        <td class="px-4 py-2.5 text-zinc-600">{{ $ct->ngayVaoO ? \Carbon\Carbon::parse($ct->ngayVaoO)->format('d/m/Y') : '-' }}</td>
                                        @if ($hopDong->dangHieuLuc())
                                            <td class="px-4 py-2.5 text-right">
                                                @if ((int) $ct->maKhach !== (int) $hopDong->maKhach)
                                                    <form action="{{ route('khach-o-cung.roi-phong', $ct->maCuTru) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit"
                                                            class="px-2.5 py-1 rounded border border-red-200 bg-red-50 text-red-700 hover:bg-red-100 text-[11px] font-medium transition-colors">
                                                            Báo rời đi
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-[11px] text-zinc-400 italic">Đại diện HĐ</span>
                                                @endif
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-4 text-center text-xs text-zinc-500 bg-zinc-50 rounded-lg border border-zinc-200">
                        Chưa có người nào được ghi nhận cư trú trong hợp đồng này.
                    </div>
                @endif

                @if ($hopDong->dangHieuLuc())
                    @if ($hopDong->conChoTrong())
                        <form action="{{ route('khach-o-cung.tao-moi') }}" method="POST" class="p-4 bg-zinc-50 rounded-lg border border-zinc-200 space-y-3 text-xs">
                            @csrf
                            <input type="hidden" name="maHopDong" value="{{ $hopDong->maHopDong }}">
                            <div class="font-semibold text-zinc-800">Thêm người vào ở phòng {{ optional($hopDong->phongTro)->soPhong }}</div>

                            <div class="grid grid-cols-1 sm:grid-cols-5 gap-3">
                                <div class="sm:col-span-2 space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <label for="maKhachOCungCT" class="block font-medium text-zinc-700">
                                            Người có quan hệ với {{ optional($hopDong->khachThue)->hoTen }} <span class="text-red-500">*</span>
                                        </label>
                                        <button type="button" id="nutBatTimNguoiNgoaiCT"
                                            class="text-[11px] font-medium text-sky-700 hover:underline shrink-0">
                                            Tìm người ngoài
                                        </button>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <select name="maKhach" id="maKhachOCungCT" required
                                            class="flex-1 min-w-0 px-3 py-2 bg-white border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                                            <option value="">
                                                {{ $danhSachKhachLienKet->isNotEmpty() ? '-- Chọn người có quan hệ (' . $danhSachKhachLienKet->count() . ') --' : '-- Chưa có người liên kết sẵn --' }}
                                            </option>
                                            @foreach ($danhSachKhachLienKet as $k)
                                                @php
                                                    $coSdt = trim((string) $k->soDienThoai) !== '';
                                                    $coCccd = trim((string) $k->soCCCD) !== '';
                                                    $quanHeSan = $banDoQuanHe[$k->maKhach] ?? '';
                                                @endphp
                                                <option value="{{ $k->maKhach }}" data-quan-he="{{ $quanHeSan }}">
                                                    {{ $k->hoTen }}{{ $quanHeSan ? ' — ' . $quanHeSan : '' }}{{ $coSdt ? ' (' . $k->soDienThoai . ')' : '' }}{{ !$coCccd ? ' [Chưa có CCCD]' : '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="button"
                                            data-mo-them-nhanh-khach="maKhachOCungCT"
                                            data-bat-buoc-dinh-danh="0"
                                            data-ma-khach-lien-ket="{{ $hopDong->maKhach }}"
                                            data-ten-khach-lien-ket="{{ optional($hopDong->khachThue)->hoTen }}"
                                            title="Thêm hồ sơ khách thuê mới (không bắt buộc CCCD)"
                                            class="px-2.5 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-800 font-medium hover:bg-zinc-100 shrink-0 transition-colors">
                                            +
                                        </button>
                                    </div>

                                    <div id="khungTimNguoiNgoaiCT" class="hidden relative"
                                        data-chi-chua-dang-o="1"
                                        data-ma-hop-dong="{{ $hopDong->maHopDong }}"
                                        data-pham-vi="nguoi_ngoai"
                                        data-tai-khi-mo="1">
                                        <input type="text" data-o-go-tim-khach placeholder="Gõ tên, SĐT hoặc CCCD người ngoài..."
                                            class="w-full px-3 py-1.5 bg-white border border-sky-300 rounded-lg text-xs text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                                        <div data-ket-qua-tim-khach class="hidden absolute left-0 right-0 z-40 mt-1 bg-white border border-zinc-200 rounded-xl shadow-lg max-h-48 overflow-y-auto"></div>
                                    </div>

                                    <div data-thong-bao-them-nhanh="maKhachOCungCT" class="hidden text-[11px] font-medium text-emerald-700"></div>
                                </div>
                                <div>
                                    <label for="ngayVaoOCungCT" class="block font-medium text-zinc-700 mb-1">Ngày vào ở</label>
                                    <input type="date" name="ngayVaoO" id="ngayVaoOCungCT" value="{{ date('Y-m-d') }}"
                                        class="w-full px-3 py-2 bg-white border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                                </div>
                                <div>
                                    <label for="quanHeOCungCT" class="block font-medium text-zinc-700 mb-1">Quan hệ</label>
                                    <input type="text" name="quanHeVoiNguoiKy" id="quanHeOCungCT" placeholder="Bạn cùng phòng..."
                                        class="w-full px-3 py-2 bg-white border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                                </div>
                                <div class="flex items-end">
                                    <button type="submit"
                                        class="w-full px-4 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors shadow-xs">
                                        + Thêm vào phòng
                                    </button>
                                </div>
                            </div>
                        </form>
                    @else
                        <div class="p-3 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 text-xs">
                            Phòng đã đạt sức chứa tối đa ({{ optional($hopDong->phongTro)->soNguoiToiDa }} người), không thể thêm người ở cùng.
                        </div>
                    @endif
                @endif

                @php
                    $lichSuDaRoiDi = $hopDong->lichSuCuTru
                        ? $hopDong->lichSuCuTru->filter(fn ($ct) => $ct->ngayRoiDi !== null)
                        : collect();
                @endphp
                <div id="khungLichSuRoiDiHopDong" class="pt-4 border-t border-zinc-100 space-y-2.5">
                    <div class="flex items-center justify-between">
                        <h4 class="text-xs font-semibold text-zinc-800 uppercase tracking-wider">
                            Lịch sử người từng ở theo hợp đồng này ({{ $lichSuDaRoiDi->count() }} lượt đã rời đi)
                        </h4>
                    </div>

                    @if ($lichSuDaRoiDi->isNotEmpty())
                        <div class="overflow-x-auto rounded-lg border border-zinc-200">
                            <table class="min-w-full divide-y divide-zinc-200 text-xs">
                                <thead class="bg-zinc-50 text-zinc-600 font-medium text-left">
                                    <tr>
                                        <th class="px-4 py-2.5">Họ và tên</th>
                                        <th class="px-4 py-2.5">CCCD &amp; SĐT</th>
                                        <th class="px-4 py-2.5">Quan hệ / Ghi chú</th>
                                        <th class="px-4 py-2.5">Từ ngày</th>
                                        <th class="px-4 py-2.5">Đến ngày</th>
                                        <th class="px-4 py-2.5 text-center">Trạng thái</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-zinc-200 bg-white">
                                    @foreach ($lichSuDaRoiDi as $ct)
                                        <tr class="hover:bg-zinc-50">
                                            <td class="px-4 py-2.5 font-semibold text-zinc-900">
                                                @if ($ct->khachThue)
                                                    <a href="{{ route('khach-thue.chi-tiet', $ct->maKhach) }}" class="hover:text-sky-700 hover:underline">
                                                        {{ $ct->tenHienThi }}
                                                    </a>
                                                @else
                                                    {{ $ct->tenHienThi }}
                                                @endif
                                            </td>
                                            <td class="px-4 py-2.5 text-zinc-600 tabular-nums">
                                                {{ $ct->cccdHienThi ?: '-' }} - {{ $ct->sdtHienThi ?: '-' }}
                                            </td>
                                            <td class="px-4 py-2.5 text-zinc-700">
                                                <span>{{ $ct->quanHeVoiNguoiKy ?: 'Bạn cùng phòng' }}</span>
                                                @if ($ct->ghiChu && $ct->ghiChu !== $ct->quanHeVoiNguoiKy)
                                                    <span class="text-zinc-500"> - {{ $ct->ghiChu }}</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-2.5 text-zinc-600 tabular-nums">{{ $ct->ngayVaoO ? \Carbon\Carbon::parse($ct->ngayVaoO)->format('d/m/Y') : '-' }}</td>
                                            <td class="px-4 py-2.5 text-zinc-600 tabular-nums">{{ $ct->ngayRoiDi ? \Carbon\Carbon::parse($ct->ngayRoiDi)->format('d/m/Y') : '-' }}</td>
                                            <td class="px-4 py-2.5 text-center">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-zinc-100 text-zinc-600 border border-zinc-200">
                                                    Đã rời đi
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-3.5 text-center text-xs text-zinc-500 bg-zinc-50 rounded-lg border border-zinc-200">
                            Chưa có người nào rời đi khỏi hợp đồng này.
                        </div>
                    @endif
                </div>
            </div>

            <!-- LỊCH SỬ PHIẾU THU CỦA HỢP ĐỒNG -->
            <div class="bg-white border border-zinc-200 rounded-xl p-6 shadow-xs">
                <div class="flex items-center justify-between pb-3 border-b border-zinc-100 mb-4">
                    <div>
                        <h3 class="text-sm font-semibold text-zinc-900 uppercase tracking-wider">Phiếu thu phát sinh từ hợp đồng</h3>
                    </div>
                </div>

                @if ($hopDong->phieuThu && $hopDong->phieuThu->count() > 0)
                    <div class="overflow-x-auto rounded-lg border border-zinc-200">
                        <table class="min-w-full divide-y divide-zinc-200 text-xs">
                            <thead class="bg-zinc-50 text-zinc-600 font-medium text-left">
                                <tr>
                                    <th scope="col" class="px-4 py-2.5">Kỳ thu tiền</th>
                                    <th scope="col" class="px-4 py-2.5">Ngày lập</th>
                                    <th scope="col" class="px-4 py-2.5 text-right">Tiền phòng</th>
                                    <th scope="col" class="px-4 py-2.5 text-right">Tiền dịch vụ</th>
                                    <th scope="col" class="px-4 py-2.5 text-right">Tổng phải trả</th>
                                    <th scope="col" class="px-4 py-2.5 text-center">Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-200 bg-white">
                                @foreach ($hopDong->phieuThu as $pt)
                                    <tr class="hover:bg-zinc-50 transition-colors">
                                        <td class="px-4 py-2.5 font-semibold text-zinc-900">
                                            Tháng {{ str_pad($pt->thang, 2, '0', STR_PAD_LEFT) }}/{{ $pt->nam }}
                                        </td>
                                        <td class="px-4 py-2.5 text-zinc-600">{{ $pt->ngayLap ? \Carbon\Carbon::parse($pt->ngayLap)->format('d/m/Y') : '-' }}</td>
                                        <td class="px-4 py-2.5 text-right text-zinc-700 tabular-nums">{{ number_format($pt->tienPhong, 0, ',', '.') }} đ</td>
                                        <td class="px-4 py-2.5 text-right text-zinc-700 tabular-nums">{{ number_format($pt->tongTienDichVu, 0, ',', '.') }} đ</td>
                                        <td class="px-4 py-2.5 text-right font-bold text-zinc-900 tabular-nums">
                                            {{ number_format($pt->tongTienPhaiTra, 0, ',', '.') }} đ
                                        </td>
                                        <td class="px-4 py-2.5 text-center">
                                            @if ($pt->trangThai === 'DA_THANH_TOAN')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    Đã thanh toán
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-red-50 text-red-700 border border-red-200">
                                                    Chưa thanh toán
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-6 text-center text-xs text-zinc-500 bg-zinc-50 rounded-lg border border-zinc-200">
                        Chưa phát sinh phiếu thu nào cho hợp đồng này.
                    </div>
                @endif
            </div>

        </main>
    </div>

    <!-- MODAL THANH LÝ / KẾT THÚC HỢP ĐỒNG -->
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
                Bạn đang thực hiện kết thúc hợp đồng thuê <strong class="text-zinc-900">Phòng {{ optional($hopDong->phongTro)->soPhong }}</strong>. Phòng sẽ tự động chuyển về trạng thái <strong>"Trống"</strong>.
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
