/**
 * Tiện ích dùng chung: xem trước ảnh tải lên/chụp camera, phóng to ảnh (lightbox)
 * và ô tìm kiếm khách thuê bất đồng bộ không tải toàn bộ bảng.
 */
(function () {
    function thoatHtml(giaTri) {
        if (giaTri === null || giaTri === undefined) return '';
        return String(giaTri)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function ganAnhHienTai(nhomEl, urlAnh) {
        if (!nhomEl) return;
        const img = nhomEl.querySelector('[data-anh-xem-truoc]');
        const macDinh = nhomEl.querySelector('[data-anh-mac-dinh]');
        const tenTep = nhomEl.querySelector('[data-ten-tep-anh]');
        const khungXoa = nhomEl.querySelector('[data-khung-xoa-anh]');
        const hopXoa = nhomEl.querySelector('[data-xoa-anh]');
        const oChon = nhomEl.querySelector('[data-input-anh="chon"]');
        const oChup = nhomEl.querySelector('[data-input-anh="chup"]');

        if (oChon) oChon.value = '';
        if (oChup) oChup.value = '';
        if (hopXoa) hopXoa.checked = false;
        if (tenTep) {
            tenTep.textContent = '';
            tenTep.classList.add('hidden');
        }

        if (nhomEl.dataset.objectUrl) {
            URL.revokeObjectURL(nhomEl.dataset.objectUrl);
            delete nhomEl.dataset.objectUrl;
        }

        const coAnh = Boolean(urlAnh && String(urlAnh).trim() !== '');
        if (img) {
            img.src = coAnh ? urlAnh : '';
            img.setAttribute('data-phong-to-anh', coAnh ? urlAnh : '');
            img.classList.toggle('hidden', !coAnh);
            img.classList.remove('opacity-30');
        }
        if (macDinh) {
            macDinh.classList.toggle('hidden', coAnh);
        }
        if (khungXoa) {
            khungXoa.classList.toggle('hidden', !coAnh);
            khungXoa.classList.toggle('flex', coAnh);
        }
    }

    function datLaiXemTruocAnh(vungCha) {
        if (!vungCha) return;
        vungCha.querySelectorAll('[data-nhom-tai-anh]').forEach(function (nhom) {
            ganAnhHienTai(nhom, '');
        });
    }

    function moPhongToAnh(url, tieuDe) {
        const modal = document.getElementById('modalPhongToAnh');
        const img = document.getElementById('anhPhongToChinh');
        const nhan = document.getElementById('tieuDePhongToAnh');
        const link = document.getElementById('linkMoTabMoiAnh');
        if (!modal || !img || !url) return;

        img.src = url;
        if (nhan) nhan.textContent = tieuDe || 'Xem hình ảnh';
        if (link) link.href = url;
        modal.classList.remove('modal-an');
        modal.classList.add('modal-hien');
    }

    function dongPhongToAnh() {
        const modal = document.getElementById('modalPhongToAnh');
        if (!modal) return;
        modal.classList.remove('modal-hien');
        modal.classList.add('modal-an');
    }

    function timKiemKhach(thamSo) {
        const boThamSo = new URLSearchParams();
        Object.keys(thamSo || {}).forEach(function (khoa) {
            const giaTri = thamSo[khoa];
            if (giaTri !== null && giaTri !== undefined && String(giaTri) !== '') {
                boThamSo.set(khoa, String(giaTri));
            }
        });

        return fetch('/khach-thue/danh-sach-chon?' + boThamSo.toString(), {
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        }).then(function (phanHoi) {
            if (!phanHoi.ok) {
                throw new Error('Không thể tải danh sách khách thuê.');
            }
            return phanHoi.json();
        });
    }

    function khoiTaoOChonKhachDon(khungEl, tuyChon) {
        if (!khungEl || khungEl.dataset.daKhoiTaoTimKhach === '1') return;
        khungEl.dataset.daKhoiTaoTimKhach = '1';

        const cauHinh = tuyChon || {};
        const oGo = khungEl.querySelector('[data-o-go-tim-khach]');
        const oGiaTri = khungEl.querySelector('[data-gia-tri-ma-khach]');
        const hopKetQua = khungEl.querySelector('[data-ket-qua-tim-khach]');
        const theDaChon = khungEl.querySelector('[data-the-da-chon]');
        const nhanDaChon = khungEl.querySelector('[data-nhan-da-chon]');
        const nutBoChon = khungEl.querySelector('[data-bo-chon-khach]');

        let boHenGio = null;

        function anKetQua() {
            if (hopKetQua) hopKetQua.classList.add('hidden');
        }

        function chonKhach(maKhach, nhan, khachObj) {
            if (oGiaTri) {
                oGiaTri.value = maKhach ? String(maKhach) : '';
                oGiaTri.dispatchEvent(new Event('change'));
            }
            if (oGo) {
                oGo.value = '';
                oGo.classList.toggle('hidden', Boolean(maKhach && theDaChon));
            }
            if (theDaChon && nhanDaChon) {
                nhanDaChon.textContent = nhan || '';
                theDaChon.classList.toggle('hidden', !maKhach);
                theDaChon.classList.toggle('flex', Boolean(maKhach));
            } else if (oGo && maKhach) {
                oGo.value = nhan || '';
            }
            anKetQua();
            if (typeof cauHinh.khiChon === 'function') {
                cauHinh.khiChon(khachObj || null);
            }
        }

        function veKetQua(danhSach, coThem) {
            if (!hopKetQua) return;
            if (!Array.isArray(danhSach) || danhSach.length === 0) {
                hopKetQua.innerHTML =
                    '<div class="px-3 py-3 text-xs text-zinc-400 text-center">Không tìm thấy khách thuê phù hợp.</div>';
                hopKetQua.classList.remove('hidden');
                return;
            }

            let html = danhSach
                .map(function (k) {
                    const phu = [
                        k.soDienThoai ? k.soDienThoai : 'Chưa có SĐT',
                        k.soCCCD ? 'CCCD: ' + k.soCCCD : 'Chưa có CCCD',
                    ].join(' · ');
                    const nhan = k.hoTen + (k.soDienThoai ? ' (' + k.soDienThoai + ')' : '');
                    const avt = k.urlAnhChanDung
                        ? '<img src="' + thoatHtml(k.urlAnhChanDung) + '" alt="" class="w-7 h-7 rounded-full object-cover shrink-0 border border-zinc-200">'
                        : '<span class="anh-dai-dien-chu w-7 h-7 rounded-full text-[11px]">' +
                          thoatHtml((k.hoTen || '?').trim().slice(-1).toUpperCase()) +
                          '</span>';

                    return (
                        '<button type="button" data-muc-khach-tim="' +
                        thoatHtml(k.maKhach) +
                        '" data-nhan-khach-tim="' +
                        thoatHtml(nhan) +
                        '" class="w-full px-3 py-2 text-left hover:bg-zinc-50 flex items-center gap-2.5 border-b border-zinc-100 last:border-b-0">' +
                        avt +
                        '<span class="min-w-0 flex-1">' +
                        '<span class="block text-xs font-semibold text-zinc-900 truncate">' +
                        thoatHtml(k.hoTen) +
                        '</span>' +
                        '<span class="block text-[10px] text-zinc-500 truncate tabular-nums">' +
                        thoatHtml(phu) +
                        '</span>' +
                        '</span>' +
                        '</button>'
                    );
                })
                .join('');

            if (coThem) {
                html +=
                    '<div class="px-3 py-1.5 text-[10px] text-zinc-500 bg-zinc-50 text-center">Còn thêm kết quả, nhập rõ hơn để thu hẹp...</div>';
            }

            hopKetQua.innerHTML = html;
            hopKetQua.duLieuTam = danhSach;
            hopKetQua.classList.remove('hidden');
        }

        function chayTim(tuKhoa) {
            if (!hopKetQua) return;
            const thamSo = {
                tuKhoa: tuKhoa,
                chiChuaDangO: khungEl.getAttribute('data-chi-chua-dang-o') || '0',
                loaiTruMaKhach: khungEl.getAttribute('data-loai-tru-ma-khach') || '',
                maHopDong: khungEl.getAttribute('data-ma-hop-dong') || '',
                phamVi: khungEl.getAttribute('data-pham-vi') || '',
                gioiHan: 20,
            };

            hopKetQua.innerHTML =
                '<div class="px-3 py-2 text-[11px] text-zinc-400 text-center">Đang tìm kiếm...</div>';
            hopKetQua.classList.remove('hidden');

            timKiemKhach(thamSo)
                .then(function (kq) {
                    veKetQua(kq && kq.duLieu ? kq.duLieu : [], Boolean(kq && kq.coThemKetQua));
                })
                .catch(function () {
                    hopKetQua.innerHTML =
                        '<div class="px-3 py-2 text-[11px] text-red-600 text-center">Lỗi khi tải danh sách khách.</div>';
                });
        }

        if (oGo) {
            oGo.addEventListener('focus', function () {
                if (this.value.trim().length > 0 || khungEl.getAttribute('data-tai-khi-mo') === '1') {
                    chayTim(this.value.trim());
                }
            });
            oGo.addEventListener('input', function () {
                const giaTri = this.value.trim();
                clearTimeout(boHenGio);
                if (!giaTri && khungEl.getAttribute('data-tai-khi-mo') !== '1') {
                    anKetQua();
                    return;
                }
                boHenGio = setTimeout(function () {
                    chayTim(giaTri);
                }, 220);
            });
        }

        if (hopKetQua) {
            hopKetQua.addEventListener('click', function (suKien) {
                const nut = suKien.target.closest('[data-muc-khach-tim]');
                if (!nut) return;
                suKien.preventDefault();
                const ma = nut.getAttribute('data-muc-khach-tim');
                const nhan = nut.getAttribute('data-nhan-khach-tim');
                const timThay = (hopKetQua.duLieuTam || []).find(function (item) {
                    return String(item.maKhach) === String(ma);
                });
                chonKhach(ma, nhan, timThay || null);
            });
        }

        if (nutBoChon) {
            nutBoChon.addEventListener('click', function (suKien) {
                suKien.preventDefault();
                chonKhach('', '', null);
                if (oGo) oGo.focus();
            });
        }

        document.addEventListener('click', function (suKien) {
            if (!khungEl.contains(suKien.target)) {
                anKetQua();
            }
        });

        khungEl.datKhachChon = chonKhach;
    }

    document.addEventListener('change', function (suKien) {
        const inputAnh = suKien.target.closest('[data-input-anh]');
        if (inputAnh) {
            const nhom = inputAnh.closest('[data-nhom-tai-anh]');
            if (!nhom) return;
            const loai = inputAnh.getAttribute('data-input-anh');
            const loaiConLai = loai === 'chup' ? 'chon' : 'chup';
            const inputConLai = nhom.querySelector('[data-input-anh="' + loaiConLai + '"]');
            if (inputConLai) inputConLai.value = '';

            const tep = inputAnh.files && inputAnh.files[0] ? inputAnh.files[0] : null;
            if (!tep) return;

            if (nhom.dataset.objectUrl) {
                URL.revokeObjectURL(nhom.dataset.objectUrl);
            }
            const urlTam = URL.createObjectURL(tep);
            nhom.dataset.objectUrl = urlTam;

            const img = nhom.querySelector('[data-anh-xem-truoc]');
            const macDinh = nhom.querySelector('[data-anh-mac-dinh]');
            const tenTep = nhom.querySelector('[data-ten-tep-anh]');
            const hopXoa = nhom.querySelector('[data-xoa-anh]');

            if (hopXoa) hopXoa.checked = false;
            if (img) {
                img.src = urlTam;
                img.setAttribute('data-phong-to-anh', urlTam);
                img.classList.remove('hidden', 'opacity-30');
            }
            if (macDinh) macDinh.classList.add('hidden');
            if (tenTep) {
                tenTep.textContent = tep.name;
                tenTep.classList.remove('hidden');
            }
            return;
        }

        const hopXoa = suKien.target.closest('[data-xoa-anh]');
        if (hopXoa) {
            const nhom = hopXoa.closest('[data-nhom-tai-anh]');
            const img = nhom ? nhom.querySelector('[data-anh-xem-truoc]') : null;
            if (img) {
                img.classList.toggle('opacity-30', hopXoa.checked);
            }
        }
    });

    document.addEventListener('click', function (suKien) {
        const nutAnh = suKien.target.closest('[data-phong-to-anh]');
        if (nutAnh) {
            const url = nutAnh.getAttribute('data-phong-to-anh');
            if (url) {
                suKien.preventDefault();
                moPhongToAnh(url, nutAnh.getAttribute('data-tieu-de-anh') || 'Xem hình ảnh');
                return;
            }
        }

        const modalAnh = document.getElementById('modalPhongToAnh');
        if (suKien.target.closest('[data-dong-phong-to-anh]') || (modalAnh && suKien.target === modalAnh)) {
            suKien.preventDefault();
            suKien.stopPropagation();
            dongPhongToAnh();
        }
    });

    document.addEventListener(
        'keydown',
        function (suKien) {
            const modalAnh = document.getElementById('modalPhongToAnh');
            if (suKien.key === 'Escape' && modalAnh && modalAnh.classList.contains('modal-hien')) {
                suKien.preventDefault();
                suKien.stopPropagation();
                suKien.stopImmediatePropagation();
                dongPhongToAnh();
            }
        },
        true
    );

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-bo-tim-khach-don]').forEach(function (khung) {
            khoiTaoOChonKhachDon(khung);
        });
    });

    window.ganAnhHienTai = ganAnhHienTai;
    window.datLaiXemTruocAnh = datLaiXemTruocAnh;
    window.moPhongToAnh = moPhongToAnh;
    window.TimKhachApi = {
        timKiem: timKiemKhach,
        khoiTaoOChonKhachDon: khoiTaoOChonKhachDon,
    };
})();
