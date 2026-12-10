<?php

namespace App\Http\Controllers;

use App\Models\HopDong;
use App\Models\KhaiBaoNguoiOCung;
use App\Models\KhachThue;
use App\Support\LuuTruAnhHoSo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class TaiKhoanKhachController extends Controller
{
    private const GIOI_HAN_CHO_DUYET_MOI_HOP_DONG = 10;

    /**
     * Cho phép người dùng đang đăng nhập (khách thuê / chủ trọ) tự đổi mật khẩu tài khoản.
     */
    public function doiMatKhau(Request $yeuCau)
    {
        $nguoiDung = Auth::user();

        $kiemTra = Validator::make($yeuCau->all(), [
            'matKhauHienTai' => ['required', 'string'],
            'matKhauMoi' => ['required', 'string', 'min:6', 'confirmed', 'different:matKhauHienTai'],
        ], [
            'matKhauHienTai.required' => 'Vui lòng nhập mật khẩu hiện tại.',
            'matKhauMoi.required' => 'Vui lòng nhập mật khẩu mới.',
            'matKhauMoi.min' => 'Mật khẩu mới phải có ít nhất :min ký tự.',
            'matKhauMoi.confirmed' => 'Xác nhận mật khẩu mới không khớp.',
            'matKhauMoi.different' => 'Mật khẩu mới phải khác mật khẩu hiện tại.',
        ]);

        $kiemTra->after(function ($boKiemTra) use ($yeuCau, $nguoiDung) {
            if ($yeuCau->filled('matKhauHienTai') && !Hash::check($yeuCau->input('matKhauHienTai'), $nguoiDung->matKhau)) {
                $boKiemTra->errors()->add('matKhauHienTai', 'Mật khẩu hiện tại không chính xác.');
            }
        });

        if ($kiemTra->fails()) {
            if ($yeuCau->wantsJson()) {
                return response()->json([
                    'thanhCong' => false,
                    'errors' => $kiemTra->errors(),
                ], 422);
            }

            return back()
                ->withErrors($kiemTra)
                ->with('moModalKhach', 'modalDoiMatKhau');
        }

        $nguoiDung->update([
            'matKhau' => Hash::make($yeuCau->input('matKhauMoi')),
        ]);

        // Làm mới session ID sau khi đổi mật khẩu để tránh giữ phiên cũ
        $yeuCau->session()->regenerate();

        $thongDiep = 'Đổi mật khẩu thành công. Vui lòng sử dụng mật khẩu mới cho lần đăng nhập tiếp theo.';
        if ($yeuCau->wantsJson()) {
            return response()->json(['thanhCong' => true, 'thongBao' => $thongDiep]);
        }

        return back()->with('thongBaoThanhCong', $thongDiep);
    }

    /**
     * Khách thuê tự cập nhật ảnh chân dung (chụp trực tiếp bằng điện thoại / chọn từ máy) hoặc ảnh CCCD cá nhân.
     */
    public function capNhatAnhCaNhan(Request $yeuCau)
    {
        $khachThue = KhachThue::where('maNguoiDung', Auth::id())->first();
        if (!$khachThue) {
            return back()->with('thongBaoLoi', 'Không tìm thấy hồ sơ khách thuê liên kết với tài khoản này.');
        }

        $kiemTra = Validator::make(
            $yeuCau->all(),
            LuuTruAnhHoSo::layQuyTacXacThuc(),
            LuuTruAnhHoSo::layThongBaoXacThuc()
        );

        if ($kiemTra->fails()) {
            return back()
                ->withErrors($kiemTra)
                ->with('moModalKhach', 'modalCapNhatAnhCaNhan');
        }

        $cacAnhMoi = LuuTruAnhHoSo::xuLyCapNhatAnh(
            $yeuCau,
            'khach-thue',
            $khachThue->maKhach,
            [
                'anhChanDung' => $khachThue->anhChanDung,
                'anhCCCDMatTruoc' => $khachThue->anhCCCDMatTruoc,
                'anhCCCDMatSau' => $khachThue->anhCCCDMatSau,
            ]
        );

        if (empty($cacAnhMoi)) {
            return back()->with('thongBaoLoi', 'Vui lòng chọn hoặc chụp ít nhất một hình ảnh mới để cập nhật.');
        }

        $khachThue->update($cacAnhMoi);

        return back()->with('thongBaoThanhCong', 'Đã cập nhật hình ảnh hồ sơ cá nhân thành công.');
    }

    /**
     * Khách thuê tự khai báo người ở cùng (chỉ lưu hàng đợi KhaiBaoNguoiOCung chờ chủ trọ duyệt).
     */
    public function taoKhaiBaoNguoiOCung(Request $yeuCau)
    {
        $khachThue = KhachThue::where('maNguoiDung', Auth::id())->first();
        if (!$khachThue) {
            return back()->with('thongBaoLoi', 'Tài khoản chưa được liên kết với hồ sơ khách thuê.');
        }

        if (!$khachThue->choPhepTuKhaiBao) {
            $lyDo = $khachThue->lyDoKhoaKhaiBao ? ' Lý do: ' . $khachThue->lyDoKhoaKhaiBao : '';
            $thongBaoKhoa = 'Chủ trọ đã khóa quyền tự khai báo người ở cùng đối với tài khoản của bạn.' . $lyDo;

            if ($yeuCau->wantsJson()) {
                return response()->json(['thanhCong' => false, 'thongBao' => $thongBaoKhoa], 403);
            }

            return back()->with('thongBaoLoi', $thongBaoKhoa);
        }

        $thongTinPhong = $khachThue->layThongTinPhongHienTai();
        $hopDong = ($thongTinPhong && isset($thongTinPhong['hopDong']))
            ? HopDong::with('phongTro')->find($thongTinPhong['hopDong']->maHopDong)
            : null;

        if (!$hopDong || !$hopDong->dangHieuLuc()) {
            return back()->with('thongBaoLoi', 'Bạn chưa có hợp đồng thuê phòng đang hiệu lực để khai báo người ở cùng.');
        }

        if (!$hopDong->conChoTrong()) {
            $sucChua = optional($hopDong->phongTro)->soNguoiToiDa ?? 1;
            return back()->with('thongBaoLoi', "Phòng hiện đã đạt sức chứa tối đa ({$sucChua} người), không thể gửi thêm khai báo.");
        }

        $soDangCho = KhaiBaoNguoiOCung::where('maHopDong', $hopDong->maHopDong)
            ->where('trangThaiDuyet', KhaiBaoNguoiOCung::TRANG_THAI_CHO_DUYET)
            ->count();

        if ($soDangCho >= self::GIOI_HAN_CHO_DUYET_MOI_HOP_DONG) {
            return back()->with('thongBaoLoi', 'Phòng đang có quá nhiều yêu cầu chờ duyệt. Vui lòng đợi chủ trọ kiểm duyệt trước khi gửi thêm.');
        }

        $duLieuDauVao = $yeuCau->all();
        foreach (['soCCCD', 'soDienThoai'] as $truongTrong) {
            if (isset($duLieuDauVao[$truongTrong]) && trim((string) $duLieuDauVao[$truongTrong]) === '') {
                $duLieuDauVao[$truongTrong] = null;
            }
        }

        $quyTac = [
            'hoTen' => ['required', 'string', 'max:100'],
            'ngaySinh' => ['required', 'date', 'before:today'],
            'gioiTinh' => ['required', 'in:NAM,NU,KHAC'],
            'soCCCD' => ['nullable', 'string', 'digits:12'],
            'soDienThoai' => ['nullable', 'string', 'regex:/^[0-9]{9,15}$/', 'max:15'],
            'diaChi' => ['nullable', 'string', 'max:255'],
            'ngheNghiep' => ['nullable', 'string', 'max:100'],
            'quanHeVoiNguoiKy' => ['required', 'string', 'max:50'],
            'ngayVaoO' => ['nullable', 'date'],
            'ghiChu' => ['nullable', 'string', 'max:255'],
        ] + LuuTruAnhHoSo::layQuyTacXacThuc();

        $thongBao = [
            'hoTen.required' => 'Vui lòng nhập họ và tên người ở cùng.',
            'hoTen.max' => 'Họ và tên không được vượt quá 100 ký tự.',
            'ngaySinh.required' => 'Vui lòng chọn ngày sinh của người ở cùng.',
            'ngaySinh.date' => 'Ngày sinh không đúng định dạng.',
            'ngaySinh.before' => 'Ngày sinh phải trước ngày hôm nay.',
            'gioiTinh.required' => 'Vui lòng chọn giới tính.',
            'gioiTinh.in' => 'Giới tính không hợp lệ.',
            'soCCCD.digits' => 'Số CCCD phải gồm đúng 12 chữ số (có thể để trống nếu là trẻ nhỏ).',
            'soDienThoai.regex' => 'Số điện thoại chỉ gồm 9 đến 15 chữ số.',
            'soDienThoai.max' => 'Số điện thoại không được vượt quá 15 ký tự.',
            'quanHeVoiNguoiKy.required' => 'Vui lòng chọn mối quan hệ với người thuê chính.',
            'quanHeVoiNguoiKy.max' => 'Mối quan hệ không được vượt quá 50 ký tự.',
            'ngayVaoO.date' => 'Ngày vào ở không đúng định dạng.',
            'ghiChu.max' => 'Ghi chú không được vượt quá 255 ký tự.',
        ] + LuuTruAnhHoSo::layThongBaoXacThuc();

        $kiemTra = Validator::make($duLieuDauVao, $quyTac, $thongBao);

        $kiemTra->after(function ($boKiemTra) use ($duLieuDauVao, $hopDong) {
            if ($boKiemTra->errors()->isNotEmpty() || empty($duLieuDauVao['soCCCD'])) {
                return;
            }

            $soCCCD = trim((string) $duLieuDauVao['soCCCD']);
            $daGuiTrung = KhaiBaoNguoiOCung::where('maHopDong', $hopDong->maHopDong)
                ->where('trangThaiDuyet', KhaiBaoNguoiOCung::TRANG_THAI_CHO_DUYET)
                ->where('soCCCD', $soCCCD)
                ->exists();

            if ($daGuiTrung) {
                $boKiemTra->errors()->add('soCCCD', 'Số CCCD này đã có yêu cầu khai báo đang chờ duyệt trong phòng của bạn.');
                return;
            }

            $khachCoSan = KhachThue::where('soCCCD', $soCCCD)->first();
            if ($khachCoSan && $khachCoSan->dangOPhong()) {
                $boKiemTra->errors()->add('soCCCD', "Khách mang số CCCD {$soCCCD} hiện đang được ghi nhận cư trú tại một phòng trong hệ thống.");
            }
        });

        if ($kiemTra->fails()) {
            if ($yeuCau->wantsJson()) {
                return response()->json(['thanhCong' => false, 'errors' => $kiemTra->errors()], 422);
            }

            return back()
                ->withInput($yeuCau->except(['anhChanDung', 'anhChanDungChup', 'anhCCCDMatTruoc', 'anhCCCDMatTruocChup', 'anhCCCDMatSau', 'anhCCCDMatSauChup']))
                ->withErrors($kiemTra)
                ->with('moModalKhach', 'modalKhaiBaoOCung');
        }

        $khaiBao = DB::transaction(function () use ($yeuCau, $duLieuDauVao, $hopDong, $khachThue) {
            $banGhi = KhaiBaoNguoiOCung::create([
                'maHopDong' => $hopDong->maHopDong,
                'maKhachGui' => $khachThue->maKhach,
                'hoTen' => trim((string) $duLieuDauVao['hoTen']),
                'ngaySinh' => $duLieuDauVao['ngaySinh'],
                'gioiTinh' => $duLieuDauVao['gioiTinh'],
                'soCCCD' => !empty($duLieuDauVao['soCCCD']) ? trim((string) $duLieuDauVao['soCCCD']) : null,
                'soDienThoai' => !empty($duLieuDauVao['soDienThoai']) ? trim((string) $duLieuDauVao['soDienThoai']) : null,
                'diaChi' => $yeuCau->filled('diaChi') ? trim((string) $yeuCau->input('diaChi')) : null,
                'ngheNghiep' => $yeuCau->filled('ngheNghiep') ? trim((string) $yeuCau->input('ngheNghiep')) : null,
                'quanHeVoiNguoiKy' => trim((string) $duLieuDauVao['quanHeVoiNguoiKy']),
                'ngayVaoO' => $yeuCau->filled('ngayVaoO') ? $yeuCau->input('ngayVaoO') : now()->toDateString(),
                'ghiChu' => $yeuCau->filled('ghiChu') ? trim((string) $yeuCau->input('ghiChu')) : null,
                'trangThaiDuyet' => KhaiBaoNguoiOCung::TRANG_THAI_CHO_DUYET,
            ]);

            $duongDanAnh = LuuTruAnhHoSo::xuLyCapNhatAnh($yeuCau, 'khai-bao', $banGhi->maKhaiBao);
            if (!empty($duongDanAnh)) {
                $banGhi->update($duongDanAnh);
            }

            return $banGhi;
        });

        $thongDiep = "Đã gửi khai báo người ở cùng ({$khaiBao->hoTen}). Thông tin sẽ được thêm chính thức vào phòng sau khi chủ trọ xác nhận.";
        if ($yeuCau->wantsJson()) {
            return response()->json(['thanhCong' => true, 'thongBao' => $thongDiep, 'duLieu' => $khaiBao], 201);
        }

        return back()->with('thongBaoThanhCong', $thongDiep);
    }

    /**
     * Khách thuê tự hủy yêu cầu khai báo khi chủ trọ chưa duyệt.
     */
    public function huyKhaiBaoNguoiOCung($maKhaiBao)
    {
        $khachThue = KhachThue::where('maNguoiDung', Auth::id())->first();
        $khaiBao = KhaiBaoNguoiOCung::findOrFail($maKhaiBao);

        if (!$khachThue || (int) $khaiBao->maKhachGui !== (int) $khachThue->maKhach) {
            abort(403, 'Bạn không có quyền hủy yêu cầu khai báo này.');
        }

        if (!$khaiBao->dangChoDuyet()) {
            return back()->with('thongBaoLoi', 'Chỉ có thể hủy yêu cầu khai báo đang ở trạng thái chờ duyệt.');
        }

        $hoTen = $khaiBao->hoTen;
        LuuTruAnhHoSo::xoaTep($khaiBao->anhChanDung);
        LuuTruAnhHoSo::xoaTep($khaiBao->anhCCCDMatTruoc);
        LuuTruAnhHoSo::xoaTep($khaiBao->anhCCCDMatSau);
        $khaiBao->delete();

        return back()->with('thongBaoThanhCong', "Đã hủy yêu cầu khai báo người ở cùng {$hoTen}.");
    }
}
