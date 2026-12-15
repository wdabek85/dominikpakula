<?php

/**
 * Nowa strona Voucher (/voucher/): hero, kafle „Dlaczego voucher”, oferta, proces, wideo, opinie, FAQ, CTA.
 * Importuje 3 zdjęcia z assets/, uzupełnia „Opis na stronie Voucher” w usługach (tylko puste),
 * poprawia polskie znaki w opinii Evgeniego.
 *
 * Przebudowanej strony nie nadpisuje. Użycie:
 *   wp eval-file migrations/2026-12-15-voucher.php [dry] [force]
 * force = wgraj treść z tej migracji jeszcze raz (kasuje późniejsze zmiany z panelu).
 */

require_once __DIR__ . '/lib/blocks.php';

$dry = in_array('dry', $args ?? [], true);
$force = in_array('force', $args ?? [], true);

$page = get_page_by_path('voucher');
$home = get_post((int) get_option('page_on_front'));

if (! $page || ! $home) {
    WP_CLI::error('Brak strony /voucher/ albo strony głównej.');
}

// --- Opisy usług na kartach vouchera ---
$texts = [
    'przeglad-szafy' => 'Wspólnie analizujemy Twoją garderobę i pozbywamy się rzeczy, których już nie nosisz. Z pozostałych ubrań tworzę zestawy na każdą okazję.',
    'zakupy-ze-stylista' => 'Analizuję Twoją sylwetkę, wybieram sklepy odpowiadające Twojemu budżetowi i znajduję tam ubrania, które będą do Ciebie pasować.',
    'zakupy-online' => 'Idealna opcja dla osób, które niechętnie chodzą do centrów handlowych. Po konsultacji przygotuję propozycje i gotowe stylizacje.',
    'stylizacja-okazjonalna' => 'Ślub, rozmowa o pracę albo ważne spotkanie? Dobiorę dla Ciebie jedną stylizację na konkretną okoliczność.',
    'przeglad-szafy-zakupy' => 'Zaczniemy od przeglądu szafy, a braki uzupełnimy wspólnymi zakupami. Na koniec otrzymasz gotowe zestawy.',
];

foreach ($texts as $slug => $text) {
    $service = get_page_by_path($slug, OBJECT, 'service');

    if (! $service) {
        WP_CLI::warning("Brak usługi {$slug}");
        continue;
    }

    if (trim((string) get_field('service_card_voucher_text', $service->ID)) !== '') {
        continue;
    }

    if (! $dry) {
        update_field('field_service_card_voucher_text', $text, $service->ID);
    }
    echo "Opis na kartę: {$slug}\n";
}

// --- Opinia Evgeniego: polskie znaki i literówki (treść bez zmian) ---
foreach (get_posts(['post_type' => 'testimonial', 'title' => 'Evgeni', 'numberposts' => -1]) as $opinion) {
    if (! str_starts_with((string) get_post_meta($opinion->ID, 'testimonial_quote', true), 'Pracowalem z Dominikiem')) {
        continue;
    }

    if (! $dry) {
        update_post_meta($opinion->ID, 'testimonial_quote', wp_slash('Pracowałem z Dominikiem nad „wietrzeniem garderoby” i dobieraniem nowych stylizacji do pracy i do życia codziennego. Współpraca w bardzo przyjemnej atmosferze, bez pośpiechu, z rzetelną rozmową na temat tego, kim jestem, co chcę, w czym się czuję dobrze, co buduje ten wizerunek i styl, który chcę, jak wszystko poukładać, by z mniejszej ilości dobrych rzeczy mieć warianty na każdą okazję i zawsze wyglądać dobrze i czuć się dobrze z tym, co zakładam. Polecam współpracę z Dominikiem z całego serca.'));
    }
    echo "Opinia Evgeni (ID {$opinion->ID}): poprawione polskie znaki\n";
}

// --- Treść strony ---
if (has_block('acf/voucher-hero', $page->post_content) && ! $force) {
    echo "Strona /voucher/ (ID {$page->ID}) jest już przebudowana — pomijam.\n";

    return;
}

if ($dry) {
    echo "Przebuduje stronę /voucher/ (ID {$page->ID}) + import 3 zdjęć.\n";

    return;
}

require_once ABSPATH . 'wp-admin/includes/image.php';

$import = function (string $file, string $title, string $alt): int {
    global $wpdb;

    $id = (int) $wpdb->get_var($wpdb->prepare(
        "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value LIKE %s LIMIT 1",
        '%/' . $wpdb->esc_like($file)
    ));

    if ($id) {
        return $id;
    }

    $upload = wp_upload_bits($file, null, file_get_contents(__DIR__ . '/assets/' . $file));

    if ($upload['error']) {
        WP_CLI::error($upload['error']);
    }

    $id = wp_insert_attachment(['post_mime_type' => 'image/webp', 'post_title' => $title, 'post_status' => 'inherit'], $upload['file']);
    wp_update_attachment_metadata($id, wp_generate_attachment_metadata($id, $upload['file']));
    update_post_meta($id, '_wp_attachment_image_alt', $alt);

    return $id;
};

