<?php

namespace App\Http\Controllers;

use App\Models\DonHang;
use App\Services\DonHangService;
use App\Services\MaNhanMonService;
use Illuminate\Http\Request;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\ValidationException;

class DonHangWebController extends Controller
{
    public function __construct(private DonHangService $don) {}

    private function chiTiet(Request $request, int $id): array
    {
        try {
            return $this->don->chiTiet($request, $id);
        } catch (HttpResponseException $e) {
            if ($e->getResponse()->getStatusCode() !== 404) throw $e;
            abort(404);
        }
    }

    private function coTheHuy(array $don): bool
    {
        return $don['trang_thai'] === 'moi'
            && $don['phuong_thuc_thanh_toan'] === 'tien_mat'
            && $don['trang_thai_thanh_toan'] === 'chua_thanh_toan';
    }

    public function xem(Request $request)
    {
        $ds = $this->don->danhSachCuaToi($request);
        $ma = $request->query('ma_don');
        $id = $request->query('id');
        $don = null;

        if ($id !== null) {
            abort_unless(is_scalar($id) && filter_var($id, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]), 404);
            $don = $this->chiTiet($request, (int) $id);
        } elseif ($ma !== null) {
            abort_unless(is_string($ma) && strlen($ma) <= 100, 404);
            $tim = collect($ds)->first(fn ($d) => $d['ma_don'] === $ma);
            abort_unless($tim, 404);
            $don = $this->chiTiet($request, (int) $tim['id']);
        } elseif ($ds) {
            $don = $this->chiTiet($request, (int) $ds[0]['id']);
        }

        // HT08 - Tao QR nhan mon
        $maNhanMon = null;
        $qrNhanMon = null;

        if ($don && $don['trang_thai'] === 'san_sang') {

            $donModel = DonHang::query()
                ->whereKey($don['id'])
                ->where('nguoi_dung_id', $request->user()->id)
                ->where('trang_thai', 'san_sang')
                ->where('hinh_thuc_nhan', 'tai_quay')
                ->where('phuong_thuc_thanh_toan', 'tien_mat')
                ->first();

            if ($donModel) {
                $service = app(MaNhanMonService::class);

                $maNhanMon = $service->taoMa($donModel);
                $qrNhanMon = $service->taoAnhQr($donModel);
            }
        }

        return response()->view('khach-hang.theo-doi-don', [
            'trangHienTai' => 'theo-doi-don',
            'dsDon' => $ds,
            'don' => $don,
            'coTheHuy' => $don && $this->coTheHuy($don),
            'khach' => $request->user(),
            'maNhanMon' => $maNhanMon,
            'qrNhanMon' => $qrNhanMon,
        ])->header('Cache-Control', 'no-store, private');
    }

    public function xacNhanHuy(Request $request, int $id)
    {
        $don = $this->chiTiet($request, $id);

        if (!$this->coTheHuy($don)) {
            return redirect()->route('ht04.don.xem', ['id'=>$id], 303)
                ->withErrors(['trang_thai'=>'Đơn hàng không còn đủ điều kiện hủy.']);
        }

        return response()->view('khach-hang.xac-nhan-huy-don', [
            'trangHienTai'=>'theo-doi-don',
            'don'=>$don,
        ])->header('Cache-Control', 'no-store, private');
    }

    public function huy(Request $request, int $id)
    {
        try {
            $this->don->huy($request, $id);
        } catch (ValidationException $e) {
            return redirect()->route('ht04.don.xem', ['id'=>$id], 303)
                ->withErrors($e->errors());
        } catch (HttpResponseException $e) {
            if ($e->getResponse()->getStatusCode() !== 404) throw $e;
            abort(404);
        }

        return redirect()->route('ht04.don.xem', ['id'=>$id], 303)
            ->with('thong_bao', 'Hủy đơn hàng thành công. Đã hoàn trả một chỗ nhận món.');
    }
}
