<?php

namespace App\Http\Requests;

use App\Support\LuuTruAnhHoSo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LuuKhachThueRequest extends FormRequest
{
    /**
     * Xác định người dùng có quyền thực hiện yêu cầu này không.
     *
     * @return bool
     */
    public function authorize()
    {
        return $this->user() && $this->user()->laChuTro();
    }

    protected function prepareForValidation()
    {
        $duLieuGop = [];
        if ($this->has('soCCCD') && trim((string) $this->input('soCCCD')) === '') {
            $duLieuGop['soCCCD'] = null;
        }
        if ($this->has('soDienThoai') && trim((string) $this->input('soDienThoai')) === '') {
            $duLieuGop['soDienThoai'] = null;
        }
        if ($this->has('maKhachLienKet') && trim((string) $this->input('maKhachLienKet')) === '') {
            $duLieuGop['maKhachLienKet'] = null;
        }
        if ($this->has('moiQuanHe') && is_array($this->input('moiQuanHe'))) {
            $danhSachLoc = [];
            foreach ($this->input('moiQuanHe') as $dong) {
                if (is_array($dong) && !empty($dong['maKhachLienKet'])) {
                    $danhSachLoc[] = [
                        'maKhachLienKet' => (int) $dong['maKhachLienKet'],
                        'loaiQuanHe' => isset($dong['loaiQuanHe']) ? trim((string) $dong['loaiQuanHe']) : '',
                        'ghiChu' => isset($dong['ghiChu']) ? trim((string) $dong['ghiChu']) : null,
                    ];
                }
            }
            $duLieuGop['moiQuanHe'] = $danhSachLoc;
        }
        if (!empty($duLieuGop)) {
            $this->merge($duLieuGop);
        }
    }

    /**
     * Lấy các quy tắc xác thực áp dụng cho yêu cầu.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $batBuocDinhDanh = $this->boolean('batBuocDinhDanh');

        return [
            'hoTen' => [
                'required',
                'string',
                'max:100',
            ],
            'ngaySinh' => [
                'required',
                'date',
                'before:today',
            ],
            'gioiTinh' => [
                'required',
                'in:NAM,NU,KHAC',
            ],
            'soCCCD' => [
                $batBuocDinhDanh ? 'required' : 'nullable',
                'string',
                'digits:12',
                'unique:KhachThue,soCCCD',
            ],
            'ngayCapCCCD' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],
            'noiCapCCCD' => [
                'nullable',
                'string',
                'max:150',
            ],
            'soDienThoai' => $batBuocDinhDanh
                ? ['required', 'string', 'regex:/^[0-9]{9,15}$/', 'max:15']
                : ['nullable', 'string', 'max:15'],
            'diaChi' => [
                'nullable',
                'string',
                'max:255',
            ],
            'ngheNghiep' => [
                'nullable',
                'string',
                'max:100',
            ],
            'bienSoXe' => [
                'nullable',
                'string',
                'max:30',
            ],
            'nguoiLienHeKhanCap' => [
                'nullable',
                'string',
                'max:100',
            ],
            'sdtKhanCap' => [
                'nullable',
                'string',
                'max:15',
            ],
            'quanHeKhanCap' => [
                'nullable',
                'string',
                'max:50',
            ],
            'daDangKyTamTru' => [
                'nullable',
                'boolean',
            ],
            'taoTaiKhoan' => [
                'nullable',
            ],
            'email' => [
                'required_if:taoTaiKhoan,1',
                'nullable',
                'email',
                'max:150',
                'unique:NguoiDung,email',
            ],
            'matKhau' => [
                'required_if:taoTaiKhoan,1',
                'nullable',
                'string',
                'min:6',
            ],
            'maKhachLienKet' => [
                'nullable',
                'integer',
                Rule::exists('KhachThue', 'maKhach')->where('dangHoatDong', 1),
            ],
            'loaiQuanHe' => [
                'nullable',
                'string',
                'max:50',
            ],
            'moiQuanHe' => [
                'nullable',
                'array',
            ],
            'moiQuanHe.*.maKhachLienKet' => [
                'required',
                'integer',
                Rule::exists('KhachThue', 'maKhach')->where('dangHoatDong', 1),
            ],
            'moiQuanHe.*.loaiQuanHe' => [
                'required',
                'string',
                'max:50',
            ],
            'moiQuanHe.*.ghiChu' => [
                'nullable',
                'string',
                'max:255',
            ],
        ] + LuuTruAnhHoSo::layQuyTacXacThuc();
    }

    /**
     * Lấy các thông báo lỗi xác thực tùy chỉnh bằng tiếng Việt.
     *
     * @return array<string, string>
     */
    public function messages()
    {
        return [
            'hoTen.required' => 'Vui lòng nhập họ và tên khách thuê.',
            'hoTen.string' => 'Họ và tên phải là chuỗi ký tự hợp lệ.',
            'hoTen.max' => 'Họ và tên không được vượt quá 100 ký tự.',
            'ngaySinh.required' => 'Vui lòng chọn ngày sinh của khách thuê.',
            'ngaySinh.date' => 'Ngày sinh không đúng định dạng ngày tháng.',
            'ngaySinh.before' => 'Ngày sinh phải trước ngày hôm nay.',
            'gioiTinh.required' => 'Vui lòng chọn giới tính của khách thuê.',
            'gioiTinh.in' => 'Giới tính được chọn không hợp lệ.',
            'soCCCD.required' => 'Vui lòng nhập số CCCD (12 chữ số) để khách đủ điều kiện ở ghép.',
            'soCCCD.digits' => 'Số CCCD phải bao gồm đúng 12 chữ số.',
            'soCCCD.unique' => 'Số CCCD này đã tồn tại trong hệ thống hồ sơ khách thuê.',
            'ngayCapCCCD.date' => 'Ngày cấp CCCD không đúng định dạng ngày tháng.',
            'ngayCapCCCD.before_or_equal' => 'Ngày cấp CCCD không thể lớn hơn ngày hiện tại.',
            'noiCapCCCD.max' => 'Nơi cấp CCCD không được vượt quá 150 ký tự.',
            'soDienThoai.required' => 'Vui lòng nhập số điện thoại để khách đủ điều kiện ở ghép.',
            'soDienThoai.regex' => 'Số điện thoại chỉ gồm 9 đến 15 chữ số.',
            'soDienThoai.max' => 'Số điện thoại không được vượt quá 15 ký tự.',
            'diaChi.max' => 'Địa chỉ thường trú không được vượt quá 255 ký tự.',
            'ngheNghiep.max' => 'Nghề nghiệp không được vượt quá 100 ký tự.',
            'bienSoXe.max' => 'Biển số xe không được vượt quá 30 ký tự.',
            'nguoiLienHeKhanCap.max' => 'Tên người liên hệ khẩn cấp không được vượt quá 100 ký tự.',
            'sdtKhanCap.max' => 'Số điện thoại khẩn cấp không được vượt quá 15 ký tự.',
            'quanHeKhanCap.max' => 'Mối quan hệ khẩn cấp không được vượt quá 50 ký tự.',
            'email.required_if' => 'Vui lòng nhập địa chỉ email để cấp tài khoản đăng nhập.',
            'email.email' => 'Địa chỉ email không đúng định dạng.',
            'email.unique' => 'Địa chỉ email này đã được sử dụng bởi một tài khoản khác.',
            'matKhau.required_if' => 'Vui lòng nhập mật khẩu cho tài khoản khách thuê.',
            'matKhau.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'maKhachLienKet.exists' => 'Khách thuê được chọn để liên kết mối quan hệ không tồn tại.',
            'loaiQuanHe.max' => 'Loại mối quan hệ không được vượt quá 50 ký tự.',
            'moiQuanHe.*.maKhachLienKet.exists' => 'Một khách thuê trong danh sách mối quan hệ không tồn tại.',
            'moiQuanHe.*.loaiQuanHe.required' => 'Vui lòng chọn loại mối quan hệ cho khách thuê đã liên kết.',
            'moiQuanHe.*.loaiQuanHe.max' => 'Loại mối quan hệ không được vượt quá 50 ký tự.',
        ] + LuuTruAnhHoSo::layThongBaoXacThuc();
    }
}
