<?php

return [
    'regional-soon' => '即將推出各地區專屬價格！',
    // ------------------------------------------------------------------
    // Shared pricing labels
    // ------------------------------------------------------------------
    'included'            => '包含',
    'not-included'        => '不包含',
    'recommended'         => '推薦',
    'or'                  => '或',
    'per-month'           => '/月',
    'per-year'            => '/年',
    'forever'             => '永久', // Free forever
    'buy-now'             => '立即開始',
    'saving'              => '<small>低至</small> {0}{1} <small>(-{2}%)</small>',
    'contact-sales'       => '聯絡業務',
    'tax-info'            => '無須繳稅。OtterNova 並非已登記營業稅（VAT）的單位。',
    'check-other-country' => '查看其他國家的方案：',
    'plan-country'        => [
        'global'   => '全球',
        'thailand' => '泰國',
    ],
    'price'               => '價格',
    'price-per-month'     => '每月價格',
    'price-per-year'      => '每年價格',
    'features'            => [
        'name'                     => '功能',
        'limits'                   => '上限',
        'stores'                   => '門市／分店',
        'employees'                => '員工',
        'products'                 => '商品',
        'services'                 => '服務',
        'variants'                 => '每項商品／服務的規格',
        'webpages'                 => '網頁',
        'web_languages'            => '網站語言數量',
        'image_per_artifact'       => '每項商品／服務的圖片',
        'image_per_webpage'        => '每個網頁的圖片',
        'ai_credit_text_attempts'  => '每項商品／服務／網頁的 AI 文字生成次數（任意 {0} 天內）',
        'ai_credit_image_attempts' => 'AI 圖片生成次數（任意 {0} 天內）',
        'private_session_booking'  => '私人課程預約',
        'session_registration'     => '團體課程報名',
        'promotion'                => '在市集頁面展示促銷',
    ],
    'payment-methods'     => [
        'title'         => '付款方式',
        'bank-transfer' => '銀行轉帳',
        'promptpay'     => 'PromptPay',
    ],

    // ------------------------------------------------------------------
    // Plans
    // ------------------------------------------------------------------
    // The key of each plan must match the key used in $plans in the view,
    // and each feature key must match an entry in that plan's 'features' list.
    'plans'               => [
        'free'     => [
            'name'        => '免費',
            'description' => '讓您的事業上線所需的一切，永久免費。',
        ],
        'boost'    => [
            'name'        => 'Boost',
            'description' => '更多使用者、服務與商品，為成長保留空間。',
        ],
        'velocity' => [
            'name'        => 'Velocity',
            'description' => '為準備擴張的事業而打造。',
        ],
        'quantum'  => [
            'name'        => 'Quantum',
            'description' => '更多頁面、更大擴充空間，帶您的事業走向世界。',
        ],
        'nova'     => [
            'name'        => 'Nova',
            'description' => '我的事業很大，現在就要大的！',
        ],
    ],
];
