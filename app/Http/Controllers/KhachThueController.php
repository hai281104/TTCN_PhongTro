<?php

namespace App\Http\Controllers;

use App\Http\Requests\CapNhatKhachThueRequest;
use App\Http\Requests\LuuKhachThueRequest;
use App\Models\HopDong;
use App\Models\KhachThue;
use App\Models\LichSuCuTru;
use App\Models\MoiQuanHeKhach;
use App\Models\NguoiDung;
use App\Models\PhongTro;
use App\Support\LuuTruAnhHoSo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class KhachThueController extends Controller
{
    // Hiển thị danh sách hồ sơ khách thuê kèm bộ lọc và thẻ KPI thống kê.
    public function danhSach(Request $yeuCau)
    {
        $truyVan = KhachThue::query()->where('dangHoatDong', 1);

        if ($yeuCau->filled('tuKhoa')) {
            $tuKhoa = trim($yeuCau->input('tuKhoa'));
            $truyVan->where(function ($sub) use ($tuKhoa) {
                $sub->where('hoTen', 'like', "%{$tuKhoa}%")
                    ->orWhere('soCCCD', 'like', "%{$tuKhoa}%")
                    ->orWhere('soDienThoai', 'like', "%{$tuKhoa}%")
                    ->orWhere('bienSoXe', 'like', "%{$tuKhoa}%")
                    ->orWhere('ngheNghiep', 'like', "%{$tuKhoa}%");
            });
        }

        // Lọc theo tình trạng thuê/ở phòng
        if ($yeuCau->filled('tinhTrang')) {
            $tinhTrang = $yeuCau->input('tinhTrang');
            if ($tinhTrang === 'DANG_THUE' || $tinhTrang === 'DANG_O') {
                $truyVan->where(function ($q) {
                    $q->whereHas('hopDongHieuLuc')
                        ->orWhereHas('cuTruHienTai.hopDong', function ($sub) {
                            $sub->whereIn('trangThaiHD', [HopDong::TRANG_THAI_HIEU_LUC, HopDong::TRANG_THAI_SAP_HET_HAN]);
                        });
                });
            } elseif ($tinhTrang === 'CHUA_THUE') {
                $truyVan->whereDoesntHave('hopDongHieuLuc')
                    ->whereDoesntHave('cuTruHienTai.hopDong', function ($sub) {
                        $sub->whereIn('trangThaiHD', [HopDong::TRANG_THAI_HIEU_LUC, HopDong::TRANG_THAI_SAP_HET_HAN]);
                    });
            } elseif ($tinhTrang === 'DAI_DIEN') {
                $truyVan->whereHas('hopDongHieuLuc');
            } elseif ($tinhTrang === 'O_CUNG') {
                $truyVan->whereDoesntHave('hopDongHieuLuc')
                    ->whereHas('cuTruHienTai.hopDong', function ($sub) {
                        $sub->whereIn('trangThaiHD', [HopDong::TRANG_THAI_HIEU_LUC, HopDong::TRANG_THAI_SAP_HET_HAN]);
                    });
            }
        }

        // Lọc theo phòng cụ thể
        if ($yeuCau->filled('maPhong')) {
            $maPhong = $yeuCau->input('maPhong');
            if ($maPhong === 'CHUA_CO') {
                $truyVan->whereDoesntHave('hopDongHieuLuc')
                    ->whereDoesntHave('cuTruHienTai.hopDong', function ($sub) {
                        $sub->whereIn('trangThaiHD', [HopDong::TRANG_THAI_HIEU_LUC, HopDong::TRANG_THAI_SAP_HET_HAN]);
                    });
            } elseif (is_numeric($maPhong)) {
                $truyVan->where(function ($q) use ($maPhong) {
                    $q->whereHas('hopDongHieuLuc', function ($sub) use ($maPhong) {
                        $sub->where('maPhong', $maPhong);
                    })->orWhereHas('cuTruHienTai.hopDong', function ($sub) use ($maPhong) {
                        $sub->where('maPhong', $maPhong)
                            ->whereIn('trangThaiHD', [HopDong::TRANG_THAI_HIEU_LUC, HopDong::TRANG_THAI_SAP_HET_HAN]);
                    });
                });
            }
        }

        if ($yeuCau->filled('tamTru')) {
            $tamTru = $yeuCau->input('tamTru');
            if ($tamTru === 'DA_DANG_KY') {
                $truyVan->where('daDangKyTamTru', 1);
            } elseif ($tamTru === 'CHUA_DANG_KY') {
                $truyVan->where('daDangKyTamTru', 0);
            }
        }

        if ($yeuCau->filled('taiKhoan')) {
            $taiKhoan = $yeuCau->input('taiKhoan');
            if ($taiKhoan === 'CO_TAI_KHOAN') {
                $truyVan->whereNotNull('maNguoiDung');
            } elseif ($taiKhoan === 'CHUA_CO_TAI_KHOAN') {
                $truyVan->whereNull('maNguoiDung');
            } elseif ($taiKhoan === 'KHOA_KHAI_BAO') {
                $truyVan->where('choPhepTuKhaiBao', 0);
            }
        }

        if ($yeuCau->filled('trangThaiCCCD')) {
            $trangThaiCCCD = $yeuCau->input('trangThaiCCCD');
            if ($trangThaiCCCD === 'CO_CCCD') {
                $truyVan->whereNotNull('soCCCD')->where('soCCCD', '!=', '');
            } elseif ($trangThaiCCCD === 'CHUA_CO_CCCD') {
                $truyVan->where(function ($q) {
                    $q->whereNull('soCCCD')->orWhere('soCCCD', '');
                });
            }
        }

        $danhSachKhach = $truyVan->with([
            'nguoiDung',
            'hopDongHieuLuc.phongTro.loaiPhong',
            'cuTruHienTai.hopDong.phongTro.loaiPhong',
            'cuTruHienTai.hopDong.khachThue',
        ])
            ->orderBy('hoTen', 'asc')
            ->paginate(15)
            ->withQueryString();

        $danhSachPhongTro = PhongTro::where('dangHoatDong', 1)->orderBy('soPhong', 'asc')->get();

        $tongSoKhach = KhachThue::where('dangHoatDong', 1)->count();
        $soKhachDangThue = KhachThue::where('dangHoatDong', 1)->where(function ($q) {
            $q->whereHas('hopDongHieuLuc')
                ->orWhereHas('cuTruHienTai.hopDong', function ($sub) {
                    $sub->whereIn('trangThaiHD', [HopDong::TRANG_THAI_HIEU_LUC, HopDong::TRANG_THAI_SAP_HET_HAN]);
                });
        })->count();
        $soKhachChuaThue = $tongSoKhach - $soKhachDangThue;
        $soKhachCoTaiKhoan = KhachThue::where('dangHoatDong', 1)->whereNotNull('maNguoiDung')->count();
        $soKhachChuaTamTru = KhachThue::where('dangHoatDong', 1)->where('daDangKyTamTru', 0)->count();
        $danhSachLoaiQuanHe = MoiQuanHeKhach::DANH_SACH_LOAI_QUAN_HE;

        return view('quan-ly-khach-thue.danh-sach', compact(
            'danhSachKhach',
            'danhSachPhongTro',
            'tongSoKhach',
            'soKhachDangThue',
            'soKhachChuaThue',
            'soKhachCoTaiKhoan',
            'soKhachChuaTamTru',
            'danhSachLoaiQuanHe'
        ));
    }

    // Lưu hồ sơ khách thuê mới kèm tùy chọn ảnh hồ sơ và liên kết mối quan hệ nhiều-nhiều.
    public function taoMoi(LuuKhachThueRequest $yeuCau)
    {
        $cacTepDaLuu = [];

        try {
            $khachMoi = DB::transaction(function () use ($yeuCau, &$cacTepDaLuu) {
                $maNguoiDung = null;

                if ($yeuCau->boolean('taoTaiKhoan')) {
                    $nguoiDung = NguoiDung::create([
                        'email' => strtolower(trim($yeuCau->input('email'))),
                        'matKhau' => Hash::make($yeuCau->input('matKhau')),
                        'vaiTro' => 'KHACH_THUE',
                        'dangHoatDong' => 1,
                    ]);
                    $maNguoiDung = $nguoiDung->maNguoiDung;
                }

                $khach = KhachThue::create([
                    'maNguoiDung' => $maNguoiDung,
                    'hoTen' => trim($yeuCau->input('hoTen')),
                    'ngaySinh' => $yeuCau->input('ngaySinh'),
                    'gioiTinh' => $yeuCau->input('gioiTinh', 'NAM'),
                    'soCCCD' => $yeuCau->filled('soCCCD') ? trim($yeuCau->input('soCCCD')) : null,
                    'ngayCapCCCD' => $yeuCau->filled('ngayCapCCCD') ? $yeuCau->input('ngayCapCCCD') : null,
                    'noiCapCCCD' => $yeuCau->filled('noiCapCCCD') ? trim($yeuCau->input('noiCapCCCD')) : 'Cục CSQLHC về TTXH',
                    'soDienThoai' => $yeuCau->filled('soDienThoai') ? trim($yeuCau->input('soDienThoai')) : null,
                    'diaChi' => $yeuCau->filled('diaChi') ? trim($yeuCau->input('diaChi')) : null,
                    'ngheNghiep' => $yeuCau->filled('ngheNghiep') ? trim($yeuCau->input('ngheNghiep')) : null,
                    'bienSoXe' => $yeuCau->filled('bienSoXe') ? trim($yeuCau->input('bienSoXe')) : null,
                    'nguoiLienHeKhanCap' => $yeuCau->filled('nguoiLienHeKhanCap') ? trim($yeuCau->input('nguoiLienHeKhanCap')) : null,
                    'sdtKhanCap' => $yeuCau->filled('sdtKhanCap') ? trim($yeuCau->input('sdtKhanCap')) : null,
                    'quanHeKhanCap' => $yeuCau->filled('quanHeKhanCap') ? trim($yeuCau->input('quanHeKhanCap')) : null,
                    'daDangKyTamTru' => $yeuCau->boolean('daDangKyTamTru'),
                    'choPhepTuKhaiBao' => 1,
                    'dangHoatDong' => 1,
                ]);

                $cacAnhMoi = LuuTruAnhHoSo::xuLyCapNhatAnh($yeuCau, 'khach-thue', $khach->maKhach);
                if (!empty($cacAnhMoi)) {
                    $cacTepDaLuu = array_values(array_filter($cacAnhMoi));
                    $khach->update($cacAnhMoi);
                }

                $danhSachQuanHe = $yeuCau->input('moiQuanHe', []);
                if (is_array($danhSachQuanHe) && !empty($danhSachQuanHe)) {
                    foreach ($danhSachQuanHe as $dong) {
                        if (!empty($dong['maKhachLienKet']) && !empty($dong['loaiQuanHe'])) {
                            MoiQuanHeKhach::luuHaiChieu(
                                $khach->maKhach,
                                (int) $dong['maKhachLienKet'],
                                (string) $dong['loaiQuanHe'],
                                isset($dong['ghiChu']) ? $dong['ghiChu'] : null
                            );
                        }
                    }
                } elseif ($yeuCau->filled('maKhachLienKet')) {
                    $loaiQuanHeDon = $yeuCau->filled('loaiQuanHe') ? trim((string) $yeuCau->input('loaiQuanHe')) : 'Bạn cùng phòng';
                    MoiQuanHeKhach::luuHaiChieu(
                        $khach->maKhach,
                        (int) $yeuCau->input('maKhachLienKet'),
                        $loaiQuanHeDon
                    );
                }

                return $khach->fresh();
            });
        } catch (\Throwable $loi) {
            foreach ($cacTepDaLuu as $tepRac) {
                LuuTruAnhHoSo::xoaTep($tepRac);
            }
            throw $loi;
        }

        if ($yeuCau->wantsJson()) {
            $quanHeChinh = $yeuCau->filled('maKhachLienKet')
                ? ($yeuCau->filled('loaiQuanHe') ? trim((string) $yeuCau->input('loaiQuanHe')) : 'Bạn cùng phòng')
                : null;

            return response()->json([
                'thanhCong' => true,
                'thongBao' => "Thêm hồ sơ khách thuê {$khachMoi->hoTen} thành công.",
                'duLieu' => self::chuanHoaDuLieuKhachChon($khachMoi, $quanHeChinh),
            ], 201);
        }

        return redirect()->route('khach-thue.danh-sach')
            ->with('thongBaoThanhCong', "Thêm hồ sơ khách thuê {$khachMoi->hoTen} thành công.");
    }

    /**
     * API tìm kiếm / lọc danh sách khách thuê cho dropdown (giới hạn kết quả, tránh tải toàn bộ bảng).
     * Hỗ trợ lọc theo mối quan hệ liên kết với người thuê chính (maHopDong / maKhachChinh + phamVi).
     */
    public function danhSachChon(Request $yeuCau)
    {
        $chiChuaDangO = $yeuCau->input('chiChuaDangO', '1') !== '0';
        $phamVi = (string) $yeuCau->input('phamVi', 'tat_ca');
        $tuKhoa = trim((string) $yeuCau->input('tuKhoa', ''));
        $loaiTruMaKhach = $yeuCau->filled('loaiTruMaKhach') && is_numeric($yeuCau->input('loaiTruMaKhach'))
            ? (int) $yeuCau->input('loaiTruMaKhach')
            : null;

        $maKhachChinh = null;
        if ($yeuCau->filled('maKhachChinh') && is_numeric($yeuCau->input('maKhachChinh'))) {
            $maKhachChinh = (int) $yeuCau->input('maKhachChinh');
        } elseif ($yeuCau->filled('maHopDong') && is_numeric($yeuCau->input('maHopDong'))) {
            $hopDong = HopDong::find((int) $yeuCau->input('maHopDong'), ['maHopDong', 'maKhach']);
            $maKhachChinh = $hopDong ? (int) $hopDong->maKhach : null;
            if (!$yeuCau->filled('phamVi') && $maKhachChinh) {
                $phamVi = 'lien_ket';
            }
        }

        $gioiHanMacDinh = ($tuKhoa !== '' || $phamVi === 'nguoi_ngoai' || !$chiChuaDangO) ? 20 : 50;
        $gioiHan = $yeuCau->filled('gioiHan') && is_numeric($yeuCau->input('gioiHan'))
            ? max(1, min(50, (int) $yeuCau->input('gioiHan')))
            : $gioiHanMacDinh;

        $truyVan = $chiChuaDangO
            ? KhachThue::chuaDangO()
            : KhachThue::query()->where('dangHoatDong', 1);

        if ($loaiTruMaKhach) {
            $truyVan->where('maKhach', '!=', $loaiTruMaKhach);
        }

        $banDoQuanHe = [];
        $tongLienKet = 0;

        if ($maKhachChinh) {
            $banDoQuanHe = self::layBanDoQuanHeCuaKhach($maKhachChinh);
            $truyVan->where('maKhach', '!=', $maKhachChinh);

            $cacMaLienKet = array_keys($banDoQuanHe);
            if (!empty($cacMaLienKet)) {
                $tongLienKet = ($chiChuaDangO ? KhachThue::chuaDangO() : KhachThue::query()->where('dangHoatDong', 1))
                    ->whereIn('maKhach', $cacMaLienKet)
                    ->count();
            }

            if ($phamVi === 'lien_ket') {
                if (empty($cacMaLienKet)) {
                    return response()->json([
                        'thanhCong' => true,
                        'phamVi' => 'lien_ket',
                        'tongLienKet' => 0,
                        'coThemKetQua' => false,
                        'duLieu' => [],
                    ]);
                }
                $truyVan->whereIn('maKhach', $cacMaLienKet);
            } elseif ($phamVi === 'nguoi_ngoai' && !empty($cacMaLienKet)) {
                $truyVan->whereNotIn('maKhach', $cacMaLienKet);
            }
        }

        if ($tuKhoa !== '') {
            $truyVan->where(function ($sub) use ($tuKhoa) {
                $sub->where('hoTen', 'like', "%{$tuKhoa}%")
                    ->orWhere('soDienThoai', 'like', "%{$tuKhoa}%")
                    ->orWhere('soCCCD', 'like', "%{$tuKhoa}%");
            });
        }

        $cotLay = [
            'maKhach', 'hoTen', 'gioiTinh', 'ngaySinh', 'soDienThoai',
            'soCCCD', 'diaChi', 'ngheNghiep', 'anhChanDung', 'anhCCCDMatTruoc', 'anhCCCDMatSau',
        ];
        $ketQuaTho = $truyVan->orderBy('hoTen', 'asc')->limit($gioiHan + 1)->get($cotLay);
        $coThemKetQua = $ketQuaTho->count() > $gioiHan;

        $danhSach = $ketQuaTho
            ->take($gioiHan)
            ->map(function ($khach) use ($banDoQuanHe) {
                $quanHe = isset($banDoQuanHe[$khach->maKhach]) ? $banDoQuanHe[$khach->maKhach] : null;
                return self::chuanHoaDuLieuKhachChon($khach, $quanHe);
            })
            ->values();

        return response()->json([
            'thanhCong' => true,
            'phamVi' => $phamVi,
            'tongLienKet' => $tongLienKet,
            'coThemKetQua' => $coThemKetQua,
            'duLieu' => $danhSach,
        ]);
    }

    /**
     * Xây dựng ánh xạ [maKhachLienKet => loaiQuanHe] mô tả quan hệ của từng người đối với $maKhachChinh.
     *
     * @param int $maKhachChinh
     * @return array<int, string>
     */
    public static function layBanDoQuanHeCuaKhach($maKhachChinh)
    {
        $ma = (int) $maKhachChinh;
        if ($ma <= 0) {
            return [];
        }

        $banDo = [];
        $chieuDen = MoiQuanHeKhach::where('maKhachDich', $ma)->get(['maKhachNguon', 'loaiQuanHe']);
        foreach ($chieuDen as $dong) {
            $banDo[(int) $dong->maKhachNguon] = $dong->loaiQuanHe;
        }

        $chieuDi = MoiQuanHeKhach::with('khachDich:maKhach,gioiTinh')
            ->where('maKhachNguon', $ma)
            ->get(['maKhachDich', 'loaiQuanHe']);
        foreach ($chieuDi as $dong) {
            $maDich = (int) $dong->maKhachDich;
            if (!isset($banDo[$maDich])) {
                $gioiTinhDich = $dong->khachDich ? $dong->khachDich->gioiTinh : null;
                $banDo[$maDich] = MoiQuanHeKhach::suyRaQuanHeNguoc($dong->loaiQuanHe, $gioiTinhDich);
            }
        }

        return $banDo;
    }

    /**
     * Chuẩn hóa dữ liệu khách thuê dùng cho dropdown chọn nhanh và thẻ xem trước.
     *
     * @param KhachThue $khach
     * @param string|null $quanHeVoiNguoiChinh
     * @return array<string, mixed>
     */
    public static function chuanHoaDuLieuKhachChon(KhachThue $khach, $quanHeVoiNguoiChinh = null)
    {
        $gioiTinhMap = [
            'NAM' => 'Nam',
            'NU' => 'Nữ',
            'KHAC' => 'Khác',
        ];

        return [
            'maKhach' => (int) $khach->maKhach,
            'hoTen' => $khach->hoTen,
            'gioiTinh' => $khach->gioiTinh,
            'gioiTinhHienThi' => isset($gioiTinhMap[$khach->gioiTinh]) ? $gioiTinhMap[$khach->gioiTinh] : 'Nam',
            'ngaySinh' => $khach->ngaySinh ? $khach->ngaySinh->format('Y-m-d') : null,
            'ngaySinhHienThi' => $khach->ngaySinh ? $khach->ngaySinh->format('d/m/Y') : null,
            'laTreNho' => $khach->laTreNho(),
            'soDienThoai' => $khach->soDienThoai,
            'soCCCD' => $khach->soCCCD,
            'diaChi' => $khach->diaChi,
            'ngheNghiep' => $khach->ngheNghiep,
            'quanHeVoiNguoiChinh' => $quanHeVoiNguoiChinh,
            'duDieuKienOGhep' => true,
            'duDieuKienKyHopDong' => $khach->coDuThongTinKyHopDong(),
            'urlAnhChanDung' => $khach->layUrlAnh('chan-dung'),
            'urlAnhCCCDMatTruoc' => $khach->layUrlAnh('cccd-mat-truoc'),
            'urlAnhCCCDMatSau' => $khach->layUrlAnh('cccd-mat-sau'),
            'coAnhCCCD' => $khach->coAnhCCCD(),
            'urlChiTiet' => route('khach-thue.chi-tiet', $khach->maKhach),
            'urlCapNhatDinhDanh' => route('khach-thue.cap-nhat-dinh-danh', $khach->maKhach),
        ];
    }

    // Xem thông tin chi tiết một hồ sơ khách thuê, mối quan hệ, hình ảnh và toàn bộ lịch sử cư trú.
    public function chiTiet(Request $yeuCau, $maKhach)
    {
        $khachThue = KhachThue::with([
            'nguoiDung',
            'hopDongHieuLuc.phongTro.loaiPhong',
            'hopDongHieuLuc.cuTruHienTai.khachThue',
            'cuTruHienTai.hopDong.phongTro.loaiPhong',
            'cuTruHienTai.hopDong.khachThue',
            'cuTruHienTai.hopDong.cuTruHienTai.khachThue',
            'lichSuCuTru' => function ($q) {
                $q->with(['hopDong.phongTro.loaiPhong', 'hopDong.khachThue'])
                    ->orderByDesc('ngayVaoO');
            },
            'hopDong' => function ($q) {
                $q->with(['phongTro.loaiPhong', 'phieuThu'])->orderBy('ngayBatDau', 'desc');
            },
        ])->findOrFail($maKhach);

        $thongTinPhong = $khachThue->layThongTinPhongHienTai();
        $danhSachMoiQuanHe = $khachThue->layDanhSachMoiQuanHe();
        $danhSachLoaiQuanHe = MoiQuanHeKhach::DANH_SACH_LOAI_QUAN_HE;

        if ($yeuCau->wantsJson() || $yeuCau->ajax()) {
            $duLieuJson = $khachThue->toArray();
            $duLieuJson['urlAnhChanDung'] = $khachThue->layUrlAnh('chan-dung');
            $duLieuJson['urlAnhCCCDMatTruoc'] = $khachThue->layUrlAnh('cccd-mat-truoc');
            $duLieuJson['urlAnhCCCDMatSau'] = $khachThue->layUrlAnh('cccd-mat-sau');
            $duLieuJson['ngaySinhHienThi'] = $khachThue->ngaySinh ? $khachThue->ngaySinh->format('d/m/Y') : null;
            $duLieuJson['ngayCapCCCDHienThi'] = $khachThue->ngayCapCCCD ? $khachThue->ngayCapCCCD->format('d/m/Y') : null;
            $duLieuJson['laTreNho'] = $khachThue->laTreNho();

            $quanHeJson = $danhSachMoiQuanHe->map(function ($muc) {
                $k = $muc['khachThue'];
                return [
                    'maKhach' => (int) $k->maKhach,
                    'hoTen' => $k->hoTen,
                    'soDienThoai' => $k->soDienThoai,
                    'soCCCD' => $k->soCCCD,
                    'loaiQuanHe' => $muc['loaiQuanHe'],
                    'ghiChu' => $muc['ghiChu'],
                    'urlAnhChanDung' => $k->layUrlAnh('chan-dung'),
                    'urlChiTiet' => route('khach-thue.chi-tiet', $k->maKhach),
                ];
            })->values();

            return response()->json([
                'thanhCong' => true,
                'duLieu' => $duLieuJson,
                'thongTinPhong' => $thongTinPhong,
                'danhSachMoiQuanHe' => $quanHeJson,
            ]);
        }

        return view('quan-ly-khach-thue.chi-tiet', compact(
            'khachThue',
            'thongTinPhong',
            'danhSachMoiQuanHe',
            'danhSachLoaiQuanHe'
        ));
    }

    // Cập nhật thông tin nhân thân và hình ảnh hồ sơ khách thuê.
    public function capNhat(CapNhatKhachThueRequest $yeuCau, $maKhach)
    {
        $khachThue = KhachThue::findOrFail($maKhach);

        $duLieuCapNhat = [
            'hoTen' => trim($yeuCau->input('hoTen')),
            'ngaySinh' => $yeuCau->input('ngaySinh'),
            'gioiTinh' => $yeuCau->input('gioiTinh', 'NAM'),
            'soCCCD' => $yeuCau->filled('soCCCD') ? trim($yeuCau->input('soCCCD')) : null,
            'ngayCapCCCD' => $yeuCau->filled('ngayCapCCCD') ? $yeuCau->input('ngayCapCCCD') : null,
            'noiCapCCCD' => $yeuCau->filled('noiCapCCCD') ? trim($yeuCau->input('noiCapCCCD')) : 'Cục CSQLHC về TTXH',
            'soDienThoai' => $yeuCau->filled('soDienThoai') ? trim($yeuCau->input('soDienThoai')) : null,
            'diaChi' => $yeuCau->filled('diaChi') ? trim($yeuCau->input('diaChi')) : null,
            'ngheNghiep' => $yeuCau->filled('ngheNghiep') ? trim($yeuCau->input('ngheNghiep')) : null,
            'bienSoXe' => $yeuCau->filled('bienSoXe') ? trim($yeuCau->input('bienSoXe')) : null,
            'nguoiLienHeKhanCap' => $yeuCau->filled('nguoiLienHeKhanCap') ? trim($yeuCau->input('nguoiLienHeKhanCap')) : null,
            'sdtKhanCap' => $yeuCau->filled('sdtKhanCap') ? trim($yeuCau->input('sdtKhanCap')) : null,
            'quanHeKhanCap' => $yeuCau->filled('quanHeKhanCap') ? trim($yeuCau->input('quanHeKhanCap')) : null,
            'daDangKyTamTru' => $yeuCau->boolean('daDangKyTamTru'),
        ];

        $cacAnhMoi = LuuTruAnhHoSo::xuLyCapNhatAnh($yeuCau, 'khach-thue', $khachThue->maKhach, [
            'anhChanDung' => $khachThue->anhChanDung,
            'anhCCCDMatTruoc' => $khachThue->anhCCCDMatTruoc,
            'anhCCCDMatSau' => $khachThue->anhCCCDMatSau,
        ]);

        $khachThue->update($duLieuCapNhat + $cacAnhMoi);

        if ($yeuCau->wantsJson()) {
            return response()->json([
                'thanhCong' => true,
                'thongBao' => "Cập nhật hồ sơ khách {$khachThue->hoTen} thành công.",
                'duLieu' => $khachThue->fresh(),
            ]);
        }

        $urlTruoc = (string) url()->previous();
        if (preg_match('#/khach-thue/' . (int) $khachThue->maKhach . '(?:\?|$)#', $urlTruoc)) {
            return redirect()->route('khach-thue.chi-tiet', $khachThue->maKhach)
                ->with('thongBaoThanhCong', "Cập nhật hồ sơ khách {$khachThue->hoTen} thành công.");
        }

        return redirect()->route('khach-thue.danh-sach')
            ->with('thongBaoThanhCong', "Cập nhật hồ sơ khách {$khachThue->hoTen} thành công.");
    }

    // Cập nhật nhanh ảnh chân dung hoặc ảnh CCCD trực tiếp từ trang chi tiết hồ sơ khách.
    public function capNhatAnh(Request $yeuCau, $maKhach)
    {
        $khachThue = KhachThue::findOrFail($maKhach);

        $yeuCau->validate(
            LuuTruAnhHoSo::layQuyTacXacThuc(),
            LuuTruAnhHoSo::layThongBaoXacThuc()
        );

        $cacAnhMoi = LuuTruAnhHoSo::xuLyCapNhatAnh($yeuCau, 'khach-thue', $khachThue->maKhach, [
            'anhChanDung' => $khachThue->anhChanDung,
            'anhCCCDMatTruoc' => $khachThue->anhCCCDMatTruoc,
            'anhCCCDMatSau' => $khachThue->anhCCCDMatSau,
        ]);

        if (empty($cacAnhMoi)) {
            return back()->with('thongBaoLoi', 'Vui lòng chọn ảnh tải lên, chụp ảnh mới hoặc đánh dấu xóa ảnh.');
        }

        $khachThue->update($cacAnhMoi);

        return back()->with('thongBaoThanhCong', "Đã cập nhật hình ảnh hồ sơ của {$khachThue->hoTen}.");
    }

    // Thêm hoặc cập nhật mối quan hệ nhiều-nhiều giữa hai hồ sơ khách thuê.
    public function luuMoiQuanHe(Request $yeuCau, $maKhach)
    {
        $khachThue = KhachThue::where('dangHoatDong', 1)->findOrFail($maKhach);

        $duLieu = $yeuCau->validate([
            'maKhachLienKet' => [
                'required',
                'integer',
                'not_in:' . (int) $khachThue->maKhach,
                Rule::exists('KhachThue', 'maKhach')->where('dangHoatDong', 1),
            ],
            'loaiQuanHe' => ['required', 'string', 'max:50'],
            'ghiChu' => ['nullable', 'string', 'max:255'],
        ], [
            'maKhachLienKet.required' => 'Vui lòng chọn khách thuê cần liên kết.',
            'maKhachLienKet.not_in' => 'Không thể tạo mối quan hệ với chính hồ sơ này.',
            'maKhachLienKet.exists' => 'Khách thuê cần liên kết không tồn tại hoặc đã ngừng hoạt động.',
            'loaiQuanHe.required' => 'Vui lòng chọn loại mối quan hệ.',
            'loaiQuanHe.max' => 'Loại mối quan hệ không được vượt quá 50 ký tự.',
        ]);

        // Người được chọn (maKhachLienKet) có quan hệ loaiQuanHe đối với hồ sơ đang xem ($khachThue)
        MoiQuanHeKhach::luuHaiChieu(
            (int) $duLieu['maKhachLienKet'],
            (int) $khachThue->maKhach,
            $duLieu['loaiQuanHe'],
            isset($duLieu['ghiChu']) ? $duLieu['ghiChu'] : null
        );

        $khachLienKet = KhachThue::find((int) $duLieu['maKhachLienKet']);
        $tenLienKet = $khachLienKet ? $khachLienKet->hoTen : 'khách thuê';
        $thongDiep = "Đã lưu mối quan hệ: {$tenLienKet} là {$duLieu['loaiQuanHe']} của {$khachThue->hoTen}.";

        if ($yeuCau->wantsJson()) {
            return response()->json(['thanhCong' => true, 'thongBao' => $thongDiep]);
        }

        return back()->with('thongBaoThanhCong', $thongDiep);
    }

    // Xóa liên kết mối quan hệ hai chiều giữa hai hồ sơ khách thuê.
    public function xoaMoiQuanHe(Request $yeuCau, $maKhach, $maKhachLienKet)
    {
        $khachThue = KhachThue::findOrFail($maKhach);
        MoiQuanHeKhach::xoaHaiChieu($khachThue->maKhach, (int) $maKhachLienKet);

        $thongDiep = 'Đã gỡ liên kết mối quan hệ thành công.';
        if ($yeuCau->wantsJson()) {
            return response()->json(['thanhCong' => true, 'thongBao' => $thongDiep]);
        }

        return back()->with('thongBaoThanhCong', $thongDiep);
    }

    // Khóa hoặc mở lại quyền tự khai báo người ở cùng của tài khoản khách thuê.
    public function doiQuyenTuKhaiBao(Request $yeuCau, $maKhach)
    {
        $khachThue = KhachThue::findOrFail($maKhach);

        $duLieu = $yeuCau->validate([
            'choPhepTuKhaiBao' => ['nullable', 'boolean'],
            'lyDoKhoaKhaiBao' => ['nullable', 'string', 'max:255'],
        ], [
            'lyDoKhoaKhaiBao.max' => 'Lý do khóa quyền khai báo không được vượt quá 255 ký tự.',
        ]);

        $quyenMoi = $yeuCau->has('choPhepTuKhaiBao')
            ? $yeuCau->boolean('choPhepTuKhaiBao')
            : !$khachThue->choPhepTuKhaiBao;

        $khachThue->update([
            'choPhepTuKhaiBao' => $quyenMoi ? 1 : 0,
            'lyDoKhoaKhaiBao' => $quyenMoi
                ? null
                : (!empty($duLieu['lyDoKhoaKhaiBao']) ? trim((string) $duLieu['lyDoKhoaKhaiBao']) : null),
        ]);

        $thongDiep = $quyenMoi
            ? "Đã mở lại quyền tự khai báo người ở cùng cho {$khachThue->hoTen}."
            : "Đã khóa quyền tự khai báo người ở cùng của {$khachThue->hoTen}.";

        if ($yeuCau->wantsJson()) {
            return response()->json([
                'thanhCong' => true,
                'thongBao' => $thongDiep,
                'choPhepTuKhaiBao' => $quyenMoi,
            ]);
        }

        return back()->with('thongBaoThanhCong', $thongDiep);
    }

    // Cập nhật nhanh số điện thoại và số CCCD để khách đủ điều kiện ở ghép hoặc ký hợp đồng.
    public function capNhatDinhDanh(Request $yeuCau, $maKhach)
    {
        $khachThue = KhachThue::findOrFail($maKhach);

        $duLieuGop = [];
        if ($yeuCau->has('soDienThoai')) {
            $duLieuGop['soDienThoai'] = trim((string) $yeuCau->input('soDienThoai'));
        }
        if ($yeuCau->has('soCCCD')) {
            $duLieuGop['soCCCD'] = trim((string) $yeuCau->input('soCCCD'));
        }
        if (!empty($duLieuGop)) {
            $yeuCau->merge($duLieuGop);
        }

        $duLieuHopLe = $yeuCau->validate([
            'soDienThoai' => ['required', 'string', 'regex:/^[0-9]{9,15}$/', 'max:15'],
            'soCCCD' => [
                'required',
                'string',
                'digits:12',
                Rule::unique('KhachThue', 'soCCCD')->ignore($khachThue->maKhach, 'maKhach'),
            ],
        ], [
            'soDienThoai.required' => 'Vui lòng nhập số điện thoại của khách thuê.',
            'soDienThoai.regex' => 'Số điện thoại chỉ gồm 9 đến 15 chữ số.',
            'soDienThoai.max' => 'Số điện thoại không được vượt quá 15 ký tự.',
            'soCCCD.required' => 'Vui lòng nhập số CCCD gồm đúng 12 chữ số.',
            'soCCCD.digits' => 'Số CCCD phải bao gồm đúng 12 chữ số.',
            'soCCCD.unique' => 'Số CCCD này đã tồn tại trong hệ thống hồ sơ khách thuê.',
        ]);

        $khachThue->update([
            'soDienThoai' => $duLieuHopLe['soDienThoai'],
            'soCCCD' => $duLieuHopLe['soCCCD'],
        ]);

        $khachThue->refresh();

        return response()->json([
            'thanhCong' => true,
            'thongBao' => "Đã cập nhật SĐT và CCCD cho khách {$khachThue->hoTen}.",
            'duLieu' => self::chuanHoaDuLieuKhachChon($khachThue),
        ]);
    }

    // Chuyển đổi nhanh trạng thái đăng ký tạm trú của khách thuê.
    public function doiTrangThaiTamTru(Request $yeuCau, $maKhach)
    {
        $khachThue = KhachThue::findOrFail($maKhach);
        $trangThaiMoi = !$khachThue->daDangKyTamTru;
        $khachThue->update(['daDangKyTamTru' => $trangThaiMoi]);

        $tenTrangThai = $trangThaiMoi ? 'Đã đăng ký tạm trú' : 'Chưa đăng ký tạm trú';
        $thongDiep = "Đã cập nhật tình trạng tạm trú của {$khachThue->hoTen}: {$tenTrangThai}.";

        if ($yeuCau->wantsJson()) {
            return response()->json([
                'thanhCong' => true,
                'thongBao' => $thongDiep,
                'daDangKyTamTru' => $trangThaiMoi,
            ]);
        }

        return back()->with('thongBaoThanhCong', $thongDiep);
    }

    // Cấp tài khoản đăng nhập cho khách thuê chưa có tài khoản.
    public function capTaiKhoan(Request $yeuCau, $maKhach)
    {
        $khachThue = KhachThue::findOrFail($maKhach);

        if ($khachThue->maNguoiDung) {
            $thongBaoLoi = 'Khách thuê này đã có tài khoản đăng nhập liên kết.';
            if ($yeuCau->wantsJson()) {
                return response()->json(['thanhCong' => false, 'thongBao' => $thongBaoLoi], 422);
            }
            return back()->with('thongBaoLoi', $thongBaoLoi);
        }

        $yeuCau->validate([
            'email' => ['required', 'email', 'max:150', 'unique:NguoiDung,email'],
            'matKhau' => ['required', 'string', 'min:6'],
        ], [
            'email.required' => 'Vui lòng nhập địa chỉ email.',
            'email.email' => 'Địa chỉ email không đúng định dạng.',
            'email.unique' => 'Địa chỉ email này đã được sử dụng.',
            'matKhau.required' => 'Vui lòng nhập mật khẩu.',
            'matKhau.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',
        ]);

        DB::transaction(function () use ($yeuCau, $khachThue) {
            $nguoiDung = NguoiDung::create([
                'email' => strtolower(trim($yeuCau->input('email'))),
                'matKhau' => Hash::make($yeuCau->input('matKhau')),
                'vaiTro' => 'KHACH_THUE',
                'dangHoatDong' => 1,
            ]);

            $khachThue->update(['maNguoiDung' => $nguoiDung->maNguoiDung]);
        });

        $thongDiep = "Đã cấp tài khoản đăng nhập cho khách {$khachThue->hoTen} thành công.";

        if ($yeuCau->wantsJson()) {
            return response()->json([
                'thanhCong' => true,
                'thongBao' => $thongDiep,
            ]);
        }

        return redirect()->route('khach-thue.danh-sach')
            ->with('thongBaoThanhCong', $thongDiep);
    }

    // Xóa mềm hồ sơ khách thuê (cập nhật dangHoatDong = 0).
    public function xoaMem(Request $yeuCau, $maKhach)
    {
        $khachThue = KhachThue::with(['hopDongHieuLuc', 'cuTruHienTai'])->findOrFail($maKhach);

        if ($khachThue->hopDongHieuLuc !== null) {
            $thongBaoLoi = 'Không thể xóa khách đang là người đại diện ký hợp đồng thuê có hiệu lực. Vui lòng thanh lý hoặc chuyển người đại diện trước khi xóa.';
            if ($yeuCau->wantsJson()) {
                return response()->json(['thanhCong' => false, 'thongBao' => $thongBaoLoi], 422);
            }
            return back()->with('thongBaoLoi', $thongBaoLoi);
        }

        DB::transaction(function () use ($khachThue) {
            if ($khachThue->cuTruHienTai) {
                $khachThue->cuTruHienTai->update([
                    'ngayRoiDi' => now()->toDateString(),
                ]);
            }

            $khachThue->update(['dangHoatDong' => 0]);
        });

        $thongDiep = "Đã xóa hồ sơ khách thuê {$khachThue->hoTen} thành công.";

        if ($yeuCau->wantsJson()) {
            return response()->json([
                'thanhCong' => true,
                'thongBao' => $thongDiep,
            ]);
        }

        return redirect()->route('khach-thue.danh-sach')
            ->with('thongBaoThanhCong', $thongDiep);
    }

    // Khôi phục hồ sơ khách thuê đã xóa mềm.
    public function khoiPhuc(Request $yeuCau, $maKhach)
    {
        $khachThue = KhachThue::findOrFail($maKhach);
        $khachThue->update(['dangHoatDong' => 1]);

        $thongDiep = "Đã khôi phục hồ sơ khách thuê {$khachThue->hoTen}.";

        if ($yeuCau->wantsJson()) {
            return response()->json([
                'thanhCong' => true,
                'thongBao' => $thongDiep,
            ]);
        }

        return redirect()->route('khach-thue.danh-sach')
            ->with('thongBaoThanhCong', $thongDiep);
    }
}
