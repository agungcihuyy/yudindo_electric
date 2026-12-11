<?php

namespace Tests\Feature;

use Tests\TestCase;

class UniversalNavbarTest extends TestCase
{
    /**
     * @return array<string, array<string, string>>
     */
    private function adminSession(): array
    {
        return [
            'yudindo.admin' => [
                'name' => 'Rama Yudindo',
                'email' => 'admin@yudindo.id',
                'logged_in_at' => now()->toIso8601String(),
            ],
        ];
    }

    public function test_home_and_shop_pages_hide_theme_toggle_and_keep_language_preferences(): void
    {
        foreach (['/', '/shop', '/belanja'] as $uri) {
            $this->get($uri)
                ->assertOk()
                ->assertDontSee("localStorage.getItem('yudindo_theme')", false)
                ->assertDontSee('$store.prefs.toggleTheme()', false)
                ->assertSee("document.documentElement.classList.remove('dark')", false)
                ->assertSee("localStorage.getItem('yudindo_lang')", false)
                ->assertSee('aria-label="Bahasa Indonesia"', false)
                ->assertSee('aria-label="English"', false);
        }
    }

    public function test_login_page_retains_theme_and_language_preferences(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee("localStorage.getItem('yudindo_theme')", false)
            ->assertSee('$store.prefs.toggleTheme()', false)
            ->assertSee("localStorage.getItem('yudindo_lang')", false)
            ->assertSee('aria-label="Bahasa Indonesia"', false)
            ->assertSee('aria-label="English"', false);
    }

    public function test_login_page_does_not_render_the_marketing_navbar(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertDontSee('data-nav-sections', false)
            ->assertDontSee('navbarState()', false)
            ->assertDontSee('id="navbar-mobile-menu"', false)
            ->assertSee('aria-label="Bahasa Indonesia"', false)
            ->assertSee('aria-label="English"', false);
    }

    public function test_admin_dashboard_exposes_the_shared_preferences_and_site_link(): void
    {
        $this->withSession($this->adminSession())
            ->get('/dashboard')
            ->assertOk()
            ->assertSee("localStorage.getItem('yudindo_theme')", false)
            ->assertSee("localStorage.getItem('yudindo_lang')", false)
            ->assertSee('aria-label="Bahasa Indonesia"', false)
            ->assertSee('aria-label="English"', false)
            ->assertSee('Lihat Situs')
            ->assertSee(route('home'), false);
    }
}
