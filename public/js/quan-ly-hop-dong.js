/**
 * Quản lý tương tác giao diện Quản lý hợp đồng
 */
document.addEventListener('DOMContentLoaded', function () {
    // Hàm định dạng tiền tệ với dấu chấm phân cách hàng nghìn
    function dinhDangTien(chuoi) {
        if (!chuoi && chuoi !== 0) return '';
        let chuoiSo = chuoi.toString().replace(/\D/g, '');
        if (!chuoiSo) return '';
        chuoiSo = chuoiSo.replace(/^0+(?=\d)/, '');
        return chuoiSo.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    // Khởi tạo các ô nhập tiền tệ và định dạng khi gõ
    function khoiTaoDinhDangTienTe() {
        document.querySelectorAll('.dinh-dang-tien').forEach(function (oNhap) {
            if (oNhap.dataset.daGanDinhDang) return;
            oNhap.dataset.daGanDinhDang = 'true';

            oNhap.type = 'text';
            oNhap.inputMode = 'numeric';
            oNhap.autocomplete = 'off';

            if (oNhap.value) {
                oNhap.value = dinhDangTien(oNhap.value);
            }

            oNhap.addEventListener('input', function () {
                const viTriHienTai = this.selectionStart;
                const giaTriHienTai = this.value;
                const chuSoTruoc = (giaTriHienTai.slice(0, viTriHienTai).match(/\d/g) || []).length;

                const giaTriMoi = dinhDangTien(giaTriHienTai);
                this.value = giaTriMoi;

                let chuSoDem = 0;
                let viTriMoi = 0;
                for (let i = 0; i < giaTriMoi.length; i++) {
                    if (/\d/.test(giaTriMoi[i])) {
                        chuSoDem++;
                    }
                    if (chuSoDem === chuSoTruoc) {
                        viTriMoi = i + 1;
                        break;
                    }
                }
                if (chuSoTruoc === 0) viTriMoi = 0;
                this.setSelectionRange(viTriMoi, viTriMoi);
            });
        });

        // Tự động bỏ dấu chấm trước khi submit form để gửi số nguyên chuẩn
        document.querySelectorAll('form').forEach(function (form) {
            if (form.dataset.daGanSubmitTien) return;
            form.dataset.daGanSubmitTien = 'true';

            form.addEventListener('submit', function () {
                form.querySelectorAll('.dinh-dang-tien').forEach(function (oNhap) {
                    oNhap.value = oNhap.value.replace(/\D/g, '');
                });
            });
        });
    }

    khoiTaoDinhDangTienTe();

    // Hàm loại bỏ dấu tiếng Việt để tìm kiếm không dấu
    function loaiBoDauTiengViet(chuoi) {
        if (!chuoi) return '';
        return chuoi.normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/đ/g, 'd')
            .replace(/Đ/g, 'D')
            .toLowerCase();
    }

    // 1. Quản lý Modal
    const cacNutDongModal = document.querySelectorAll('[data-dong-modal]');
    const cacModal = document.querySelectorAll('.hop-thoai-modal');

    function dongTatCaModal() {
        cacModal.forEach(function (modal) {
            modal.classList.remove('modal-hien');
            modal.classList.add('modal-an');
        });
        dongTatCaHopChon();
    }

    function moModal(idModal) {
        const modal = document.getElementById(idModal);
        if (modal) {
            modal.classList.remove('modal-an');
            modal.classList.add('modal-hien');
        }
    }

    cacNutDongModal.forEach(function (nut) {
        nut.addEventListener('click', dongTatCaModal);
    });

    cacModal.forEach(function (modal) {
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

    // 2. Mở Modal tạo hợp đồng
    const nutMoModalTao = document.querySelector('[data-hanh-dong="mo-modal-tao-hop-dong"]');
    if (nutMoModalTao) {
        nutMoModalTao.addEventListener('click', function () {
            moModal('modalTaoHopDong');
        });
    }

    // 3. Xử lý các Hộp chọn có tìm kiếm (Searchable Dropdown) & Xem chi tiết phòng trống
    const cacHopChon = document.querySelectorAll('.hop-chon-tim-kiem');
    const inputGiaThue = document.getElementById('inputGiaThueChot');
    const inputTienCoc = document.getElementById('inputTienDatCoc');
    const inputSoLuongNguoi = document.getElementById('soLuongNguoi');
    const nhanSucChuaPhong = document.getElementById('nhanSucChuaPhong');
    const chonMaPhongInput = document.getElementById('chonMaPhong');
    const khungThongTinPhongHopDong = document.getElementById('khungThongTinPhongHopDong');

    function thoatHtml(giaTri) {
        if (giaTri === null || giaTri === undefined) return '';
        return String(giaTri)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    let duLieuPhongTrong = {};
    if (chonMaPhongInput && chonMaPhongInput.dataset.duLieuPhong) {
        try {
            duLieuPhongTrong = JSON.parse(chonMaPhongInput.dataset.duLieuPhong) || {};
        } catch (e) {
            duLieuPhongTrong = {};
        }
    }

    function hienThiThongTinPhongHopDong(maPhong) {
        if (!khungThongTinPhongHopDong) return;
        const p = maPhong ? duLieuPhongTrong[String(maPhong)] : null;
        if (!p) {
            khungThongTinPhongHopDong.innerHTML = '';
            khungThongTinPhongHopDong.classList.add('hidden');
            return;
        }

        const dienTich = p.dienTich ? Number(p.dienTich) + ' m²' : 'Chưa cập nhật';
        const tienCocMacDinh = Number(p.tienCocMacDinh || p.donGiaMacDinh || 0);

        let htmlTienNghi = '';
        if (Array.isArray(p.tienNghi) && p.tienNghi.length > 0) {
            htmlTienNghi = '<div class="flex flex-wrap gap-1.5">';
            p.tienNghi.forEach(function (tn) {
                htmlTienNghi +=
                    '<span class="px-2 py-0.5 rounded-md bg-white border border-zinc-200 text-[11px] text-zinc-700">' +
                    thoatHtml(tn) +
                    '</span>';
            });
            htmlTienNghi += '</div>';
        }

        khungThongTinPhongHopDong.innerHTML =
            '<div class="flex flex-wrap items-start justify-between gap-2 pb-2.5 border-b border-zinc-200">' +
            '<div>' +
            '<div class="flex items-center gap-2 flex-wrap">' +
            '<span class="font-bold text-zinc-900 text-xs">Phòng ' +
            thoatHtml(p.soPhong) +
            '</span>' +
            '<span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-semibold">Phòng trống</span>' +
            '</div>' +
            '<div class="text-[11px] text-zinc-500 mt-0.5">' +
            thoatHtml(p.tang) +
            ' - ' +
            thoatHtml(p.tenLoaiPhong) +
            ' - ' +
            thoatHtml(dienTich) +
            '</div>' +
            '</div>' +
            '<a href="' +
            thoatHtml(p.urlChiTietPhong) +
            '" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-[11px] font-medium text-sky-700 hover:underline shrink-0">' +
            'Xem chi tiết phòng' +
            '</a>' +
            '</div>' +
            '<div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-[11px]">' +
            '<div class="bg-white rounded-lg border border-zinc-200 px-3 py-2">' +
            '<div class="text-zinc-500 text-[10px]">Đơn giá niêm yết</div>' +
            '<div class="font-semibold text-zinc-900 tabular-nums mt-0.5">' +
            thoatHtml(dinhDangTien(p.donGiaMacDinh)) +
            ' đ/tháng</div>' +
            '</div>' +
            '<div class="bg-white rounded-lg border border-zinc-200 px-3 py-2">' +
            '<div class="text-zinc-500 text-[10px]">Tiền cọc mặc định</div>' +
            '<div class="font-semibold text-emerald-700 tabular-nums mt-0.5">' +
            thoatHtml(dinhDangTien(tienCocMacDinh)) +
            ' đ</div>' +
            '</div>' +
            '<div class="bg-white rounded-lg border border-zinc-200 px-3 py-2">' +
            '<div class="text-zinc-500 text-[10px]">Sức chứa tối đa</div>' +
            '<div class="font-semibold text-zinc-900 tabular-nums mt-0.5">Tối đa ' +
            thoatHtml(p.soNguoiToiDa) +
            ' người</div>' +
            '</div>' +
            '</div>' +
            (htmlTienNghi ? '<div><div class="text-[11px] font-medium text-zinc-500 mb-1.5">Tiện nghi trang bị</div>' + htmlTienNghi + '</div>' : '') +
            (p.ghiChu ? '<div class="text-[11px] text-zinc-600 pt-1.5 border-t border-zinc-200"><span class="font-medium text-zinc-500">Ghi chú phòng:</span> ' + thoatHtml(p.ghiChu) + '</div>' : '');

        khungThongTinPhongHopDong.classList.remove('hidden');
    }

    function dongTatCaHopChon() {
        cacHopChon.forEach(function (hop) {
            const bang = hop.querySelector('.bang-lua-chon');
            if (bang) bang.classList.add('hidden');
        });
    }

    cacHopChon.forEach(function (hop) {
        const nutKichHoat = hop.querySelector('.nut-kich-hoat-chon');
        const bangLuaChon = hop.querySelector('.bang-lua-chon');
        const oNhapTimKiem = hop.querySelector('.o-nhap-tim-kiem');
        const danhSachMuc = hop.querySelectorAll('.muc-lua-chon');
        const thongBaoKhongThay = hop.querySelector('.thong-bao-khong-tim-thay');
        const hiddenInput = hop.querySelector('input[type="hidden"]');
        const nhanHienThi = hop.querySelector('.nhan-hien-thi');

        // Bật / tắt bảng chọn khi click nút
        if (nutKichHoat && bangLuaChon) {
            nutKichHoat.addEventListener('click', function (suKien) {
                suKien.stopPropagation();
                const dangMo = !bangLuaChon.classList.contains('hidden');
                dongTatCaHopChon();

                if (!dangMo) {
                    bangLuaChon.classList.remove('hidden');
                    if (oNhapTimKiem) {
                        oNhapTimKiem.value = '';
                        danhSachMuc.forEach(m => m.classList.remove('hidden'));
                        if (thongBaoKhongThay) thongBaoKhongThay.classList.add('hidden');
                        setTimeout(() => oNhapTimKiem.focus(), 50);
                    }
                }
            });
        }

        // Tìm kiếm thời gian thực
        if (oNhapTimKiem) {
            oNhapTimKiem.addEventListener('input', function () {
                const tuKhoa = loaiBoDauTiengViet(this.value.trim());
                let soLuongKhop = 0;

                danhSachMuc.forEach(function (muc) {
                    const duLieuTim = loaiBoDauTiengViet(muc.getAttribute('data-tim-kiem') || '');
                    if (duLieuTim.includes(tuKhoa)) {
                        muc.classList.remove('hidden');
                        soLuongKhop++;
                    } else {
                        muc.classList.add('hidden');
                    }
                });

                if (thongBaoKhongThay) {
                    if (soLuongKhop === 0) {
                        thongBaoKhongThay.classList.remove('hidden');
                    } else {
                        thongBaoKhongThay.classList.add('hidden');
                    }
                }
            });

            oNhapTimKiem.addEventListener('click', function (suKien) {
                suKien.stopPropagation();
            });
        }

        // Chọn một mục
        danhSachMuc.forEach(function (muc) {
            muc.addEventListener('click', function (suKien) {
                suKien.stopPropagation();
                const giaTri = this.getAttribute('data-gia-tri');
                const nhan = this.getAttribute('data-nhan');
                const donGia = this.getAttribute('data-don-gia');
                const soNguoiToiDa = this.getAttribute('data-so-nguoi-toi-da');
                const tienCocMacDinh = this.getAttribute('data-tien-coc-mac-dinh');

                if (hiddenInput) {
                    hiddenInput.value = giaTri;
                }

                if (nhanHienThi) {
                    nhanHienThi.textContent = nhan;
                    nhanHienThi.classList.remove('text-zinc-500');
                    nhanHienThi.classList.add('text-zinc-900', 'font-medium');
                }

                danhSachMuc.forEach(m => m.classList.remove('dang-chon'));
                this.classList.add('dang-chon');

                // Nếu là hộp chọn phòng: hiển thị chi tiết phòng, cập nhật đơn giá, tiền cọc và sức chứa tối đa
                if (hop.id === 'hopChonPhong') {
                    hienThiThongTinPhongHopDong(giaTri);
                }

                if (donGia && inputGiaThue) {
                    inputGiaThue.value = dinhDangTien(donGia);
                    if (inputTienCoc) {
                        inputTienCoc.value = dinhDangTien(tienCocMacDinh || donGia);
                    }
                }

                if (soNguoiToiDa && nhanSucChuaPhong) {
                    nhanSucChuaPhong.textContent = 'Tối đa ' + soNguoiToiDa + ' người';
                }

                if (soNguoiToiDa && inputSoLuongNguoi) {
                    inputSoLuongNguoi.max = soNguoiToiDa;
                    if (parseInt(inputSoLuongNguoi.value || 0) > parseInt(soNguoiToiDa)) {
                        inputSoLuongNguoi.value = soNguoiToiDa;
                    }
                }

                bangLuaChon.classList.add('hidden');
            });
        });

        // Khôi phục lựa chọn khi tải lại trang (ví dụ sau lỗi validate)
        if (hiddenInput && hiddenInput.value) {
            const mucCu = hop.querySelector('.muc-lua-chon[data-gia-tri="' + hiddenInput.value + '"]');
            if (mucCu) {
                const nhanCu = mucCu.getAttribute('data-nhan');
                if (nhanHienThi && nhanCu) {
                    nhanHienThi.textContent = nhanCu;
                    nhanHienThi.classList.remove('text-zinc-500');
                    nhanHienThi.classList.add('text-zinc-900', 'font-medium');
                }
                mucCu.classList.add('dang-chon');
                const soNguoiCu = mucCu.getAttribute('data-so-nguoi-toi-da');
                if (soNguoiCu && nhanSucChuaPhong) {
                    nhanSucChuaPhong.textContent = 'Tối đa ' + soNguoiCu + ' người';
                }
            }
            if (hop.id === 'hopChonPhong') {
                hienThiThongTinPhongHopDong(hiddenInput.value);
            }
        }
    });

    document.addEventListener('click', function (suKien) {
        if (!suKien.target.closest('.hop-chon-tim-kiem')) {
            dongTatCaHopChon();
        }
    });

    // 4. Mở Modal kết thúc / thanh lý hợp đồng
    const cacNutKetThuc = document.querySelectorAll('[data-hanh-dong="mo-modal-ket-thuc"]');
    const formKetThuc = document.getElementById('bieuMauKetThucHopDong');
    const nhanSoPhongKetThuc = document.getElementById('nhanSoPhongKetThuc');
    const nhanTienCocGoc = document.getElementById('nhanTienCocGoc');

    cacNutKetThuc.forEach(function (nut) {
        nut.addEventListener('click', function () {
            const maHopDong = this.getAttribute('data-ma-hop-dong');
            const soPhong = this.getAttribute('data-so-phong');
            const tienCoc = this.getAttribute('data-tien-coc') || 0;

            if (formKetThuc) {
                formKetThuc.action = '/hop-dong/' + maHopDong + '/ket-thuc';
            }
            if (nhanSoPhongKetThuc) {
                nhanSoPhongKetThuc.textContent = 'Phòng ' + soPhong;
            }
            if (nhanTienCocGoc) {
                nhanTienCocGoc.textContent = dinhDangTien(tienCoc) + ' đ';
            }
            const inputTienHoanCoc = document.getElementById('inputTienHoanCoc') || document.getElementById('tienHoanCoc');
            if (inputTienHoanCoc) {
                inputTienHoanCoc.value = dinhDangTien(tienCoc);
            }

            moModal('modalKetThucHopDong');
        });
    });

    // 5. Tự động mở modal và chọn phòng nếu có tham số maPhongChon trên URL
    const thamSoUrl = new URLSearchParams(window.location.search);
    const maPhongChon = thamSoUrl.get('maPhongChon');
    if (maPhongChon) {
        moModal('modalTaoHopDong');
        const hopChonPhong = document.getElementById('hopChonPhong');
        if (hopChonPhong) {
            const mucPhong = hopChonPhong.querySelector('.muc-lua-chon[data-gia-tri="' + maPhongChon + '"]');
            if (mucPhong) {
                mucPhong.click();
            }
        }
    }

    // 6. Tự điền mối quan hệ và hỗ trợ tìm người ngoài (AJAX) tại trang chi tiết hợp đồng
    const selectKhachCT = document.getElementById('maKhachOCungCT');
    const inputQuanHeCT = document.getElementById('quanHeOCungCT');
    const nutBatTimNgoai = document.getElementById('nutBatTimNguoiNgoaiCT');
    const khungTimNgoai = document.getElementById('khungTimNguoiNgoaiCT');

    if (selectKhachCT && inputQuanHeCT) {
        selectKhachCT.addEventListener('change', function () {
            const opt = this.options[this.selectedIndex];
            const quanHe = opt ? opt.getAttribute('data-quan-he') : '';
            if (quanHe) {
                inputQuanHeCT.value = quanHe;
            }
        });
    }

    if (nutBatTimNgoai && khungTimNgoai && typeof window.TimKhachApi !== 'undefined') {
        window.TimKhachApi.khoiTaoOChonKhachDon(khungTimNgoai, {
            khiChon: function (khachObj) {
                if (!khachObj || !selectKhachCT) return;
                let opt = selectKhachCT.querySelector('option[value="' + khachObj.maKhach + '"]');
                if (!opt) {
                    opt = document.createElement('option');
                    opt.value = String(khachObj.maKhach);
                    let nhan = khachObj.hoTen || '';
                    if (khachObj.soDienThoai) nhan += ' (' + khachObj.soDienThoai + ')';
                    if (!khachObj.soCCCD) nhan += ' [Chưa có CCCD]';
                    nhan += ' — Người ngoài';
                    opt.textContent = nhan;
                    selectKhachCT.appendChild(opt);
                }
                selectKhachCT.value = String(khachObj.maKhach);
                khungTimNgoai.classList.add('hidden');
            },
        });

        nutBatTimNgoai.addEventListener('click', function () {
            khungTimNgoai.classList.toggle('hidden');
            if (!khungTimNgoai.classList.contains('hidden')) {
                const oGo = khungTimNgoai.querySelector('[data-o-go-tim-khach]');
                if (oGo) oGo.focus();
            }
        });
    }
});
