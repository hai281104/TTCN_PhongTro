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
        if (!$this->filled('maHopDong') && $this->route('maHopDong')) {
            $duLieuGop['maHopDong'] = (int) $this->route('maHopDong');
        }
        if ($this->has('soCCCD') && trim((string) $this->input('soCCCD')) === '') {
            $duLieuGop['soCCCD'] = null;
        }
        if ($this->has('soDienThoai') && trim((string) $this->input('soDienThoai')) === '') {
            $duLieuGop['soDienThoai'] = null;
        }
        if ($this->has('maKhach') && trim((string) $this->input('maKhach')) === '') {
            $duLieuGop['maKhach'] = null;
        }
        if ($this->has('danhSachNguoiOCung') && is_array($this->input('danhSachNguoiOCung'))) {
            $daLoc = [];
            foreach ($this->input('danhSachNguoiOCung') as $dong) {
                if (is_array($dong) && isset($dong['maKhach']) && trim((string) $dong['maKhach']) !== '') {
                    $daLoc[] = $dong;
                }
            }
            $duLieuGop['danhSachNguoiOCung'] = $daLoc;
        }
        if (!empty($duLieuGop)) {
            $this->merge($duLieuGop);
        }
    }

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
                'required_without_all:hoTen,danhSachNguoiOCung',
                'nullable',
                'integer',
                Rule::exists('KhachThue', 'maKhach')->where('dangHoatDong', 1),
            ],
            'danhSachNguoiOCung' => ['nullable', 'array'],
            'danhSachNguoiOCung.*.maKhach' => [
                'required',
                'integer',
                Rule::exists('KhachThue', 'maKhach')->where('dangHoatDong', 1),
            ],
            'danhSachNguoiOCung.*.ngayVaoO' => ['nullable', 'date'],
            'danhSachNguoiOCung.*.quanHeVoiNguoiKy' => ['nullable', 'string', 'max:100'],
            'danhSachNguoiOCung.*.ghiChu' => ['nullable', 'string', 'max:255'],
            'hoTen' => [
                'nullable',
                'string',
                'max:100',
            ],
            'ngaySinh' => [
                'nullable',
                'date',
                'before:today',
            ],
            'gioiTinh' => [
                'nullable',
                'in:NAM,NU,KHAC',
            ],
            'soDienThoai' => [
                'nullable',
                'string',
                'max:15',
            ],
            'soCCCD' => [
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

    // Gom chung cả trường hợp thêm lẻ (maKhach) và thêm nhiều người (danhSachNguoiOCung) về 1 mảng
    public function layDanhSachThemChuanHoa()
    {
        $ketQua = [];
        $daCoMaKhach = [];

        $mangGui = $this->input('danhSachNguoiOCung', []);
        if (is_array($mangGui)) {
            foreach ($mangGui as $dong) {
                if (!is_array($dong) || empty($dong['maKhach'])) {
                    continue;
                }
                $maKhach = (int) $dong['maKhach'];
                if (isset($daCoMaKhach[$maKhach])) {
                    continue;
                }
                $daCoMaKhach[$maKhach] = true;
                $ketQua[] = [
                    'maKhach' => $maKhach,
                    'ngayVaoO' => !empty($dong['ngayVaoO']) ? $dong['ngayVaoO'] : ($this->input('ngayVaoO') ?: now()->toDateString()),
                    'quanHeVoiNguoiKy' => isset($dong['quanHeVoiNguoiKy']) ? trim((string) $dong['quanHeVoiNguoiKy']) : '',
                    'ghiChu' => isset($dong['ghiChu']) ? trim((string) $dong['ghiChu']) : '',
                ];
            }
        }

        if ($this->filled('maKhach')) {
            $maKhachDon = (int) $this->input('maKhach');
            if (!isset($daCoMaKhach[$maKhachDon])) {
                $daCoMaKhach[$maKhachDon] = true;
                $ketQua[] = [
                    'maKhach' => $maKhachDon,
                    'ngayVaoO' => $this->input('ngayVaoO') ?: now()->toDateString(),
                    'quanHeVoiNguoiKy' => trim((string) $this->input('quanHeVoiNguoiKy', '')),
                    'ghiChu' => trim((string) $this->input('ghiChu', '')),
                ];
            }
        }

        return $ketQua;
    }

    // Check sức chứa phòng và tránh trùng người đang ở phòng khác (người ở cùng không bắt buộc CCCD/SĐT)
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $hopDong = HopDong::with('phongTro')->find($this->input('maHopDong'));
            if (!$hopDong) {
                return;
            }

            // Bắt lỗi nếu cùng 1 khách bị chọn lặp trong danh sách gửi lên
            $mangGui = $this->input('danhSachNguoiOCung', []);
            if (is_array($mangGui) && count($mangGui) > 1) {
                $demMa = [];
                foreach ($mangGui as $chiSo => $dong) {
                    $ma = isset($dong['maKhach']) ? (int) $dong['maKhach'] : 0;
                    if ($ma > 0) {
                        if (isset($demMa[$ma])) {
                            $validator->errors()->add(
                                "danhSachNguoiOCung.{$chiSo}.maKhach",
                                'Danh sách thêm có khách thuê bị chọn trùng lặp.'
                            );
                        }
                        $demMa[$ma] = true;
                    }
                }
            }

            $danhSachThem = $this->layDanhSachThemChuanHoa();
            $soNguoiThem = !empty($danhSachThem) ? count($danhSachThem) : ($this->filled('hoTen') ? 1 : 0);

            if ($soNguoiThem === 0) {
                $validator->errors()->add('maKhach', 'Vui lòng chọn ít nhất một khách thuê để thêm vào phòng.');
                return;
            }

            foreach ($danhSachThem as $muc) {
                $khach = KhachThue::find($muc['maKhach']);
                if (!$khach) {
                    continue;
                }

                $laDaiDienHopDong = (int) $khach->maKhach === (int) $hopDong->maKhach;
                if ($laDaiDienHopDong && !$khach->coDuThongTinKyHopDong()) {
                    $validator->errors()->add('maKhach', "Người đại diện {$khach->hoTen} phải có đầy đủ Số điện thoại và Số CCCD.");
                }

                if ($khach->dangOPhong()) {
                    $validator->errors()->add('maKhach', "Khách {$khach->hoTen} hiện đang ở một phòng khác, không thể thêm làm người ở cùng.");
                }
            }

            $soNguoiHienTai = $hopDong->layTongSoNguoiHienTai();
            $sucChua = optional($hopDong->phongTro)->soNguoiToiDa ?? 1;
            $soPhong = optional($hopDong->phongTro)->soPhong;
            $choConTrong = max(0, $sucChua - $soNguoiHienTai);

            if ($choConTrong <= 0) {
                $validator->errors()->add('maHopDong', "Phòng {$soPhong} đã đủ sức chứa tối đa ({$sucChua} người).");
            } elseif ($soNguoiThem > $choConTrong) {
                $validator->errors()->add(
                    'danhSachNguoiOCung',
                    "Phòng {$soPhong} chỉ còn trống {$choConTrong} chỗ (hiện tại {$soNguoiHienTai}/{$sucChua} người), không thể thêm {$soNguoiThem} người cùng lúc."
                );
            }
        });
    }

    public function messages()
    {
        return [
            'maHopDong.required' => 'Vui lòng chọn hợp đồng / phòng đang thuê.',
            'maHopDong.exists' => 'Hợp đồng được chọn không tồn tại hoặc đã thanh lý.',
            'maKhach.required_without_all' => 'Vui lòng chọn khách thuê để thêm vào phòng.',
            'maKhach.exists' => 'Khách thuê được chọn không tồn tại hoặc đã ngừng hoạt động.',
            'danhSachNguoiOCung.*.maKhach.required' => 'Vui lòng chọn khách thuê hợp lệ trong danh sách thêm.',
            'danhSachNguoiOCung.*.maKhach.exists' => 'Một khách thuê trong danh sách không tồn tại hoặc đã ngừng hoạt động.',
            'danhSachNguoiOCung.*.ngayVaoO.date' => 'Ngày vào ở trong danh sách thêm không đúng định dạng.',
            'danhSachNguoiOCung.*.quanHeVoiNguoiKy.max' => 'Quan hệ với người đại diện không được vượt quá 100 ký tự.',
            'danhSachNguoiOCung.*.ghiChu.max' => 'Ghi chú không được vượt quá 255 ký tự.',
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
