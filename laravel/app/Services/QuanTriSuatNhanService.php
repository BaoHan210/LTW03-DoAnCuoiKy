<?php

namespace App\Services;

use App\Models\SuatNhan;
use App\Models\VaiTro;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Exceptions\HttpResponseException;

class QuanTriSuatNhanService
{
    // 1. Kiem tra khung gio da qua
    private function daQua(SuatNhan $suat): bool
    {
        return Carbon::parse(
            $suat->ngay_nhan->format('Y-m-d')
            . ' ' . $suat->gio_bat_dau,
            'Asia/Ho_Chi_Minh'
        )->lessThanOrEqualTo(now('Asia/Ho_Chi_Minh'));
    }

    // 2. Xac dinh trang thai hien thi
    private function trangThaiHienThi(SuatNhan $suat): string
    {
        if ($this->daQua($suat)) {
            return 'da_qua';
        }

        if ($suat->trang_thai === 'dong') {
            return 'dong';
        }

        if ($suat->so_don_da_dat >= $suat->so_don_toi_da) {
            return 'da_day';
        }

        return 'mo';
    }

    // 3. Chuan hoa du lieu
    private function duLieu(SuatNhan $suat): array
    {
        $trangThai = $this->trangThaiHienThi($suat);

        return [
            'id' => $suat->id,

            'ngay_nhan' =>
                $suat->ngay_nhan->format('Y-m-d'),

            'gio_bat_dau' => $suat->gio_bat_dau,

            'gio_ket_thuc' => $suat->gio_ket_thuc,

            'so_don_toi_da' => $suat->so_don_toi_da,

            'so_don_da_dat' => $suat->so_don_da_dat,

            'so_cho_con_lai' => max(
                0,
                $suat->so_don_toi_da - $suat->so_don_da_dat
            ),

            'trang_thai' => $suat->trang_thai,

            'trang_thai_hien_thi' => $trangThai,

            'co_the_dat' => $trangThai === 'mo',

            'created_at' => $suat->created_at,

            'updated_at' => $suat->updated_at
        ];
    }

