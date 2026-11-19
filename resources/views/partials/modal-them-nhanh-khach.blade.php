<!-- MODAL PHỤ: THÊM NHANH KHÁCH THUÊ (TÁI SỬ DỤNG) -->
<div id="modalThemNhanhKhach" class="hop-thoai-modal-phu modal-an fixed inset-0 z-[60] bg-zinc-900/60 backdrop-blur-xs items-center justify-center p-4">
    <div class="chuyen-dong-modal khung-bieu-mau-dep bg-white rounded-2xl border border-zinc-200 shadow-2xl max-w-xl w-full max-h-[92vh] flex flex-col overflow-hidden">
        <!-- Đầu hộp thoại -->
        <div class="px-6 py-4 bg-zinc-50 border-b border-zinc-200 flex items-center justify-between gap-4 shrink-0">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-zinc-900 text-white flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <h3 class="text-sm font-semibold text-zinc-900 leading-tight">Thêm nhanh hồ sơ khách thuê mới</h3>
                    <p class="text-[11px] text-zinc-500 mt-0.5 truncate">Hồ sơ sau khi lưu sẽ tự động được chọn để xếp vào phòng ngay</p>
                </div>
            </div>
            <button type="button" data-dong-modal-phu title="Đóng hộp thoại"
                class="w-8 h-8 rounded-lg text-zinc-400 hover:text-zinc-700 hover:bg-zinc-200/60 flex items-center justify-center transition-colors shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <form id="bieuMauThemNhanhKhach"
            data-url-tao="{{ route('khach-thue.tao-moi') }}"
            data-url-danh-sach="{{ route('khach-thue.danh-sach-chon') }}"
            class="flex flex-col flex-1 min-h-0 overflow-hidden">
            <input type="hidden" name="batBuocDinhDanh" id="batBuocDinhDanhNhanh" value="0">
            <div class="px-6 py-5 overflow-y-auto flex-1 space-y-4 text-xs">
                <div id="loiThemNhanhKhach" class="hidden p-3 rounded-xl border border-red-200 bg-red-50 text-red-700 text-xs space-y-1"></div>

                <!-- Khối 1: Thông tin định danh cơ bản -->
                <div class="bg-zinc-50 rounded-xl border border-zinc-200 p-4 space-y-3">
                    <div class="font-semibold text-zinc-900">Thông tin định danh cơ bản</div>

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
                    </div>
                </div>

                <!-- Khối 2: Thông tin liên hệ & bổ sung -->
                <div class="bg-zinc-50 rounded-xl border border-zinc-200 p-4 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-zinc-900">Thông tin liên hệ &amp; bổ sung</span>
                        <span id="nhanTrangThaiDinhDanhNhanh" class="text-[11px] text-zinc-500">Không bắt buộc</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="soDienThoaiNhanh" class="block font-medium text-zinc-700 mb-1">
                                Số điện thoại <span class="dau-bat-buoc-dinh-danh hidden text-red-500">*</span>
                            </label>
                            <input type="text" name="soDienThoai" id="soDienThoaiNhanh" maxlength="15" placeholder="0901234567"
                                class="w-full px-3 py-2 bg-white border border-zinc-200 rounded-lg text-zinc-900 tabular-nums">
                        </div>

                        <div>
                            <label for="soCCCDNhanh" class="block font-medium text-zinc-700 mb-1">
                                Số CCCD (12 số) <span class="dau-bat-buoc-dinh-danh hidden text-red-500">*</span>
                            </label>
                            <input type="text" name="soCCCD" id="soCCCDNhanh" maxlength="12" placeholder="079012345678"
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
                            <input type="text" name="ngheNghiep" id="ngheNghiepNhanh" placeholder="Ví dụ: Sinh viên, Nhân viên văn phòng"
                                class="w-full px-3 py-2 bg-white border border-zinc-200 rounded-lg text-zinc-900">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chân hộp thoại cố định -->
            <div class="px-6 py-3.5 bg-zinc-50 border-t border-zinc-200 flex items-center justify-between gap-3 shrink-0">
                <span class="text-[11px] text-zinc-500">Các trường có dấu <span class="text-red-500">*</span> là bắt buộc</span>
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

