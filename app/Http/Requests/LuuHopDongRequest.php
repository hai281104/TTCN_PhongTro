<?php

namespace App\Http\Requests;

use App\Models\HopDong;
use App\Models\KhachThue;
use App\Models\PhongTro;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LuuHopDongRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $giaTriGop = [];
        if ($this->has('giaThueChot') && is_string($this->giaThueChot)) {
            $giaTriGop['giaThueChot'] = str_replace(['.', ','], '', $this->giaThueChot);
        }
        if ($this->has('tienDatCoc') && is_string($this->tienDatCoc)) {
            $giaTriGop['tienDatCoc'] = str_replace(['.', ','], '', $this->tienDatCoc);
        }
        if (!empty($giaTriGop)) {
            $this->merge($giaTriGop);
        }
    }

    public function rules()
    {
        return [
            'maPhong' => [
                'required',
                'integer',
                Rule::exists('PhongTro', 'maPhong')->where(function ($query) {
                    $query->where('dangHoatDong', 1);
                }),
            ],
            'maKhach' => [
                'required',
                'integer',
                Rule::exists('KhachThue', 'maKhach')->where(function ($query) {
                    $query->where('dangHoatDong', 1);
                }),
            ],
            'ngayBatDau' => ['required', 'date'],
            'ngayKetThuc' => ['nullable', 'date', 'after_or_equal:ngayBatDau'],
            'giaThueChot' => ['required', 'numeric', 'min:0'],
            'tienDatCoc' => ['required', 'numeric', 'min:0'],
            'daiDienVaoO' => ['nullable', 'boolean'],
            'ghiChu' => ['nullable', 'string', 'max:255'],
            'danhSachNguoiOCung' => ['nullable', 'array'],
            'danhSachNguoiOCung.*.maKhach' => [
                'required',
                'integer',
                Rule::exists('KhachThue', 'maKhach')->where(function ($query) {
                    $query->where('dangHoatDong', 1);
                }),
            ],
            'danhSachNguoiOCung.*.ngayVaoO' => ['nullable', 'date'],
            'danhSachNguoiOCung.*.quanHeVoiNguoiKy' => ['nullable', 'string', 'max:100'],
            'danhSachNguoiOCung.*.ghiChu' => ['nullable', 'string', 'max:255'],
        ];
    }

    // Check trạng thái phòng, thông tin định danh/chỗ ở của khách và sức chứa tối đa
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->filled('maPhong')) {
                $phong = PhongTro::with(['hopDongHieuLuc', 'hopDongChoHieuLuc'])->find($this->input('maPhong'));
                if ($phong) {
                    if ($phong->trangThaiPhong === PhongTro::TRANG_THAI_DANG_SUA_CHUA) {
                        $validator->errors()->add('maPhong', 'Phòng này đang sửa chữa, không thể lập hợp đồng mới.');
                    } elseif ($phong->trangThaiPhong === PhongTro::TRANG_THAI_DANG_THUE) {
                        $validator->errors()->add('maPhong', 'Phòng này đang có người thuê, không thể lập hợp đồng mới.');
                    } elseif ($phong->trangThaiPhong === PhongTro::TRANG_THAI_SAP_THUE || $phong->hopDongChoHieuLuc) {
                        $validator->errors()->add('maPhong', 'Phòng này đã có hợp đồng đặt chỗ chờ hiệu lực.');
                    } elseif ($phong->trangThaiPhong === PhongTro::TRANG_THAI_SAP_TRA && $phong->hopDongHieuLuc) {
                        $hdCu = $phong->hopDongHieuLuc;
                        if (!$hdCu->ngayKetThuc) {
                            $validator->errors()->add('maPhong', 'Hợp đồng hiện tại của phòng sắp trả chưa xác định ngày kết thúc.');
                        } elseif ($this->filled('ngayBatDau')) {
                            $ngayMoi = Carbon::parse($this->input('ngayBatDau'))->startOfDay();
                            $ngayKetThucCu = Carbon::parse($hdCu->ngayKetThuc)->startOfDay();
                            if ($ngayMoi->lessThanOrEqualTo($ngayKetThucCu)) {
                                $validator->errors()->add(
                                    'ngayBatDau',
                                    'Phòng đang chờ trả vào ngày ' . $ngayKetThucCu->format('d/m/Y') . '. Ngày bắt đầu hợp đồng mới phải lớn hơn ngày này.'
                                );
                            }
                        }
                    }
                }
            }

            if ($this->filled('maKhach')) {
                $khach = KhachThue::find($this->input('maKhach'));
                if ($khach) {
                    if (!$khach->coDuThongTinKyHopDong()) {
                        $validator->errors()->add(
                            'maKhach',
                            "Khách {$khach->hoTen} chưa có đầy đủ Số điện thoại và CCCD. Vui lòng cập nhật bổ sung trước khi lập hợp đồng."
                        );
                    }
                    if ($khach->dangOPhong()) {
                        $validator->errors()->add(
                            'maKhach',
                            "Khách {$khach->hoTen} hiện đang ở một phòng khác (đại diện hoặc ở cùng), không thể đứng tên hợp đồng mới."
                        );
                    }
                }
            }

            $danhSachOCung = $this->input('danhSachNguoiOCung', []);
            if (is_array($danhSachOCung) && !empty($danhSachOCung)) {
                $phong = $this->filled('maPhong') ? PhongTro::find($this->input('maPhong')) : null;
                $maDaiDien = (int) $this->input('maKhach', 0);
                $daiDienVaoO = $this->has('daiDienVaoO') ? $this->boolean('daiDienVaoO') : true;

                if ($phong && $phong->trangThaiPhong === PhongTro::TRANG_THAI_SAP_TRA) {
                    $validator->errors()->add(
                        'danhSachNguoiOCung',
                        'Hợp đồng chờ hiệu lực chưa thể thêm người ở cùng ngay lúc lập; vui lòng bổ sung sau khi hợp đồng có hiệu lực.'
                    );
                }

                $daChon = [];
                foreach ($danhSachOCung as $chiSo => $dong) {
                    $maKhachOCung = isset($dong['maKhach']) ? (int) $dong['maKhach'] : 0;
                    if ($maKhachOCung <= 0) {
                        continue;
                    }

                    if ($maDaiDien > 0 && $maKhachOCung === $maDaiDien) {
                        $validator->errors()->add(
                            "danhSachNguoiOCung.{$chiSo}.maKhach",
                            'Người đại diện ký hợp đồng không cần chọn lặp lại trong danh sách người ở cùng.'
                        );
                        continue;
                    }

                    if (isset($daChon[$maKhachOCung])) {
                        $validator->errors()->add(
                            "danhSachNguoiOCung.{$chiSo}.maKhach",
                            'Một khách thuê bị chọn trùng nhiều lần trong danh sách người ở cùng.'
                        );
                        continue;
                    }
                    $daChon[$maKhachOCung] = true;

                    $khachOCung = KhachThue::find($maKhachOCung);
                    if ($khachOCung && $khachOCung->dangOPhong()) {
                        $validator->errors()->add(
                            "danhSachNguoiOCung.{$chiSo}.maKhach",
                            "Khách {$khachOCung->hoTen} hiện đang ở một phòng khác, không thể thêm làm người ở cùng."
                        );
                    }
                }

                if ($phong) {
                    $tongNguoiVaoO = ($daiDienVaoO ? 1 : 0) + count($daChon);
                    if ($tongNguoiVaoO > (int) $phong->soNguoiToiDa) {
                        $validator->errors()->add(
                            'danhSachNguoiOCung',
                            "Tổng số người vào ở ({$tongNguoiVaoO} người) vượt quá sức chứa tối đa của phòng {$phong->soPhong} ({$phong->soNguoiToiDa} người)."
                        );
                    }
                }
            }
        });
    }

    public function messages()
    {
        return [
            'maPhong.required' => 'Vui lòng chọn phòng trọ cho thuê.',
            'maPhong.exists' => 'Phòng trọ được chọn không hợp lệ hoặc đã ngừng hoạt động.',
            'maKhach.required' => 'Vui lòng chọn người đại diện ký hợp đồng.',
            'maKhach.exists' => 'Khách thuê được chọn không tồn tại hoặc đã ngừng hoạt động.',
            'ngayBatDau.required' => 'Vui lòng chọn ngày bắt đầu hợp đồng.',
            'ngayBatDau.date' => 'Ngày bắt đầu hợp đồng không đúng định dạng ngày tháng.',
            'ngayKetThuc.date' => 'Ngày kết thúc hợp đồng không đúng định dạng ngày tháng.',
            'ngayKetThuc.after_or_equal' => 'Ngày kết thúc phải diễn ra sau hoặc trùng với ngày bắt đầu hợp đồng.',
            'giaThueChot.required' => 'Vui lòng nhập giá thuê chốt mỗi tháng.',
            'giaThueChot.numeric' => 'Giá thuê chốt phải là số hợp lệ.',
            'giaThueChot.min' => 'Giá thuê chốt không được âm.',
            'tienDatCoc.required' => 'Vui lòng nhập số tiền đặt cọc giữ chân.',
            'tienDatCoc.numeric' => 'Tiền đặt cọc phải là số hợp lệ.',
            'tienDatCoc.min' => 'Tiền đặt cọc không được âm.',
            'ghiChu.max' => 'Ghi chú không được vượt quá 255 ký tự.',
            'danhSachNguoiOCung.*.maKhach.required' => 'Vui lòng chọn khách thuê ở cùng hợp lệ.',
            'danhSachNguoiOCung.*.maKhach.exists' => 'Khách thuê ở cùng không tồn tại hoặc đã ngừng hoạt động.',
            'danhSachNguoiOCung.*.ngayVaoO.date' => 'Ngày vào ở của người ở cùng không đúng định dạng.',
            'danhSachNguoiOCung.*.quanHeVoiNguoiKy.max' => 'Quan hệ với người đại diện không được vượt quá 100 ký tự.',
            'danhSachNguoiOCung.*.ghiChu.max' => 'Ghi chú người ở cùng không được vượt quá 255 ký tự.',
        ];
    }
}
