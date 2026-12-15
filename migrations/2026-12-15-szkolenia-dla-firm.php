<?php

/**
 * Podstrona usługi „Szkolenia dla firm” (/uslugi/szkolenia-dla-firm/) + import 2 zdjęć z assets/,
 * oferta na stronie Voucher → „Wszystkie z voucherem” (bez usług dla firm).
 *
 * Istniejącej podstrony nie nadpisuje. Użycie: wp eval-file migrations/2026-12-15-szkolenia-dla-firm.php [dry]
 */

$dry = in_array('dry', $args ?? [], true);

$attachment = function (string $file): int {
    global $wpdb;

    return (int) $wpdb->get_var($wpdb->prepare(
        "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value LIKE %s LIMIT 1",
        '%/' . $wpdb->esc_like($file)
    ));
};

// Strona Voucher: tylko usługi, na które można kupić voucher
$voucher = get_page_by_path('voucher');
if ($voucher) {
    $blocks = parse_blocks($voucher->post_content);
    $changed = 0;
    foreach ($blocks as &$b) {
        if ($b['blockName'] === 'acf/offer' && ($b['attrs']['data']['offer_source'] ?? '') === 'all') {
            $b['attrs']['data']['offer_source'] = 'voucher';
            $changed++;
        }
    }
    unset($b);
    if ($changed && ! $dry) {
        wp_update_post(wp_slash(['ID' => $voucher->ID, 'post_content' => serialize_blocks($blocks)]));
    }
    echo "Voucher: bloki oferty przełączone: {$changed}\n";
}

if ($existing = get_page_by_path('szkolenia-dla-firm', OBJECT, 'service')) {
    echo "Podstrona już istnieje (ID {$existing->ID}) — pomijam.\n";

    return;
}

$iconBenefit = $attachment('wieszak.png');
$iconService = $attachment('jasne-zasady-stylu.png');
$author = (int) (get_page_by_path('zakupy-online', OBJECT, 'service')->post_author ?? 1);

if (! $iconBenefit || ! $iconService) {
    echo "Brak ikon wieszak.png / jasne-zasady-stylu.png w mediach — przerywam.\n";

    return;
}

if ($dry) {
    echo "Utworzy podstronę + 2 zdjęcia (ikony: {$iconBenefit}, {$iconService}; autor: {$author}).\n";

    return;
}

require_once ABSPATH . 'wp-admin/includes/image.php';

$import = function (string $file, string $title, string $alt) use ($attachment): int {
    if ($id = $attachment($file)) {
        return $id;
    }
    $up = wp_upload_bits($file, null, file_get_contents(__DIR__ . '/assets/' . $file));
    if ($up['error']) {
        throw new RuntimeException($up['error']);
    }
    $id = wp_insert_attachment(['post_mime_type' => 'image/webp', 'post_title' => $title, 'post_status' => 'inherit'], $up['file']);
    wp_update_attachment_metadata($id, wp_generate_attachment_metadata($id, $up['file']));
    update_post_meta($id, '_wp_attachment_image_alt', $alt);

    return $id;
};
$hero = $import('szkolenia-dress-code-dla-firm.webp', 'Szkolenia z dress code’u dla firm', 'Mężczyzna w ciemnej marynarce przegląda się w dużym lustrze');
$why = $import('szkolenie-dla-pracownikow-stylista.webp', 'Szkolenie dla pracowników — stylista', 'Stylista męski trzyma na wieszaku jasny sweter');

// Dane bloku ACF: [nazwa => [klucz, wartość]], repeater = [klucz, [wiersze [nazwa => [klucz, wartość]]]]
$block = function (string $name, array $fields): string {
    $data = [];
    foreach ($fields as $f => [$key, $val]) {
        if (is_array($val)) {
            foreach ($val as $i => $row) {
                foreach ($row as $sub => [$sk, $sv]) {
                    $data["{$f}_{$i}_{$sub}"] = $sv;
                    $data["_{$f}_{$i}_{$sub}"] = $sk;
                }
            }
            $val = count($val);
        }
        $data[$f] = $val;
        $data["_{$f}"] = $key;
    }
    return serialize_block(['blockName' => "acf/$name", 'attrs' => ['name' => "acf/$name", 'data' => $data, 'mode' => 'preview'], 'innerBlocks' => [], 'innerHTML' => '', 'innerContent' => []]);
};
$list = fn (string $key, array $items) => array_map(fn ($t) => ['item_text' => [$key, $t]], $items);

