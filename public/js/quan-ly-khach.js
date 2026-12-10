document.addEventListener('DOMContentLoaded', function () {
    function thoatHtml(giaTri) {
        if (giaTri === null || giaTri === undefined) return '';
        return String(giaTri)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    const modalThem = document.getElementById('modalThemKhach');
    const nutMoThem = document.getElementById('nutMoThemKhach');
    const cacNutDongModal = document.querySelectorAll('[data-dong-modal]');

    function dongTatCaModal() {
        document.querySelectorAll('.hop-thoai-modal').forEach(function (modal) {
            modal.classList.remove('modal-hien');
            modal.classList.add('modal-an');
        });
    }

    // Quản lý danh sách dòng mối quan hệ nhiều-nhiều khi tạo hồ sơ khách mới
    const khungQuanHeThem = document.getElementById('khungMoiQuanHeThem');
    const nutThemDongQuanHe = document.getElementById('nutThemDongQuanHe');
    const dsDongQuanHe = document.getElementById('danhSachDongQuanHeThem');
    const ghiChuChuaCoQh = document.getElementById('ghiChuChuaCoQuanHeThem');
    let chiSoDongQh = 0;
    let danhSachLoaiQuanHe = ['Con', 'Cha', 'Mẹ', 'Vợ', 'Chồng', 'Anh/Chị', 'Em', 'Bạn bè', 'Bạn cùng phòng', 'Đồng nghiệp', 'Khác'];

    if (khungQuanHeThem && khungQuanHeThem.dataset.loaiQuanHe) {
        try {
            const parsed = JSON.parse(khungQuanHeThem.dataset.loaiQuanHe);
            if (Array.isArray(parsed) && parsed.length > 0) {
                danhSachLoaiQuanHe = parsed;
            }
        } catch (e) {
            // Giữ nguyên danh sách gợi ý mặc định nếu JSON không hợp lệ
        }
    }

    function capNhatGhiChuQuanHe() {
        if (!dsDongQuanHe || !ghiChuChuaCoQh) return;
        const soDong = dsDongQuanHe.querySelectorAll('[data-dong-quan-he]').length;
        ghiChuChuaCoQh.classList.toggle('hidden', soDong > 0);
    }

    function themDongQuanHeMoi() {
        if (!dsDongQuanHe) return;
        const idx = chiSoDongQh++;
        const tuyChonHtml = danhSachLoaiQuanHe
            .map(function (loai) {
                return '<option value="' + thoatHtml(loai) + '">' + thoatHtml(loai) + '</option>';
            })
            .join('');

        const dong = document.createElement('div');
        dong.setAttribute('data-dong-quan-he', String(idx));
        dong.className = 'grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-start bg-white p-3 rounded-xl border border-zinc-200';
        dong.innerHTML =
            '<div class="sm:col-span-6 relative" data-bo-tim-khach-don data-chi-chua-dang-o="0" data-tai-khi-mo="1">' +
                '<label class="block text-[11px] font-medium text-zinc-600 mb-1">Khách liên kết</label>' +
                '<input type="hidden" name="moiQuanHe[' + idx + '][maKhachLienKet]" data-gia-tri-ma-khach value="">' +
                '<input type="text" data-o-go-tim-khach placeholder="Gõ họ tên, SĐT hoặc CCCD..." class="w-full">' +
                '<div data-the-da-chon class="hidden items-center justify-between gap-2">' +
                    '<span data-nhan-da-chon class="text-xs font-medium text-zinc-900 truncate"></span>' +
                    '<button type="button" data-bo-chon-khach class="nut-bo-chon-khach" aria-label="Bỏ chọn khách">' +
                        '<svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">' +
                            '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>' +
                        '</svg>' +
                    '</button>' +
                '</div>' +
                '<div data-ket-qua-tim-khach class="hidden absolute left-0 right-0 z-50 mt-1 bg-white max-h-44 overflow-y-auto"></div>' +
            '</div>' +
            '<div class="sm:col-span-4">' +
                '<label class="block text-[11px] font-medium text-zinc-600 mb-1">Khách mới là</label>' +
                '<select name="moiQuanHe[' + idx + '][loaiQuanHe]" class="w-full">' +
                    tuyChonHtml +
                '</select>' +
            '</div>' +
            '<div class="sm:col-span-2 sm:pt-[22px] flex justify-end">' +
                '<button type="button" data-xoa-dong-quan-he ' +
                    'class="w-full h-[38px] px-2.5 rounded-lg border border-zinc-200 bg-white text-red-700 hover:bg-red-50 hover:border-red-200 text-xs font-medium transition-colors">' +
                    'Xóa' +
                '</button>' +
            '</div>';

        dsDongQuanHe.appendChild(dong);
        const boTim = dong.querySelector('[data-bo-tim-khach-don]');
        if (boTim && typeof window.TimKhachApi !== 'undefined') {
            window.TimKhachApi.khoiTaoOChonKhachDon(boTim);
        }
        capNhatGhiChuQuanHe();
    }

    if (nutThemDongQuanHe) {
        nutThemDongQuanHe.addEventListener('click', themDongQuanHeMoi);
    }

    if (dsDongQuanHe) {
        dsDongQuanHe.addEventListener('click', function (suKien) {
            const nutXoa = suKien.target.closest('[data-xoa-dong-quan-he]');
            if (!nutXoa) return;
            const dong = nutXoa.closest('[data-dong-quan-he]');
            if (dong) dong.remove();
            capNhatGhiChuQuanHe();
        });
    }

    if (nutMoThem && modalThem) {
        nutMoThem.addEventListener('click', function () {
            const formThem = modalThem.querySelector('form');
            if (formThem) {
                formThem.reset();
                if (typeof window.datLaiXemTruocAnh === 'function') {
                    window.datLaiXemTruocAnh(formThem);
                }
            }
            if (dsDongQuanHe) {
                dsDongQuanHe.innerHTML = '';
                capNhatGhiChuQuanHe();
            }
            if (vungThongTinTaiKhoan) {
                vungThongTinTaiKhoan.classList.add('hidden');
            }
            modalThem.classList.remove('modal-an');
            modalThem.classList.add('modal-hien');
            const oHoTen = document.getElementById('hoTenThem');
            if (oHoTen) oHoTen.focus();
        });
    }

    cacNutDongModal.forEach(function (nut) {
        nut.addEventListener('click', function () {
            dongTatCaModal();
        });
    });

    document.querySelectorAll('.hop-thoai-modal').forEach(function (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) {
                dongTatCaModal();
            }
        });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            dongTatCaModal();
        }
    });

    document.querySelectorAll('[data-dong-thong-bao]').forEach(function (nut) {
        nut.addEventListener('click', function () {
            const hop = this.closest('.hop-thong-bao');
            if (hop) hop.remove();
        });
    });

    const hopTaoTaiKhoan = document.getElementById('taoTaiKhoanThem');
    const vungThongTinTaiKhoan = document.getElementById('vungThongTinTaiKhoanThem');
    const oEmailThem = document.getElementById('emailThem');
    const oMatKhauThem = document.getElementById('matKhauThem');

    if (hopTaoTaiKhoan && vungThongTinTaiKhoan) {
        hopTaoTaiKhoan.addEventListener('change', function () {
            if (this.checked) {
                vungThongTinTaiKhoan.classList.remove('hidden');
                if (oEmailThem) oEmailThem.setAttribute('required', 'required');
                if (oMatKhauThem) oMatKhauThem.setAttribute('required', 'required');
            } else {
                vungThongTinTaiKhoan.classList.add('hidden');
                if (oEmailThem) oEmailThem.removeAttribute('required');
                if (oMatKhauThem) oMatKhauThem.removeAttribute('required');
            }
        });
    }

    // MODAL SỬA KHÁCH THUÊ
    const modalSua = document.getElementById('modalSuaKhach');
    const bieuMauSua = document.getElementById('bieuMauSuaKhach');
    const oHoTenSua = document.getElementById('hoTenSua');
    const oGioiTinhSua = document.getElementById('gioiTinhSua');
    const oNgaySinhSua = document.getElementById('ngaySinhSua');
    const oCCCDSua = document.getElementById('soCCCDSua');
    const oNgayCapCCCDSua = document.getElementById('ngayCapCCCDSua');
    const oNoiCapCCCDSua = document.getElementById('noiCapCCCDSua');
    const oDienThoaiSua = document.getElementById('soDienThoaiSua');
    const oDiaChiSua = document.getElementById('diaChiSua');
    const oBienSoXeSua = document.getElementById('bienSoXeSua');
    const oNgheNghiepSua = document.getElementById('ngheNghiepSua');
    const oNguoiKhanCapSua = document.getElementById('nguoiLienHeKhanCapSua');
    const oSdtKhanCapSua = document.getElementById('sdtKhanCapSua');
    const oQuanHeKhanCapSua = document.getElementById('quanHeKhanCapSua');
    const oTamTruSua = document.getElementById('daDangKyTamTruSua');

    document.querySelectorAll('[data-hanh-dong="sua-khach"]').forEach(function (nut) {
        nut.addEventListener('click', function () {
            const maKhach = this.getAttribute('data-ma-khach');
            const hoTen = this.getAttribute('data-ho-ten') || '';
            const gioiTinh = this.getAttribute('data-gioi-tinh') || 'NAM';
            const ngaySinh = this.getAttribute('data-ngay-sinh') || '';
            const soCCCD = this.getAttribute('data-so-cccd') || '';
            const ngayCapCCCD = this.getAttribute('data-ngay-cap-cccd') || '';
            const noiCapCCCD = this.getAttribute('data-noi-cap-cccd') || 'Cục CSQLHC về TTXH';
            const soDienThoai = this.getAttribute('data-so-dien-thoai') || '';
            const diaChi = this.getAttribute('data-dia-chi') || '';
            const bienSoXe = this.getAttribute('data-bien-so-xe') || '';
            const ngheNghiep = this.getAttribute('data-nghe-nghiep') || '';
            const nguoiKhanCap = this.getAttribute('data-nguoi-khan-cap') || '';
            const sdtKhanCap = this.getAttribute('data-sdt-khan-cap') || '';
            const quanHeKhanCap = this.getAttribute('data-quan-he-khan-cap') || '';
            const tamTru = this.getAttribute('data-tam-tru') === '1';

            if (bieuMauSua && modalSua) {
                bieuMauSua.action = '/khach-thue/' + maKhach;
                if (oHoTenSua) oHoTenSua.value = hoTen;
                if (oGioiTinhSua) oGioiTinhSua.value = gioiTinh;
                if (oNgaySinhSua) oNgaySinhSua.value = ngaySinh;
                if (oCCCDSua) oCCCDSua.value = soCCCD;
                if (oNgayCapCCCDSua) oNgayCapCCCDSua.value = ngayCapCCCD;
                if (oNoiCapCCCDSua) oNoiCapCCCDSua.value = noiCapCCCD;
                if (oDienThoaiSua) oDienThoaiSua.value = soDienThoai;
                if (oDiaChiSua) oDiaChiSua.value = diaChi;
                if (oBienSoXeSua) oBienSoXeSua.value = bienSoXe;
                if (oNgheNghiepSua) oNgheNghiepSua.value = ngheNghiep;
                if (oNguoiKhanCapSua) oNguoiKhanCapSua.value = nguoiKhanCap;
                if (oSdtKhanCapSua) oSdtKhanCapSua.value = sdtKhanCap;
                if (oQuanHeKhanCapSua) oQuanHeKhanCapSua.value = quanHeKhanCap;
                if (oTamTruSua) oTamTruSua.checked = tamTru;

                if (typeof window.ganAnhHienTai === 'function') {
                    window.ganAnhHienTai(modalSua.querySelector('[data-nhom-tai-anh="anhChanDung"]'), this.getAttribute('data-url-chan-dung') || '');
                    window.ganAnhHienTai(modalSua.querySelector('[data-nhom-tai-anh="anhCCCDMatTruoc"]'), this.getAttribute('data-url-cccd-truoc') || '');
                    window.ganAnhHienTai(modalSua.querySelector('[data-nhom-tai-anh="anhCCCDMatSau"]'), this.getAttribute('data-url-cccd-sau') || '');
                }

                modalSua.classList.remove('modal-an');
                modalSua.classList.add('modal-hien');
                if (oHoTenSua) oHoTenSua.focus();
            }
        });
    });

    const modalKhoaKB = document.getElementById('modalKhoaKhaiBao');
    const bieuMauKhoaKB = document.getElementById('bieuMauKhoaKhaiBao');
    const tenKhachKhoaKB = document.getElementById('tenKhachKhoaKhaiBao');

    document.querySelectorAll('[data-hanh-dong="mo-khoa-khai-bao"]').forEach(function (nut) {
        nut.addEventListener('click', function () {
            const maKhach = this.getAttribute('data-ma-khach');
            const hoTen = this.getAttribute('data-ho-ten') || '';
            if (bieuMauKhoaKB && modalKhoaKB) {
                if (maKhach) bieuMauKhoaKB.action = '/khach-thue/' + maKhach + '/quyen-khai-bao';
                if (tenKhachKhoaKB) tenKhachKhoaKB.textContent = hoTen;
                modalKhoaKB.classList.remove('modal-an');
                modalKhoaKB.classList.add('modal-hien');
            }
        });
    });

    const modalCapTK = document.getElementById('modalCapTaiKhoan');
    const bieuMauCapTK = document.getElementById('bieuMauCapTaiKhoan');
    const nhanTenKhachCapTK = document.getElementById('nhanTenKhachCapTK');

    document.querySelectorAll('[data-hanh-dong="cap-tai-khoan"]').forEach(function (nut) {
        nut.addEventListener('click', function () {
            const maKhach = this.getAttribute('data-ma-khach');
            const hoTen = this.getAttribute('data-ho-ten');

            if (bieuMauCapTK && modalCapTK) {
                bieuMauCapTK.action = '/khach-thue/' + maKhach + '/cap-tai-khoan';
                if (nhanTenKhachCapTK) nhanTenKhachCapTK.textContent = hoTen;

                modalCapTK.classList.remove('modal-an');
                modalCapTK.classList.add('modal-hien');
                const oEmail = document.getElementById('emailCapMoi');
                if (oEmail) oEmail.focus();
            }
        });
    });

    const modalXoa = document.getElementById('modalXacNhanXoaKhach');
    const bieuMauXoa = document.getElementById('bieuMauXoaKhach');
    const nhanTenKhachXoa = document.getElementById('nhanTenKhachXoa');

    document.querySelectorAll('[data-hanh-dong="xoa-khach"]').forEach(function (nut) {
        nut.addEventListener('click', function () {
            const maKhach = this.getAttribute('data-ma-khach');
            const hoTen = this.getAttribute('data-ho-ten');

            if (bieuMauXoa && modalXoa) {
                bieuMauXoa.action = '/khach-thue/' + maKhach;
                if (nhanTenKhachXoa) nhanTenKhachXoa.textContent = hoTen;

                modalXoa.classList.remove('modal-an');
                modalXoa.classList.add('modal-hien');
            }
        });
    });

    // MODAL CHI TIẾT KHÁCH THUÊ
    const modalChiTiet = document.getElementById('modalChiTietKhach');
    const tieuDeChiTiet = document.getElementById('chiTietTenKhach');
    const noiDungChiTiet = document.getElementById('noiDungChiTietKhach');

    document.querySelectorAll('[data-hanh-dong="xem-chi-tiet"]').forEach(function (nut) {
        nut.addEventListener('click', function () {
            const maKhach = this.getAttribute('data-ma-khach');
            if (!modalChiTiet || !noiDungChiTiet) return;

            modalChiTiet.classList.remove('modal-an');
            modalChiTiet.classList.add('modal-hien');
            noiDungChiTiet.innerHTML = '<div class="py-12 text-center text-sm text-zinc-500">Đang tải hồ sơ khách thuê...</div>';

            fetch('/khach-thue/' + maKhach, {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            })
                .then(function (response) {
                    return response.json();
                })
                .then(function (ketQua) {
                    if (!ketQua.thanhCong) {
                        noiDungChiTiet.innerHTML = '<div class="py-6 text-center text-sm text-red-600">Không tìm thấy thông tin khách thuê.</div>';
                        return;
                    }

                    const k = ketQua.duLieu;
                    if (tieuDeChiTiet) tieuDeChiTiet.textContent = k.hoTen || 'Chi tiết khách thuê';

                    let htmlTaiKhoan = k.nguoi_dung
                        ? '<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">' + thoatHtml(k.nguoi_dung.email) + '</span>'
                        : '<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-amber-50 text-amber-700 border border-amber-200">Chưa có tài khoản</span>';

                    if (k.choPhepTuKhaiBao === false) {
                        htmlTaiKhoan += ' <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-red-50 text-red-700 border border-red-200">Khóa khai báo</span>';
                    }

                    const tenGioiTinh = k.gioiTinh === 'NU' ? 'Nữ' : (k.gioiTinh === 'KHAC' ? 'Khác' : 'Nam');
                    const ngaySinhHienThi = k.ngaySinhHienThi || 'Chưa cập nhật';
                    const ngayCapHienThi = k.ngayCapCCCDHienThi || 'Chưa rõ';
                    const noiCapHienThi = k.noiCapCCCD || 'Cục CSQLHC về TTXH';
                    const badgeTamTru = k.daDangKyTamTru
                        ? '<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">Đã đăng ký tạm trú</span>'
                        : '<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-red-50 text-red-700 border border-red-200">Chưa đăng ký tạm trú</span>';

                    function theAnhHtml(url, nhan) {
                        if (!url) {
                            return '<div class="bg-white border border-dashed border-zinc-200 rounded-lg p-2 text-center"><div class="h-16 flex items-center justify-center text-[10px] text-zinc-400">Chưa có</div><div class="text-[10px] text-zinc-500 mt-1">' + thoatHtml(nhan) + '</div></div>';
                        }
                        return '<div class="bg-white border border-zinc-200 rounded-lg p-1.5 text-center">' +
                            '<img src="' + thoatHtml(url) + '" alt="' + thoatHtml(nhan) + '" data-phong-to-anh="' + thoatHtml(url) + '" data-tieu-de-anh="' + thoatHtml(nhan + ' - ' + (k.hoTen || '')) + '" class="h-16 w-full object-cover rounded cursor-zoom-in">' +
                            '<div class="text-[10px] text-zinc-600 mt-1">' + thoatHtml(nhan) + '</div>' +
                            '</div>';
                    }

                    const htmlHinhAnh = '<div class="grid grid-cols-3 gap-2.5">' +
                        theAnhHtml(k.urlAnhChanDung, 'Chân dung') +
                        theAnhHtml(k.urlAnhCCCDMatTruoc, 'CCCD mặt trước') +
                        theAnhHtml(k.urlAnhCCCDMatSau, 'CCCD mặt sau') +
                        '</div>';

                    const dsQh = Array.isArray(ketQua.danhSachMoiQuanHe) ? ketQua.danhSachMoiQuanHe : [];
                    let htmlQuanHe = '';
                    if (dsQh.length > 0) {
                        htmlQuanHe = '<div class="flex flex-wrap gap-1.5">' +
                            dsQh.map(function (qh) {
                                return '<a href="' + thoatHtml(qh.urlChiTiet) + '" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-white border border-zinc-200 hover:border-zinc-400 text-[11px] text-zinc-800">' +
                                    '<strong class="font-semibold">' + thoatHtml(qh.hoTen) + '</strong>' +
                                    '<span class="text-zinc-500">(' + thoatHtml(qh.loaiQuanHe) + ')</span>' +
                                    '</a>';
                            }).join('') +
                            '</div>';
                    } else {
                        htmlQuanHe = '<span class="text-[11px] text-zinc-400 italic">Chưa liên kết mối quan hệ nào.</span>';
                    }

                    let htmlHopDong = '';
                    const ttp = ketQua.thongTinPhong;

                    if (ttp && ttp.phongTro) {
                        const hd = ttp.hopDong;
                        const phong = ttp.phongTro.soPhong || 'Không rõ';
                        const giaThueDinhDang = hd ? new Intl.NumberFormat('vi-VN').format(hd.giaThueChot) + ' đ' : 'Chưa có';
                        const tienCocDinhDang = hd ? new Intl.NumberFormat('vi-VN').format(hd.tienDatCoc) + ' đ' : 'Chưa có';
                        const loaiPhong = (ttp.phongTro.loai_phong && ttp.phongTro.loai_phong.tenLoaiPhong) || 'Chưa phân loại';
                        const sucChua = ttp.phongTro.soNguoiToiDa || 1;
                        const soNguoiO = hd ? (hd.soLuongNguoi || 1) : 1;
                        const badgeVaiTro = ttp.laDaiDien
                            ? '<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">Người đại diện hợp đồng</span>'
                            : '<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">Người ở cùng phòng</span>';

                        let thongTinPhu = '';
                        if (ttp.laDaiDien) {
                            const banOCung = (hd && hd.cu_tru_hien_tai)
                                ? hd.cu_tru_hien_tai.filter(function (ct) { return Number(ct.maKhach) !== Number(k.maKhach); })
                                : [];
                            if (banOCung.length > 0) {
                                thongTinPhu += '<div class="mt-3 pt-3 border-t border-sky-200/60">' +
                                    '<div class="text-[11px] font-semibold text-zinc-700 mb-2 uppercase">Người ở cùng (' + banOCung.length + ' người):</div>' +
                                    '<div class="space-y-1.5">' +
                                    banOCung.map(function (ct) {
                                        const ban = ct.khach_thue || {};
                                        const tenBan = ban.hoTen || 'Chưa rõ';
                                        const sdtBan = ban.soDienThoai || 'Chưa có SĐT';
                                        return '<div class="flex items-center justify-between p-2 rounded bg-white/80 border border-zinc-200 text-xs">' +
                                            '<div><span class="font-medium text-zinc-900">' + thoatHtml(tenBan) + '</span> <span class="text-zinc-500 text-[11px]">(' + thoatHtml(ct.quanHeVoiNguoiKy || 'Ở cùng') + ')</span></div>' +
                                            '<div class="text-zinc-500 text-[11px] tabular-nums">' + thoatHtml(sdtBan) + '</div>' +
                                            '</div>';
                                    }).join('') +
                                    '</div></div>';
                            }
                        } else {
                            const tenDaiDien = (ttp.nguoiDaiDien && ttp.nguoiDaiDien.hoTen) ? ttp.nguoiDaiDien.hoTen : 'Chưa rõ';
                            const sdtDaiDien = (ttp.nguoiDaiDien && ttp.nguoiDaiDien.soDienThoai) ? ttp.nguoiDaiDien.soDienThoai : '';
                            thongTinPhu = '<div class="mt-3 pt-3 border-t border-sky-200/60 p-2.5 rounded bg-white/80 border border-zinc-200 text-xs">' +
                                '<div><span class="text-zinc-500">Người đại diện:</span> <strong class="text-zinc-900">' + thoatHtml(tenDaiDien) + '</strong>' + (sdtDaiDien ? ' - ' + thoatHtml(sdtDaiDien) : '') + '</div>' +
                                '<div><span class="text-zinc-500">Mối quan hệ:</span> <span class="text-zinc-800 font-medium">' + thoatHtml(ttp.quanHe || 'Bạn cùng phòng') + '</span></div>' +
                                '</div>';
                        }

                        htmlHopDong = '<div class="rounded-xl border border-sky-200 bg-sky-50/40 p-4">' +
                            '<div class="flex items-center justify-between mb-3 pb-2 border-b border-sky-200/60">' +
                            '<div>' +
                            '<div class="text-xs font-semibold text-sky-950 uppercase">Đang ở phòng ' + thoatHtml(phong) + '</div>' +
                            '<div class="text-[11px] text-zinc-500">Loại phòng: ' + thoatHtml(loaiPhong) + '</div>' +
                            '</div>' +
                            badgeVaiTro +
                            '</div>' +
                            '<div class="grid grid-cols-2 gap-3 text-xs">' +
                            '<div><span class="text-zinc-500 block">Quy mô hiện tại:</span><strong class="text-zinc-900">' + thoatHtml(soNguoiO + ' / ' + sucChua) + ' người</strong></div>' +
                            '<div><span class="text-zinc-500 block">Giá thuê chốt:</span><strong class="text-zinc-900 tabular-nums">' + thoatHtml(giaThueDinhDang) + '/tháng</strong></div>' +
                            '<div><span class="text-zinc-500 block">Tiền đặt cọc:</span><strong class="text-zinc-800 tabular-nums">' + thoatHtml(tienCocDinhDang) + '</strong></div>' +
                            '<div><span class="text-zinc-500 block">Hồ sơ đầy đủ:</span><a href="/khach-thue/' + thoatHtml(k.maKhach) + '" class="text-sky-700 font-semibold hover:underline">Mở trang hồ sơ &rarr;</a></div>' +
                            '</div>' +
                            thongTinPhu +
                            '</div>';
                    } else {
                        htmlHopDong = '<div class="rounded-xl border border-zinc-200 bg-zinc-50 p-5 text-center text-xs text-zinc-500 space-y-1.5">' +
                            '<div>Khách hiện chưa cư trú tại phòng nào.</div>' +
                            '<a href="/khach-thue/' + thoatHtml(k.maKhach) + '" class="inline-block text-sky-700 font-semibold hover:underline">Mở trang hồ sơ &amp; quản lý quan hệ &rarr;</a>' +
                            '</div>';
                    }

                    let htmlLichSu = '';
                    if (k.lich_su_cu_tru && k.lich_su_cu_tru.length > 0) {
                        htmlLichSu = '<div><div class="text-xs font-semibold text-zinc-900 uppercase mb-2">Lịch sử cư trú</div>' +
                            '<div class="overflow-hidden rounded-xl border border-zinc-200">' +
                            '<table class="min-w-full divide-y divide-zinc-200 text-xs">' +
                            '<thead class="bg-zinc-50 text-zinc-500 text-left font-medium"><tr><th class="px-3 py-2">Phòng</th><th class="px-3 py-2">Vai trò</th><th class="px-3 py-2 text-right">Trạng thái</th></tr></thead>' +
                            '<tbody class="divide-y divide-zinc-200 bg-white">' +
                            k.lich_su_cu_tru.map(function (ct) {
                                const tenPhong = (ct.hop_dong && ct.hop_dong.phong_tro) ? ct.hop_dong.phong_tro.soPhong : 'P.?';
                                const trangThaiCT = !ct.ngayRoiDi
                                    ? '<span class="text-emerald-700 font-medium">Đang ở</span>'
                                    : '<span class="text-zinc-500">Đã rời đi</span>';
                                return '<tr><td class="px-3 py-2 font-medium text-zinc-900">Phòng ' + thoatHtml(tenPhong) + '</td><td class="px-3 py-2 text-zinc-700">' + thoatHtml(ct.quanHeVoiNguoiKy || 'Cư trú') + '</td><td class="px-3 py-2 text-right">' + trangThaiCT + '</td></tr>';
                            }).join('') +
                            '</tbody></table></div></div>';
                    } else {
                        htmlLichSu = '<div class="rounded-xl border border-zinc-200 bg-zinc-50 p-4 text-center text-xs text-zinc-400 italic">Chưa có lịch sử cư trú nào.</div>';
                    }

                    noiDungChiTiet.innerHTML =
                        '<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 text-xs">' +
                            '<div class="bg-zinc-50 p-4 rounded-xl border border-zinc-200 space-y-3.5">' +
                                '<div class="flex items-center justify-between pb-2.5 border-b border-zinc-200">' +
                                    '<span class="font-semibold text-zinc-800 uppercase tracking-wider text-[11px]">1. Thông tin cá nhân &amp; CCCD</span>' +
                                    badgeTamTru +
                                '</div>' +
                                htmlHinhAnh +
                                '<div class="grid grid-cols-2 gap-3">' +
                                    '<div class="bg-white p-2.5 rounded-lg border border-zinc-200"><span class="text-zinc-500 block text-[11px]">Giới tính &amp; Ngày sinh</span><strong class="text-zinc-900">' + thoatHtml(tenGioiTinh + ' - ' + ngaySinhHienThi) + '</strong></div>' +
                                    '<div class="bg-white p-2.5 rounded-lg border border-zinc-200"><span class="text-zinc-500 block text-[11px]">Số điện thoại</span><strong class="text-zinc-900 tabular-nums">' + thoatHtml(k.soDienThoai || 'Chưa có') + '</strong></div>' +
                                    '<div class="bg-white p-2.5 rounded-lg border border-zinc-200"><span class="text-zinc-500 block text-[11px]">Số CCCD (12 số)</span><strong class="text-zinc-900 tabular-nums">' + thoatHtml(k.soCCCD || 'Chưa có CCCD') + '</strong></div>' +
                                    '<div class="bg-white p-2.5 rounded-lg border border-zinc-200"><span class="text-zinc-500 block text-[11px]">Ngày cấp &amp; Nơi cấp</span><strong class="text-zinc-800">' + thoatHtml(ngayCapHienThi + ' (' + noiCapHienThi + ')') + '</strong></div>' +
                                '</div>' +
                                '<div class="grid grid-cols-2 gap-3">' +
                                    '<div class="bg-white p-2.5 rounded-lg border border-zinc-200"><span class="text-zinc-500 block text-[11px]">Nghề nghiệp / Đơn vị</span><strong class="text-zinc-800">' + thoatHtml(k.ngheNghiep || 'Chưa cập nhật') + '</strong></div>' +
                                    '<div class="bg-white p-2.5 rounded-lg border border-zinc-200"><span class="text-zinc-500 block text-[11px]">Tài khoản</span><div class="mt-0.5">' + htmlTaiKhoan + '</div></div>' +
                                '</div>' +
                                '<div class="bg-white p-2.5 rounded-lg border border-zinc-200"><span class="text-zinc-500 block text-[11px]">Địa chỉ thường trú</span><strong class="text-zinc-800">' + thoatHtml(k.diaChi || 'Chưa cập nhật') + '</strong></div>' +
                            '</div>' +
                            '<div class="space-y-4">' +
                                htmlHopDong +
                                '<div class="rounded-xl border border-zinc-200 bg-zinc-50 p-4 space-y-2">' +
                                    '<div class="text-[11px] font-semibold text-zinc-800 uppercase tracking-wider">Mối quan hệ liên kết (' + dsQh.length + ')</div>' +
                                    htmlQuanHe +
                                '</div>' +
                                htmlLichSu +
                            '</div>' +
                        '</div>';
                })
                .catch(function () {
                    noiDungChiTiet.innerHTML = '<div class="py-6 text-center text-sm text-red-600">Lỗi kết nối khi tải hồ sơ khách.</div>';
                });
        });
    });

    document.querySelectorAll('.hop-thong-bao').forEach(function (thongBao) {
        setTimeout(function () {
            thongBao.style.transition = 'opacity 0.4s ease-out';
            thongBao.style.opacity = '0';
            setTimeout(function () {
                thongBao.remove();
            }, 400);
        }, 5000);
    });
});
