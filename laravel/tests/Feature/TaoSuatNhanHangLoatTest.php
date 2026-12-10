<?php

namespace Tests\Feature;

use App\Models\NguoiDung;
use App\Models\VaiTro;
use App\Models\SuatNhan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class TaoSuatNhanHangLoatTest extends TestCase
{
    private const API =
        '/api/admin/suat-nhan/tao-hang-loat';

    private bool $daMoGiaoDich = false;

    private Carbon $ngayBatDau;

    protected function setUp(): void
    {
        parent::setUp();

        // Bao ve database nghiep vu
        if (
            !app()->environment('testing')
            || DB::connection()->getDatabaseName()
                !== 'campusbite_c7_test'
            || DB::selectOne('SELECT DATABASE() as db')->db
                !== 'campusbite_c7_test'
        ) {
            throw new \RuntimeException(
                'Chi duoc kiem thu tren campusbite_c7_test.'
            );
        }

        DB::beginTransaction();

        $this->daMoGiaoDich = true;

        // Chon 7 ngay trong tuong lai chua co du lieu
        $ngay = now('Asia/Ho_Chi_Minh')
            ->addDays(90)
            ->startOfDay();

        $timThay = false;

        for ($i = 0; $i < 100; $i++) {
            $tonTai = SuatNhan::whereBetween(
                'ngay_nhan',
                [
                    $ngay->toDateString(),

                    $ngay->copy()
                        ->addDays(6)
                        ->toDateString()
                ]
            )->exists();

            if (!$tonTai) {
                $timThay = true;
                break;
            }

            $ngay->addDays(7);
        }

        if (!$timThay) {
            throw new \RuntimeException(
                'Khong tim thay khoang ngay kiem thu trong.'
            );
        }

        $this->ngayBatDau = $ngay->copy();

        // Gia lap thoi gian chi trong moi bai test
        Carbon::setTestNow(
            $ngay->copy()
                ->subDay()
                ->setTime(9, 0, 0)
        );
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        if ($this->daMoGiaoDich) {
            while (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
        }

        parent::tearDown();
    }

    private function taoTaiKhoan(
        string $vaiTro = 'admin',
        string $trangThai = 'hoat_dong'
    ): NguoiDung {
        $role = VaiTro::where(
            'ma_vai_tro',
            $vaiTro
        )->firstOrFail();

        $user = new NguoiDung();

        $user->ho_ten =
            'Test Khung Gio ' . $vaiTro;

        $user->email =
            Str::uuid() . '@example.test';

        $user->so_dien_thoai =
            '09' . random_int(10000000, 99999999);

        $user->mat_khau = Hash::make(
            'CampusTest2026!'
        );

        $user->vai_tro_id = $role->id;

        $user->trang_thai = $trangThai;

        $user->save();

        return $user;
    }

    private function dangNhap(
        string $vaiTro = 'admin',
        string $trangThai = 'hoat_dong'
    ): void {
        $this->actingAs(
            $this->taoTaiKhoan(
                $vaiTro,
                $trangThai
            ),
            'web'
        );
    }

    private function payload(
        array $thayDoi = []
    ): array {
        return array_merge([
            'gio_bat_dau' => '10:00',

            'gio_ket_thuc' => '14:00',

            'so_don_toi_da' => 10,

            'trang_thai' => 'mo'
        ], $thayDoi);
    }

    private function queryKhungGio()
    {
        return SuatNhan::whereBetween(
            'ngay_nhan',
            [
                $this->ngayBatDau
                    ->toDateString(),

                $this->ngayBatDau
                    ->copy()
                    ->addDays(6)
                    ->toDateString()
            ]
        );
    }

    private function taoSuat(
        array $thayDoi = []
    ): SuatNhan {
        return SuatNhan::create(
            array_merge([
                'ngay_nhan' =>
                    $this->ngayBatDau
                        ->toDateString(),

                'gio_bat_dau' => '10:00:00',

                'gio_ket_thuc' => '10:15:00',

                'so_don_toi_da' => 20,

                'so_don_da_dat' => 0,

                'trang_thai' => 'mo'
            ], $thayDoi)
        );
    }

    // KG01 - Tao du 112 khung gio
    public function test_tao_du_112_khung_gio(): void
    {
        $this->dangNhap();

        $response = $this->postJson(
            self::API,
            $this->payload()
        );

        $response
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.so_ngay', 7)
            ->assertJsonPath('data.so_khung_moi_ngay', 16)
            ->assertJsonPath('data.tong_du_kien', 112)
            ->assertJsonPath('data.so_da_tao', 112)
            ->assertJsonPath('data.so_bo_qua', 0);

        $this->assertSame(
            112,
            $this->queryKhungGio()->count()
        );

        $this->assertSame(
            1120,
            (int) $this->queryKhungGio()
                ->sum('so_don_toi_da')
        );
    }

    // KG02 - Tao lai khong trung
    public function test_tao_lai_khong_trung(): void
    {
        $this->dangNhap();

        $this->postJson(
            self::API,
            $this->payload()
        )->assertCreated();

        $this->postJson(
            self::API,
            $this->payload()
        )->assertOk()
         ->assertJsonPath('data.so_da_tao', 0)
         ->assertJsonPath('data.so_bo_qua', 112);

        $this->assertSame(
            112,
            $this->queryKhungGio()->count()
        );
    }

    // KG03 - Bo qua khung gio chong lan
    public function test_bo_qua_khung_gio_chong_lan(): void
    {
        $this->dangNhap();

        // Chong lan hai khung 10:00-10:15
        // va 10:15-10:30
        $suat = $this->taoSuat([
            'gio_bat_dau' => '10:05:00',

            'gio_ket_thuc' => '10:20:00'
        ]);

        $this->postJson(
            self::API,
            $this->payload()
        )->assertCreated()
         ->assertJsonPath('data.so_da_tao', 110)
         ->assertJsonPath('data.so_bo_qua', 2);

        $this->assertSame(
            111,
            $this->queryKhungGio()->count()
        );

        $this->assertSame(
            '10:05:00',
            $suat->fresh()->gio_bat_dau
        );
    }

    // KG04 - Khong ghi de khung gio hien co
    public function test_khong_ghi_de_khung_gio_hien_co(): void
    {
        $this->dangNhap();

        $suat = $this->taoSuat([
            'so_don_toi_da' => 25,

            'trang_thai' => 'dong'
        ]);

        $this->postJson(
            self::API,
            $this->payload()
        )->assertCreated()
         ->assertJsonPath('data.so_da_tao', 111)
         ->assertJsonPath('data.so_bo_qua', 1);

        $suat = $suat->fresh();

        $this->assertSame(
            25,
            (int) $suat->so_don_toi_da
        );

        $this->assertSame(
            'dong',
            $suat->trang_thai
        );

        $this->assertSame(
            0,
            (int) $suat->so_don_da_dat
        );
    }

    // KG05 - Khong tao khung gio qua khu
    public function test_chi_tao_tu_ngay_mai(): void
    {
        $this->dangNhap();

        $this->postJson(
            self::API,
            $this->payload()
        )->assertCreated()
         ->assertJsonPath(
             'data.tu_ngay',
             $this->ngayBatDau->toDateString()
         )
         ->assertJsonPath(
             'data.den_ngay',
             $this->ngayBatDau
                 ->copy()
                 ->addDays(6)
                 ->toDateString()
         );

        foreach (
            $this->queryKhungGio()->get()
            as $suat
        ) {
            $this->assertTrue(
                Carbon::parse(
                    $suat->ngay_nhan
                        ->format('Y-m-d')
                    . ' '
                    . $suat->gio_bat_dau,
                    'Asia/Ho_Chi_Minh'
                )->gt(now('Asia/Ho_Chi_Minh'))
            );
        }
    }

    // KG06 - Suc chua bang 0
    public function test_tu_choi_suc_chua_bang_khong(): void
    {
        $this->dangNhap();

        $this->postJson(
            self::API,
            $this->payload([
                'so_don_toi_da' => 0
            ])
        )->assertStatus(422)
         ->assertJsonValidationErrors([
             'so_don_toi_da'
         ]);

        $this->assertSame(
            0,
            $this->queryKhungGio()->count()
        );
    }

    // KG07 - Suc chua vuot gioi han
    public function test_tu_choi_suc_chua_qua_lon(): void
    {
        $this->dangNhap();

        $this->postJson(
            self::API,
            $this->payload([
                'so_don_toi_da' => 501
            ])
        )->assertStatus(422)
         ->assertJsonValidationErrors([
             'so_don_toi_da'
         ]);
    }

    // KG08 - Gio ket thuc truoc gio bat dau
    public function test_tu_choi_khoang_gio_dao_nguoc(): void
    {
        $this->dangNhap();

        $this->postJson(
            self::API,
            $this->payload([
                'gio_ket_thuc' => '09:00'
            ])
        )->assertStatus(422)
         ->assertJsonValidationErrors([
             'gio_ket_thuc'
         ]);
    }

    // KG09 - Khoang gio khong chia het 15 phut
    public function test_tu_choi_khoang_gio_le(): void
    {
        $this->dangNhap();

        $this->postJson(
            self::API,
            $this->payload([
                'gio_ket_thuc' => '10:20'
            ])
        )->assertStatus(422)
         ->assertJsonValidationErrors([
             'gio_ket_thuc'
         ]);
    }

    // KG10 - Trang thai khong hop le
    public function test_tu_choi_trang_thai_khong_hop_le(): void
    {
        $this->dangNhap();

        $this->postJson(
            self::API,
            $this->payload([
                'trang_thai' => 'da_day'
            ])
        )->assertStatus(422)
         ->assertJsonValidationErrors([
             'trang_thai'
         ]);
    }

    // KG11 - Guest khong duoc tao
    public function test_guest_khong_duoc_tao(): void
    {
        $this->postJson(
            self::API,
            $this->payload()
        )->assertUnauthorized();
    }

    // KG12 - Customer khong duoc tao
    public function test_customer_khong_duoc_tao(): void
    {
        $this->dangNhap('customer');

        $this->postJson(
            self::API,
            $this->payload()
        )->assertForbidden();
    }

    // KG13 - Kitchen khong duoc tao
    public function test_kitchen_khong_duoc_tao(): void
    {
        $this->dangNhap('kitchen');

        $this->postJson(
            self::API,
            $this->payload()
        )->assertForbidden();
    }

    // KG14 - Admin bi khoa khong duoc tao
    public function test_admin_bi_khoa_khong_duoc_tao(): void
    {
        $this->dangNhap(
            'admin',
            'bi_khoa'
        );

        $this->postJson(
            self::API,
            $this->payload()
        )->assertUnauthorized();
    }

    // KG15 - Tao khung gio tam dong
    public function test_tao_khung_gio_tam_dong(): void
    {
        $this->dangNhap();

        $this->postJson(
            self::API,
            $this->payload([
                'gio_ket_thuc' => '10:30',

                'trang_thai' => 'dong'
            ])
        )->assertCreated()
         ->assertJsonPath('data.so_da_tao', 14);

        $this->assertSame(
            14,
            $this->queryKhungGio()
                ->where('trang_thai', 'dong')
                ->count()
        );
    }

    // KG16 - Moi khung gio phai dung 15 phut
    public function test_moi_khung_gio_dung_15_phut(): void
    {
        $this->dangNhap();

        $this->postJson(
            self::API,
            $this->payload()
        )->assertCreated();

        foreach (
            $this->queryKhungGio()->get()
            as $suat
        ) {
            $batDau = Carbon::parse(
                $suat->gio_bat_dau
            );

            $ketThuc = Carbon::parse(
                $suat->gio_ket_thuc
            );

            $this->assertSame(
                900,
                (int) $batDau
                    ->diffInSeconds($ketThuc)
            );

            $this->assertSame(
                0,
                (int) $suat->so_don_da_dat
            );
        }
    }

    // KG17 - Chi tiet ket qua theo tung ngay
    public function test_chi_tiet_ket_qua_theo_ngay(): void
    {
        $this->dangNhap();

        $response = $this->postJson(
            self::API,
            $this->payload()
        )->assertCreated();

        $chiTiet = $response->json(
            'data.chi_tiet'
        );

        $this->assertCount(
            7,
            $chiTiet
        );

        foreach ($chiTiet as $i => $item) {
            $this->assertSame(
                $this->ngayBatDau
                    ->copy()
                    ->addDays($i)
                    ->toDateString(),
                $item['ngay_nhan']
            );

            $this->assertSame(
                16,
                $item['so_da_tao']
            );

            $this->assertSame(
                0,
                $item['so_bo_qua']
            );
        }
    }
}
