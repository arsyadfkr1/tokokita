<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertSee('Kopi')
            ->assertSee('150.000');
    }

    public function test_the_product_page_returns_the_first_product(): void
    {
        $response = $this->get('/link_produk');

        $response
            ->assertOk()
            ->assertSee('Kopi')
            ->assertSee('150.000');
    }
}