    // 4. Tim khung gio theo ID
    private function timSuat(
        int $id,
        bool $khoa = false
    ): SuatNhan
    {
        $query = SuatNhan::whereKey($id);

        if ($khoa) {
            $query->lockForUpdate();
        }

        $suat = $query->first();

        if (!$suat) {
            throw new HttpResponseException(
                response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy khung giờ.',
                    'errors' => (object) []
                ], 404)
            );
        }

        return $suat;
    }

    // 5. Dieu kien khung gio trong tuong lai
    private function apDungTuongLai($query)
    {
        $now = now('Asia/Ho_Chi_Minh');

        return $query->where(function ($q) use ($now) {
            $q->where(
                'ngay_nhan',
                '>',
                $now->toDateString()
            )->orWhere(function ($sub) use ($now) {
                $sub->where(
                    'ngay_nhan',
                    $now->toDateString()
                )->where(
                    'gio_bat_dau',
                    '>',
                    $now->format('H:i:s')
                );
            });
        });
    }

    // 6. Danh sach va bo loc
    public function danhSach(array $boLoc = []): array
    {
        $query = SuatNhan::query();

        if (!empty($boLoc['ngay_nhan'])) {
            $query->where(
                'ngay_nhan',
                $boLoc['ngay_nhan']
            );
        }

        $trangThai = $boLoc['trang_thai'] ?? '';

        if ($trangThai === 'mo') {
            $this->apDungTuongLai($query);

            $query->where('trang_thai', 'mo')
                ->whereColumn(
                    'so_don_da_dat',
                    '<',
                    'so_don_toi_da'
                );
        }

        if ($trangThai === 'da_day') {
            $this->apDungTuongLai($query);

            $query->where('trang_thai', 'mo')
                ->whereColumn(
                    'so_don_da_dat',
                    '>=',
                    'so_don_toi_da'
                );
        }

        if ($trangThai === 'dong') {
            $this->apDungTuongLai($query);

            $query->where('trang_thai', 'dong');
        }

        if ($trangThai === 'da_qua') {
            $now = now('Asia/Ho_Chi_Minh');

            $query->where(function ($q) use ($now) {
                $q->where(
                    'ngay_nhan',
                    '<',
                    $now->toDateString()
                )->orWhere(function ($sub) use ($now) {
                    $sub->where(
                        'ngay_nhan',
                        $now->toDateString()
                    )->where(
                        'gio_bat_dau',
                        '<=',
                        $now->format('H:i:s')
                    );
                });
            });
        }

        $moiTrang = max(
            1,
            min(100, (int) ($boLoc['moi_trang'] ?? 20))
        );

        return $query
            ->orderByDesc('ngay_nhan')
            ->orderBy('gio_bat_dau')
            ->paginate($moiTrang)
            ->through(fn ($suat) => $this->duLieu($suat))
            ->toArray();
    }

    // 7. Thong ke khung gio
    public function thongKe(): array
    {
        $ketQua = [
            'tong_khung_gio' => 0,
            'mo' => 0,
            'da_day' => 0,
            'dong' => 0,
            'da_qua' => 0
        ];

        foreach (SuatNhan::cursor() as $suat) {
            $ketQua['tong_khung_gio']++;

            $trangThai = $this->trangThaiHienThi($suat);

            $ketQua[$trangThai]++;
        }

        return $ketQua;
    }

    // 8. Chi tiet khung gio
    public function chiTiet(int $id): array
    {
        return $this->duLieu(
            $this->timSuat($id)
        );
    }

    // 9. Tuan tu hoa thao tac tao va sua
    private function khoaQuanTri(): void
    {
        VaiTro::where('ma_vai_tro', 'admin')
            ->lockForUpdate()
            ->firstOrFail();
    }

    // 10. Kiem tra thoi gian va trung lich
    private function kiemTraThoiGian(
        array $duLieu,
        ?int $id = null
    ): void
    {
        $batDau = Carbon::parse(
            $duLieu['ngay_nhan']
            . ' ' . $duLieu['gio_bat_dau'],
            'Asia/Ho_Chi_Minh'
        );

        $ketThuc = Carbon::parse(
            $duLieu['ngay_nhan']
            . ' ' . $duLieu['gio_ket_thuc'],
            'Asia/Ho_Chi_Minh'
        );

        if ($batDau->lessThanOrEqualTo(
            now('Asia/Ho_Chi_Minh')
        )) {
            throw ValidationException::withMessages([
                'ngay_nhan' => [
                    'Khung giờ nhận món phải ở tương lai.'
                ]
            ]);
        }

        if (
            $ketThuc->getTimestamp()
            - $batDau->getTimestamp() !== 900
        ) {
            throw ValidationException::withMessages([
                'gio_ket_thuc' => [
                    'Khung giờ phải kéo dài đúng 15 phút.'
                ]
            ]);
        }

        $query = SuatNhan::where(
            'ngay_nhan',
            $duLieu['ngay_nhan']
        )->where(
            'gio_bat_dau',
            '<',
            $duLieu['gio_ket_thuc']
        )->where(
            'gio_ket_thuc',
            '>',
            $duLieu['gio_bat_dau']
        );

        if ($id !== null) {
            $query->where('id', '<>', $id);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'gio_bat_dau' => [
                    'Khung giờ bị trùng hoặc chồng lấn.'
                ]
            ]);
        }
    }

    // 11. Tao khung gio
    public function them(array $duLieu): array
    {
        try {
            return DB::transaction(function () use ($duLieu) {
                $this->khoaQuanTri();

                $this->kiemTraThoiGian($duLieu);

                $suat = SuatNhan::create([
                    'ngay_nhan' => $duLieu['ngay_nhan'],

                    'gio_bat_dau' => $duLieu['gio_bat_dau'],

                    'gio_ket_thuc' => $duLieu['gio_ket_thuc'],

                    'so_don_toi_da' => $duLieu['so_don_toi_da'],

                    'so_don_da_dat' => 0,

                    'trang_thai' => $duLieu['trang_thai']
                ]);

                return $this->duLieu($suat->refresh());
            }, 3);

        } catch (UniqueConstraintViolationException $e) {
            throw ValidationException::withMessages([
                'gio_bat_dau' => [
                    'Khung giờ này đã tồn tại.'
                ]
            ]);
        }
    }


        // HT03 - Tao khung gio hang loat trong 7 ngay
        public function taoHangLoat(array $duLieu): array
        {
            $muiGio = 'Asia/Ho_Chi_Minh';

            // Chuyen gio thanh so phut trong ngay
            $doiPhut = function (string $gio): int {
                [$h, $m] = array_map(
                    'intval',
                    explode(':', $gio)
                );

                return $h * 60 + $m;
            };

            $phutBatDau = $doiPhut(
                $duLieu['gio_bat_dau']
            );

            $phutKetThuc = $doiPhut(
                $duLieu['gio_ket_thuc']
            );

            $thoiLuong = $phutKetThuc - $phutBatDau;

            if (
                $thoiLuong < 15
                || $thoiLuong % 15 !== 0
                || $phutBatDau % 15 !== 0
                || $phutKetThuc % 15 !== 0
            ) {
                throw ValidationException::withMessages([
                    'gio_ket_thuc' => [
                        'Khoảng giờ phải chia được thành các khung 15 phút và nằm đúng mốc 15 phút.'
                    ]
                ]);
            }

            $soNgay = 7;

            $soKhungMoiNgay = intdiv(
                $thoiLuong,
                15
            );

            $tongDuKien =
                $soNgay * $soKhungMoiNgay;

            try {
                return DB::transaction(function () use (
                    $duLieu,
                    $muiGio,
                    $soNgay,
                    $soKhungMoiNgay,
                    $tongDuKien
                ) {
                    // Dung chung co che khoa cua quan tri
                    $this->khoaQuanTri();

                    $ngayBatDau = now($muiGio)
                        ->addDay()
                        ->startOfDay();

                    $ngayKetThuc = $ngayBatDau
                        ->copy()
                        ->addDays($soNgay - 1);

                    $soDaTao = 0;
                    $soBoQua = 0;

                    $chiTiet = [];

                    for ($i = 0; $i < $soNgay; $i++) {
                        $ngay = $ngayBatDau
                            ->copy()
                            ->addDays($i)
                            ->toDateString();

                        $batDauNgay = Carbon::parse(
                            $ngay . ' '
                            . $duLieu['gio_bat_dau'],
                            $muiGio
                        );

                        $daTaoTrongNgay = 0;
                        $boQuaTrongNgay = 0;

                        for (
                            $j = 0;
                            $j < $soKhungMoiNgay;
                            $j++
                        ) {
                            $batDau = $batDauNgay
                                ->copy()
                                ->addMinutes($j * 15);

                            $ketThuc = $batDau
                                ->copy()
                                ->addMinutes(15);

                            $gioBatDau =
                                $batDau->format('H:i:s');

                            $gioKetThuc =
                                $ketThuc->format('H:i:s');

                            // Kiem tra khung gio trung hoac chong lan
                            $trung = SuatNhan::where(
                                'ngay_nhan',
                                $ngay
                            )->where(
                                'gio_bat_dau',
                                '<',
                                $gioKetThuc
                            )->where(
                                'gio_ket_thuc',
                                '>',
                                $gioBatDau
                            )->lockForUpdate()->first();

                            if ($trung) {
                                $soBoQua++;
                                $boQuaTrongNgay++;

                                continue;
                            }

                            SuatNhan::create([
                                'ngay_nhan' => $ngay,

                                'gio_bat_dau' =>
                                    $gioBatDau,

                                'gio_ket_thuc' =>
                                    $gioKetThuc,

                                'so_don_toi_da' =>
                                    (int) $duLieu[
                                        'so_don_toi_da'
                                    ],

                                'so_don_da_dat' => 0,

                                'trang_thai' =>
                                    $duLieu['trang_thai']
                            ]);

                            $soDaTao++;
                            $daTaoTrongNgay++;
                        }

                        $chiTiet[] = [
                            'ngay_nhan' => $ngay,

                            'so_da_tao' =>
                                $daTaoTrongNgay,

                            'so_bo_qua' =>
                                $boQuaTrongNgay
                        ];
                    }

                    return [
                        'tu_ngay' =>
                            $ngayBatDau->toDateString(),

                        'den_ngay' =>
                            $ngayKetThuc->toDateString(),

                        'so_ngay' => $soNgay,

                        'so_khung_moi_ngay' =>
                            $soKhungMoiNgay,

                        'tong_du_kien' =>
                            $tongDuKien,

                        'so_da_tao' => $soDaTao,

                        'so_bo_qua' => $soBoQua,

                        'chi_tiet' => $chiTiet
                    ];
                }, 3);

            } catch (UniqueConstraintViolationException $e) {
                throw ValidationException::withMessages([
                    'gio_bat_dau' => [
                        'Dữ liệu khung giờ vừa thay đổi. Vui lòng tải lại và thử lại.'
                    ]
                ]);
            }
        }

    // 12. Cap nhat khung gio
    public function capNhat(
        int $id,
        array $duLieu
    ): array
    {
        try {
            return DB::transaction(function () use (
                $id,
                $duLieu
            ) {
                $this->khoaQuanTri();

                $suat = $this->timSuat($id, true);

                if ($this->daQua($suat)) {
                    throw ValidationException::withMessages([
                        'ngay_nhan' => [
                            'Không được sửa khung giờ đã qua.'
                        ]
                    ]);
                }

                if (
                    (int) $duLieu['so_don_toi_da']
                    < $suat->so_don_da_dat
                ) {
                    throw ValidationException::withMessages([
                        'so_don_toi_da' => [
                            'Sức chứa không được nhỏ hơn số đơn đã đặt.'
                        ]
                    ]);
                }

                $doiThoiGian =
                    $suat->ngay_nhan->format('Y-m-d')
                        !== $duLieu['ngay_nhan']
                    || substr($suat->gio_bat_dau, 0, 5)
                        !== substr($duLieu['gio_bat_dau'], 0, 5)
                    || substr($suat->gio_ket_thuc, 0, 5)
                        !== substr($duLieu['gio_ket_thuc'], 0, 5);

                if (
                    $doiThoiGian
                    && $suat->donHang()->exists()
                ) {
                    throw ValidationException::withMessages([
                        'ngay_nhan' => [
                            'Không được đổi thời gian của khung giờ đã có đơn hàng.'
                        ]
                    ]);
                }

                $this->kiemTraThoiGian($duLieu, $id);

                $suat->ngay_nhan = $duLieu['ngay_nhan'];

                $suat->gio_bat_dau = $duLieu['gio_bat_dau'];

                $suat->gio_ket_thuc = $duLieu['gio_ket_thuc'];

                $suat->so_don_toi_da = $duLieu['so_don_toi_da'];

                $suat->trang_thai = $duLieu['trang_thai'];

                $suat->save();

                return $this->duLieu($suat->refresh());

            }, 3);

        } catch (UniqueConstraintViolationException $e) {
            throw ValidationException::withMessages([
                'gio_bat_dau' => [
                    'Khung giờ này đã tồn tại.'
                ]
            ]);
        }
    }

    // 13. Mo hoac dong khung gio
    public function capNhatTrangThai(
        int $id,
        string $trangThai
    ): array
    {
        return DB::transaction(function () use (
            $id,
            $trangThai
        ) {
            $suat = $this->timSuat($id, true);

            if ($this->daQua($suat)) {
                throw ValidationException::withMessages([
                    'trang_thai' => [
                        'Không được đổi trạng thái khung giờ đã qua.'
                    ]
                ]);
            }

            $suat->trang_thai = $trangThai;

            $suat->save();

            return $this->duLieu($suat->refresh());

        }, 3);
    }
}