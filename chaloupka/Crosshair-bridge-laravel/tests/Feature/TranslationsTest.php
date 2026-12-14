<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class TranslationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_pages_receive_the_texts_of_the_current_language()
    {
        $this->get(route('login'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('locale', 'cs')
                ->where('translations.Log in', 'Přihlásit se'),
            );
    }

    public function test_pages_receive_no_translations_for_a_language_without_a_file()
    {
        app()->setLocale('en');

        $this->get(route('login'))
            ->assertInertia(fn (Assert $page) => $page
                ->where('locale', 'en')
                ->where('translations', []),
            );
    }
}
