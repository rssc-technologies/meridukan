<?php

namespace Database\Seeders;

use App\Models\BasicPage;
use Illuminate\Database\Seeder;

class BasicPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pages = [
            [
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'content' => 'This is the default privacy policy content for MeriDukan.',
            ],
            [
                'title' => 'Terms & Conditions',
                'slug' => 'terms-conditions',
                'content' => 'This is the default terms and conditions content for MeriDukan.',
            ],
            [
                'title' => 'FAQ',
                'slug' => 'faq',
                'content' => 'This is the default FAQ content for MeriDukan.',
            ],
            [
                'title' => 'Help',
                'slug' => 'help',
                'content' => 'This is the default help content for MeriDukan.',
            ],
            [
                'title' => 'About Us',
                'slug' => 'about-us',
                'content' => 'This is the default about us content for MeriDukan.',
            ],
        ];

        foreach ($pages as $page) {
            BasicPage::updateOrCreate(
                ['slug' => $page['slug']],
                [
                    'title' => $page['title'],
                    'content' => $page['content'],
                    'meta_title' => $page['title'],
                    'meta_description' => $page['title'].' page',
                    'status' => BasicPage::STATUS_ACTIVE_TEXT,
                    'is_active' => true,
                ]
            );
        }
    }
}
