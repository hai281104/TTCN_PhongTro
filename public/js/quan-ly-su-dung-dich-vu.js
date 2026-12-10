/**
 * Tương tác màn hình Thiết lập Dịch vụ Phòng đang sử dụng & Chốt chỉ số theo kỳ
 */
document.addEventListener('DOMContentLoaded', function () {
    const danhSachDong = document.getElementById('danhSachDongChotSo');
    const bieuMauChotSo = document.getElementById('bieuMauChotSo');
    const tongTienDuKienEl = document.getElementById('tongTienDuKienChotSo');
    const khungLoiChotSo = document.getElementById('loiChotSoDichVu');

    function dinhDangTien(so) {
        return new Intl.NumberFormat('vi-VN').format(Math.round(Number(so || 0))) + ' đ';
    }

    function dinhDangSoGon(so) {
        if (so === null || so === undefined || so === '') return '0';
        const n = Number(so);
        if (Number.isNaN(n)) return '0';
        return Number.isInteger(n) ? String(n) : String(parseFloat(n.toFixed(2)));
    }

    // 1. Tương tác khối Đăng ký dịch vụ phòng: khi đổi sang "Miễn phí theo hợp đồng" -> tự gán giá 0đ và khóa sửa giá
    document.querySelectorAll('.o-chon-mien-phi-dk').forEach(function (selectMienPhi) {
        selectMienPhi.addEventListener('change', function () {
            const dong = this.closest('tr[data-dong-dang-ky]');
            if (!dong) return;
            const oGia = dong.querySelector('.o-gia-thoa-thuan');
            if (!oGia) return;

            const laMienPhi = this.value === '1';
            if (laMienPhi) {
                oGia.value = '0';
                oGia.readOnly = true;
                oGia.classList.add('bg-emerald-50', 'text-emerald-700', 'font-semibold');
                oGia.classList.remove('bg-zinc-50', 'text-zinc-900');
            } else {
                const giaDanhMuc = oGia.getAttribute('data-gia-danh-muc') || '0';
                if (Number(oGia.value) === 0) {
                    oGia.value = giaDanhMuc;
                }
                oGia.readOnly = false;
                oGia.classList.remove('bg-emerald-50', 'text-emerald-700', 'font-semibold');
                oGia.classList.add('bg-zinc-50', 'text-zinc-900');
            }
        });
    });

    // 2. Tương tác khối Chốt chỉ số & sản lượng kỳ
    function tinhLaiDongVaTong() {
        if (!danhSachDong) return true;
        let tongTien = 0;
        let tatCaHopLe = true;

        danhSachDong.querySelectorAll('tr[data-ma-dv]').forEach(function (dong) {
            const checkbox = dong.querySelector('.o-chon-ap-dung');
            const oAnMienPhi = dong.querySelector('.o-an-mien-phi-ky');
            const loaiTinhPhi = dong.getAttribute('data-loai-tinh-phi');
            const donVi = dong.getAttribute('data-don-vi') || '';
            const inputCu = dong.querySelector('.o-chi-so-cu');
            const inputMoi = dong.querySelector('.o-chi-so-moi');
            const inputSoLuong = dong.querySelector('.o-so-luong');
            const inputDonGia = dong.querySelector('.o-don-gia');
            const hienThiSoLuong = dong.querySelector('.hien-thi-so-luong');
            const hienThiThanhTien = dong.querySelector('.hien-thi-thanh-tien');

            const apDung = !checkbox || checkbox.checked;
            const laMienPhi = oAnMienPhi && oAnMienPhi.value === '1';
            dong.classList.toggle('opacity-50', !apDung);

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

            const donGia = laMienPhi
                ? 0
                : Math.max(0, Number(String(inputDonGia ? inputDonGia.value : 0).replace(/\D/g, '')));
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

    if (danhSachDong) {
        tinhLaiDongVaTong();
        danhSachDong.addEventListener('input', tinhLaiDongVaTong);
        danhSachDong.addEventListener('change', tinhLaiDongVaTong);
    }

    if (bieuMauChotSo) {
        bieuMauChotSo.addEventListener('submit', function (suKien) {
            if (khungLoiChotSo) {
                khungLoiChotSo.innerHTML = '';
                khungLoiChotSo.classList.add('hidden');
            }
            if (!tinhLaiDongVaTong()) {
                suKien.preventDefault();
                if (khungLoiChotSo) {
                    khungLoiChotSo.innerHTML =
                        '<div>- Có dịch vụ tính theo chỉ số có Chỉ số mới nhỏ hơn Chỉ số cũ. Vui lòng kiểm tra các ô viền đỏ.</div>';
                    khungLoiChotSo.classList.remove('hidden');
                }
            }
        });
    }
});
