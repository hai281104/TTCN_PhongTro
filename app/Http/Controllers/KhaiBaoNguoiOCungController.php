<?php

namespace App\Http\Controllers;

use App\Models\HopDong;
use App\Models\KhaiBaoNguoiOCung;
use App\Models\KhachThue;
use App\Models\LichSuCuTru;
use App\Models\MoiQuanHeKhach;
use App\Models\PhongTro;
use App\Support\LuuTruAnhHoSo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KhaiBaoNguoiOCungController extends Controller
{
    /**
     * Hiển thị hàng đợi kiểm duyệt khai báo người ở cùng do khách thuê gửi lên.
     */
    public function danhSach(Request $yeuCau)
    {
        $trangThaiMacDinh = $yeuCau->has('trangThaiDuyet')
            ? (string) $yeuCau->input('trangThaiDuyet')
            : KhaiBaoNguoiOCung::TRANG_THAI_CHO_DUYET;

        $truyVan = KhaiBaoNguoiOCung::with([
            'hopDong.phongTro.loaiPhong',
            'hopDong.khachThue',
            'hopDong.cuTruHienTai',
            'khachGui.nguoiDung',
            'nguoiDuyet',
            'khachDaTao',
        ]);

        $cacTrangThaiHopLe = [
            KhaiBaoNguoiOCung::TRANG_THAI_CHO_DUYET,
            KhaiBaoNguoiOCung::TRANG_THAI_DA_DUYET,
            KhaiBaoNguoiOCung::TRANG_THAI_TU_CHOI,
        ];
        if (in_array($trangThaiMacDinh, $cacTrangThaiHopLe, true)) {
            $truyVan->where('trangThaiDuyet', $trangThaiMacDinh);
        }

        if ($yeuCau->filled('maPhong') && is_numeric($yeuCau->input('maPhong'))) {
            $maPhong = (int) $yeuCau->input('maPhong');
            $truyVan->whereHas('hopDong', function ($q) use ($maPhong) {
                $q->where('maPhong', $maPhong);
            });
        }

        if ($yeuCau->filled('maHopDong') && is_numeric($yeuCau->input('maHopDong'))) {
            $truyVan->where('maHopDong', (int) $yeuCau->input('maHopDong'));
        }

        if ($yeuCau->filled('tuKhoa')) {
            $tuKhoa = trim((string) $yeuCau->input('tuKhoa'));
            $truyVan->where(function ($sub) use ($tuKhoa) {
                $sub->where('hoTen', 'like', "%{$tuKhoa}%")
                    ->orWhere('soCCCD', 'like', "%{$tuKhoa}%")
                    ->orWhere('soDienThoai', 'like', "%{$tuKhoa}%")
                    ->orWhere('quanHeVoiNguoiKy', 'like', "%{$tuKhoa}%")
                    ->orWhereHas('khachGui', function ($q) use ($tuKhoa) {
                        $q->where('hoTen', 'like', "%{$tuKhoa}%");
                    })
                    ->orWhereHas('hopDong.phongTro', function ($q) use ($tuKhoa) {
                        $q->where('soPhong', 'like', "%{$tuKhoa}%");
                    });
            });
        }

        $danhSachKhaiBao = $truyVan
            ->orderByRaw("FIELD(trangThaiDuyet, 'CHO_DUYET', 'TU_CHOI', 'DA_DUYET')")
            ->orderByDesc('ngayGui')
            ->paginate(12)
            ->withQueryString();

        $soChoDuyet = KhaiBaoNguoiOCung::where('trangThaiDuyet', KhaiBaoNguoiOCung::TRANG_THAI_CHO_DUYET)->count();
        $soDaDuyet = KhaiBaoNguoiOCung::where('trangThaiDuyet', KhaiBaoNguoiOCung::TRANG_THAI_DA_DUYET)->count();
        $soTuChoi = KhaiBaoNguoiOCung::where('trangThaiDuyet', KhaiBaoNguoiOCung::TRANG_THAI_TU_CHOI)->count();
        $soTaiKhoanBiKhoa = KhachThue::where('dangHoatDong', 1)->where('choPhepTuKhaiBao', 0)->count();

        $danhSachPhong = PhongTro::where('dangHoatDong', 1)
            ->orderBy('soPhong', 'asc')
            ->get(['maPhong', 'soPhong', 'tang']);

        $danhSachKhachBiKhoa = KhachThue::with('nguoiDung')
            ->where('dangHoatDong', 1)
            ->where('choPhepTuKhaiBao', 0)
            ->orderBy('hoTen', 'asc')
            ->get(['maKhach', 'maNguoiDung', 'hoTen', 'soDienThoai', 'lyDoKhoaKhaiBao']);

        $danhSachLoaiQuanHe = MoiQuanHeKhach::DANH_SACH_LOAI_QUAN_HE;
        $trangThaiDangLoc = $trangThaiMacDinh;

        return view('quan-ly-khach-o-cung.duyet-khai-bao', compact(
            'danhSachKhaiBao',
            'trangThaiDangLoc',
            'soChoDuyet',
            'soDaDuyet',
            'soTuChoi',
            'soTaiKhoanBiKhoa',
            'danhSachPhong',
            'danhSachKhachBiKhoa',
            'danhSachLoaiQuanHe'
        ));
    }

    /**
     * Chủ trọ chỉnh sửa nội dung bản khai báo trước khi xác nhận duyệt (CCCD và SĐT không bắt buộc).
     */
    public function capNhat(Request $yeuCau, $maKhaiBao)
    {
        $khaiBao = KhaiBaoNguoiOCung::findOrFail($maKhaiBao);

        if (!$khaiBao->dangChoDuyet()) {
            return back()->with('thongBaoLoi', 'Chỉ có thể chỉnh sửa trực tiếp bản khai báo đang ở trạng thái chờ duyệt.');
        }

        $duLieuGop = [];
        foreach (['soCCCD', 'soDienThoai'] as $truongTrong) {
            if ($yeuCau->has($truongTrong) && trim((string) $yeuCau->input($truongTrong)) === '') {
                $duLieuGop[$truongTrong] = null;
            }
        }
        if (!empty($duLieuGop)) {
            $yeuCau->merge($duLieuGop);
        }

        $duLieu = $yeuCau->validate([
            'hoTen' => ['required', 'string', 'max:100'],
            'ngaySinh' => ['required', 'date', 'before:today'],
            'gioiTinh' => ['required', 'in:NAM,NU,KHAC'],
            'soCCCD' => ['nullable', 'string', 'digits:12'],
            'soDienThoai' => ['nullable', 'string', 'max:15'],
            'diaChi' => ['nullable', 'string', 'max:255'],
            'ngheNghiep' => ['nullable', 'string', 'max:100'],
            'quanHeVoiNguoiKy' => ['required', 'string', 'max:50'],
            'ngayVaoO' => ['required', 'date'],
            'ghiChu' => ['nullable', 'string', 'max:255'],
        ] + LuuTruAnhHoSo::layQuyTacXacThuc(), [
            'hoTen.required' => 'Vui lòng nhập họ và tên.',
            'ngaySinh.required' => 'Vui lòng chọn ngày sinh.',
            'ngaySinh.before' => 'Ngày sinh phải trước ngày hôm nay.',
            'soCCCD.digits' => 'Số CCCD phải gồm đúng 12 chữ số.',
            'quanHeVoiNguoiKy.required' => 'Vui lòng nhập mối quan hệ với người thuê chính.',
            'ngayVaoO.required' => 'Vui lòng chọn ngày vào ở.',
        ] + LuuTruAnhHoSo::layThongBaoXacThuc());

        $duLieuCapNhat = [
            'hoTen' => trim((string) $duLieu['hoTen']),
            'ngaySinh' => $duLieu['ngaySinh'],
            'gioiTinh' => $duLieu['gioiTinh'],
            'soCCCD' => !empty($duLieu['soCCCD']) ? trim((string) $duLieu['soCCCD']) : null,
            'soDienThoai' => !empty($duLieu['soDienThoai']) ? trim((string) $duLieu['soDienThoai']) : null,
            'diaChi' => $yeuCau->filled('diaChi') ? trim((string) $yeuCau->input('diaChi')) : null,
            'ngheNghiep' => $yeuCau->filled('ngheNghiep') ? trim((string) $yeuCau->input('ngheNghiep')) : null,
            'quanHeVoiNguoiKy' => trim((string) $duLieu['quanHeVoiNguoiKy']),
            'ngayVaoO' => $duLieu['ngayVaoO'],
            'ghiChu' => $yeuCau->filled('ghiChu') ? trim((string) $yeuCau->input('ghiChu')) : null,
        ];

        $cacAnhMoi = LuuTruAnhHoSo::xuLyCapNhatAnh($yeuCau, 'khai-bao', $khaiBao->maKhaiBao, [
            'anhChanDung' => $khaiBao->anhChanDung,
            'anhCCCDMatTruoc' => $khaiBao->anhCCCDMatTruoc,
            'anhCCCDMatSau' => $khaiBao->anhCCCDMatSau,
        ]);

        $khaiBao->update($duLieuCapNhat + $cacAnhMoi);

        return back()->with('thongBaoThanhCong', "Đã cập nhật thông tin khai báo của {$khaiBao->hoTen}.");
    }

    /**
     * Chủ trọ xác nhận duyệt: chuyển dữ liệu từ hàng đợi sang hồ sơ chính thức KhachThue, LichSuCuTru và MoiQuanHeKhach.
     */
    public function duyet($maKhaiBao)
    {
        $cacTepDaChep = [];

        try {
            $ketQua = DB::transaction(function () use ($maKhaiBao, &$cacTepDaChep) {
                $khaiBao = KhaiBaoNguoiOCung::lockForUpdate()->findOrFail($maKhaiBao);

                if (!$khaiBao->dangChoDuyet()) {
                    throw new \RuntimeException('Yêu cầu khai báo này đã được xử lý trước đó.');
                }

                $hopDong = HopDong::with('phongTro')->lockForUpdate()->find($khaiBao->maHopDong);
                if (!$hopDong || !$hopDong->dangHieuLuc()) {
                    throw new \RuntimeException('Hợp đồng liên quan không còn hiệu lực, không thể duyệt thêm người ở cùng.');
                }

                if (!$hopDong->conChoTrong()) {
                    $soPhong = optional($hopDong->phongTro)->soPhong ?: '';
                    $sucChua = optional($hopDong->phongTro)->soNguoiToiDa ?? 1;
                    throw new \RuntimeException("Phòng {$soPhong} đã đủ sức chứa tối đa ({$sucChua} người).");
                }

                $khachChinhThuc = null;
                $soCCCD = $khaiBao->soCCCD ? trim((string) $khaiBao->soCCCD) : null;
                if ($soCCCD !== null && $soCCCD !== '') {
                    $khachChinhThuc = KhachThue::where('soCCCD', $soCCCD)->first();
                    if ($khachChinhThuc && $khachChinhThuc->dangOPhong()) {
                        throw new \RuntimeException("Khách {$khachChinhThuc->hoTen} (CCCD: {$soCCCD}) hiện đang cư trú ở một phòng khác.");
                    }
                }

                if ($khachChinhThuc) {
                    $khachChinhThuc->update([
                        'hoTen' => $khaiBao->hoTen,
                        'ngaySinh' => $khaiBao->ngaySinh,
                        'gioiTinh' => $khaiBao->gioiTinh,
                        'soDienThoai' => $khaiBao->soDienThoai ?: $khachChinhThuc->soDienThoai,
                        'diaChi' => $khaiBao->diaChi ?: $khachChinhThuc->diaChi,
                        'ngheNghiep' => $khaiBao->ngheNghiep ?: $khachChinhThuc->ngheNghiep,
                        'dangHoatDong' => 1,
                    ]);
                } else {
                    $khachChinhThuc = KhachThue::create([
                        'hoTen' => $khaiBao->hoTen,
                        'ngaySinh' => $khaiBao->ngaySinh,
                        'gioiTinh' => $khaiBao->gioiTinh,
                        'soCCCD' => $soCCCD,
                        'soDienThoai' => $khaiBao->soDienThoai ?: null,
                        'diaChi' => $khaiBao->diaChi ?: null,
                        'ngheNghiep' => $khaiBao->ngheNghiep ?: null,
                        'daDangKyTamTru' => 0,
                        'choPhepTuKhaiBao' => 1,
                        'dangHoatDong' => 1,
                    ]);
                }

                // Sao chép ảnh sang thư mục riêng của KhachThue để tách biệt vòng đời tệp với bản khai báo
                $anhCapNhat = [];
                $banDoTienTo = [
                    'anhChanDung' => 'chan-dung',
                    'anhCCCDMatTruoc' => 'cccd-truoc',
                    'anhCCCDMatSau' => 'cccd-sau',
                ];
                foreach ($banDoTienTo as $tenCot => $tienTo) {
                    if (!empty($khaiBao->{$tenCot})) {
                        $duongDanDich = LuuTruAnhHoSo::saoChepTep($khaiBao->{$tenCot}, 'khach-thue', $khachChinhThuc->maKhach, $tienTo);
                        if ($duongDanDich) {
                            $cacTepDaChep[] = $duongDanDich;
                            $anhCapNhat[$tenCot] = $duongDanDich;
                        }
                    }
                }
                if (!empty($anhCapNhat)) {
                    $anhCu = [
                        'anhChanDung' => $khachChinhThuc->anhChanDung,
                        'anhCCCDMatTruoc' => $khachChinhThuc->anhCCCDMatTruoc,
                        'anhCCCDMatSau' => $khachChinhThuc->anhCCCDMatSau,
                    ];
                    $khachChinhThuc->update($anhCapNhat);
                    foreach ($anhCapNhat as $tenCot => $duongDanMoi) {
                        if (!empty($anhCu[$tenCot]) && $anhCu[$tenCot] !== $duongDanMoi) {
                            LuuTruAnhHoSo::xoaTep($anhCu[$tenCot]);
                        }
                    }
                }

                $quanHe = trim((string) $khaiBao->quanHeVoiNguoiKy) ?: 'Bạn cùng phòng';

                $banCuTru = LichSuCuTru::create([
                    'maHopDong' => $hopDong->maHopDong,
                    'maKhach' => $khachChinhThuc->maKhach,
                    'ngayVaoO' => $khaiBao->ngayVaoO ?: now()->toDateString(),
                    'ngayRoiDi' => null,
                    'quanHeVoiNguoiKy' => $quanHe,
                    'ghiChu' => $khaiBao->ghiChu ?: $quanHe,
                ]);

                MoiQuanHeKhach::luuHaiChieu(
                    $khachChinhThuc->maKhach,
                    $hopDong->maKhach,
                    $quanHe,
                    $khaiBao->ghiChu
                );

                $khaiBao->update([
                    'trangThaiDuyet' => KhaiBaoNguoiOCung::TRANG_THAI_DA_DUYET,
                    'lyDoTuChoi' => null,
                    'maNguoiDuyet' => Auth::id(),
                    'ngayDuyet' => now(),
                    'maKhachDaTao' => $khachChinhThuc->maKhach,
                    'maCuTruDaTao' => $banCuTru->maCuTru,
                ]);

                return [
                    'hoTen' => $khachChinhThuc->hoTen,
                    'soPhong' => optional($hopDong->phongTro)->soPhong ?: '',
                ];
            });

            return back()->with(
                'thongBaoThanhCong',
                "Đã xác nhận và thêm {$ketQua['hoTen']} vào danh sách cư trú chính thức của Phòng {$ketQua['soPhong']}."
            );
        } catch (\Throwable $loi) {
            foreach ($cacTepDaChep as $tepRac) {
                LuuTruAnhHoSo::xoaTep($tepRac);
            }

            return back()->with('thongBaoLoi', 'Không thể duyệt khai báo: ' . $loi->getMessage());
        }
    }

    /**
     * Chủ trọ từ chối yêu cầu khai báo người ở cùng (không lưu vào bảng KhachThue/LichSuCuTru).
     */
    public function tuChoi(Request $yeuCau, $maKhaiBao)
    {
        $khaiBao = KhaiBaoNguoiOCung::findOrFail($maKhaiBao);

        if (!$khaiBao->dangChoDuyet()) {
            return back()->with('thongBaoLoi', 'Yêu cầu khai báo này đã được xử lý trước đó.');
        }

        $duLieu = $yeuCau->validate([
            'lyDoTuChoi' => ['nullable', 'string', 'max:255'],
        ], [
            'lyDoTuChoi.max' => 'Lý do từ chối không được vượt quá 255 ký tự.',
        ]);

        $khaiBao->update([
            'trangThaiDuyet' => KhaiBaoNguoiOCung::TRANG_THAI_TU_CHOI,
            'lyDoTuChoi' => !empty($duLieu['lyDoTuChoi']) ? trim((string) $duLieu['lyDoTuChoi']) : null,
            'maNguoiDuyet' => Auth::id(),
            'ngayDuyet' => now(),
        ]);

        return back()->with('thongBaoThanhCong', "Đã từ chối khai báo người ở cùng {$khaiBao->hoTen}.");
    }

    /**
     * Chủ trọ xóa bản khai báo khỏi hàng đợi (không xóa hồ sơ KhachThue chính thức nếu đã duyệt trước đó).
     */
    public function xoa($maKhaiBao)
    {
        $khaiBao = KhaiBaoNguoiOCung::findOrFail($maKhaiBao);
        $hoTen = $khaiBao->hoTen;

        LuuTruAnhHoSo::xoaTep($khaiBao->anhChanDung);
        LuuTruAnhHoSo::xoaTep($khaiBao->anhCCCDMatTruoc);
        LuuTruAnhHoSo::xoaTep($khaiBao->anhCCCDMatSau);
        $khaiBao->delete();

        return back()->with('thongBaoThanhCong', "Đã xóa bản khai báo của {$hoTen}.");
    }
}
