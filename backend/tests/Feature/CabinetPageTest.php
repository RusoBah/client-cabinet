<?php

namespace Tests\Feature;

use Tests\TestCase;

class CabinetPageTest extends TestCase
{
    /**
     * Проверяет доступность кабинета покупателя.
     */
    public function test_cabinet_page_is_available(): void
    {
        $this->withoutVite();

        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertViewIs('cabinet')
            ->assertSee('id="app"', false);
    }

    /**
     * Проверяет перенаправление со старого адреса кабинета.
     */
    public function test_cabinet_redirects_to_homepage(): void
    {
        $this->get('/cabinet')
            ->assertRedirect('/');
    }
}