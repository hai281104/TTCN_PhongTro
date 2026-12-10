<?php

namespace App\Http\Controllers;

use App\Models\DichVu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DichVuController extends Controller
{
    // Hiển thị danh mục dịch vụ và bảng quản lý đơn giá hiện hành.
    public function danhSach(Request $yeuCau)
    {
        $truyVan = DichVu::query();

        if ($yeuCau->filled('tuKhoa')) {
            $tuKhoa = trim($yeuCau->input('tuKhoa'));
            $truyVan->where(function ($sub) use ($tuKhoa) {
                $sub->where('tenDichVu', 'like', "%{$tuKhoa}%")
                    ->orWhere('donViTinh', 'like', "%{$tuKhoa}%");
            });
        }

        $cacLoaiHopLe = [
            DichVu::LOAI_THEO_CHI_SO,
            DichVu::LOAI_THEO_SO_LUONG,
            DichVu::LOAI_CO_DINH,
        ];
        if ($yeuCau->filled('loaiTinhPhi') && in_array($yeuCau->input('loaiTinhPhi'), $cacLoaiHopLe, true)) {
            $truyVan->where('loaiTinhPhi', $yeuCau->input('loaiTinhPhi'));
        }

        if ($yeuCau->filled('trangThai') && in_array($yeuCau->input('trangThai'), ['0', '1'], true)) {
            $truyVan->where('dangApDung', (int) $yeuCau->input('trangThai'));
        }

        $danhSachDichVu = $truyVan->withCount('suDungDichVu')
            ->orderBy('maDichVu', 'asc')
            ->get();

        $tongDichVu = DichVu::count();
        $soDangApDung = DichVu::where('dangApDung', 1)->count();
        $soTheoChiSo = DichVu::where('loaiTinhPhi', DichVu::LOAI_THEO_CHI_SO)->count();
        $soTheoSoLuong = DichVu::where('loaiTinhPhi', DichVu::LOAI_THEO_SO_LUONG)->count();
        $soCoDinh = DichVu::where('loaiTinhPhi', DichVu::LOAI_CO_DINH)->count();
        $danhSachLoaiTinhPhi = DichVu::layDanhSachLoaiTinhPhi();

        return view('quan-ly-dich-vu.danh-sach', compact(
            'danhSachDichVu',
            'tongDichVu',
            'soDangApDung',
            'soTheoChiSo',
            'soTheoSoLuong',
            'soCoDinh',
            'danhSachLoaiTinhPhi'
        ));
    }

    // Thêm dịch vụ mới vào danh mục.
    public function taoMoi(Request $yeuCau)
    {
        $duLieuHopLe = $this->xacThucDuLieuDichVu($yeuCau);

        $dichVu = DichVu::create([
            'tenDichVu' => trim($duLieuHopLe['tenDichVu']),
            'donGia' => $duLieuHopLe['donGia'],
            'donViTinh' => trim($duLieuHopLe['donViTinh']),
            'loaiTinhPhi' => $duLieuHopLe['loaiTinhPhi'],
            'dangApDung' => $yeuCau->has('dangApDung') ? ($yeuCau->boolean('dangApDung') ? 1 : 0) : 1,
        ]);

        return redirect()->route('dich-vu.danh-sach')
            ->with('thongBaoThanhCong', "Đã thêm dịch vụ \"{$dichVu->tenDichVu}\" vào danh mục.");
    }

    // Cập nhật thông tin dịch vụ & đơn giá hiện hành (không làm thay đổi đơn giá đã chốt của tháng cũ).
    public function capNhat(Request $yeuCau, $maDichVu)
    {
        $dichVu = DichVu::findOrFail($maDichVu);
        $duLieuHopLe = $this->xacThucDuLieuDichVu($yeuCau, $dichVu->maDichVu);

        $dichVu->update([
            'tenDichVu' => trim($duLieuHopLe['tenDichVu']),
            'donGia' => $duLieuHopLe['donGia'],
            'donViTinh' => trim($duLieuHopLe['donViTinh']),
            'loaiTinhPhi' => $duLieuHopLe['loaiTinhPhi'],
            'dangApDung' => $yeuCau->has('dangApDung') ? ($yeuCau->boolean('dangApDung') ? 1 : 0) : $dichVu->dangApDung,
        ]);

        return redirect()->route('dich-vu.danh-sach')
            ->with('thongBaoThanhCong', "Đã cập nhật dịch vụ \"{$dichVu->tenDichVu}\". Các kỳ sử dụng cũ vẫn giữ nguyên đơn giá đã chốt.");
    }

    // Bật / tắt trạng thái áp dụng của dịch vụ.
    public function doiTrangThai($maDichVu)
    {
        $dichVu = DichVu::findOrFail($maDichVu);
        $trangThaiMoi = $dichVu->dangApDung ? 0 : 1;
        $dichVu->update(['dangApDung' => $trangThaiMoi]);

        $nhan = $trangThaiMoi ? 'Đang áp dụng' : 'Ngưng áp dụng';

        return back()->with('thongBaoThanhCong', "Dịch vụ \"{$dichVu->tenDichVu}\" đã chuyển sang trạng thái {$nhan}.");
    }

    // Xóa dịch vụ khỏi danh mục (chỉ cho phép khi chưa từng phát sinh sử dụng theo kỳ).
    public function xoa($maDichVu)
    {
        $dichVu = DichVu::findOrFail($maDichVu);

        if ($dichVu->suDungDichVu()->exists()) {
            return back()->with(
                'thongBaoLoi',
                "Dịch vụ \"{$dichVu->tenDichVu}\" đã phát sinh dữ liệu sử dụng theo kỳ, không thể xóa để bảo toàn lịch sử hóa đơn. Hãy chuyển sang Ngưng áp dụng nếu không dùng nữa."
            );
        }

        $tenDichVu = $dichVu->tenDichVu;
        $dichVu->delete();

        return redirect()->route('dich-vu.danh-sach')
            ->with('thongBaoThanhCong', "Đã xóa dịch vụ \"{$tenDichVu}\" khỏi danh mục.");
    }

    // Làm sạch định dạng tiền tệ và xác thực dữ liệu đầu vào cho dịch vụ.
    private function xacThucDuLieuDichVu(Request $yeuCau, $maDichVuBoQua = null)
    {
        if ($yeuCau->has('donGia') && is_string($yeuCau->input('donGia'))) {
            $yeuCau->merge([
                'donGia' => str_replace(['.', ',', ' '], '', $yeuCau->input('donGia')),
            ]);
        }

        return $yeuCau->validate([
            'tenDichVu' => [
                'required',
                'string',
                'max:100',
                Rule::unique('DichVu', 'tenDichVu')->ignore($maDichVuBoQua, 'maDichVu'),
            ],
            'donGia' => ['required', 'numeric', 'min:0'],
            'donViTinh' => ['required', 'string', 'max:30'],
            'loaiTinhPhi' => ['required', 'in:THEO_CHI_SO,THEO_SO_LUONG,CO_DINH'],
            'dangApDung' => ['nullable', 'boolean'],
        ], [
            'tenDichVu.required' => 'Vui lòng nhập tên dịch vụ.',
            'tenDichVu.max' => 'Tên dịch vụ không được vượt quá 100 ký tự.',
            'tenDichVu.unique' => 'Tên dịch vụ này đã tồn tại trong danh mục.',
            'donGia.required' => 'Vui lòng nhập đơn giá hiện hành.',
            'donGia.numeric' => 'Đơn giá dịch vụ phải là số hợp lệ.',
            'donGia.min' => 'Đơn giá dịch vụ không được âm.',
            'donViTinh.required' => 'Vui lòng nhập đơn vị tính (vd: kWh, m3, chiếc/tháng...).',
            'donViTinh.max' => 'Đơn vị tính không được vượt quá 30 ký tự.',
            'loaiTinhPhi.required' => 'Vui lòng chọn loại tính phí cho dịch vụ.',
            'loaiTinhPhi.in' => 'Loại tính phí được chọn không hợp lệ.',
        ]);
    }
}

