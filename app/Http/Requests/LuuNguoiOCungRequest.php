<?php

namespace App\Http\Requests;

use App\Models\HopDong;
use App\Models\KhachThue;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LuuNguoiOCungRequest extends FormRequest
{
    public function authorize()
    {
        return true;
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
     * Xác thực dữ liệu khi thêm người cư trú vào hợp đồng đang hiệu lực.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'maHopDong' => [
                'required',
                'integer',
                Rule::exists('HopDong', 'maHopDong')->whereIn('trangThaiHD', [
                    HopDong::TRANG_THAI_HIEU_LUC,
                    HopDong::TRANG_THAI_SAP_HET_HAN,
                ]),
            ],
            'maKhach' => [
                'required_without:hoTen',
                'nullable',
                'integer',
                Rule::exists('KhachThue', 'maKhach')->where('dangHoatDong', 1),
            ],
            'hoTen' => [
                'nullable',
                'string',
                'max:100',
            ],
            'soDienThoai' => [
                'required_without:maKhach',
                'nullable',
                'string',
                'max:15',
            ],
            'soCCCD' => [
                'required_without:maKhach',
                'nullable',
                'string',
                'digits:12',
                'unique:KhachThue,soCCCD',
            ],
            'ngayVaoO' => ['nullable', 'date'],
            'quanHeVoiNguoiKy' => ['nullable', 'string', 'max:100'],
            'ghiChu' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Kiểm tra nghiệp vụ: phòng còn chỗ trống, khách đủ SĐT & CCCD và chưa cư trú ở phòng nào.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $hopDong = HopDong::with('phongTro')->find($this->input('maHopDong'));

            if ($this->filled('maKhach')) {
                $khach = KhachThue::find($this->input('maKhach'));
                if ($khach) {
                    if (!$khach->coDuThongTinCuTru()) {
                        $thieuSdt = trim((string) $khach->soDienThoai) === '';
                        $thieuCccd = trim((string) $khach->soCCCD) === '';
                        if ($thieuSdt && $thieuCccd) {
                            $phanThieu = 'Số điện thoại và Số CCCD';
                        } elseif ($thieuSdt) {
                            $phanThieu = 'Số điện thoại';
                        } else {
                            $phanThieu = 'Số CCCD';
                        }
                        $validator->errors()->add('maKhach', "Khách {$khach->hoTen} chưa có đầy đủ {$phanThieu}. Vui lòng cập nhật trước khi thêm vào ở ghép.");
                    }

                    if ($khach->dangOPhong()) {
                        $validator->errors()->add('maKhach', "Khách {$khach->hoTen} hiện đang ở một phòng khác, không thể thêm làm người ở cùng.");
                    }
                }
            }

            if ($hopDong && !$hopDong->conChoTrong()) {
                $sucChua = optional($hopDong->phongTro)->soNguoiToiDa ?? 1;
                $soPhong = optional($hopDong->phongTro)->soPhong;
                $validator->errors()->add('maHopDong', "Phòng {$soPhong} đã đủ sức chứa tối đa ({$sucChua} người).");
            }
        });
    }

    public function messages()
    {
        return [
            'maHopDong.required' => 'Vui lòng chọn hợp đồng / phòng đang thuê.',
            'maHopDong.exists' => 'Hợp đồng được chọn không tồn tại hoặc đã thanh lý.',
            'maKhach.required_without' => 'Vui lòng chọn khách thuê để thêm vào phòng.',
            'maKhach.exists' => 'Khách thuê được chọn không tồn tại hoặc đã ngừng hoạt động.',
            'soDienThoai.required_without' => 'Người ở ghép phải có đầy đủ số điện thoại.',
            'soDienThoai.max' => 'Số điện thoại không được vượt quá 15 ký tự.',
            'soCCCD.required_without' => 'Người ở ghép phải có đầy đủ số CCCD (12 chữ số).',
            'soCCCD.digits' => 'Số CCCD phải bao gồm đúng 12 chữ số.',
            'soCCCD.unique' => 'Số CCCD này đã tồn tại trong hệ thống hồ sơ khách thuê.',
            'ngayVaoO.date' => 'Ngày vào ở không đúng định dạng.',
            'quanHeVoiNguoiKy.max' => 'Quan hệ với người đại diện không được vượt quá 100 ký tự.',
            'ghiChu.max' => 'Ghi chú không được vượt quá 255 ký tự.',
        ];
    }
}
