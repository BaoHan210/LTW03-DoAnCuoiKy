<?php

namespace App\Services;

use App\Models\Mon;
use App\Models\DanhMuc;
use App\Models\NguoiDung;
use App\Models\DonHang;
use App\Models\ThanhToan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class QuanTriThongKeService
{
    // 1. Mui gio thong ke
    private const MUI_GIO = 'Asia/Ho_Chi_Minh';

    // 2. Chuyen khoang ngay Viet Nam sang UTC
    private function khoangThoiGian(
        string $tuNgay,
        string $denNgay
    ): array {
        return [
            Carbon::parse($tuNgay, self::MUI_GIO)
                ->startOfDay()
                ->utc()
                ->format('Y-m-d H:i:s'),

            Carbon::parse($denNgay, self::MUI_GIO)
                ->startOfDay()
                ->addDay()
                ->utc()
                ->format('Y-m-d H:i:s')
        ];
    }

    // 3. Tong quan Dashboard
    public function dashboard(): array
    {
        $trangThai = DonHang::selectRaw(
            'trang_thai, COUNT(*) as so_luong'
        )
            ->groupBy('trang_thai')
            ->pluck('so_luong', 'trang_thai');

        $moi = (int) ($trangThai['moi'] ?? 0);

        $dangLam = (int) ($trangThai['dang_lam'] ?? 0);

        $sanSang = (int) ($trangThai['san_sang'] ?? 0);

        $daNhan = (int) ($trangThai['da_nhan'] ?? 0);

        $daHuy = (int) ($trangThai['da_huy'] ?? 0);

        $doanhThu = (int) ThanhToan::where(
            'trang_thai',
            'thanh_cong'
        )->sum('so_tien');

        // Thong ke trong ngay
        $homNay = now(self::MUI_GIO)->toDateString();

        [$tu, $den] = $this->khoangThoiGian(
            $homNay,
            $homNay
        );

        $donHomNay = DonHang::where(
            'created_at',
            '>=',
            $tu
        )->where(
            'created_at',
            '<',
            $den
        )->count();

        $doanhThuHomNay = (int) ThanhToan::where(
            'trang_thai',
            'thanh_cong'
        )->where(
            'thoi_gian_thanh_toan',
            '>=',
            $tu
        )->where(
            'thoi_gian_thanh_toan',
            '<',
            $den
        )->sum('so_tien');

        // So luong tai khoan theo vai tro
        $vaiTro = DB::table('nguoi_dung as nd')
            ->join(
                'vai_tro as vt',
                'nd.vai_tro_id',
                '=',
                'vt.id'
            )
            ->selectRaw(
                'vt.ma_vai_tro, COUNT(*) as so_luong'
            )
            ->groupBy('vt.ma_vai_tro')
            ->pluck('so_luong', 'ma_vai_tro');

        // Don hang gan day
        $donGanDay = DonHang::query()
            ->with([
                'nguoiDung:id,ho_ten',
                'suatNhan'
            ])
            ->orderByDesc('id')
            ->limit(5)
            ->get()
            ->map(function ($don) {
                return [
                    'id' => $don->id,

                    'ma_don' => $don->ma_don,

                    'khach_hang' =>
                        $don->nguoiDung?->ho_ten,

                    'tong_tien' =>
                        (int) $don->tong_tien,

                    'trang_thai' =>
                        $don->trang_thai,

                    'trang_thai_thanh_toan' =>
                        $don->trang_thai_thanh_toan,

                    'ngay_dat' =>
                        $don->created_at
                            ?->toIso8601String(),

                    'suat_nhan' => $don->suatNhan
                        ? [
                            'ngay_nhan' =>
                                $don->suatNhan
                                    ->ngay_nhan
                                    ->format('Y-m-d'),

                            'gio_bat_dau' =>
                                $don->suatNhan
                                    ->gio_bat_dau,

                            'gio_ket_thuc' =>
                                $don->suatNhan
                                    ->gio_ket_thuc
                        ]
                        : null
                ];
            })
            ->values()
            ->all();

        return [
            'tong_don_hang' =>
                (int) $trangThai->sum(),

            'don_moi' => $moi,

            'don_dang_xu_ly' =>
                $moi + $dangLam + $sanSang,

            'don_hoan_thanh' => $daNhan,

            'don_da_huy' => $daHuy,

            'tong_doanh_thu' => $doanhThu,

            'don_hom_nay' => $donHomNay,

            'doanh_thu_hom_nay' =>
                $doanhThuHomNay,

            'tong_mon_an' => Mon::count(),

            'mon_dang_ban' => Mon::where(
                'tinh_trang',
                'dang_kinh_doanh'
            )->count(),

            'mon_tam_het' => Mon::where(
                'tinh_trang',
                'tam_het'
            )->count(),

            'tong_danh_muc' => DanhMuc::count(),

            'tong_tai_khoan' => NguoiDung::count(),

            'tai_khoan_theo_vai_tro' => [
                'admin' =>
                    (int) ($vaiTro['admin'] ?? 0),

                'customer' =>
                    (int) ($vaiTro['customer'] ?? 0),

                'kitchen' =>
                    (int) ($vaiTro['kitchen'] ?? 0)
            ],

            'trang_thai_don_hang' => [
                'moi' => $moi,
                'dang_lam' => $dangLam,
                'san_sang' => $sanSang,
                'da_nhan' => $daNhan,
                'da_huy' => $daHuy
            ],

            'don_hang_gan_day' => $donGanDay,

            'thoi_gian_cap_nhat' =>
                now(self::MUI_GIO)
                    ->toIso8601String()
        ];
    }

    // 4. Bao cao theo khoang thoi gian
    public function baoCao(
        string $tuNgay,
        string $denNgay
    ): array {
        [$tu, $den] = $this->khoangThoiGian(
            $tuNgay,
            $denNgay
        );

        // Don hang duoc tao trong ky
        $donHang = DonHang::query()
            ->where('created_at', '>=', $tu)
            ->where('created_at', '<', $den);

        // Giao dich thanh cong trong ky
        $thanhToan = ThanhToan::query()
            ->where('thanh_toan.trang_thai', 'thanh_cong')
            ->where(
                'thanh_toan.thoi_gian_thanh_toan',
                '>=',
                $tu
            )
            ->where(
                'thanh_toan.thoi_gian_thanh_toan',
                '<',
                $den
            );

        // 5. Thong ke tong quan
        $tongDon = (clone $donHang)->count();

        $donHoanThanh = (clone $donHang)
            ->where('trang_thai', 'da_nhan')
            ->count();

        $donDaHuy = (clone $donHang)
            ->where('trang_thai', 'da_huy')
            ->count();

        $tongDoanhThu = (int) (clone $thanhToan)
            ->sum('so_tien');

        $giaTriDonHoanThanh = (int) (clone $donHang)
            ->where('trang_thai', 'da_nhan')
            ->sum('tong_tien');

        $giaTriTrungBinh = $donHoanThanh > 0
            ? (int) round(
                $giaTriDonHoanThanh / $donHoanThanh
            )
            : 0;

        // 6. Doanh thu theo ngay
        $doanhThuTheoNgay = (clone $thanhToan)
            ->selectRaw(
                "DATE(CONVERT_TZ(
                    thoi_gian_thanh_toan,
                    '+00:00',
                    '+07:00'
                )) as ngay,
                COUNT(*) as so_giao_dich,
                SUM(so_tien) as doanh_thu"
            )
            ->groupBy('ngay')
            ->orderBy('ngay')
            ->get()
            ->keyBy('ngay');

        // Bo sung ngay khong co doanh thu
        $danhSachNgay = [];

        $ngay = Carbon::parse(
            $tuNgay,
            self::MUI_GIO
        );

        $ngayCuoi = Carbon::parse(
            $denNgay,
            self::MUI_GIO
        );

        while ($ngay->lte($ngayCuoi)) {
            $key = $ngay->toDateString();

            $duLieu = $doanhThuTheoNgay->get($key);

            $danhSachNgay[] = [
                'ngay' => $key,

                'so_giao_dich' =>
                    (int) ($duLieu?->so_giao_dich ?? 0),

                'doanh_thu' =>
                    (int) ($duLieu?->doanh_thu ?? 0)
            ];

            $ngay->addDay();
        }

        // 7. Thong ke trang thai don hang
        $trangThaiDB = (clone $donHang)
            ->selectRaw(
                'trang_thai, COUNT(*) as so_luong'
            )
            ->groupBy('trang_thai')
            ->pluck('so_luong', 'trang_thai');

        $trangThaiDon = [];

        foreach ([
            'moi',
            'dang_lam',
            'san_sang',
            'da_nhan',
            'da_huy'
        ] as $ma) {
            $soLuong = (int) (
                $trangThaiDB[$ma] ?? 0
            );

            $trangThaiDon[] = [
                'trang_thai' => $ma,

                'so_luong' => $soLuong,

                'ty_le' => $tongDon > 0
                    ? round($soLuong * 100 / $tongDon, 2)
                    : 0
            ];
        }

        // 8. Phuong thuc thanh toan
        $phuongThucDB = (clone $thanhToan)
            ->selectRaw(
                'cong_thanh_toan,
                COUNT(*) as so_luong,
                SUM(so_tien) as tong_tien'
            )
            ->groupBy('cong_thanh_toan')
            ->get()
            ->keyBy('cong_thanh_toan');

        $tongGiaoDich = (clone $thanhToan)->count();

        $phuongThuc = [];

        foreach (['tien_mat', 'momo'] as $ma) {
            $item = $phuongThucDB->get($ma);

            $soLuong = (int) (
                $item?->so_luong ?? 0
            );

            $phuongThuc[] = [
                'cong_thanh_toan' => $ma,

                'so_luong' => $soLuong,

                'tong_tien' =>
                    (int) ($item?->tong_tien ?? 0),

                'ty_le' => $tongGiaoDich > 0
                    ? round(
                        $soLuong * 100 / $tongGiaoDich,
                        2
                    )
                    : 0
            ];
        }

        // 9. Hinh thuc nhan mon
        $hinhThucDB = (clone $donHang)
            ->selectRaw(
                'hinh_thuc_nhan, COUNT(*) as so_luong'
            )
            ->groupBy('hinh_thuc_nhan')
            ->pluck('so_luong', 'hinh_thuc_nhan');

        $hinhThuc = [];

        foreach (['tai_quay', 'giao_tan_noi'] as $ma) {
            $soLuong = (int) (
                $hinhThucDB[$ma] ?? 0
            );

            $hinhThuc[] = [
                'hinh_thuc_nhan' => $ma,

                'so_luong' => $soLuong,

                'ty_le' => $tongDon > 0
                    ? round($soLuong * 100 / $tongDon, 2)
                    : 0
            ];
        }

        // 10. Top 10 mon an ban chay
        $monBanChay = DB::table('chi_tiet_don as ct')
            ->join(
                'don_hang as dh',
                'ct.don_hang_id',
                '=',
                'dh.id'
            )
            ->where('dh.trang_thai', 'da_nhan')
            ->where('dh.created_at', '>=', $tu)
            ->where('dh.created_at', '<', $den)
            ->selectRaw(
                'ct.mon_id,
                ct.ten_mon,
                SUM(ct.so_luong) as so_luong,
                SUM(ct.thanh_tien) as tong_tien'
            )
            ->groupBy('ct.mon_id', 'ct.ten_mon')
            ->orderByDesc('so_luong')
            ->orderByDesc('tong_tien')
            ->orderBy('ct.mon_id')
            ->orderBy('ct.ten_mon')
            ->limit(10)
            ->get()
            ->values()
            ->map(fn ($item, $index) => [
                'thu_hang' => $index + 1,

                'mon_id' => $item->mon_id,

                'ten_mon' => $item->ten_mon,

                'so_luong' => (int) $item->so_luong,

                'tong_tien' => (int) $item->tong_tien
            ])
            ->all();

        // 11. Doanh thu theo khung gio nhan mon
        $doanhThuTheoKhungGio = (clone $thanhToan)
            ->join(
                'don_hang as dh',
                'thanh_toan.don_hang_id',
                '=',
                'dh.id'
            )
            ->join(
                'suat_nhan as sn',
                'dh.suat_nhan_id',
                '=',
                'sn.id'
            )
            ->selectRaw(
                'sn.gio_bat_dau,
                 sn.gio_ket_thuc,
                 COUNT(*) as so_giao_dich,
                 SUM(thanh_toan.so_tien) as doanh_thu'
            )
            ->groupBy(
                'sn.gio_bat_dau',
                'sn.gio_ket_thuc'
            )
            ->orderBy('sn.gio_bat_dau')
            ->orderBy('sn.gio_ket_thuc')
            ->get()
            ->map(fn ($item) => [
                'gio_bat_dau' =>
                    substr((string) $item->gio_bat_dau, 0, 5),

                'gio_ket_thuc' =>
                    substr((string) $item->gio_ket_thuc, 0, 5),

                'so_giao_dich' =>
                    (int) $item->so_giao_dich,

                'doanh_thu' =>
                    (int) $item->doanh_thu
            ])
            ->values();

        // 12. Khung gio co doanh thu cao nhat
        $khungGioCaoDiem = $doanhThuTheoKhungGio
            ->sortByDesc('doanh_thu')
            ->first();

        // 13. Thoi diem san sang dau tien cua moi don
        $lichSuSanSang = DB::table('lich_su_trang_thai')
            ->where('trang_thai_moi', 'san_sang')
            ->selectRaw(
                'don_hang_id,
                 MIN(created_at) as san_sang_luc'
            )
            ->groupBy('don_hang_id');

        // 14. Tap don hang co thoi gian cho hop le
        $duLieuCho = DB::table('don_hang as dh')
            ->joinSub(
                $lichSuSanSang,
                'ls',
                function ($join) {
                    $join->on(
                        'ls.don_hang_id',
                        '=',
                        'dh.id'
                    );
                }
            )
            ->where('dh.created_at', '>=', $tu)
            ->where('dh.created_at', '<', $den)
            ->where('dh.trang_thai', '<>', 'da_huy')
            ->whereColumn(
                'ls.san_sang_luc',
                '>=',
                'dh.created_at'
            );

        // 15. Thoi gian cho trung binh toan ky
        $tongHopCho = (clone $duLieuCho)
            ->selectRaw(
                'COUNT(*) as so_don,
                 SUM(TIMESTAMPDIFF(
                     SECOND,
                     dh.created_at,
                     ls.san_sang_luc
                 )) as tong_giay'
            )
            ->first();

        $soDonTinhThoiGianCho =
            (int) ($tongHopCho->so_don ?? 0);

        $tongThoiGianCho =
            (int) ($tongHopCho->tong_giay ?? 0);

        $thoiGianChoTrungBinh =
            $soDonTinhThoiGianCho > 0
                ? round(
                    $tongThoiGianCho
                    / $soDonTinhThoiGianCho
                    / 60,
                    2
                )
                : null;

        // 16. Thoi gian cho trung binh theo ngay dat
        $thoiGianChoDB = (clone $duLieuCho)
            ->selectRaw(
                "DATE(CONVERT_TZ(
                    dh.created_at,
                    '+00:00',
                    '+07:00'
                )) as ngay,
                COUNT(*) as so_don,
                AVG(TIMESTAMPDIFF(
                    SECOND,
                    dh.created_at,
                    ls.san_sang_luc
                )) as trung_binh_giay"
            )
            ->groupBy('ngay')
            ->orderBy('ngay')
            ->get()
            ->keyBy('ngay');

        $thoiGianChoTheoNgay = [];

        foreach ($danhSachNgay as $itemNgay) {
            $key = $itemNgay['ngay'];

            $item = $thoiGianChoDB->get($key);

            $thoiGianChoTheoNgay[] = [
                'ngay' => $key,

                'so_don' =>
                    (int) ($item?->so_don ?? 0),

                'trung_binh_phut' => $item
                    ? round(
                        (float) $item->trung_binh_giay / 60,
                        2
                    )
                    : null
            ];
        }

        // 17. Tra ve bao cao
        return [
            'tu_ngay' => $tuNgay,

            'den_ngay' => $denNgay,

            'mui_gio' => self::MUI_GIO,

            'tong_quan' => [
                'tong_doanh_thu' => $tongDoanhThu,

                'tong_don_hang' => $tongDon,

                'don_hoan_thanh' => $donHoanThanh,

                'don_da_huy' => $donDaHuy,

                'gia_tri_don_trung_binh' =>
                    $giaTriTrungBinh,

                'tong_giao_dich_thanh_cong' =>
                    $tongGiaoDich
            ],

            'doanh_thu_theo_ngay' =>
                $danhSachNgay,

            'trang_thai_don_hang' =>
                $trangThaiDon,

            'phuong_thuc_thanh_toan' =>
                $phuongThuc,

            'hinh_thuc_nhan_mon' =>
                $hinhThuc,

            'mon_ban_chay' =>
                $monBanChay,

            'doanh_thu_theo_khung_gio' =>
                $doanhThuTheoKhungGio->all(),

            'khung_gio_cao_diem' =>
                $khungGioCaoDiem,

            'thoi_gian_cho' => [
                'so_don' => $soDonTinhThoiGianCho,

                'tong_giay' => $tongThoiGianCho,

                'trung_binh_phut' =>
                    $thoiGianChoTrungBinh,

                'theo_ngay' =>
                    $thoiGianChoTheoNgay
            ]
        ];
    }
}