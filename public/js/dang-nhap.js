document.addEventListener('DOMContentLoaded', function () {
    const nutAnHien = document.getElementById('nutAnHienMatKhau');
    const oMatKhau = document.getElementById('matKhau');
    const bieuTuongHien = document.getElementById('bieuTuongHien');
    const bieuTuongAn = document.getElementById('bieuTuongAn');

    if (nutAnHien && oMatKhau && bieuTuongHien && bieuTuongAn) {
        nutAnHien.addEventListener('click', function () {
            if (oMatKhau.type === 'password') {
                oMatKhau.type = 'text';
                bieuTuongHien.classList.add('hidden');
                bieuTuongAn.classList.remove('hidden');
            } else {
                oMatKhau.type = 'password';
                bieuTuongHien.classList.remove('hidden');
                bieuTuongAn.classList.add('hidden');
            }
        });
    }
});
