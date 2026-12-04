<?php
/**
 * Biblioteka reklam (CPT promo) + wstawki w prezentowniku.
 *
 * 1. Importuje 2 zdjęcia z migrations/assets (raz).
 * 2. Zakłada / aktualizuje 3 reklamy z Figmy: Voucher, Newsletter, Usługa (po slugu).
 *    Istniejących reklam NIE nadpisuje (treść mogła być zmieniona w panelu) — chyba że `force`.
 * 3. Wstawia blok „Reklama” do wpisu prezentownik-dla-mezczyzn-2026 po sekcjach
 *    „do 200 zł” (voucher), „do 500 zł” (newsletter), „do 800 zł” (usługa).
 *    Pomija, jeśli we wpisie jest już jakikolwiek blok acf/promo. Kopia treści w meta.
 *
 *   wp eval-file migrations/2026-12-04-reklamy.php dry     # podgląd
 *   wp eval-file migrations/2026-12-04-reklamy.php
 *   wp eval-file migrations/2026-12-04-reklamy.php force   # nadpisz pola reklam treścią z Figmy
 */

require_once __DIR__ . '/lib/blocks.php';

$dry = in_array('dry', $args ?? [], true);
$force = in_array('force', $args ?? [], true);

if (! post_type_exists('promo')) {
    WP_CLI::error('Brak CPT promo — najpierw wdroż kod motywu (git pull).');
}

/** ID załącznika po nazwie pliku; import z migrations/assets, gdy go nie ma. */
$image = function (string $file, string $title, string $alt) use ($dry): int {
    global $wpdb;
    $id = (int) $wpdb->get_var($wpdb->prepare(
        "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value LIKE %s ORDER BY post_id LIMIT 1",
        '%/' . $wpdb->esc_like($file)
    ));
    if ($id || $dry) {
        WP_CLI::log($id ? "Zdjęcie {$file}: ID {$id}" : "[dry] zaimportowałbym {$file}");
        return $id;
    }
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';
    $tmp = wp_tempnam($file);
    copy(__DIR__ . '/assets/' . $file, $tmp);
    $id = media_handle_sideload(['name' => $file, 'tmp_name' => $tmp], 0, $title);
    if (is_wp_error($id)) {
        WP_CLI::error('Import zdjęcia: ' . $id->get_error_message());
    }
    update_post_meta($id, '_wp_attachment_image_alt', $alt);
    WP_CLI::log("Zaimportowano {$file} (ID {$id})");
    return (int) $id;
};

$serviceIds = array_values(array_filter([
    \App\Services\ServiceCatalog::idByPath('zakupy-ze-stylista'),
    \App\Services\ServiceCatalog::idByPath('zakupy-online'),
]));
if (count($serviceIds) !== 2) {
    WP_CLI::warning('Nie znaleziono obu usług (zakupy-ze-stylista, zakupy-online) — reklama Usługa dostanie tylko te, które są.');
}

$promos = [
    'voucher-na-styliste' => [
        'title' => 'Voucher na stylistę',
        'fields' => [
            'promo_type' => 'voucher',
            'promo_eyebrow' => 'Prezent, który nie trafi do szuflady',
            'promo_title' => 'Nie wiesz, co wybrać? Podaruj voucher na stylistę',
            'promo_text' => 'Voucher na konkretną usługę: od stylizacji okazjonalnej po przegląd szafy i wspólne zakupy. Obdarowany sam wybiera termin, a voucher jest ważny 12 miesięcy.',
            'promo_image' => fn () => $image('reklama-voucher-reka.webp', 'Ręka z voucherem na stylistę', 'Dłoń trzymająca voucher na usługę stylisty Dominika Pakuły'),
            'promo_button_label' => 'Wybierz voucher',
            'promo_note' => "PDF do 23 grudnia, koperta do 18 grudnia\n30 dni gwarancji zwrotu",
        ],
    ],
    'newsletter' => [
        'title' => 'Newsletter — kolejny prezentownik',
        'fields' => [
            'promo_type' => 'newsletter',
            'promo_eyebrow' => 'Newsletter',
            'promo_title' => 'Kolejny prezentownik trafi prosto do Twojej skrzynki',
            'promo_text' => 'Raz w miesiącu: porady o stylu i odpowiedzi na Wasze pytania. Bez spamu.',
            'promo_button_label' => 'Zapisz się',
        ],
    ],
    'zakupy-ze-stylista' => [
        'title' => 'Usługa — zakupy ze stylistą',
        'fields' => [
            'promo_type' => 'service',
            'promo_eyebrow' => 'A dla siebie?',
            'promo_title' => 'Zakupy ze stylistą zamiast kupowania w ciemno',
            'promo_text' => 'Idziemy razem do sklepów albo działamy zdalnie: wysyłam linki, dobieram rozmiary i składam gotowe zestawy.',
            'promo_image' => fn () => $image('reklama-usluga-dominik.webp', 'Dominik Pakuła — zakupy ze stylistą', 'Dominik Pakuła, stylista męski, z tabletem na fotelu'),
            'promo_services' => $serviceIds,
            'promo_button_label' => 'Umów bezpłatną rozmowę',
            'promo_note' => 'Pierwsza rozmowa jest bezpłatna',
        ],
    ],
];

