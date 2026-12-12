<?php

namespace App\Http\Controllers\QuanTri;

use App\Http\Controllers\Controller;
use App\Http\Requests\LuuSuatNhanRequest;
use App\Http\Requests\TaoSuatNhanHangLoatRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Exceptions\HttpResponseException;

// Dùng lại validation, service và giao dịch của API; không nhân đôi nghiệp vụ.
class ThuCongController extends Controller
{
    public function xem(Request $request, string $muc)
    {
        $data = ['muc' => $muc, 'trangHienTai' => $muc];
        if ($muc === 'khung-gio') {
            $api = app(SuatNhanController::class);
            $data['ds'] = $api->danhSach($request)->getData(true)['data'];
            $id = $request->validate(['sua' => 'nullable|integer|min:1'])['sua'] ?? null;
            if ($id) {
                $data['sua'] = $api->chiTiet((int) $id)->getData(true)['data'];
            }
        } elseif ($muc === 'don-hang') {
            $api = app(DonHangController::class);
            $data['ds'] = $api->danhSach($request)->getData(true)['data'];
            $id = $request->validate(['id' => 'nullable|integer|min:1'])['id'] ?? null;
            if ($id) {
                $data['don'] = $api->chiTiet((int) $id)->getData(true)['data'];
            }
        } else {
            $response = app(ThongKeController::class)->baoCao($request);
            $k = $response->getData(true);
            if (!$k['success']) {
                return redirect()->route('qt.thu-cong', ['muc' => 'thong-ke'], 303)
                    ->withErrors(['khoang_ngay' => $k['message']]);
            }
            $data['baoCao'] = $k['data'];
        }
        return response()->view('quan-tri.thu-cong', $data);
    }

    public function them(LuuSuatNhanRequest $request)
    {
        return $this->ghi(fn () => app(SuatNhanController::class)->them($request));
    }

    public function hangLoat(TaoSuatNhanHangLoatRequest $request)
    {
        return $this->ghi(fn () => app(SuatNhanController::class)->taoHangLoat($request));
    }

    public function sua(LuuSuatNhanRequest $request, int $id)
    {
        return $this->ghi(fn () => app(SuatNhanController::class)->capNhat($request, $id));
    }

    public function trangThai(Request $request, int $id)
    {
        return $this->ghi(fn () => app(SuatNhanController::class)->capNhatTrangThai($request, $id));
    }

    private function ghi(callable $xuLy)
    {
        $redirect = redirect()->route('qt.thu-cong', ['muc' => 'khung-gio'], 303);
        try {
            $response = $xuLy();
        } catch (HttpResponseException $e) {
            $response = $e->getResponse();
        } catch (\Illuminate\Validation\ValidationException $e) {
            return $redirect->withErrors($e->errors())->withInput();
        }
        if (!$response instanceof JsonResponse) {
            abort(500);
        }
        $data = $response->getData(true);
        return $response->isSuccessful() && ($data['success'] ?? false)
            ? $redirect->with('thong_bao', $data['message'])
            : $redirect->withErrors(['khung_gio' => $data['message'] ?? 'Không thể cập nhật.'])->withInput();
    }
}
