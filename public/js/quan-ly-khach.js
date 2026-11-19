document.addEventListener('DOMContentLoaded', function () {
    const modalThem = document.getElementById('modalThemKhach');
    const nutMoThem = document.getElementById('nutMoThemKhach');
    const cacNutDongModal = document.querySelectorAll('[data-dong-modal]');

    function dongTatCaModal() {
        document.querySelectorAll('.hop-thoai-modal').forEach(function (modal) {
            modal.classList.remove('modal-hien');
            modal.classList.add('modal-an');
        });
    }

    if (nutMoThem && modalThem) {
        nutMoThem.addEventListener('click', function () {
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
            const hoTen = this.getAttribute('data-ho-ten');
            const gioiTinh = this.getAttribute('data-gioi-tinh') || 'NAM';
            const ngaySinh = this.getAttribute('data-ngay-sinh') || '';
            const soCCCD = this.getAttribute('data-so-cccd');
            const ngayCapCCCD = this.getAttribute('data-ngay-cap-cccd') || '';
            const noiCapCCCD = this.getAttribute('data-noi-cap-cccd') || 'Cục CSQLHC về TTXH';
            const soDienThoai = this.getAttribute('data-so-dien-thoai');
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

                modalSua.classList.remove('modal-an');
                modalSua.classList.add('modal-hien');
                if (oHoTenSua) oHoTenSua.focus();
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
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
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
                if (tieuDeChiTiet) tieuDeChiTiet.textContent = k.hoTen;

                let htmlTaiKhoan = '';
                if (k.nguoi_dung) {
                    htmlTaiKhoan = '<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">Đã có TK (' + k.nguoi_dung.email + ')</span>';
                } else {
                    htmlTaiKhoan = '<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-amber-50 text-amber-700 border border-amber-200">Chưa có tài khoản</span>';
                }

                const tenGioiTinh = k.gioiTinh === 'NU' ? 'Nữ' : (k.gioiTinh === 'KHAC' ? 'Khác' : 'Nam');
                const ngaySinhHienThi = k.ngaySinh || 'Chưa cập nhật';
                const ngayCapHienThi = k.ngayCapCCCD || 'Chưa rõ';
                const noiCapHienThi = k.noiCapCCCD || 'Cục CSQLHC về TTXH';
                const badgeTamTru = k.daDangKyTamTru
                    ? '<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">Đã đăng ký tạm trú</span>'
                    : '<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-red-50 text-red-700 border border-red-200">Chưa đăng ký tạm trú</span>';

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

                    let badgeVaiTro = '';
                    let thongTinPhu = '';

                    if (ttp.laDaiDien) {
                        badgeVaiTro = '<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">Người đại diện hợp đồng</span>';

                        // Danh sách người ở cùng phòng nếu có
                        const banOCung = (hd && hd.cu_tru_hien_tai)
                            ? hd.cu_tru_hien_tai.filter(function (ct) { return Number(ct.maKhach) !== Number(k.maKhach); })
                            : [];
                        if (banOCung.length > 0) {
                            thongTinPhu += '<div class="mt-3 pt-3 border-t border-sky-200/60">' +
                                '<div class="text-[11px] font-semibold text-zinc-700 mb-2 uppercase">Bạn cùng phòng (' + banOCung.length + ' người):</div>' +
                                '<div class="space-y-1.5">';
                            banOCung.forEach(function (ct) {
                                const ban = ct.khach_thue || {};
                                const tenBan = ban.hoTen || 'Chưa rõ';
                                const sdtBan = ban.soDienThoai || '';
                                thongTinPhu += '<div class="flex items-center justify-between p-2 rounded bg-white/70 border border-zinc-200 text-xs">' +
                                    '<div class="flex items-center gap-2">' +
                                    '<span class="w-6 h-6 rounded-full bg-zinc-800 text-white flex items-center justify-center font-bold text-[10px]">' + (tenBan ? tenBan.charAt(0) : '?') + '</span>' +
                                    '<div><span class="font-medium text-zinc-900">' + tenBan + '</span> <span class="text-zinc-500 text-[11px]">(' + (ct.quanHeVoiNguoiKy || ct.ghiChu || 'Bạn cùng phòng') + ')</span></div>' +
                                    '</div>' +
                                    '<div class="text-zinc-600 text-[11px]">' + sdtBan + '</div>' +
                                    '</div>';
                            });
                            thongTinPhu += '</div></div>';
                        }
                    } else {
                        badgeVaiTro = '<span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">Người ở cùng phòng</span>';
                        const tenDaiDien = (ttp.nguoiDaiDien && ttp.nguoiDaiDien.hoTen) ? ttp.nguoiDaiDien.hoTen : 'Chưa rõ';
                        const sdtDaiDien = (ttp.nguoiDaiDien && ttp.nguoiDaiDien.soDienThoai) ? ttp.nguoiDaiDien.soDienThoai : '';
                        thongTinPhu = '<div class="mt-3 pt-3 border-t border-sky-200/60 p-2.5 rounded bg-white/70 border border-zinc-200 text-xs">' +
                            '<div><span class="text-zinc-500">Người đại diện ký hợp đồng:</span> <strong class="text-zinc-900">' + tenDaiDien + '</strong>' + (sdtDaiDien ? ' - ' + sdtDaiDien : '') + '</div>' +
                            '<div><span class="text-zinc-500">Mối quan hệ:</span> <span class="text-zinc-800 font-medium">' + (ttp.quanHe || 'Bạn cùng phòng') + '</span></div>' +
                            '</div>';
                    }

                    htmlHopDong = '<div class="rounded-xl border border-sky-200 bg-sky-50/40 p-4">' +
                        '<div class="flex items-center justify-between mb-3 pb-2 border-b border-sky-200/60">' +
                        '<div>' +
                        '<div class="text-xs font-semibold text-sky-950 uppercase">Đang ở phòng ' + phong + '</div>' +
                        '<div class="text-[11px] text-zinc-500">Loại phòng: ' + loaiPhong + '</div>' +
                        '</div>' +
                        badgeVaiTro +
                        '</div>' +
                        '<div class="grid grid-cols-2 gap-3 text-xs">' +
                        '<div><span class="text-zinc-500 block">Quy mô hiện tại:</span><strong class="text-zinc-900">' + soNguoiO + ' / ' + sucChua + ' người</strong></div>' +
                        '<div><span class="text-zinc-500 block">Giá thuê chốt:</span><strong class="text-zinc-900 tabular-nums">' + giaThueDinhDang + '/tháng</strong></div>' +
                        '<div><span class="text-zinc-500 block">Tiền đặt cọc:</span><strong class="text-zinc-800 tabular-nums">' + tienCocDinhDang + '</strong></div>' +
                        '<div><span class="text-zinc-500 block">Thời gian thuê:</span><span class="text-zinc-800 tabular-nums">' + (hd ? hd.ngayBatDau : '') + ' ~ ' + (hd && hd.ngayKetThuc ? hd.ngayKetThuc : 'Đang thuê') + '</span></div>' +
                        '</div>' +
                        thongTinPhu +
                        '</div>';
                } else {
                    htmlHopDong = '<div class="rounded-xl border border-zinc-200 bg-zinc-50 p-5 text-center text-xs text-zinc-500">Khách hiện không có hợp đồng thuê phòng nào đang hiệu lực (chưa xếp phòng).</div>';
                }

                let htmlLichSu = '';
                if (k.lich_su_cu_tru && k.lich_su_cu_tru.length > 0) {
                    htmlLichSu = '<div><div class="text-xs font-semibold text-zinc-900 uppercase mb-2">Lịch sử cư trú</div>' +
                        '<div class="overflow-hidden rounded-xl border border-zinc-200">' +
                        '<table class="min-w-full divide-y divide-zinc-200 text-xs">' +
                        '<thead class="bg-zinc-50 text-zinc-500 text-left font-medium"><tr><th class="px-3 py-2">Phòng</th><th class="px-3 py-2">Thời gian</th><th class="px-3 py-2">Vai trò</th><th class="px-3 py-2 text-right">Trạng thái</th></tr></thead>' +
                        '<tbody class="divide-y divide-zinc-200 bg-white">';
                    k.lich_su_cu_tru.forEach(function (ct) {
                        const tenPhong = (ct.hop_dong && ct.hop_dong.phong_tro) ? ct.hop_dong.phong_tro.soPhong : 'P.?';
                        const trangThaiCT = !ct.ngayRoiDi
                            ? '<span class="text-emerald-700 font-medium">Đang ở</span>'
                            : '<span class="text-zinc-500">Đã rời đi</span>';
                        htmlLichSu += '<tr><td class="px-3 py-2 font-medium text-zinc-900">' + tenPhong + '</td><td class="px-3 py-2 text-zinc-600 tabular-nums">' + ct.ngayVaoO + ' ~ ' + (ct.ngayRoiDi || 'Hiện tại') + '</td><td class="px-3 py-2 text-zinc-700">' + (ct.quanHeVoiNguoiKy || ct.ghiChu || 'Cư trú') + '</td><td class="px-3 py-2 text-right">' + trangThaiCT + '</td></tr>';
                    });
                    htmlLichSu += '</tbody></table></div></div>';
                } else {
                    htmlLichSu = '<div class="rounded-xl border border-zinc-200 bg-zinc-50 p-4 text-center text-xs text-zinc-400 italic">Chưa có lịch sử cư trú nào.</div>';
                }

                noiDungChiTiet.innerHTML =
                    '<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 text-xs">' +
                        '<div class="bg-zinc-50 p-4 rounded-xl border border-zinc-200 space-y-3.5">' +
                            '<div class="flex items-center justify-between pb-2.5 border-b border-zinc-200">' +
                                '<span class="font-semibold text-zinc-800 uppercase tracking-wider text-[11px]">1. Thông tin cá nhân & CCCD</span>' +
                                badgeTamTru +
                            '</div>' +
                            '<div class="grid grid-cols-2 gap-3">' +
                                '<div class="bg-white p-2.5 rounded-lg border border-zinc-200"><span class="text-zinc-500 block text-[11px]">Giới tính & Ngày sinh</span><strong class="text-zinc-900">' + tenGioiTinh + ' • ' + ngaySinhHienThi + '</strong></div>' +
                                '<div class="bg-white p-2.5 rounded-lg border border-zinc-200"><span class="text-zinc-500 block text-[11px]">Số điện thoại</span><strong class="text-zinc-900 tabular-nums">' + (k.soDienThoai || 'Chưa cập nhật') + '</strong></div>' +
                                '<div class="bg-white p-2.5 rounded-lg border border-zinc-200"><span class="text-zinc-500 block text-[11px]">Số CCCD (12 số)</span><strong class="text-zinc-900 tabular-nums">' + (k.soCCCD || 'Chưa cập nhật') + '</strong></div>' +
                                '<div class="bg-white p-2.5 rounded-lg border border-zinc-200"><span class="text-zinc-500 block text-[11px]">Ngày cấp & Nơi cấp</span><strong class="text-zinc-800">' + ngayCapHienThi + ' (' + noiCapHienThi + ')</strong></div>' +
                            '</div>' +
                            '<div class="grid grid-cols-2 gap-3">' +
                                '<div class="bg-white p-2.5 rounded-lg border border-zinc-200"><span class="text-zinc-500 block text-[11px]">Nghề nghiệp / Đơn vị</span><strong class="text-zinc-800">' + (k.ngheNghiep || 'Chưa cập nhật') + '</strong></div>' +
                                '<div class="bg-white p-2.5 rounded-lg border border-zinc-200"><span class="text-zinc-500 block text-[11px]">Tài khoản Cổng khách thuê</span><div class="mt-0.5">' + htmlTaiKhoan + '</div></div>' +
                            '</div>' +
                            '<div class="bg-white p-2.5 rounded-lg border border-zinc-200"><span class="text-zinc-500 block text-[11px]">Địa chỉ thường trú / Quê quán</span><strong class="text-zinc-800">' + (k.diaChi || 'Chưa cập nhật') + '</strong></div>' +
                        '</div>' +
                        '<div class="space-y-4 flex flex-col justify-between">' +
                            htmlHopDong +
                            htmlLichSu +
                        '</div>' +
                    '</div>';
            })
            .catch(function () {
                noiDungChiTiet.innerHTML = '<div class="py-6 text-center text-sm text-red-600">Lỗi kết nối khi tải hồ sơ khách.</div>';
            });
        });
    });

    const cacThongBao = document.querySelectorAll('.hop-thong-bao');
    cacThongBao.forEach(function (thongBao) {
        setTimeout(function () {
            thongBao.style.transition = 'opacity 0.4s ease-out';
            thongBao.style.opacity = '0';
            setTimeout(function () {
                thongBao.remove();
            }, 400);
        }, 5000);
    });
});
