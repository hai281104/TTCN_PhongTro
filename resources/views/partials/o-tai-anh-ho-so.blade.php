@php
    $tenChup = $tenChup ?? ($tenTruong . 'Chup');
    $cheDoCamera = $cheDoCamera ?? ($tenTruong === 'anhChanDung' ? 'user' : 'environment');
    $urlHienTai = $urlHienTai ?? null;
    $choPhepXoa = $choPhepXoa ?? false;
    $tenCoXoa = 'xoa' . ucfirst($tenTruong);
    $idGoc = $idGoc ?? $tenTruong;
    $lopKhung = $tenTruong === 'anhChanDung' ? 'khung-xem-truoc-anh khung-chan-dung' : 'khung-xem-truoc-anh';
@endphp
<div class="the-tai-anh" data-nhom-tai-anh="{{ $tenTruong }}">
    <div class="nhan-tai-anh">{{ $nhan }}</div>

    <div class="{{ $lopKhung }}">
        <img src="{{ $urlHienTai ?: '' }}"
            alt="{{ $nhan }}"
            title="Nhấp để phóng to"
            data-anh-xem-truoc
            data-phong-to-anh="{{ $urlHienTai ?: '' }}"
            data-tieu-de-anh="{{ $nhan }}"
            class="{{ $urlHienTai ? '' : 'hidden' }}">
        <span data-anh-mac-dinh class="trang-thai-chua-co-anh {{ $urlHienTai ? 'hidden' : '' }}">
            @if ($tenTruong === 'anhChanDung')
                <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            @else
                <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M3 7a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7zm4 4h4m-4 3h6m4-3h.01"></path>
                </svg>
            @endif
            <span>{{ $ghiChuTrong ?? 'Chưa có ảnh' }}</span>
        </span>
    </div>

    <div class="nhom-nut-tai-anh">
        <label for="{{ $idGoc }}Chon" class="nut-tai-anh">
            <svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 4v12m0-12l-4 4m4-4l4 4"></path>
            </svg>
            <span>Tải lên</span>
            <input type="file" name="{{ $tenTruong }}" id="{{ $idGoc }}Chon" accept="image/jpeg,image/png,image/webp,image/*" data-input-anh="chon" class="sr-only">
        </label>

        <label for="{{ $idGoc }}Chup" class="nut-tai-anh nut-chup-anh">
            <svg aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 9a2 2 0 012-2h2l1.5-2h7L17 7h2a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9zm9 3a3 3 0 100 6 3 3 0 000-6z"></path>
            </svg>
            <span>Chụp</span>
            <input type="file" name="{{ $tenChup }}" id="{{ $idGoc }}Chup" accept="image/*" capture="{{ $cheDoCamera }}" data-input-anh="chup" class="sr-only">
        </label>
    </div>

    <div data-ten-tep-anh class="text-[11px] text-zinc-500 text-center truncate hidden"></div>

    @if ($choPhepXoa)
        <label data-khung-xoa-anh class="dong-xoa-anh {{ $urlHienTai ? 'flex' : 'hidden' }}">
            <input type="checkbox" name="{{ $tenCoXoa }}" value="1" data-xoa-anh class="rounded">
            <span>Xóa ảnh hiện tại</span>
        </label>
    @endif
</div>