$content = [];
$content[] = $block('service-desc', [
    'desc_label' => ['field_69cbafc5031c8', 'Dla kogo'],
    'desc_heading' => ['field_69f2464478d59', 'Dla kogo jest szkolenie?'],
    'desc_positive_eyebrow' => ['field_69f2465778d5a', 'Tak'],
    'desc_positive_title' => ['field_69f2466178d5b', 'Szkolenie jest dla Twojej firmy, jeśli:'],
    'desc_positive_items' => ['field_6a0e7e3db1483', $list('field_6a0e7ea9b1484', [
        'szukasz kreatywnego szkolenia dla pracowników, które wykorzystają nie tylko w pracy, ale również w życiu prywatnym,',
        'zależy Ci na spójnym i profesjonalnym wizerunku zespołu,',
        'chcesz zadbać o profesjonalny wygląd pracowników podczas spotkań z klientami i partnerami biznesowymi,',
        'chcesz zwiększyć świadomość pracowników dotyczącą odpowiedniego ubioru,',
        'Twoja firma często uczestniczy w spotkaniach biznesowych, konferencjach oraz wydarzeniach branżowych,',
        'zatrudniasz pracowników, którzy reprezentują firmę na zewnątrz.',
    ])],
    'desc_highlight_eyebrow' => ['field_69f2466c78d5c', 'Polecam'],
    'desc_highlight_title' => ['field_69f2467778d5d', 'Szczególnie polecam, jeśli:'],
    'desc_highlight_items' => ['field_6a0e7eccb1485', $list('field_6a0e7eccb1486', [
        'wprowadzasz nowy dress code w firmie,',
        'przygotowujesz zespół do ważnych wydarzeń biznesowych,',
        'chcesz podnieść standard obsługi klienta i kontaktów biznesowych,',
        'zależy Ci na profesjonalnym wizerunku kadry menedżerskiej.',
    ])],
    'desc_negative_eyebrow' => ['field_69f2467e78d5e', 'Efekt'],
    'desc_negative_title' => ['field_69f2468178d5f', 'Efekt szkolenia:'],
    'desc_negative_items' => ['field_6a0e7ee2b1487', $list('field_6a0e7ee2b1488', [
        'pracownicy, którzy wiedzą, jak wyglądać profesjonalnie i adekwatnie do sytuacji biznesowej.',
    ])],
    'desc_banner_title' => ['field_desc_banner_title', 'Bezpłatna konsultacja'],
    'desc_banner_text' => ['field_desc_banner_text', 'Porozmawiajmy o Twojej firmie, branży, liczbie uczestników i oczekiwaniach wobec szkolenia.'],
    'desc_banner_note' => ['field_desc_banner_note', 'Na tej podstawie przygotuję program i wycenę.'],
]);

$benefit = fn ($t, $d) => [
    'why_benefit_title' => ['field_69cbb21a055fc', $t],
    'why_benefit_description' => ['field_69cbb221055fd', $d],
    'why_benefit_icon' => ['field_69cbb227055fe', $iconBenefit],
];
$content[] = $block('service-why', [
    'why_label' => ['field_69cbb1d0055f8', 'Dlaczego warto?'],
    'why_title' => ['field_69cbb1ec055f9', 'Dlaczego warto zorganizować szkolenie dla pracowników?'],
    'why_description' => ['field_69cbb1f7055fa', 'Profesjonalny wizerunek to jeden z elementów komunikacji biznesowej. Odpowiedni ubiór pomaga budować zaufanie, podkreśla profesjonalizm i wpływa na sposób, w jaki jesteśmy odbierani przez innych.'],
    'why_benefits' => ['field_69cbb203055fb', [
        $benefit('Stacjonarnie i online', 'Szkolenie prowadzę w siedzibie firmy, w uzgodnionej lokalizacji albo online.'),
        $benefit('Program dopasowany do firmy', 'Zakres przygotowuję pod specyfikę organizacji, stanowiska pracowników i oczekiwane efekty.'),
        $benefit('Praktyczna wiedza', 'Konkretne przykłady i wskazówki, które pracownicy wykorzystają od razu po spotkaniu.'),
        $benefit('Całe zespoły', 'Mogę przeszkolić cały zespół, także kadrę menedżerską.'),
    ]],
    'why_image' => ['field_69cbb232055ff', $why],
    'why_image_caption' => ['field_69cbb23c05600', 'Pasja i zaangażowanie'],
]);

