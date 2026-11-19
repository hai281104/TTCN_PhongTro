<?php

namespace App\Http\Requests;

use App\Models\HopDong;
use App\Models\KhachThue;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CapNhatKhachThueRequest extends FormRequest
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
        $maKhach = $this->route('maKhach') ?? $this->maKhach;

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
                'nullable',
                'string',
                'digits:12',
                Rule::unique('KhachThue', 'soCCCD')->ignore($maKhach, 'maKhach'),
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
            'soDienThoai' => [
                'nullable',
                'string',
                'max:15',
            ],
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
        ];
    }

    /**
     * Không cho phép xóa trống SĐT/CCCD nếu khách đang là đại diện hợp đồng hoặc đang cư trú trong phòng.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $maKhach = $this->route('maKhach') ?? $this->maKhach;
            $khach = $maKhach ? KhachThue::find($maKhach) : null;
            if (!$khach) {
                return;
            }

            $dangLaDaiDien = $khach->hopDong()
                ->whereIn('trangThaiHD', [
                    HopDong::TRANG_THAI_HIEU_LUC,
                    HopDong::TRANG_THAI_SAP_HET_HAN,
                    HopDong::TRANG_THAI_CHO_HIEU_LUC,
                ])
                ->exists();

            $dangCuTru = $khach->cuTruHienTai()->exists();

            if ($dangLaDaiDien || $dangCuTru) {
                $vaiTroThongBao = $dangLaDaiDien
                    ? 'Khách đang là người đại diện hợp đồng hiệu lực'
                    : 'Khách đang cư trú / ở ghép trong phòng';

                if (trim((string) $this->input('soDienThoai')) === '') {
                    $validator->errors()->add('soDienThoai', "{$vaiTroThongBao}, không được để trống số điện thoại.");
                }
                if (trim((string) $this->input('soCCCD')) === '') {
                    $validator->errors()->add('soCCCD', "{$vaiTroThongBao}, không được để trống số CCCD.");
                }
            }
        });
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
            'soCCCD.digits' => 'Số CCCD phải bao gồm đúng 12 chữ số.',
            'soCCCD.unique' => 'Số CCCD này đã tồn tại trong hệ thống hồ sơ khách thuê.',
            'ngayCapCCCD.date' => 'Ngày cấp CCCD không đúng định dạng ngày tháng.',
            'ngayCapCCCD.before_or_equal' => 'Ngày cấp CCCD không thể lớn hơn ngày hiện tại.',
            'noiCapCCCD.max' => 'Nơi cấp CCCD không được vượt quá 150 ký tự.',
            'soDienThoai.max' => 'Số điện thoại không được vượt quá 15 ký tự.',
            'diaChi.max' => 'Địa chỉ thường trú không được vượt quá 255 ký tự.',
            'ngheNghiep.max' => 'Nghề nghiệp không được vượt quá 100 ký tự.',
            'bienSoXe.max' => 'Biển số xe không được vượt quá 30 ký tự.',
            'nguoiLienHeKhanCap.max' => 'Tên người liên hệ khẩn cấp không được vượt quá 100 ký tự.',
            'sdtKhanCap.max' => 'Số điện thoại khẩn cấp không được vượt quá 15 ký tự.',
            'quanHeKhanCap.max' => 'Mối quan hệ khẩn cấp không được vượt quá 50 ký tự.',
        ];
    }
}
