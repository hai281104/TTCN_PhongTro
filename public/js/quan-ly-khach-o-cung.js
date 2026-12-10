/**
 * Tương tác giao diện màn hình Quản lý khách ở cùng.
 * Tối ưu hộp chọn khách thuê: chỉ tải những người có mối quan hệ liên kết với người thuê chính,
 * và tìm kiếm người ngoài theo từ khóa (tối đa 20 kết quả/lần) thay vì tải toàn bộ bảng.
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
    const soLuongKhachLienKetEl = document.getElementById('soLuongKhachLienKet');
    const noiDungTrongKhach = document.getElementById('noiDungTrongKhachOCung');
    const nutChuyenTimNguoiNgoai = document.getElementById('nutChuyenTimNguoiNgoai');
    const ghiChuGioiHan = document.getElementById('ghiChuGioiHanKetQua');
    const cacNutPhamVi = khungHopChonKhach ? khungHopChonKhach.querySelectorAll('[data-pham-vi-khach]') : [];
    const cacNutMoThemNhanh = document.querySelectorAll('[data-mo-them-nhanh-khach="maKhachOCungThem"]');
    const khungPhong = document.getElementById('khungThongTinPhongChon');
    const khungKhach = document.getElementById('khungThongTinKhachChon');

    const inputQuanHe = document.getElementById('quanHeOCung');
    const cacChipQuanHe = document.querySelectorAll('[data-goi-y-quan-he]');
    const nutMoModal = document.getElementById('nutMoModalThemOCung');
    const cacNutDong = document.querySelectorAll('[data-dong-modal]');

    let duLieuPhong = {};
    let duLieuKhach = {};
    let maHopDongHienTai = '';
    let phamViHienTai = 'lien_ket';
    let boHenGioTim = null;
    let maLuotTai = 0;

    if (inputHopDong && inputHopDong.dataset.duLieuPhong) {
        try {
            duLieuPhong = JSON.parse(inputHopDong.dataset.duLieuPhong) || {};
        } catch (e) {
            duLieuPhong = {};
        }
    }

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
        const cacTu = String(hoTen || '').trim().split(/\s+/).filter(Boolean);
        const tuCuoi = cacTu.length ? cacTu[cacTu.length - 1] : '?';
        return tuCuoi.charAt(0).toUpperCase();
    }

    function taoAvatarHtml(khach, kichThuoc) {
        const lopKt = kichThuoc || 'anh-dai-dien-chu';
        if (khach && khach.urlAnhChanDung) {
            return '<img src="' + thoatHtml(khach.urlAnhChanDung) + '" alt="' + thoatHtml(khach.hoTen || '') +
                '" class="w-8 h-8 rounded-full object-cover border border-zinc-200 shrink-0">';
        }
        return '<span class="' + lopKt + '">' + thoatHtml(layChuCaiDau(khach ? khach.hoTen : '?')) + '</span>';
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
                return '<div>- ' + thoatHtml(tb) + '</div>';
            })
            .join('');
        khungLoiThem.classList.remove('hidden');
        if (noiDungModalThem) {
            noiDungModalThem.scrollTo({ top: 0, behavior: 'smooth' });
        }
    }

    function dongBoChipQuanHe(giaTri) {
        const giaTriThuong = String(giaTri || '').trim();
        cacChipQuanHe.forEach(function (chip) {
            chip.classList.toggle('dang-chon', chip.getAttribute('data-goi-y-quan-he') === giaTriThuong);
        });
    }

    function capNhatNutThemNhanhTheoPhong(phongObj) {
        const maChinh = phongObj && phongObj.nguoiDaiDien && phongObj.nguoiDaiDien.maKhach ? String(phongObj.nguoiDaiDien.maKhach) : '';
        const tenChinh = phongObj && phongObj.nguoiDaiDien && phongObj.nguoiDaiDien.hoTen ? String(phongObj.nguoiDaiDien.hoTen) : '';
        cacNutMoThemNhanh.forEach(function (nut) {
            nut.setAttribute('data-ma-khach-lien-ket', maChinh);
            nut.setAttribute('data-ten-khach-lien-ket', tenChinh);
            nut.setAttribute('data-bat-buoc-dinh-danh', '0');
        });
    }

    function capNhatGiaoDienTabPhamVi() {
        cacNutPhamVi.forEach(function (nut) {
            const dangChon = nut.getAttribute('data-pham-vi-khach') === phamViHienTai;
            nut.className = dangChon
                ? 'nut-pham-vi-khach px-2.5 py-1 rounded-md font-semibold bg-white text-zinc-900 shadow-2xs transition-colors'
                : 'nut-pham-vi-khach px-2.5 py-1 rounded-md font-medium text-zinc-600 hover:text-zinc-900 transition-colors';
        });

        const oTim = khungHopChonKhach ? khungHopChonKhach.querySelector('.o-nhap-tim-kiem') : null;
        if (oTim) {
            oTim.placeholder = phamViHienTai === 'lien_ket'
                ? 'Lọc người có quan hệ theo tên, SĐT, CCCD...'
                : 'Gõ tên, SĐT hoặc CCCD để tìm người ngoài...';
        }
    }

    function dungLaiDanhSachKhach(danhSachMang, coThemKetQua) {
        if (!khungHopChonKhach) return;
        const vungMuc = khungHopChonKhach.querySelector('.danh-sach-muc');
        const thongBaoTrong = khungHopChonKhach.querySelector('.thong-bao-khong-tim-thay');
        if (!vungMuc) return;

        danhSachMang.forEach(function (k) {
            duLieuKhach[String(k.maKhach)] = k;
        });

        if (danhSachMang.length === 0) {
            vungMuc.innerHTML = '';
            if (thongBaoTrong) {
                thongBaoTrong.classList.remove('hidden');
            }
            if (noiDungTrongKhach) {
                if (!maHopDongHienTai) {
                    noiDungTrongKhach.textContent = 'Vui lòng chọn phòng ở Bước 1 trước.';
                } else if (phamViHienTai === 'lien_ket') {
                    noiDungTrongKhach.textContent = 'Không tìm thấy người có mối quan hệ sẵn (chưa ở phòng) với khách thuê chính.';
                } else {
                    noiDungTrongKhach.textContent = 'Không tìm thấy khách ngoài hệ thống phù hợp với từ khóa.';
                }
            }
            if (nutChuyenTimNguoiNgoai) {
                nutChuyenTimNguoiNgoai.classList.toggle('hidden', !maHopDongHienTai || phamViHienTai !== 'lien_ket');
            }
            if (ghiChuGioiHan) ghiChuGioiHan.classList.add('hidden');
            return;
        }

        if (thongBaoTrong) thongBaoTrong.classList.add('hidden');
        if (ghiChuGioiHan) ghiChuGioiHan.classList.toggle('hidden', !coThemKetQua);

        vungMuc.innerHTML = danhSachMang
            .map(function (k) {
                const hoTen = k.hoTen || '';
                const sdt = String(k.soDienThoai || '').trim();
                const cccd = String(k.soCCCD || '').trim();
                const gioiTinh = k.gioiTinhHienThi || 'Nam';
                const ngaySinh = k.ngaySinhHienThi || 'Chưa rõ';
                const nhan = hoTen + (k.quanHeVoiNguoiChinh ? ' (' + k.quanHeVoiNguoiChinh + ')' : '') + (sdt ? ' - ' + sdt : '');

                const badgeQh = k.quanHeVoiNguoiChinh
                    ? '<span class="px-1.5 py-0.5 rounded bg-zinc-900 text-white text-[10px] font-medium shrink-0">' + thoatHtml(k.quanHeVoiNguoiChinh) + '</span>'
                    : '';
                const badgeTre = k.laTreNho
                    ? '<span class="px-1.5 py-0.5 rounded bg-zinc-100 text-zinc-600 border border-zinc-200 text-[10px] shrink-0">Trẻ nhỏ</span>'
                    : '';

                const dongSdt = sdt
                    ? '<div class="text-[11px] font-medium text-zinc-800 tabular-nums">' + thoatHtml(sdt) + '</div>'
                    : '<div class="text-[10px] text-zinc-400">Chưa có SĐT</div>';
                const dongCccd = cccd
                    ? '<div class="text-[10px] text-zinc-500 tabular-nums">CCCD: ' + thoatHtml(cccd) + '</div>'
                    : '<span class="inline-flex items-center px-1.5 py-0.5 rounded bg-zinc-100 text-zinc-600 border border-zinc-200 text-[10px]">Chưa có CCCD</span>';

                const dangChon = inputKhach && String(inputKhach.value) === String(k.maKhach) ? ' dang-chon' : '';

                return (
                    '<div class="muc-lua-chon cursor-pointer flex items-center justify-between gap-3' + dangChon + '"' +
                    ' data-gia-tri="' + thoatHtml(k.maKhach) + '"' +
                    ' data-nhan="' + thoatHtml(nhan) + '">' +
                    '<div class="flex items-center gap-2.5 min-w-0">' +
                    taoAvatarHtml(k) +
                    '<div class="min-w-0">' +
                    '<div class="flex items-center gap-1.5 flex-wrap">' +
                    '<span class="font-semibold text-zinc-900 truncate">' + thoatHtml(hoTen) + '</span>' +
                    badgeQh + badgeTre +
                    '</div>' +
                    '<div class="text-[11px] text-zinc-500">' + thoatHtml(gioiTinh) + ' - ' + thoatHtml(ngaySinh) + '</div>' +
                    '</div>' +
                    '</div>' +
                    '<div class="text-right shrink-0">' + dongSdt + dongCccd + '</div>' +
                    '</div>'
                );
            })
            .join('');
    }

    function taiDanhSachKhachTheoHopDong(tuKhoa) {
        const vungMuc = khungHopChonKhach ? khungHopChonKhach.querySelector('.danh-sach-muc') : null;
        const thongBaoTrong = khungHopChonKhach ? khungHopChonKhach.querySelector('.thong-bao-khong-tim-thay') : null;

        if (!maHopDongHienTai) {
            if (soLuongKhachLienKetEl) soLuongKhachLienKetEl.textContent = '0';
            if (demKhachCoTheThem) demKhachCoTheThem.textContent = 'Chọn phòng trước để lọc người liên kết';
            dungLaiDanhSachKhach([], false);
            return;
        }

        const luotNay = ++maLuotTai;
        if (vungMuc) {
            vungMuc.innerHTML = '<div class="p-4 text-center text-xs text-zinc-400">Đang tải danh sách phù hợp...</div>';
        }
        if (thongBaoTrong) thongBaoTrong.classList.add('hidden');
        if (ghiChuGioiHan) ghiChuGioiHan.classList.add('hidden');

        const params = new URLSearchParams({
            maHopDong: maHopDongHienTai,
            phamVi: phamViHienTai,
            tuKhoa: String(tuKhoa || '').trim(),
            gioiHan: '20',
        });

        fetch('/khach-thue/danh-sach-chon?' + params.toString(), {
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        })
            .then(function (phanHoi) {
                return phanHoi.json();
            })
            .then(function (ketQua) {
                if (luotNay !== maLuotTai) return;
                const ds = ketQua && Array.isArray(ketQua.duLieu) ? ketQua.duLieu : [];
                const tongLienKet = Number((ketQua && ketQua.tongLienKet) || 0);
                if (soLuongKhachLienKetEl) soLuongKhachLienKetEl.textContent = String(tongLienKet);
                if (demKhachCoTheThem) {
                    demKhachCoTheThem.textContent = phamViHienTai === 'lien_ket'
                        ? tongLienKet + ' người có quan hệ sẵn'
                        : ds.length + (ketQua && ketQua.coThemKetQua ? '+' : '') + ' người ngoài phù hợp';
                }
                dungLaiDanhSachKhach(ds, Boolean(ketQua && ketQua.coThemKetQua));
            })
            .catch(function () {
                if (luotNay !== maLuotTai) return;
                if (vungMuc) {
                    vungMuc.innerHTML = '<div class="p-4 text-center text-xs text-red-600">Lỗi kết nối khi tải danh sách khách.</div>';
                }
            });
    }

    function hienThiThongTinPhong(maHopDong) {
        maHopDongHienTai = maHopDong ? String(maHopDong) : '';
        const p = maHopDongHienTai ? duLieuPhong[maHopDongHienTai] : null;
        capNhatNutThemNhanhTheoPhong(p);

        if (!khungPhong) return;
        if (!p) {
            khungPhong.innerHTML = '';
            khungPhong.classList.add('hidden');
            if (hopChonKhach) hopChonKhach.datLai(true);
            taiDanhSachKhachTheoHopDong('');
            return;
        }

        const dienTich = p.dienTich ? Number(p.dienTich) + ' m²' : '-';
        const tenDaiDien = p.nguoiDaiDien && p.nguoiDaiDien.hoTen ? p.nguoiDaiDien.hoTen : '-';
        const sdtDaiDien = p.nguoiDaiDien && p.nguoiDaiDien.soDienThoai ? p.nguoiDaiDien.soDienThoai : '';

        let htmlCuDan = '';
        if (Array.isArray(p.danhSachDangO) && p.danhSachDangO.length > 0) {
            htmlCuDan = '<div class="flex flex-wrap gap-1.5">' +
                p.danhSachDangO.map(function (cd) {
                    const nhanVaiTro = cd.laDaiDien ? 'Đại diện' : (cd.quanHe || 'Ở cùng');
                    const lopPill = cd.laDaiDien
                        ? 'bg-sky-50 border-sky-200 text-sky-900'
                        : 'bg-zinc-50 border-zinc-200 text-zinc-800';
                    return '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border text-[11px] ' + lopPill + '">' +
                        '<strong class="font-semibold">' + thoatHtml(cd.hoTen) + '</strong>' +
                        '<span class="opacity-70">(' + thoatHtml(nhanVaiTro) + ')</span></span>';
                }).join('') +
                '</div>';
        }

        khungPhong.innerHTML =
            '<div class="flex flex-wrap items-start justify-between gap-2 pb-2.5 border-b border-zinc-100">' +
            '<div>' +
            '<div class="flex items-center gap-2 flex-wrap">' +
            '<span class="font-bold text-zinc-900 text-xs">Phòng ' + thoatHtml(p.soPhong) + '</span>' +
            '<span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-semibold">' +
            'Còn trống ' + thoatHtml(p.soChoConTrong) + ' chỗ (' + thoatHtml(p.soNguoiHienTai) + '/' + thoatHtml(p.soNguoiToiDa) + ' người)</span>' +
            '</div>' +
            '<div class="text-[11px] text-zinc-500 mt-0.5">' + thoatHtml(p.tang + ' - ' + p.tenLoaiPhong + ' - ' + dienTich) + '</div>' +
            '</div>' +
            '<div class="text-[11px] text-zinc-700 font-medium tabular-nums">' + thoatHtml(dinhDangTien(p.giaThueChot)) + '/tháng</div>' +
            '</div>' +
            '<div class="text-[11px] text-zinc-600">Người đại diện: <strong class="text-zinc-900">' + thoatHtml(tenDaiDien) + '</strong>' +
            (sdtDaiDien ? ' <span class="tabular-nums text-zinc-500">(' + thoatHtml(sdtDaiDien) + ')</span>' : '') + '</div>' +
            (htmlCuDan ? '<div><div class="text-[11px] font-medium text-zinc-500 mb-1">Đang cư trú trong phòng</div>' + htmlCuDan + '</div>' : '');

        khungPhong.classList.remove('hidden');

        // Reset người chọn trước đó và mặc định lọc đúng những người có quan hệ với chủ hợp đồng
        phamViHienTai = 'lien_ket';
        capNhatGiaoDienTabPhamVi();
        const oTim = khungHopChonKhach ? khungHopChonKhach.querySelector('.o-nhap-tim-kiem') : null;
        if (oTim) oTim.value = '';
        if (hopChonKhach) hopChonKhach.datLai(true);
        taiDanhSachKhachTheoHopDong('');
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
        const k = maKhach ? duLieuKhach[String(maKhach)] : null;
        if (!k) {
            khungKhach.innerHTML = '';
            khungKhach.classList.add('hidden');
            return;
        }

        if (k.quanHeVoiNguoiChinh && inputQuanHe) {
            inputQuanHe.value = k.quanHeVoiNguoiChinh;
            dongBoChipQuanHe(k.quanHeVoiNguoiChinh);
        }

        const coSdt = String(k.soDienThoai || '').trim() !== '';
        const coCccd = String(k.soCCCD || '').trim() !== '';
        const sdt = coSdt ? thoatHtml(k.soDienThoai) : '<span class="text-zinc-400 italic font-normal">Chưa có</span>';
        const cccd = coCccd ? thoatHtml(k.soCCCD) : '<span class="text-zinc-400 italic font-normal">Chưa có CCCD (vẫn được ở cùng)</span>';

        const badgeDieuKien = '<span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-semibold">Có thể thêm ở cùng</span>';
        const badgeQh = k.quanHeVoiNguoiChinh
            ? '<span class="px-2 py-0.5 rounded-full bg-zinc-900 text-white text-[10px] font-medium">' + thoatHtml(k.quanHeVoiNguoiChinh) + '</span>'
            : '';

        let htmlAnhPhu = '';
        if (k.urlAnhCCCDMatTruoc || k.urlAnhCCCDMatSau) {
            htmlAnhPhu = '<div class="flex items-center gap-2 pt-1">' +
                (k.urlAnhCCCDMatTruoc ? '<button type="button" data-phong-to-anh="' + thoatHtml(k.urlAnhCCCDMatTruoc) + '" data-tieu-de-anh="CCCD mặt trước - ' + thoatHtml(k.hoTen) + '" class="px-2 py-1 rounded-lg border border-zinc-200 bg-zinc-50 hover:bg-zinc-100 text-[11px] font-medium text-zinc-700">Xem CCCD mặt trước</button>' : '') +
                (k.urlAnhCCCDMatSau ? '<button type="button" data-phong-to-anh="' + thoatHtml(k.urlAnhCCCDMatSau) + '" data-tieu-de-anh="CCCD mặt sau - ' + thoatHtml(k.hoTen) + '" class="px-2 py-1 rounded-lg border border-zinc-200 bg-zinc-50 hover:bg-zinc-100 text-[11px] font-medium text-zinc-700">Xem CCCD mặt sau</button>' : '') +
                '</div>';
        }

        khungKhach.innerHTML =
            '<div class="flex items-center justify-between gap-2 pb-2.5 border-b border-zinc-100">' +
            '<div class="flex items-center gap-2.5 min-w-0">' +
            taoAvatarHtml(k) +
            '<div class="min-w-0">' +
            '<div class="flex items-center gap-1.5 flex-wrap">' +
            '<span class="font-bold text-zinc-900 truncate">' + thoatHtml(k.hoTen) + '</span>' +
            badgeQh + badgeDieuKien +
            '</div>' +
            '<div class="text-[11px] text-zinc-500">' + thoatHtml((k.gioiTinhHienThi || 'Nam') + ' - ' + (k.ngaySinhHienThi || 'Chưa rõ')) + '</div>' +
            '</div>' +
            '</div>' +
            (k.urlChiTiet ? '<a href="' + thoatHtml(k.urlChiTiet) + '" target="_blank" rel="noopener noreferrer" class="text-[11px] font-medium text-sky-700 hover:underline shrink-0">Hồ sơ</a>' : '') +
            '</div>' +
            '<div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-[11px]">' +
            '<div class="bg-zinc-50 rounded-lg border border-zinc-200 px-3 py-2">' +
            '<div class="text-zinc-500 text-[10px]">Số điện thoại</div>' +
            '<div class="font-semibold text-zinc-900 tabular-nums mt-0.5">' + sdt + '</div>' +
            '</div>' +
            '<div class="bg-zinc-50 rounded-lg border border-zinc-200 px-3 py-2">' +
            '<div class="text-zinc-500 text-[10px]">Số CCCD</div>' +
            '<div class="font-semibold text-zinc-900 tabular-nums mt-0.5">' + cccd + '</div>' +
            '</div>' +
            '</div>' +
            htmlAnhPhu;

        khungKhach.classList.remove('hidden');
    }

    function khoiTaoHopChon(khungHopChon, cauHinh) {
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

        function dongBang() {
            if (bangChon) bangChon.classList.add('hidden');
            if (nutMo) nutMo.classList.remove('dang-mo');
        }

        function locCucBo(tuKhoa) {
            if (!danhSachMuc) return;
            const chuan = boDauTiengViet(tuKhoa);
            let soKhop = 0;
            danhSachMuc.querySelectorAll('.muc-lua-chon').forEach(function (muc) {
                const nguon = boDauTiengViet(muc.getAttribute('data-tim-kiem') || muc.textContent);
                const khop = !chuan || nguon.indexOf(chuan) !== -1;
                muc.classList.toggle('hidden', !khop);
                if (khop) soKhop += 1;
            });
            if (thongBaoTrong) thongBaoTrong.classList.toggle('hidden', soKhop > 0);
        }

        function moBang() {
            if (!bangChon) return;
            dongTatCaBangKhac();
            bangChon.classList.remove('hidden');
            if (nutMo) nutMo.classList.add('dang-mo');
            if (typeof cauHinh.khiMo === 'function') {
                cauHinh.khiMo();
            } else if (oTimKiem) {
                oTimKiem.value = '';
                locCucBo('');
            }
            if (oTimKiem) oTimKiem.focus();
        }

        function datLoi(coLoi) {
            if (nutMo) nutMo.classList.toggle('loi-hop-chon', Boolean(coLoi));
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
            if (coGoiCallback !== false && typeof cauHinh.khiDoi === 'function') {
                cauHinh.khiDoi('');
            }
        }

        function chonGiaTri(giaTri, nhanTuyChon) {
            const chuoi = giaTri !== null && giaTri !== undefined ? String(giaTri) : '';
            if (!chuoi) {
                datLai(true);
                return;
            }

            let nhanChon = nhanTuyChon || '';
            if (danhSachMuc) {
                danhSachMuc.querySelectorAll('.muc-lua-chon').forEach(function (muc) {
                    const khop = muc.getAttribute('data-gia-tri') === chuoi;
                    muc.classList.toggle('dang-chon', khop);
                    if (khop && !nhanChon) {
                        nhanChon = muc.getAttribute('data-nhan') || chuoi;
                    }
                });
            }

            if (!nhanChon) {
                datLai(true);
                return;
            }

            if (oAn) oAn.value = chuoi;
            if (nhanHienThi) {
                nhanHienThi.textContent = nhanChon;
                nhanHienThi.classList.remove('text-zinc-400');
                nhanHienThi.classList.add('text-zinc-900', 'font-medium');
            }
            datLoi(false);
            anLoiThem();
            dongBang();
            if (typeof cauHinh.khiDoi === 'function') {
                cauHinh.khiDoi(chuoi);
            }
        }

        if (nutMo) {
            nutMo.addEventListener('click', function (suKien) {
                suKien.preventDefault();
                suKien.stopPropagation();
                if (bangChon && !bangChon.classList.contains('hidden')) {
                    dongBang();
                } else {
                    moBang();
                }
            });
        }

        if (oTimKiem) {
            oTimKiem.addEventListener('input', function () {
                if (typeof cauHinh.khiTim === 'function') {
                    cauHinh.khiTim(this.value);
                } else {
                    locCucBo(this.value);
                }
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
                chonGiaTri(muc.getAttribute('data-gia-tri') || '', muc.getAttribute('data-nhan') || '');
            });
        }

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
            dangMo: function () {
                return Boolean(bangChon && !bangChon.classList.contains('hidden'));
            },
        };
    }

    const hopChonPhong = khoiTaoHopChon(khungHopChonPhong, {
        nhanMacDinh: 'Chọn phòng đang thuê còn chỗ trống...',
        khiDoi: function (maHopDong) {
            hienThiThongTinPhong(maHopDong);
        },
    });

    const hopChonKhach = khoiTaoHopChon(khungHopChonKhach, {
        nhanMacDinh: 'Chọn người có mối quan hệ với khách chính...',
        khiDoi: function (maKhach) {
            hienThiThongTinKhach(maKhach);
        },
        khiMo: function () {
            const oTim = khungHopChonKhach ? khungHopChonKhach.querySelector('.o-nhap-tim-kiem') : null;
            taiDanhSachKhachTheoHopDong(oTim ? oTim.value : '');
        },
        khiTim: function (tuKhoa) {
            clearTimeout(boHenGioTim);
            boHenGioTim = setTimeout(function () {
                taiDanhSachKhachTheoHopDong(tuKhoa);
            }, 220);
        },
    });

    cacNutPhamVi.forEach(function (nut) {
        nut.addEventListener('click', function (suKien) {
            suKien.preventDefault();
            suKien.stopPropagation();
            const phamViMoi = this.getAttribute('data-pham-vi-khach') || 'lien_ket';
            if (phamViMoi === phamViHienTai) return;
            phamViHienTai = phamViMoi;
            capNhatGiaoDienTabPhamVi();
            const oTim = khungHopChonKhach ? khungHopChonKhach.querySelector('.o-nhap-tim-kiem') : null;
            if (oTim) {
                oTim.value = '';
                oTim.focus();
            }
            taiDanhSachKhachTheoHopDong('');
        });
    });

    if (nutChuyenTimNguoiNgoai) {
        nutChuyenTimNguoiNgoai.addEventListener('click', function (suKien) {
            suKien.preventDefault();
            suKien.stopPropagation();
            phamViHienTai = 'nguoi_ngoai';
            capNhatGiaoDienTabPhamVi();
            const oTim = khungHopChonKhach ? khungHopChonKhach.querySelector('.o-nhap-tim-kiem') : null;
            if (oTim) oTim.focus();
            taiDanhSachKhachTheoHopDong(oTim ? oTim.value : '');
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
        if (inputQuanHe) {
            inputQuanHe.value = '';
            dongBoChipQuanHe('');
        }
        if (hopChonPhong) {
            if (maHopDongMacDinh) {
                hopChonPhong.chonGiaTri(String(maHopDongMacDinh));
            } else {
                hopChonPhong.datLai(true);
            }
        }
        if (noiDungModalThem) noiDungModalThem.scrollTop = 0;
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

    if (bieuMauThem) {
        bieuMauThem.addEventListener('submit', function (suKien) {
            anLoiThem();
            const thieuPhong = !inputHopDong || !inputHopDong.value;
            const thieuKhach = !inputKhach || !inputKhach.value;

            if (hopChonPhong) hopChonPhong.datLoi(thieuPhong);
            if (hopChonKhach) hopChonKhach.datLoi(thieuKhach);

            if (thieuPhong || thieuKhach) {
                suKien.preventDefault();
                const danhSachLoi = [];
                if (thieuPhong) danhSachLoi.push('Vui lòng chọn phòng đang thuê còn chỗ trống.');
                if (thieuKhach) danhSachLoi.push('Vui lòng chọn khách thuê sẽ ở cùng phòng.');
                hienThiLoiThem(danhSachLoi);
            }
        });
    }

    document.addEventListener('khach-thue:da-tao-nhanh', function (suKien) {
        const chiTiet = suKien.detail || {};
        const khachMoi = chiTiet.khachMoi;
        if (!khachMoi || !khachMoi.maKhach) return;
        if (chiTiet.selectId && chiTiet.selectId !== 'maKhachOCungThem') return;

        duLieuKhach[String(khachMoi.maKhach)] = khachMoi;
        const nhan = khachMoi.hoTen +
            (khachMoi.quanHeVoiNguoiChinh ? ' (' + khachMoi.quanHeVoiNguoiChinh + ')' : '') +
            (khachMoi.soDienThoai ? ' - ' + khachMoi.soDienThoai : '');

        if (hopChonKhach) {
            hopChonKhach.chonGiaTri(String(khachMoi.maKhach), nhan);
        }
        taiDanhSachKhachTheoHopDong('');
        hienThiThongBaoThemNhanhKhach('Đã tạo và chọn khách mới: ' + khachMoi.hoTen + '.');
    });

    document.addEventListener('click', function (suKien) {
        if (!suKien.target.closest('.hop-chon-tim-kiem')) {
            if (hopChonPhong) hopChonPhong.dongBang();
            if (hopChonKhach) hopChonKhach.dongBang();
        }
    });

    if (nutMoModal) {
        nutMoModal.addEventListener('click', function () {
            const khungDangChon = document.getElementById('khungChiTietKhachOCung');
            const maHdMacDinh = khungDangChon ? khungDangChon.getAttribute('data-khung-chi-tiet-hd') || '' : '';
            moModal(maHdMacDinh);
        });
    }

    document.querySelectorAll('[data-them-o-cung-hop-dong]').forEach(function (nut) {
        nut.addEventListener('click', function () {
            moModal(this.getAttribute('data-them-o-cung-hop-dong'));
        });
    });

    // Modal sửa quan hệ khách ở cùng
    const bieuMauSua = document.getElementById('bieuMauSuaOCung');
    const oHoTenSua = document.getElementById('hoTenOCungSua');
    const oQuanHeSua = document.getElementById('quanHeOCungSua');
    const oNgayVaoSua = document.getElementById('ngayVaoOOCungSua');

    document.querySelectorAll('[data-hanh-dong="sua-o-cung"]').forEach(function (nut) {
        nut.addEventListener('click', function () {
            if (bieuMauSua && modalSua) {
                bieuMauSua.action = '/khach-o-cung/' + this.getAttribute('data-ma-o-cung');
                if (oHoTenSua) oHoTenSua.value = this.getAttribute('data-ho-ten') || '';
                if (oQuanHeSua) oQuanHeSua.value = this.getAttribute('data-quan-he') || '';
                if (oNgayVaoSua) oNgayVaoSua.value = this.getAttribute('data-ngay-vao') || '';
                modalSua.classList.remove('modal-an');
                modalSua.classList.add('modal-hien');
                if (oQuanHeSua) oQuanHeSua.focus();
            }
        });
    });

    // Modal gỡ / xóa mối quan hệ khách ở cùng
    const modalGo = document.getElementById('modalGoKhachOCung');
    const bieuMauGo = document.getElementById('bieuMauGoOCung');
    const moTaGoOCung = document.getElementById('moTaGoOCung');
    const tenKhachChinhGo = document.getElementById('tenKhachChinhGoOCung');
    const oNgayRoiGo = document.getElementById('ngayRoiDiGoOCung');
    const oXoaNhapNham = document.getElementById('xoaDoNhapNhamOCung');
    const khungNgayRoiGo = document.getElementById('khungNgayRoiGoOCung');

    if (oXoaNhapNham && khungNgayRoiGo) {
        oXoaNhapNham.addEventListener('change', function () {
            khungNgayRoiGo.classList.toggle('opacity-50', this.checked);
            if (oNgayRoiGo) oNgayRoiGo.disabled = this.checked;
        });
    }

    document.querySelectorAll('[data-hanh-dong="go-o-cung"]').forEach(function (nut) {
        nut.addEventListener('click', function () {
            if (bieuMauGo && modalGo) {
                bieuMauGo.action = '/khach-o-cung/' + this.getAttribute('data-ma-o-cung');
                if (moTaGoOCung) {
                    moTaGoOCung.textContent = 'Gỡ ' + (this.getAttribute('data-ho-ten') || '') + ' khỏi danh sách ở cùng Phòng ' + (this.getAttribute('data-so-phong') || '');
                }
                if (tenKhachChinhGo) {
                    tenKhachChinhGo.textContent = this.getAttribute('data-ten-khach-chinh') || 'Khách đại diện';
                }
                if (oXoaNhapNham) oXoaNhapNham.checked = false;
                if (khungNgayRoiGo) khungNgayRoiGo.classList.remove('opacity-50');
                if (oNgayRoiGo) {
                    oNgayRoiGo.disabled = false;
                    const ngayVao = this.getAttribute('data-ngay-vao') || '';
                    if (ngayVao) oNgayRoiGo.min = ngayVao;
                }
                modalGo.classList.remove('modal-an');
                modalGo.classList.add('modal-hien');
            }
        });
    });

    cacNutDong.forEach(function (nut) {
        nut.addEventListener('click', dongTatCaModal);
    });

    document.querySelectorAll('.hop-thoai-modal').forEach(function (modal) {
        modal.addEventListener('click', function (suKien) {
            if (suKien.target === modal) dongTatCaModal();
        });
    });

    document.addEventListener('keydown', function (suKien) {
        if (suKien.key === 'Escape') {
            if (modalPhu && modalPhu.classList.contains('modal-hien')) return;
            if ((hopChonPhong && hopChonPhong.dangMo()) || (hopChonKhach && hopChonKhach.dangMo())) {
                if (hopChonPhong) hopChonPhong.dongBang();
                if (hopChonKhach) hopChonKhach.dongBang();
                return;
            }
            dongTatCaModal();
        }
    });
});