$fieldKeys = [];
foreach (acf_get_fields('group_promo') ?: [] as $f) {
    $fieldKeys[$f['name']] = $f['key'];
}
if (! $fieldKeys) {
    WP_CLI::error('Brak grupy pól group_promo (acf-json).');
}

$ids = [];
foreach ($promos as $slug => $promo) {
    $existing = get_page_by_path($slug, OBJECT, 'promo');
    if ($existing && ! $force) {
        $ids[$slug] = (int) $existing->ID;
        WP_CLI::log("Reklama {$slug}: istnieje (ID {$existing->ID}), bez zmian");
        continue;
    }
    if ($dry) {
        WP_CLI::log("[dry] " . ($existing ? 'nadpisałbym' : 'utworzyłbym') . " reklamę {$slug}");
        $ids[$slug] = $existing ? (int) $existing->ID : 0;
        continue;
    }
    $id = $existing ? (int) $existing->ID : wp_insert_post(wp_slash([
        'post_type' => 'promo',
        'post_status' => 'publish',
        'post_title' => $promo['title'],
        'post_name' => $slug,
    ]), true);
    if (is_wp_error($id)) {
        WP_CLI::error("Reklama {$slug}: " . $id->get_error_message());
    }
    foreach ($promo['fields'] as $name => $value) {
        update_field($fieldKeys[$name], is_callable($value) ? $value() : $value, $id);
    }
    $ids[$slug] = (int) $id;
    WP_CLI::log("Reklama {$slug}: zapisana (ID {$id})");
}

// --- Wstawki w prezentowniku ---
$post = get_page_by_path('prezentownik-dla-mezczyzn-2026', OBJECT, 'post');
if (! $post) {
    WP_CLI::warning('Brak wpisu prezentownik-dla-mezczyzn-2026 — pomijam wstawki.');
    return;
}
if (has_block('acf/promo', $post)) {
    WP_CLI::success("Prezentownik (ID {$post->ID}) ma już bloki Reklama — bez zmian.");
    return;
}

$after = [200 => 'voucher-na-styliste', 500 => 'newsletter', 800 => 'zakupy-ze-stylista'];
$blocks = parse_blocks($post->post_content);
$out = [];
$inserted = 0;
foreach ($blocks as $block) {
    $out[] = $block;
    if (($block['blockName'] ?? '') !== 'acf/lookbook-section') {
        continue;
    }
    $title = (string) ($block['attrs']['data']['lookbook_title'] ?? '');
    if (preg_match('/do\s+(\d+)\s*zł/iu', $title, $m) && isset($after[(int) $m[1]])) {
        $slug = $after[(int) $m[1]];
        $out[] = ['blockName' => null, 'attrs' => [], 'innerBlocks' => [], 'innerHTML' => "\n\n", 'innerContent' => ["\n\n"]];
        $out[] = parse_blocks(mig_block('promo', ['promo_block_item' => $ids[$slug]]))[0];
        $inserted++;
        WP_CLI::log("Wstawka {$slug} po sekcji „{$title}”");
    }
}
if ($inserted !== 3) {
    WP_CLI::error("Znaleziono {$inserted}/3 miejsc na wstawki — sprawdź tytuły sekcji lookbook. Nic nie zapisano.");
}
if ($dry) {
    WP_CLI::success('[dry] Nic nie zapisano.');
    return;
}

update_post_meta($post->ID, '_backup_before_promo_20261204', wp_slash($post->post_content));
$result = wp_update_post(wp_slash(['ID' => $post->ID, 'post_content' => serialize_blocks($out)]), true);
if (is_wp_error($result)) {
    WP_CLI::error($result->get_error_message());
}
WP_CLI::success("Prezentownik (ID {$post->ID}): 3 wstawki dodane. Kopia treści w meta _backup_before_promo_20261204.");
