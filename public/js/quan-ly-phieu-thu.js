/**
 * Tương tác giao diện Quản lý Phiếu thu, Chỉnh sửa trực tiếp Phiếu thu & Xuất Hóa đơn
 */
document.addEventListener('DOMContentLoaded', function () {
    const modalLap = document.getElementById('modalLapPhieuThu');
    const modalThanhToan = document.getElementById('modalXacNhanThanhToan');
    const modalChiTiet = document.getElementById('modalChiTietPhieuThu');
    const tieuDeChiTietPhieu = document.getElementById('tieuDeChiTietPhieu');
    const moTaChiTietPhieu = document.getElementById('moTaChiTietPhieu');
    const noiDungChiTietPhieu = document.getElementById('noiDungChiTietPhieu');
    const linkChinhSuaTuModal = document.getElementById('linkChinhSuaTuModal');
    const linkInPhieuTuModal = document.getElementById('linkInPhieuTuModal');
    const nutMoLap = document.getElementById('nutMoModalLapPhieuThu');
    const cacNutDong = document.querySelectorAll('[data-dong-modal]');

    function thoatHtml(chuoi) {
        return String(chuoi === null || chuoi === undefined ? '' : chuoi)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    const bieuMauThanhToan = document.getElementById('bieuMauXacNhanThanhToan');
    const thongTinPhieuThanhToan = document.getElementById('thongTinPhieuThanhToan');
    const soTienPhaiThuEl = document.getElementById('soTienPhaiThuModal');
    const inputGhiChuThanhToan = document.getElementById('ghiChuThanhToan');

    function dinhDangTien(so) {
        return new Intl.NumberFormat('vi-VN').format(Math.round(Number(so || 0))) + ' đ';
    }

    // 1. Màn hình chỉnh sửa trực tiếp Phiếu thu (chinh-sua.blade.php)
    const bangDongDvSua = document.getElementById('bangDongDichVuPhieuSua');
    const bangKhoanPhatSinh = document.getElementById('bangKhoanPhatSinhPhieu');
    const nutThemKhoanPhatSinh = document.getElementById('nutThemKhoanPhatSinh');
    const oTienPhongSua = document.getElementById('tienPhongChinhSua');
    const oTienDieuChinhSua = document.getElementById('tienDieuChinhSua');
    const tongDvXemTruoc = document.getElementById('tongDichVuXemTruoc');
    const tongPhatSinhXemTruoc = document.getElementById('tongPhatSinhXemTruoc');
    const tongPhaiTraXemTruoc = document.getElementById('tongPhaiTraXemTruoc');

    let boDemDongPhatSinh = bangKhoanPhatSinh
        ? bangKhoanPhatSinh.querySelectorAll('tr[data-dong-phat-sinh]').length
        : 0;

    function taoDongPhatSinhMoi(chiSo) {
        const tr = document.createElement('tr');
        tr.setAttribute('data-dong-phat-sinh', '1');
        tr.innerHTML =
            '<td>' +
            '<input type="text" name="khoanPhatSinh[' + chiSo + '][tenKhoan]" maxlength="150" aria-label="Tên khoản phát sinh" placeholder="Ví dụ: Thay ổ khóa cửa" class="o-ten-ps w-full min-w-[180px]">' +
            '</td>' +
            '<td>' +
            '<input type="text" name="khoanPhatSinh[' + chiSo + '][donViTinh]" maxlength="50" aria-label="Đơn vị tính" value="lần" placeholder="lần" class="w-20">' +
            '</td>' +
            '<td class="text-right">' +
            '<input type="number" step="0.01" min="0" name="khoanPhatSinh[' + chiSo + '][soLuong]" aria-label="Số lượng" value="1" class="o-sl-ps w-20 text-right tabular-nums">' +
            '</td>' +
            '<td class="text-right">' +
            '<input type="number" step="1000" min="0" name="khoanPhatSinh[' + chiSo + '][donGia]" aria-label="Đơn giá" value="0" class="o-gia-ps w-28 text-right tabular-nums">' +
            '</td>' +
            '<td>' +
            '<input type="text" name="khoanPhatSinh[' + chiSo + '][ghiChu]" maxlength="255" aria-label="Ghi chú" placeholder="Ghi chú thêm..." class="w-full min-w-[140px]">' +
            '</td>' +
            '<td class="text-right font-semibold text-zinc-900 tabular-nums thanh-tien-dong-ps whitespace-nowrap">0 đ</td>' +
            '<td class="text-right">' +
            '<button type="button" class="nut-thao-tac nut-thao-tac-xoa nut-xoa-dong-phat-sinh">Xóa</button>' +
            '</td>';
        return tr;
    }

    function tinhLaiPhieuChinhSua() {
        if (!bangDongDvSua) return;
        let tongDv = 0;

        bangDongDvSua.querySelectorAll('tr[data-dong-dv-phieu]').forEach(function (dong) {
            const tich = dong.querySelector('.o-tich-dv-phieu');
            const chonMienPhi = dong.querySelector('.o-mien-phi-phieu');
            const oGia = dong.querySelector('.o-gia-phieu');
            const loai = dong.getAttribute('data-loai');
            const hienThiThanhTien = dong.querySelector('.thanh-tien-dong-phieu');

            const apDung = !tich || tich.checked;
            const laMienPhi = chonMienPhi && chonMienPhi.value === '1';
            dong.classList.toggle('opacity-50', !apDung);

            if (oGia) {
                if (laMienPhi) {
                    oGia.value = '0';
                    oGia.readOnly = true;
                } else {
                    oGia.readOnly = false;
                }
            }

            let soLuong = 0;
            if (loai === 'THEO_CHI_SO') {
                const oCu = dong.querySelector('.o-cu-phieu');
                const oMoi = dong.querySelector('.o-moi-phieu');
                const cu = Number(oCu ? oCu.value : 0);
                const moi = Number(oMoi ? oMoi.value : 0);
                soLuong = Math.max(0, moi - cu);
            } else {
                const oSl = dong.querySelector('.o-sl-phieu');
                soLuong = Math.max(0, Number(oSl ? oSl.value : 0));
            }

            const donGia = laMienPhi ? 0 : Math.max(0, Number(oGia ? oGia.value : 0));
            const thanhTien = apDung ? Math.round(soLuong * donGia) : 0;

            if (hienThiThanhTien) {
                hienThiThanhTien.textContent = dinhDangTien(thanhTien);
            }
            tongDv += thanhTien;
        });

        let tongPhatSinh = 0;
        if (bangKhoanPhatSinh) {
            bangKhoanPhatSinh.querySelectorAll('tr[data-dong-phat-sinh]').forEach(function (dongPs) {
                const oTen = dongPs.querySelector('.o-ten-ps');
                const oSl = dongPs.querySelector('.o-sl-ps');
                const oGia = dongPs.querySelector('.o-gia-ps');
                const oThanhTien = dongPs.querySelector('.thanh-tien-dong-ps');

                const sl = Math.max(0, Number(oSl ? oSl.value : 0));
                const gia = Math.max(0, Number(oGia ? oGia.value : 0));
                const tt = Math.round(sl * gia);

                if (oThanhTien) {
                    oThanhTien.textContent = dinhDangTien(tt);
                }
                if (!oTen || oTen.value.trim() !== '') {
                    tongPhatSinh += tt;
                }
            });
        }

        const tienPhong = Math.max(0, Number(oTienPhongSua ? oTienPhongSua.value : 0));
        const tienDieuChinh = Number(oTienDieuChinhSua ? oTienDieuChinhSua.value : 0);
        const tongPhaiTra = Math.max(0, tienPhong + tongDv + tongPhatSinh + tienDieuChinh);

        if (tongDvXemTruoc) {
            tongDvXemTruoc.textContent = dinhDangTien(tongDv);
        }
        if (tongPhatSinhXemTruoc) {
            tongPhatSinhXemTruoc.textContent = dinhDangTien(tongPhatSinh);
        }
        if (tongPhaiTraXemTruoc) {
            tongPhaiTraXemTruoc.textContent = dinhDangTien(tongPhaiTra);
        }
    }

    if (bangKhoanPhatSinh && nutThemKhoanPhatSinh) {
        nutThemKhoanPhatSinh.addEventListener('click', function () {
            const dongTrong = document.getElementById('dongTrongPhatSinh');
            if (dongTrong) dongTrong.remove();

            const dongMoi = taoDongPhatSinhMoi(boDemDongPhatSinh++);
            bangKhoanPhatSinh.appendChild(dongMoi);
            const oTenMoi = dongMoi.querySelector('.o-ten-ps');
            if (oTenMoi) oTenMoi.focus();
            tinhLaiPhieuChinhSua();
        });

        bangKhoanPhatSinh.addEventListener('click', function (suKien) {
            const nutXoa = suKien.target.closest('.nut-xoa-dong-phat-sinh');
            if (!nutXoa) return;
            const dong = nutXoa.closest('tr[data-dong-phat-sinh]');
            if (dong) dong.remove();
            if (bangKhoanPhatSinh.querySelectorAll('tr[data-dong-phat-sinh]').length === 0) {
                const trTrong = document.createElement('tr');
                trTrong.id = 'dongTrongPhatSinh';
                trTrong.innerHTML =
                    '<td colspan="7" class="py-6 text-center text-zinc-500">Chưa có khoản phát sinh ngoài danh mục.</td>';
                bangKhoanPhatSinh.appendChild(trTrong);
            }
            tinhLaiPhieuChinhSua();
        });

        bangKhoanPhatSinh.addEventListener('input', tinhLaiPhieuChinhSua);
    }

    if (bangDongDvSua) {
        bangDongDvSua.querySelectorAll('.o-mien-phi-phieu').forEach(function (sel) {
            sel.addEventListener('change', function () {
                const dong = this.closest('tr[data-dong-dv-phieu]');
                const oGia = dong ? dong.querySelector('.o-gia-phieu') : null;
                if (oGia && this.value === '0' && Number(oGia.value) === 0) {
                    oGia.value = oGia.getAttribute('data-gia-goc') || '0';
                }
                tinhLaiPhieuChinhSua();
            });
        });

        bangDongDvSua.addEventListener('input', tinhLaiPhieuChinhSua);
        bangDongDvSua.addEventListener('change', tinhLaiPhieuChinhSua);
        if (oTienPhongSua) oTienPhongSua.addEventListener('input', tinhLaiPhieuChinhSua);
        if (oTienDieuChinhSua) oTienDieuChinhSua.addEventListener('input', tinhLaiPhieuChinhSua);
        tinhLaiPhieuChinhSua();
    }

    // 2. Nút in & quản lý hộp thoại
    const nutIn = document.getElementById('nutInPhieuThu');
    if (nutIn) {
        nutIn.addEventListener('click', function () {
            window.print();
        });
    }

    function dongTatCaModal() {
        document.querySelectorAll('.hop-thoai-modal').forEach(function (modal) {
            modal.classList.remove('modal-hien');
            modal.classList.add('modal-an');
        });
    }

    if (nutMoLap && modalLap) {
        nutMoLap.addEventListener('click', function () {
            modalLap.classList.remove('modal-an');
            modalLap.classList.add('modal-hien');
        });
    }

    document.querySelectorAll('[data-xem-chi-tiet-phieu]').forEach(function (nut) {
        nut.addEventListener('click', function () {
            if (!modalChiTiet || !noiDungChiTietPhieu) return;
            const maPhieu = this.getAttribute('data-xem-chi-tiet-phieu');
            if (!maPhieu) return;

            if (tieuDeChiTietPhieu) tieuDeChiTietPhieu.textContent = 'Chi tiết Phiếu thu';
            if (moTaChiTietPhieu) moTaChiTietPhieu.textContent = 'Đang tải dữ liệu...';
            noiDungChiTietPhieu.innerHTML = '<div class="py-8 text-center text-zinc-400">Đang tải chi tiết phiếu thu...</div>';

            modalChiTiet.classList.remove('modal-an');
            modalChiTiet.classList.add('modal-hien');

            fetch('/phieu-thu/' + maPhieu + '/chi-tiet', {
                headers: { Accept: 'application/json' },
            })
                .then(function (res) {
                    if (!res.ok) throw new Error('Không thể tải chi tiết phiếu thu');
                    return res.json();
                })
                .then(function (json) {
                    if (!json || !json.thanhCong || !json.duLieu) {
                        throw new Error('Dữ liệu phiếu thu không hợp lệ');
                    }
                    const d = json.duLieu;
                    if (tieuDeChiTietPhieu) {
                        tieuDeChiTietPhieu.textContent = 'Chi tiết Phiếu thu ' + d.maPhieuHienThi + ' - Phòng ' + d.soPhong;
                    }
                    if (moTaChiTietPhieu) {
                        moTaChiTietPhieu.textContent = 'Kỳ ' + d.kyHienThi + ' | Khách đại diện: ' + d.tenKhach + ' (' + d.maHopDongHienThi + ')';
                    }
                    if (linkChinhSuaTuModal) linkChinhSuaTuModal.href = d.urlChinhSua;
                    if (linkInPhieuTuModal) {
                        linkInPhieuTuModal.href = d.urlXuatPhieu;
                        linkInPhieuTuModal.textContent = d.trangThai === 'DA_THANH_TOAN' ? 'Xuất hóa đơn' : 'Xem phiếu báo';
                    }

                    let cacDong = '';
                    cacDong +=
                        '<tr>' +
                        '<td class="px-3 py-2 font-semibold text-zinc-900">Tiền thuê phòng ' + thoatHtml(d.soPhong) + '</td>' +
                        '<td class="px-3 py-2 text-zinc-500">Kỳ ' + thoatHtml(d.kyHienThi) + '</td>' +
                        '<td class="px-3 py-2 text-right tabular-nums">1 tháng</td>' +
                        '<td class="px-3 py-2 text-right font-semibold tabular-nums">' + dinhDangTien(d.tienPhong) + '</td>' +
                        '</tr>';

                    (d.dichVu || []).forEach(function (dv) {
                        const chiTietCs = dv.chiSoCu !== null && dv.chiSoMoi !== null
                            ? dv.chiSoCu + ' - ' + dv.chiSoMoi
                            : (dv.laMienPhi ? 'Miễn phí theo HĐ' : 'Dịch vụ danh mục');
                        const nhanMienPhi = dv.laMienPhi
                            ? ' <span class="px-1.5 py-0.5 rounded bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10px]">Miễn phí HĐ</span>'
                            : '';
                        cacDong +=
                            '<tr>' +
                            '<td class="px-3 py-2 font-medium text-zinc-900">' + thoatHtml(dv.tenDichVu) + nhanMienPhi + '</td>' +
                            '<td class="px-3 py-2 text-zinc-500 tabular-nums">' + thoatHtml(chiTietCs) + '</td>' +
                            '<td class="px-3 py-2 text-right tabular-nums">' + thoatHtml(dv.soLuong) + ' ' + thoatHtml(dv.donViTinh) + '</td>' +
                            '<td class="px-3 py-2 text-right font-semibold tabular-nums">' + dinhDangTien(dv.thanhTien) + '</td>' +
                            '</tr>';
                    });

                    (d.khoanPhatSinh || []).forEach(function (kps) {
                        cacDong +=
                            '<tr class="bg-sky-50/40">' +
                            '<td class="px-3 py-2 font-medium text-zinc-900">' + thoatHtml(kps.tenKhoan) + ' <span class="the-thong-tin ml-1">Ngoài danh mục</span></td>' +
                            '<td class="px-3 py-2 text-zinc-500">' + thoatHtml(kps.ghiChu || 'Khoản phát sinh lẻ') + '</td>' +
                            '<td class="px-3 py-2 text-right tabular-nums">' + thoatHtml(kps.soLuong) + ' ' + thoatHtml(kps.donViTinh) + '</td>' +
                            '<td class="px-3 py-2 text-right font-semibold tabular-nums">' + dinhDangTien(kps.thanhTien) + '</td>' +
                            '</tr>';
                    });

                    if (d.tienDieuChinh !== 0) {
                        const dau = d.tienDieuChinh > 0 ? '+' : '-';
                        cacDong +=
                            '<tr class="bg-amber-50/60">' +
                            '<td colspan="3" class="px-3 py-2 font-medium text-amber-900">Điều chỉnh thủ công (giải quyết khiếu nại)</td>' +
                            '<td class="px-3 py-2 text-right font-semibold text-amber-900 tabular-nums">' + dau + dinhDangTien(Math.abs(d.tienDieuChinh)) + '</td>' +
                            '</tr>';
                    }

                    const trangThaiBadge = d.trangThai === 'DA_THANH_TOAN'
                        ? '<span class="nhan-trang-thai nhan-trang-thai-thanh-cong">Đã thanh toán' + (d.ngayThanhToan ? ' (' + thoatHtml(d.ngayThanhToan) + ')' : '') + '</span>'
                        : '<span class="nhan-trang-thai nhan-trang-thai-nguy-hiem">Chưa thanh toán</span>';

                    noiDungChiTietPhieu.innerHTML =
                        '<div class="grid grid-cols-2 sm:grid-cols-3 gap-3 p-3.5 rounded-xl bg-zinc-50 border border-zinc-200">' +
                        '<div><span class="text-zinc-500 block text-[11px]">Phòng / Hợp đồng</span><strong class="text-zinc-900">Phòng ' + thoatHtml(d.soPhong) + ' (' + thoatHtml(d.maHopDongHienThi) + ')</strong></div>' +
                        '<div><span class="text-zinc-500 block text-[11px]">Khách đại diện</span><strong class="text-zinc-900">' + thoatHtml(d.tenKhach) + '</strong></div>' +
                        '<div><span class="text-zinc-500 block text-[11px]">Trạng thái</span><div class="mt-0.5">' + trangThaiBadge + '</div></div>' +
                        '</div>' +
                        '<div class="rounded-xl border border-zinc-200 overflow-hidden">' +
                        '<table class="min-w-full divide-y divide-zinc-200 text-xs">' +
                        '<thead class="bg-zinc-50 text-zinc-500 font-medium text-[11px]"><tr>' +
                        '<th class="px-3 py-2 text-left">Khoản thu</th>' +
                        '<th class="px-3 py-2 text-left">Chi tiết</th>' +
                        '<th class="px-3 py-2 text-right">Số lượng</th>' +
                        '<th class="px-3 py-2 text-right">Thành tiền</th>' +
                        '</tr></thead>' +
                        '<tbody class="divide-y divide-zinc-100 bg-white">' + cacDong + '</tbody>' +
                        '<tfoot class="bg-zinc-50 border-t border-zinc-200"><tr>' +
                        '<td colspan="3" class="px-3 py-2.5 text-right font-bold text-zinc-900">TỔNG CỘNG PHẢI TRẢ:</td>' +
                        '<td class="px-3 py-2.5 text-right font-bold text-sm text-emerald-700 tabular-nums">' + dinhDangTien(d.tongTienPhaiTra) + '</td>' +
                        '</tr></tfoot></table></div>' +
                        (d.ghiChu ? '<div class="p-3 rounded-lg bg-zinc-50 border border-zinc-200 text-zinc-600"><strong class="text-zinc-800">Ghi chú:</strong> ' + thoatHtml(d.ghiChu) + '</div>' : '');
                })
                .catch(function () {
                    noiDungChiTietPhieu.innerHTML = '<div class="py-8 text-center text-red-600">Không thể tải chi tiết phiếu thu. Vui lòng thử lại.</div>';
                });
        });
    });

    document.querySelectorAll('[data-mo-thanh-toan]').forEach(function (nut) {
        nut.addEventListener('click', function () {
            if (!modalThanhToan || !bieuMauThanhToan) return;
            const maPhieu = this.getAttribute('data-ma-phieu');
            const soPhong = this.getAttribute('data-so-phong') || '';
            const hoTen = this.getAttribute('data-ho-ten') || '';
            const ky = this.getAttribute('data-ky') || '';
            const tongTien = this.getAttribute('data-tong-tien') || '0 đ';
            const ghiChu = this.getAttribute('data-ghi-chu') || '';

            bieuMauThanhToan.action = '/phieu-thu/' + maPhieu + '/thanh-toan';

            if (thongTinPhieuThanhToan) {
                thongTinPhieuThanhToan.textContent =
                    'Phiếu #PT-' + String(maPhieu).padStart(4, '0') + ' - Phòng ' + soPhong + ' (' + hoTen + ') - Kỳ ' + ky;
            }
            if (soTienPhaiThuEl) {
                soTienPhaiThuEl.textContent = tongTien;
            }
            if (inputGhiChuThanhToan) {
                inputGhiChuThanhToan.value = ghiChu;
            }

            modalThanhToan.classList.remove('modal-an');
            modalThanhToan.classList.add('modal-hien');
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
            dongTatCaModal();
        }
    });
});
