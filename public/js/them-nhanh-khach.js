/**
 * Thành phần tái sử dụng: Modal thêm nhanh hồ sơ khách thuê qua AJAX
 * và tự động cập nhật danh sách chọn ở màn hình chính.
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
                return '<div>&bull; ' + thoatMaHtml(tb) + '</div>';
            })
            .join('');
        khungLoi.classList.remove('hidden');
    }

    function apDungCheDoDinhDanh(batBuoc) {
        const coBatBuoc = Boolean(batBuoc);
        if (oBatBuocDinhDanh) {
            oBatBuocDinhDanh.value = coBatBuoc ? '1' : '0';
        }
        if (oSdtNhanh) {
            oSdtNhanh.required = coBatBuoc;
        }
        if (oCccdNhanh) {
            oCccdNhanh.required = coBatBuoc;
        }
        cacDauSaoDinhDanh.forEach(function (el) {
            el.classList.toggle('hidden', !coBatBuoc);
        });
        if (nhanTrangThaiDinhDanh) {
            nhanTrangThaiDinhDanh.textContent = coBatBuoc ? 'Bắt buộc SĐT & CCCD khi ở ghép' : 'Không bắt buộc';
            nhanTrangThaiDinhDanh.className = coBatBuoc
                ? 'text-[11px] font-medium text-amber-700'
                : 'text-[11px] text-zinc-500';
        }
    }

    function moModalPhu(selectId, batBuocDinhDanh) {
        idSelectDich = selectId;
        bieuMau.reset();
        apDungCheDoDinhDanh(batBuocDinhDanh);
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
            moModalPhu(nutMo.getAttribute('data-mo-them-nhanh-khach'), batBuoc);
            return;
        }

        if (suKien.target.closest('[data-dong-modal-phu]') || suKien.target === modalPhu) {
            suKien.preventDefault();
            suKien.stopPropagation();
            dongModalPhu();
        }
    });

    // Chặn ở pha capture để Escape chỉ đóng modal phụ khi nó đang mở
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

    function capNhatSelectKhach(selectEl, danhSachKhach, maKhachChon) {
        if (!selectEl) return;

        // Hỗ trợ trường hợp đích là input ẩn của hộp chọn tìm kiếm tùy chỉnh
        if (selectEl.tagName !== 'SELECT') {
            selectEl.value = maKhachChon ? String(maKhachChon) : '';
            return;
        }

        const optionMacDinh = selectEl.querySelector('option[value=""]');
        const nhanMacDinh = optionMacDinh ? optionMacDinh.textContent : '-- Chọn khách thuê --';

        selectEl.innerHTML = '';
        const optTrong = document.createElement('option');
        optTrong.value = '';
        optTrong.textContent = nhanMacDinh;
        selectEl.appendChild(optTrong);

        danhSachKhach.forEach(function (k) {
            const opt = document.createElement('option');
            opt.value = String(k.maKhach);

            let nhan = k.hoTen || '';
            const coSdt = Boolean(k.soDienThoai && String(k.soDienThoai).trim());
            const coCccd = Boolean(k.soCCCD && String(k.soCCCD).trim());
            if (coSdt) {
                nhan += ' (' + k.soDienThoai + ')';
            }
            if (coCccd) {
                nhan += ' - CCCD: ' + k.soCCCD;
            }
            if (!coSdt && !coCccd) {
                nhan += ' [Thiếu SĐT & CCCD]';
            } else if (!coCccd) {
                nhan += ' [Thiếu CCCD]';
            } else if (!coSdt) {
                nhan += ' [Thiếu SĐT]';
            }
            opt.textContent = nhan;
            selectEl.appendChild(opt);
        });

        if (maKhachChon) {
            selectEl.value = String(maKhachChon);
        }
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
        const urlDanhSach = bieuMau.getAttribute('data-url-danh-sach');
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
                    return null;
                }

                const khachMoi = ketQua.duLieu.duLieu;
                return fetch(urlDanhSach, {
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                })
                    .then(function (resDs) {
                        return resDs.json();
                    })
                    .then(function (dsKetQua) {
                        const danhSachKhach = dsKetQua && Array.isArray(dsKetQua.duLieu) ? dsKetQua.duLieu : [khachMoi];
                        const selectDich = idSelectDich ? document.getElementById(idSelectDich) : null;

                        document.dispatchEvent(
                            new CustomEvent('khach-thue:da-tao-nhanh', {
                                detail: {
                                    selectId: idSelectDich,
                                    khachMoi: khachMoi,
                                    danhSachKhach: danhSachKhach,
                                },
                            })
                        );

                        if (selectDich) {
                            capNhatSelectKhach(selectDich, danhSachKhach, khachMoi.maKhach);
                            selectDich.dispatchEvent(new Event('change'));
                        }

                        hienThiThongBaoTaiSelect(idSelectDich, khachMoi.hoTen);
                        dongModalPhu();
                    });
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
});

