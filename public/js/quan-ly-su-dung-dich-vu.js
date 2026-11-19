/**
 * Tương tác chốt chỉ số & sử dụng dịch vụ theo kỳ
 */
document.addEventListener('DOMContentLoaded', function () {
    const modalChotSo = document.getElementById('modalChotSoDichVu');
    const bieuMauChotSo = document.getElementById('bieuMauChotSo');
    const duLieuScriptEl = document.getElementById('duLieuChotSoJson');
    const tieuDeModal = document.getElementById('tieuDeModalChotSo');
    const moTaModal = document.getElementById('moTaModalChotSo');
    const inputMaHopDong = document.getElementById('maHopDongChotSo');
    const danhSachDong = document.getElementById('danhSachDongChotSo');
    const tongTienDuKienEl = document.getElementById('tongTienDuKienChotSo');
    const khungLoiChotSo = document.getElementById('loiChotSoDichVu');
    const cacNutDong = document.querySelectorAll('[data-dong-modal]');

    let duLieuTheoHopDong = {};
    if (duLieuScriptEl && duLieuScriptEl.dataset.duLieu) {
        try {
            duLieuTheoHopDong = JSON.parse(duLieuScriptEl.dataset.duLieu) || {};
        } catch (e) {
            duLieuTheoHopDong = {};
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
        return new Intl.NumberFormat('vi-VN').format(Math.round(Number(so || 0))) + ' đ';
    }

    function dinhDangSoGon(so) {
        if (so === null || so === undefined || so === '') return '';
        const n = Number(so);
        if (Number.isNaN(n)) return '';
        return Number.isInteger(n) ? String(n) : String(parseFloat(n.toFixed(2)));
    }

    function anLoi() {
        if (!khungLoiChotSo) return;
        khungLoiChotSo.innerHTML = '';
        khungLoiChotSo.classList.add('hidden');
    }

    function hienThiLoi(danhSachThongBao) {
        if (!khungLoiChotSo) return;
        khungLoiChotSo.innerHTML = danhSachThongBao
            .map(function (tb) {
                return '<div>&bull; ' + thoatHtml(tb) + '</div>';
            })
            .join('');
        khungLoiChotSo.classList.remove('hidden');
    }

    function tinhLaiDongVaTong() {
        if (!danhSachDong) return true;
        let tongTien = 0;
        let tatCaHopLe = true;

        danhSachDong.querySelectorAll('tr[data-ma-dv]').forEach(function (dong) {
            const checkbox = dong.querySelector('.o-chon-ap-dung');
            const loaiTinhPhi = dong.getAttribute('data-loai-tinh-phi');
            const donVi = dong.getAttribute('data-don-vi') || '';
            const inputCu = dong.querySelector('.o-chi-so-cu');
            const inputMoi = dong.querySelector('.o-chi-so-moi');
            const inputSoLuong = dong.querySelector('.o-so-luong');
            const inputDonGia = dong.querySelector('.o-don-gia');
            const hienThiSoLuong = dong.querySelector('.hien-thi-so-luong');
            const hienThiThanhTien = dong.querySelector('.hien-thi-thanh-tien');

            const apDung = !checkbox || checkbox.checked;
            dong.classList.toggle('opacity-45', !apDung);

            let soLuong = 0;
            let loiDong = false;

            if (loaiTinhPhi === 'THEO_CHI_SO') {
                const cu = Number(inputCu ? inputCu.value : 0);
                const moi = Number(inputMoi ? inputMoi.value : 0);
                if (apDung && !Number.isNaN(cu) && !Number.isNaN(moi) && moi < cu) {
                    loiDong = true;
                    tatCaHopLe = false;
                }
                soLuong = Math.max(0, moi - cu);
                if (inputMoi) {
                    inputMoi.classList.toggle('loi-chi-so', loiDong);
                }
            } else {
                soLuong = Math.max(0, Number(inputSoLuong ? inputSoLuong.value : 0));
            }

            const donGia = Math.max(0, Number(String(inputDonGia ? inputDonGia.value : 0).replace(/\D/g, '')));
            const thanhTien = apDung ? Math.round(soLuong * donGia) : 0;

            if (hienThiSoLuong) {
                hienThiSoLuong.textContent = dinhDangSoGon(soLuong) + (donVi ? ' ' + donVi : '');
                hienThiSoLuong.classList.toggle('text-red-600', loiDong);
            }
            if (hienThiThanhTien) {
                hienThiThanhTien.textContent = apDung ? dinhDangTien(thanhTien) : '0 đ';
            }

            tongTien += thanhTien;
        });

        if (tongTienDuKienEl) {
            tongTienDuKienEl.textContent = dinhDangTien(tongTien);
        }

        return tatCaHopLe;
    }

    function moModalChotSo(maHopDong) {
        if (!modalChotSo || !danhSachDong) return;
        const hd = duLieuTheoHopDong[String(maHopDong)];
        if (!hd) return;

        anLoi();
        if (inputMaHopDong) inputMaHopDong.value = String(hd.maHopDong);
        if (tieuDeModal) tieuDeModal.textContent = 'Chốt dịch vụ Phòng ' + hd.soPhong + ' — Tháng ' + hd.thang + '/' + hd.nam;
        if (moTaModal) moTaModal.textContent = 'Khách đại diện: ' + hd.tenKhachDaiDien + ' • Đơn giá sẽ được lưu snapshot cho riêng kỳ này.';

        danhSachDong.innerHTML = (hd.cacDichVu || [])
            .map(function (dv) {
                const tenPrefix = 'dichVu[' + dv.maDichVu + ']';
                const nhanLoai =
                    dv.loaiTinhPhi === 'THEO_CHI_SO'
                        ? 'Theo chỉ số'
                        : dv.loaiTinhPhi === 'THEO_SO_LUONG'
                        ? 'Theo số lượng'
                        : 'Cố định';

                let oNhapChiSoHtml = '';
                if (dv.loaiTinhPhi === 'THEO_CHI_SO') {
                    oNhapChiSoHtml =
                        '<div class="flex items-center gap-2">' +
                        '<div class="flex-1">' +
                        '<span class="block text-[10px] text-zinc-400">Chỉ số cũ</span>' +
                        '<input type="number" step="0.01" min="0" name="' +
                        tenPrefix +
                        '[chiSoCu]" value="' +
                        thoatHtml(dinhDangSoGon(dv.chiSoCu)) +
                        '" class="o-chi-so-cu w-full px-2.5 py-1.5 bg-white border border-zinc-200 rounded-lg text-zinc-900 tabular-nums">' +
                        '</div>' +
                        '<span class="text-zinc-400 mt-3">&rarr;</span>' +
                        '<div class="flex-1">' +
                        '<span class="block text-[10px] text-zinc-400">Chỉ số mới</span>' +
                        '<input type="number" step="0.01" min="0" name="' +
                        tenPrefix +
                        '[chiSoMoi]" value="' +
                        thoatHtml(dinhDangSoGon(dv.chiSoMoi)) +
                        '" class="o-chi-so-moi w-full px-2.5 py-1.5 bg-white border border-zinc-200 rounded-lg text-zinc-900 tabular-nums">' +
                        '</div>' +
                        '</div>';
                } else {
                    oNhapChiSoHtml =
                        '<div class="max-w-[140px]">' +
                        '<span class="block text-[10px] text-zinc-400">' +
                        (dv.loaiTinhPhi === 'CO_DINH' ? 'Số kỳ / tháng' : 'Số lượng sử dụng') +
                        '</span>' +
                        '<input type="number" step="0.01" min="0" name="' +
                        tenPrefix +
                        '[soLuong]" value="' +
                        thoatHtml(dinhDangSoGon(dv.soLuong)) +
                        '" class="o-so-luong w-full px-2.5 py-1.5 bg-white border border-zinc-200 rounded-lg text-zinc-900 tabular-nums">' +
                        '</div>';
                }

                return (
                    '<tr data-ma-dv="' +
                    thoatHtml(dv.maDichVu) +
                    '" data-loai-tinh-phi="' +
                    thoatHtml(dv.loaiTinhPhi) +
                    '" data-don-vi="' +
                    thoatHtml(dv.donViTinh) +
                    '">' +
                    '<td class="px-3 py-3 align-top">' +
                    '<label class="flex items-start gap-2 cursor-pointer">' +
                    '<input type="hidden" name="' +
                    tenPrefix +
                    '[apDung]" value="0">' +
                    '<input type="checkbox" name="' +
                    tenPrefix +
                    '[apDung]" value="1" checked class="o-chon-ap-dung mt-0.5 rounded border-zinc-300 text-zinc-900">' +
                    '<div>' +
                    '<div class="font-semibold text-zinc-900">' +
                    thoatHtml(dv.tenDichVu) +
                    '</div>' +
                    '<div class="text-[10px] text-zinc-500">' +
                    thoatHtml(nhanLoai) +
                    ' &middot; ' +
                    thoatHtml(dv.donViTinh) +
                    '</div>' +
                    '</div>' +
                    '</label>' +
                    '</td>' +
                    '<td class="px-3 py-3 align-top">' +
                    oNhapChiSoHtml +
                    '</td>' +
                    '<td class="px-3 py-3 align-middle text-right font-semibold text-zinc-800 tabular-nums whitespace-nowrap hien-thi-so-luong"></td>' +
                    '<td class="px-3 py-3 align-top">' +
                    '<input type="number" min="0" step="100" name="' +
                    tenPrefix +
                    '[donGiaApDung]" value="' +
                    thoatHtml(Math.round(Number(dv.donGiaApDung || 0))) +
                    '" class="o-don-gia w-28 px-2.5 py-1.5 bg-white border border-zinc-200 rounded-lg text-right text-zinc-900 tabular-nums">' +
                    '</td>' +
                    '<td class="px-3 py-3 align-middle text-right font-bold text-zinc-900 tabular-nums whitespace-nowrap hien-thi-thanh-tien"></td>' +
                    '</tr>'
                );
            })
            .join('');

        tinhLaiDongVaTong();
        modalChotSo.classList.remove('modal-an');
        modalChotSo.classList.add('modal-hien');
    }

    function dongTatCaModal() {
        document.querySelectorAll('.hop-thoai-modal').forEach(function (modal) {
            modal.classList.remove('modal-hien');
            modal.classList.add('modal-an');
        });
    }

    document.querySelectorAll('[data-mo-chot-so]').forEach(function (nut) {
        nut.addEventListener('click', function () {
            moModalChotSo(this.getAttribute('data-mo-chot-so'));
        });
    });

    if (danhSachDong) {
        danhSachDong.addEventListener('input', tinhLaiDongVaTong);
        danhSachDong.addEventListener('change', tinhLaiDongVaTong);
    }

    if (bieuMauChotSo) {
        bieuMauChotSo.addEventListener('submit', function (suKien) {
            anLoi();
            const hopLe = tinhLaiDongVaTong();
            if (!hopLe) {
                suKien.preventDefault();
                hienThiLoi(['Có dịch vụ tính theo chỉ số có Chỉ số mới nhỏ hơn Chỉ số cũ. Vui lòng kiểm tra các ô viền đỏ.']);
            }
        });
    }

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

