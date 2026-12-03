<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Exceptions\HttpResponseException;

class GioHangService
{
    public function __construct(
        protected ThucDonService $thucDonService
    ) {}

    // Lấy giỏ hàng từ Session
    public function layGioHang(Request $request): array
    {
        return $request->session()->get('gio_hang', []);
    }

    // Lưu giỏ hàng vào Session
    private function luuGioHang(
        Request $request,
        array $gioHang
    ): void
    {
        $request->session()->put('gio_hang', $gioHang);
    }

    // Kiểm tra tùy chọn và tính tiền từ CSDL
    public function tinhDong(array $dong): array
    {
        $mon = $this->thucDonService->chiTiet(
            (int) $dong['mon_id']
        );

        if (!$mon) {
            throw ValidationException::withMessages([
                'mon_id' => [
                    'Món không tồn tại hoặc đã ngừng kinh doanh.'
                ]
            ]);
        }

        $soLuong = (int) $dong['so_luong'];

        if ($soLuong < 1 || $soLuong > 20) {
            throw ValidationException::withMessages([
                'so_luong' => [
                    'Số lượng phải từ 1 đến 20.'
                ]
            ]);
        }

        $ids = array_map(
            'intval',
            $dong['tuy_chon'] ?? []
        );

        if (count($ids) !== count(array_unique($ids))) {
            throw ValidationException::withMessages([
                'tuy_chon' => [
                    'Không được chọn trùng tùy chọn.'
                ]
            ]);
        }

        $tuyChonDaChon = [];
        $giaTuyChon = 0;

        foreach ($mon['nhom_tuy_chon'] as $nhom) {

            $luaChon = array_filter(
                $nhom['lua_chon'],
                fn ($chon) => in_array(
                    (int) $chon['id'],
                    $ids,
                    true
                )
            );

            $soDaChon = count($luaChon);

            $toiThieu = max(
                (int) $nhom['so_luong_toi_thieu'],
                $nhom['bat_buoc'] ? 1 : 0
            );

            $toiDa = (int) $nhom['so_luong_toi_da'];

            if ($soDaChon < $toiThieu) {
                throw ValidationException::withMessages([
                    'tuy_chon' => [
                        'Nhóm ' . $nhom['ten']
                        . ' phải chọn ít nhất '
                        . $toiThieu . ' lựa chọn.'
                    ]
                ]);
            }

            if ($soDaChon > $toiDa) {
                throw ValidationException::withMessages([
                    'tuy_chon' => [
                        'Nhóm ' . $nhom['ten']
                        . ' chỉ được chọn tối đa '
                        . $toiDa . ' lựa chọn.'
                    ]
                ]);
            }

            foreach ($luaChon as $chon) {
                $tuyChonDaChon[] = [
                    'id' => $chon['id'],
                    'ten' => $chon['ten'],
                    'gia_cong_them' =>
                        (int) $chon['gia_cong_them']
                ];

                $giaTuyChon +=
                    (int) $chon['gia_cong_them'];
            }
        }

        // Không cho chọn tùy chọn của món khác
        if (count($tuyChonDaChon) !== count($ids)) {
            throw ValidationException::withMessages([
                'tuy_chon' => [
                    'Có tùy chọn không hợp lệ đối với món này.'
                ]
            ]);
        }

        // Giá chính thức lấy từ CSDL
        $giaMon = (int) $mon['gia'];

        $donGia = $giaMon + $giaTuyChon;

        $thanhTien = $donGia * $soLuong;

        return [
            'id' => $dong['id'],
            'mon_id' => $mon['id'],
            'ma_mon' => $mon['ma_mon'],
            'ten' => $mon['ten'],
            'hinh_anh' => $mon['hinh_anh'],
            'gia' => $giaMon,
            'gia_tuy_chon' => $giaTuyChon,
            'don_gia' => $donGia,
            'so_luong' => $soLuong,
            'tuy_chon' => $tuyChonDaChon,
            'ghi_chu' => $dong['ghi_chu'] ?? '',
            'thanh_tien' => $thanhTien,
            'hop_le' => true
        ];
    }

