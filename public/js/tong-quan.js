/**
 * Quản lý tương tác giao diện trang Tổng quan / Cổng khách thuê
 */
document.addEventListener('DOMContentLoaded', function () {
    // Bật/tắt bảng chi tiết các khoản phí trong phiếu thu
    document.querySelectorAll('[data-hanh-dong="xem-chi-tiet-hoa-don"]').forEach(function (nut) {
        nut.addEventListener('click', function () {
            const maHoaDon = this.getAttribute('data-ma-hoa-don');
            const phanTuChiTiet = document.getElementById('chiTietHoaDon-' + maHoaDon);

            if (phanTuChiTiet) {
                const dangMo = !phanTuChiTiet.classList.contains('hidden');
                phanTuChiTiet.classList.toggle('hidden', dangMo);
                this.textContent = dangMo ? 'Xem chi tiết' : 'Thu gọn';
            }
        });
    });

    function moModal(idModal) {
        const modal = idModal ? document.getElementById(idModal) : null;
        if (!modal) return;
        modal.classList.remove('modal-an');
        modal.classList.add('modal-hien');
    }

    function dongTatCaModal() {
        document.querySelectorAll('.hop-thoai-modal').forEach(function (modal) {
            modal.classList.remove('modal-hien');
            modal.classList.add('modal-an');
        });
    }

    document.querySelectorAll('[data-mo-modal-khach]').forEach(function (nut) {
        nut.addEventListener('click', function () {
            moModal(this.getAttribute('data-mo-modal-khach'));
        });
    });

    document.querySelectorAll('[data-dong-modal]').forEach(function (nut) {
        nut.addEventListener('click', dongTatCaModal);
    });

    document.querySelectorAll('.hop-thoai-modal').forEach(function (modal) {
        modal.addEventListener('click', function (suKien) {
            if (suKien.target === modal) dongTatCaModal();
        });
    });

    document.addEventListener('keydown', function (suKien) {
        if (suKien.key === 'Escape') dongTatCaModal();
    });

    const modalMacDinh = document.body ? document.body.getAttribute('data-mo-modal-mac-dinh') : '';
    if (modalMacDinh) {
        moModal(modalMacDinh);
    }
});
