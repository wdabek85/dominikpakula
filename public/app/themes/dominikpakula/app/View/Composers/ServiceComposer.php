<?php

namespace App\View\Composers;

use App\Services\ServiceCatalog;
use Roots\Acorn\View\Composer;

class ServiceComposer extends Composer
{
    protected static $views = [
        'single-service',
    ];

    public function with(): array
    {
        $thumbId = \get_post_thumbnail_id();
        $image = $thumbId ? (wp_get_attachment_image_url($thumbId, 'large') ?: '') : '';
        $imageAlt = $thumbId ? (get_post_meta($thumbId, '_wp_attachment_image_alt', true) ?: '') : '';

        $sidebarTitle = \get_field('service_sidebar_title') ?: get_the_title();
        $sidebarDescription = \get_field('service_sidebar_description') ?: '';
        $price = \get_field('service_price') ?: '';
        $breadcrumbParent = $this->breadcrumbParent();
        $b2b = ServiceCatalog::isB2b((int) get_the_ID());

        // Overlay nad zdjęciem usługi (ikona + tekst) — pola ACF z fallbackiem.
        $heroIconRaw = \get_field('service_hero_icon');
        $heroIcon = is_array($heroIconRaw) ? ($heroIconRaw['url'] ?? '') : '';
        $heroIconAlt = is_array($heroIconRaw) ? ($heroIconRaw['alt'] ?? '') : '';
        $heroCaption = \get_field('service_hero_caption') ?: "Indywidualna stylizacja dopasowana\ndo Twojego stylu życia";

        return [
            'image' => $image,
            'imageAlt' => $imageAlt,
            'sidebarTitle' => $sidebarTitle,
            'sidebarDescription' => $sidebarDescription,
            'price' => $price,
            // „Wycena indywidualna” zamiast kwoty — mniejsza czcionka, bez etykiety „cena usługi”
            'priceIsText' => $price !== '' && ! preg_match('/\d/', $price),
            'b2b' => $b2b,
            'ctaLabel' => trim((string) \get_field('service_cta_label')),
            'ctaNote' => trim((string) \get_field('service_cta_note')),
            'perk' => trim((string) \get_field('service_perk')),
            'topics' => $this->topics(),
            'heroIcon' => $heroIcon,
            'heroIconAlt' => $heroIconAlt,
            'heroCaption' => $heroCaption,
            'includedHeading' => \get_field('service_included_heading') ?: 'W cenie znajdziesz',
            'includedItems' => $this->includedItems($b2b),
            'sidebarTestimonial' => $this->sidebarTestimonial(),
            // Usługi główne mają pełną listę „Inne usługi” pod treścią (sections/service/related),
            // więc skrót w sidebarze zostaje tylko na podstronach miast.
            'relatedServices' => $breadcrumbParent ? $this->relatedServices() : [],
            'breadcrumbParent' => $breadcrumbParent,
        ];
    }

    /**
     * Powiązane tematy bloga — pole tekstowe, jeden temat w wierszu.
     *
     * @return string[]
     */
    protected function topics(): array
    {
        $lines = preg_split('/\R/u', (string) \get_field('service_topics')) ?: [];

        return array_values(array_filter(array_map('trim', $lines)));
    }

    /**
     * Rodzic w breadcrumbs — gdy usługa jest podstroną innej usługi.
     */
    protected function breadcrumbParent(): ?array
    {
        $parentId = \wp_get_post_parent_id(get_the_ID());

        if (! $parentId) {
            return null;
        }

        return [
            'title' => get_the_title($parentId),
            'url' => get_permalink($parentId),
        ];
    }

    protected function sidebarTestimonial(): ?array
    {
        $posts = get_posts([
            'post_type' => 'testimonial',
            'posts_per_page' => 1,
            'orderby' => 'date',
            'order' => 'DESC',
            'post_status' => 'publish',
        ]);

        if (! $posts) {
            return null;
        }

        $post = $posts[0];
        $thumbId = \get_post_thumbnail_id($post->ID);

        return [
            'quote' => \get_field('testimonial_quote', $post->ID) ?: '',
            'author' => get_the_title($post->ID),
            'service' => \get_field('testimonial_service', $post->ID) ?: '',
            'image' => $thumbId ? (wp_get_attachment_image_url($thumbId, 'medium') ?: '') : '',
        ];
    }

    protected function relatedServices(): array
    {
        $currentId = get_the_ID();
        // Na podstronie (np. miasto) pomijamy też usługę-rodzica — to ta sama usługa.
        $exclude = array_filter([$currentId, $currentId ? wp_get_post_parent_id($currentId) : 0]);

        $posts = get_posts([
            'post_type' => 'service',
            'posts_per_page' => 3,
            'post_parent' => 0, // tylko usługi główne — podstrony ukryte z panelu
            'post__not_in' => $exclude,
            'orderby' => 'menu_order',
            'order' => 'ASC',
            'post_status' => 'publish',
            'update_post_term_cache' => false,
        ]);

        if ($posts) {
            $ids = wp_list_pluck($posts, 'ID');
            update_post_thumbnail_cache(new \WP_Query(['post__in' => $ids, 'post_type' => 'service', 'posts_per_page' => -1]));

            $items = [];
            foreach ($posts as $post) {
                $thumbId = \get_post_thumbnail_id($post->ID);
                $items[] = [
                    'title' => get_the_title($post->ID),
                    'url' => get_permalink($post->ID),
                    'image' => $thumbId ? (wp_get_attachment_image_url($thumbId, 'thumbnail') ?: '') : '',
                ];
            }

            return $items;
        }

        return [];
    }

    // ACF repeater `service_included_items` (z polem `service_included_item`)
    // z fallbackiem hardcoded dla usług bez wpisanych pozycji (poza usługami dla firm).
    protected function includedItems(bool $b2b): array
    {
        $rows = \get_field('service_included_items') ?: [];

        if ($rows && is_array($rows)) {
            $items = [];
            foreach ($rows as $row) {
                $val = is_array($row) ? ($row['service_included_item'] ?? '') : (string) $row;
                if ($val !== '') {
                    $items[] = $val;
                }
            }
            if ($items) {
                return $items;
            }
        }

        if ($b2b) {
            return [];
        }

        // Defaults dla usługi stylistycznej.
        return [
            'Konsultacja 1-1 (60 min)',
            'Plan stylizacji dopasowany do Ciebie',
            'Konkretne propozycje zakupowe',
            'Wsparcie e-mailowe przez 14 dni',
        ];
    }
}
