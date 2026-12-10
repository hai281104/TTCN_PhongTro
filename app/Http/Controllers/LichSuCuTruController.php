<?php

namespace App\Http\Controllers;

use App\Models\KhachThue;
use App\Models\LichSuCuTru;
use App\Models\PhongTro;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LichSuCuTruController extends Controller
{
    /**
     * Màn hình tra cứu lịch sử khách thuê:
     * - KHÔNG tải toàn bộ lịch sử ngay khi mở trang (No Load All).
     * - Chỉ truy vấn khi người dùng nhập ít nhất 1 tiêu chí tìm kiếm / bộ lọc (tên gần đúng, CCCD, giới tính, độ tuổi, phòng, trạng thái).
     */
    public function danhSach(Request $yeuCau)
    {
        $cacThamSoLoc = ['tuKhoa', 'hoTen', 'soCCCD', 'gioiTinh', 'tuTuoi', 'denTuoi', 'maPhong', 'trangThaiCuTru'];
        $daTimKiem = $yeuCau->anyFilled($cacThamSoLoc);

        $danhSachPhong = PhongTro::where('dangHoatDong', 1)
            ->orderBy('soPhong', 'asc')
            ->get(['maPhong', 'soPhong', 'tang']);

        // Chưa nhập điều kiện tìm kiếm -> Không chạy bất kỳ câu truy vấn nặng nào trên bảng LichSuCuTru / KhachThue
        if (!$daTimKiem) {
            $danhSachKhachKetQua = collect();
            return view('quan-ly-lich-su-luu-tru.danh-sach', compact(
                'daTimKiem',
                'danhSachKhachKetQua',
                'danhSachPhong'
            ));
        }

        $ngayHomNay = Carbon::today();
        $truyVanKhach = KhachThue::query();

        // 1. Tìm kiếm gần đúng theo tên (hoặc từ khóa thông tin cá nhân)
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

        // 2. Lọc theo số CMND / CCCD riêng biệt
        if ($yeuCau->filled('soCCCD')) {
            $soCccd = trim((string) $yeuCau->input('soCCCD'));
            $truyVanKhach->where('soCCCD', 'like', "%{$soCccd}%");
        }

        // 3. Lọc theo giới tính
        $cacGioiTinh = ['NAM', 'NU', 'KHAC'];
        if ($yeuCau->filled('gioiTinh') && in_array($yeuCau->input('gioiTinh'), $cacGioiTinh, true)) {
            $truyVanKhach->where('gioiTinh', $yeuCau->input('gioiTinh'));
        }

        // 4. Lọc theo độ tuổi (quy đổi sang khoảng ngaySinh để tối ưu truy vấn SQL)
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

        // 5. Chỉ lấy khách có lịch sử lưu trú khớp điều kiện phòng / trạng thái cư trú (nếu có chọn)
        $maPhongLoc = ($yeuCau->filled('maPhong') && is_numeric($yeuCau->input('maPhong')))
            ? (int) $yeuCau->input('maPhong')
            : null;
        $trangThaiLoc = $yeuCau->input('trangThaiCuTru');

        $truyVanKhach->whereHas('lichSuCuTru', function ($qCuTru) use ($maPhongLoc, $trangThaiLoc) {
            if ($maPhongLoc) {
                $qCuTru->whereHas('hopDong', fn ($qHd) => $qHd->where('maPhong', $maPhongLoc));
            }
            if ($trangThaiLoc === 'DANG_O') {
                $qCuTru->whereNull('ngayRoiDi');
            } elseif ($trangThaiLoc === 'DA_ROI_DI') {
                $qCuTru->whereNotNull('ngayRoiDi');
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

        return view('quan-ly-lich-su-luu-tru.danh-sach', compact(
            'daTimKiem',
            'danhSachKhachKetQua',
            'danhSachPhong'
        ));
    }

    /**
     * Xem chi tiết toàn bộ lịch sử lưu trú của một khách thuê cụ thể:
     * - Thời gian ở (từ ngày đến ngày & tổng thời lượng).
     * - Đã ở những phòng nào.
     * - Trong mỗi đợt đã ở chung phòng với những ai (tính giao khoảng thời gian lưu trú).
     */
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

            // Tìm tất cả những người đã ở chung phòng (cùng hợp đồng) có khoảng thời gian lưu trú giao với đợt ở này
            $danhSachNguoiOChung = [];
            if ($hd && $hd->lichSuCuTru) {
                foreach ($hd->lichSuCuTru as $banKhac) {
                    if ((int) $banKhac->maKhach === (int) $khachThue->maKhach) {
                        continue;
                    }

                    $batDauKhac = $banKhac->ngayVaoO ? Carbon::parse($banKhac->ngayVaoO)->startOfDay() : $ngayHomNay->copy();
                    $ketThucKhac = $banKhac->ngayRoiDi ? Carbon::parse($banKhac->ngayRoiDi)->startOfDay() : $ngayHomNay->copy();

                    // Kiểm tra 2 khoảng [batDauDot, ketThucDot] và [batDauKhac, ketThucKhac] có giao nhau không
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
