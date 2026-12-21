<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_email_verification_is_not_enabled_by_the_restaurant_schema(): void
    {
        $this->get('/verify-email')->assertNotFound();
    }
}
