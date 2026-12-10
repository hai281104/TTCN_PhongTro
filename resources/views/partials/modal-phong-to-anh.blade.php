<!-- MODAL PHÓNG TO HÌNH ẢNH HỒ SƠ (CHÂN DUNG / CCCD) -->
<div id="modalPhongToAnh" role="dialog" aria-modal="true" aria-labelledby="tieuDePhongToAnh" class="hop-thoai-modal-anh modal-an fixed inset-0 z-[80] items-center justify-center p-4">
    <div class="khung-anh-phong-to relative max-w-4xl w-full flex flex-col items-center gap-3">
        <div class="w-full flex items-center justify-between gap-3 text-white text-xs px-1">
            <span id="tieuDePhongToAnh" class="font-semibold truncate text-sm">Xem hình ảnh</span>
            <div class="flex items-center gap-2 shrink-0">
                <a id="linkMoTabMoiAnh" href="#" target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center gap-1.5 h-8 px-3 rounded-lg bg-white/10 hover:bg-white/20 text-white font-medium transition-colors">
                    <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14 5h5v5m0-5L10 14M19 13v5a1 1 0 01-1 1H6a1 1 0 01-1-1V6a1 1 0 011-1h5"></path>
                    </svg>
                    <span>Mở tab mới</span>
                </a>
                <button type="button" data-dong-phong-to-anh aria-label="Đóng xem ảnh"
                    class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white inline-flex items-center justify-center transition-colors">
                    <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
        <div class="bg-slate-900 rounded-xl border border-white/15 p-2.5 max-h-[82vh] flex items-center justify-center overflow-hidden shadow-2xl">
            <img id="anhPhongToChinh" src="" alt="Hình ảnh hồ sơ" class="max-h-[76vh] max-w-full object-contain rounded-lg">
        </div>
    </div>
</div>
