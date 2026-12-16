<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitors_see_the_public_page_not_the_login_screen(): void
    {
        $response = $this->get('/')->assertOk()->assertSee(route('login'), false);

        // Headings carry a highlight box span, so compare the page text without tags.
        $text = preg_replace('/\s+/', ' ', strip_tags($response->getContent()));
        foreach ([
            'About Us',
            'Our Approach',
            'Excellence begins with people',
            'Sophistication in every detail',
            'A house is so much more than a space',
            'Our calling is to serve',
            'Contact Us',
            'Our Services',
            'Residential Cleaning',
            'Commercial Cleaning',
            'Specialised Cleaning',
            'Bespoke Cleaning Services',
            'Our Commitment to Quality',
        ] as $heading) {
            $this->assertStringContainsString($heading, $text);
        }
    }

    public function test_every_menu_item_points_at_a_section_on_the_page(): void
    {
        $html = $this->get('/')->getContent();

        foreach (['about', 'team', 'approach', 'services', 'philosophy', 'commitment', 'contact'] as $id) {
            $this->assertStringContainsString('href="#'.$id.'"', $html);
            $this->assertStringContainsString('id="'.$id.'"', $html);
        }
    }

    public function test_the_page_has_no_small_uppercase_labels_above_headings(): void
    {
        $this->get('/')->assertDontSee('OUR STORY')->assertDontSee('/ 01');
    }

    public function test_every_service_is_listed_and_photos_are_on_disk(): void
    {
        $html = $this->get('/')->getContent();

        foreach (['Regular Cleaning', 'Deep Cleaning', 'Airbnb Cleaning', 'Office Cleaning', 'Business Cleaning', 'Professional Spaces',
            'End of Lease Cleaning', 'Post-Construction Cleaning', 'Window Cleaning', 'Oven Cleaning', 'BBQ Cleaning', 'Steam Cleaning',
            'Appliance Cleaning', 'Outdoor Cleaning', 'Bespoke Cleaning Services'] as $service) {
            $this->assertStringContainsString($service, $html);
        }

        preg_match_all('#images/services/([a-z0-9-]+\.jpg)#', $html, $m);
        $this->assertNotEmpty($m[1]);
        foreach (array_unique($m[1]) as $file) {
            $this->assertFileExists(public_path('images/services/'.$file));
        }
    }

    public function test_the_page_can_be_shown_in_spanish(): void
    {
        $this->withSession(['locale' => 'es'])->get('/')
            ->assertOk()
            ->assertSee('Contáctenos')
            ->assertSee('lang="es"', false);
    }

    public function test_the_contact_number_and_email_show_across_the_page(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('tel:0466993688', $html);
        $this->assertStringContainsString('0466 993 688', $html);
        $this->assertStringContainsString('mailto:apqcleaningservice@gmail.com', $html);
        $this->assertStringContainsString('apqcleaningservice@gmail.com', $html);
        $this->assertStringNotContainsString('hello@example.com', $html);
    }

    public function test_the_business_phone_setting_overrides_the_default_number(): void
    {
        app(Settings::class)->set('business.phone', '0400 000 000');

        $this->get('/')->assertSee('tel:0400000000', false)->assertDontSee('tel:0466993688', false);
    }

    public function test_the_sign_in_page_shows_the_contact_details(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('0466 993 688')->assertSee('apqcleaningservice@gmail.com');
    }

    public function test_about_us_is_its_own_section_and_not_the_banner_heading(): void
    {
        $html = $this->get('/')->getContent();

        preg_match('#<h1[^>]*>(.*?)</h1>#s', $html, $h1);
        $this->assertStringNotContainsString('About Us', strip_tags($h1[1]));
        $this->assertStringContainsString('Sophistication', preg_replace('/\s+/', ' ', strip_tags($h1[1])));
        $this->assertMatchesRegularExpression('#<section id="about"[^>]*aria-labelledby="about-title"#', $html);
    }

    public function test_the_footer_credits_the_web_designer_with_a_link_in_a_new_tab(): void
    {
        $html = $this->get('/')->assertSee('Site by')->getContent();

        $this->assertMatchesRegularExpression('#<a href="https://spindesign\.com\.au" target="_blank" rel="noopener"[^>]*>\s*<img src="[^"]*images/spin-logo\.png"#', $html);
        $this->assertFileExists(public_path('images/spin-logo.png'));
    }

    public function test_signed_in_users_are_still_sent_to_their_own_page(): void
    {
        $this->actingAs(User::factory()->create())->get('/')->assertRedirect(route('jobs.today'));
        $this->actingAs(User::factory()->admin()->create())->get('/')->assertRedirect(route('admin.dashboard'));
    }
}
