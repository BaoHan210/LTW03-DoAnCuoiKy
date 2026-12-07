<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_trang_goc_chuyen_huong(): void
    {
        $this->get('/')
            ->assertRedirect('/index.html');
    }

    public function test_trang_chu_hoat_dong(): void
    {
        $this->get('/index.html')
            ->assertOk();
    }
}