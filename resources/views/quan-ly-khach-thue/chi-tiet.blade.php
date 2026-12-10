<!DOCTYPE html>
<html lang="vi" class="h-full bg-zinc-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hồ Sơ Khách Thuê: {{ $khachThue->hoTen }} - Hệ Thống Quản Lý Nhà Trọ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/quan-ly-khach.css') }}">
    <script src="{{ asset('js/xem-truoc-anh-va-phong-to.js') }}" defer></script>
    <script src="{{ asset('js/quan-ly-khach.js') }}" defer></script>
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
                            class="px-3 py-1.5 rounded-lg text-xs font-medium bg-zinc-900 text-white">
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

        <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @php
                $urlChanDung = $khachThue->layUrlAnh('chan-dung');
                $urlCccdTruoc = $khachThue->layUrlAnh('cccd-mat-truoc');
                $urlCccdSau = $khachThue->layUrlAnh('cccd-mat-sau');
            @endphp

            @if (session('thongBaoThanhCong'))
                <div class="hop-thong-bao mb-5 rounded-lg border border-emerald-200 bg-emerald-50 p-3.5 text-emerald-800 text-xs flex items-center justify-between">
                    <span class="font-medium">{{ session('thongBaoThanhCong') }}</span>
                    <button type="button" data-dong-thong-bao class="text-emerald-700 hover:text-emerald-950 font-semibold">&times;</button>
                </div>
            @endif

            @if (session('thongBaoLoi') || $errors->any())
                <div class="hop-thong-bao mb-5 rounded-lg border border-red-200 bg-red-50 p-3.5 text-red-800 text-xs space-y-1">
                    @if (session('thongBaoLoi'))
                        <div class="font-medium">{{ session('thongBaoLoi') }}</div>
                    @endif
                    @foreach ($errors->all() as $loi)
                        <div>- {{ $loi }}</div>
                    @endforeach
                </div>
            @endif

            <div class="mb-6 flex flex-wrap items-center justify-between gap-2">
                <a href="{{ route('khach-thue.danh-sach') }}"
                    class="inline-flex items-center gap-1.5 text-xs font-medium text-zinc-600 hover:text-zinc-900 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    <span>Quay lại danh sách khách thuê</span>
                </a>

                <div class="flex items-center gap-2">
                    <button type="button" data-hanh-dong="sua-khach"
                        data-ma-khach="{{ $khachThue->maKhach }}"
                        data-ho-ten="{{ $khachThue->hoTen }}"
                        data-ngay-sinh="{{ $khachThue->ngaySinh ? \Carbon\Carbon::parse($khachThue->ngaySinh)->format('Y-m-d') : '' }}"
                        data-gioi-tinh="{{ $khachThue->gioiTinh }}"
                        data-so-cccd="{{ $khachThue->soCCCD }}"
                        data-ngay-cap-cccd="{{ $khachThue->ngayCapCCCD ? \Carbon\Carbon::parse($khachThue->ngayCapCCCD)->format('Y-m-d') : '' }}"
                        data-noi-cap-cccd="{{ $khachThue->noiCapCCCD }}"
                        data-so-dien-thoai="{{ $khachThue->soDienThoai }}"
                        data-dia-chi="{{ $khachThue->diaChi }}"
                        data-nghe-nghiep="{{ $khachThue->ngheNghiep }}"
                        data-bien-so-xe="{{ $khachThue->bienSoXe }}"
                        data-nguoi-khan-cap="{{ $khachThue->nguoiLienHeKhanCap }}"
                        data-sdt-khan-cap="{{ $khachThue->sdtKhanCap }}"
                        data-quan-he-khan-cap="{{ $khachThue->quanHeKhanCap }}"
                        data-tam-tru="{{ $khachThue->daDangKyTamTru ? '1' : '0' }}"
                        data-la-dai-dien="{{ $thongTinPhong && $thongTinPhong['laDaiDien'] ? '1' : '0' }}"
                        data-ma-hop-dong-o-cung="{{ $thongTinPhong && !$thongTinPhong['laDaiDien'] && $thongTinPhong['hopDong'] ? $thongTinPhong['hopDong']->maHopDong : '' }}"
                        data-quan-he-o-cung="{{ $thongTinPhong && !$thongTinPhong['laDaiDien'] ? ($thongTinPhong['quanHe'] ?? '') : '' }}"
                        data-ten-phong="{{ $thongTinPhong && $thongTinPhong['phongTro'] ? $thongTinPhong['phongTro']->soPhong : '' }}"
                        data-url-chan-dung="{{ $urlChanDung ?: '' }}"
                        data-url-cccd-truoc="{{ $urlCccdTruoc ?: '' }}"
                        data-url-cccd-sau="{{ $urlCccdSau ?: '' }}"
                        class="px-3 py-1.5 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-50 transition-colors shadow-xs">
                        Sửa thông tin
                    </button>

                    @if ($khachThue->choPhepTuKhaiBao)
                        <button type="button" data-hanh-dong="mo-khoa-khai-bao"
                            data-ma-khach="{{ $khachThue->maKhach }}"
                            data-ho-ten="{{ $khachThue->hoTen }}"
                            class="px-3 py-1.5 rounded-lg border border-amber-200 bg-white text-amber-700 text-xs font-medium hover:bg-amber-50 transition-colors shadow-xs">
                            Khóa quyền khai báo
                        </button>
                    @else
                        <form action="{{ route('khach-thue.doi-quyen-khai-bao', $khachThue->maKhach) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="choPhepTuKhaiBao" value="1">
                            <button type="submit"
                                class="px-3 py-1.5 rounded-lg border border-emerald-200 bg-emerald-50 text-emerald-700 text-xs font-medium hover:bg-emerald-100 transition-colors shadow-xs">
                                Mở quyền khai báo
                            </button>
                        </form>
                    @endif

                    @if (!$khachThue->maNguoiDung)
                        <button type="button" data-hanh-dong="cap-tai-khoan"
                            data-ma-khach="{{ $khachThue->maKhach }}"
                            data-ho-ten="{{ $khachThue->hoTen }}"
                            class="px-3 py-1.5 rounded-lg border border-emerald-200 bg-white text-emerald-700 text-xs font-medium hover:bg-emerald-50 transition-colors shadow-xs">
                            Cấp tài khoản
                        </button>
                    @endif

                    @if (!$khachThue->hopDongHieuLuc)
                        <button type="button" data-hanh-dong="xoa-khach"
                            data-ma-khach="{{ $khachThue->maKhach }}"
                            data-ho-ten="{{ $khachThue->hoTen }}"
                            class="px-3 py-1.5 rounded-lg border border-red-200 bg-white text-red-600 text-xs font-medium hover:bg-red-50 transition-colors shadow-xs">
                            Ngưng hoạt động
                        </button>
                    @endif
                </div>
            </div>

            <!-- THẺ ĐỊNH DANH KHÁCH HÀNG -->
            <div class="bg-white border border-zinc-200 rounded-xl p-6 shadow-xs mb-6">
                <div class="flex items-start justify-between pb-4 border-b border-zinc-100 mb-4">
                    <div class="flex items-center gap-3.5">
                        @if ($urlChanDung)
                            <img src="{{ $urlChanDung }}" alt="Ảnh chân dung {{ $khachThue->hoTen }}"
                                data-phong-to-anh="{{ $urlChanDung }}"
                                data-tieu-de-anh="Ảnh chân dung - {{ $khachThue->hoTen }}"
                                class="w-16 h-16 rounded-2xl object-cover border border-zinc-200 shadow-xs shrink-0 cursor-zoom-in">
                        @else
                            <div class="w-14 h-14 rounded-2xl bg-zinc-900 text-white flex items-center justify-center font-bold text-lg shadow-xs shrink-0">
                                {{ mb_substr($khachThue->hoTen, 0, 1) }}
                            </div>
                        @endif
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <h2 class="text-xl font-bold text-zinc-900">{{ $khachThue->hoTen }}</h2>
                                @if ($khachThue->laTreNho())
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-zinc-100 text-zinc-700 border border-zinc-200">
                                        Trẻ nhỏ
                                    </span>
                                @endif
                                @if ($thongTinPhong && $thongTinPhong['phongTro'])
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-semibold bg-sky-50 text-sky-800 border border-sky-200">
                                        Phòng {{ $thongTinPhong['phongTro']->soPhong }}
                                    </span>
                                    @if ($thongTinPhong['laDaiDien'])
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-indigo-50 text-indigo-700 border border-indigo-200">
                                            Đại diện hợp đồng
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                            Ở cùng phòng
                                        </span>
                                    @endif
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-zinc-100 text-zinc-600 border border-zinc-200">
                                        Chưa thuê phòng
                                    </span>
                                @endif

                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $khachThue->daDangKyTamTru ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-red-50 text-red-700 border border-red-200' }}">
                                    {{ $khachThue->daDangKyTamTru ? 'Đã đăng ký tạm trú' : 'Chưa đăng ký tạm trú' }}
                                </span>
                            </div>
                            <div class="text-xs text-zinc-500 mt-1 flex items-center gap-2">
                                <span>Giới tính: <strong class="text-zinc-800">{{ $khachThue->gioiTinh === 'NU' ? 'Nữ' : ($khachThue->gioiTinh === 'KHAC' ? 'Khác' : 'Nam') }}</strong></span>
                                <span>|</span>
                                <span>Ngày sinh: <strong class="text-zinc-800">{{ $khachThue->ngaySinh ? \Carbon\Carbon::parse($khachThue->ngaySinh)->format('d/m/Y') : 'Chưa cập nhật' }}</strong></span>
                                <span>|</span>
                                <span>SĐT: <strong class="text-zinc-800 tabular-nums">{{ $khachThue->soDienThoai ?: 'Chưa cập nhật' }}</strong></span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col items-end gap-1.5">
                        @if ($khachThue->nguoiDung)
                            <span class="inline-flex items-center px-2.5 py-1 rounded text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                TK: {{ $khachThue->nguoiDung->email }}
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                Chưa có tài khoản
                            </span>
                        @endif
                        @if (!$khachThue->choPhepTuKhaiBao)
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-red-50 text-red-700 border border-red-200"
                                title="{{ $khachThue->lyDoKhoaKhaiBao ?: '' }}">
                                Đã khóa tự khai báo{{ $khachThue->lyDoKhoaKhaiBao ? ': ' . $khachThue->lyDoKhoaKhaiBao : '' }}
                            </span>
                        @endif
                    </div>
                </div>

                <!-- CÁC KHỐI THÔNG TIN CHI TIẾT -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                    <div class="p-3 bg-zinc-50 rounded-lg border border-zinc-200">
                        <span class="font-semibold text-zinc-700 block mb-2 uppercase text-[11px] tracking-wider">Giấy tờ tùy thân (CCCD)</span>
                        <div class="space-y-1 text-zinc-600">
                            <div>Số CCCD: <strong class="text-zinc-900 tabular-nums">{{ $khachThue->soCCCD ?: 'Chưa cập nhật' }}</strong></div>
                            <div>Ngày cấp: <span class="text-zinc-800">{{ $khachThue->ngayCapCCCD ? \Carbon\Carbon::parse($khachThue->ngayCapCCCD)->format('d/m/Y') : 'Chưa rõ' }}</span></div>
                            <div>Nơi cấp: <span class="text-zinc-800">{{ $khachThue->noiCapCCCD ?: 'Cục CSQLHC về TTXH' }}</span></div>
                        </div>
                    </div>

                    <div class="p-3 bg-zinc-50 rounded-lg border border-zinc-200">
                        <span class="font-semibold text-zinc-700 block mb-2 uppercase text-[11px] tracking-wider">Nghề nghiệp & Quê quán</span>
                        <div class="space-y-1 text-zinc-600">
                            <div>Nghề nghiệp: <strong class="text-zinc-900">{{ $khachThue->ngheNghiep ?: 'Chưa cập nhật' }}</strong></div>
                            <div>Thường trú: <span class="text-zinc-800">{{ $khachThue->diaChi ?: 'Chưa cập nhật thông tin địa chỉ thường trú.' }}</span></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- HÌNH ẢNH HỒ SƠ (CHÂN DUNG & CCCD ĐỂ ĐỐI CHIẾU / KIỂM TRA) -->
            <div class="bg-white border border-zinc-200 rounded-xl p-6 shadow-xs mb-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-zinc-100">
                    <h3 class="text-sm font-semibold text-zinc-900 uppercase tracking-wider">Hình ảnh chân dung &amp; CCCD</h3>
                </div>

                <form action="{{ route('khach-thue.cap-nhat-anh', $khachThue->maKhach) }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        @include('partials.o-tai-anh-ho-so', [
                            'tenTruong' => 'anhChanDung',
                            'idGoc' => 'anhChanDungChiTiet',
                            'nhan' => 'Ảnh chân dung mới nhất',
                            'nhanNutChup' => 'Chụp trực tiếp',
                            'cheDoCamera' => 'user',
                            'urlHienTai' => $urlChanDung,
                            'choPhepXoa' => true,
                        ])
                        @include('partials.o-tai-anh-ho-so', [
                            'tenTruong' => 'anhCCCDMatTruoc',
                            'idGoc' => 'anhCCCDTruocChiTiet',
                            'nhan' => 'Ảnh CCCD mặt trước',
                            'nhanNutChup' => 'Chụp CCCD',
                            'cheDoCamera' => 'environment',
                            'urlHienTai' => $urlCccdTruoc,
                            'choPhepXoa' => true,
                        ])
                        @include('partials.o-tai-anh-ho-so', [
                            'tenTruong' => 'anhCCCDMatSau',
                            'idGoc' => 'anhCCCDSauChiTiet',
                            'nhan' => 'Ảnh CCCD mặt sau',
                            'nhanNutChup' => 'Chụp CCCD',
                            'cheDoCamera' => 'environment',
                            'urlHienTai' => $urlCccdSau,
                            'choPhepXoa' => true,
                        ])
                    </div>
                    <div class="flex justify-end">
                        <button type="submit"
                            class="px-4 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors shadow-xs">
                            Lưu hình ảnh hồ sơ
                        </button>
                    </div>
                </form>
            </div>

            <!-- MỐI QUAN HỆ GIA ĐÌNH & LIÊN KẾT (NHIỀU - NHIỀU) -->
            <div class="bg-white border border-zinc-200 rounded-xl p-6 shadow-xs mb-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-zinc-100">
                    <h3 class="text-sm font-semibold text-zinc-900 uppercase tracking-wider">
                        Mối quan hệ liên kết ({{ $danhSachMoiQuanHe->count() }})
                    </h3>
                </div>

                @if ($danhSachMoiQuanHe->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        @foreach ($danhSachMoiQuanHe as $mucQh)
                            @php
                                $nguoiLienKet = $mucQh['khachThue'];
                                $avtLk = $nguoiLienKet->layUrlAnh('chan-dung');
                                $phongLk = $nguoiLienKet->layThongTinPhongHienTai();
                                $soPhongLk = ($phongLk && $phongLk['phongTro']) ? (string) $phongLk['phongTro']->soPhong : '';
                                $nhanPhongLk = $soPhongLk !== ''
                                    ? (stripos($soPhongLk, 'P') === 0 ? $soPhongLk : 'P.' . $soPhongLk)
                                    : '';
                            @endphp
                            <div class="p-3 rounded-xl border border-zinc-200 bg-zinc-50/70 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    @if ($avtLk)
                                        <img src="{{ $avtLk }}" alt="{{ $nguoiLienKet->hoTen }}"
                                            data-phong-to-anh="{{ $avtLk }}"
                                            data-tieu-de-anh="Ảnh chân dung - {{ $nguoiLienKet->hoTen }}"
                                            class="w-9 h-9 rounded-full object-cover border border-zinc-200 shrink-0 cursor-zoom-in">
                                    @else
                                        <span class="anh-dai-dien-chu w-9 h-9 rounded-full text-xs">
                                            {{ mb_strtoupper(mb_substr($nguoiLienKet->hoTen, 0, 1, 'UTF-8'), 'UTF-8') }}
                                        </span>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <a href="{{ route('khach-thue.chi-tiet', $nguoiLienKet->maKhach) }}"
                                                class="font-semibold text-zinc-900 hover:underline truncate">
                                                {{ $nguoiLienKet->hoTen }}
                                            </a>
                                            <span class="the-thong-tin">{{ $mucQh['loaiQuanHe'] }}</span>
                                        </div>
                                        <div class="text-[11px] text-zinc-500 tabular-nums mt-0.5 truncate">
                                            {{ $nguoiLienKet->soDienThoai ?: 'Chưa có SĐT' }}
                                            · {{ $nguoiLienKet->soCCCD ?: 'Chưa có CCCD' }}
                                            @if ($nhanPhongLk !== '')
                                                · {{ $nhanPhongLk }}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <form action="{{ route('khach-thue.moi-quan-he.xoa', [$khachThue->maKhach, $nguoiLienKet->maKhach]) }}" method="POST" class="shrink-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="nut-thao-tac nut-thao-tac-xoa">
                                        Gỡ
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-4 text-center text-xs text-zinc-500 bg-zinc-50 rounded-lg border border-zinc-200">
                        Chưa có mối quan hệ liên kết.
                    </div>
                @endif

                <form action="{{ route('khach-thue.moi-quan-he.luu', $khachThue->maKhach) }}" method="POST"
                    class="bieu-mau-noi-tuyen p-4 rounded-xl bg-zinc-50 border border-zinc-200 text-xs">
                    @csrf
                    <div class="font-semibold text-zinc-900 mb-3">Thêm mối quan hệ</div>
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                        <div class="sm:col-span-5 relative" data-bo-tim-khach-don data-chi-chua-dang-o="0" data-loai-tru-ma-khach="{{ $khachThue->maKhach }}" data-tai-khi-mo="1">
                            <label class="block font-medium text-zinc-700 mb-1">Khách thuê cần liên kết <span class="text-red-500">*</span></label>
                            <input type="hidden" name="maKhachLienKet" data-gia-tri-ma-khach required value="">
                            <input type="text" data-o-go-tim-khach placeholder="Gõ họ tên, SĐT hoặc CCCD..." class="w-full">
                            <div data-the-da-chon class="hidden items-center justify-between gap-2">
                                <span data-nhan-da-chon class="text-xs font-medium text-zinc-900 truncate"></span>
                                <button type="button" data-bo-chon-khach class="nut-bo-chon-khach" aria-label="Bỏ chọn khách">
                                    <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                            <div data-ket-qua-tim-khach class="hidden absolute left-0 right-0 z-40 mt-1 bg-white max-h-48 overflow-y-auto"></div>
                        </div>

                        <div class="sm:col-span-3">
                            <label for="loaiQuanHeChiTiet" class="block font-medium text-zinc-700 mb-1">Mối quan hệ</label>
                            <select name="loaiQuanHe" id="loaiQuanHeChiTiet" required class="w-full">
                                @foreach ($danhSachLoaiQuanHe as $loaiQh)
                                    <option value="{{ $loaiQh }}">{{ $loaiQh }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="ghiChuQuanHeChiTiet" class="block font-medium text-zinc-700 mb-1">Ghi chú</label>
                            <input type="text" name="ghiChu" id="ghiChuQuanHeChiTiet" placeholder="Tùy chọn" class="w-full">
                        </div>

                        <div class="sm:col-span-2">
                            <button type="submit"
                                class="w-full px-3 rounded-lg bg-zinc-900 text-white text-xs font-medium">
                                + Liên kết
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- THÔNG TIN NƠI Ở HIỆN TẠI -->
            <div class="bg-white border border-zinc-200 rounded-xl p-6 shadow-xs mb-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-zinc-900 uppercase tracking-wider">Thông tin nơi ở hiện tại</h3>
                    @if ($thongTinPhong && $thongTinPhong['phongTro'])
                        @if ($thongTinPhong['laDaiDien'])
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                Người đại diện hợp đồng
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                Người ở cùng phòng
                            </span>
                        @endif
                    @endif
                </div>

                @if ($thongTinPhong && $thongTinPhong['phongTro'])
                    @php
                        $hd = $thongTinPhong['hopDong'];
                        $phong = $thongTinPhong['phongTro'];
                    @endphp
                    <div class="rounded-lg border border-sky-200 bg-sky-50/40 p-4 text-xs space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-sky-600 text-white flex items-center justify-center font-bold text-sm">
                                    {{ $phong->soPhong }}
                                </div>
                                <div>
                                    <div class="text-sm font-bold text-sky-950">Phòng {{ $phong->soPhong }} - {{ $phong->loaiPhong->tenLoaiPhong ?? 'Phòng trọ' }}</div>
                                    <div class="text-[11px] text-zinc-500">Vị trí: {{ $phong->tang ?: 'Tầng 1' }} | Sức chứa tối đa: {{ $phong->soNguoiToiDa }} người</div>
                                </div>
                            </div>

                            <a href="{{ route('phong-tro.chi-tiet', $phong->maPhong) }}"
                                class="px-2.5 py-1.5 rounded-lg border border-sky-200 bg-white hover:bg-sky-50 text-sky-700 text-xs font-medium transition-colors">
                                Xem phòng
                            </a>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-3 border-t border-sky-100">
                            <div>
                                <span class="text-zinc-500 block">Quy mô hiện tại:</span>
                                <strong class="text-zinc-900">{{ $hd->soLuongNguoi ?? 1 }} / {{ $phong->soNguoiToiDa }} người</strong>
                            </div>
                            <div>
                                <span class="text-zinc-500 block">Giá thuê chốt:</span>
                                <strong class="text-zinc-900 tabular-nums">{{ number_format($hd->giaThueChot, 0, ',', '.') }} đ</strong>
                            </div>
                            <div>
                                <span class="text-zinc-500 block">Tiền đặt cọc:</span>
                                <span class="text-zinc-800 tabular-nums">{{ number_format($hd->tienDatCoc, 0, ',', '.') }} đ</span>
                            </div>
                            <div>
                                <span class="text-zinc-500 block">Thời gian thuê:</span>
                                <span class="text-zinc-800">{{ \Carbon\Carbon::parse($hd->ngayBatDau)->format('d/m/Y') }} ~ {{ $hd->ngayKetThuc ? \Carbon\Carbon::parse($hd->ngayKetThuc)->format('d/m/Y') : 'Hiện tại' }}</span>
                            </div>
                        </div>

                        @if ($thongTinPhong['laDaiDien'])
                            <!-- DANH SÁCH BẠN CÙNG PHÒNG -->
                            @php
                                $danhSachBanOCung = $hd->cuTruHienTai
                                    ? $hd->cuTruHienTai->filter(fn ($ct) => (int) $ct->maKhach !== (int) $khachThue->maKhach)
                                    : collect();
                            @endphp
                            <div class="pt-3 border-t border-sky-200/60">
                                <div class="text-xs font-semibold text-zinc-800 uppercase mb-2">
                                    Danh sách người ở cùng phòng ({{ $danhSachBanOCung->count() }} người):
                                </div>

                                @if ($danhSachBanOCung->isNotEmpty())
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                        @foreach ($danhSachBanOCung as $ct)
                                            <div class="p-2.5 bg-white rounded-lg border border-zinc-200 flex items-center justify-between shadow-2xs">
                                                <div class="flex items-center gap-2.5">
                                                    @php
                                                        $avtBan = $ct->khachThue ? $ct->khachThue->layUrlAnh('chan-dung') : null;
                                                    @endphp
                                                    @if ($avtBan)
                                                        <img src="{{ $avtBan }}" alt="{{ $ct->tenHienThi }}"
                                                            data-phong-to-anh="{{ $avtBan }}"
                                                            data-tieu-de-anh="Ảnh chân dung - {{ $ct->tenHienThi }}"
                                                            class="w-8 h-8 rounded-full object-cover border border-zinc-200 cursor-zoom-in shrink-0">
                                                    @else
                                                        <div class="w-8 h-8 rounded-full bg-zinc-800 text-white flex items-center justify-center font-bold text-xs shrink-0">
                                                            {{ mb_substr($ct->tenHienThi, 0, 1) }}
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <div class="font-semibold text-zinc-900 flex items-center gap-1.5">
                                                            <span>{{ $ct->tenHienThi }}</span>
                                                            <span class="text-[10px] text-zinc-500 font-normal">({{ $ct->quanHeVoiNguoiKy ?: ($ct->ghiChu ?: 'Ở cùng') }})</span>
                                                        </div>
                                                        <div class="text-[11px] text-zinc-500 tabular-nums">
                                                            SĐT: {{ $ct->sdtHienThi ?: '-' }} | CCCD: {{ $ct->cccdHienThi ?: '-' }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-[11px] text-zinc-500 italic bg-white/60 p-2 rounded border border-zinc-200">
                                        Hiện tại chưa có người ở cùng nào được thêm vào phòng này.
                                    </p>
                                @endif
                            </div>
                        @else
                            <!-- THÔNG TIN NGƯỜI ĐẠI DIỆN HỢP ĐỒNG KHI LÀ NGƯỜI Ở CÙNG -->
                            <div class="pt-3 border-t border-sky-200/60 p-3 bg-white/80 rounded-lg border border-zinc-200 space-y-1.5">
                                <div class="text-xs font-semibold text-zinc-800 uppercase mb-1">Thông tin đại diện hợp đồng</div>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-full bg-indigo-700 text-white flex items-center justify-center font-bold text-xs">
                                            {{ mb_substr($thongTinPhong['nguoiDaiDien']->hoTen ?? '?', 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="font-semibold text-zinc-900">
                                                <a href="{{ route('khach-thue.chi-tiet', $thongTinPhong['nguoiDaiDien']->maKhach ?? 0) }}" class="hover:underline hover:text-indigo-700">
                                                    {{ $thongTinPhong['nguoiDaiDien']->hoTen ?? 'Chưa rõ' }}
                                                </a>
                                            </div>
                                            <div class="text-[11px] text-zinc-500">
                                                SĐT: {{ $thongTinPhong['nguoiDaiDien']->soDienThoai ?? 'Chưa có' }} | Quan hệ với bạn: <strong class="text-zinc-800">{{ $thongTinPhong['quanHe'] ?: 'Bạn cùng phòng' }}</strong>
                                            </div>
                                        </div>
                                    </div>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-indigo-50 text-indigo-700 border border-indigo-200">
                                        Đứng tên ký hợp đồng
                                    </span>
                                </div>
                            </div>
                        @endif

                        <div class="pt-2 text-right">
                            <a href="{{ route('hop-dong.chi-tiet', $hd->maHopDong) }}"
                                class="inline-flex items-center gap-1 text-xs font-semibold text-sky-700 hover:text-sky-900 hover:underline">
                                <span>Xem hợp đồng chi tiết #HD{{ $hd->maHopDong }}</span>
                            </a>
                        </div>
                    </div>
                @else
                    <div class="p-6 text-center text-xs text-zinc-600 bg-zinc-50 rounded-lg border border-zinc-200 space-y-3">
                        <p>Khách hiện chưa đứng tên hợp đồng hoặc ở cùng phòng nào.</p>
                        <div class="flex flex-wrap items-center justify-center gap-2">
                            <a href="{{ route('hop-dong.danh-sach') }}"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors">
                                <span>Bước 3: Ký hợp đồng mới (Đại diện)</span>
                            </a>
                            <a href="{{ route('khach-o-cung.danh-sach') }}"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-100 transition-colors">
                                <span>Bước 4: Thêm vào ở cùng phòng đang thuê</span>
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            <!-- LỊCH SỬ CƯ TRÚ -->
            <div class="bg-white border border-zinc-200 rounded-xl p-6 shadow-xs mb-6">
                <h3 class="text-sm font-semibold text-zinc-900 mb-4 uppercase tracking-wider">Lịch sử cư trú (Các phòng đã & đang ở)</h3>

                @if ($khachThue->lichSuCuTru && $khachThue->lichSuCuTru->count() > 0)
                    <div class="overflow-hidden rounded-lg border border-zinc-200">
                        <table class="min-w-full divide-y divide-zinc-200 text-xs">
                            <thead class="bg-zinc-50 text-zinc-500 text-left font-medium">
                                <tr>
                                    <th class="px-4 py-2.5">Phòng</th>
                                    <th class="px-4 py-2.5">Hợp đồng & Đại diện</th>
                                    <th class="px-4 py-2.5">Vai trò / Quan hệ</th>
                                    <th class="px-4 py-2.5">Từ ngày</th>
                                    <th class="px-4 py-2.5">Đến ngày</th>
                                    <th class="px-4 py-2.5 text-center">Trạng thái</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-200 bg-white">
                                @foreach ($khachThue->lichSuCuTru as $ct)
                                    <tr>
                                        <td class="px-4 py-2.5 font-semibold text-zinc-900">
                                            Phòng {{ optional(optional($ct->hopDong)->phongTro)->soPhong ?? '?' }}
                                        </td>
                                        <td class="px-4 py-2.5 text-zinc-700">
                                            <a href="{{ route('hop-dong.chi-tiet', $ct->maHopDong) }}" class="font-medium text-sky-700 hover:underline">
                                                #HD-{{ str_pad($ct->maHopDong, 4, '0', STR_PAD_LEFT) }}
                                            </a>
                                            <span class="text-zinc-500">({{ optional(optional($ct->hopDong)->khachThue)->hoTen ?? 'N/A' }})</span>
                                        </td>
                                        <td class="px-4 py-2.5 text-zinc-700">{{ $ct->quanHeVoiNguoiKy ?: ($ct->ghiChu ?: 'Cư trú') }}</td>
                                        <td class="px-4 py-2.5 text-zinc-600 tabular-nums">{{ \Carbon\Carbon::parse($ct->ngayVaoO)->format('d/m/Y') }}</td>
                                        <td class="px-4 py-2.5 text-zinc-600 tabular-nums">{{ $ct->ngayRoiDi ? \Carbon\Carbon::parse($ct->ngayRoiDi)->format('d/m/Y') : 'Đang ở' }}</td>
                                        <td class="px-4 py-2.5 text-center">
                                            @if ($ct->ngayRoiDi === null)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    Đang cư trú
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-zinc-100 text-zinc-600 border border-zinc-200">
                                                    Đã rời đi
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
                        Chưa có dữ liệu lịch sử cư trú nào của khách thuê này.
                    </div>
                @endif
            </div>

            <!-- LỊCH SỬ THUÊ TRỌ (HỢP ĐỒNG ĐẠI DIỆN) -->
            <div class="bg-white border border-zinc-200 rounded-xl p-6 shadow-xs">
                <h3 class="text-sm font-semibold text-zinc-900 mb-4 uppercase tracking-wider">Lịch sử các hợp đồng đại diện ký</h3>

                @if ($khachThue->hopDong && $khachThue->hopDong->count() > 0)
                    <div class="overflow-hidden rounded-lg border border-zinc-200">
                        <table class="min-w-full divide-y divide-zinc-200 text-xs">
                            <thead class="bg-zinc-50 text-zinc-500 text-left font-medium">
                                <tr>
                                    <th class="px-4 py-2.5">Mã HĐ</th>
                                    <th class="px-4 py-2.5">Phòng</th>
                                    <th class="px-4 py-2.5">Thời gian thuê</th>
                                    <th class="px-4 py-2.5 text-right">Giá thuê</th>
                                    <th class="px-4 py-2.5 text-right">Tiền cọc</th>
                                    <th class="px-4 py-2.5 text-center">Trạng thái</th>
                                    <th class="px-4 py-2.5 text-right">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-200 bg-white">
                                @foreach ($khachThue->hopDong as $hd)
                                    <tr>
                                        <td class="px-4 py-2.5 font-medium text-zinc-900">#HD{{ $hd->maHopDong }}</td>
                                        <td class="px-4 py-2.5 font-semibold text-zinc-900">{{ $hd->phongTro->soPhong ?? 'P.?' }}</td>
                                        <td class="px-4 py-2.5 text-zinc-600">
                                            {{ \Carbon\Carbon::parse($hd->ngayBatDau)->format('d/m/Y') }} ~ {{ $hd->ngayKetThuc ? \Carbon\Carbon::parse($hd->ngayKetThuc)->format('d/m/Y') : 'Đang thuê' }}
                                        </td>
                                        <td class="px-4 py-2.5 text-right font-medium text-zinc-900 tabular-nums">{{ number_format($hd->giaThueChot, 0, ',', '.') }} đ</td>
                                        <td class="px-4 py-2.5 text-right text-zinc-700 tabular-nums">{{ number_format($hd->tienDatCoc, 0, ',', '.') }} đ</td>
                                        <td class="px-4 py-2.5 text-center">
                                            @if ($hd->trangThaiHD === 'HIEU_LUC')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    Hiệu lực
                                                </span>
                                            @elseif ($hd->trangThaiHD === 'SAP_HET_HAN')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                                    Sắp hết hạn
                                                </span>
                                            @elseif ($hd->trangThaiHD === 'CHO_HIEU_LUC')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-sky-50 text-sky-700 border border-sky-200">
                                                    Chờ hiệu lực
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-zinc-100 text-zinc-600 border border-zinc-200">
                                                    Đã thanh lý
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-2.5 text-right">
                                            <a href="{{ route('hop-dong.chi-tiet', $hd->maHopDong) }}"
                                                class="text-zinc-700 hover:text-zinc-900 font-medium hover:underline">
                                                Xem
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-6 text-center text-xs text-zinc-500 bg-zinc-50 rounded-lg border border-zinc-200">
                        Chưa có lịch sử hợp đồng nào của khách thuê này.
                    </div>
                @endif
            </div>
        </main>
    </div>

    <!-- MODAL SỬA KHÁCH THUÊ -->
    <div id="modalSuaKhach" role="dialog" aria-modal="true" class="hop-thoai-modal modal-an fixed inset-0 z-50 bg-zinc-900/50 backdrop-blur-xs items-center justify-center p-4">
        <div class="chuyen-dong-modal hop-thoai-vua bg-white rounded-xl border border-zinc-200 shadow-xl max-w-3xl w-full p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between pb-3 border-b border-zinc-100 mb-4">
                <div>
                    <h3 class="text-sm font-semibold text-zinc-900">Cập nhật hồ sơ khách thuê</h3>
                </div>
                <button type="button" data-dong-modal class="nut-dong-modal" aria-label="Đóng hộp thoại">
                    <svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="bieuMauSuaKhach" action="" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="space-y-4 text-xs">
                    <!-- KHỐI THÔNG TIN CÁ NHÂN & CCCD (GỘP CHUNG) -->
                    <div class="bg-zinc-50 p-4 rounded-lg border border-zinc-200 space-y-3">
                        <div class="text-[11px] font-semibold text-zinc-700 uppercase tracking-wider">Thông tin cá nhân & CCCD</div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div class="sm:col-span-2">
                                <label for="hoTenSua" class="block font-medium text-zinc-700 mb-1">Họ và tên <span class="text-red-500">*</span></label>
                                <input type="text" name="hoTen" id="hoTenSua" required class="w-full">
                            </div>

                            <div>
                                <label for="gioiTinhSua" class="block font-medium text-zinc-700 mb-1">Giới tính <span class="text-red-500">*</span></label>
                                <select name="gioiTinh" id="gioiTinhSua" required class="w-full">
                                    <option value="NAM">Nam</option>
                                    <option value="NU">Nữ</option>
                                    <option value="KHAC">Khác</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label for="ngaySinhSua" class="block font-medium text-zinc-700 mb-1">Ngày sinh <span class="text-red-500">*</span></label>
                                <input type="date" name="ngaySinh" id="ngaySinhSua" required class="w-full">
                            </div>

                            <div>
                                <label for="soDienThoaiSua" class="block font-medium text-zinc-700 mb-1">Số điện thoại</label>
                                <input type="text" name="soDienThoai" id="soDienThoaiSua" class="w-full tabular-nums">
                            </div>

                            <div>
                                <label for="ngheNghiepSua" class="block font-medium text-zinc-700 mb-1">Nghề nghiệp / Đơn vị</label>
                                <input type="text" name="ngheNghiep" id="ngheNghiepSua" placeholder="Ví dụ: Kỹ sư, Sinh viên..." class="w-full">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2 border-t border-zinc-200">
                            <div>
                                <label for="soCCCDSua" class="block font-medium text-zinc-700 mb-1">Số CCCD (12 số)</label>
                                <input type="text" name="soCCCD" id="soCCCDSua" maxlength="12" class="w-full tabular-nums">
                            </div>

                            <div>
                                <label for="ngayCapCCCDSua" class="block font-medium text-zinc-700 mb-1">Ngày cấp thẻ</label>
                                <input type="date" name="ngayCapCCCD" id="ngayCapCCCDSua" class="w-full">
                            </div>

                            <div>
                                <label for="noiCapCCCDSua" class="block font-medium text-zinc-700 mb-1">Nơi cấp CCCD</label>
                                <input type="text" name="noiCapCCCD" id="noiCapCCCDSua" class="w-full">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-center">
                            <div class="sm:col-span-2">
                                <label for="diaChiSua" class="block font-medium text-zinc-700 mb-1">Địa chỉ thường trú / Quê quán</label>
                                <input type="text" name="diaChi" id="diaChiSua" class="w-full">
                            </div>

                            <div class="flex items-center sm:pt-5">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="daDangKyTamTru" id="daDangKyTamTruSua" value="1"
                                        class="rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900">
                                    <span class="font-medium text-zinc-800">Đã đăng ký tạm trú</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end gap-2 pt-4 border-t border-zinc-100">
                    <button type="button" data-dong-modal
                        class="px-3.5 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-50 transition-colors">
                        Hủy
                    </button>
                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors shadow-xs">
                        Cập nhật hồ sơ
                    </button>
                </div>
            </form>
        </div>
    </div>
    <!-- MODAL KHÓA QUYỀN TỰ KHAI BÁO -->
    <div id="modalKhoaKhaiBao" role="dialog" aria-modal="true" class="hop-thoai-modal modal-an fixed inset-0 z-50 items-center justify-center p-4">
        <div class="chuyen-dong-modal bg-white rounded-xl border border-zinc-200 shadow-xl max-w-md w-full p-6">
            <div class="flex items-center justify-between gap-4 pb-3 border-b border-zinc-100 mb-4">
                <h3 class="text-sm font-semibold text-zinc-900">Khóa quyền tự khai báo</h3>
                <button type="button" data-dong-modal class="nut-dong-modal" aria-label="Đóng hộp thoại">
                    <svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <form id="bieuMauKhoaKhaiBao" action="{{ route('khach-thue.doi-quyen-khai-bao', $khachThue->maKhach) }}" method="POST" class="space-y-4 text-xs">
                @csrf
                @method('PATCH')
                <input type="hidden" name="choPhepTuKhaiBao" value="0">
                <p class="text-zinc-600 leading-relaxed">
                    Khách <strong id="tenKhachKhoaKhaiBao" class="text-zinc-900">{{ $khachThue->hoTen }}</strong> sẽ không thể tự gửi yêu cầu thêm người ở cùng cho tới khi bạn mở khóa lại.
                </p>
                <div>
                    <label for="lyDoKhoaKhaiBaoInput" class="block font-medium text-zinc-700 mb-1">Lý do khóa</label>
                    <input type="text" name="lyDoKhoaKhaiBao" id="lyDoKhoaKhaiBaoInput" maxlength="255"
                        placeholder="Ví dụ: Gửi thông tin không chính xác nhiều lần..."
                        class="w-full">
                </div>
                <div class="flex items-center justify-end gap-2 pt-3 border-t border-zinc-100">
                    <button type="button" data-dong-modal class="rounded-lg border border-zinc-300 bg-white text-zinc-700 font-medium">
                        Hủy
                    </button>
                    <button type="submit" class="rounded-lg bg-red-600 text-white font-medium">
                        Xác nhận khóa
                    </button>
                </div>
            </form>
        </div>
    </div>

    @include('partials.modal-phong-to-anh')
</body>
</html>
