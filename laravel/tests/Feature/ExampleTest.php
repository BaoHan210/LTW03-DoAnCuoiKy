<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_trang_goc_hien_thi_blade(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertViewIs('khach-hang.index');
    }

    public function test_trang_chu_hoat_dong(): void
    {
        $this->get('/index.html')
            ->assertOk();
    }
}