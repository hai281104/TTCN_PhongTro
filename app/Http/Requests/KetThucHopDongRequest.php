<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KetThucHopDongRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    protected function prepareForValidation()
    {
        if ($this->has('tienHoanCoc') && is_string($this->tienHoanCoc)) {
            $this->merge([
                'tienHoanCoc' => str_replace(['.', ','], '', $this->tienHoanCoc),
            ]);
        }
    }

    public function rules()
    {
        return [
            'ngayKetThuc' => ['required', 'date'],
            'tienHoanCoc' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    public function messages()
    {
        return [
            'ngayKetThuc.required' => 'Vui lòng chọn ngày trả phòng / kết thúc hợp đồng.',
            'ngayKetThuc.date' => 'Ngày kết thúc hợp đồng không đúng định dạng ngày tháng.',
            'tienHoanCoc.numeric' => 'Số tiền hoàn cọc phải là số hợp lệ.',
            'tienHoanCoc.min' => 'Số tiền hoàn cọc không được là số âm.',
        ];
    }
}
