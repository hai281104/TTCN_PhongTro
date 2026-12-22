document.addEventListener('DOMContentLoaded', function () {
    function dinhDangTien(chuoi) {
        if (!chuoi && chuoi !== 0) return '';
        let chuoiSo = chuoi.toString().replace(/\D/g, '');
        if (!chuoiSo) return '';
        chuoiSo = chuoiSo.replace(/^0+(?=\d)/, '');
        return chuoiSo.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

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
                // Giữ lại vị trí con trỏ sau khi chèn dấu chấm phân cách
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

        // Bỏ dấu chấm trước khi submit để backend nhận số nguyên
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

    function loaiBoDauTiengViet(chuoi) {
        if (!chuoi) return '';
        return chuoi.normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/đ/g, 'd')
            .replace(/Đ/g, 'D')
            .toLowerCase();
    }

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
            // Không đóng modal hợp đồng nếu modal thêm nhanh khách đang mở đè lên
            const modalPhu = document.getElementById('modalThemNhanhKhach');
            if (modalPhu && modalPhu.classList.contains('modal-hien')) return;
            dongTatCaModal();
        }
    });

    const nutMoModalTao = document.querySelector('[data-hanh-dong="mo-modal-tao-hop-dong"]');
    if (nutMoModalTao) {
        nutMoModalTao.addEventListener('click', function () {
            moModal('modalTaoHopDong');
        });
    }

    // Hộp chọn phòng / khách có tìm kiếm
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

                // Đổi phòng thì cập nhật luôn thông tin phòng, đơn giá, cọc và sức chứa
                if (hop.id === 'hopChonPhong') {
                    hienThiThongTinPhongHopDong(giaTri);
                    document.dispatchEvent(new CustomEvent('hop-dong:doi-phong', { detail: { maPhong: giaTri, soNguoiToiDa: Number(soNguoiToiDa || 1) } }));
                }
                if (hop.id === 'hopChonKhach') {
                    document.dispatchEvent(new CustomEvent('hop-dong:doi-dai-dien', { detail: { maKhach: giaTri, tenKhach: nhan || '' } }));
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

        // Khôi phục lại mục đã chọn nếu form reload do lỗi validate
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

    // Modal kết thúc / thanh lý hợp đồng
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

    // Đi từ màn phòng sang (?maPhongChon=...) thì mở sẵn modal và chọn phòng đó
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

    // Thêm người ở cùng trên trang chi tiết hợp đồng
    const formThemOCungHD = document.getElementById('formThemNguoiOCungHD');
    const selectKhachCT = document.getElementById('maKhachOCungCT');
    const inputNgayVaoCT = document.getElementById('ngayVaoOCungCT');
    const inputQuanHeCT = document.getElementById('quanHeOCungCT');
    const inputGhiChuCT = document.getElementById('ghiChuOCungCT');
    const nutBatTimNgoai = document.getElementById('nutBatTimNguoiNgoaiCT');
    const khungTimNgoai = document.getElementById('khungTimNguoiNgoaiCT');
    const nutThemHangCho = document.getElementById('nutThemVaoHangChoOCungHD');
    const khungHangCho = document.getElementById('khungHangChoOCungHD');
    const danhSachHangCho = document.getElementById('danhSachHangChoOCungHD');
    const demHangCho = document.getElementById('demHangChoOCungHD');
    const nutXoaTatCaHangCho = document.getElementById('nutXoaTatCaHangChoOCungHD');
    const nhanChoTrongHD = document.getElementById('nhanChoTrongFormOCungHD');
    const khungLoiOCungHD = document.getElementById('loiChonNguoiOCungHD');
    const cacChipQuanHeHD = document.querySelectorAll('[data-goi-y-quan-he-hd]');

    let hangChoOCungHD = [];
    const soChoTrongToiDaHD = formThemOCungHD
        ? Math.max(0, parseInt(formThemOCungHD.getAttribute('data-so-cho-con-trong') || '0', 10))
        : 0;

    function anLoiOCungHD() {
        if (!khungLoiOCungHD) return;
        khungLoiOCungHD.textContent = '';
        khungLoiOCungHD.classList.add('hidden');
    }

    function hienLoiOCungHD(thongDiep) {
        if (!khungLoiOCungHD) return;
        khungLoiOCungHD.textContent = thongDiep;
        khungLoiOCungHD.classList.remove('hidden');
    }

    function dongBoChipQuanHeHD(giaTri) {
        const chuan = String(giaTri || '').trim();
        cacChipQuanHeHD.forEach(function (chip) {
            chip.classList.toggle('dang-chon', chip.getAttribute('data-goi-y-quan-he-hd') === chuan);
        });
    }

    function dinhDangNgayVn(chuoiIso) {
        if (!chuoiIso) return '-';
        const phan = String(chuoiIso).split('-');
        if (phan.length !== 3) return chuoiIso;
        return phan[2] + '/' + phan[1] + '/' + phan[0];
    }

    function veHangChoOCungHD() {
        if (!khungHangCho || !danhSachHangCho) return;

        const conLai = Math.max(0, soChoTrongToiDaHD - hangChoOCungHD.length);
        if (nhanChoTrongHD) {
            nhanChoTrongHD.textContent = conLai > 0
                ? 'Còn chọn được: ' + conLai + ' người'
                : 'Đã chọn đủ ' + soChoTrongToiDaHD + '/' + soChoTrongToiDaHD + ' chỗ trống';
        }
        if (nutThemHangCho) {
            nutThemHangCho.disabled = conLai <= 0;
        }
        if (demHangCho) {
            demHangCho.textContent = String(hangChoOCungHD.length);
        }

        if (hangChoOCungHD.length === 0) {
            danhSachHangCho.innerHTML = '';
            khungHangCho.classList.add('hidden');
            return;
        }

        khungHangCho.classList.remove('hidden');
        danhSachHangCho.innerHTML = hangChoOCungHD
            .map(function (muc, chiSo) {
                return (
                    '<div class="px-3.5 py-2.5 flex flex-wrap items-center justify-between gap-2 text-xs">' +
                    '<input type="hidden" name="danhSachNguoiOCung[' + chiSo + '][maKhach]" value="' + thoatHtml(muc.maKhach) + '">' +
                    '<input type="hidden" name="danhSachNguoiOCung[' + chiSo + '][ngayVaoO]" value="' + thoatHtml(muc.ngayVaoO) + '">' +
                    '<input type="hidden" name="danhSachNguoiOCung[' + chiSo + '][quanHeVoiNguoiKy]" value="' + thoatHtml(muc.quanHe) + '">' +
                    '<input type="hidden" name="danhSachNguoiOCung[' + chiSo + '][ghiChu]" value="' + thoatHtml(muc.ghiChu) + '">' +
                    '<div class="min-w-0">' +
                    '<div class="font-semibold text-zinc-900">' + thoatHtml(muc.hoTen) + '</div>' +
                    '<div class="text-[11px] text-zinc-500">' +
                    thoatHtml(muc.quanHe || 'Bạn cùng phòng') +
                    ' · Vào ở: <span class="tabular-nums">' + thoatHtml(dinhDangNgayVn(muc.ngayVaoO)) + '</span>' +
                    (muc.ghiChu ? ' · ' + thoatHtml(muc.ghiChu) : '') +
                    '</div>' +
                    '</div>' +
                    '<button type="button" data-xoa-hang-cho-hd="' + chiSo + '" class="px-2 py-1 rounded border border-red-200 bg-red-50 text-red-700 hover:bg-red-100 text-[11px] font-medium">Bỏ chọn</button>' +
                    '</div>'
                );
            })
            .join('');
    }

    function themVaoHangChoTuForm() {
        anLoiOCungHD();
        if (!selectKhachCT || !selectKhachCT.value) {
            hienLoiOCungHD('Vui lòng chọn khách thuê trước khi thêm vào danh sách chọn.');
            return false;
        }

        const maKhach = String(selectKhachCT.value);
        if (hangChoOCungHD.some(function (m) { return String(m.maKhach) === maKhach; })) {
            hienLoiOCungHD('Khách thuê này đã có trong danh sách chờ lưu.');
            return false;
        }

        if (hangChoOCungHD.length >= soChoTrongToiDaHD) {
            hienLoiOCungHD('Phòng chỉ còn trống tối đa ' + soChoTrongToiDaHD + ' chỗ.');
            return false;
        }

        const opt = selectKhachCT.options[selectKhachCT.selectedIndex];
        const hoTen = (opt && opt.getAttribute('data-ho-ten'))
            ? opt.getAttribute('data-ho-ten')
            : (opt ? opt.textContent.trim() : 'Khách thuê #' + maKhach);
        const ngayVaoO = inputNgayVaoCT && inputNgayVaoCT.value ? inputNgayVaoCT.value : new Date().toISOString().slice(0, 10);
        const quanHe = inputQuanHeCT && inputQuanHeCT.value.trim() ? inputQuanHeCT.value.trim() : 'Bạn cùng phòng';
        const ghiChu = inputGhiChuCT && inputGhiChuCT.value.trim() ? inputGhiChuCT.value.trim() : '';

        hangChoOCungHD.push({
            maKhach: maKhach,
            hoTen: hoTen,
            ngayVaoO: ngayVaoO,
            quanHe: quanHe,
            ghiChu: ghiChu,
        });

        selectKhachCT.value = '';
        if (inputQuanHeCT) {
            inputQuanHeCT.value = '';
            dongBoChipQuanHeHD('');
        }
        if (inputGhiChuCT) inputGhiChuCT.value = '';

        veHangChoOCungHD();
        return true;
    }

    if (selectKhachCT && inputQuanHeCT) {
        selectKhachCT.addEventListener('change', function () {
            anLoiOCungHD();
            const opt = this.options[this.selectedIndex];
            const quanHe = opt ? opt.getAttribute('data-quan-he') : '';
            if (quanHe) {
                inputQuanHeCT.value = quanHe;
                dongBoChipQuanHeHD(quanHe);
            }
        });
    }

    cacChipQuanHeHD.forEach(function (chip) {
        chip.addEventListener('click', function () {
            const giaTri = this.getAttribute('data-goi-y-quan-he-hd') || '';
            if (inputQuanHeCT) {
                inputQuanHeCT.value = giaTri;
                dongBoChipQuanHeHD(giaTri);
            }
        });
    });

    if (inputQuanHeCT) {
        inputQuanHeCT.addEventListener('input', function () {
            dongBoChipQuanHeHD(this.value);
        });
    }

    if (nutThemHangCho) {
        nutThemHangCho.addEventListener('click', function () {
            themVaoHangChoTuForm();
        });
    }

    if (danhSachHangCho) {
        danhSachHangCho.addEventListener('click', function (suKien) {
            const nutXoa = suKien.target.closest('[data-xoa-hang-cho-hd]');
            if (!nutXoa) return;
            const chiSo = parseInt(nutXoa.getAttribute('data-xoa-hang-cho-hd') || '-1', 10);
            if (chiSo >= 0) {
                hangChoOCungHD.splice(chiSo, 1);
                anLoiOCungHD();
                veHangChoOCungHD();
            }
        });
    }

    if (nutXoaTatCaHangCho) {
        nutXoaTatCaHangCho.addEventListener('click', function () {
            hangChoOCungHD = [];
            anLoiOCungHD();
            veHangChoOCungHD();
        });
    }

    if (formThemOCungHD) {
        formThemOCungHD.addEventListener('submit', function (suKien) {
            anLoiOCungHD();
            const maDangChon = selectKhachCT ? String(selectKhachCT.value || '').trim() : '';

            if (hangChoOCungHD.length === 0 && !maDangChon) {
                suKien.preventDefault();
                hienLoiOCungHD('Vui lòng chọn ít nhất một khách thuê ở cùng trước khi lưu.');
                return;
            }

            if (maDangChon && hangChoOCungHD.length > 0) {
                const trungLap = hangChoOCungHD.some(function (m) { return String(m.maKhach) === maDangChon; });
                if (trungLap) {
                    selectKhachCT.value = '';
                } else if (hangChoOCungHD.length >= soChoTrongToiDaHD) {
                    suKien.preventDefault();
                    hienLoiOCungHD('Phòng chỉ còn trống tối đa ' + soChoTrongToiDaHD + ' chỗ. Vui lòng bỏ bớt người trước khi lưu.');
                }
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
                    opt.setAttribute('data-ho-ten', khachObj.hoTen || '');
                    opt.setAttribute('data-sdt', khachObj.soDienThoai || '');
                    opt.setAttribute('data-cccd', khachObj.soCCCD || '');
                    let nhan = khachObj.hoTen || '';
                    if (khachObj.soDienThoai) nhan += ' (' + khachObj.soDienThoai + ')';
                    if (!khachObj.soCCCD) nhan += ' [Chưa có CCCD]';
                    nhan += ' — Người ngoài';
                    opt.textContent = nhan;
                    selectKhachCT.appendChild(opt);
                }
                selectKhachCT.value = String(khachObj.maKhach);
                selectKhachCT.dispatchEvent(new Event('change'));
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

    // Modal sửa / gỡ người ở cùng
    const formSuaOCungHD = document.getElementById('bieuMauSuaOCungHD');
    const oHoTenSuaHD = document.getElementById('hoTenOCungSuaHD');
    const oQuanHeSuaHD = document.getElementById('quanHeOCungSuaHD');
    const oNgayVaoSuaHD = document.getElementById('ngayVaoOCungSuaHD');
    const oGhiChuSuaHD = document.getElementById('ghiChuOCungSuaHD');

    document.querySelectorAll('[data-hanh-dong="mo-modal-sua-o-cung-hd"]').forEach(function (nut) {
        nut.addEventListener('click', function () {
            if (!formSuaOCungHD) return;
            formSuaOCungHD.action = this.getAttribute('data-url-sua') || '';
            if (oHoTenSuaHD) oHoTenSuaHD.value = this.getAttribute('data-ho-ten') || '';
            if (oQuanHeSuaHD) oQuanHeSuaHD.value = this.getAttribute('data-quan-he') || '';
            if (oNgayVaoSuaHD) oNgayVaoSuaHD.value = this.getAttribute('data-ngay-vao') || '';
            if (oGhiChuSuaHD) oGhiChuSuaHD.value = this.getAttribute('data-ghi-chu') || '';
            moModal('modalSuaNguoiOCungHD');
            if (oQuanHeSuaHD) oQuanHeSuaHD.focus();
        });
    });

    const formRoiPhongHD = document.getElementById('bieuMauRoiPhongHD');
    const moTaRoiPhongHD = document.getElementById('moTaRoiPhongHD');
    const nhanNgayVaoRoiPhongHD = document.getElementById('nhanNgayVaoRoiPhongHD');
    const oNgayRoiDiHD = document.getElementById('ngayRoiDiHD');
    const oGhiChuRoiPhongHD = document.getElementById('ghiChuRoiPhongHD');

    document.querySelectorAll('[data-hanh-dong="mo-modal-roi-phong-hd"]').forEach(function (nut) {
        nut.addEventListener('click', function () {
            if (!formRoiPhongHD) return;
            const urlRoi = this.getAttribute('data-url-roi-phong') || '';
            const hoTen = this.getAttribute('data-ho-ten') || '';
            const soPhong = this.getAttribute('data-so-phong') || '';
            const ngayVao = this.getAttribute('data-ngay-vao') || '';
            const ngayVaoVn = this.getAttribute('data-ngay-vao-hien-thi') || '-';
            const homNay = new Date().toISOString().slice(0, 10);

            formRoiPhongHD.action = urlRoi;
            if (moTaRoiPhongHD) {
                moTaRoiPhongHD.textContent = 'Gỡ ' + hoTen + ' khỏi Phòng ' + soPhong + ' và lưu vào lịch sử cư trú.';
            }
            if (nhanNgayVaoRoiPhongHD) {
                nhanNgayVaoRoiPhongHD.textContent = ngayVaoVn;
            }
            if (oNgayRoiDiHD) {
                if (ngayVao) {
                    oNgayRoiDiHD.min = ngayVao;
                    oNgayRoiDiHD.value = homNay >= ngayVao ? homNay : ngayVao;
                } else {
                    oNgayRoiDiHD.removeAttribute('min');
                    oNgayRoiDiHD.value = homNay;
                }
            }
            if (oGhiChuRoiPhongHD) oGhiChuRoiPhongHD.value = '';
            moModal('modalRoiPhongHD');
        });
    });

    // Chuyển sang sắp hết hạn thì bắt buộc có ngày kết thúc
    const selectTrangThaiSuaHD = document.getElementById('trangThaiHDSua');
    const inputNgayKetThucSuaHD = document.getElementById('ngayKetThucSuaHD');
    const dauSaoKetThucHD = document.getElementById('dauBatBuocNgayKetThucSuaHD');

    function dongBoBatBuocNgayKetThuc() {
        if (!selectTrangThaiSuaHD || !inputNgayKetThucSuaHD) return;
        const batBuoc = selectTrangThaiSuaHD.value === 'SAP_HET_HAN';
        inputNgayKetThucSuaHD.required = batBuoc;
        if (dauSaoKetThucHD) {
            dauSaoKetThucHD.classList.toggle('hidden', !batBuoc);
        }
    }

    if (selectTrangThaiSuaHD) {
        dongBoBatBuocNgayKetThuc();
        selectTrangThaiSuaHD.addEventListener('change', dongBoBatBuocNgayKetThuc);
    }

    // Danh sách người ở cùng ban đầu khi lập hợp đồng
    const khungOCungTaoHD = document.getElementById('khungNguoiOCungTaoHD');
    const boTimOCungTaoHD = document.getElementById('boTimOCungTaoHD');
    const oQuanHeTaoHD = document.getElementById('quanHeOCungTaoHDTam');
    const nutThemOCungTaoHD = document.getElementById('nutThemOCungTaoHD');
    const danhSachOCungTaoHD = document.getElementById('danhSachOCungTaoHD');
    const nhanChoTrongTaoHD = document.getElementById('nhanChoTrongOCungTaoHD');
    const loiOCungTaoHD = document.getElementById('loiOCungTaoHD');
    const oDaiDienVaoOTaoHD = document.getElementById('oDaiDienVaoOTaoHD');
    const chonMaKhachInput = document.getElementById('chonMaKhach');

    if (khungOCungTaoHD && boTimOCungTaoHD && typeof window.TimKhachApi !== 'undefined') {
        let danhSachOCungBanDau = [];
        let khachDangChonTam = null;
        let sucChuaPhongTaoHD = 0;

        function tinhChoTrongTaoHD() {
            if (sucChuaPhongTaoHD <= 0) return 0;
            const daiDienVao = !oDaiDienVaoOTaoHD || oDaiDienVaoOTaoHD.checked;
            return Math.max(0, sucChuaPhongTaoHD - (daiDienVao ? 1 : 0));
        }

        function anLoiTaoHD() {
            if (!loiOCungTaoHD) return;
            loiOCungTaoHD.textContent = '';
            loiOCungTaoHD.classList.add('hidden');
        }

        function hienLoiTaoHD(tb) {
            if (!loiOCungTaoHD) return;
            loiOCungTaoHD.textContent = tb;
            loiOCungTaoHD.classList.remove('hidden');
        }

        function veDanhSachOCungTaoHD() {
            const toiDaOCung = tinhChoTrongTaoHD();
            const conLai = Math.max(0, toiDaOCung - danhSachOCungBanDau.length);

            if (nhanChoTrongTaoHD) {
                if (sucChuaPhongTaoHD <= 0) {
                    nhanChoTrongTaoHD.textContent = 'Chọn phòng trước';
                } else {
                    nhanChoTrongTaoHD.textContent = 'Còn thêm được ' + conLai + '/' + toiDaOCung + ' người ở cùng';
                }
            }

            if (nutThemOCungTaoHD) {
                nutThemOCungTaoHD.disabled = sucChuaPhongTaoHD <= 0 || conLai <= 0;
            }

            if (!danhSachOCungTaoHD) return;
            if (danhSachOCungBanDau.length === 0) {
                danhSachOCungTaoHD.innerHTML = '';
                danhSachOCungTaoHD.classList.add('hidden');
                return;
            }

            danhSachOCungTaoHD.classList.remove('hidden');
            danhSachOCungTaoHD.innerHTML = danhSachOCungBanDau
                .map(function (muc, chiSo) {
                    return (
                        '<div class="px-3 py-2 flex items-center justify-between gap-2 text-xs">' +
                        '<input type="hidden" name="danhSachNguoiOCung[' + chiSo + '][maKhach]" value="' + thoatHtml(muc.maKhach) + '">' +
                        '<input type="hidden" name="danhSachNguoiOCung[' + chiSo + '][quanHeVoiNguoiKy]" value="' + thoatHtml(muc.quanHe) + '">' +
                        '<div class="min-w-0">' +
                        '<span class="font-semibold text-zinc-900">' + thoatHtml(muc.hoTen) + '</span>' +
                        '<span class="text-zinc-500"> · ' + thoatHtml(muc.quanHe || 'Bạn cùng phòng') + '</span>' +
                        '</div>' +
                        '<button type="button" data-xoa-ocung-tao-hd="' + chiSo + '" class="text-red-600 hover:underline text-[11px] font-medium shrink-0">Bỏ</button>' +
                        '</div>'
                    );
                })
                .join('');
        }

        window.TimKhachApi.khoiTaoOChonKhachDon(boTimOCungTaoHD, {
            khiChon: function (khachObj) {
                anLoiTaoHD();
                khachDangChonTam = khachObj || null;
            },
        });

        document.addEventListener('hop-dong:doi-phong', function (suKien) {
            const chiTiet = suKien.detail || {};
            sucChuaPhongTaoHD = Number(chiTiet.soNguoiToiDa || 0);
            const toiDaOCung = tinhChoTrongTaoHD();
            if (danhSachOCungBanDau.length > toiDaOCung) {
                danhSachOCungBanDau = danhSachOCungBanDau.slice(0, toiDaOCung);
            }
            anLoiTaoHD();
            veDanhSachOCungTaoHD();
        });

        document.addEventListener('hop-dong:doi-dai-dien', function (suKien) {
            const chiTiet = suKien.detail || {};
            const maDaiDien = String(chiTiet.maKhach || '');
            const tenDaiDien = String(chiTiet.tenKhach || '').split('(')[0].trim();
            boTimOCungTaoHD.setAttribute('data-loai-tru-ma-khach', maDaiDien);
            const nutThemNhanh = document.getElementById('nutMoThemNhanhOCungTaoHD');
            if (nutThemNhanh) {
                nutThemNhanh.setAttribute('data-ma-khach-lien-ket', maDaiDien);
                nutThemNhanh.setAttribute('data-ten-khach-lien-ket', tenDaiDien);
            }
            danhSachOCungBanDau = danhSachOCungBanDau.filter(function (m) {
                return String(m.maKhach) !== maDaiDien;
            });
            veDanhSachOCungTaoHD();
        });

        // Điền luôn khách vừa tạo từ modal thêm nhanh vào ô chọn
        document.addEventListener('khach-thue:da-tao-nhanh', function (suKien) {
            const chiTiet = suKien.detail || {};
            if (chiTiet.selectId !== 'maKhachOCungTaoHDTam') return;
            const khachMoi = chiTiet.khachMoi;
            if (!khachMoi || !khachMoi.maKhach) return;

            anLoiTaoHD();
            khachDangChonTam = khachMoi;
            const nhan = khachMoi.hoTen + (khachMoi.soDienThoai ? ' (' + khachMoi.soDienThoai + ')' : '');
            if (typeof boTimOCungTaoHD.datKhachChon === 'function') {
                boTimOCungTaoHD.datKhachChon(String(khachMoi.maKhach), nhan, khachMoi);
            }
            if (oQuanHeTaoHD && khachMoi.quanHeVoiNguoiChinh) {
                oQuanHeTaoHD.value = khachMoi.quanHeVoiNguoiChinh;
            }
        });

        if (oDaiDienVaoOTaoHD) {
            oDaiDienVaoOTaoHD.addEventListener('change', function () {
                const toiDaOCung = tinhChoTrongTaoHD();
                if (danhSachOCungBanDau.length > toiDaOCung) {
                    danhSachOCungBanDau = danhSachOCungBanDau.slice(0, toiDaOCung);
                }
                veDanhSachOCungTaoHD();
            });
        }

        if (nutThemOCungTaoHD) {
            nutThemOCungTaoHD.addEventListener('click', function () {
                anLoiTaoHD();
                if (sucChuaPhongTaoHD <= 0) {
                    hienLoiTaoHD('Vui lòng chọn phòng trống trước khi thêm người ở cùng.');
                    return;
                }
                if (!khachDangChonTam || !khachDangChonTam.maKhach) {
                    hienLoiTaoHD('Vui lòng tìm và chọn một khách thuê ở cùng.');
                    return;
                }
                const maDaiDien = chonMaKhachInput ? String(chonMaKhachInput.value || '') : '';
                if (maDaiDien && String(khachDangChonTam.maKhach) === maDaiDien) {
                    hienLoiTaoHD('Người đại diện ký hợp đồng không thể thêm lặp lại làm người ở cùng.');
                    return;
                }
                if (danhSachOCungBanDau.some(function (m) { return String(m.maKhach) === String(khachDangChonTam.maKhach); })) {
                    hienLoiTaoHD('Khách thuê này đã có trong danh sách người ở cùng.');
                    return;
                }
                if (danhSachOCungBanDau.length >= tinhChoTrongTaoHD()) {
                    hienLoiTaoHD('Phòng đã đạt số lượng người tối đa.');
                    return;
                }

                danhSachOCungBanDau.push({
                    maKhach: String(khachDangChonTam.maKhach),
                    hoTen: khachDangChonTam.hoTen || 'Khách thuê',
                    quanHe: oQuanHeTaoHD && oQuanHeTaoHD.value.trim() ? oQuanHeTaoHD.value.trim() : 'Bạn cùng phòng',
                });

                khachDangChonTam = null;
                if (typeof boTimOCungTaoHD.datKhachChon === 'function') {
                    boTimOCungTaoHD.datKhachChon('', '', null);
                }
                if (oQuanHeTaoHD) oQuanHeTaoHD.value = '';
                veDanhSachOCungTaoHD();
            });
        }

        if (danhSachOCungTaoHD) {
            danhSachOCungTaoHD.addEventListener('click', function (suKien) {
                const nutXoa = suKien.target.closest('[data-xoa-ocung-tao-hd]');
                if (!nutXoa) return;
                const chiSo = parseInt(nutXoa.getAttribute('data-xoa-ocung-tao-hd') || '-1', 10);
                if (chiSo >= 0) {
                    danhSachOCungBanDau.splice(chiSo, 1);
                    anLoiTaoHD();
                    veDanhSachOCungTaoHD();
                }
            });
        }

        // Khôi phục sức chứa nếu form reload do lỗi validate
        if (chonMaPhongInput && chonMaPhongInput.value && duLieuPhongTrong[String(chonMaPhongInput.value)]) {
            sucChuaPhongTaoHD = Number(duLieuPhongTrong[String(chonMaPhongInput.value)].soNguoiToiDa || 0);
        }
        if (chonMaKhachInput && chonMaKhachInput.value) {
            boTimOCungTaoHD.setAttribute('data-loai-tru-ma-khach', String(chonMaKhachInput.value));
        }
        veDanhSachOCungTaoHD();
    }
});
