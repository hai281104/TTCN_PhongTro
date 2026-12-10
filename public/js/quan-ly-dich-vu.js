/**
 * Tương tác giao diện màn hình Quản lý Danh mục Dịch vụ
 */
document.addEventListener('DOMContentLoaded', function () {
    const modalThem = document.getElementById('modalThemDichVu');
    const modalSua = document.getElementById('modalSuaDichVu');
    const nutMoThem = document.getElementById('nutMoModalThemDichVu');
    const cacNutDong = document.querySelectorAll('[data-dong-modal]');

    const selectLoaiThem = document.getElementById('loaiTinhPhiThem');
    const inputDonViThem = document.getElementById('donViTinhThem');

    const bieuMauSua = document.getElementById('bieuMauSuaDichVu');
    const inputTenSua = document.getElementById('tenDichVuSua');
    const selectLoaiSua = document.getElementById('loaiTinhPhiSua');
    const inputDonViSua = document.getElementById('donViTinhSua');
    const inputDonGiaSua = document.getElementById('donGiaSua');
    const checkboxApDungSua = document.getElementById('dangApDungSua');

    const goiYDonViMacDinh = {
        THEO_CHI_SO: 'kWh',
        THEO_SO_LUONG: 'chiếc/tháng',
        CO_DINH: 'phòng/tháng',
    };

    function dinhDangTienNhap(giaTri) {
        const chiSo = String(giaTri || '').replace(/\D/g, '');
        if (!chiSo) return '';
        return chiSo.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    document.querySelectorAll('.dinh-dang-tien').forEach(function (input) {
        input.addEventListener('input', function () {
            this.value = dinhDangTienNhap(this.value);
        });
    });

    if (selectLoaiThem && inputDonViThem) {
        selectLoaiThem.addEventListener('change', function () {
            const giaTriHienTai = String(inputDonViThem.value || '').trim();
            const cacGoiY = Object.values(goiYDonViMacDinh);
            if (!giaTriHienTai || cacGoiY.indexOf(giaTriHienTai) !== -1) {
                inputDonViThem.value = goiYDonViMacDinh[this.value] || '';
            }
        });
    }

    function dongTatCaModal() {
        document.querySelectorAll('.hop-thoai-modal').forEach(function (modal) {
            modal.classList.remove('modal-hien');
            modal.classList.add('modal-an');
        });
    }

    if (nutMoThem && modalThem) {
        nutMoThem.addEventListener('click', function () {
            const oTen = document.getElementById('tenDichVuThem');
            modalThem.classList.remove('modal-an');
            modalThem.classList.add('modal-hien');
            if (oTen) oTen.focus();
        });
    }

    document.querySelectorAll('[data-hanh-dong="sua-dich-vu"]').forEach(function (nut) {
        nut.addEventListener('click', function () {
            if (!modalSua || !bieuMauSua) return;
            const maDichVu = this.getAttribute('data-ma-dich-vu');
            bieuMauSua.action = '/dich-vu/' + maDichVu;

            if (inputTenSua) inputTenSua.value = this.getAttribute('data-ten-dich-vu') || '';
            if (selectLoaiSua) selectLoaiSua.value = this.getAttribute('data-loai-tinh-phi') || 'THEO_CHI_SO';
            if (inputDonViSua) inputDonViSua.value = this.getAttribute('data-don-vi-tinh') || '';
            if (inputDonGiaSua) inputDonGiaSua.value = dinhDangTienNhap(this.getAttribute('data-don-gia') || '0');
            if (checkboxApDungSua) checkboxApDungSua.checked = this.getAttribute('data-dang-ap-dung') === '1';

            modalSua.classList.remove('modal-an');
            modalSua.classList.add('modal-hien');
            if (inputTenSua) inputTenSua.focus();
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

