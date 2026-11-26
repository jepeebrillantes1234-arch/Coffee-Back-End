<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicLegalPagesTest extends TestCase
{
    public function test_legal_pages_are_public_and_show_their_titles_and_contact_email(): void
    {
        $pages = [
            ['route' => 'legal.privacy-policy', 'title' => 'Privacy Policy'],
            ['route' => 'legal.terms-of-service', 'title' => 'Terms of Service'],
            ['route' => 'legal.data-deletion', 'title' => 'Data Deletion Instructions'],
        ];

        foreach ($pages as $page) {
            $this->get(route($page['route']))
                ->assertOk()
                ->assertSee($page['title'])
                ->assertSee('jepeebrillantes1234@gmail.com');
        }
    }

    public function test_each_legal_page_links_to_all_three_named_routes(): void
    {
        $legalRoutes = [
            'legal.privacy-policy',
            'legal.terms-of-service',
            'legal.data-deletion',
        ];

        foreach ($legalRoutes as $pageRoute) {
            $response = $this->get(route($pageRoute))->assertOk();

            foreach ($legalRoutes as $linkedRoute) {
                $response->assertSee(route($linkedRoute), false);
            }
        }
    }
}