    // Hiển thị giỏ hàng và tính lại tổng tiền
    public function xem(Request $request): array
    {
        $gioHang = $this->layGioHang($request);

        $danhSach = [];
        $tongTien = 0;
        $tongSoLuong = 0;
        $hopLe = true;

        foreach ($gioHang as $dong) {
            try {
                $chiTiet = $this->tinhDong($dong);

                $danhSach[] = $chiTiet;

                $tongTien += $chiTiet['thanh_tien'];
                $tongSoLuong += $chiTiet['so_luong'];

            } catch (ValidationException $e) {
                $hopLe = false;

                $danhSach[] = [
                    'id' => $dong['id'],
                    'mon_id' => $dong['mon_id'],
                    'ten' => 'Món #' . $dong['mon_id'],
                    'so_luong' => $dong['so_luong'],
                    'hop_le' => false,
                    'thanh_tien' => null,
                    'errors' => $e->errors()
                ];
            }
        }

        return [
            'items' => $danhSach,
            'tong_so_luong' => $tongSoLuong,
            'tong_tien' => $tongTien,
            'hop_le' => $hopLe
        ];
    }

    // Thêm món vào giỏ hàng
    public function them(
        Request $request,
        array $duLieu
    ): array
    {
        $gioHang = $this->layGioHang($request);

        if (count($gioHang) >= 50) {
            throw ValidationException::withMessages([
                'gio_hang' => [
                    'Giỏ hàng chỉ chứa tối đa 50 dòng món.'
                ]
            ]);
        }

        $id = (string) Str::uuid();

        $dong = [
            'id' => $id,
            'mon_id' => (int) $duLieu['mon_id'],
            'so_luong' => (int) $duLieu['so_luong'],
            'tuy_chon' => $duLieu['tuy_chon'] ?? [],
            'ghi_chu' => $duLieu['ghi_chu'] ?? ''
        ];

        // Kiểm tra hợp lệ trước khi lưu
        $this->tinhDong($dong);

        $gioHang[$id] = $dong;

        $this->luuGioHang($request, $gioHang);

        return $this->xem($request);
    }

    // Cập nhật món trong giỏ
    public function capNhat(
        Request $request,
        string $id,
        array $duLieu
    ): array
    {
        $gioHang = $this->layGioHang($request);

        $this->kiemTraTonTai($gioHang, $id);

        $dong = $gioHang[$id];

        $dong['so_luong'] =
            (int) $duLieu['so_luong'];

        if (array_key_exists('tuy_chon', $duLieu)) {
            $dong['tuy_chon'] = $duLieu['tuy_chon'];
        }

        if (array_key_exists('ghi_chu', $duLieu)) {
            $dong['ghi_chu'] = $duLieu['ghi_chu'] ?? '';
        }

        $this->tinhDong($dong);

        $gioHang[$id] = $dong;

        $this->luuGioHang($request, $gioHang);

        return $this->xem($request);
    }

    // Xóa món khỏi giỏ hàng
    public function xoa(
        Request $request,
        string $id
    ): array
    {
        $gioHang = $this->layGioHang($request);

        $this->kiemTraTonTai($gioHang, $id);

        unset($gioHang[$id]);

        $this->luuGioHang($request, $gioHang);

        return $this->xem($request);
    }

    // Kiểm tra dòng món có thuộc giỏ hiện tại không
    private function kiemTraTonTai(
        array $gioHang,
        string $id
    ): void
    {
        if (!isset($gioHang[$id])) {
            throw new HttpResponseException(
                response()->json([
                    'success' => false,
                    'message' =>
                        'Không tìm thấy món trong giỏ hàng.',
                    'errors' => (object) []
                ], 404)
            );
        }
    }
}