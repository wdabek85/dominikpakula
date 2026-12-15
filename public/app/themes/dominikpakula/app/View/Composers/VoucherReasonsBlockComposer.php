<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class VoucherReasonsBlockComposer extends Composer
{
    protected static $views = [
        'blocks.voucher-reasons',
    ];

    public function with(): array
    {
        return [
            'title' => trim((string) \get_field('voucher_reasons_title')),
            'description' => trim((string) \get_field('voucher_reasons_description')),
            'tiles' => $this->tiles(),
        ];
    }

    protected function tiles(): array
    {
        $tiles = [];

        foreach (\get_field('voucher_reasons_tiles') ?: [] as $row) {
            $style = ($row['voucher_reasons_tile_style'] ?? '') ?: 'photo';
            // Układ z Figmy: szeroki + wąski, potem wąski + szeroki
            $wide = in_array(count($tiles) % 4, [0, 3], true);

            $tiles[] = [
                'style' => $style,
                'wide' => $wide,
                'number' => $style === 'dark' ? trim((string) ($row['voucher_reasons_tile_number'] ?? '')) : '',
                'title' => trim((string) ($row['voucher_reasons_tile_title'] ?? '')),
                'text' => trim((string) ($row['voucher_reasons_tile_text'] ?? '')),
                'image' => $this->image((int) ($row['voucher_reasons_tile_image'] ?? 0), $style, $wide),
            ];
        }

        return $tiles;
    }

    protected function image(int $id, string $style, bool $wide): string
    {
        if (! $id || $style === 'dark') {
            return '';
        }

        $class = match (true) {
            $style === 'light' => 'size-full object-contain lg:object-bottom',
            $wide => 'absolute inset-0 size-full object-cover object-[63%_15%]',
            default => 'absolute inset-0 size-full object-cover object-[50%_38%] md:object-[50%_18%] lg:object-[50%_22%]',
        };

        // Wysoki kadr na mobile wymaga szerszego pliku niż sama szerokość kafla
        $sizes = match (true) {
            $style === 'light' => '(min-width: 1024px) 400px, 100vw',
            $wide => '(min-width: 1440px) 845px, (min-width: 1024px) 60vw, 170vw',
            default => '(min-width: 1440px) 411px, (min-width: 1024px) 30vw, 100vw',
        };

        return \wp_get_attachment_image($id, 'full', false, [
            'class' => $class,
            'sizes' => $sizes,
            'loading' => 'lazy',
        ]);
    }
}
