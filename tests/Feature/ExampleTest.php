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

        $response->assertStatus(200);
    }

    public function test_the_partnership_directory_lists_partner_categories(): void
    {
        $response = $this->get('/partnerships');

        $response->assertOk()
            ->assertSee('Academic &amp; Educational Institutions', false)
            ->assertSee('Corporate &amp; Foundation Partners', false)
            ->assertSee('113+ Parish Caritas Units');
    }
}
