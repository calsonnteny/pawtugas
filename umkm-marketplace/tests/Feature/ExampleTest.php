<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;
    public function test_home_redirects_to_catalog(): void
    {
        $this->get('/')->assertRedirect(route('catalog.index'));
    }

    public function test_catalog_is_public(): void
    {
        $this->get(route('catalog.index'))->assertOk();
    }
}