$what = fn ($t, $d) => [
    'what_item_icon' => ['field_69cbb46091944', ''],
    'what_item_title' => ['field_69cbb46b91945', $t],
    'what_item_description' => ['field_69cbb47f91946', $d],
];
$content[] = $block('service-what', [
    'what_label' => ['field_69cbb42c91941', 'Co dostanie firma?'],
    'what_title' => ['field_69cbb44091942', 'Co dokładnie dostanie Twoja firma?'],
    'what_items' => ['field_69cbb45091943', [
        $what('Profesjonalny wizerunek firmy:', 'pracownicy wiedzą, jak ubierać się odpowiednio do stanowiska, branży i sytuacji biznesowej'),
        $what('Większa pewność siebie:', 'uczestnicy świadomie budują własny wizerunek i czują się komfortowo w ubraniach'),
        $what('Znajomość zasad dress code’u:', 'różnice między stylami biznesowymi i to, kiedy oraz jak je stosować'),
        $what('Świadome zakupy i oszczędność:', 'jak wybierać ubrania dobrej jakości, dopasowane do sylwetki i pracy'),
        $what('Spójność zespołu:', 'pracownicy rozumieją standardy wizerunkowe firmy i stosują je w praktyce'),
    ]],
]);

$step = fn ($n, $t, $d) => [
    'process_step_icon' => ['field_69cbba76cad3d', ''],
    'process_step_label' => ['field_69cbba7fcad3e', "Krok 0$n"],
    'process_step_title' => ['field_69cbba8fcad3f', $t],
    'process_step_description' => ['field_69cbba97cad40', $d],
];
$content[] = $block('service-process', [
    'process_label' => ['field_69cbb991cad3a', 'Proces współpracy'],
    'process_description' => ['field_69cbba41cad3b', 'Od bezpłatnej konsultacji do materiałów po szkoleniu. Program i forma dopasowane do Twojej firmy.'],
    'process_steps' => ['field_69cbba4ecad3c', [
        $step(1, 'Bezpłatna konsultacja', 'Rozmawiamy o Twojej firmie, branży, liczbie uczestników oraz oczekiwaniach względem szkolenia.'),
        $step(2, 'Przygotowanie programu', 'Opracowuję zakres szkolenia dopasowany do specyfiki organizacji, stanowisk pracowników i oczekiwanych efektów.'),
        $step(3, 'Realizacja szkolenia', 'Prowadzę szkolenie w siedzibie firmy lub w uzgodnionej lokalizacji. Przekazuję praktyczną wiedzę, przykłady i wskazówki do codziennej pracy.'),
        $step(4, 'Podsumowanie i materiały', 'Uczestnicy otrzymują najważniejsze wskazówki i zasady do wykorzystania po szkoleniu. Zakres materiałów ustalamy indywidualnie.'),
    ]],
]);

