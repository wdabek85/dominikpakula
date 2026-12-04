<?php

/**
 * Promo Custom Post Type — biblioteka reklam (wstawek sprzedażowych) do wpisów i poradników.
 *
 * Reklamę tworzy się raz, a we wpisie wybiera ją blok „Reklama” (acf/promo).
 * Zmiana w reklamie zmienia ją we wszystkich wpisach naraz.
 *
 * Slug `promo`, a nie `ad`/`reklama`: blokery reklam ukrywają elementy
 * z takimi nazwami w klasach i atrybutach — także na froncie tej strony.
 */

namespace App\PostTypes;

add_action('init', function () {
    register_post_type('promo', [
        'labels' => [
            'name' => 'Reklamy',
            'singular_name' => 'Reklama',
            'add_new' => 'Dodaj reklamę',
            'add_new_item' => 'Dodaj nową reklamę',
            'edit_item' => 'Edytuj reklamę',
            'new_item' => 'Nowa reklama',
            'view_item' => 'Zobacz reklamę',
            'search_items' => 'Szukaj reklam',
            'not_found' => 'Nie znaleziono reklam',
            'not_found_in_trash' => 'Brak reklam w koszu',
            'all_items' => 'Wszystkie reklamy',
            'menu_name' => 'Reklamy',
        ],
        'description' => 'Wstawki sprzedażowe (voucher, newsletter, usługa) wybierane we wpisach blokiem „Reklama”.',
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-megaphone',
        'menu_position' => 26,
        'supports' => ['title'],
        'has_archive' => false,
        'rewrite' => false,
        'exclude_from_search' => true,
        'publicly_queryable' => false,
    ]);
});
