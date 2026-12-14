<?php

return [
    'regional-soon' => 'Harga khusus untuk negara Anda akan segera tersedia!',
    // ------------------------------------------------------------------
    // Shared pricing labels
    // ------------------------------------------------------------------
    'included'            => 'Termasuk',
    'not-included'        => 'Tidak termasuk',
    'recommended'         => 'Direkomendasikan',
    'or'                  => 'atau',
    'per-month'           => '/bulan',
    'per-year'            => '/tahun',
    'forever'             => 'Selamanya', // Free forever
    'buy-now'             => 'Mulai Sekarang',
    'saving'              => '<small>Mulai</small> {0}{1} <small>(-{2}%)</small>',
    'contact-sales'       => 'Hubungi Tim Penjualan',
    'tax-info'            => 'Tidak dikenakan pajak. OtterNova bukan entitas yang terdaftar sebagai wajib PPN.',
    'check-other-country' => 'Lihat paket untuk negara lain:',
    'plan-country'        => [
        'global'   => 'Global',
        'thailand' => 'Thailand',
    ],
    'price'               => 'Harga',
    'price-per-month'     => 'Harga per bulan',
    'price-per-year'      => 'Harga per tahun',
    'features'            => [
        'name'                     => 'Fitur',
        'limits'                   => 'Batasan',
        'stores'                   => 'Toko/cabang',
        'employees'                => 'Karyawan',
        'products'                 => 'Produk',
        'services'                 => 'Layanan',
        'variants'                 => 'Varian per produk/layanan',
        'webpages'                 => 'Halaman web',
        'web_languages'            => 'Bahasa situs web',
        'image_per_artifact'       => 'Gambar per produk/layanan',
        'image_per_webpage'        => 'Gambar per halaman web',
        'ai_credit_text_attempts'  => 'Percobaan membuat teks AI per produk/layanan/halaman web (dalam {0} hari terakhir)',
        'ai_credit_image_attempts' => 'Percobaan membuat gambar AI (dalam {0} hari terakhir)',
        'private_session_booking'  => 'Pemesanan sesi privat',
        'session_registration'     => 'Pendaftaran sesi grup bersama',
        'promotion'                => 'Promosi di halaman Marketplace',
    ],
    'payment-methods'     => [
        'title'         => 'Metode Pembayaran',
        'bank-transfer' => 'Transfer bank',
        'promptpay'     => 'PromptPay',
    ],

    // ------------------------------------------------------------------
    // Plans
    // ------------------------------------------------------------------
    // The key of each plan must match the key used in $plans in the view,
    // and each feature key must match an entry in that plan's 'features' list.
    'plans'               => [
        'free'     => [
            'name'        => 'Gratis',
            'description' => 'Semua yang Anda butuhkan untuk membawa bisnis Anda online, gratis selamanya.',
        ],
        'boost'    => [
            'name'        => 'Boost',
            'description' => 'Ruang untuk berkembang dengan lebih banyak pengguna, layanan, dan produk.',
        ],
        'velocity' => [
            'name'        => 'Velocity',
            'description' => 'Dibuat untuk bisnis yang siap berekspansi.',
        ],
        'quantum'  => [
            'name'        => 'Quantum',
            'description' => 'Bawa bisnis Anda ke panggung dunia dengan lebih banyak halaman dan ruang untuk berkembang.',
        ],
        'nova'     => [
            'name'        => 'Nova',
            'description' => 'Bisnis saya besar, saya butuh yang besar sekarang!',
        ],
    ],
];
