<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_public_home_page_returns_a_successful_response(): void
    {
        Storage::fake('public');
        $this->seed();

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee(setting('site_name'), false);
    }
}
