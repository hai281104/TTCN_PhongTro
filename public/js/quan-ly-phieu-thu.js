/**
 * Tương tác giao diện màn hình Quản lý Phiếu thu & Xuất Phiếu báo/Hóa đơn
 */
document.addEventListener('DOMContentLoaded', function () {
    const modalLap = document.getElementById('modalLapPhieuThu');
    const modalThanhToan = document.getElementById('modalXacNhanThanhToan');
    const nutMoLap = document.getElementById('nutMoModalLapPhieuThu');
    const cacNutDong = document.querySelectorAll('[data-dong-modal]');

    const bieuMauThanhToan = document.getElementById('bieuMauXacNhanThanhToan');
    const thongTinPhieuThanhToan = document.getElementById('thongTinPhieuThanhToan');
    const soTienPhaiThuEl = document.getElementById('soTienPhaiThuModal');
    const inputGhiChuThanhToan = document.getElementById('ghiChuThanhToan');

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
                    'Phiếu #PT-' + String(maPhieu).padStart(4, '0') + ' · Phòng ' + soPhong + ' (' + hoTen + ') · Kỳ ' + ky;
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

