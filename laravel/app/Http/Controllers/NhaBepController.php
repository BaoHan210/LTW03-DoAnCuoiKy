<?php

namespace App\Http\Controllers;

use App\Models\DonHang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NhaBepController extends Controller
{
    private const QUY_TRINH = [
        'moi' => 'dang_lam',
        'dang_lam' => 'san_sang',
        'san_sang' => 'da_nhan'
    ];

    private function chuanHoa(DonHang $don): array
    {
        $don->loadMissing([
            'nguoiDung',
            'suatNhan',
            'chiTietDon.chiTietTuyChon',
            'lichSuTrangThai'
        ]);

        $suat = $don->suatNhan;

        return [
            'id' => $don->id,
            'ma_don' => $don->ma_don,
            'trang_thai' => $don->trang_thai,
            'ngay_dat' => $don->created_at?->format('d/m/Y H:i'),
            'nguoi_nhan' => $don->nguoiDung?->ho_ten,
            'so_dien_thoai' =>
                $don->hinh_thuc_nhan === 'giao_tan_noi'
                    ? $don->nguoiDung?->so_dien_thoai
                    : null,
            'hinh_thuc_nhan' =>
                $don->hinh_thuc_nhan === 'tai_quay'
                    ? 'Nhận tại quầy'
                    : 'Giao trong khuôn viên',
            'dia_diem' => $don->vi_tri_giao ?? 'Quầy nhận món',
            'gio_nhan' =>
                substr((string) $suat?->ngay_nhan, 0, 10) . ' '
                . substr((string) $suat?->gio_bat_dau, 0, 5) . ' - '
                . substr((string) $suat?->gio_ket_thuc, 0, 5),
            'ghi_chu' => $don->ghi_chu,
            'tong_tien' => $don->tong_tien,
            'phi_giao_hang' => null,

            'mon_an' => $don->chiTietDon->map(
                fn ($mon) => [
                    'ten' => $mon->ten_mon,
                    'so_luong' => $mon->so_luong,
                    'don_gia' => $mon->don_gia,
                    'thanh_tien' => $mon->thanh_tien,
                    'ghi_chu' => $mon->ghi_chu,
                    'tuy_chon' => $mon->chiTietTuyChon
                        ->pluck('ten_tuy_chon')
                        ->values()
                        ->all()
                ]
            )->values()->all(),

            'thanh_toan' => [
                'phuong_thuc' =>
                    $don->phuong_thuc_thanh_toan === 'tien_mat'
                        ? 'Tiền mặt' : 'MoMo',
                'trang_thai' => $don->trang_thai_thanh_toan
            ],

            'lich_su' => $don->lichSuTrangThai
                ->sortBy('id')
                ->map(fn ($muc) => [
                    'trang_thai_cu' => $muc->trang_thai_cu,
                    'trang_thai_moi' => $muc->trang_thai_moi,
                    'thoi_gian' => $muc->created_at?->toIso8601String()
                ])->values()->all()
        ];
    }

    private function danhSachDangXuLy()
    {
        return DonHang::query()
            ->whereIn('trang_thai', [
                'moi', 'dang_lam', 'san_sang'
            ])
            ->where(function ($q) {
                $q->where('phuong_thuc_thanh_toan', 'tien_mat')
                    ->orWhere('trang_thai_thanh_toan', 'da_thanh_toan');
            })
            ->with([
                'nguoiDung',
                'suatNhan',
                'chiTietDon.chiTietTuyChon',
                'lichSuTrangThai'
            ])
            ->get()
            ->sortBy(fn ($don) => sprintf(
                '%s %s %020d',
                $don->suatNhan?->ngay_nhan?->format('Y-m-d') ?? '9999-12-31',
                $don->suatNhan?->gio_bat_dau ?? '23:59:59',
                $don->id
            ))->values();
    }

    // Phuong an du phong khong can JavaScript; dung chung nghiep vu API.
    public function thuCong()
    {
        return response()->view('nha-bep.thu-cong', [
            'dsDon' => $this->danhSachDangXuLy()
                ->map(fn ($don) => $this->chuanHoa($don)),
        ])->header('Cache-Control', 'no-store, private');
    }

    public function capNhatThuCong(Request $request, int $id)
    {
        try {
            $response = $this->capNhat($request, $id);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('bep.thu-cong', [], 303)
                ->withErrors($e->errors());
        }
        return $this->ketQuaThuCong($response);
    }

    public function thuTienThuCong(Request $request, int $id)
    {
        if (!$request->boolean('xac_nhan')) {
            return redirect()->route('bep.thu-cong', [], 303)
                ->withErrors(['thanh_toan' => 'Cần xác nhận đã thu tiền mặt.']);
        }
        return $this->ketQuaThuCong($this->xacNhanThanhToan($request, $id));
    }

    private function ketQuaThuCong(\Illuminate\Http\JsonResponse $response)
    {
        $data = $response->getData(true);
        $redirect = redirect()->route('bep.thu-cong', [], 303);
        return $data['success']
            ? $redirect->with('thong_bao', $data['message'])
            : $redirect->withErrors(['don_hang' => $data['message']]);
    }

    public function danhSach()
    {
        return response()->json([
            'success' => true,
            'data' => $this->danhSachDangXuLy()
                ->map(fn ($don) => $this->chuanHoa($don))
                ->values()
        ]);
    }

    public function polling(Request $request)
    {
        $duLieu = $request->validate([
            'phien_ban' => ['present', 'array', 'max:2000'],
            'phien_ban.*.id' => [
                'required', 'integer', 'min:1', 'distinct'
            ],
            'phien_ban.*.ma' => [
                'required', 'string', 'regex:/^[a-f0-9]{64}$/'
            ]
        ]);

        $phienBanCu = collect($duLieu['phien_ban'])
            ->keyBy('id');

        $donThayDoi = [];
        $idHienTai = [];

        foreach ($this->danhSachDangXuLy() as $don) {
            $data = $this->chuanHoa($don);

            $ma = hash(
                'sha256',
                json_encode(
                    $data,
                    JSON_UNESCAPED_UNICODE
                    | JSON_UNESCAPED_SLASHES
                    | JSON_THROW_ON_ERROR
                )
            );

            $idHienTai[] = $don->id;

            if (($phienBanCu->get($don->id)['ma'] ?? null) !== $ma) {
                $data['phien_ban'] = $ma;
                $donThayDoi[] = $data;
            }
        }

        $idCanXoa = $phienBanCu->keys()
            ->map(fn ($id) => (int) $id)
            ->diff($idHienTai)
            ->values();

        return response()->json([
            'success' => true,
            'data' => $donThayDoi,
            'id_can_xoa' => $idCanXoa,
            'tong_don' => count($idHienTai)
        ])->header('Cache-Control', 'no-store');
    }

    public function chiTiet(int $id)
    {
        $don = DonHang::query()
            ->where(function ($q) {
                $q->where('phuong_thuc_thanh_toan', 'tien_mat')
                    ->orWhere('trang_thai_thanh_toan', 'da_thanh_toan');
            })
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $this->chuanHoa($don)
        ]);
    }

    public function capNhat(Request $request, int $id)
    {
        $duLieu = $request->validate([
            'trang_thai' => [
                'required',
                'string',
                'in:dang_lam,san_sang,da_nhan'
            ]
        ]);

        return DB::transaction(function () use (
            $request, $id, $duLieu
        ) {
            $don = DonHang::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            $cu = $don->trang_thai;
            $moi = $duLieu['trang_thai'];

            if ((self::QUY_TRINH[$cu] ?? null) !== $moi) {
                return response()->json([
                    'success' => false,
                    'message' => 'Chuyển trạng thái không hợp lệ.'
                ], 422);
            }

            if (
                $don->phuong_thuc_thanh_toan !== 'tien_mat'
                && $don->trang_thai_thanh_toan !== 'da_thanh_toan'
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Đơn chưa hoàn tất thanh toán.'
                ], 422);
            }

            // C4_KIEM_TRA_THU_TIEN
            if (
                $moi === 'da_nhan'
                && $don->trang_thai_thanh_toan !== 'da_thanh_toan'
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cần xác nhận thanh toán trước khi giao món.'
                ], 422);
            }

            $don->trang_thai = $moi;
            $don->save();

            $don->lichSuTrangThai()->create([
                'nguoi_dung_id' => $request->user()->id,
                'trang_thai_cu' => $cu,
                'trang_thai_moi' => $moi,
                'ghi_chu' => 'Nhân viên bếp cập nhật trạng thái.'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật trạng thái thành công.',
                'data' => $this->chuanHoa($don)
            ]);

        }, 3);
    }

    public function xacNhanThanhToan(Request $request, int $id)
    {
        return DB::transaction(function () use ($request, $id) {

            $don = DonHang::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($don->phuong_thuc_thanh_toan !== 'tien_mat') {
                return response()->json([
                    'success' => false,
                    'message' => 'Chỉ hỗ trợ xác nhận tiền mặt.'
                ], 422);
            }

            if (!in_array($don->trang_thai, [
                'san_sang', 'da_nhan'
            ], true)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Đơn chưa sẵn sàng hoặc không hợp lệ.'
                ], 422);
            }

            if ($don->trang_thai_thanh_toan !== 'chua_thanh_toan') {
                return response()->json([
                    'success' => false,
                    'message' => 'Trạng thái thanh toán không hợp lệ hoặc đã thanh toán.'
                ], 422);
            }

            $maYeuCau = 'CASH-' . $don->id;

            if (\App\Models\ThanhToan::where(
                'ma_yeu_cau', $maYeuCau
            )->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Giao dịch đã được ghi nhận.'
                ], 422);
            }

            $don->thanhToan()->create([
                'cong_thanh_toan' => 'tien_mat',
                'ma_yeu_cau' => $maYeuCau,
                'so_tien' => $don->tong_tien,
                'trang_thai' => 'thanh_cong',
                'thong_bao' => 'Thu tiền mặt bởi nhân viên ID '
                    . $request->user()->id,
                'thoi_gian_thanh_toan' => now()
            ]);

            $don->trang_thai_thanh_toan = 'da_thanh_toan';
            $don->save();

            return response()->json([
                'success' => true,
                'message' => 'Xác nhận thu tiền mặt thành công.',
                'data' => $this->chuanHoa($don)
            ]);

        }, 3);
    }
}
