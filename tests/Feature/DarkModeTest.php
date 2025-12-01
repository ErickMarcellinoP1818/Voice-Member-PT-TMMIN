<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class DarkModeTest extends TestCase
{
    /**
     * Test theme get endpoint.
     */
    public function test_can_get_theme(): void
    {
        $response = $this->get('/api/theme');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'theme',
                     'success'
                 ]);
    }

    /**
     * Test theme set endpoint.
     */
    public function test_can_set_theme(): void
    {
        $response = $this->post('/api/theme', [
            'theme' => 'dark'
        ]);

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'theme' => 'dark'
                 ]);
    }

    /**
     * Test theme toggle endpoint.
     */
    public function test_can_toggle_theme(): void
    {
        // Set initial theme
        $this->post('/api/theme', ['theme' => 'light']);

        // Toggle theme
        $response = $this->post('/api/theme/toggle');

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'theme' => 'dark'
                 ]);
    }

    /**
     * Test invalid theme handling.
     */
    public function test_handles_invalid_theme(): void
    {
        $response = $this->post('/api/theme', [
            'theme' => 'invalid'
        ]);

        $response->assertStatus(422);
    }

    /**
     * Test theme persistence in session.
     */
    public function test_theme_persists_in_session(): void
    {
        // Set theme
        $this->post('/api/theme', ['theme' => 'dark']);

        // Get theme
        $response = $this->get('/api/theme');

        $response->assertStatus(200)
                 ->assertJson([
                     'theme' => 'dark'
                 ]);
    }
}
