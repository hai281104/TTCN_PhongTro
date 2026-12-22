<!DOCTYPE html>
<html lang="vi" class="h-full bg-zinc-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Quản Lý Hợp Đồng Thuê - Hệ Thống Quản Lý Nhà Trọ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/quan-ly-hop-dong.css') }}">
    <script src="{{ asset('js/xem-truoc-anh-va-phong-to.js') }}" defer></script>
    <script src="{{ asset('js/them-nhanh-khach.js') }}" defer></script>
    <script src="{{ asset('js/quan-ly-hop-dong.js') }}" defer></script>
</head>
<body class="h-full font-sans antialiased text-zinc-900 bg-zinc-50">
    <div class="min-h-full">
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

        <main class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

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

            <div class="bg-white border border-zinc-200 rounded-xl p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-semibold text-zinc-900">Quản Lý Hợp Đồng Thuê Phòng</h2>
                </div>
                <button type="button" data-hanh-dong="mo-modal-tao-hop-dong"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors shadow-xs self-start sm:self-auto">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Lập hợp đồng mới</span>
                </button>
            </div>

            <!-- Thống kê -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white border border-zinc-200 rounded-xl p-5 shadow-xs">
                    <div class="text-xs font-medium text-zinc-500 uppercase tracking-wider">Tổng số hợp đồng</div>
                    <div class="text-2xl font-bold text-zinc-900 mt-2 tabular-nums">{{ $tongHopDong }}</div>
                </div>

                <div class="bg-white border border-zinc-200 rounded-xl p-5 shadow-xs">
                    <div class="text-xs font-medium text-zinc-500 uppercase tracking-wider">Đang hiệu lực</div>
                    <div class="text-2xl font-bold text-zinc-900 mt-2 tabular-nums">{{ $soHopDongHieuLuc }}</div>
                </div>

                <div class="bg-white border border-zinc-200 rounded-xl p-5 shadow-xs">
                    <div class="text-xs font-medium text-zinc-500 uppercase tracking-wider">Đã kết thúc</div>
                    <div class="text-2xl font-bold text-zinc-900 mt-2 tabular-nums">{{ $soHopDongDaKetThuc }}</div>
                </div>

                <div class="bg-white border border-zinc-200 rounded-xl p-5 shadow-xs">
                    <div class="text-xs font-medium text-zinc-500 uppercase tracking-wider">Tiền cọc đang giữ</div>
                    <div class="text-2xl font-bold text-zinc-900 mt-2 tabular-nums">
                        {{ number_format($tongTienCocDangGiu, 0, ',', '.') }} đ
                    </div>
                </div>
            </div>

            <!-- Bộ lọc -->
            <div class="bg-white border border-zinc-200 rounded-xl p-5 shadow-xs">
                <form action="{{ route('hop-dong.danh-sach') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 text-xs">
                    <div class="sm:col-span-6">
                        <label for="tuKhoa" class="block font-medium text-zinc-700 mb-1">Tìm kiếm</label>
                        <input type="text" name="tuKhoa" id="tuKhoa" value="{{ request('tuKhoa') }}"
                            placeholder="Số phòng, họ tên khách, CCCD, số điện thoại..."
                            class="w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white">
                    </div>

                    <div class="sm:col-span-4">
                        <label for="trangThaiHD" class="block font-medium text-zinc-700 mb-1">Trạng thái hợp đồng</label>
                        <select name="trangThaiHD" id="trangThaiHD"
                            class="w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white">
                            <option value="">-- Tất cả trạng thái --</option>
                            <option value="HIEU_LUC" {{ request('trangThaiHD') === 'HIEU_LUC' ? 'selected' : '' }}>Đang hiệu lực</option>
                            <option value="SAP_HET_HAN" {{ request('trangThaiHD') === 'SAP_HET_HAN' ? 'selected' : '' }}>Sắp hết hạn</option>
                            <option value="CHO_HIEU_LUC" {{ request('trangThaiHD') === 'CHO_HIEU_LUC' ? 'selected' : '' }}>Chờ hiệu lực</option>
                            <option value="DA_THANH_LY" {{ request('trangThaiHD') === 'DA_THANH_LY' ? 'selected' : '' }}>Đã thanh lý</option>
                        </select>
                    </div>

                    <div class="sm:col-span-2 flex items-end gap-2">
                        <button type="submit"
                            class="w-full px-3.5 py-2 rounded-lg bg-zinc-900 text-white font-medium hover:bg-zinc-800 transition-colors">
                            Lọc
                        </button>
                        @if (request()->hasAny(['tuKhoa', 'trangThaiHD']))
                            <a href="{{ route('hop-dong.danh-sach') }}"
                                class="px-3 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-600 hover:text-zinc-900 hover:bg-zinc-50 transition-colors">
                                Xóa
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Danh sách hợp đồng -->
            <div class="bg-white border border-zinc-200 rounded-xl shadow-xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-zinc-200 text-xs">
                        <thead class="bg-zinc-50 text-zinc-600 font-medium text-left border-b border-zinc-200">
                            <tr>
                                <th scope="col" class="px-3 py-2.5 whitespace-nowrap">Mã HĐ</th>
                                <th scope="col" class="px-3 py-2.5 whitespace-nowrap">Phòng</th>
                                <th scope="col" class="px-3 py-2.5 whitespace-nowrap">Khách thuê đại diện</th>
                                <th scope="col" class="px-3 py-2.5 text-center whitespace-nowrap">Số người</th>
                                <th scope="col" class="px-3 py-2.5 text-right whitespace-nowrap">Giá thuê</th>
                                <th scope="col" class="px-3 py-2.5 whitespace-nowrap">Thời hạn</th>
                                <th scope="col" class="px-3 py-2.5 text-center whitespace-nowrap">Trạng thái</th>
                                <th scope="col" class="px-3.5 py-2.5 text-right whitespace-nowrap sticky right-0 bg-zinc-50 z-10 shadow-[-6px_0_10px_-4px_rgba(0,0,0,0.06)]">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200 bg-white">
                            @forelse ($danhSachHopDong as $hd)
                                @php
                                    $soPhongHd = (string) (optional($hd->phongTro)->soPhong ?? '');
                                    $nhanPhongHd = $soPhongHd !== ''
                                        ? (stripos($soPhongHd, 'P') === 0 ? $soPhongHd : 'P.' . $soPhongHd)
                                        : 'N/A';
                                    $tenLoaiHd = optional(optional($hd->phongTro)->loaiPhong)->tenLoaiPhong ?? 'Chưa phân loại';
                                @endphp
                                <tr class="hover:bg-zinc-50/70 transition-colors group">
                                    <td class="px-3 py-2 font-bold text-zinc-900 whitespace-nowrap tabular-nums">
                                        #HD-{{ str_pad($hd->maHopDong, 4, '0', STR_PAD_LEFT) }}
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap" title="{{ $tenLoaiHd }}">
                                        <a href="{{ route('phong-tro.chi-tiet', $hd->maPhong) }}" class="font-bold text-zinc-900 hover:underline tabular-nums">
                                            {{ $nhanPhongHd }}
                                        </a>
                                    </td>
                                    <td class="px-3 py-2 whitespace-nowrap">
                                        @if ($hd->khachThue)
                                            @php
                                                $moTaKhachHd = trim($hd->khachThue->hoTen . ($hd->khachThue->soDienThoai ? ' · ' . $hd->khachThue->soDienThoai : ''));
                                            @endphp
                                            <a href="{{ route('khach-thue.chi-tiet', $hd->maKhach) }}" class="font-medium text-zinc-900 hover:underline o-cat-gon" title="{{ $moTaKhachHd }}">
                                                {{ $hd->khachThue->hoTen }}
                                            </a>
                                        @else
                                            <span class="text-zinc-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2 text-center whitespace-nowrap text-zinc-700 font-medium tabular-nums">
                                        <span class="font-semibold text-zinc-900">{{ $hd->soLuongNguoi ?? 1 }}</span><span class="text-zinc-400">/{{ optional($hd->phongTro)->soNguoiToiDa ?? 1 }}</span>
                                    </td>
                                    <td class="px-3 py-2 text-right font-medium text-zinc-900 tabular-nums whitespace-nowrap" title="Tiền đặt cọc: {{ number_format($hd->tienDatCoc, 0, ',', '.') }} đ">
                                        {{ number_format($hd->giaThueChot, 0, ',', '.') }} đ
                                    </td>
                                    <td class="px-3 py-2 text-zinc-600 whitespace-nowrap tabular-nums">
                                        {{ \Carbon\Carbon::parse($hd->ngayBatDau)->format('d/m/Y') }} – {{ $hd->ngayKetThuc ? \Carbon\Carbon::parse($hd->ngayKetThuc)->format('d/m/Y') : 'Không hạn' }}
                                    </td>
                                    <td class="px-3 py-2 text-center whitespace-nowrap">
                                        @if ($hd->trangThaiHD === 'HIEU_LUC')
                                            <span class="nhan-trang-thai nhan-trang-thai-thanh-cong">Hiệu lực</span>
                                        @elseif ($hd->trangThaiHD === 'SAP_HET_HAN')
                                            <span class="nhan-trang-thai nhan-trang-thai-canh-bao">Sắp hết hạn</span>
                                        @elseif ($hd->trangThaiHD === 'CHO_HIEU_LUC')
                                            <span class="nhan-trang-thai nhan-trang-thai-cho">Chờ hiệu lực</span>
                                        @else
                                            <span class="nhan-trang-thai nhan-trang-thai-trung-tinh">Đã thanh lý</span>
                                        @endif
                                    </td>
                                    <td class="px-3.5 py-2 text-right whitespace-nowrap sticky right-0 bg-white group-hover:bg-zinc-50 z-10 shadow-[-6px_0_10px_-4px_rgba(0,0,0,0.06)]">
                                        <div class="nhom-thao-tac">
                                            <a href="{{ route('hop-dong.chi-tiet', $hd->maHopDong) }}"
                                                class="nut-thao-tac" title="Xem chi tiết hợp đồng">
                                                <span>Chi tiết</span>
                                            </a>

                                            @if ($hd->trangThaiHD !== 'DA_THANH_LY')
                                                <a href="{{ route('hop-dong.chinh-sua', $hd->maHopDong) }}"
                                                    class="nut-thao-tac nut-thao-tac-sua" title="Chỉnh sửa hợp đồng và quản lý người ở cùng">
                                                    <span>Sửa</span>
                                                </a>
                                            @endif

                                            @if (in_array($hd->trangThaiHD, ['HIEU_LUC', 'SAP_HET_HAN'], true))
                                                <button type="button"
                                                    data-hanh-dong="mo-modal-ket-thuc"
                                                    data-ma-hop-dong="{{ $hd->maHopDong }}"
                                                    data-so-phong="{{ optional($hd->phongTro)->soPhong }}"
                                                    data-tien-coc="{{ $hd->tienDatCoc }}"
                                                    class="nut-thao-tac nut-thao-tac-xoa" title="Thanh lý hợp đồng phòng {{ optional($hd->phongTro)->soPhong }}">
                                                    <span>Thanh lý</span>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-8 text-center text-zinc-500">
                                        Không tìm thấy hợp đồng nào phù hợp với điều kiện tìm kiếm.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($danhSachHopDong->hasPages())
                <div class="mt-3">
                    @include('partials.phan-trang-nhanh', ['paginator' => $danhSachHopDong])
                </div>
            @endif

        </main>
    </div>

    <!-- Modal lập hợp đồng mới -->
    <div id="modalTaoHopDong" role="dialog" aria-modal="true" class="hop-thoai-modal modal-an fixed inset-0 z-50 bg-zinc-900/50 backdrop-blur-xs items-center justify-center p-4">
        <div class="chuyen-dong-modal hop-thoai-rong bg-white rounded-xl border border-zinc-200 shadow-xl max-w-5xl w-full p-6 max-h-[92vh] overflow-y-auto">
            <div class="flex items-center justify-between pb-3 border-b border-zinc-100 mb-4">
                <div>
                    <h3 class="text-sm font-semibold text-zinc-900">Lập Hợp Đồng Thuê Phòng Mới</h3>
                </div>
                <button type="button" data-dong-modal class="nut-dong-modal" aria-label="Đóng hộp thoại">
                    <svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form action="{{ route('hop-dong.tao-moi') }}" method="POST">
                @csrf
                <div class="space-y-4 text-xs">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Chọn phòng trống -->
                        <div class="relative hop-chon-tim-kiem" id="hopChonPhong">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <label class="block font-medium text-zinc-700">
                                    Chọn phòng trống <span class="text-red-500">*</span>
                                </label>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-medium {{ $danhSachPhongTrong->isNotEmpty() ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                    {{ $danhSachPhongTrong->count() }} phòng trống
                                </span>
                            </div>
                            <input type="hidden" name="maPhong" id="chonMaPhong" required
                                data-du-lieu-phong='@json($duLieuPhongTrong ?? [])'
                                value="{{ old('maPhong') }}">

                            <button type="button" class="nut-kich-hoat-chon w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-left text-zinc-900 flex items-center justify-between focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white transition-colors">
                                <span class="nhan-hien-thi text-zinc-500 truncate">-- Chọn phòng trọ còn trống --</span>
                                <svg class="w-4 h-4 text-zinc-400 shrink-0 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div class="bang-lua-chon hidden absolute z-30 mt-1 w-full bg-white border border-zinc-200 rounded-lg shadow-lg max-h-60 overflow-hidden flex flex-col">
                                <div class="p-2 border-b border-zinc-100 bg-zinc-50">
                                    <div class="relative">
                                        <input type="text" class="o-nhap-tim-kiem w-full px-2.5 py-1.5 pl-7 bg-white border border-zinc-300 rounded text-xs text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900"
                                            placeholder="Gõ số phòng, tầng hoặc loại phòng...">
                                        <svg class="w-3.5 h-3.5 text-zinc-400 absolute left-2 top-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="danh-sach-muc overflow-y-auto max-h-48 divide-y divide-zinc-50 text-xs">
                                    @forelse ($danhSachPhongTrong as $p)
                                        @php
                                            $tangPhong = $p->tang ?: 'Tầng 1';
                                            $tenLoaiPhong = optional($p->loaiPhong)->tenLoaiPhong ?: 'Tiêu chuẩn';
                                            $dienTichPhong = $p->dienTich ?: optional($p->loaiPhong)->dienTich;
                                        @endphp
                                        <div class="muc-lua-chon px-3 py-2 cursor-pointer hover:bg-zinc-100 transition-colors flex items-center justify-between gap-2"
                                            data-gia-tri="{{ $p->maPhong }}"
                                            data-nhan="Phòng {{ $p->soPhong }} - {{ $tangPhong }} ({{ $tenLoaiPhong }} - {{ number_format($p->donGiaMacDinh, 0, ',', '.') }} đ)"
                                            data-don-gia="{{ $p->donGiaMacDinh }}"
                                            data-tien-coc-mac-dinh="{{ ($p->tienCocMacDinh ?? 0) > 0 ? $p->tienCocMacDinh : $p->donGiaMacDinh }}"
                                            data-so-nguoi-toi-da="{{ $p->soNguoiToiDa }}"
                                            data-tim-kiem="Phòng {{ $p->soPhong }} {{ $p->soPhong }} {{ $tangPhong }} {{ $tenLoaiPhong }} {{ $p->donGiaMacDinh }}">
                                            <div class="min-w-0">
                                                <div class="flex items-center gap-1.5 flex-wrap">
                                                    <span class="font-bold text-zinc-900">Phòng {{ $p->soPhong }}</span>
                                                    <span class="px-1.5 py-0.5 rounded bg-zinc-100 text-zinc-600 text-[10px] font-medium">{{ $tangPhong }}</span>
                                                </div>
                                                <span class="text-zinc-500 text-[11px] block truncate">
                                                    {{ $tenLoaiPhong }}{{ $dienTichPhong ? ' - ' . (float) $dienTichPhong . ' m²' : '' }} (Tối đa {{ $p->soNguoiToiDa }} người)
                                                </span>
                                            </div>
                                            <span class="text-zinc-700 font-medium tabular-nums shrink-0">{{ number_format($p->donGiaMacDinh, 0, ',', '.') }} đ</span>
                                        </div>
                                    @empty
                                        <div class="p-3 text-center text-xs text-zinc-400 italic">
                                            Hiện không có phòng trống nào sẵn sàng cho thuê
                                        </div>
                                    @endforelse
                                </div>
                                <div class="thong-bao-khong-tim-thay hidden p-3 text-center text-xs text-zinc-400 italic">
                                    Không tìm thấy phòng phù hợp
                                </div>
                            </div>
                        </div>

                        <!-- Chọn khách đại diện -->
                        <div class="relative hop-chon-tim-kiem" id="hopChonKhach">
                            <label class="block font-medium text-zinc-700 mb-1">
                                Người đại diện ký hợp đồng <span class="text-red-500">*</span>
                            </label>
                            <input type="hidden" name="maKhach" id="chonMaKhach" required value="{{ old('maKhach') }}">

                            <button type="button" class="nut-kich-hoat-chon w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-left text-zinc-900 flex items-center justify-between focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white transition-colors">
                                <span class="nhan-hien-thi text-zinc-500">-- Chọn khách thuê đại diện --</span>
                                <svg class="w-4 h-4 text-zinc-400 shrink-0 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <div class="bang-lua-chon hidden absolute z-30 mt-1 w-full bg-white border border-zinc-200 rounded-lg shadow-lg max-h-60 overflow-hidden flex flex-col">
                                <div class="p-2 border-b border-zinc-100 bg-zinc-50">
                                    <div class="relative">
                                        <input type="text" class="o-nhap-tim-kiem w-full px-2.5 py-1.5 pl-7 bg-white border border-zinc-300 rounded text-xs text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900"
                                            placeholder="Gõ tên khách, SĐT hoặc CCCD để lọc...">
                                        <svg class="w-3.5 h-3.5 text-zinc-400 absolute left-2 top-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="danh-sach-muc overflow-y-auto max-h-48 divide-y divide-zinc-50 text-xs">
                                    @foreach ($danhSachKhachThue as $k)
                                        <div class="muc-lua-chon px-3 py-2 cursor-pointer hover:bg-zinc-100 transition-colors"
                                            data-gia-tri="{{ $k->maKhach }}"
                                            data-nhan="{{ $k->hoTen }} ({{ $k->soDienThoai ?: 'Chưa có SĐT' }} - CCCD: {{ $k->soCCCD ?: 'Chưa có' }})"
                                            data-tim-kiem="{{ $k->hoTen }} {{ $k->soDienThoai }} {{ $k->soCCCD }}">
                                            <div class="font-semibold text-zinc-900">{{ $k->hoTen }}</div>
                                            <div class="text-[11px] text-zinc-500 flex items-center gap-2">
                                                <span>SĐT: <strong class="text-zinc-700">{{ $k->soDienThoai ?: 'Thiếu' }}</strong></span>
                                                <span>|</span>
                                                <span>CCCD: {{ $k->soCCCD ?: 'Thiếu' }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="thong-bao-khong-tim-thay hidden p-3 text-center text-xs text-zinc-400 italic">
                                    Không tìm thấy khách thuê phù hợp
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Chi tiết phòng đã chọn (JS render) -->
                    <div id="khungThongTinPhongHopDong" class="hidden bg-zinc-50 rounded-xl border border-zinc-200 p-4 space-y-3 text-xs"></div>

                    <div class="p-3 bg-zinc-50 rounded-lg border border-zinc-200 space-y-2">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                            <div>
                                <div class="font-medium text-zinc-800">Đồng bộ cư trú tự động từ Lịch sử cư trú</div>
                            </div>
                            <span id="nhanSucChuaPhong" class="text-xs text-zinc-600 font-medium shrink-0"></span>
                        </div>
                        <label class="inline-flex items-center gap-2 cursor-pointer pt-1">
                            <input type="checkbox" name="daiDienVaoO" id="oDaiDienVaoOTaoHD" value="1" checked
                                class="rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900">
                            <span class="text-xs font-medium text-zinc-800">Người đại diện trực tiếp vào ở phòng (bỏ chọn nếu ký thuê hộ)</span>
                        </label>
                    </div>

                    <!-- Người ở cùng ban đầu (tùy chọn) -->
                    <div id="khungNguoiOCungTaoHD" class="p-3.5 bg-zinc-50 rounded-lg border border-zinc-200 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <div class="font-semibold text-zinc-800">Người ở cùng ban đầu (tùy chọn)</div>
                                <div class="text-[11px] text-zinc-500">Có thể bỏ trống nếu ở 1 mình, hoặc chọn thêm ngay bây giờ và tiếp tục thêm/gỡ sau khi đã ký hợp đồng.</div>
                            </div>
                            <span id="nhanChoTrongOCungTaoHD" class="px-2 py-0.5 rounded-full bg-white border border-zinc-200 text-[11px] font-medium text-zinc-600 tabular-nums">
                                Chọn phòng trước
                            </span>
                        </div>

                        <div id="loiOCungTaoHD" class="hidden p-2 rounded-lg border border-red-200 bg-red-50 text-red-700 text-[11px]"></div>

                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-end">
                            <div class="sm:col-span-5 relative" id="boTimOCungTaoHD"
                                data-chi-chua-dang-o="1"
                                data-tai-khi-mo="1">
                                <label class="block font-medium text-zinc-700 mb-1">Tìm khách thuê chưa ở phòng</label>
                                <input type="hidden" id="maKhachOCungTaoHDTam" data-gia-tri-ma-khach value="">
                                <input type="text" data-o-go-tim-khach placeholder="Gõ họ tên, SĐT hoặc CCCD..."
                                    class="w-full px-3 py-1.5 bg-white border border-zinc-300 rounded-lg text-xs text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                                <div data-the-da-chon class="hidden items-center justify-between gap-2 px-3 py-1.5 bg-white border border-zinc-300 rounded-lg">
                                    <span data-nhan-da-chon class="text-xs font-medium text-zinc-900 truncate"></span>
                                    <button type="button" data-bo-chon-khach class="nut-bo-chon-khach" aria-label="Bỏ chọn khách">
                                        <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </div>
                                <div data-ket-qua-tim-khach class="hidden absolute left-0 right-0 z-40 mt-1 bg-white border border-zinc-200 rounded-xl shadow-lg max-h-44 overflow-y-auto"></div>
                            </div>

                            <div class="sm:col-span-3">
                                <label for="quanHeOCungTaoHDTam" class="block font-medium text-zinc-700 mb-1">Quan hệ với người ký</label>
                                <input type="text" id="quanHeOCungTaoHDTam" placeholder="Bạn cùng phòng, Vợ/Chồng..."
                                    class="w-full px-3 py-1.5 bg-white border border-zinc-300 rounded-lg text-xs text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                            </div>

                            <div class="sm:col-span-2">
                                <button type="button" id="nutThemOCungTaoHD"
                                    class="w-full px-3 py-1.5 rounded-lg border border-zinc-300 bg-white text-zinc-800 text-xs font-medium hover:bg-zinc-100 transition-colors">
                                    + Thêm
                                </button>
                            </div>

                            <div class="sm:col-span-2">
                                <button type="button" id="nutMoThemNhanhOCungTaoHD"
                                    data-mo-them-nhanh-khach="maKhachOCungTaoHDTam"
                                    data-bat-buoc-dinh-danh="0"
                                    title="Khách chưa có trong hệ thống? Tạo mới và tự chọn ngay"
                                    class="w-full px-3 py-1.5 rounded-lg border border-zinc-300 bg-white text-zinc-800 text-xs font-medium hover:bg-zinc-100 transition-colors whitespace-nowrap">
                                    + Khách mới
                                </button>
                            </div>
                        </div>

                        <div data-thong-bao-them-nhanh="maKhachOCungTaoHDTam" class="hidden text-[11px] font-medium text-emerald-700"></div>

                        <div id="danhSachOCungTaoHD" class="hidden rounded-lg border border-zinc-200 bg-white divide-y divide-zinc-100"></div>
                    </div>

                    <!-- Thời gian thuê & chi phí -->
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                        <div>
                            <label for="ngayBatDau" class="block font-medium text-zinc-700 mb-1">
                                Ngày bắt đầu tính tiền <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="ngayBatDau" id="ngayBatDau" required value="{{ date('Y-m-d') }}"
                                class="w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white">
                        </div>

                        <div>
                            <label for="ngayKetThuc" class="block font-medium text-zinc-700 mb-1">
                                Ngày hết hạn (tùy chọn)
                            </label>
                            <input type="date" name="ngayKetThuc" id="ngayKetThuc"
                                class="w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white">
                        </div>

                        <div>
                            <label for="inputGiaThueChot" class="block font-medium text-zinc-700 mb-1">
                                Giá thuê chốt (đ/tháng) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" name="giaThueChot" id="inputGiaThueChot" required placeholder="Ví dụ: 2.500.000"
                                value="{{ old('giaThueChot') ? number_format(str_replace(['.', ','], '', old('giaThueChot')), 0, ',', '.') : '' }}"
                                class="dinh-dang-tien w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white tabular-nums">
                        </div>

                        <div>
                            <label for="inputTienDatCoc" class="block font-medium text-zinc-700 mb-1">
                                Tiền đặt cọc giữ chỗ (đ) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" inputmode="numeric" name="tienDatCoc" id="inputTienDatCoc" required placeholder="Ví dụ: 2.500.000"
                                value="{{ old('tienDatCoc') ? number_format(str_replace(['.', ','], '', old('tienDatCoc')), 0, ',', '.') : '' }}"
                                class="dinh-dang-tien w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white tabular-nums">
                        </div>
                    </div>

                    <div>
                        <label for="ghiChu" class="block font-medium text-zinc-700 mb-1">Ghi chú điều khoản hợp đồng</label>
                        <textarea name="ghiChu" id="ghiChu" rows="2" placeholder="Ghi chú thêm về điều khoản hợp đồng..."
                            class="w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white"></textarea>
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end gap-2 pt-4 border-t border-zinc-100">
                    <button type="button" data-dong-modal
                        class="px-3.5 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-50 transition-colors">
                        Hủy
                    </button>
                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors shadow-xs">
                        Xác nhận lập hợp đồng
                    </button>
                </div>
            </form>
        </div>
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

            <form id="bieuMauKetThucHopDong" action="" method="POST">
                @csrf
                @method('PATCH')
                <div class="space-y-4 text-xs">
                    <p class="text-zinc-600 leading-relaxed">
                        Bạn đang chuẩn bị thanh lý hợp đồng cho <strong id="nhanSoPhongKetThuc" class="text-zinc-900">phòng</strong>.
                        Sau khi xác nhận, hợp đồng sẽ chuyển thành <span class="font-medium text-zinc-800">Đã kết thúc</span> và trạng thái phòng sẽ tự động hoàn về <span class="font-medium text-emerald-700">Trống</span>.
                    </p>

                    <div>
                        <label for="ngayKetThucThanhLy" class="block font-medium text-zinc-700 mb-1">
                            Ngày kết thúc thực tế <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="ngayKetThuc" id="ngayKetThucThanhLy" required value="{{ date('Y-m-d') }}"
                            class="w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white">
                    </div>

                    <div>
                        <label for="tienHoanCoc" class="block font-medium text-zinc-700 mb-1">
                            Số tiền cọc hoàn lại cho khách (đ) <span class="text-red-500">*</span>
                        </label>
                        <input type="text" inputmode="numeric" name="tienHoanCoc" id="tienHoanCoc" required
                            class="dinh-dang-tien w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900 focus:bg-white tabular-nums">
                        <span class="text-[11px] text-zinc-400 mt-1 block">
                            Số tiền cọc ban đầu: <span id="nhanTienCocGoc" class="font-medium text-zinc-700 tabular-nums">0 đ</span>
                        </span>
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
