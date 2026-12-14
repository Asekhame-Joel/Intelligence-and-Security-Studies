<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PagesTest extends TestCase
{
    public static function pages(): array
    {
        return [
            'home' => ['/', 'Department of Intelligence &amp; Security Studies'],
            'about' => ['/about', 'About the Department'],
            'academics' => ['/academics', 'B.Sc. Programme'],
            'admissions' => ['/admissions', 'Admissions'],
            'research' => ['/research', 'Research &amp; Innovation'],
            'faculty' => ['/faculty', 'Faculty &amp; Staff'],
            'news' => ['/news', 'News &amp; Events'],
            'student-experience' => ['/student-experience', 'Student Experience'],
            'contact' => ['/contact', 'Contact'],
        ];
    }

    #[DataProvider('pages')]
    public function test_page_renders(string $uri, string $title): void
    {
        $this->get($uri)
            ->assertOk()
            ->assertSee("<title>{$title}", false)
            ->assertSee('class="site-header"', false)
            ->assertSee('class="site-footer"', false)
            ->assertDontSee('.html"', false);
    }

    public function test_current_page_is_marked_active_in_navigation(): void
    {
        $this->get('/about')
            ->assertSee('aria-current="page" class="nav-link active" data-status="active" href="'.route('about').'"', false);

        $this->get('/research')
            ->assertDontSee('class="nav-link active" data-status="active" href="'.route('about').'"', false);
    }

    public function test_old_html_addresses_redirect(): void
    {
        $this->get('/about.html')->assertRedirect('/about')->assertStatus(301);
        $this->get('/index.html')->assertRedirect('/')->assertStatus(301);
    }
}
