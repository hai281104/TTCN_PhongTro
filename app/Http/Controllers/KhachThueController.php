<?php

namespace App\Http\Controllers;

use App\Http\Requests\CapNhatKhachThueRequest;
use App\Http\Requests\LuuKhachThueRequest;
use App\Models\HopDong;
use App\Models\KhachThue;
use App\Models\LichSuCuTru;
use App\Models\NguoiDung;
use App\Models\PhongTro;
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

        return view('quan-ly-khach-thue.danh-sach', compact(
            'danhSachKhach',
            'danhSachPhongTro',
            'tongSoKhach',
            'soKhachDangThue',
            'soKhachChuaThue',
            'soKhachCoTaiKhoan',
            'soKhachChuaTamTru'
        ));
    }

    // Lưu hồ sơ khách thuê mới (CCCD và SĐT cho phép NULL; Họ tên, Giới tính, Ngày sinh bắt buộc).
    public function taoMoi(LuuKhachThueRequest $yeuCau)
    {
        $khachMoi = DB::transaction(function () use ($yeuCau) {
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
                'dangHoatDong' => 1,
            ]);

            return $khach;
        });

        if ($yeuCau->wantsJson()) {
            return response()->json([
                'thanhCong' => true,
                'thongBao' => "Thêm hồ sơ khách thuê {$khachMoi->hoTen} thành công.",
                'duLieu' => self::chuanHoaDuLieuKhachChon($khachMoi),
            ], 201);
        }

        return redirect()->route('khach-thue.danh-sach')
            ->with('thongBaoThanhCong', "Thêm hồ sơ khách thuê {$khachMoi->hoTen} thành công.");
    }

    // Trả về danh sách khách thuê khả dụng (chưa cư trú ở phòng nào) dưới dạng JSON để đồng bộ dropdown.
    public function danhSachChon(Request $yeuCau)
    {
        $danhSach = KhachThue::chuaDangO()
            ->orderBy('hoTen', 'asc')
            ->get(['maKhach', 'hoTen', 'gioiTinh', 'ngaySinh', 'soDienThoai', 'soCCCD', 'diaChi', 'ngheNghiep'])
            ->map(function ($khach) {
                return self::chuanHoaDuLieuKhachChon($khach);
            })
            ->values();

        return response()->json([
            'thanhCong' => true,
            'duLieu' => $danhSach,
        ]);
    }

    /**
     * Chuẩn hóa dữ liệu khách thuê dùng cho dropdown chọn nhanh và thẻ xem trước.
     *
     * @param KhachThue $khach
     * @return array<string, mixed>
     */
    public static function chuanHoaDuLieuKhachChon(KhachThue $khach)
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
            'soDienThoai' => $khach->soDienThoai,
            'soCCCD' => $khach->soCCCD,
            'diaChi' => $khach->diaChi,
            'ngheNghiep' => $khach->ngheNghiep,
            'duDieuKienOGhep' => $khach->coDuThongTinCuTru(),
            'urlChiTiet' => route('khach-thue.chi-tiet', $khach->maKhach),
            'urlCapNhatDinhDanh' => route('khach-thue.cap-nhat-dinh-danh', $khach->maKhach),
        ];
    }

    // Xem thông tin chi tiết một hồ sơ khách thuê và toàn bộ lịch sử cư trú.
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

        if ($yeuCau->wantsJson() || $yeuCau->ajax()) {
            return response()->json([
                'thanhCong' => true,
                'duLieu' => $khachThue,
                'thongTinPhong' => $thongTinPhong,
            ]);
        }

        return view('quan-ly-khach-thue.chi-tiet', compact('khachThue', 'thongTinPhong'));
    }

    // Cập nhật thông tin nhân thân khách thuê.
    public function capNhat(CapNhatKhachThueRequest $yeuCau, $maKhach)
    {
        $khachThue = KhachThue::findOrFail($maKhach);

        $khachThue->update([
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
        ]);

        if ($yeuCau->wantsJson()) {
            return response()->json([
                'thanhCong' => true,
                'thongBao' => "Cập nhật hồ sơ khách {$khachThue->hoTen} thành công.",
                'duLieu' => $khachThue,
            ]);
        }

        return redirect()->route('khach-thue.danh-sach')
            ->with('thongBaoThanhCong', "Cập nhật hồ sơ khách {$khachThue->hoTen} thành công.");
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
