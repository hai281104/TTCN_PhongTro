@php
    $dsLoaiQuanHeMacDinh = isset($danhSachLoaiQuanHe)
        ? $danhSachLoaiQuanHe
        : \App\Models\MoiQuanHeKhach::DANH_SACH_LOAI_QUAN_HE;
@endphp
<!-- MODAL PHỤ: THÊM NHANH KHÁCH THUÊ (TÁI SỬ DỤNG) -->
<div id="modalThemNhanhKhach" role="dialog" aria-modal="true" class="hop-thoai-modal-phu modal-an fixed inset-0 z-[60] bg-zinc-900/60 backdrop-blur-xs items-center justify-center p-4">
    <div class="chuyen-dong-modal hop-thoai-rong khung-bieu-mau-dep bg-white rounded-2xl border border-zinc-200 shadow-2xl max-w-5xl w-full max-h-[92vh] flex flex-col overflow-hidden">
        <!-- Đầu hộp thoại -->
        <div class="px-6 py-4 bg-zinc-50 border-b border-zinc-200 flex items-center justify-between gap-4 shrink-0">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-zinc-900 text-white flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <h3 class="text-sm font-semibold text-zinc-900 leading-tight">Thêm nhanh hồ sơ khách thuê</h3>
                </div>
            </div>
            <button type="button" data-dong-modal-phu class="nut-dong-modal" aria-label="Đóng hộp thoại">
                <svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <form id="bieuMauThemNhanhKhach"
            enctype="multipart/form-data"
            data-url-tao="{{ route('khach-thue.tao-moi') }}"
            data-url-danh-sach="{{ route('khach-thue.danh-sach-chon') }}"
            class="flex flex-col flex-1 min-h-0 overflow-hidden">
            <input type="hidden" name="batBuocDinhDanh" id="batBuocDinhDanhNhanh" value="0">
            <div class="px-6 py-5 overflow-y-auto flex-1 space-y-4 text-xs">
                <div id="loiThemNhanhKhach" class="hidden p-3 rounded-xl border border-red-200 bg-red-50 text-red-700 text-xs space-y-1"></div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-start">
                <div class="lg:col-span-7 space-y-3.5">
                <!-- Khối 1: Thông tin định danh cơ bản -->
                <div class="bg-zinc-50 rounded-xl border border-zinc-200 p-4 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-zinc-900">1. Thông tin cơ bản</span>
                        <span id="nhanTrangThaiDinhDanhNhanh" class="the-thong-tin the-thong-tin-them">Không bắt buộc</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="sm:col-span-2">
                            <label for="hoTenNhanh" class="block font-medium text-zinc-700 mb-1">
                                Họ và tên <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="hoTen" id="hoTenNhanh" required placeholder="Ví dụ: Nguyễn Minh Trí"
                                class="w-full px-3 py-2 bg-white border border-zinc-200 rounded-lg text-zinc-900">
                        </div>

                        <div>
                            <label for="gioiTinhNhanh" class="block font-medium text-zinc-700 mb-1">
                                Giới tính <span class="text-red-500">*</span>
                            </label>
                            <select name="gioiTinh" id="gioiTinhNhanh" required
                                class="w-full px-3 py-2 bg-white border border-zinc-200 rounded-lg text-zinc-900">
                                <option value="NAM">Nam</option>
                                <option value="NU">Nữ</option>
                                <option value="KHAC">Khác</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label for="ngaySinhNhanh" class="block font-medium text-zinc-700 mb-1">
                                Ngày sinh <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="ngaySinh" id="ngaySinhNhanh" required
                                class="w-full px-3 py-2 bg-white border border-zinc-200 rounded-lg text-zinc-900">
                        </div>

                        <div>
                            <label for="soDienThoaiNhanh" class="block font-medium text-zinc-700 mb-1">
                                Số điện thoại <span class="dau-bat-buoc-dinh-danh hidden text-red-500">*</span>
                            </label>
                            <input type="text" name="soDienThoai" id="soDienThoaiNhanh" maxlength="15" placeholder="Tùy chọn"
                                class="w-full px-3 py-2 bg-white border border-zinc-200 rounded-lg text-zinc-900 tabular-nums">
                        </div>

                        <div>
                            <label for="soCCCDNhanh" class="block font-medium text-zinc-700 mb-1">
                                Số CCCD (12 số) <span class="dau-bat-buoc-dinh-danh hidden text-red-500">*</span>
                            </label>
                            <input type="text" name="soCCCD" id="soCCCDNhanh" maxlength="12" placeholder="Để trống nếu chưa có"
                                class="w-full px-3 py-2 bg-white border border-zinc-200 rounded-lg text-zinc-900 tabular-nums">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="diaChiNhanh" class="block font-medium text-zinc-700 mb-1">Quê quán / Địa chỉ thường trú</label>
                            <input type="text" name="diaChi" id="diaChiNhanh" placeholder="Ví dụ: Quận 7, TP. Hồ Chí Minh"
                                class="w-full px-3 py-2 bg-white border border-zinc-200 rounded-lg text-zinc-900">
                        </div>

                        <div>
                            <label for="ngheNghiepNhanh" class="block font-medium text-zinc-700 mb-1">Nghề nghiệp / Đơn vị</label>
                            <input type="text" name="ngheNghiep" id="ngheNghiepNhanh" placeholder="Ví dụ: Học sinh, Sinh viên..."
                                class="w-full px-3 py-2 bg-white border border-zinc-200 rounded-lg text-zinc-900">
                        </div>
                    </div>
                </div>

                <!-- Khối 2: Liên kết mối quan hệ -->
                <div class="bg-zinc-50 rounded-xl border border-zinc-200 p-4 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-zinc-900">2. Mối quan hệ với khách trong hệ thống</span>
                        <span class="text-[11px] text-zinc-500">Tùy chọn</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-start">
                        <div class="sm:col-span-2 relative" id="boTimKhachLienKetNhanh" data-bo-tim-khach-don data-chi-chua-dang-o="0" data-tai-khi-mo="1">
                            <label class="block font-medium text-zinc-700 mb-1">Liên kết với khách</label>
                            <input type="hidden" name="maKhachLienKet" id="maKhachLienKetNhanh" data-gia-tri-ma-khach value="">
                            <input type="text" data-o-go-tim-khach placeholder="Gõ tên, SĐT hoặc CCCD (để trống nếu chưa có)..."
                                class="w-full px-3 py-2 bg-white border border-zinc-200 rounded-lg text-zinc-900">
                            <div data-the-da-chon class="hidden items-center justify-between gap-2">
                                <span data-nhan-da-chon class="text-xs font-medium text-zinc-900 truncate"></span>
                                <button type="button" data-bo-chon-khach class="nut-bo-chon-khach" aria-label="Bỏ chọn khách">
                                    <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                            <div data-ket-qua-tim-khach class="hidden absolute left-0 right-0 z-50 mt-1 bg-white border border-zinc-200 rounded-xl shadow-lg max-h-44 overflow-y-auto"></div>
                        </div>

                        <div>
                            <label for="loaiQuanHeNhanh" class="block font-medium text-zinc-700 mb-1">Người mới là</label>
                            <select name="loaiQuanHe" id="loaiQuanHeNhanh"
                                class="w-full px-3 py-2 bg-white border border-zinc-200 rounded-lg text-zinc-900">
                                <option value="">-- Chọn quan hệ --</option>
                                @foreach ($dsLoaiQuanHeMacDinh as $loaiQh)
                                    <option value="{{ $loaiQh }}">{{ $loaiQh }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                </div>

                <!-- Khối 3: Ảnh chân dung & CCCD (tùy chọn) -->
                <div class="lg:col-span-5 bg-zinc-50 rounded-xl border border-zinc-200 p-4 space-y-3">
                    <div class="font-semibold text-zinc-900">3. Ảnh chân dung &amp; CCCD</div>

                    <div class="luoi-anh-cot-ben">
                        @include('partials.o-tai-anh-ho-so', [
                            'tenTruong' => 'anhChanDung',
                            'idGoc' => 'anhChanDungNhanh',
                            'nhan' => 'Ảnh chân dung',
                            'nhanNutChup' => 'Chụp mặt',
                            'cheDoCamera' => 'user',
                        ])
                        @include('partials.o-tai-anh-ho-so', [
                            'tenTruong' => 'anhCCCDMatTruoc',
                            'idGoc' => 'anhCCCDTruocNhanh',
                            'nhan' => 'CCCD mặt trước',
                            'nhanNutChup' => 'Chụp',
                            'cheDoCamera' => 'environment',
                        ])
                        @include('partials.o-tai-anh-ho-so', [
                            'tenTruong' => 'anhCCCDMatSau',
                            'idGoc' => 'anhCCCDSauNhanh',
                            'nhan' => 'CCCD mặt sau',
                            'nhanNutChup' => 'Chụp',
                            'cheDoCamera' => 'environment',
                        ])
                    </div>
                </div>
                </div>
            </div>

            <!-- Chân hộp thoại cố định -->
            <div class="px-6 py-3.5 bg-zinc-50 border-t border-zinc-200 flex items-center justify-end gap-3 shrink-0">
                <div class="flex items-center gap-2">
                    <button type="button" data-dong-modal-phu
                        class="px-4 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-50 transition-colors">
                        Hủy
                    </button>
                    <button type="submit" id="nutLuuThemNhanhKhach"
                        class="px-4 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors">
                        Lưu khách thuê
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
