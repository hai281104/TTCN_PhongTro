@php
    $soNguoiHienTai = $hopDong->cuTruHienTai ? $hopDong->cuTruHienTai->count() : 0;
    $soNguoiToiDa = optional($hopDong->phongTro)->soNguoiToiDa ?? 1;
    $soChoConTrong = max(0, $soNguoiToiDa - $soNguoiHienTai);
    $lichSuDaRoiDi = $hopDong->lichSuCuTru
        ? $hopDong->lichSuCuTru->filter(fn ($ct) => $ct->ngayRoiDi !== null)->values()
        : collect();
    $soPhongHienTai = optional($hopDong->phongTro)->soPhong ?? '';
@endphp

<!-- Quản lý người ở cùng & lịch sử cư trú -->
<section id="khungQuanLyNguoiOCungHopDong" class="bg-white border border-zinc-200 rounded-xl p-6 shadow-xs space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-zinc-100">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <h3 class="text-sm font-semibold text-zinc-900 uppercase tracking-wider">
                    Người đang cư trú trong phòng ({{ $soNguoiHienTai }} người)
                </h3>
                @if ($hopDong->dangHieuLuc())
                    @if ($soChoConTrong > 0)
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200 tabular-nums">
                            Còn trống {{ $soChoConTrong }}/{{ $soNguoiToiDa }} chỗ
                        </span>
                    @else
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-amber-50 text-amber-700 border border-amber-200 tabular-nums">
                            Đã đủ {{ $soNguoiHienTai }}/{{ $soNguoiToiDa }} người
                        </span>
                    @endif
                @endif
            </div>
            <p class="text-xs text-zinc-500 mt-1">
                Quy mô hiện tại: <strong class="text-zinc-900 tabular-nums">{{ $soNguoiHienTai }} / {{ $soNguoiToiDa }} người</strong>.
                Chủ trọ có thể thêm nhiều người ở cùng hoặc gỡ người chuyển đi bất kỳ thời điểm nào; mọi lượt rời đi đều được lưu lịch sử.
            </p>
        </div>

        <a href="{{ route('khach-o-cung.danh-sach', ['maHopDong' => $hopDong->maHopDong]) }}"
            class="text-xs font-medium text-sky-700 hover:underline shrink-0">
            Mở tại mục Khách ở cùng
        </a>
    </div>

    @if ($hopDong->khaiBaoChoDuyet && $hopDong->khaiBaoChoDuyet->isNotEmpty())
        <div class="thong-bao-cho-duyet px-4 py-2.5 rounded-lg border border-amber-200 bg-amber-50/70 flex flex-wrap items-center justify-between gap-2 text-xs text-amber-950">
            <span>
                Phòng đang có <strong class="tabular-nums">{{ $hopDong->khaiBaoChoDuyet->count() }}</strong> khai báo người ở cùng do khách thuê gửi chờ chủ trọ xác nhận.
            </span>
            <a href="{{ route('khai-bao-o-cung.danh-sach', ['maHopDong' => $hopDong->maHopDong]) }}"
                class="nut-thao-tac nut-thao-tac-chinh">
                Xác nhận / Kiểm duyệt
            </a>
        </div>
    @endif

    <!-- Danh sách đang cư trú -->
    @if ($hopDong->cuTruHienTai && $hopDong->cuTruHienTai->isNotEmpty())
        <div class="overflow-x-auto rounded-lg border border-zinc-200">
            <table class="min-w-full divide-y divide-zinc-200 text-xs">
                <thead class="bg-zinc-50 text-zinc-600 font-medium text-left">
                    <tr>
                        <th class="px-4 py-2.5">Họ và tên</th>
                        <th class="px-4 py-2.5">CCCD &amp; SĐT</th>
                        <th class="px-4 py-2.5">Quan hệ với người ký</th>
                        <th class="px-4 py-2.5">Ngày bắt đầu ở</th>
                        @if ($hopDong->dangHieuLuc())
                            <th class="px-4 py-2.5 text-right">Thao tác</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 bg-white">
                    @foreach ($hopDong->cuTruHienTai as $ct)
                        @php
                            $kCt = $ct->khachThue;
                            $laDaiDien = (int) $ct->maKhach === (int) $hopDong->maKhach;
                            $avtHd = $kCt ? $kCt->layUrlAnh('chan-dung') : null;
                            $cccdHd = $kCt ? ($kCt->layUrlAnh('cccd-mat-truoc') ?: $kCt->layUrlAnh('cccd-mat-sau')) : null;
                            $ngayVaoIso = $ct->ngayVaoO ? \Carbon\Carbon::parse($ct->ngayVaoO)->format('Y-m-d') : date('Y-m-d');
                            $ngayVaoVn = $ct->ngayVaoO ? \Carbon\Carbon::parse($ct->ngayVaoO)->format('d/m/Y') : '-';
                            $quanHeHienThi = $ct->quanHeVoiNguoiKy ?: ($ct->ghiChu ?: 'Bạn cùng phòng');
                        @endphp
                        <tr class="hover:bg-zinc-50">
                            <td class="px-4 py-2.5 font-semibold text-zinc-900">
                                <div class="flex items-center gap-2 flex-wrap">
                                    @if ($avtHd)
                                        <img src="{{ $avtHd }}" alt="{{ $ct->tenHienThi }}"
                                            data-phong-to-anh="{{ $avtHd }}"
                                            data-tieu-de-anh="Ảnh chân dung - {{ $ct->tenHienThi }}"
                                            class="w-7 h-7 rounded-full object-cover border border-zinc-200 cursor-zoom-in shrink-0">
                                    @endif
                                    @if ($kCt)
                                        <a href="{{ route('khach-thue.chi-tiet', $ct->maKhach) }}" class="hover:text-sky-700 hover:underline">
                                            {{ $ct->tenHienThi }}
                                        </a>
                                    @else
                                        <span>{{ $ct->tenHienThi }}</span>
                                    @endif
                                    @if ($laDaiDien)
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
                            <td class="px-4 py-2.5 text-zinc-700">
                                <span>{{ $quanHeHienThi }}</span>
                                @if ($ct->ghiChu && $ct->ghiChu !== $ct->quanHeVoiNguoiKy)
                                    <div class="text-[11px] text-zinc-500 mt-0.5">{{ $ct->ghiChu }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-2.5 text-zinc-600 tabular-nums">{{ $ngayVaoVn }}</td>
                            @if ($hopDong->dangHieuLuc())
                                <td class="px-4 py-2.5 text-right whitespace-nowrap">
                                    @if (!$laDaiDien)
                                        <div class="nhom-thao-tac justify-end">
                                            <button type="button"
                                                data-hanh-dong="mo-modal-sua-o-cung-hd"
                                                data-url-sua="{{ route('khach-o-cung.cap-nhat', $ct->maCuTru) }}"
                                                data-ho-ten="{{ $ct->tenHienThi }}"
                                                data-quan-he="{{ $quanHeHienThi }}"
                                                data-ngay-vao="{{ $ngayVaoIso }}"
                                                data-ghi-chu="{{ $ct->ghiChu ?: '' }}"
                                                class="nut-thao-tac nut-thao-tac-sua"
                                                title="Chỉnh sửa quan hệ / ngày vào ở">
                                                Sửa
                                            </button>
                                            <button type="button"
                                                data-hanh-dong="mo-modal-roi-phong-hd"
                                                data-url-roi-phong="{{ route('khach-o-cung.roi-phong', $ct->maCuTru) }}"
                                                data-ho-ten="{{ $ct->tenHienThi }}"
                                                data-so-phong="{{ $soPhongHienTai }}"
                                                data-ngay-vao="{{ $ngayVaoIso }}"
                                                data-ngay-vao-hien-thi="{{ $ngayVaoVn }}"
                                                data-quan-he="{{ $quanHeHienThi }}"
                                                class="nut-thao-tac nut-thao-tac-xoa"
                                                title="Gỡ người ở cùng khi chuyển đi (lưu lịch sử)">
                                                Gỡ / Rời đi
                                            </button>
                                        </div>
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
            Chưa có người nào được ghi nhận đang cư trú trong hợp đồng này.
        </div>
    @endif

    <!-- Form thêm người ở cùng -->
    @if ($hopDong->dangHieuLuc())
        @if ($hopDong->conChoTrong())
            <form id="formThemNguoiOCungHD"
                action="{{ route('hop-dong.nguoi-o-cung.them-nhieu', $hopDong->maHopDong) }}"
                method="POST"
                data-so-cho-con-trong="{{ $soChoConTrong }}"
                data-ma-hop-dong="{{ $hopDong->maHopDong }}"
                class="p-4 bg-zinc-50 rounded-xl border border-zinc-200 space-y-4 text-xs">
                @csrf
                <input type="hidden" name="maHopDong" value="{{ $hopDong->maHopDong }}">

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <div class="font-semibold text-zinc-900">
                            Thêm người ở cùng vào Phòng {{ $soPhongHienTai }}
                        </div>
                        <div class="text-[11px] text-zinc-500 mt-0.5">
                            @if ($soChoConTrong > 1)
                                Có thể chọn từng người và bấm <strong>"+ Thêm vào danh sách chọn"</strong> để thêm cùng lúc tối đa {{ $soChoConTrong }} người, hoặc lưu trực tiếp 1 người.
                            @else
                                Phòng còn trống 1 chỗ; chọn khách thuê và bấm lưu để thêm vào phòng.
                            @endif
                        </div>
                    </div>
                    <span id="nhanChoTrongFormOCungHD" class="inline-flex items-center px-2.5 py-1 rounded-full bg-white border border-zinc-200 text-[11px] font-medium text-zinc-700 tabular-nums shrink-0">
                        Còn chọn được: {{ $soChoConTrong }} người
                    </span>
                </div>

                <div id="loiChonNguoiOCungHD" class="hidden p-2.5 rounded-lg border border-red-200 bg-red-50 text-red-700 text-[11px]"></div>

                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-start">
                    <div class="md:col-span-5 space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <label for="maKhachOCungCT" class="block font-medium text-zinc-700">
                                Chọn khách ở cùng (quan hệ với {{ optional($hopDong->khachThue)->hoTen }})
                            </label>
                            <button type="button" id="nutBatTimNguoiNgoaiCT"
                                class="text-[11px] font-medium text-sky-700 hover:underline shrink-0">
                                Tìm người ngoài
                            </button>
                        </div>

                        <div class="flex items-center gap-2">
                            <select name="maKhach" id="maKhachOCungCT"
                                class="flex-1 min-w-0 px-3 py-2 bg-white border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                                <option value="">
                                    {{ $danhSachKhachLienKet->isNotEmpty() ? '-- Chọn người có quan hệ (' . $danhSachKhachLienKet->count() . ') --' : '-- Chọn người liên kết hoặc bấm Tìm người ngoài --' }}
                                </option>
                                @foreach ($danhSachKhachLienKet as $k)
                                    @php
                                        $coSdt = trim((string) $k->soDienThoai) !== '';
                                        $coCccd = trim((string) $k->soCCCD) !== '';
                                        $quanHeSan = $banDoQuanHe[$k->maKhach] ?? '';
                                    @endphp
                                    <option value="{{ $k->maKhach }}"
                                        data-ho-ten="{{ $k->hoTen }}"
                                        data-sdt="{{ $k->soDienThoai ?: '' }}"
                                        data-cccd="{{ $k->soCCCD ?: '' }}"
                                        data-quan-he="{{ $quanHeSan }}">
                                        {{ $k->hoTen }}{{ $quanHeSan ? ' — ' . $quanHeSan : '' }}{{ $coSdt ? ' (' . $k->soDienThoai . ')' : '' }}{{ !$coCccd ? ' [Chưa có CCCD]' : '' }}
                                    </option>
                                @endforeach
                            </select>

                            <button type="button"
                                data-mo-them-nhanh-khach="maKhachOCungCT"
                                data-bat-buoc-dinh-danh="0"
                                data-ma-khach-lien-ket="{{ $hopDong->maKhach }}"
                                data-ten-khach-lien-ket="{{ optional($hopDong->khachThue)->hoTen }}"
                                title="Tạo hồ sơ khách thuê mới (không bắt buộc CCCD)"
                                class="px-3 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-800 font-medium hover:bg-zinc-100 shrink-0 transition-colors whitespace-nowrap">
                                + Khách mới
                            </button>
                        </div>

                        <div id="khungTimNguoiNgoaiCT" class="hidden relative"
                            data-chi-chua-dang-o="1"
                            data-ma-hop-dong="{{ $hopDong->maHopDong }}"
                            data-pham-vi="nguoi_ngoai"
                            data-tai-khi-mo="1">
                            <input type="text" data-o-go-tim-khach placeholder="Gõ tên, SĐT hoặc CCCD để tìm khách chưa ở phòng..."
                                class="w-full px-3 py-1.5 bg-white border border-sky-300 rounded-lg text-xs text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                            <div data-ket-qua-tim-khach class="hidden absolute left-0 right-0 z-40 mt-1 bg-white border border-zinc-200 rounded-xl shadow-lg max-h-48 overflow-y-auto"></div>
                        </div>

                        <div data-thong-bao-them-nhanh="maKhachOCungCT" class="hidden text-[11px] font-medium text-emerald-700"></div>
                    </div>

                    <div class="md:col-span-2">
                        <label for="ngayVaoOCungCT" class="block font-medium text-zinc-700 mb-1.5">Ngày bắt đầu ở</label>
                        <input type="date" name="ngayVaoO" id="ngayVaoOCungCT" value="{{ date('Y-m-d') }}"
                            class="w-full px-3 py-2 bg-white border border-zinc-300 rounded-lg text-zinc-900 tabular-nums focus:outline-none focus:ring-1 focus:ring-zinc-900">
                    </div>

                    <div class="md:col-span-3 space-y-1.5">
                        <label for="quanHeOCungCT" class="block font-medium text-zinc-700">Quan hệ với người ký</label>
                        <input type="text" name="quanHeVoiNguoiKy" id="quanHeOCungCT" placeholder="Bạn cùng phòng, Vợ/Chồng..."
                            class="w-full px-3 py-2 bg-white border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                        <div class="flex flex-wrap gap-1">
                            <button type="button" data-goi-y-quan-he-hd="Bạn cùng phòng" class="chip-quan-he-nho">Bạn cùng phòng</button>
                            <button type="button" data-goi-y-quan-he-hd="Vợ/Chồng" class="chip-quan-he-nho">Vợ/Chồng</button>
                            <button type="button" data-goi-y-quan-he-hd="Anh/Chị/Em" class="chip-quan-he-nho">Anh/Chị/Em</button>
                            <button type="button" data-goi-y-quan-he-hd="Con" class="chip-quan-he-nho">Con</button>
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <label for="ghiChuOCungCT" class="block font-medium text-zinc-700 mb-1.5">Ghi chú</label>
                        <input type="text" name="ghiChu" id="ghiChuOCungCT" maxlength="255" placeholder="Tùy chọn..."
                            class="w-full px-3 py-2 bg-white border border-zinc-300 rounded-lg text-zinc-900 focus:outline-none focus:ring-1 focus:ring-zinc-900">
                    </div>
                </div>

                <!-- Danh sách chọn tạm khi thêm nhiều người -->
                <div id="khungHangChoOCungHD" class="hidden rounded-lg border border-zinc-200 bg-white overflow-hidden">
                    <div class="px-3.5 py-2 bg-zinc-100/80 border-b border-zinc-200 flex items-center justify-between text-[11px]">
                        <span class="font-semibold text-zinc-800">
                            Danh sách người ở cùng chờ lưu (<span id="demHangChoOCungHD">0</span>)
                        </span>
                        <button type="button" id="nutXoaTatCaHangChoOCungHD" class="text-red-600 hover:underline font-medium">
                            Xóa danh sách chờ
                        </button>
                    </div>
                    <div id="danhSachHangChoOCungHD" class="divide-y divide-zinc-100"></div>
                </div>

                <div class="flex flex-wrap items-center justify-end gap-2 pt-2 border-t border-zinc-200/80">
                    @if ($soChoConTrong > 1)
                        <button type="button" id="nutThemVaoHangChoOCungHD"
                            class="px-3.5 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-800 text-xs font-medium hover:bg-zinc-100 transition-colors">
                            + Thêm vào danh sách chọn
                        </button>
                    @endif
                    <button type="submit" id="nutLuuNguoiOCungHD"
                        class="px-4 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition-colors shadow-xs">
                        Lưu người ở cùng vào phòng
                    </button>
                </div>
            </form>
        @else
            <div class="p-3 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 text-xs">
                Phòng đã đạt sức chứa tối đa ({{ $soNguoiToiDa }} người), không thể thêm thêm người ở cùng. Hãy gỡ người chuyển đi (nếu có) để giải phóng chỗ trống.
            </div>
        @endif
    @endif

    <!-- Lịch sử người đã rời đi -->
    <div id="khungLichSuRoiDiHopDong" class="pt-4 border-t border-zinc-100 space-y-2.5">
        <div class="flex items-center justify-between gap-2">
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
                            <th class="px-4 py-2.5">Thời gian ở</th>
                            <th class="px-4 py-2.5 text-center">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 bg-white">
                        @foreach ($lichSuDaRoiDi as $ct)
                            @php
                                $ngayBd = $ct->ngayVaoO ? \Carbon\Carbon::parse($ct->ngayVaoO)->startOfDay() : null;
                                $ngayKt = $ct->ngayRoiDi ? \Carbon\Carbon::parse($ct->ngayRoiDi)->startOfDay() : null;
                                $soNgayO = ($ngayBd && $ngayKt && $ngayKt->gte($ngayBd)) ? ($ngayBd->diffInDays($ngayKt) + 1) : 1;
                                if ($soNgayO >= 30) {
                                    $soThangO = intdiv($soNgayO, 30);
                                    $ngayLeO = $soNgayO % 30;
                                    $thoiLuongHienThi = $ngayLeO > 0 ? "{$soThangO} tháng {$ngayLeO} ngày" : "{$soThangO} tháng";
                                } else {
                                    $thoiLuongHienThi = "{$soNgayO} ngày";
                                }
                            @endphp
                            <tr class="hover:bg-zinc-50">
                                <td class="px-4 py-2.5 font-semibold text-zinc-900">
                                    @if ($ct->khachThue)
                                        <a href="{{ route('lich-su-luu-tru.chi-tiet', $ct->maKhach) }}" class="hover:text-sky-700 hover:underline" title="Xem toàn bộ lịch sử lưu trú của {{ $ct->tenHienThi }}">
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
                                <td class="px-4 py-2.5 text-zinc-600 tabular-nums">{{ $ngayBd ? $ngayBd->format('d/m/Y') : '-' }}</td>
                                <td class="px-4 py-2.5 text-zinc-600 tabular-nums">{{ $ngayKt ? $ngayKt->format('d/m/Y') : '-' }}</td>
                                <td class="px-4 py-2.5 text-zinc-700 font-medium tabular-nums">{{ $thoiLuongHienThi }}</td>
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
</section>

@if ($hopDong->dangHieuLuc())
    <!-- Modal sửa người ở cùng -->
    <div id="modalSuaNguoiOCungHD" role="dialog" aria-modal="true" class="hop-thoai-modal modal-an fixed inset-0 z-50 bg-zinc-900/50 backdrop-blur-xs items-center justify-center p-4">
        <div class="chuyen-dong-modal bg-white rounded-xl border border-zinc-200 shadow-xl max-w-md w-full p-6">
            <div class="flex items-center justify-between pb-3 border-b border-zinc-100 mb-4">
                <h3 class="text-sm font-semibold text-zinc-900">Cập Nhật Thông Tin Người Ở Cùng</h3>
                <button type="button" data-dong-modal class="nut-dong-modal" aria-label="Đóng hộp thoại">
                    <svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="bieuMauSuaOCungHD" action="" method="POST" class="space-y-4 text-xs">
                @csrf
                @method('PUT')

                <div>
                    <label for="hoTenOCungSuaHD" class="block font-medium text-zinc-700 mb-1">Họ và tên</label>
                    <input type="text" id="hoTenOCungSuaHD" readonly
                        class="w-full px-3 py-2 bg-zinc-100 border border-zinc-200 rounded-lg text-zinc-600 cursor-not-allowed">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="quanHeOCungSuaHD" class="block font-medium text-zinc-700 mb-1">Quan hệ với người ký</label>
                        <input type="text" name="quanHeVoiNguoiKy" id="quanHeOCungSuaHD" maxlength="100"
                            class="w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 focus:bg-white focus:outline-none focus:ring-1 focus:ring-zinc-900">
                    </div>

                    <div>
                        <label for="ngayVaoOCungSuaHD" class="block font-medium text-zinc-700 mb-1">Ngày bắt đầu ở</label>
                        <input type="date" name="ngayVaoO" id="ngayVaoOCungSuaHD"
                            class="w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 tabular-nums focus:bg-white focus:outline-none focus:ring-1 focus:ring-zinc-900">
                    </div>
                </div>

                <div>
                    <label for="ghiChuOCungSuaHD" class="block font-medium text-zinc-700 mb-1">Ghi chú</label>
                    <input type="text" name="ghiChu" id="ghiChuOCungSuaHD" maxlength="255"
                        class="w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 focus:bg-white focus:outline-none focus:ring-1 focus:ring-zinc-900">
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-zinc-100">
                    <button type="button" data-dong-modal
                        class="px-3.5 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-50">
                        Hủy
                    </button>
                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 shadow-xs">
                        Lưu cập nhật
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal gỡ người ở cùng -->
    <div id="modalRoiPhongHD" role="dialog" aria-modal="true" class="hop-thoai-modal modal-an fixed inset-0 z-50 bg-zinc-900/50 backdrop-blur-xs items-center justify-center p-4">
        <div class="chuyen-dong-modal bg-white rounded-xl border border-zinc-200 shadow-xl max-w-md w-full p-6">
            <div class="flex items-center justify-between pb-3 border-b border-zinc-100 mb-4">
                <div>
                    <h3 class="text-sm font-semibold text-zinc-900">Gỡ Người Ở Cùng &amp; Lưu Lịch Sử</h3>
                    <p id="moTaRoiPhongHD" class="text-[11px] text-zinc-500 mt-0.5"></p>
                </div>
                <button type="button" data-dong-modal class="nut-dong-modal" aria-label="Đóng hộp thoại">
                    <svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="bieuMauRoiPhongHD" action="" method="POST" class="space-y-4 text-xs">
                @csrf
                @method('PATCH')

                <div class="p-3 rounded-lg bg-emerald-50/70 border border-emerald-200 text-emerald-900 text-[11px] leading-relaxed">
                    <strong>Cơ chế xóa mềm lưu lịch sử:</strong> Dữ liệu cư trú không bị xóa khỏi cơ sở dữ liệu. Hệ thống sẽ chốt ngày kết thúc và lưu vết đầy đủ khoảng thời gian ở
                    (từ ngày <strong id="nhanNgayVaoRoiPhongHD" class="tabular-nums">-</strong> đến ngày rời đi).
                </div>

                <div>
                    <label for="ngayRoiDiHD" class="block font-medium text-zinc-700 mb-1">
                        Ngày chuyển đi / kết thúc ở <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="ngayRoiDi" id="ngayRoiDiHD" required value="{{ date('Y-m-d') }}"
                        class="w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 tabular-nums focus:bg-white focus:outline-none focus:ring-1 focus:ring-zinc-900">
                </div>

                <div>
                    <label for="ghiChuRoiPhongHD" class="block font-medium text-zinc-700 mb-1">
                        Ghi chú / Lý do chuyển đi (tùy chọn)
                    </label>
                    <input type="text" name="ghiChu" id="ghiChuRoiPhongHD" maxlength="255" placeholder="Ví dụ: Chuyển công tác, chuyển phòng khác..."
                        class="w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-lg text-zinc-900 focus:bg-white focus:outline-none focus:ring-1 focus:ring-zinc-900">
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-zinc-100">
                    <button type="button" data-dong-modal
                        class="px-3.5 py-2 rounded-lg border border-zinc-300 bg-white text-zinc-700 text-xs font-medium hover:bg-zinc-50">
                        Hủy
                    </button>
                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-red-600 text-white text-xs font-medium hover:bg-red-700 shadow-xs">
                        Xác nhận gỡ &amp; lưu lịch sử
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif
