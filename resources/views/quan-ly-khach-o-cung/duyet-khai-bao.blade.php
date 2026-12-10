<!DOCTYPE html>
<html lang="vi" class="h-full bg-zinc-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Duyệt Khai Báo Người Ở Cùng - Hệ Thống Quản Lý Nhà Trọ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/quan-ly-khach-o-cung.css') }}">
    <script src="{{ asset('js/xem-truoc-anh-va-phong-to.js') }}" defer></script>
    <script src="{{ asset('js/duyet-khai-bao.js') }}" defer></script>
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
                            class="px-3 py-1.5 rounded-lg text-xs font-medium bg-zinc-900 text-white">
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
                            <span>Đăng xuất</span>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
            @php
                $bangGioiTinh = ['NAM' => 'Nam', 'NU' => 'Nữ', 'KHAC' => 'Khác'];
            @endphp

            <!-- TIÊU ĐỀ & CHUYỂN TAB -->
            <div class="bg-white border border-zinc-200 rounded-xl p-5 shadow-xs">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex flex-wrap items-center gap-3">
                        <h2 class="text-xl font-bold text-zinc-900">Duyệt Khai Báo Người Ở Cùng</h2>
                        <div class="nhom-tab-phan-doan">
                            <a href="{{ route('khach-o-cung.danh-sach') }}" class="muc-tab-phan-doan">
                                Danh sách phòng
                            </a>
                            <a href="{{ route('khai-bao-o-cung.danh-sach') }}" class="muc-tab-phan-doan dang-hoat-dong">
                                <span>Duyệt khai báo</span>
                                @if ($soChoDuyet > 0)
                                    <span class="so-dem-tab">{{ $soChoDuyet }}</span>
                                @endif
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- THÔNG BÁO -->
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

            <!-- KPI -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="{{ route('khai-bao-o-cung.danh-sach', ['trangThaiDuyet' => 'CHO_DUYET']) }}"
                    class="bg-white border {{ $trangThaiDangLoc === 'CHO_DUYET' ? 'the-kpi-loc-dang-chon' : 'border-zinc-200 hover:border-zinc-300' }} rounded-xl p-4 shadow-xs transition-all">
                    <div class="text-xs font-medium text-zinc-500">Chờ kiểm duyệt</div>
                    <div class="text-2xl font-bold text-zinc-900 mt-1 tabular-nums">{{ $soChoDuyet }}</div>
                </a>
                <a href="{{ route('khai-bao-o-cung.danh-sach', ['trangThaiDuyet' => 'DA_DUYET']) }}"
                    class="bg-white border {{ $trangThaiDangLoc === 'DA_DUYET' ? 'the-kpi-loc-dang-chon' : 'border-zinc-200 hover:border-zinc-300' }} rounded-xl p-4 shadow-xs transition-all">
                    <div class="text-xs font-medium text-zinc-500">Đã xác nhận</div>
                    <div class="text-2xl font-bold text-zinc-900 mt-1 tabular-nums">{{ $soDaDuyet }}</div>
                </a>
                <a href="{{ route('khai-bao-o-cung.danh-sach', ['trangThaiDuyet' => 'TU_CHOI']) }}"
                    class="bg-white border {{ $trangThaiDangLoc === 'TU_CHOI' ? 'the-kpi-loc-dang-chon' : 'border-zinc-200 hover:border-zinc-300' }} rounded-xl p-4 shadow-xs transition-all">
                    <div class="text-xs font-medium text-zinc-500">Đã từ chối</div>
                    <div class="text-2xl font-bold text-zinc-900 mt-1 tabular-nums">{{ $soTuChoi }}</div>
                </a>
                <div class="bg-white border border-zinc-200 rounded-xl p-4 shadow-xs">
                    <div class="text-xs font-medium text-zinc-500">Khách bị khóa quyền nhập</div>
                    <div class="text-2xl font-bold text-zinc-900 mt-1 tabular-nums">{{ $soTaiKhoanBiKhoa }}</div>
                </div>
            </div>

            <!-- BỘ LỌC -->
            <div class="bg-white border border-zinc-200 rounded-xl px-4 py-3 shadow-xs">
                <form action="{{ route('khai-bao-o-cung.danh-sach') }}" method="GET" class="bo-loc-bieu-mau flex flex-wrap items-center gap-2.5 text-xs">
                    <input type="text" name="tuKhoa" value="{{ request('tuKhoa') }}"
                        placeholder="Tìm theo tên, CCCD, SĐT, người gửi hoặc số phòng..."
                        class="flex-1 min-w-[220px]">

                    <select name="trangThaiDuyet">
                        <option value="CHO_DUYET" {{ $trangThaiDangLoc === 'CHO_DUYET' ? 'selected' : '' }}>Chờ duyệt</option>
                        <option value="DA_DUYET" {{ $trangThaiDangLoc === 'DA_DUYET' ? 'selected' : '' }}>Đã xác nhận</option>
                        <option value="TU_CHOI" {{ $trangThaiDangLoc === 'TU_CHOI' ? 'selected' : '' }}>Đã từ chối</option>
                        <option value="TAT_CA" {{ $trangThaiDangLoc === 'TAT_CA' ? 'selected' : '' }}>Tất cả trạng thái</option>
                    </select>

                    <select name="maPhong">
                        <option value="">Tất cả phòng</option>
                        @foreach ($danhSachPhong as $p)
                            <option value="{{ $p->maPhong }}" {{ (string) request('maPhong') === (string) $p->maPhong ? 'selected' : '' }}>
                                Phòng {{ $p->soPhong }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="rounded-lg bg-zinc-900 text-white font-medium">
                        Lọc
                    </button>
                    @if (request()->anyFilled(['tuKhoa', 'maPhong', 'maHopDong']) || $trangThaiDangLoc !== 'CHO_DUYET')
                        <a href="{{ route('khai-bao-o-cung.danh-sach') }}" class="rounded-lg border border-zinc-300 bg-white text-zinc-700 font-medium">
                            Đặt lại
                        </a>
                    @endif
                </form>
            </div>

            <!-- DANH SÁCH KHAI BÁO -->
            @if ($danhSachKhaiBao->isEmpty())
                <div class="bg-white border border-zinc-200 rounded-xl p-12 text-center shadow-xs">
                    <div class="text-sm font-semibold text-zinc-900">Không có yêu cầu khai báo nào trong mục này</div>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($danhSachKhaiBao as $kb)
                        @php
                            $hd = $kb->hopDong;
                            $phong = optional($hd)->phongTro;
                            $nguoiGui = $kb->khachGui;
                            $urlChanDung = $kb->layUrlAnh('chan-dung');
                            $urlCccdTruoc = $kb->layUrlAnh('cccd-mat-truoc');
                            $urlCccdSau = $kb->layUrlAnh('cccd-mat-sau');
                            $tuoi = $kb->ngaySinh ? \Carbon\Carbon::parse($kb->ngaySinh)->age : null;
                            $dangCho = $kb->dangChoDuyet();
                            $soDangO = $hd ? $hd->cuTruHienTai->count() : 0;
                            $sucChua = optional($phong)->soNguoiToiDa ?? 1;
                        @endphp
                        <article class="bg-white border border-zinc-200 rounded-xl p-5 shadow-xs space-y-4 text-xs">
                            <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-4 pb-3.5 border-b border-zinc-100">
                                <div class="flex items-start gap-3.5 min-w-0">
                                    @if ($urlChanDung)
                                        <img src="{{ $urlChanDung }}" alt="Chân dung {{ $kb->hoTen }}"
                                            data-phong-to-anh="{{ $urlChanDung }}"
                                            data-tieu-de-anh="Ảnh chân dung - {{ $kb->hoTen }}"
                                            class="w-14 h-14 rounded-xl object-cover border border-zinc-200 shrink-0 cursor-zoom-in">
                                    @else
                                        <div class="anh-dai-dien-chu w-12 h-12 rounded-xl text-sm">
                                            {{ mb_strtoupper(mb_substr($kb->hoTen, 0, 1, 'UTF-8'), 'UTF-8') }}
                                        </div>
                                    @endif

                                    <div class="space-y-1 min-w-0">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <h3 class="text-sm font-semibold text-zinc-900">{{ $kb->hoTen }}</h3>
                                            <span class="the-thong-tin">{{ $kb->quanHeVoiNguoiKy }}</span>
                                            @if ($tuoi !== null && $tuoi < 14)
                                                <span class="the-thong-tin the-thong-tin-them">Trẻ nhỏ ({{ $tuoi }} tuổi)</span>
                                            @endif
                                            @if ($kb->trangThaiDuyet === 'CHO_DUYET')
                                                <span class="nhan-trang-thai nhan-trang-thai-canh-bao">Chờ duyệt</span>
                                            @elseif ($kb->trangThaiDuyet === 'DA_DUYET')
                                                <span class="nhan-trang-thai nhan-trang-thai-thanh-cong">Đã xác nhận</span>
                                            @else
                                                <span class="nhan-trang-thai nhan-trang-thai-nguy-hiem">Đã từ chối</span>
                                            @endif
                                        </div>

                                        <div class="text-zinc-500 flex flex-wrap items-center gap-x-2.5 gap-y-1">
                                            <span>Phòng <strong class="text-zinc-900">{{ optional($phong)->soPhong ?: '-' }}</strong> ({{ $soDangO }}/{{ $sucChua }})</span>
                                            <span>·</span>
                                            <span>Người gửi:
                                                @if ($nguoiGui)
                                                    <a href="{{ route('khach-thue.chi-tiet', $nguoiGui->maKhach) }}" class="font-medium text-zinc-900 hover:underline">
                                                        {{ $nguoiGui->hoTen }}
                                                    </a>
                                                    @if (!$nguoiGui->choPhepTuKhaiBao)
                                                        <span class="nhan-trang-thai nhan-trang-thai-nguy-hiem ml-1">Đã khóa nhập</span>
                                                    @endif
                                                @else
                                                    -
                                                @endif
                                            </span>
                                            <span>·</span>
                                            <span class="tabular-nums">{{ $kb->ngayGui ? $kb->ngayGui->format('H:i d/m/Y') : '-' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-1.5 shrink-0">
                                    @if ($dangCho)
                                        <form action="{{ route('khai-bao-o-cung.duyet', $kb->maKhaiBao) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="px-3.5 h-8 inline-flex items-center rounded-lg bg-zinc-900 text-white font-medium">
                                                Xác nhận duyệt
                                            </button>
                                        </form>

                                        <button type="button" data-hanh-dong="sua-khai-bao"
                                            data-ma-khai-bao="{{ $kb->maKhaiBao }}"
                                            data-ho-ten="{{ $kb->hoTen }}"
                                            data-ngay-sinh="{{ $kb->ngaySinh ? $kb->ngaySinh->format('Y-m-d') : '' }}"
                                            data-gioi-tinh="{{ $kb->gioiTinh }}"
                                            data-so-cccd="{{ $kb->soCCCD ?: '' }}"
                                            data-so-dien-thoai="{{ $kb->soDienThoai ?: '' }}"
                                            data-quan-he="{{ $kb->quanHeVoiNguoiKy }}"
                                            data-ngay-vao="{{ $kb->ngayVaoO ? $kb->ngayVaoO->format('Y-m-d') : '' }}"
                                            data-nghe-nghiep="{{ $kb->ngheNghiep ?: '' }}"
                                            data-dia-chi="{{ $kb->diaChi ?: '' }}"
                                            data-ghi-chu="{{ $kb->ghiChu ?: '' }}"
                                            data-url-chan-dung="{{ $urlChanDung ?: '' }}"
                                            data-url-cccd-truoc="{{ $urlCccdTruoc ?: '' }}"
                                            data-url-cccd-sau="{{ $urlCccdSau ?: '' }}"
                                            class="nut-thao-tac nut-thao-tac-sua">
                                            Sửa
                                        </button>

                                        <button type="button" data-hanh-dong="tu-choi-khai-bao"
                                            data-ma-khai-bao="{{ $kb->maKhaiBao }}"
                                            data-ho-ten="{{ $kb->hoTen }}"
                                            class="nut-thao-tac nut-thao-tac-canh-bao">
                                            Từ chối
                                        </button>
                                    @endif

                                    @if ($nguoiGui)
                                        @if ($nguoiGui->choPhepTuKhaiBao)
                                            <button type="button" data-hanh-dong="khoa-nguoi-gui"
                                                data-ma-khach="{{ $nguoiGui->maKhach }}"
                                                data-ho-ten="{{ $nguoiGui->hoTen }}"
                                                class="nut-thao-tac nut-thao-tac-xoa">
                                                Khóa quyền nhập
                                            </button>
                                        @else
                                            <form action="{{ route('khach-thue.doi-quyen-khai-bao', $nguoiGui->maKhach) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="choPhepTuKhaiBao" value="1">
                                                <button type="submit" class="nut-thao-tac nut-thao-tac-chinh">
                                                    Mở khóa nhập
                                                </button>
                                            </form>
                                        @endif
                                    @endif

                                    <form action="{{ route('khai-bao-o-cung.xoa', $kb->maKhaiBao) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="nut-thao-tac nut-thao-tac-xoa">
                                            Xóa
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
                                <div class="lg:col-span-8 grid grid-cols-2 sm:grid-cols-3 gap-3">
                                    <div class="bg-zinc-50 border border-zinc-200 rounded-lg px-3 py-2">
                                        <div class="text-[10px] text-zinc-500">Giới tính / Ngày sinh</div>
                                        <div class="font-medium text-zinc-900 mt-0.5 tabular-nums">
                                            {{ $bangGioiTinh[$kb->gioiTinh] ?? 'Nam' }} · {{ $kb->ngaySinh ? $kb->ngaySinh->format('d/m/Y') : '-' }}
                                        </div>
                                    </div>
                                    <div class="bg-zinc-50 border border-zinc-200 rounded-lg px-3 py-2">
                                        <div class="text-[10px] text-zinc-500">Số CCCD</div>
                                        <div class="font-medium text-zinc-900 mt-0.5 tabular-nums">
                                            {{ $kb->soCCCD ?: 'Chưa có CCCD' }}
                                        </div>
                                    </div>
                                    <div class="bg-zinc-50 border border-zinc-200 rounded-lg px-3 py-2">
                                        <div class="text-[10px] text-zinc-500">Số điện thoại</div>
                                        <div class="font-medium text-zinc-900 mt-0.5 tabular-nums">
                                            {{ $kb->soDienThoai ?: 'Chưa có' }}
                                        </div>
                                    </div>
                                    <div class="bg-zinc-50 border border-zinc-200 rounded-lg px-3 py-2">
                                        <div class="text-[10px] text-zinc-500">Ngày vào ở</div>
                                        <div class="font-medium text-zinc-900 mt-0.5 tabular-nums">
                                            {{ $kb->ngayVaoO ? $kb->ngayVaoO->format('d/m/Y') : '-' }}
                                        </div>
                                    </div>
                                    <div class="bg-zinc-50 border border-zinc-200 rounded-lg px-3 py-2">
                                        <div class="text-[10px] text-zinc-500">Nghề nghiệp / Trường học</div>
                                        <div class="font-medium text-zinc-900 mt-0.5">{{ $kb->ngheNghiep ?: '-' }}</div>
                                    </div>
                                    <div class="bg-zinc-50 border border-zinc-200 rounded-lg px-3 py-2">
                                        <div class="text-[10px] text-zinc-500">Quê quán / Thường trú</div>
                                        <div class="font-medium text-zinc-900 mt-0.5">{{ $kb->diaChi ?: '-' }}</div>
                                    </div>
                                    @if ($kb->ghiChu)
                                        <div class="col-span-2 sm:col-span-3 bg-zinc-50 border border-zinc-200 rounded-lg px-3 py-2 text-zinc-700">
                                            <span class="text-zinc-500">Ghi chú:</span> {{ $kb->ghiChu }}
                                        </div>
                                    @endif
                                    @if ($kb->trangThaiDuyet === 'TU_CHOI' && $kb->lyDoTuChoi)
                                        <div class="col-span-2 sm:col-span-3 bg-red-50 border border-red-200 rounded-lg px-3 py-2 text-red-800">
                                            <strong>Lý do từ chối:</strong> {{ $kb->lyDoTuChoi }}
                                        </div>
                                    @endif
                                    @if ($kb->trangThaiDuyet === 'DA_DUYET' && $kb->khachDaTao)
                                        <div class="col-span-2 sm:col-span-3 bg-emerald-50 border border-emerald-200 rounded-lg px-3 py-2 text-emerald-800">
                                            Đã lưu thành hồ sơ chính thức:
                                            <a href="{{ route('khach-thue.chi-tiet', $kb->khachDaTao->maKhach) }}" class="font-semibold underline">
                                                {{ $kb->khachDaTao->hoTen }}
                                            </a>
                                            ({{ $kb->ngayDuyet ? $kb->ngayDuyet->format('H:i d/m/Y') : '' }})
                                        </div>
                                    @endif
                                </div>

                                <div class="lg:col-span-4 grid grid-cols-3 gap-2">
                                    @foreach (['Chân dung' => $urlChanDung, 'CCCD trước' => $urlCccdTruoc, 'CCCD sau' => $urlCccdSau] as $nhanAnh => $urlAnh)
                                        <div class="bg-zinc-50 border border-zinc-200 rounded-lg p-1.5 text-center">
                                            @if ($urlAnh)
                                                <img src="{{ $urlAnh }}" alt="{{ $nhanAnh }}"
                                                    data-phong-to-anh="{{ $urlAnh }}"
                                                    data-tieu-de-anh="{{ $nhanAnh }} - {{ $kb->hoTen }}"
                                                    class="h-20 w-full object-cover rounded cursor-zoom-in">
                                            @else
                                                <div class="h-20 flex items-center justify-center text-[10px] text-zinc-400">Không có</div>
                                            @endif
                                            <div class="text-[10px] text-zinc-600 mt-1">{{ $nhanAnh }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($danhSachKhaiBao->hasPages())
                    <div>
                        @include('partials.phan-trang-nhanh', ['paginator' => $danhSachKhaiBao])
                    </div>
                @endif
            @endif

            @if ($danhSachKhachBiKhoa->isNotEmpty())
                <section class="bg-white border border-zinc-200 rounded-xl p-5 shadow-xs space-y-3 text-xs">
                    <h3 class="text-sm font-semibold text-zinc-900">
                        Khách thuê đang bị khóa quyền tự khai báo ({{ $danhSachKhachBiKhoa->count() }})
                    </h3>
                    <div class="divide-y divide-zinc-100 border border-zinc-200 rounded-lg">
                        @foreach ($danhSachKhachBiKhoa as $khachKhoa)
                            <div class="px-4 py-2.5 flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <a href="{{ route('khach-thue.chi-tiet', $khachKhoa->maKhach) }}" class="font-semibold text-zinc-900 hover:underline">
                                        {{ $khachKhoa->hoTen }}
                                    </a>
                                    @if ($khachKhoa->nguoiDung)
                                        <span class="text-zinc-500">({{ $khachKhoa->nguoiDung->email }})</span>
                                    @endif
                                    @if ($khachKhoa->lyDoKhoaKhaiBao)
                                        <span class="text-red-700 ml-2">— {{ $khachKhoa->lyDoKhoaKhaiBao }}</span>
                                    @endif
                                </div>
                                <form action="{{ route('khach-thue.doi-quyen-khai-bao', $khachKhoa->maKhach) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="choPhepTuKhaiBao" value="1">
                                    <button type="submit" class="nut-thao-tac nut-thao-tac-chinh">
                                        Mở lại quyền nhập
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        </main>
    </div>

    <!-- MODAL SỬA KHAI BÁO TRƯỚC KHI DUYỆT -->
    <div id="modalSuaKhaiBao" role="dialog" aria-modal="true" class="hop-thoai-modal modal-an fixed inset-0 z-50 items-center justify-center p-4">
        <div class="chuyen-dong-modal hop-thoai-rong bg-white rounded-2xl border border-zinc-200 shadow-2xl max-w-5xl w-full max-h-[92vh] flex flex-col overflow-hidden">
            <div class="px-6 py-4 bg-zinc-50 border-b border-zinc-200 flex items-center justify-between gap-4 shrink-0">
                <h3 class="text-sm font-semibold text-zinc-900">Chỉnh sửa khai báo người ở cùng</h3>
                <button type="button" data-dong-modal class="nut-dong-modal" aria-label="Đóng hộp thoại">
                    <svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <form id="bieuMauSuaKhaiBao" action="" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 min-h-0 overflow-hidden">
                @csrf
                @method('PUT')
                <div class="px-6 py-5 overflow-y-auto flex-1 text-xs">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
                    <div class="lg:col-span-7 bg-zinc-50 border border-zinc-200 rounded-xl p-4 space-y-3">
                        <div class="font-semibold text-zinc-900">1. Thông tin cá nhân</div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div class="sm:col-span-2">
                                <label for="kbHoTenSua" class="block font-medium text-zinc-700 mb-1">Họ và tên <span class="text-red-500">*</span></label>
                                <input type="text" name="hoTen" id="kbHoTenSua" required class="w-full">
                            </div>
                            <div>
                                <label for="kbGioiTinhSua" class="block font-medium text-zinc-700 mb-1">Giới tính <span class="text-red-500">*</span></label>
                                <select name="gioiTinh" id="kbGioiTinhSua" required class="w-full">
                                    <option value="NAM">Nam</option>
                                    <option value="NU">Nữ</option>
                                    <option value="KHAC">Khác</option>
                                </select>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label for="kbNgaySinhSua" class="block font-medium text-zinc-700 mb-1">Ngày sinh <span class="text-red-500">*</span></label>
                                <input type="date" name="ngaySinh" id="kbNgaySinhSua" required class="w-full">
                            </div>
                            <div>
                                <label for="kbSdtSua" class="block font-medium text-zinc-700 mb-1">Số điện thoại</label>
                                <input type="text" name="soDienThoai" id="kbSdtSua" maxlength="15" class="w-full tabular-nums">
                            </div>
                            <div>
                                <label for="kbCccdSua" class="block font-medium text-zinc-700 mb-1">Số CCCD</label>
                                <input type="text" name="soCCCD" id="kbCccdSua" maxlength="12" placeholder="12 chữ số" class="w-full tabular-nums">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="kbQuanHeSua" class="block font-medium text-zinc-700 mb-1">Quan hệ với người ký <span class="text-red-500">*</span></label>
                                <input type="text" name="quanHeVoiNguoiKy" id="kbQuanHeSua" list="goiYQuanHeDuyet" required class="w-full">
                                <datalist id="goiYQuanHeDuyet">
                                    @foreach ($danhSachLoaiQuanHe as $loaiQh)
                                        <option value="{{ $loaiQh }}">
                                    @endforeach
                                </datalist>
                            </div>
                            <div>
                                <label for="kbNgayVaoSua" class="block font-medium text-zinc-700 mb-1">Ngày vào ở <span class="text-red-500">*</span></label>
                                <input type="date" name="ngayVaoO" id="kbNgayVaoSua" required class="w-full">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="kbNgheNghiepSua" class="block font-medium text-zinc-700 mb-1">Nghề nghiệp</label>
                                <input type="text" name="ngheNghiep" id="kbNgheNghiepSua" class="w-full">
                            </div>
                            <div>
                                <label for="kbDiaChiSua" class="block font-medium text-zinc-700 mb-1">Địa chỉ thường trú</label>
                                <input type="text" name="diaChi" id="kbDiaChiSua" class="w-full">
                            </div>
                        </div>
                        <div>
                            <label for="kbGhiChuSua" class="block font-medium text-zinc-700 mb-1">Ghi chú</label>
                            <input type="text" name="ghiChu" id="kbGhiChuSua" class="w-full">
                        </div>
                    </div>

                    <div class="lg:col-span-5 bg-zinc-50 border border-zinc-200 rounded-xl p-4 space-y-3">
                        <div class="font-semibold text-zinc-900">2. Ảnh chân dung &amp; CCCD</div>
                        <div class="luoi-anh-cot-ben">
                            @include('partials.o-tai-anh-ho-so', [
                                'tenTruong' => 'anhChanDung',
                                'idGoc' => 'kbAnhChanDungSua',
                                'nhan' => 'Ảnh chân dung',
                                'choPhepXoa' => true,
                            ])
                            @include('partials.o-tai-anh-ho-so', [
                                'tenTruong' => 'anhCCCDMatTruoc',
                                'idGoc' => 'kbAnhCccdTruocSua',
                                'nhan' => 'CCCD mặt trước',
                                'choPhepXoa' => true,
                            ])
                            @include('partials.o-tai-anh-ho-so', [
                                'tenTruong' => 'anhCCCDMatSau',
                                'idGoc' => 'kbAnhCccdSauSua',
                                'nhan' => 'CCCD mặt sau',
                                'choPhepXoa' => true,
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
                        Lưu chỉnh sửa
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL TỪ CHỐI KHAI BÁO -->
    <div id="modalTuChoiKhaiBao" role="dialog" aria-modal="true" class="hop-thoai-modal modal-an fixed inset-0 z-50 items-center justify-center p-4">
        <div class="chuyen-dong-modal bg-white rounded-xl border border-zinc-200 shadow-xl max-w-md w-full p-6">
            <div class="flex items-center justify-between gap-4 pb-3 border-b border-zinc-100 mb-4">
                <h3 class="text-sm font-semibold text-zinc-900">Từ chối yêu cầu khai báo</h3>
                <button type="button" data-dong-modal class="nut-dong-modal" aria-label="Đóng hộp thoại">
                    <svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <form id="bieuMauTuChoiKhaiBao" action="" method="POST" class="space-y-4 text-xs">
                @csrf
                @method('PATCH')
                <p class="text-zinc-600 leading-relaxed">
                    Từ chối khai báo người ở cùng <strong id="tenKhaiBaoTuChoi" class="text-zinc-900"></strong>?
                </p>
                <div>
                    <label for="lyDoTuChoiInput" class="block font-medium text-zinc-700 mb-1">Lý do từ chối</label>
                    <input type="text" name="lyDoTuChoi" id="lyDoTuChoiInput" maxlength="255"
                        placeholder="Ví dụ: Ảnh CCCD bị mờ, sai ngày sinh..."
                        class="w-full">
                </div>
                <div class="flex items-center justify-end gap-2 pt-3 border-t border-zinc-100">
                    <button type="button" data-dong-modal class="rounded-lg border border-zinc-300 bg-white text-zinc-700 font-medium">
                        Hủy
                    </button>
                    <button type="submit" class="nut-xac-nhan-tu-choi rounded-lg font-medium">
                        Xác nhận từ chối
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL KHÓA QUYỀN KHAI BÁO CỦA KHÁCH GỬI -->
    <div id="modalKhoaQuyenGui" role="dialog" aria-modal="true" class="hop-thoai-modal modal-an fixed inset-0 z-50 items-center justify-center p-4">
        <div class="chuyen-dong-modal bg-white rounded-xl border border-zinc-200 shadow-xl max-w-md w-full p-6">
            <div class="flex items-center justify-between gap-4 pb-3 border-b border-zinc-100 mb-4">
                <h3 class="text-sm font-semibold text-zinc-900">Khóa quyền tự khai báo</h3>
                <button type="button" data-dong-modal class="nut-dong-modal" aria-label="Đóng hộp thoại">
                    <svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <form id="bieuMauKhoaQuyenGui" action="" method="POST" class="space-y-4 text-xs">
                @csrf
                @method('PATCH')
                <input type="hidden" name="choPhepTuKhaiBao" value="0">
                <p class="text-zinc-600 leading-relaxed">
                    Khóa quyền tự khai báo người ở cùng của tài khoản <strong id="tenNguoiGuiBiKhoa" class="text-zinc-900"></strong>?
                </p>
                <div>
                    <label for="lyDoKhoaNguoiGui" class="block font-medium text-zinc-700 mb-1">Lý do khóa</label>
                    <input type="text" name="lyDoKhoaKhaiBao" id="lyDoKhoaNguoiGui" maxlength="255"
                        placeholder="Ví dụ: Khai báo sai thông tin nhiều lần..."
                        class="w-full">
                </div>
                <div class="flex items-center justify-end gap-2 pt-3 border-t border-zinc-100">
                    <button type="button" data-dong-modal class="rounded-lg border border-zinc-300 bg-white text-zinc-700 font-medium">
                        Hủy
                    </button>
                    <button type="submit" class="rounded-lg bg-red-600 text-white font-medium">
                        Khóa quyền nhập
                    </button>
                </div>
            </form>
        </div>
    </div>

    @include('partials.modal-phong-to-anh')
</body>
</html>
