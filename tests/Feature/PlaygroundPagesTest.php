<?php

namespace Tests\Feature;

use Tests\TestCase;

class PlaygroundPagesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_component_catalog_page_renders_available_components(): void
    {
        $this->get('/playground')
            ->assertOk()
            ->assertSee('Component library')
            ->assertSee('Button')
            ->assertSee('Dropdown')
            ->assertSee('Search components');
    }

    public function test_dropdown_detail_page_renders_preview_and_usage_contract(): void
    {
        $this->get('/playground/components/dropdown')
            ->assertOk()
            ->assertSee('Live preview')
            ->assertSee('data-rai-dropdown-toggle', false)
            ->assertSee('data-rai-dropdown-menu', false)
            ->assertSee('Blade usage')
            ->assertSee('x-admin-ui::dropdown');
    }

    public function test_offcanvas_detail_page_renders_bootstrap_component_markup(): void
    {
        $this->get('/playground/components/offcanvas')
            ->assertOk()
            ->assertSee('data-rai-offcanvas', false)
            ->assertSee('data-bs-dismiss="offcanvas"', false)
            ->assertSee('Open demo panel')
            ->assertSee('playground-demo-offcanvas');
    }

    public function test_unknown_component_slug_returns_not_found(): void
    {
        $this->get('/playground/components/not-a-real-component')
            ->assertNotFound();
    }
}
