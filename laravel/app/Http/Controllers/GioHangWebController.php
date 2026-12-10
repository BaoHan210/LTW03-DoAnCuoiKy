<?php

namespace App\Http\Controllers;

use App\Http\Requests\CapNhatGioHangWebRequest;
use App\Http\Requests\DatHangWebRequest;
use App\Services\GioHangService;
use App\Services\DonHangService;
use App\Services\SuatNhanService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Exceptions\HttpResponseException;

class GioHangWebController extends Controller
{
    public function __construct(private GioHangService $gio,
        private DonHangService $don, private SuatNhanService $suat) {}

    public function xem(Request $request)
    {
        return response()->view('khach-hang.gio-hang', [
            'trangHienTai' => 'gio-hang', 'gioHang' => $this->gio->xem($request),
        ])->header('Cache-Control', 'no-store, private');
    }

    public function capNhat(CapNhatGioHangWebRequest $request, string $id)
    {
        try {
            $this->gio->capNhat($request, $id, $request->validated());
        } catch (ValidationException $e) {
            return redirect('/gio-hang.html', 303)->withErrors($e->errors());
        } catch (HttpResponseException $e) {
            if ($e->getResponse()->getStatusCode() !== 404) throw $e;
            abort(404);
        }
        return redirect('/gio-hang.html', 303)->with('thong_bao', 'Cập nhật giỏ hàng thành công.');
    }

    public function xacNhanXoa(Request $request, string $id)
    {
        $dong = collect($this->gio->xem($request)['items'])->firstWhere('id', $id);
        abort_unless($dong, 404);
        return response()->view('khach-hang.xac-nhan-xoa-gio', [
            'trangHienTai' => 'gio-hang', 'dong' => $dong,
        ])->header('Cache-Control', 'no-store, private');
    }

    public function xoa(Request $request, string $id)
    {
        try {
            $this->gio->xoa($request, $id);
        } catch (HttpResponseException $e) {
            if ($e->getResponse()->getStatusCode() !== 404) throw $e;
            abort(404);
        }
        return redirect('/gio-hang.html', 303)->with('thong_bao', 'Xóa món khỏi giỏ hàng thành công.');
    }

    public function trangDatHang(Request $request)
    {
        return response()->view('khach-hang.dat-hang', [
            'trangHienTai' => 'dat-hang', 'gioHang' => $this->gio->xem($request),
            'dsSuat' => $this->suat->danhSach(), 'khach' => $request->user(),
        ])->header('Cache-Control', 'no-store, private');
    }

    public function datHang(DatHangWebRequest $request)
    {
        try {
            $don = $this->don->taoDon($request, $request->validated());
        } catch (ValidationException $e) {
            return redirect('/dat-hang.html', 303)->withErrors($e->errors())
                ->withInput($request->only(['suat_nhan_id', 'hinh_thuc_nhan', 'vi_tri_giao', 'ghi_chu', 'phuong_thuc_thanh_toan']));
        }
        return redirect('/theo-doi-don.html?' . http_build_query(['ma_don' => $don['ma_don']]), 303)
            ->with('thong_bao', 'Đặt hàng thành công. Mã đơn: ' . $don['ma_don'] . '. Tổng tiền: '
                . number_format((int) $don['tong_tien'], 0, ',', '.') . ' đ. ' . (
                    $don['phuong_thuc_thanh_toan'] === 'momo'
                    ? 'Đơn đang chờ thanh toán thử nghiệm.'
                    : 'Thanh toán tiền mặt khi nhận món.'
                ));
    }
}
