@php
    $thamSoKy = (isset($thang) && isset($nam)) ? ['thang' => $thang, 'nam' => $nam] : [];
@endphp

<nav id="thanhTabDichVu" aria-label="Điều hướng quy trình dịch vụ và phiếu thu"
    class="bg-white border border-zinc-200 rounded-xl p-1.5 shadow-xs grid grid-cols-1 sm:grid-cols-3 gap-1.5">
    <a href="{{ route('dich-vu.danh-sach') }}"
        class="px-4 py-2.5 rounded-lg transition-colors flex items-center gap-3 {{ $tabHienTai === 'danh-muc' ? 'bg-zinc-900 text-white' : 'text-zinc-700 hover:bg-zinc-100' }}">
        <span class="w-6 h-6 rounded-full text-[11px] font-bold inline-flex items-center justify-center shrink-0 {{ $tabHienTai === 'danh-muc' ? 'bg-white/15 text-white' : 'bg-zinc-200/80 text-zinc-700' }}">
            1
        </span>
        <div class="min-w-0">
            <div class="text-xs font-semibold leading-tight">1. Danh mục dịch vụ</div>
            <div class="text-[11px] mt-0.5 truncate {{ $tabHienTai === 'danh-muc' ? 'text-zinc-300' : 'text-zinc-500' }}">
                Khai báo Điện, Nước, Wi-Fi, Xe &amp; Đơn giá
            </div>
        </div>
    </a>

    <a href="{{ route('su-dung-dich-vu.danh-sach', $thamSoKy) }}"
        class="px-4 py-2.5 rounded-lg transition-colors flex items-center gap-3 {{ $tabHienTai === 'su-dung' ? 'bg-zinc-900 text-white' : 'text-zinc-700 hover:bg-zinc-100' }}">
        <span class="w-6 h-6 rounded-full text-[11px] font-bold inline-flex items-center justify-center shrink-0 {{ $tabHienTai === 'su-dung' ? 'bg-white/15 text-white' : 'bg-zinc-200/80 text-zinc-700' }}">
            2
        </span>
        <div class="min-w-0">
            <div class="text-xs font-semibold leading-tight">2. Sử dụng dịch vụ</div>
            <div class="text-[11px] mt-0.5 truncate {{ $tabHienTai === 'su-dung' ? 'text-zinc-300' : 'text-zinc-500' }}">
                Chốt chỉ số &amp; số lượng theo tháng
            </div>
        </div>
    </a>

    <a href="{{ route('phieu-thu.danh-sach', $thamSoKy) }}"
        class="px-4 py-2.5 rounded-lg transition-colors flex items-center gap-3 {{ $tabHienTai === 'phieu-thu' ? 'bg-zinc-900 text-white' : 'text-zinc-700 hover:bg-zinc-100' }}">
        <span class="w-6 h-6 rounded-full text-[11px] font-bold inline-flex items-center justify-center shrink-0 {{ $tabHienTai === 'phieu-thu' ? 'bg-white/15 text-white' : 'bg-zinc-200/80 text-zinc-700' }}">
            3
        </span>
        <div class="min-w-0">
            <div class="text-xs font-semibold leading-tight">3. Phiếu thu &amp; Hóa đơn</div>
            <div class="text-[11px] mt-0.5 truncate {{ $tabHienTai === 'phieu-thu' ? 'text-zinc-300' : 'text-zinc-500' }}">
                Lập phiếu báo tiền, thu tiền &amp; xuất hóa đơn
            </div>
        </div>
    </a>
</nav>

