<?php

namespace Database\Seeders;

use App\Models\ArtWork;
use App\Models\Menu;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\SiteSetting;
use App\Models\SiteResource;
use Illuminate\Database\Seeder;

class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        $pages = collect([
            ['slug' => 'home', 'template' => 'home', 'title' => 'Aana Creative Therapy', 'hero_eyebrow' => 'Art Therapy · Mental Health · Neurodiversity', 'hero_title' => 'A space to create, express, connect.', 'hero_intro' => 'I believe that art can create a space for expression when words are difficult to find.', 'hero_image' => 'hero-art.jpg', 'seo_title' => 'Aana Creative Therapy | Create, express, connect', 'seo_description' => 'Art therapy, mental health, and neurodiversity-affirming support with Anowara Aman.'],
            ['slug' => 'about-anowara', 'template' => 'about', 'title' => 'About Anowara', 'hero_eyebrow' => 'Meet the founder', 'hero_title' => 'About Anowara', 'hero_intro' => 'Art therapist. Artist. Advocate. A person-centered approach shaped by creativity, community, and connection.', 'hero_image' => 'site-assets/images/anowara-portrait.jpg'],
            ['slug' => 'art-therapy', 'template' => 'standard', 'title' => 'Art Therapy', 'hero_eyebrow' => 'Aana Creative Therapy', 'hero_title' => 'A space to create, express, and explore what matters.', 'hero_intro' => 'Art therapy is about the process—not making a perfect product. It can offer a gentle way to explore emotions, strengths, and connection.', 'hero_image' => 'hero-art.jpg'],
            ['slug' => 'neurodiversity', 'template' => 'standard', 'title' => 'Neurodiversity', 'hero_eyebrow' => 'Aana Creative Therapy', 'hero_title' => 'Every person has their own way.', 'hero_intro' => 'Support should honor the different ways people experience and communicate with the world, rather than try to change who someone is.', 'hero_image' => 'site-assets/images/anowara-sari-portrait.jpg'],
            ['slug' => 'my-art', 'template' => 'my-art', 'title' => 'My Art', 'hero_eyebrow' => 'My Art', 'hero_title' => 'The artist in the therapist.', 'hero_intro' => 'Art has always been an important part of who I am—a way to express, explore, connect, and tell stories.', 'hero_image' => 'hero-art.jpg'],
            ['slug' => 'resources', 'template' => 'resources', 'title' => 'Resources', 'hero_eyebrow' => 'Resources', 'hero_title' => 'Ideas worth exploring.', 'hero_intro' => 'Research, reflections, and resources that support curiosity, connection, and understanding.'],
            ['slug' => 'contact', 'template' => 'contact', 'title' => 'Contact', 'hero_eyebrow' => 'A conversation begins here', 'hero_title' => 'There’s room for your story.', 'hero_intro' => 'For professional inquiries, please get in touch.'],
        ])->mapWithKeys(function (array $page) {
            $page['status'] = 'published';
            $page['published_at'] = now();
            return [$page['slug'] => Page::updateOrCreate(['slug' => $page['slug']], $page)];
        });

        $sections = [
            ['page' => 'home', 'type' => 'meet', 'eyebrow' => '01 / Meet Anowara', 'heading' => 'The person behind the practice.', 'content' => "I am Anowara Aman, MA, an art therapist, artist, mental health practitioner, and advocate. I hold a Master of Arts in Art Therapy from New York University and an Advanced Certificate in Autism Spectrum Disorder from Adelphi University.\n\nMy approach is person-centered, culturally responsive, and neurodiversity-affirming. I believe each person has their own way of experiencing, communicating, and connecting with the world.", 'image_path' => 'site-assets/images/anowara-portrait.jpg', 'image_alt' => 'Anowara Aman', 'settings' => ['cta_label' => 'Learn about Anowara', 'cta_url' => '/about-anowara']],
            ['page' => 'home', 'type' => 'art_therapy', 'eyebrow' => '02 / Art Therapy', 'heading' => 'Art is another way to speak.', 'content' => "You do not need to be an artist or have any art experience. Art therapy is about the process, not creating a perfect product.\n\nThrough art therapy and creative approaches, I support children, adolescents, adults, and families in exploring emotions, building connections, recognizing their strengths, and finding their own ways to grow.", 'settings' => ['cta_label' => 'What is art therapy?', 'cta_url' => '/art-therapy']],
            ['page' => 'home', 'type' => 'approach', 'eyebrow' => '03 / An approach rooted in respect', 'heading' => 'Every person has their own way.', 'content' => "Therapy should honor the different ways people experience and communicate with the world rather than try to change who someone is.\n\nMy aim is to help each person recognize their strengths and grow in ways that feel meaningful to them.", 'settings' => ['cta_label' => 'Explore neurodiversity', 'cta_url' => '/neurodiversity']],
            ['page' => 'home', 'type' => 'my_art', 'eyebrow' => '04 / My Art', 'heading' => 'The artist in the therapist.', 'content' => "Art has always been an important part of who I am. Long before becoming an art therapist, I experienced art as a way to express, explore, connect, and tell stories.\n\nMy own artwork is influenced by nature, culture, identity, and the vibrant visual traditions I grew up around.", 'image_path' => 'hero-art.jpg', 'image_alt' => 'Colorful watercolor artwork', 'settings' => ['cta_label' => 'Explore my art', 'cta_url' => '/my-art']],
            ['page' => 'home', 'type' => 'journey', 'eyebrow' => '05 / Professional Journey', 'heading' => 'A practice shaped by art, learning & community.', 'content' => 'Clinical experience across community, residential, and inpatient mental health settings informs Anowara’s work.', 'settings' => ['cta_label' => 'See the full journey', 'cta_url' => '/about-anowara']],
            ['page' => 'home', 'type' => 'resources', 'eyebrow' => '06 / Resources', 'heading' => 'Ideas worth exploring.', 'settings' => ['cta_label' => 'View resources', 'cta_url' => '/resources']],
            ['page' => 'about-anowara', 'type' => 'story', 'eyebrow' => 'A personal journey', 'heading' => 'Art and advocacy, together.', 'content' => "I am Anowara Aman, MA, an art therapist, artist, mental health practitioner, and advocate. My clinical experience includes working with children, adolescents, and adults across community, residential, and inpatient mental-health settings.\n\nMy approach is person-centered, culturally responsive, and neurodiversity-affirming.", 'image_path' => 'site-assets/images/anowara-portrait.jpg', 'image_alt' => 'Anowara Aman'],
            ['page' => 'about-anowara', 'type' => 'philosophy', 'eyebrow' => 'My philosophy', 'heading' => 'Support should help each person recognize their strengths.', 'content' => 'I believe the creative process can be a way to communicate, connect, and grow. Each person’s experience is respected and centered in the work.'],
            ['page' => 'art-therapy', 'type' => 'primary', 'eyebrow' => 'A thoughtful approach', 'heading' => 'A space that honors your experience.', 'content' => 'Art therapy is about the process—not making a perfect product. It can be a gentle way to explore emotions, strengths, and connection.\n\nEvery relationship begins with curiosity, respect, and a commitment to making room for each person’s own way of being in the world.', 'settings' => ['cta_label' => 'Start a conversation', 'cta_url' => '/contact']],
            ['page' => 'neurodiversity', 'type' => 'primary', 'eyebrow' => 'A thoughtful approach', 'heading' => 'A space that honors your experience.', 'content' => 'Support should honor the different ways people experience and communicate with the world, rather than try to change who someone is.\n\nEvery relationship begins with curiosity, respect, and a commitment to making room for each person’s own way of being in the world.', 'settings' => ['cta_label' => 'Start a conversation', 'cta_url' => '/contact']],
            ['page' => 'my-art', 'type' => 'intro', 'eyebrow' => 'My practice', 'heading' => 'Creative work that tells stories.', 'content' => 'My own artwork is influenced by nature, culture, identity, and the vibrant visual traditions I grew up around.'],
        ];

        foreach ($sections as $order => $section) {
            $page = $pages->get($section['page']);
            unset($section['page']);
            PageSection::updateOrCreate(['page_id' => $page->id, 'type' => $section['type']], array_merge($section, ['page_id' => $page->id, 'sort_order' => $order]));
        }

        foreach ([
            ['group' => 'general', 'key' => 'site_name', 'value' => 'Aana Creative Therapy', 'type' => 'text'],
            ['group' => 'general', 'key' => 'default_seo_description', 'value' => 'Art therapy, mental health, and neurodiversity-affirming support.', 'type' => 'textarea'],
            ['group' => 'seo', 'key' => 'default_og_title', 'value' => 'Aana Creative Therapy | Art Therapy, Mental Health & Neurodiversity', 'type' => 'text'],
            ['group' => 'seo', 'key' => 'default_og_description', 'value' => 'A creative, person-centered space for art therapy, mental health, and neurodiversity-affirming support.', 'type' => 'textarea'],
            ['group' => 'seo', 'key' => 'default_social_image', 'value' => 'hero-art.jpg', 'type' => 'image'],
            ['group' => 'contact', 'key' => 'contact_email', 'value' => 'aaa10544@nyu.edu', 'type' => 'email'],
            ['group' => 'contact', 'key' => 'contact_phone', 'value' => '+1 (347) 259-0233', 'type' => 'text'],
            ['group' => 'contact', 'key' => 'contact_address', 'value' => 'Bellerose, New York', 'type' => 'text'],
            ['group' => 'social', 'key' => 'linkedin_url', 'value' => '', 'type' => 'url'],
            ['group' => 'social', 'key' => 'instagram_url', 'value' => '', 'type' => 'url'],
            ['group' => 'social', 'key' => 'facebook_url', 'value' => '', 'type' => 'url'],
            ['group' => 'social', 'key' => 'youtube_url', 'value' => '', 'type' => 'url'],
            ['group' => 'tracking', 'key' => 'google_analytics_id', 'value' => '', 'type' => 'text'],
            ['group' => 'tracking', 'key' => 'google_tag_manager_id', 'value' => '', 'type' => 'text'],
            ['group' => 'tracking', 'key' => 'meta_pixel_id', 'value' => '', 'type' => 'text'],
        ] as $setting) {
            SiteSetting::updateOrCreate(['key' => $setting['key']], $setting);
        }

        $primary = Menu::updateOrCreate(['location' => 'primary'], ['name' => 'Primary navigation', 'is_active' => true]);
        $footer = Menu::updateOrCreate(['location' => 'footer'], ['name' => 'Footer navigation', 'is_active' => true]);
        foreach (['home' => 'Home', 'about-anowara' => 'About Anowara', 'art-therapy' => 'Art Therapy', 'neurodiversity' => 'Neurodiversity', 'my-art' => 'My Art', 'resources' => 'Resources', 'contact' => 'Contact'] as $order => $label) {
            $page = $pages->get($order);
            foreach ([$primary, $footer] as $menu) {
                $menu->items()->updateOrCreate(['page_id' => $page->id], ['label' => $label, 'url' => $order === 'home' ? '/' : "/{$order}", 'sort_order' => array_search($order, array_keys(['home' => 'Home', 'about-anowara' => 'About Anowara', 'art-therapy' => 'Art Therapy', 'neurodiversity' => 'Neurodiversity', 'my-art' => 'My Art', 'resources' => 'Resources', 'contact' => 'Contact']), true), 'is_visible' => true]);
            }
        }

        SiteResource::updateOrCreate(['slug' => 'a-picture-worth-a-thousand-words'], [
            'title' => 'A Picture Worth a Thousand Words',
            'excerpt' => 'Art Therapy Supporting Autonomy and Individuation in Non-Speaking Autistic Adults. Master’s thesis, 2026.',
            'category' => 'Research',
            'status' => 'published',
            'published_at' => now(),
        ]);

        ArtWork::updateOrCreate(['slug' => 'watercolor-expression'], [
            'title' => 'Watercolor Expression',
            'description' => 'A selection from Anowara’s evolving visual practice.',
            'image_path' => 'site-assets/images/anowara-sari-detail.jpg',
            'alt_text' => 'Colorful artwork inspired by nature and identity.',
            'sort_order' => 1,
            'status' => 'published',
            'published_at' => now(),
        ]);

        foreach ([
            ['slug' => 'abstract-river', 'title' => 'Rhythm of Water', 'image_path' => 'artworks/abstract-river.jpeg', 'alt_text' => 'A vivid abstract composition with flowing teal, yellow, and red forms.', 'description' => 'A vivid abstract composition with flowing teal, yellow, and red forms.', 'category' => 'Abstract painting', 'sort_order' => 1],
            ['slug' => 'line-figure', 'title' => 'Ink Figure Study', 'image_path' => 'artworks/line-figure.jpeg', 'alt_text' => 'A black-and-white figure study built from pattern, gesture, and negative space.', 'description' => 'A black-and-white figure study built from pattern, gesture, and negative space.', 'category' => 'Ink on paper', 'sort_order' => 2],
            ['slug' => 'collective-portrait', 'title' => 'Gathering', 'image_path' => 'artworks/collective-portrait.jpeg', 'alt_text' => 'A colorful collective portrait that celebrates identity, community, and connection.', 'description' => 'A colorful collective portrait that celebrates identity, community, and connection.', 'category' => 'Mixed media', 'sort_order' => 3],
            ['slug' => 'color-study', 'title' => 'Color Study', 'image_path' => 'artworks/color-study.jpeg', 'alt_text' => 'A bright study in layered color, symbol, and expressive line.', 'description' => 'A bright study in layered color, symbol, and expressive line.', 'category' => 'Acrylic on canvas', 'sort_order' => 4],
            ['slug' => 'winter-house', 'title' => 'Winter House', 'image_path' => 'artworks/winter-house.jpeg', 'alt_text' => 'A quiet watercolor scene of a house, trees, and a solitary figure.', 'description' => 'A quiet watercolor scene of a house, trees, and a solitary figure.', 'category' => 'Watercolor', 'sort_order' => 5],
        ] as $artwork) {
            ArtWork::updateOrCreate(['slug' => $artwork['slug']], array_merge($artwork, [
                'status' => 'published',
                'published_at' => now(),
            ]));
        }
    }
}
