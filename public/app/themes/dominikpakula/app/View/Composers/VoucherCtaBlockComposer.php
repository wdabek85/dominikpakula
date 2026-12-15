<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class VoucherCtaBlockComposer extends Composer
{
    protected static $views = [
        'blocks.voucher-cta',
    ];

    public function with(): array
    {
        return [
            'title' => trim((string) \get_field('voucher_cta_title')),
            'text' => trim((string) \get_field('voucher_cta_text')),
            'buttonText' => trim((string) \get_field('voucher_cta_button_text')) ?: 'Kup voucher na prezent',
        ];
    }
}
