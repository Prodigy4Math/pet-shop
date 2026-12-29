<?php

namespace Tests\Feature;

use Tests\TestCase;

class WebsiteSmokeTest extends TestCase
{
    public function test_login_page_is_available_without_database_queries(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk ke MIONG');
    }

    public function test_register_page_is_available_without_database_queries(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('Buat akun pelanggan');
    }
}
