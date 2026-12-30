<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_home_redirects_to_a_successful_playground_page(): void
    {
        $this->withoutVite();

        $this->get('/')->assertRedirect('/playground');
        $this->get('/playground')->assertOk()->assertSee('Component library');
    }
}
