<?php

namespace App\Http\Controllers;

use App\Services\SuatNhanService;
use Illuminate\Http\JsonResponse;

class SuatNhanController extends Controller
{
    public function __construct(
        protected SuatNhanService $suatNhanService
    ) {}

    public function danhSach(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Lấy khung giờ nhận món thành công.',
            'data' => $this->suatNhanService->danhSach()
        ]);
    }
}