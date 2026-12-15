<?php

namespace App\View\Composers;

use App\Services\ServiceCatalog;
use Roots\Acorn\View\Composer;

class NavigationComposer extends Composer
{
    protected static $views = [
        'sections.header',
        'sections.header.nav-desktop',
        'sections.header.nav-mobile',
        'sections.footer',
        // Puste stany (404, wyszukiwarka bez wyników) korzystają z tych samych
        // danych: pozycji menu na skróty i listy usług.
        'sections.not-found.*',
    ];

    public function with(): array
    {
        $primaryItems = $this->menuItems('primary_navigation');

        return [
            'navServices' => $this->services(),
            'navBlog' => $this->postsForNav('post', 3),
            'navGuides' => $this->postsForNav('guide', 3),
            'footerMenu' => $this->menuForLocation('footer_navigation'),
            'footerInfoMenu' => $this->menuForLocation('footer_info_navigation'),
            'footerCities' => $this->cityLinks(),
            'headerTransparent' => $this->startsWithVoucherHero(),
            'primaryMenuItems' => $primaryItems,
            'primaryLastItemId' => $this->lastTopLevelId($primaryItems),
        ];
    }

    /**
     * Przezroczysty nagłówek leży na tle hero — tylko gdy stronę otwiera blok,
     * który ma na niego zostawione miejsce (voucher-hero).
     */
    protected function startsWithVoucherHero(): bool
    {
        if (! is_page()) {
            return false;
        }

        $content = (string) get_post_field('post_content', get_queried_object_id());

        return str_starts_with(ltrim($content), '<!-- wp:acf/voucher-hero ');
    }

    /**
     * Surowe pozycje menu dla lokalizacji — używane przez nav-desktop i nav-mobile.
     */
    protected function menuItems(string $location): array
    {
        $menuId = get_nav_menu_locations()[$location] ?? 0;

        if (! $menuId) {
            return [];
        }

        return wp_get_nav_menu_items($menuId) ?: [];
    }

    /**
     * ID ostatniej pozycji pierwszego poziomu — chowana na tabletach w poziomie,
     * gdzie desktopowa nawigacja nie mieści się w jednym rzędzie.
     */
    protected function lastTopLevelId(array $items): int
    {
        $topLevel = array_values(array_filter($items, fn ($item) => ! $item->menu_item_parent));

        if (! $topLevel) {
            return 0;
        }

        return (int) end($topLevel)->ID;
    }

    protected function menuForLocation(string $location): array
    {
        $locations = get_nav_menu_locations();
        $menuId = $locations[$location] ?? 0;

        if (! $menuId) {
            return [];
        }

        $items = wp_get_nav_menu_items($menuId);
        if (! $items) {
            return [];
        }

        $current = home_url(add_query_arg(null, null));

        $links = [];
        foreach ($items as $item) {
            $links[] = [
                'label' => $item->title,
                'url' => $item->url,
                'target' => $item->target ?: '_self',
                'isCurrent' => untrailingslashit($item->url) === untrailingslashit($current),
            ];
        }

        return $links;
    }

    /**
     * Podstrony miast do stopki: „Stylista męski Kraków” → permalink.
     * Nowe miasto (podstrona usługi) pojawia się tu automatycznie.
     */
    protected function cityLinks(): array
    {
        $current = untrailingslashit(home_url(add_query_arg(null, null)));

        return array_map(function (int $id) use ($current) {
            $url = get_permalink($id);

            return [
                'label' => 'Stylista męski ' . ServiceCatalog::cityName($id),
                'url' => $url,
                'target' => '_self',
                'isCurrent' => untrailingslashit($url) === $current,
            ];
        }, ServiceCatalog::cityIds());
    }

    protected function services(): array
    {
        $services = get_posts([
            'post_type' => 'service',
            'posts_per_page' => -1,
            'post_parent' => 0, // tylko usługi główne — podstrony (dzieci) ukryte z nawigacji
            'orderby' => 'menu_order',
            'order' => 'ASC',
            'post_status' => 'publish',
            'update_post_term_cache' => false,
        ]);

        if (! $services) {
            return [];
        }

        $ids = wp_list_pluck($services, 'ID');
        update_post_thumbnail_cache(new \WP_Query(['post__in' => $ids, 'post_type' => 'service', 'posts_per_page' => -1]));
        update_meta_cache('post', $ids);

        $items = [];
        foreach ($services as $service) {
            $thumbId = \get_post_thumbnail_id($service->ID);
            $items[] = [
                'title' => get_the_title($service->ID),
                'url' => get_permalink($service->ID),
                'image' => $thumbId ? (wp_get_attachment_image_url($thumbId, 'large') ?: '') : '',
                'imageAlt' => $this->imageAlt((int) $thumbId, get_the_title($service->ID)),
                'description' => \get_field('service_sidebar_description', $service->ID) ?: '',
            ];
        }

        return $items;
    }

    protected function postsForNav(string $postType, int $limit): array
    {
        $posts = get_posts([
            'post_type' => $postType,
            'posts_per_page' => $limit,
            'orderby' => 'date',
            'order' => 'DESC',
            'post_status' => 'publish',
            'update_post_term_cache' => false,
        ]);

        if (! $posts) {
            return [];
        }

        $ids = wp_list_pluck($posts, 'ID');
        update_post_thumbnail_cache(new \WP_Query(['post__in' => $ids, 'post_type' => $postType, 'posts_per_page' => -1]));

        $items = [];
        foreach ($posts as $post) {
            $thumbId = \get_post_thumbnail_id($post->ID);
            $excerpt = $post->post_excerpt !== ''
                ? wp_trim_words($post->post_excerpt, 16, '…')
                : wp_trim_words(strip_shortcodes($post->post_content), 16, '…');

            $items[] = [
                'title' => get_the_title($post->ID),
                'url' => get_permalink($post->ID),
                'image' => $thumbId ? (wp_get_attachment_image_url($thumbId, 'medium') ?: '') : '',
                'imageAlt' => $this->imageAlt((int) $thumbId, get_the_title($post->ID)),
                'excerpt' => $excerpt,
            ];
        }

        return $items;
    }

    /**
     * Alt z biblioteki mediów; gdy pusty — tytuł wpisu/usługi (decode, bo get_the_title zwraca encje).
     */
    protected function imageAlt(int $thumbId, string $fallback): string
    {
        $alt = $thumbId ? trim((string) get_post_meta($thumbId, '_wp_attachment_image_alt', true)) : '';

        return $alt !== '' ? $alt : html_entity_decode(wp_strip_all_tags($fallback), ENT_QUOTES, 'UTF-8');
    }
}