$qa = fn ($q, $a) => ['faq_question' => ['field_69cbbe23d0057', $q], 'faq_answer' => ['field_69cbbe27d0058', $a]];
$content[] = $block('service-faq', [
    'faq_label' => ['field_69cbbde7d0054', 'Najczęściej zadawane pytania'],
    'faq_description' => ['field_69cbbe05d0055', 'Odpowiadam na pytania, które najczęściej zadają firmy.'],
    'faq_items' => ['field_69cbbe0fd0056', [
        $qa('Czy program można dopasować do naszej branży?', 'Tak. Zakres szkolenia przygotowuję pod specyfikę organizacji, stanowiska pracowników i efekty, na których Ci zależy.'),
        $qa('Ile osób może wziąć udział w szkoleniu?', 'Prowadzę szkolenia zarówno dla małych zespołów, jak i całych działów. Liczbę uczestników ustalamy indywidualnie, pod potrzeby Twojej firmy.'),
        $qa('Czy szkolenie może odbyć się online?', 'Tak. Szkolenia prowadzę stacjonarnie i online.'),
        $qa('Gdzie odbywa się szkolenie stacjonarne?', 'W siedzibie Twojej firmy lub w innej uzgodnionej lokalizacji.'),
        $qa('Ile trwa szkolenie?', 'Czas trwania ustalamy indywidualnie, w zależności od potrzeb firmy, liczby uczestników i zakresu szkolenia.'),
        $qa('Czy szkolenie jest też dla kobiet?', 'Zakres szkolenia ustalamy indywidualnie, pod potrzeby firmy i skład zespołu. Powiedz mi o tym podczas bezpłatnej konsultacji.'),
        $qa('Ile kosztuje szkolenie?', 'Wycenę przygotowuję indywidualnie po bezpłatnej konsultacji. Zależy od liczby uczestników, formy i zakresu szkolenia.'),
        $qa('Czy uczestnicy dostaną materiały?', 'Tak. Po szkoleniu uczestnicy otrzymują najważniejsze wskazówki i zasady do wykorzystania w pracy. Zakres materiałów ustalamy indywidualnie.'),
        $qa('Czy wystawiasz fakturę VAT?', 'Tak, do szkolenia wystawiam fakturę VAT.'),
    ]],
    'faq_cta_heading' => ['field_faq_cta_heading', 'Masz więcej pytań?'],
    'faq_cta_text' => ['field_faq_cta_text', 'Chętnie rozwieję Twoje wątpliwości.'],
    'faq_cta_button' => ['field_faq_cta_button', 'Skontaktuj się ze mną'],
]);

$id = wp_insert_post(wp_slash([
    'post_type' => 'service', 'post_status' => 'publish', 'post_title' => 'Szkolenia dla firm', 'post_name' => 'szkolenia-dla-firm',
    'menu_order' => 60, 'post_author' => $author, 'post_content' => implode("\n\n", $content),
]), true);
if (is_wp_error($id)) { echo $id->get_error_message(); return; }
set_post_thumbnail($id, $hero);

$lead = 'Pomagam firmom budować profesjonalny wizerunek pracowników poprzez praktyczne szkolenia z męskiego stylu, biznesowego dress code’u i świadomego ubioru.';
foreach ([
    'field_69cbab9d5d3cd' => 'Szkolenia z dress code’u dla firm',
    'field_69cbabbb5d3ce' => $lead,
    'field_69cbabcc5d3cf' => 'Wycena indywidualna',
    'field_service_b2b' => 1,
    'field_service_cta_label' => 'Zapytaj o szkolenie',
    'field_service_cta_note' => 'Cenę ustalamy po bezpłatnej konsultacji: zależy od liczby uczestników i zakresu szkolenia.',
    'field_service_perk' => 'Stacjonarnie lub online',
    'field_service_topics' => "Dress code\nStyl biznesowy\nWizerunek",
    'field_6a1009ed856d3' => 'Program dopasowany do Twojej firmy',
    'field_service_card_excerpt' => 'Praktyczne szkolenia z męskiego stylu, biznesowego dress code’u i świadomego ubioru.',
    'field_service_card_description' => $lead,
    'field_service_card_icon' => $iconService,
    'field_6a1009d7856d2' => $iconService,
    'field_69f246a3341da' => 'W cenie znajdziesz',
    'field_69f246b7341db' => array_map(fn ($t) => ['field_6a0e88392d81e' => $t], [
        'Konsultacja przed szkoleniem',
        'Program dopasowany do firmy i branży',
        'Szkolenie stacjonarne lub online',
        'Praktyczne przykłady i wskazówki',
        'Materiały dla uczestników po szkoleniu',
    ]),
] as $key => $val) { update_field($key, $val, $id); }

echo "Podstrona ID {$id}, zdjęcia {$hero}/{$why}: " . get_permalink($id) . "\n";
