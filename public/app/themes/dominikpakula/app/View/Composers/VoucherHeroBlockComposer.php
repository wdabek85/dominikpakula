<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class VoucherHeroBlockComposer extends Composer
{
    protected static $views = [
        'blocks.voucher-hero',
    ];

    public function with(): array
    {
        return [
            'badges' => $this->badges(),
            'title' => trim((string) \get_field('voucher_hero_title')) ?: \get_the_title(),
            'text' => $this->text(),
            'buttonText' => trim((string) \get_field('voucher_hero_button_text')) ?: 'Kup voucher na prezent',
            'note' => trim((string) \get_field('voucher_hero_note')),
            'socialTitle' => trim((string) \get_field('voucher_hero_social_title')),
            'socialQuote' => trim((string) \get_field('voucher_hero_social_quote')),
            'festive' => (bool) \get_field('voucher_hero_festive'),
        ];
    }

    /**
     * Opis z dozwolonym <strong>. Klasy dostaje sam tag, bo warianty [&_strong]
     * w treści z the_content psuje wptexturize.
     */
    protected function text(): string
    {
        $text = wp_kses(trim((string) \get_field('voucher_hero_text')), ['strong' => []]);

        return str_replace('<strong>', '<strong class="font-semibold text-[#19121e]">', $text);
    }

    /**
     * Plakietki nad nagłówkiem; bez krótkiej wersji mobile pokazuje pełny tekst.
     */
    protected function badges(): array
    {
        $badges = [];

        foreach (\get_field('voucher_hero_badges') ?: [] as $row) {
            $text = trim((string) ($row['voucher_hero_badge_text'] ?? ''));

            if ($text !== '') {
                $badges[] = [
                    'text' => $text,
                    'short' => trim((string) ($row['voucher_hero_badge_short'] ?? '')) ?: $text,
                ];
            }
        }

        return $badges;
    }
}
