/**
 * Thành phần tái sử dụng: Modal thêm nhanh hồ sơ khách thuê qua AJAX (hỗ trợ ảnh và gắn mối quan hệ)
 * và thông báo để màn hình chính tự chọn khách vừa tạo mà không tải toàn bộ bảng.
 */
document.addEventListener('DOMContentLoaded', function () {
    const modalPhu = document.getElementById('modalThemNhanhKhach');
    const bieuMau = document.getElementById('bieuMauThemNhanhKhach');
    const khungLoi = document.getElementById('loiThemNhanhKhach');
    const nutLuu = document.getElementById('nutLuuThemNhanhKhach');
    const oHoTen = document.getElementById('hoTenNhanh');
    const oBatBuocDinhDanh = document.getElementById('batBuocDinhDanhNhanh');
    const oSdtNhanh = document.getElementById('soDienThoaiNhanh');
    const oCccdNhanh = document.getElementById('soCCCDNhanh');
    const cacDauSaoDinhDanh = document.querySelectorAll('.dau-bat-buoc-dinh-danh');
    const nhanTrangThaiDinhDanh = document.getElementById('nhanTrangThaiDinhDanhNhanh');
    const boTimLienKet = document.getElementById('boTimKhachLienKetNhanh');
    const oLoaiQuanHeNhanh = document.getElementById('loaiQuanHeNhanh');

    if (!modalPhu || !bieuMau) {
        return;
    }

    let idSelectDich = null;

    function thoatMaHtml(chuoi) {
        if (chuoi === null || chuoi === undefined) return '';
        return String(chuoi)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function anLoi() {
        if (!khungLoi) return;
        khungLoi.innerHTML = '';
        khungLoi.classList.add('hidden');
    }

    function hienThiLoi(cacThongBao) {
        if (!khungLoi) return;
        const danhSach = Array.isArray(cacThongBao) ? cacThongBao : [cacThongBao];
        khungLoi.innerHTML = danhSach
            .map(function (tb) {
                return '<div>- ' + thoatMaHtml(tb) + '</div>';
            })
            .join('');
        khungLoi.classList.remove('hidden');
    }

    function apDungCheDoDinhDanh(batBuoc) {
        const coBatBuoc = Boolean(batBuoc);
        if (oBatBuocDinhDanh) oBatBuocDinhDanh.value = coBatBuoc ? '1' : '0';
        if (oSdtNhanh) oSdtNhanh.required = coBatBuoc;
        if (oCccdNhanh) oCccdNhanh.required = coBatBuoc;
        cacDauSaoDinhDanh.forEach(function (el) {
            el.classList.toggle('hidden', !coBatBuoc);
        });
        if (nhanTrangThaiDinhDanh) {
            nhanTrangThaiDinhDanh.textContent = coBatBuoc ? 'Bắt buộc SĐT & CCCD' : 'Không bắt buộc';
            nhanTrangThaiDinhDanh.className = coBatBuoc
                ? 'text-[11px] font-medium text-amber-700'
                : 'text-[11px] text-zinc-500';
        }
    }

    function datLienKetMacDinh(maKhachMacDinh, tenKhachMacDinh) {
        if (boTimLienKet && typeof window.TimKhachApi !== 'undefined') {
            window.TimKhachApi.khoiTaoOChonKhachDon(boTimLienKet);
        }
        if (boTimLienKet && typeof boTimLienKet.datKhachChon === 'function') {
            if (maKhachMacDinh) {
                boTimLienKet.datKhachChon(maKhachMacDinh, tenKhachMacDinh || 'Khách thuê #' + maKhachMacDinh, null);
                if (oLoaiQuanHeNhanh && !oLoaiQuanHeNhanh.value) {
                    oLoaiQuanHeNhanh.value = 'Con';
                }
            } else {
                boTimLienKet.datKhachChon('', '', null);
            }
        }
    }

    function moModalPhu(selectId, batBuocDinhDanh, maKhachLienKet, tenKhachLienKet) {
        idSelectDich = selectId;
        bieuMau.reset();
        if (typeof window.datLaiXemTruocAnh === 'function') {
            window.datLaiXemTruocAnh(bieuMau);
        }
        apDungCheDoDinhDanh(batBuocDinhDanh);
        datLienKetMacDinh(maKhachLienKet, tenKhachLienKet);
        anLoi();
        modalPhu.classList.remove('modal-an');
        modalPhu.classList.add('modal-hien');
        if (oHoTen) {
            setTimeout(function () {
                oHoTen.focus();
            }, 30);
        }
    }

    function dongModalPhu() {
        modalPhu.classList.remove('modal-hien');
        modalPhu.classList.add('modal-an');
    }

    document.addEventListener('click', function (suKien) {
        const nutMo = suKien.target.closest('[data-mo-them-nhanh-khach]');
        if (nutMo) {
            suKien.preventDefault();
            const batBuoc = nutMo.getAttribute('data-bat-buoc-dinh-danh') === '1';
            const maLienKet = nutMo.getAttribute('data-ma-khach-lien-ket') || '';
            const tenLienKet = nutMo.getAttribute('data-ten-khach-lien-ket') || '';
            moModalPhu(nutMo.getAttribute('data-mo-them-nhanh-khach'), batBuoc, maLienKet, tenLienKet);
            return;
        }

        if (suKien.target.closest('[data-dong-modal-phu]') || suKien.target === modalPhu) {
            suKien.preventDefault();
            suKien.stopPropagation();
            dongModalPhu();
        }
    });

    document.addEventListener(
        'keydown',
        function (suKien) {
            if (suKien.key === 'Escape' && modalPhu.classList.contains('modal-hien')) {
                suKien.preventDefault();
                suKien.stopPropagation();
                suKien.stopImmediatePropagation();
                dongModalPhu();
            }
        },
        true
    );

    function chenVaChonTrongSelect(selectEl, khachMoi) {
        if (!selectEl || !khachMoi || !khachMoi.maKhach) return;

        if (selectEl.tagName !== 'SELECT') {
            selectEl.value = String(khachMoi.maKhach);
            return;
        }

        let opt = selectEl.querySelector('option[value="' + khachMoi.maKhach + '"]');
        if (!opt) {
            opt = document.createElement('option');
            opt.value = String(khachMoi.maKhach);
            selectEl.appendChild(opt);
        }

        let nhan = khachMoi.hoTen || '';
        if (khachMoi.quanHeVoiNguoiChinh) {
            nhan += ' — ' + khachMoi.quanHeVoiNguoiChinh;
        }
        if (khachMoi.soDienThoai && String(khachMoi.soDienThoai).trim()) {
            nhan += ' (' + khachMoi.soDienThoai + ')';
        }
        if (!khachMoi.soCCCD || !String(khachMoi.soCCCD).trim()) {
            nhan += ' [Chưa có CCCD]';
        }
        opt.textContent = nhan;
        if (khachMoi.quanHeVoiNguoiChinh) {
            opt.setAttribute('data-quan-he', khachMoi.quanHeVoiNguoiChinh);
        }
        selectEl.value = String(khachMoi.maKhach);
    }

    function hienThiThongBaoTaiSelect(selectId, tenKhach) {
        if (!selectId) return;
        const vungThongBao = document.querySelector('[data-thong-bao-them-nhanh="' + selectId + '"]');
        if (!vungThongBao) return;

        vungThongBao.textContent = 'Đã tạo và chọn khách mới: ' + tenKhach + '.';
        vungThongBao.classList.remove('hidden');
        setTimeout(function () {
            vungThongBao.classList.add('hidden');
        }, 5000);
    }

    bieuMau.addEventListener('submit', function (suKien) {
        suKien.preventDefault();
        anLoi();

        const urlTao = bieuMau.getAttribute('data-url-tao');
        const metaCsrf = document.querySelector('meta[name="csrf-token"]');
        const csrfToken = metaCsrf ? metaCsrf.getAttribute('content') : '';

        const nhanNutGoc = nutLuu ? nutLuu.textContent : 'Lưu khách thuê';
        if (nutLuu) {
            nutLuu.disabled = true;
            nutLuu.textContent = 'Đang lưu...';
        }

        fetch(urlTao, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: new FormData(bieuMau),
        })
            .then(function (phanHoi) {
                return phanHoi.json().then(function (duLieu) {
                    return { ok: phanHoi.ok, status: phanHoi.status, duLieu: duLieu };
                });
            })
            .then(function (ketQua) {
                if (!ketQua.ok || !ketQua.duLieu || !ketQua.duLieu.thanhCong) {
                    const errors = ketQua.duLieu && ketQua.duLieu.errors ? ketQua.duLieu.errors : null;
                    if (errors) {
                        const tatCaLoi = [];
                        Object.keys(errors).forEach(function (truong) {
                            (errors[truong] || []).forEach(function (tb) {
                                tatCaLoi.push(tb);
                            });
                        });
                        hienThiLoi(tatCaLoi.length ? tatCaLoi : 'Dữ liệu không hợp lệ.');
                    } else {
                        hienThiLoi((ketQua.duLieu && (ketQua.duLieu.thongBao || ketQua.duLieu.message)) || 'Không thể lưu hồ sơ khách thuê.');
                    }
                    return;
                }

                const khachMoi = ketQua.duLieu.duLieu;
                const selectDich = idSelectDich ? document.getElementById(idSelectDich) : null;

                document.dispatchEvent(
                    new CustomEvent('khach-thue:da-tao-nhanh', {
                        detail: {
                            selectId: idSelectDich,
                            khachMoi: khachMoi,
                        },
                    })
                );

                if (selectDich) {
                    chenVaChonTrongSelect(selectDich, khachMoi);
                    selectDich.dispatchEvent(new Event('change'));
                }

                hienThiThongBaoTaiSelect(idSelectDich, khachMoi.hoTen);
                dongModalPhu();
            })
            .catch(function () {
                hienThiLoi('Lỗi kết nối khi lưu hồ sơ khách thuê. Vui lòng thử lại.');
            })
            .finally(function () {
                if (nutLuu) {
                    nutLuu.disabled = false;
                    nutLuu.textContent = nhanNutGoc;
                }
            });
    });

    window.moModalThemNhanhKhach = moModalPhu;
});
