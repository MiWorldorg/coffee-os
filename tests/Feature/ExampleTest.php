<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_login_page_is_available(): void
    {
        $this->withoutVite();

        $this->get('/auth/loginForm')->assertOk();
    }

    public function test_guest_users_are_redirected_to_the_login_page_from_admin(): void
    {
        $this->get('/admin')->assertRedirect('/auth/loginForm');
    }
}
