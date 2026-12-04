<?php

namespace App\View\Composers;

use App\Services\ServiceCatalog;
use Roots\Acorn\View\Composer;

/**
 * Blok „Reklama” (acf/promo) — wybiera wstawkę z CPT `promo` i przygotowuje
 * dane dla wariantu: voucher / newsletter / service.
 */
class PromoBlockComposer extends Composer
{
    protected static $views = [
        'blocks.promo',
    ];

    /** Domyślne teksty przycisków, gdy pole w reklamie jest puste. */
    protected const BUTTON_LABELS = [
        'voucher' => 'Wybierz voucher',
        'newsletter' => 'Zapisz się',
        'service' => 'Umów bezpłatną rozmowę',
    ];

    public function with(): array
    {
        $id = $this->promoId();
        $type = $id ? $this->type($id) : '';
        $title = $id ? trim((string) \get_field('promo_title', $id)) : '';

        return [
            'promo' => $type && $title ? $this->promo($id, $type, $title) : null,
            'isPreview' => $this->isPreview(),
            'hasSelection' => (bool) $id,
        ];
    }

    protected function promo(int $id, string $type, string $title): array
    {
        $label = trim((string) \get_field('promo_button_label', $id));

        return [
            'id' => $id,
            'type' => $type,
            'eyebrow' => trim((string) \get_field('promo_eyebrow', $id)),
            'title' => $title,
            'text' => trim((string) \get_field('promo_text', $id)),
            'buttonLabel' => $label !== '' ? $label : self::BUTTON_LABELS[$type],
            'noteLines' => $type === 'newsletter' ? [] : $this->lines((string) \get_field('promo_note', $id)),
            'image' => $this->image($id, $type),
            'services' => $type === 'service' ? $this->services($id) : [],
            // Unikalne ID na stronie — ta sama reklama może stać we wpisie dwa razy.
            'uid' => 'promo-' . $id . '-' . \wp_unique_id(),
            'source' => 'reklama-' . (\get_post_field('post_name', $id) ?: $id),
        ];
    }

    /**
     * Dopisek przy przycisku jako linijki: na desktopie pod sobą, na telefonie
     * w jednej linii rozdzielone „·” (tak jest w Figmie).
     *
     * @return string[]
     */
    protected function lines(string $value): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', $value) ?: [])));
    }

    /**
     * Wybrana reklama — tylko opublikowany wpis typu `promo`.
     */
    protected function promoId(): int
    {
        $id = (int) \get_field('promo_block_item');

        if (! $id || \get_post_type($id) !== 'promo' || \get_post_status($id) !== 'publish') {
            return 0;
        }

        return $id;
    }

    protected function type(int $id): string
    {
        $type = (string) \get_field('promo_type', $id);

        return array_key_exists($type, self::BUTTON_LABELS) ? $type : '';
    }

    /**
     * Gotowy tag <img> (srcset/sizes/width/height z WP). Obrazek jest dekoracyjny
     * — treść niesie tekst obok — więc alt="" + aria-hidden.
     */
    protected function image(int $id, string $type): string
    {
        if ($type === 'newsletter') {
            return '';
        }

        $imageId = (int) \get_field('promo_image', $id);

        if (! $imageId || ! \wp_attachment_is_image($imageId)) {
            return '';
        }

        $attrs = $type === 'voucher'
            ? [
                // Szerokość wg karty (container queries w components/promo/voucher):
                // wąsko 215 px na środku, karta ≥ 640 px — 260, karta ≥ 832 px (desktop 1280+) — 320.
                'class' => 'block h-auto w-[215px] @xl:w-[260px] @[52rem]:w-[320px]',
                'sizes' => '(min-width: 1280px) 320px, 260px',
            ]
            : [
                // Wąsko: kadr poziomy na pełną szerokość karty (do ~750 px); szeroko: pionowy
                // pas 270 × ~440 px, czyli z poziomego zdjęcia potrzeba ~670 px szerokości.
                'class' => 'absolute inset-0 size-full object-cover object-[50%_30%]',
                'sizes' => '(min-width: 768px) 760px, 100vw',
            ];

        return \wp_get_attachment_image($imageId, 'large', false, $attrs + [
            'alt' => '',
            'aria-hidden' => 'true',
            'loading' => 'lazy',
            'decoding' => 'async',
        ]);
    }

    /**
     * Usługi z CPT `service` — nazwa, cena z pola ceny, link do podstrony.
     */
    protected function services(int $id): array
    {
        $ids = \get_field('promo_services', $id);

        if (! is_array($ids) || ! $ids) {
            return [];
        }

        return array_map(fn (array $card) => [
            'title' => $card['fullTitle'] ?: $card['title'],
            'price' => $card['price'],
            'url' => $card['url'],
        ], ServiceCatalog::cards($ids));
    }

    /**
     * Czy render leci z edytora bloków — flaga normalizowana w app/blocks.php.
     */
    protected function isPreview(): bool
    {
        $block = $this->view->getData()['block'] ?? null;

        return is_array($block) && ! empty($block['preview']);
    }
}
