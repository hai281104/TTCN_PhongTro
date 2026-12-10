/**
 * Tương tác các modal sửa, từ chối và khóa quyền khai báo trên màn hình kiểm duyệt của chủ trọ.
 */
document.addEventListener('DOMContentLoaded', function () {
    function dongTatCaModal() {
        document.querySelectorAll('.hop-thoai-modal').forEach(function (modal) {
            modal.classList.remove('modal-hien');
            modal.classList.add('modal-an');
        });
    }

    function moModal(idModal) {
        const modal = document.getElementById(idModal);
        if (!modal) return;
        modal.classList.remove('modal-an');
        modal.classList.add('modal-hien');
    }

    const modalSua = document.getElementById('modalSuaKhaiBao');
    const bieuMauSua = document.getElementById('bieuMauSuaKhaiBao');

    document.querySelectorAll('[data-hanh-dong="sua-khai-bao"]').forEach(function (nut) {
        nut.addEventListener('click', function () {
            if (!bieuMauSua || !modalSua) return;
            bieuMauSua.action = '/khai-bao-o-cung/' + this.getAttribute('data-ma-khai-bao');
            document.getElementById('kbHoTenSua').value = this.getAttribute('data-ho-ten') || '';
            document.getElementById('kbNgaySinhSua').value = this.getAttribute('data-ngay-sinh') || '';
            document.getElementById('kbGioiTinhSua').value = this.getAttribute('data-gioi-tinh') || 'NAM';
            document.getElementById('kbCccdSua').value = this.getAttribute('data-so-cccd') || '';
            document.getElementById('kbSdtSua').value = this.getAttribute('data-so-dien-thoai') || '';
            document.getElementById('kbQuanHeSua').value = this.getAttribute('data-quan-he') || '';
            document.getElementById('kbNgayVaoSua').value = this.getAttribute('data-ngay-vao') || '';
            document.getElementById('kbNgheNghiepSua').value = this.getAttribute('data-nghe-nghiep') || '';
            document.getElementById('kbDiaChiSua').value = this.getAttribute('data-dia-chi') || '';
            document.getElementById('kbGhiChuSua').value = this.getAttribute('data-ghi-chu') || '';

            if (typeof window.ganAnhHienTai === 'function') {
                window.ganAnhHienTai(modalSua.querySelector('[data-nhom-tai-anh="anhChanDung"]'), this.getAttribute('data-url-chan-dung') || '');
                window.ganAnhHienTai(modalSua.querySelector('[data-nhom-tai-anh="anhCCCDMatTruoc"]'), this.getAttribute('data-url-cccd-truoc') || '');
                window.ganAnhHienTai(modalSua.querySelector('[data-nhom-tai-anh="anhCCCDMatSau"]'), this.getAttribute('data-url-cccd-sau') || '');
            }

            moModal('modalSuaKhaiBao');
        });
    });

    const bieuMauTuChoi = document.getElementById('bieuMauTuChoiKhaiBao');
    const tenTuChoi = document.getElementById('tenKhaiBaoTuChoi');
    const oLyDoTuChoi = document.getElementById('lyDoTuChoiInput');

    document.querySelectorAll('[data-hanh-dong="tu-choi-khai-bao"]').forEach(function (nut) {
        nut.addEventListener('click', function () {
            if (!bieuMauTuChoi) return;
            bieuMauTuChoi.action = '/khai-bao-o-cung/' + this.getAttribute('data-ma-khai-bao') + '/tu-choi';
            if (tenTuChoi) tenTuChoi.textContent = this.getAttribute('data-ho-ten') || '';
            if (oLyDoTuChoi) oLyDoTuChoi.value = '';
            moModal('modalTuChoiKhaiBao');
            if (oLyDoTuChoi) oLyDoTuChoi.focus();
        });
    });

    const bieuMauKhoa = document.getElementById('bieuMauKhoaQuyenGui');
    const tenKhoa = document.getElementById('tenNguoiGuiBiKhoa');
    const oLyDoKhoa = document.getElementById('lyDoKhoaNguoiGui');

    document.querySelectorAll('[data-hanh-dong="khoa-nguoi-gui"]').forEach(function (nut) {
        nut.addEventListener('click', function () {
            if (!bieuMauKhoa) return;
            bieuMauKhoa.action = '/khach-thue/' + this.getAttribute('data-ma-khach') + '/quyen-khai-bao';
            if (tenKhoa) tenKhoa.textContent = this.getAttribute('data-ho-ten') || '';
            if (oLyDoKhoa) oLyDoKhoa.value = '';
            moModal('modalKhoaQuyenGui');
            if (oLyDoKhoa) oLyDoKhoa.focus();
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
});
