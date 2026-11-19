/**
 * Tương tác giao diện màn hình Quản lý khách ở cùng
 */
document.addEventListener('DOMContentLoaded', function () {
    const modalThem = document.getElementById('modalThemNguoiOCung');
    const modalSua = document.getElementById('modalSuaNguoiOCung');
    const modalPhu = document.getElementById('modalThemNhanhKhach');
    const noiDungModalThem = document.getElementById('noiDungModalThemOCung');
    const bieuMauThem = document.getElementById('bieuMauThemOCung');
    const khungLoiThem = document.getElementById('loiBieuMauThemOCung');

    const khungHopChonPhong = document.getElementById('hopChonPhongOCung');
    const khungHopChonKhach = document.getElementById('hopChonKhachOCung');
    const inputHopDong = document.getElementById('maHopDongOCung');
    const inputKhach = document.getElementById('maKhachOCungThem');
    const demKhachCoTheThem = document.getElementById('demKhachCoTheThem');
    const khungPhong = document.getElementById('khungThongTinPhongChon');
    const khungKhach = document.getElementById('khungThongTinKhachChon');

    const inputQuanHe = document.getElementById('quanHeOCung');
    const cacChipQuanHe = document.querySelectorAll('[data-goi-y-quan-he]');
    const nutLuuKhach = document.getElementById('nutLuuKhachOCung');
    const nutMoModal = document.getElementById('nutMoModalThemOCung');
    const cacNutThemTheoHopDong = document.querySelectorAll('[data-them-o-cung-hop-dong]');
    const cacNutDong = document.querySelectorAll('[data-dong-modal]');

    function thoatHtml(giaTri) {
        if (giaTri === null || giaTri === undefined) return '';
        return String(giaTri)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function dinhDangTien(so) {
        return new Intl.NumberFormat('vi-VN').format(Number(so || 0)) + ' đ';
    }

    function boDauTiengViet(chuoi) {
        return String(chuoi || '')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/đ/g, 'd')
            .replace(/Đ/g, 'D')
            .toLowerCase()
            .trim();
    }

    function layChuCaiDau(hoTen) {
        const cacTu = String(hoTen || '')
            .trim()
            .split(/\s+/)
            .filter(Boolean);
        const tuCuoi = cacTu.length ? cacTu[cacTu.length - 1] : '?';
        return tuCuoi.charAt(0).toUpperCase();
    }

    let duLieuPhong = {};
    let duLieuKhach = {};

    if (inputHopDong && inputHopDong.dataset.duLieuPhong) {
        try {
            duLieuPhong = JSON.parse(inputHopDong.dataset.duLieuPhong) || {};
        } catch (e) {
            duLieuPhong = {};
        }
    }

    if (inputKhach && inputKhach.dataset.duLieuKhach) {
        try {
            duLieuKhach = JSON.parse(inputKhach.dataset.duLieuKhach) || {};
        } catch (e) {
            duLieuKhach = {};
        }
    }

    function anLoiThem() {
        if (!khungLoiThem) return;
        khungLoiThem.innerHTML = '';
        khungLoiThem.classList.add('hidden');
    }

    function hienThiLoiThem(danhSachThongBao) {
        if (!khungLoiThem) return;
        khungLoiThem.innerHTML = danhSachThongBao
            .map(function (tb) {
                return '<div>&bull; ' + thoatHtml(tb) + '</div>';
            })
            .join('');
        khungLoiThem.classList.remove('hidden');
        if (noiDungModalThem) {
            noiDungModalThem.scrollTo({ top: 0, behavior: 'smooth' });
        }
    }

    function hienThiThongTinPhong(maHopDong) {
        if (!khungPhong) return;
        const p = maHopDong ? duLieuPhong[String(maHopDong)] : null;
        if (!p) {
            khungPhong.innerHTML = '';
            khungPhong.classList.add('hidden');
            return;
        }

        const dienTich = p.dienTich ? Number(p.dienTich) + ' m²' : '—';
        const tenDaiDien = p.nguoiDaiDien && p.nguoiDaiDien.hoTen ? p.nguoiDaiDien.hoTen : '—';
        const sdtDaiDien = p.nguoiDaiDien && p.nguoiDaiDien.soDienThoai ? p.nguoiDaiDien.soDienThoai : '';

        let htmlCuDan = '';
        if (Array.isArray(p.danhSachDangO) && p.danhSachDangO.length > 0) {
            htmlCuDan = '<div class="flex flex-wrap gap-1.5">';
            p.danhSachDangO.forEach(function (cd) {
                const nhanVaiTro = cd.laDaiDien ? 'Đại diện' : cd.quanHe || 'Ở cùng';
                const lopPill = cd.laDaiDien
                    ? 'bg-sky-50 border-sky-200 text-sky-900'
                    : 'bg-zinc-50 border-zinc-200 text-zinc-800';
                htmlCuDan +=
                    '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border text-[11px] ' +
                    lopPill +
                    '">' +
                    '<strong class="font-semibold">' +
                    thoatHtml(cd.hoTen) +
                    '</strong>' +
                    '<span class="opacity-70">(' +
                    thoatHtml(nhanVaiTro) +
                    ')</span>' +
                    '</span>';
            });
            htmlCuDan += '</div>';
        }

        let htmlTienNghi = '';
        if (Array.isArray(p.tienNghi) && p.tienNghi.length > 0) {
            htmlTienNghi = '<div class="flex flex-wrap gap-1.5">';
            p.tienNghi.forEach(function (tn) {
                htmlTienNghi +=
                    '<span class="px-2 py-0.5 rounded-md bg-zinc-50 border border-zinc-200 text-[10px] text-zinc-700">' +
                    thoatHtml(tn) +
                    '</span>';
            });
            htmlTienNghi += '</div>';
        }

        khungPhong.innerHTML =
            '<div class="flex flex-wrap items-start justify-between gap-2 pb-2.5 border-b border-zinc-100">' +
            '<div>' +
            '<div class="flex items-center gap-2 flex-wrap">' +
            '<span class="font-bold text-zinc-900 text-xs">Phòng ' +
            thoatHtml(p.soPhong) +
            '</span>' +
            '<span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-semibold">' +
            'Còn trống ' +
            thoatHtml(p.soChoConTrong) +
            ' chỗ (' +
            thoatHtml(p.soNguoiHienTai) +
            '/' +
            thoatHtml(p.soNguoiToiDa) +
            ' người)' +
            '</span>' +
            '</div>' +
            '<div class="text-[11px] text-zinc-500 mt-0.5">' +
            thoatHtml(p.tang) +
            ' &middot; ' +
            thoatHtml(p.tenLoaiPhong) +
            ' &middot; ' +
            thoatHtml(dienTich) +
            '</div>' +
            '</div>' +
            '<div class="flex items-center gap-2 text-[11px] font-medium shrink-0">' +
            '<a href="' +
            thoatHtml(p.urlChiTietPhong) +
            '" target="_blank" rel="noopener noreferrer" class="text-sky-700 hover:underline">Chi tiết phòng &#8599;</a>' +
            '<span class="text-zinc-300">|</span>' +
            '<a href="' +
            thoatHtml(p.urlChiTietHopDong) +
            '" target="_blank" rel="noopener noreferrer" class="text-zinc-700 hover:underline">Hợp đồng &#8599;</a>' +
            '</div>' +
            '</div>' +
            '<div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-[11px]">' +
            '<div class="bg-zinc-50 rounded-lg border border-zinc-200 px-3 py-2">' +
            '<div class="text-zinc-500 text-[10px]">Giá thuê chốt</div>' +
            '<div class="font-semibold text-zinc-900 tabular-nums mt-0.5">' +
            thoatHtml(dinhDangTien(p.giaThueChot)) +
            '/tháng</div>' +
            '</div>' +
            '<div class="bg-zinc-50 rounded-lg border border-zinc-200 px-3 py-2">' +
            '<div class="text-zinc-500 text-[10px]">Đại diện hợp đồng</div>' +
            '<div class="font-semibold text-zinc-900 mt-0.5 truncate">' +
            thoatHtml(tenDaiDien) +
            (sdtDaiDien ? ' <span class="font-normal text-zinc-500 tabular-nums">(' + thoatHtml(sdtDaiDien) + ')</span>' : '') +
            '</div>' +
            '</div>' +
            '<div class="bg-zinc-50 rounded-lg border border-zinc-200 px-3 py-2">' +
            '<div class="text-zinc-500 text-[10px]">Sức chứa hiện tại</div>' +
            '<div class="font-semibold text-zinc-900 tabular-nums mt-0.5">' +
            thoatHtml(p.soNguoiHienTai) +
            ' / ' +
            thoatHtml(p.soNguoiToiDa) +
            ' người</div>' +
            '</div>' +
            '</div>' +
            (htmlCuDan ? '<div><div class="text-[11px] font-medium text-zinc-500 mb-1.5">Đang cư trú trong phòng</div>' + htmlCuDan + '</div>' : '') +
            (htmlTienNghi ? '<div><div class="text-[11px] font-medium text-zinc-500 mb-1.5">Tiện nghi sẵn có</div>' + htmlTienNghi + '</div>' : '') +
            (p.ghiChu ? '<div class="text-[11px] text-zinc-600 pt-1 border-t border-zinc-100"><span class="text-zinc-500">Ghi chú:</span> ' + thoatHtml(p.ghiChu) + '</div>' : '');

        khungPhong.classList.remove('hidden');
    }

    function kiemTraDuDinhDanh(khach) {
        if (!khach) return false;
        return Boolean(
            String(khach.soDienThoai || '').trim() !== '' &&
                String(khach.soCCCD || '').trim() !== ''
        );
    }

    function layPhanThieuDinhDanh(khach) {
        const thieuSdt = !khach || String(khach.soDienThoai || '').trim() === '';
        const thieuCccd = !khach || String(khach.soCCCD || '').trim() === '';
        if (thieuSdt && thieuCccd) return 'Số điện thoại và Số CCCD';
        if (thieuSdt) return 'Số điện thoại';
        if (thieuCccd) return 'Số CCCD';
        return '';
    }

    function capNhatTrangThaiNutLuu(maKhach) {
        if (!nutLuuKhach) return;
        if (!maKhach) {
            nutLuuKhach.disabled = false;
            nutLuuKhach.removeAttribute('title');
            return;
        }
        const khach = duLieuKhach[String(maKhach)];
        const duDieuKien = kiemTraDuDinhDanh(khach);
        nutLuuKhach.disabled = !duDieuKien;
        if (duDieuKien) {
            nutLuuKhach.removeAttribute('title');
        } else {
            nutLuuKhach.setAttribute('title', 'Khách thuê phải có đủ SĐT và CCCD mới có thể ở ghép.');
        }
    }

    function hienThiThongBaoThemNhanhKhach(thongDiep) {
        const vungThongBao = document.querySelector('[data-thong-bao-them-nhanh="maKhachOCungThem"]');
        if (!vungThongBao) return;
        vungThongBao.textContent = thongDiep;
        vungThongBao.classList.remove('hidden');
        setTimeout(function () {
            vungThongBao.classList.add('hidden');
        }, 5000);
    }

    function hienThiThongTinKhach(maKhach) {
        if (!khungKhach) return;
        capNhatTrangThaiNutLuu(maKhach);

        const k = maKhach ? duLieuKhach[String(maKhach)] : null;
        if (!k) {
            khungKhach.innerHTML = '';
            khungKhach.classList.add('hidden');
            return;
        }

        const duDinhDanh = kiemTraDuDinhDanh(k);
        const sdt = k.soDienThoai ? thoatHtml(k.soDienThoai) : '<span class="text-amber-700 italic font-medium">Chưa cập nhật</span>';
        const cccd = k.soCCCD ? thoatHtml(k.soCCCD) : '<span class="text-amber-700 italic font-medium">Chưa cập nhật</span>';
        const ngaySinh = k.ngaySinhHienThi ? thoatHtml(k.ngaySinhHienThi) : 'Chưa cập nhật';
        const gioiTinh = k.gioiTinhHienThi ? thoatHtml(k.gioiTinhHienThi) : '—';
        const diaChi = k.diaChi ? thoatHtml(k.diaChi) : 'Chưa cập nhật';
        const ngheNghiep = k.ngheNghiep ? thoatHtml(k.ngheNghiep) : 'Chưa cập nhật';

        const badgeDieuKien = duDinhDanh
            ? '<span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-semibold">Đủ điều kiện ở ghép</span>'
            : '<span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-semibold">Chưa đủ SĐT / CCCD</span>';

        const khungCapNhatDinhDanhHtml = duDinhDanh
            ? ''
            : '<div class="rounded-xl border border-amber-200 bg-amber-50/70 p-3 space-y-2.5">' +
              '<div class="flex items-start gap-2 text-[11px] text-amber-900">' +
              '<svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">' +
              '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86l-8.17 14.15A2 2 0 003.85 21h16.3a2 2 0 001.73-2.99L13.71 3.86a2 2 0 00-3.42 0z"></path>' +
              '</svg>' +
              '<div>' +
              '<span class="font-semibold">Người ở ghép bắt buộc phải có đầy đủ Số điện thoại và Số CCCD.</span> ' +
              'Vui lòng bổ sung nhanh bên dưới (thiếu: <strong>' +
              thoatHtml(layPhanThieuDinhDanh(k)) +
              '</strong>).' +
              '</div>' +
              '</div>' +
              '<div id="loiCapNhatDinhDanhNhanh" class="hidden p-2 rounded-lg border border-red-200 bg-red-50 text-red-700 text-[11px] space-y-0.5"></div>' +
              '<div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-[11px]">' +
              '<div>' +
              '<label for="oCapNhatSdtNhanh" class="block font-medium text-zinc-700 mb-1">Số điện thoại <span class="text-red-500">*</span></label>' +
              '<input type="text" id="oCapNhatSdtNhanh" maxlength="15" value="' +
              thoatHtml(k.soDienThoai || '') +
              '" placeholder="Nhập 9-15 chữ số" class="w-full px-2.5 py-1.5 bg-white border border-amber-300 rounded-lg text-zinc-900 tabular-nums">' +
              '</div>' +
              '<div>' +
              '<label for="oCapNhatCccdNhanh" class="block font-medium text-zinc-700 mb-1">Số CCCD (12 chữ số) <span class="text-red-500">*</span></label>' +
              '<input type="text" id="oCapNhatCccdNhanh" maxlength="12" value="' +
              thoatHtml(k.soCCCD || '') +
              '" placeholder="Nhập đúng 12 chữ số" class="w-full px-2.5 py-1.5 bg-white border border-amber-300 rounded-lg text-zinc-900 tabular-nums">' +
              '</div>' +
              '</div>' +
              '<div class="flex items-center justify-end">' +
              '<button type="button" id="nutLuuDinhDanhNhanh" data-ma-khach="' +
              thoatHtml(k.maKhach) +
              '" data-url="' +
              thoatHtml(k.urlCapNhatDinhDanh || '/khach-thue/' + k.maKhach + '/dinh-danh') +
              '" class="nut-cap-nhat-dinh-danh px-3 py-1.5 text-[11px]">' +
              'Lưu SĐT &amp; CCCD ngay' +
              '</button>' +
              '</div>' +
              '</div>';

        khungKhach.innerHTML =
            '<div class="flex items-center justify-between gap-2 pb-2.5 border-b border-zinc-100">' +
            '<div class="flex items-center gap-2.5 min-w-0">' +
            '<span class="anh-dai-dien-chu">' +
            thoatHtml(layChuCaiDau(k.hoTen)) +
            '</span>' +
            '<div class="min-w-0">' +
            '<div class="flex items-center gap-2 flex-wrap">' +
            '<span class="font-bold text-zinc-900 truncate">' +
            thoatHtml(k.hoTen) +
            '</span>' +
            badgeDieuKien +
            '</div>' +
            '<div class="text-[11px] text-zinc-500">' +
            gioiTinh +
            ' &middot; ' +
            ngaySinh +
            '</div>' +
            '</div>' +
            '</div>' +
            (k.urlChiTiet
                ? '<a href="' + thoatHtml(k.urlChiTiet) + '" target="_blank" rel="noopener noreferrer" class="text-[11px] font-medium text-sky-700 hover:underline shrink-0">Mở hồ sơ khách &#8599;</a>'
                : '') +
            '</div>' +
            '<div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-[11px]">' +
            '<div class="bg-zinc-50 rounded-lg border border-zinc-200 px-3 py-2">' +
            '<div class="text-zinc-500 text-[10px]">Số điện thoại</div>' +
            '<div class="font-semibold text-zinc-900 tabular-nums mt-0.5">' +
            sdt +
            '</div>' +
            '</div>' +
            '<div class="bg-zinc-50 rounded-lg border border-zinc-200 px-3 py-2">' +
            '<div class="text-zinc-500 text-[10px]">Số CCCD</div>' +
            '<div class="font-semibold text-zinc-900 tabular-nums mt-0.5">' +
            cccd +
            '</div>' +
            '</div>' +
            '<div class="bg-zinc-50 rounded-lg border border-zinc-200 px-3 py-2">' +
            '<div class="text-zinc-500 text-[10px]">Nghề nghiệp</div>' +
            '<div class="text-zinc-800 font-medium mt-0.5">' +
            ngheNghiep +
            '</div>' +
            '</div>' +
            '<div class="bg-zinc-50 rounded-lg border border-zinc-200 px-3 py-2">' +
            '<div class="text-zinc-500 text-[10px]">Quê quán / Địa chỉ</div>' +
            '<div class="text-zinc-800 font-medium mt-0.5">' +
            diaChi +
            '</div>' +
            '</div>' +
            '</div>' +
            khungCapNhatDinhDanhHtml;

        khungKhach.classList.remove('hidden');
    }

    function khoiTaoHopChonTimKiem(khungHopChon, cauHinh) {
        if (!khungHopChon) return null;

        const oAn = khungHopChon.querySelector('input[type="hidden"]');
        const nutMo = khungHopChon.querySelector('.nut-kich-hoat-chon');
        const nhanHienThi = khungHopChon.querySelector('.nhan-hien-thi');
        const bangChon = khungHopChon.querySelector('.bang-lua-chon');
        const oTimKiem = khungHopChon.querySelector('.o-nhap-tim-kiem');
        const danhSachMuc = khungHopChon.querySelector('.danh-sach-muc');
        const thongBaoTrong = khungHopChon.querySelector('.thong-bao-khong-tim-thay');

        function dongTatCaBangKhac() {
            document.querySelectorAll('.hop-chon-tim-kiem').forEach(function (hop) {
                if (hop === khungHopChon) return;
                const bang = hop.querySelector('.bang-lua-chon');
                const nut = hop.querySelector('.nut-kich-hoat-chon');
                if (bang) bang.classList.add('hidden');
                if (nut) nut.classList.remove('dang-mo');
            });
        }

        function locDanhSach(tuKhoa) {
            if (!danhSachMuc) return;
            const tuKhoaChuan = boDauTiengViet(tuKhoa);
            let soKetQua = 0;

            danhSachMuc.querySelectorAll('.muc-lua-chon').forEach(function (muc) {
                const nguonTim = boDauTiengViet(muc.getAttribute('data-tim-kiem') || muc.textContent);
                const khop = !tuKhoaChuan || nguonTim.indexOf(tuKhoaChuan) !== -1;
                muc.classList.toggle('hidden', !khop);
                if (khop) {
                    soKetQua += 1;
                }
            });

            if (thongBaoTrong) {
                thongBaoTrong.classList.toggle('hidden', soKetQua > 0);
            }
        }

        function dongBang() {
            if (bangChon) bangChon.classList.add('hidden');
            if (nutMo) nutMo.classList.remove('dang-mo');
        }

        function moBang() {
            if (!bangChon) return;
            dongTatCaBangKhac();
            bangChon.classList.remove('hidden');
            if (nutMo) nutMo.classList.add('dang-mo');

            if (oTimKiem) {
                oTimKiem.value = '';
                locDanhSach('');
                oTimKiem.focus();
            }

            // Tự cuộn phần thân modal nếu bảng chọn xổ xuống chạm mép dưới
            if (noiDungModalThem) {
                requestAnimationFrame(function () {
                    const viTriBang = bangChon.getBoundingClientRect();
                    const viTriKhung = noiDungModalThem.getBoundingClientRect();
                    if (viTriBang.bottom > viTriKhung.bottom - 8) {
                        noiDungModalThem.scrollBy({
                            top: viTriBang.bottom - viTriKhung.bottom + 16,
                            behavior: 'smooth',
                        });
                    }
                });
            }
        }

        function dangMo() {
            return Boolean(bangChon && !bangChon.classList.contains('hidden'));
        }

        function datLoi(coLoi) {
            if (!nutMo) return;
            nutMo.classList.toggle('loi-hop-chon', Boolean(coLoi));
        }

        function datLai(coGoiCallback) {
            if (oAn) oAn.value = '';
            if (nhanHienThi) {
                nhanHienThi.textContent = cauHinh.nhanMacDinh || '';
                nhanHienThi.classList.add('text-zinc-400');
                nhanHienThi.classList.remove('text-zinc-900', 'font-medium');
            }
            if (danhSachMuc) {
                danhSachMuc.querySelectorAll('.muc-lua-chon').forEach(function (muc) {
                    muc.classList.remove('dang-chon');
                });
            }
            datLoi(false);
            dongBang();

            if (coGoiCallback !== false && typeof cauHinh.onChange === 'function') {
                cauHinh.onChange('');
            }
        }

        function chonGiaTri(giaTri) {
            const giaTriChuoi = giaTri !== null && giaTri !== undefined ? String(giaTri) : '';
            if (!giaTriChuoi || !danhSachMuc) {
                datLai(true);
                return;
            }

            let mucTimThay = null;
            danhSachMuc.querySelectorAll('.muc-lua-chon').forEach(function (muc) {
                const khop = muc.getAttribute('data-gia-tri') === giaTriChuoi;
                muc.classList.toggle('dang-chon', khop);
                if (khop) {
                    mucTimThay = muc;
                }
            });

            if (!mucTimThay) {
                datLai(true);
                return;
            }

            if (oAn) oAn.value = giaTriChuoi;
            if (nhanHienThi) {
                nhanHienThi.textContent = mucTimThay.getAttribute('data-nhan') || giaTriChuoi;
                nhanHienThi.classList.remove('text-zinc-400');
                nhanHienThi.classList.add('text-zinc-900', 'font-medium');
            }

            datLoi(false);
            anLoiThem();
            dongBang();

            if (typeof cauHinh.onChange === 'function') {
                cauHinh.onChange(giaTriChuoi);
            }
        }

        if (nutMo) {
            nutMo.addEventListener('click', function (suKien) {
                suKien.preventDefault();
                suKien.stopPropagation();
                if (dangMo()) {
                    dongBang();
                } else {
                    moBang();
                }
            });
        }

        if (oTimKiem) {
            oTimKiem.addEventListener('input', function () {
                locDanhSach(this.value);
            });
            oTimKiem.addEventListener('click', function (suKien) {
                suKien.stopPropagation();
            });
        }

        if (danhSachMuc) {
            danhSachMuc.addEventListener('click', function (suKien) {
                const muc = suKien.target.closest('.muc-lua-chon');
                if (!muc) return;
                suKien.preventDefault();
                suKien.stopPropagation();
                chonGiaTri(muc.getAttribute('data-gia-tri') || '');
            });
        }

        // Đóng bảng chọn nếu nhấn nút mở modal thêm nhanh khách ngay bên trong dropdown
        if (bangChon) {
            bangChon.addEventListener('click', function (suKien) {
                if (suKien.target.closest('[data-mo-them-nhanh-khach]')) {
                    dongBang();
                }
            });
        }

        return {
            chonGiaTri: chonGiaTri,
            datLai: datLai,
            dongBang: dongBang,
            datLoi: datLoi,
            dangMo: dangMo,
            danhSachMuc: danhSachMuc,
            oAn: oAn,
        };
    }

    const hopChonPhong = khoiTaoHopChonTimKiem(khungHopChonPhong, {
        nhanMacDinh: 'Chọn phòng đang thuê còn chỗ trống...',
        onChange: function (maHopDong) {
            hienThiThongTinPhong(maHopDong);
        },
    });

    const hopChonKhach = khoiTaoHopChonTimKiem(khungHopChonKhach, {
        nhanMacDinh: 'Chọn khách thuê chưa ở phòng nào...',
        onChange: function (maKhach) {
            hienThiThongTinKhach(maKhach);
        },
    });

    function dungLaiDanhSachKhach(danhSachMang) {
        if (!hopChonKhach || !hopChonKhach.danhSachMuc) return;
        const vungMuc = hopChonKhach.danhSachMuc;

        vungMuc.innerHTML = danhSachMang
            .map(function (k) {
                const hoTen = k.hoTen || '';
                const sdt = k.soDienThoai || '';
                const cccd = k.soCCCD || '';
                const gioiTinh = k.gioiTinhHienThi || 'Nam';
                const ngaySinh = k.ngaySinhHienThi || 'Chưa rõ';
                const nhan = hoTen + (sdt ? ' · ' + sdt : '');
                const tuKhoaTim = [hoTen, sdt, cccd].filter(Boolean).join(' ');

                let cotPhaiHtml = '';
                const coSdt = String(sdt).trim() !== '';
                const coCccd = String(cccd).trim() !== '';
                if (coSdt && coCccd) {
                    cotPhaiHtml =
                        '<div class="text-[11px] font-medium text-zinc-800 tabular-nums">' +
                        thoatHtml(sdt) +
                        '</div>' +
                        '<div class="text-[10px] text-zinc-500 tabular-nums">CCCD: ' +
                        thoatHtml(cccd) +
                        '</div>';
                } else if (coSdt && !coCccd) {
                    cotPhaiHtml =
                        '<div class="text-[11px] font-medium text-zinc-800 tabular-nums">' +
                        thoatHtml(sdt) +
                        '</div>' +
                        '<span class="inline-flex items-center px-1.5 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-[10px] font-medium">Thiếu CCCD</span>';
                } else if (!coSdt && coCccd) {
                    cotPhaiHtml =
                        '<span class="inline-flex items-center px-1.5 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-[10px] font-medium">Thiếu SĐT</span>' +
                        '<div class="text-[10px] text-zinc-500 tabular-nums mt-0.5">CCCD: ' +
                        thoatHtml(cccd) +
                        '</div>';
                } else {
                    cotPhaiHtml =
                        '<span class="inline-flex items-center px-2 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-[10px] font-medium">' +
                        'Thiếu SĐT &amp; CCCD' +
                        '</span>';
                }

                return (
                    '<div class="muc-lua-chon cursor-pointer flex items-center justify-between gap-3"' +
                    ' data-gia-tri="' +
                    thoatHtml(k.maKhach) +
                    '"' +
                    ' data-nhan="' +
                    thoatHtml(nhan) +
                    '"' +
                    ' data-tim-kiem="' +
                    thoatHtml(tuKhoaTim) +
                    '">' +
                    '<div class="flex items-center gap-2.5 min-w-0">' +
                    '<span class="anh-dai-dien-chu">' +
                    thoatHtml(layChuCaiDau(hoTen)) +
                    '</span>' +
                    '<div class="min-w-0">' +
                    '<div class="font-semibold text-zinc-900 truncate">' +
                    thoatHtml(hoTen) +
                    '</div>' +
                    '<div class="text-[11px] text-zinc-500">' +
                    thoatHtml(gioiTinh) +
                    ' &middot; ' +
                    thoatHtml(ngaySinh) +
                    '</div>' +
                    '</div>' +
                    '</div>' +
                    '<div class="text-right shrink-0">' +
                    cotPhaiHtml +
                    '</div>' +
                    '</div>'
                );
            })
            .join('');

        if (demKhachCoTheThem) {
            demKhachCoTheThem.textContent = danhSachMang.length + ' hồ sơ sẵn có';
        }
    }

    function dongBoChipQuanHe(giaTri) {
        const giaTriThuong = String(giaTri || '').trim();
        cacChipQuanHe.forEach(function (chip) {
            const khop = chip.getAttribute('data-goi-y-quan-he') === giaTriThuong;
            chip.classList.toggle('dang-chon', khop);
        });
    }

    cacChipQuanHe.forEach(function (chip) {
        chip.addEventListener('click', function () {
            const giaTri = this.getAttribute('data-goi-y-quan-he') || '';
            if (inputQuanHe) {
                inputQuanHe.value = giaTri;
                dongBoChipQuanHe(giaTri);
            }
        });
    });

    if (inputQuanHe) {
        inputQuanHe.addEventListener('input', function () {
            dongBoChipQuanHe(this.value);
        });
    }

    function moModal(maHopDongMacDinh) {
        if (!modalThem) return;
        anLoiThem();

        if (hopChonPhong) {
            if (maHopDongMacDinh) {
                hopChonPhong.chonGiaTri(String(maHopDongMacDinh));
            } else {
                hopChonPhong.datLai(true);
            }
        }

        if (hopChonKhach) {
            hopChonKhach.datLai(true);
        }

        if (inputQuanHe) {
            inputQuanHe.value = '';
            dongBoChipQuanHe('');
        }

        if (noiDungModalThem) {
            noiDungModalThem.scrollTop = 0;
        }

        modalThem.classList.remove('modal-an');
        modalThem.classList.add('modal-hien');
    }

    function dongTatCaModal() {
        if (hopChonPhong) hopChonPhong.dongBang();
        if (hopChonKhach) hopChonKhach.dongBang();
        document.querySelectorAll('.hop-thoai-modal').forEach(function (modal) {
            modal.classList.remove('modal-hien');
            modal.classList.add('modal-an');
        });
    }

    // Kiểm tra chọn phòng, chọn khách và đủ SĐT + CCCD trước khi gửi form thêm mới
    if (bieuMauThem) {
        bieuMauThem.addEventListener('submit', function (suKien) {
            anLoiThem();
            const thieuPhong = !inputHopDong || !inputHopDong.value;
            const thieuKhach = !inputKhach || !inputKhach.value;
            const khachDangChon = !thieuKhach ? duLieuKhach[String(inputKhach.value)] : null;
            const thieuDinhDanh = !thieuKhach && !kiemTraDuDinhDanh(khachDangChon);

            if (hopChonPhong) hopChonPhong.datLoi(thieuPhong);
            if (hopChonKhach) hopChonKhach.datLoi(thieuKhach || thieuDinhDanh);

            if (thieuPhong || thieuKhach || thieuDinhDanh) {
                suKien.preventDefault();
                const danhSachLoi = [];
                if (thieuPhong) {
                    danhSachLoi.push('Vui lòng chọn phòng đang thuê còn chỗ trống.');
                }
                if (thieuKhach) {
                    danhSachLoi.push('Vui lòng chọn khách thuê sẽ ở cùng phòng.');
                } else if (thieuDinhDanh) {
                    danhSachLoi.push(
                        'Khách ' +
                            (khachDangChon && khachDangChon.hoTen ? khachDangChon.hoTen : 'được chọn') +
                            ' chưa có đầy đủ ' +
                            layPhanThieuDinhDanh(khachDangChon) +
                            '. Vui lòng cập nhật ngay ở thẻ thông tin khách trước khi lưu.'
                    );
                    const oSdt = document.getElementById('oCapNhatSdtNhanh');
                    const oCccd = document.getElementById('oCapNhatCccdNhanh');
                    if (oSdt && !String(oSdt.value || '').trim()) {
                        oSdt.focus();
                    } else if (oCccd) {
                        oCccd.focus();
                    }
                }
                hienThiLoiThem(danhSachLoi);
            }
        });
    }

    // Xử lý cập nhật nhanh SĐT & CCCD ngay trong thẻ xem trước khách
    if (khungKhach) {
        function xuLyCapNhatDinhDanhNhanh(nutLuuDinhDanh) {
            const maKhach = nutLuuDinhDanh.getAttribute('data-ma-khach');
            const urlCapNhat = nutLuuDinhDanh.getAttribute('data-url');
            const oSdt = document.getElementById('oCapNhatSdtNhanh');
            const oCccd = document.getElementById('oCapNhatCccdNhanh');
            const khungLoiNhanh = document.getElementById('loiCapNhatDinhDanhNhanh');

            if (!maKhach || !urlCapNhat || !oSdt || !oCccd) return;

            if (khungLoiNhanh) {
                khungLoiNhanh.innerHTML = '';
                khungLoiNhanh.classList.add('hidden');
            }

            const metaCsrf = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = metaCsrf ? metaCsrf.getAttribute('content') : '';
            const nhanNutGoc = nutLuuDinhDanh.textContent;

            nutLuuDinhDanh.disabled = true;
            nutLuuDinhDanh.textContent = 'Đang lưu...';

            fetch(urlCapNhat, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({
                    soDienThoai: String(oSdt.value || '').trim(),
                    soCCCD: String(oCccd.value || '').trim(),
                }),
            })
                .then(function (phanHoi) {
                    return phanHoi.json().then(function (duLieu) {
                        return { ok: phanHoi.ok, duLieu: duLieu };
                    });
                })
                .then(function (ketQua) {
                    if (!ketQua.ok || !ketQua.duLieu || !ketQua.duLieu.thanhCong) {
                        const errors = ketQua.duLieu && ketQua.duLieu.errors ? ketQua.duLieu.errors : null;
                        const danhSachLoi = [];
                        if (errors) {
                            Object.keys(errors).forEach(function (truong) {
                                (errors[truong] || []).forEach(function (tb) {
                                    danhSachLoi.push(tb);
                                });
                            });
                        } else {
                            danhSachLoi.push(
                                (ketQua.duLieu && (ketQua.duLieu.thongBao || ketQua.duLieu.message)) ||
                                    'Không thể cập nhật SĐT và CCCD.'
                            );
                        }
                        if (khungLoiNhanh) {
                            khungLoiNhanh.innerHTML = danhSachLoi
                                .map(function (tb) {
                                    return '<div>&bull; ' + thoatHtml(tb) + '</div>';
                                })
                                .join('');
                            khungLoiNhanh.classList.remove('hidden');
                        }
                        return;
                    }

                    const khachCapNhat = ketQua.duLieu.duLieu;
                    duLieuKhach[String(maKhach)] = khachCapNhat;

                    const danhSachSapXep = Object.values(duLieuKhach).sort(function (a, b) {
                        return String(a.hoTen || '').localeCompare(String(b.hoTen || ''), 'vi');
                    });
                    dungLaiDanhSachKhach(danhSachSapXep);

                    if (hopChonKhach) {
                        hopChonKhach.chonGiaTri(String(maKhach));
                    } else {
                        hienThiThongTinKhach(String(maKhach));
                    }

                    hienThiThongBaoThemNhanhKhach(
                        ketQua.duLieu.thongBao || 'Đã cập nhật SĐT và CCCD cho khách thuê.'
                    );
                })
                .catch(function () {
                    if (khungLoiNhanh) {
                        khungLoiNhanh.innerHTML = '<div>&bull; Lỗi kết nối khi cập nhật SĐT và CCCD.</div>';
                        khungLoiNhanh.classList.remove('hidden');
                    }
                })
                .finally(function () {
                    if (document.body.contains(nutLuuDinhDanh)) {
                        nutLuuDinhDanh.disabled = false;
                        nutLuuDinhDanh.textContent = nhanNutGoc;
                    }
                });
        }

        khungKhach.addEventListener('click', function (suKien) {
            const nut = suKien.target.closest('#nutLuuDinhDanhNhanh');
            if (nut) {
                suKien.preventDefault();
                xuLyCapNhatDinhDanhNhanh(nut);
            }
        });

        khungKhach.addEventListener('keydown', function (suKien) {
            if (suKien.key === 'Enter' && (suKien.target.id === 'oCapNhatSdtNhanh' || suKien.target.id === 'oCapNhatCccdNhanh')) {
                suKien.preventDefault();
                const nut = document.getElementById('nutLuuDinhDanhNhanh');
                if (nut) {
                    xuLyCapNhatDinhDanhNhanh(nut);
                }
            }
        });
    }

    // Cập nhật cache thông tin khách và danh sách chọn khi thêm mới thành công từ modal phụ
    document.addEventListener('khach-thue:da-tao-nhanh', function (suKien) {
        const chiTiet = suKien.detail || {};
        if (Array.isArray(chiTiet.danhSachKhach)) {
            const banDoMoi = {};
            chiTiet.danhSachKhach.forEach(function (k) {
                banDoMoi[String(k.maKhach)] = k;
            });
            duLieuKhach = banDoMoi;
            dungLaiDanhSachKhach(chiTiet.danhSachKhach);
        } else if (chiTiet.khachMoi && chiTiet.khachMoi.maKhach) {
            duLieuKhach[String(chiTiet.khachMoi.maKhach)] = chiTiet.khachMoi;
            dungLaiDanhSachKhach(Object.values(duLieuKhach));
        }

        if (chiTiet.khachMoi && chiTiet.khachMoi.maKhach && hopChonKhach) {
            if (!chiTiet.selectId || chiTiet.selectId === 'maKhachOCungThem') {
                hopChonKhach.chonGiaTri(String(chiTiet.khachMoi.maKhach));
            }
        }
    });

    // Đóng bảng chọn tìm kiếm khi nhấn ra ngoài
    document.addEventListener('click', function (suKien) {
        if (!suKien.target.closest('.hop-chon-tim-kiem')) {
            if (hopChonPhong) hopChonPhong.dongBang();
            if (hopChonKhach) hopChonKhach.dongBang();
        }
    });

    if (nutMoModal) {
        nutMoModal.addEventListener('click', function () {
            moModal('');
        });
    }

    cacNutThemTheoHopDong.forEach(function (nut) {
        nut.addEventListener('click', function () {
            const maHopDong = this.getAttribute('data-them-o-cung-hop-dong');
            moModal(maHopDong);
        });
    });

    // Mở modal sửa thông tin khách ở cùng
    const bieuMauSua = document.getElementById('bieuMauSuaOCung');
    const oHoTenSua = document.getElementById('hoTenOCungSua');
    const oQuanHeSua = document.getElementById('quanHeOCungSua');
    const oNgayVaoSua = document.getElementById('ngayVaoOOCungSua');

    document.querySelectorAll('[data-hanh-dong="sua-o-cung"]').forEach(function (nut) {
        nut.addEventListener('click', function () {
            const maOCung = this.getAttribute('data-ma-o-cung');
            const hoTen = this.getAttribute('data-ho-ten') || '';
            const quanHe = this.getAttribute('data-quan-he') || '';
            const ngayVao = this.getAttribute('data-ngay-vao') || '';

            if (bieuMauSua && modalSua) {
                bieuMauSua.action = '/khach-o-cung/' + maOCung;
                if (oHoTenSua) oHoTenSua.value = hoTen;
                if (oQuanHeSua) oQuanHeSua.value = quanHe;
                if (oNgayVaoSua) oNgayVaoSua.value = ngayVao;

                modalSua.classList.remove('modal-an');
                modalSua.classList.add('modal-hien');
                if (oQuanHeSua) oQuanHeSua.focus();
            }
        });
    });

    cacNutDong.forEach(function (nut) {
        nut.addEventListener('click', dongTatCaModal);
    });

    document.querySelectorAll('.hop-thoai-modal').forEach(function (modal) {
        modal.addEventListener('click', function (suKien) {
            if (suKien.target === modal) {
                dongTatCaModal();
            }
        });
    });

    document.addEventListener('keydown', function (suKien) {
        if (suKien.key === 'Escape') {
            if (modalPhu && modalPhu.classList.contains('modal-hien')) {
                return;
            }
            const coBangDangMo = (hopChonPhong && hopChonPhong.dangMo()) || (hopChonKhach && hopChonKhach.dangMo());
            if (coBangDangMo) {
                if (hopChonPhong) hopChonPhong.dongBang();
                if (hopChonKhach) hopChonKhach.dongBang();
                return;
            }
            dongTatCaModal();
        }
    });
});
