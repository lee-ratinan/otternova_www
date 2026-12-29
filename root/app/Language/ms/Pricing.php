<?php

return [
    'regional-soon' => 'Harga mengikut negara akan datang tidak lama lagi!',
    // ------------------------------------------------------------------
    // Shared pricing labels
    // ------------------------------------------------------------------
    'included'            => 'Termasuk',
    'not-included'        => 'Tidak termasuk',
    'recommended'         => 'Disyorkan',
    'or'                  => 'atau',
    'per-month'           => '/bulan',
    'per-year'            => '/tahun',
    'forever'             => 'Selama-lamanya', // Free forever
    'buy-now'             => 'Mula Secara Percuma',
    'saving'              => '<small>Dari</small> {0}{1} <small>(-{2}%)</small>',
    'contact-sales'       => 'Hubungi Jualan',
    'tax-info'            => 'Tiada cukai dikenakan. OtterNova bukan entiti yang berdaftar untuk VAT.',
    'check-other-country' => 'Lihat pelan untuk negara lain:',
    'plan-country'        => [
        'global'   => 'Global',
        'thailand' => 'Thailand',
    ],
    'price'               => 'Harga',
    'price-per-month'     => 'Harga sebulan',
    'price-per-year'      => 'Harga setahun',
    'features'            => [
        'name'                     => 'Ciri',
        'limits'                   => 'Had',
        'stores'                   => 'Kedai/cawangan',
        'employees'                => 'Pekerja',
        'products'                 => 'Produk',
        'services'                 => 'Perkhidmatan',
        'variants'                 => 'Varian setiap produk/perkhidmatan',
        'webpages'                 => 'Halaman web',
        'web_languages'            => 'Bahasa laman web',
        'image_per_artifact'       => 'Imej setiap produk/perkhidmatan',
        'image_per_webpage'        => 'Imej setiap halaman web',
        'ai_credit_text_attempts'  => 'Percubaan menjana teks AI setiap produk/perkhidmatan/halaman web (dalam tempoh {0} hari)',
        'ai_credit_image_attempts' => 'Percubaan menjana imej AI (dalam tempoh {0} hari)',
        'private_session_booking'  => 'Tempahan sesi peribadi',
        'session_registration'     => 'Pendaftaran sesi berkumpulan',
        'promotion'                => 'Promosi di halaman Pasaran',
    ],
    'payment-methods'     => [
        'title'         => 'Kaedah Pembayaran',
        'bank-transfer' => 'Pindahan bank',
        'promptpay'     => 'PromptPay',
    ],

    // ------------------------------------------------------------------
    // Plans
    // ------------------------------------------------------------------
    // The key of each plan must match the key used in $plans in the view,
    // and each feature key must match an entry in that plan's 'features' list.
    'plans'               => [
        'free'     => [
            'name'        => 'Percuma',
            'description' => 'Segala yang anda perlukan untuk membawa perniagaan anda ke dalam talian, percuma selama-lamanya.',
        ],
        'boost'    => [
            'name'        => 'Boost',
            'description' => 'Ruang untuk berkembang dengan lebih ramai pengguna, perkhidmatan dan produk.',
        ],
        'velocity' => [
            'name'        => 'Velocity',
            'description' => 'Dibina untuk perniagaan yang sedia berkembang.',
        ],
        'quantum'  => [
            'name'        => 'Quantum',
            'description' => 'Bawa perniagaan anda ke peringkat dunia dengan lebih banyak halaman dan ruang untuk berkembang.',
        ],
        'nova'     => [
            'name'        => 'Nova',
            'description' => 'Perniagaan saya besar, saya perlukannya besar sekarang!',
        ],
    ],
];
