<?php

namespace Tests;

use App\Models\NguoiDung;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    public function actingAs(
        Authenticatable $user,
        $guard = null
    ) {
        if ($user instanceof NguoiDung) {
            $user->refresh();

            $this->withSession([
                'phien_ban_phien' =>
                    (string) $user->phien_ban_phien
            ]);
        }

        return parent::actingAs($user, $guard);
    }
}
