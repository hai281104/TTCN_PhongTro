<?php

namespace App\Http\Controllers;

use App\Models\KhachThue;
use App\Models\LichSuCuTru;
use App\Models\PhongTro;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LichSuCuTruController extends Controller
{
    // Không load toàn bộ lịch sử khi mới mở trang; chỉ query khi có ít nhất 1 bộ lọc
    public function danhSach(Request $yeuCau)
    {
        $cacThamSoLoc = ['tuKhoa', 'hoTen', 'soCCCD', 'gioiTinh', 'tuTuoi', 'denTuoi', 'maPhong', 'trangThaiCuTru', 'tuNgay', 'denNgay'];
        $daTimKiem = $yeuCau->anyFilled($cacThamSoLoc);

        $danhSachPhong = PhongTro::where('dangHoatDong', 1)
            ->orderBy('soPhong', 'asc')
            ->get(['maPhong', 'soPhong', 'tang']);

        if (!$daTimKiem) {
            $danhSachKhachKetQua = collect();
            $danhSachHoSoChuaTungO = collect();
            return view('quan-ly-lich-su-luu-tru.danh-sach', compact(
                'daTimKiem',
                'danhSachKhachKetQua',
                'danhSachHoSoChuaTungO',
                'danhSachPhong'
            ));
        }

        $ngayHomNay = Carbon::today();
        $truyVanKhach = KhachThue::query();

        $tuKhoaTen = trim((string) ($yeuCau->input('hoTen') ?: $yeuCau->input('tuKhoa', '')));
        if ($tuKhoaTen !== '') {
            $truyVanKhach->where(function ($sub) use ($tuKhoaTen) {
                $sub->where('hoTen', 'like', "%{$tuKhoaTen}%")
                    ->orWhere('soDienThoai', 'like', "%{$tuKhoaTen}%")
                    ->orWhere('soCCCD', 'like', "%{$tuKhoaTen}%")
                    ->orWhere('diaChi', 'like', "%{$tuKhoaTen}%")
                    ->orWhere('ngheNghiep', 'like', "%{$tuKhoaTen}%");
            });
        }

        if ($yeuCau->filled('soCCCD')) {
            $soCccd = trim((string) $yeuCau->input('soCCCD'));
            $truyVanKhach->where('soCCCD', 'like', "%{$soCccd}%");
        }

        $cacGioiTinh = ['NAM', 'NU', 'KHAC'];
        if ($yeuCau->filled('gioiTinh') && in_array($yeuCau->input('gioiTinh'), $cacGioiTinh, true)) {
            $truyVanKhach->where('gioiTinh', $yeuCau->input('gioiTinh'));
        }

        // Quy đổi tuổi sang khoảng ngaySinh để DB dùng được index
        if ($yeuCau->filled('tuTuoi') && is_numeric($yeuCau->input('tuTuoi'))) {
            $tuTuoi = max(0, min(120, (int) $yeuCau->input('tuTuoi')));
            $ngaySinhToiDa = $ngayHomNay->copy()->subYears($tuTuoi)->toDateString();
            $truyVanKhach->whereDate('ngaySinh', '<=', $ngaySinhToiDa);
        }

        if ($yeuCau->filled('denTuoi') && is_numeric($yeuCau->input('denTuoi'))) {
            $denTuoi = max(0, min(120, (int) $yeuCau->input('denTuoi')));
            $ngaySinhToiThieu = $ngayHomNay->copy()->subYears($denTuoi + 1)->addDay()->toDateString();
            $truyVanKhach->whereDate('ngaySinh', '>=', $ngaySinhToiThieu);
        }

        // Giữ bản clone để fallback tìm khách có hồ sơ nhưng chưa ở phòng nào
        $truyVanChuaTungO = clone $truyVanKhach;

        $maPhongLoc = ($yeuCau->filled('maPhong') && is_numeric($yeuCau->input('maPhong')))
            ? (int) $yeuCau->input('maPhong')
            : null;
        $trangThaiLoc = $yeuCau->input('trangThaiCuTru');

        $tuNgayLoc = null;
        if ($yeuCau->filled('tuNgay')) {
            try {
                $tuNgayLoc = Carbon::parse($yeuCau->input('tuNgay'))->toDateString();
            } catch (\Throwable $e) {
                $tuNgayLoc = null;
            }
        }

        $denNgayLoc = null;
        if ($yeuCau->filled('denNgay')) {
            try {
                $denNgayLoc = Carbon::parse($yeuCau->input('denNgay'))->toDateString();
            } catch (\Throwable $e) {
                $denNgayLoc = null;
            }
        }

        $truyVanKhach->whereHas('lichSuCuTru', function ($qCuTru) use ($maPhongLoc, $trangThaiLoc, $tuNgayLoc, $denNgayLoc) {
            if ($maPhongLoc) {
                $qCuTru->whereHas('hopDong', fn ($qHd) => $qHd->where('maPhong', $maPhongLoc));
            }
            if ($trangThaiLoc === 'DANG_O') {
                $qCuTru->whereNull('ngayRoiDi');
            } elseif ($trangThaiLoc === 'DA_ROI_DI') {
                $qCuTru->whereNotNull('ngayRoiDi');
            }
            if ($tuNgayLoc) {
                $qCuTru->where(function ($subNgay) use ($tuNgayLoc) {
                    $subNgay->whereNull('ngayRoiDi')
                        ->orWhereDate('ngayRoiDi', '>=', $tuNgayLoc);
                });
            }
            if ($denNgayLoc) {
                $qCuTru->whereDate('ngayVaoO', '<=', $denNgayLoc);
            }
        });

        $danhSachKhachKetQua = $truyVanKhach
            ->withCount('lichSuCuTru')
            ->with([
                'lichSuCuTru' => function ($q) {
                    $q->with('hopDong.phongTro')
                        ->orderByRaw('ngayRoiDi IS NULL DESC')
                        ->orderByDesc('ngayVaoO');
                },
            ])
            ->orderBy('hoTen', 'asc')
            ->paginate(15)
            ->withQueryString();

        $danhSachHoSoChuaTungO = collect();
        if ($danhSachKhachKetQua->isEmpty() && ($tuKhoaTen !== '' || $yeuCau->filled('soCCCD'))) {
            $danhSachHoSoChuaTungO = $truyVanChuaTungO
                ->whereDoesntHave('lichSuCuTru')
                ->orderBy('hoTen', 'asc')
                ->limit(10)
                ->get(['maKhach', 'hoTen', 'gioiTinh', 'ngaySinh', 'soCCCD', 'soDienThoai']);
        }

        return view('quan-ly-lich-su-luu-tru.danh-sach', compact(
            'daTimKiem',
            'danhSachKhachKetQua',
            'danhSachHoSoChuaTungO',
            'danhSachPhong'
        ));
    }

    public function chiTietKhach(Request $yeuCau, $maKhach)
    {
        $khachThue = KhachThue::findOrFail($maKhach);
        $ngayHomNay = Carbon::today();

        $cacDotLuuTru = LichSuCuTru::with([
            'hopDong.phongTro.loaiPhong',
            'hopDong.khachThue',
            'hopDong.lichSuCuTru.khachThue',
        ])
            ->where('maKhach', $khachThue->maKhach)
            ->orderByRaw('ngayRoiDi IS NULL DESC')
            ->orderByDesc('ngayVaoO')
            ->orderByDesc('maCuTru')
            ->get();

        $tongNgayTichLuy = 0;
        $danhSachPhongTungO = [];
        $chiTietCacDot = [];

        foreach ($cacDotLuuTru as $dot) {
            $hd = $dot->hopDong;
            $phong = optional($hd)->phongTro;
            $soPhong = optional($phong)->soPhong ?: '-';
            if ($soPhong !== '-') {
                $danhSachPhongTungO[$soPhong] = true;
            }

            $batDauDot = $dot->ngayVaoO ? Carbon::parse($dot->ngayVaoO)->startOfDay() : $ngayHomNay->copy();
            $ketThucDot = $dot->ngayRoiDi ? Carbon::parse($dot->ngayRoiDi)->startOfDay() : $ngayHomNay->copy();
            $thoiGian = $this->tinhThoiGianLuuTru($dot->ngayVaoO, $dot->ngayRoiDi, $ngayHomNay);
            $tongNgayTichLuy += $thoiGian['soNgay'];

            // Lọc các cư dân cùng hợp đồng có thời gian lưu trú giao nhau
            $danhSachNguoiOChung = [];
            if ($hd && $hd->lichSuCuTru) {
                foreach ($hd->lichSuCuTru as $banKhac) {
                    if ((int) $banKhac->maKhach === (int) $khachThue->maKhach) {
                        continue;
                    }

                    $batDauKhac = $banKhac->ngayVaoO ? Carbon::parse($banKhac->ngayVaoO)->startOfDay() : $ngayHomNay->copy();
                    $ketThucKhac = $banKhac->ngayRoiDi ? Carbon::parse($banKhac->ngayRoiDi)->startOfDay() : $ngayHomNay->copy();

                    if ($batDauKhac->lte($ketThucDot) && $ketThucKhac->gte($batDauDot)) {
                        $tuNgayChung = $batDauDot->gt($batDauKhac) ? $batDauDot : $batDauKhac;
                        $denNgayChung = $ketThucDot->lt($ketThucKhac) ? $ketThucDot : $ketThucKhac;
                        $dangOChungHienTai = ($dot->ngayRoiDi === null && $banKhac->ngayRoiDi === null);

                        $laDaiDienKhac = (int) $banKhac->maKhach === (int) $hd->maKhach;
                        $danhSachNguoiOChung[] = [
                            'maKhach' => (int) $banKhac->maKhach,
                            'hoTen' => $banKhac->tenHienThi,
                            'soDienThoai' => $banKhac->sdtHienThi ?: '-',
                            'soCCCD' => $banKhac->cccdHienThi ?: '-',
                            'vaiTro' => $laDaiDienKhac
                                ? 'Khách thuê chính (Đại diện HĐ)'
                                : ($banKhac->quanHeVoiNguoiKy ?: 'Bạn cùng phòng'),
                            'laDaiDien' => $laDaiDienKhac,
                            'thoiGianChung' => $tuNgayChung->format('d/m/Y') . ' đến ' . ($dangOChungHienTai ? 'Hiện tại' : $denNgayChung->format('d/m/Y')),
                        ];
                    }
                }
            }

            $laKhachChinh = $hd && (int) $dot->maKhach === (int) $hd->maKhach;

            $chiTietCacDot[] = [
                'banGhi' => $dot,
                'hopDong' => $hd,
                'phong' => $phong,
                'laKhachChinh' => $laKhachChinh,
                'vaiTroHienThi' => $laKhachChinh
                    ? 'Khách thuê chính (Đại diện ký HĐ)'
                    : ('Khách ở cùng (' . ($dot->quanHeVoiNguoiKy ?: 'Bạn cùng phòng') . ')'),
                'thoiGianMoTa' => $thoiGian['moTa'],
                'danhSachNguoiOChung' => $danhSachNguoiOChung,
            ];
        }

        $tuoiHienTai = $khachThue->ngaySinh ? Carbon::parse($khachThue->ngaySinh)->age : null;
        $soPhongDaO = count($danhSachPhongTungO);

        return view('quan-ly-lich-su-luu-tru.chi-tiet', compact(
            'khachThue',
            'tuoiHienTai',
            'chiTietCacDot',
            'soPhongDaO',
            'tongNgayTichLuy'
        ));
    }

    private function tinhThoiGianLuuTru($ngayVaoO, $ngayRoiDi, Carbon $ngayHomNay)
    {
        if (!$ngayVaoO) {
            return ['soNgay' => 0, 'moTa' => '-'];
        }

        $batDau = Carbon::parse($ngayVaoO)->startOfDay();
        $ketThuc = $ngayRoiDi ? Carbon::parse($ngayRoiDi)->startOfDay() : $ngayHomNay->copy()->startOfDay();

        if ($ketThuc->lt($batDau)) {
            return ['soNgay' => 1, 'moTa' => '1 ngày'];
        }

        $soNgay = $batDau->diffInDays($ketThuc) + 1;
        if ($soNgay < 30) {
            return ['soNgay' => $soNgay, 'moTa' => $soNgay . ' ngày'];
        }

        $soThang = intdiv($soNgay, 30);
        $ngayLe = $soNgay % 30;
        $moTa = $ngayLe > 0
            ? "{$soThang} tháng {$ngayLe} ngày ({$soNgay} ngày)"
            : "{$soThang} tháng ({$soNgay} ngày)";

        return ['soNgay' => $soNgay, 'moTa' => $moTa];
    }
}
