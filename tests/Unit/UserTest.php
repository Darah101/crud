<?php

namespace Tests\Unit;

use App\Models\User;
use Tests\TestCase;

class UserTest extends TestCase
{
    public function test_only_name_email_and_password_are_fillable(): void
    {
        $this->assertSame(['name', 'email', 'password'], (new User)->getFillable());
    }

    public function test_password_and_remember_token_are_hidden_from_serialization(): void
    {
        $user = new User([
            'name' => 'Ada',
            'email' => 'ada@example.com',
        ]);
        $user->password = 'secret';
        $user->remember_token = 'token';

        $this->assertSame(['password', 'remember_token'], $user->getHidden());
        $this->assertArrayNotHasKey('password', $user->toArray());
        $this->assertArrayNotHasKey('remember_token', $user->toArray());
    }

    public function test_casts_email_verified_at_and_hashes_password(): void
    {
        $casts = (new User)->getCasts();

        $this->assertSame('datetime', $casts['email_verified_at']);
        $this->assertSame('hashed', $casts['password']);
    }
}
