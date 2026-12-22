<?php

namespace App\Http\Requests;

use App\Models\HopDong;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CapNhatHopDongRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    protected function prepareForValidation()
    {
        // Gỡ dấu phân cách tiền tệ trước khi validate số
        $giaTriGop = [];
        if ($this->has('giaThueChot') && is_string($this->giaThueChot)) {
            $giaTriGop['giaThueChot'] = str_replace(['.', ','], '', $this->giaThueChot);
        }
        if ($this->has('tienDatCoc') && is_string($this->tienDatCoc)) {
            $giaTriGop['tienDatCoc'] = str_replace(['.', ','], '', $this->tienDatCoc);
        }
        if ($this->has('ngayKetThuc') && trim((string) $this->input('ngayKetThuc')) === '') {
            $giaTriGop['ngayKetThuc'] = null;
        }
        if (!empty($giaTriGop)) {
            $this->merge($giaTriGop);
        }
    }

    public function rules()
    {
        return [
            'ngayBatDau' => ['nullable', 'date'],
            'ngayKetThuc' => ['nullable', 'date'],
            'giaThueChot' => ['required', 'numeric', 'min:0'],
            'tienDatCoc' => ['required', 'numeric', 'min:0'],
            'trangThaiHD' => [
                'nullable',
                Rule::in([
                    HopDong::TRANG_THAI_CHO_HIEU_LUC,
                    HopDong::TRANG_THAI_HIEU_LUC,
                    HopDong::TRANG_THAI_SAP_HET_HAN,
                ]),
            ],
            'ghiChu' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $maHopDong = $this->route('maHopDong');
            $hopDong = HopDong::with('phongTro.hopDongHieuLuc')->find($maHopDong);
            if (!$hopDong) {
                return;
            }

            if ($hopDong->trangThaiHD === HopDong::TRANG_THAI_DA_THANH_LY) {
                $validator->errors()->add('trangThaiHD', 'Hợp đồng đã thanh lý không thể chỉnh sửa.');
                return;
            }

            $laChoHieuLuc = $hopDong->trangThaiHD === HopDong::TRANG_THAI_CHO_HIEU_LUC;
            $ngayBatDauHieuLuc = ($laChoHieuLuc && $this->filled('ngayBatDau'))
                ? Carbon::parse($this->input('ngayBatDau'))->startOfDay()
                : Carbon::parse($hopDong->ngayBatDau)->startOfDay();

            if ($laChoHieuLuc && $this->filled('ngayBatDau')) {
                $hdCu = optional($hopDong->phongTro)->hopDongHieuLuc;
                if ($hdCu && (int) $hdCu->maHopDong !== (int) $hopDong->maHopDong && $hdCu->ngayKetThuc) {
                    $ngayKetThucCu = Carbon::parse($hdCu->ngayKetThuc)->startOfDay();
                    if ($ngayBatDauHieuLuc->lessThanOrEqualTo($ngayKetThucCu)) {
                        $validator->errors()->add(
                            'ngayBatDau',
                            'Ngày bắt đầu hợp đồng chờ hiệu lực phải lớn hơn ngày kết thúc hợp đồng hiện tại (' . $ngayKetThucCu->format('d/m/Y') . ').'
                        );
                    }
                }
            }

            if ($this->filled('ngayKetThuc')) {
                $ngayKetThuc = Carbon::parse($this->input('ngayKetThuc'))->startOfDay();
                if ($ngayKetThuc->lessThan($ngayBatDauHieuLuc)) {
                    $validator->errors()->add(
                        'ngayKetThuc',
                        'Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu hợp đồng (' . $ngayBatDauHieuLuc->format('d/m/Y') . ').'
                    );
                }
            }

            $trangThaiMoi = $this->filled('trangThaiHD') ? $this->input('trangThaiHD') : $hopDong->trangThaiHD;
            if ($laChoHieuLuc && $trangThaiMoi !== HopDong::TRANG_THAI_CHO_HIEU_LUC) {
                $validator->errors()->add('trangThaiHD', 'Hợp đồng chờ hiệu lực không thể chuyển thẳng trạng thái tại biểu mẫu chỉnh sửa.');
            }
            if (!$laChoHieuLuc && $trangThaiMoi === HopDong::TRANG_THAI_CHO_HIEU_LUC) {
                $validator->errors()->add('trangThaiHD', 'Không thể chuyển hợp đồng đang hiệu lực quay về trạng thái chờ hiệu lực.');
            }
            if ($trangThaiMoi === HopDong::TRANG_THAI_SAP_HET_HAN && !$this->filled('ngayKetThuc')) {
                $validator->errors()->add('ngayKetThuc', 'Hợp đồng sắp hết hạn bắt buộc phải có ngày kết thúc dự kiến.');
            }
        });
    }

    public function messages()
    {
        return [
            'ngayBatDau.date' => 'Ngày bắt đầu hợp đồng không đúng định dạng ngày tháng.',
            'ngayKetThuc.date' => 'Ngày kết thúc hợp đồng không đúng định dạng ngày tháng.',
            'giaThueChot.required' => 'Vui lòng nhập giá thuê chốt mỗi tháng.',
            'giaThueChot.numeric' => 'Giá thuê chốt phải là số hợp lệ.',
            'giaThueChot.min' => 'Giá thuê chốt không được âm.',
            'tienDatCoc.required' => 'Vui lòng nhập số tiền đặt cọc.',
            'tienDatCoc.numeric' => 'Tiền đặt cọc phải là số hợp lệ.',
            'tienDatCoc.min' => 'Tiền đặt cọc không được âm.',
            'trangThaiHD.in' => 'Trạng thái hợp đồng không hợp lệ.',
            'ghiChu.max' => 'Ghi chú không được vượt quá 255 ký tự.',
        ];
    }
}