$sweater = $import('voucher-stylista-sweter.webp', 'Voucher — stylista w swetrze', 'Dominik Pakuła w jasnym swetrze siedzi z tabletem przy drewnianej ścianie');
$suit = $import('voucher-stylista-marynarka.webp', 'Voucher — stylista w marynarce', 'Dominik Pakuła w ciemnej marynarce i białej koszuli');
$hand = $import('voucher-w-dloni.webp', 'Voucher prezentowy w dłoni', 'Dłoń trzymająca voucher prezentowy na usługę stylisty');

// Wideo „Poznaj mnie”: zdjęcie, film i link ze strony głównej
$video = [];
foreach (parse_blocks($home->post_content) as $block) {
    if ($block['blockName'] === 'acf/video') {
        $video = $block['attrs']['data'] ?? [];
        break;
    }
}

// Opinie: te same, które były na starej stronie
$testimonials = [];
foreach (parse_blocks($page->post_content) as $block) {
    if ($block['blockName'] === 'acf/testimonials') {
        $testimonials = $block['attrs']['data']['testimonials_items'] ?? [];
    }
}

$content = [
    mig_block('voucher-hero', [
        'voucher_hero_festive' => '1',
        'voucher_hero_badges' => [
            ['voucher_hero_badge_text' => 'Voucher w PDF na e-mail', 'voucher_hero_badge_short' => 'Voucher w PDF'],
            ['voucher_hero_badge_text' => '30 dni gwarancji zwrotu', 'voucher_hero_badge_short' => '30 dni na zwrot'],
        ],
        'voucher_hero_title' => 'Szukasz prezentu, który naprawdę zmienia coś na co dzień?',
        'voucher_hero_text' => 'Voucher na usługę stylistyczną to prezent, który działa długo po wręczeniu. <strong>Mniej chaosu, więcej pewności, szybsze poranki</strong> dla Twojego męża, chłopaka, brata czy przyjaciela.',
        'voucher_hero_button_text' => 'Kup voucher na prezent',
        'voucher_hero_note' => 'Przy zamówieniu nic nie płacisz',
        'voucher_hero_social_title' => 'Dołącz do grona zadowolonych klientów',
        'voucher_hero_social_quote' => '„Profesjonalizm na najwyższym poziomie, super komunikacja i efekt wow” Michał',
    ]),
    mig_block('voucher-reasons', [
        'voucher_reasons_title' => 'Dlaczego voucher na stylistę to lepszy prezent niż kolejna koszulka',
        'voucher_reasons_description' => 'Bo nie zgadujesz rozmiaru. Nie ryzykujesz, że trafi do szuflady. I nie kupujesz czegoś, co ma już pięć sztuk.',
        'voucher_reasons_tiles' => [
            [
                'voucher_reasons_tile_style' => 'photo',
                'voucher_reasons_tile_title' => 'Zmienia codzienność, nie tylko jeden wieczór',
                'voucher_reasons_tile_text' => 'To nie jest gadżet na raz. Po współpracy ze mną Twój facet ma gotowe zestawy na tygodnie do przodu i wie, co z czym łączyć.',
                'voucher_reasons_tile_image' => $sweater,
            ],
            [
                'voucher_reasons_tile_style' => 'dark',
                'voucher_reasons_tile_number' => '30 dni',
                'voucher_reasons_tile_title' => 'Zero ryzyka',
                'voucher_reasons_tile_text' => '30-dniowa gwarancja zwrotu pieniędzy. Jeśli z jakiegokolwiek powodu nie skorzysta, odzyskujesz kasę.',
            ],
            [
                'voucher_reasons_tile_style' => 'photo',
                'voucher_reasons_tile_title' => 'Daje pewność siebie',
                'voucher_reasons_tile_text' => 'Facet, który wie, że dobrze wygląda, inaczej wchodzi na spotkanie, randkę czy rozmowę o pracę.',
                'voucher_reasons_tile_image' => $suit,
            ],
            [
                'voucher_reasons_tile_style' => 'light',
                'voucher_reasons_tile_title' => 'Nie musisz znać się na modzie',
                'voucher_reasons_tile_text' => 'Nie musisz wiedzieć, jakiego rozmiaru nosi ani jaki styl lubi. Ustalę to bezpośrednio z nim.',
                'voucher_reasons_tile_image' => $hand,
            ],
        ],
    ]),
    mig_block('offer', [
        'offer_label' => 'MOJA OFERTA',
        'offer_title' => 'Pozwól sobie pomóc, a wspólnie osiągniemy niesamowite efekty!',
        'offer_source' => 'voucher',
        'offer_card_variant' => 'voucher',
    ]),
    mig_block('process', [
        'process_label' => 'PROCES WSPÓŁPRACY',
        'process_title' => '4 proste kroki od zakupu do efektu',
        'process_description' => 'Bez <strong style="color:#655098">komplikacji.</strong> Bez zobowiązań na lata. Konkretny proces z konkretnym efektem',
        'process_steps' => [
            ['process_step_number' => '01', 'process_step_title' => 'Zamawiasz voucher', 'process_step_description' => 'Wybierasz usługę i zostawiasz swoje dane. Zajmuje to 2 minuty, a na tym etapie nic nie płacisz.'],
            ['process_step_number' => '02', 'process_step_title' => 'Opłacasz i dostajesz voucher', 'process_step_description' => 'Odzywam się w ciągu 24 godzin z instrukcją płatności. Po opłaceniu dostajesz voucher w PDF na e-mail. Możesz go wydrukować i ładnie zapakować albo wysłać elektronicznie.'],
            ['process_step_number' => '03', 'process_step_title' => 'Wręczasz prezent', 'process_step_description' => 'Kiedy chcesz: na urodziny, rocznicę, Gwiazdkę, Walentynki albo po prostu bez okazji.'],
            ['process_step_number' => '04', 'process_step_title' => 'On rezerwuje termin', 'process_step_description' => 'Twój facet kontaktuje się ze mną, ustala termin i korzysta z usługi. Ty nie musisz nic organizować.'],
        ],
        'process_voucher_button' => 'Kup voucher na prezent',
    ]),
    mig_block('video', [
        'video_image' => $video['video_image'] ?? '',
        'video_youtube_id' => $video['video_youtube_id'] ?? '',
        'video_heading' => $video['video_heading'] ?? 'Zanim Zaczniemy Poznaj mnie',
        'video_description' => 'Nazywam się Dominik Pakuła. Pomagam mężczyznom wyglądać tak, jak chcieliby wyglądać, bez rewolucji, bez przebierania i bez gadania o trendach, które nikogo nie obchodzą',
        'video_button_text' => $video['video_button_text'] ?? 'Poznaj moją historię',
        'video_button_url' => $video['video_button_url'] ?? home_url('/o-mnie/'),
        'video_label' => $video['video_label'] ?? '',
    ]),
    mig_block('testimonials', [
        'testimonials_title' => 'Efekty, które widać nie tylko w lustrze',
        'testimonials_subtitle' => 'Nie obiecuję cudów. Obiecuję porządek, gotowe zestawy i pewność, że wyglądasz dobrze. Oto co mówią faceci, z którymi pracowałem.',
        'testimonials_items' => $testimonials,
    ]),
    mig_block('service-faq', [
        'faq_label' => 'Najczęściej zadawane pytania',
        'faq_description' => 'Odpowiadam na najczęstsze pytania o voucher.',
        'faq_large_heading' => '1',
        'faq_items' => [
            ['faq_question' => 'Co, jeśli się obrazi? Pomyśli, że krytykuję, jak wygląda?', 'faq_answer' => 'Z mojego doświadczenia większość mężczyzn chciałaby wyglądać lepiej, tylko nie wie, od czego zacząć. Voucher jest dobrym pretekstem, żeby wreszcie się tym zająć.'],
            ['faq_question' => 'Nie znam jego rozmiaru ani stylu. Czy to problem?', 'faq_answer' => 'Nie. Rozmiar, styl i budżet ustalam bezpośrednio z nim.'],
            ['faq_question' => 'Jak długo voucher jest ważny?', 'faq_answer' => '12 miesięcy od daty zakupu.'],
            ['faq_question' => 'On mieszka w innym mieście. Czy może skorzystać?', 'faq_answer' => 'Tak. Spotykam się w Warszawie, Krakowie, Wrocławiu, Poznaniu i Kielcach, a zakupy online prowadzę z osobami z całej Polski.'],
            ['faq_question' => 'Czy może zamienić usługę na inną?', 'faq_answer' => 'Tak, po dopłacie różnicy w cenie.'],
            ['faq_question' => 'Czy dostanę fakturę?', 'faq_answer' => 'Nie, nie wystawiam faktur.'],
        ],
    ]),
    mig_block('voucher-cta', [
        'voucher_cta_title' => 'Podaruj prezent, z którego skorzysta na co dzień',
        'voucher_cta_text' => 'Wybierz usługę, a on sam ustali ze mną termin. Masz 30-dniową gwarancję zwrotu pieniędzy.',
        'voucher_cta_button_text' => 'Kup voucher na prezent',
    ]),
];

$result = wp_update_post(wp_slash(['ID' => $page->ID, 'post_content' => implode("\n\n", $content)]), true);

if (is_wp_error($result)) {
    WP_CLI::error($result->get_error_message());
}

echo "Przebudowano /voucher/ (ID {$page->ID}), zdjęcia {$sweater}/{$suit}/{$hand}, opinii: " . count((array) $testimonials) . "\n";
