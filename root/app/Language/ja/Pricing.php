<?php

return [
    'regional-soon' => '各国向けの料金プランを近日公開！',
    // ------------------------------------------------------------------
    // Shared pricing labels
    // ------------------------------------------------------------------
    'included'            => '含まれる',
    'not-included'        => '含まれない',
    'recommended'         => 'おすすめ',
    'or'                  => 'または',
    'per-month'           => '/月',
    'per-year'            => '/年',
    'forever'             => 'ずっと無料', // Free forever
    'buy-now'             => '今すぐ始める',
    'saving'              => '{0}{1}<small>から</small> <small>(-{2}%)</small>',
    'contact-sales'       => '営業に問い合わせる',
    'tax-info'            => '税金はかかりません。OtterNovaは付加価値税（VAT）の登録事業者ではありません。',
    'check-other-country' => '他の国のプランを見る：',
    'plan-country'        => [
        'global'   => 'グローバル',
        'thailand' => 'タイ',
    ],
    'price'               => '料金',
    'price-per-month'     => '月額料金',
    'price-per-year'      => '年額料金',
    'features'            => [
        'name'                     => '機能',
        'limits'                   => '上限',
        'stores'                   => '店舗/支店',
        'employees'                => '従業員',
        'products'                 => '商品',
        'services'                 => 'サービス',
        'variants'                 => '商品/サービスごとのバリエーション',
        'webpages'                 => 'ウェブページ',
        'web_languages'            => 'ウェブサイトの対応言語数',
        'image_per_artifact'       => '商品/サービスごとの画像',
        'image_per_webpage'        => 'ウェブページごとの画像',
        'ai_credit_text_attempts'  => '商品/サービス/ウェブページごとのAIテキスト生成回数（直近{0}日間）',
        'ai_credit_image_attempts' => 'AI画像生成回数（直近{0}日間）',
        'private_session_booking'  => '個別セッションの予約',
        'session_registration'     => 'グループセッションへの申し込み',
        'promotion'                => 'マーケットプレイスページでのプロモーション表示',
    ],
    'payment-methods'     => [
        'title'         => 'お支払い方法',
        'bank-transfer' => '銀行振込',
        'promptpay'     => 'PromptPay',
    ],

    // ------------------------------------------------------------------
    // Plans
    // ------------------------------------------------------------------
    // The key of each plan must match the key used in $plans in the view,
    // and each feature key must match an entry in that plan's 'features' list.
    'plans'               => [
        'free'     => [
            'name'        => 'フリー',
            'description' => 'ビジネスのオンライン化に必要なすべてを、ずっと無料で。',
        ],
        'boost'    => [
            'name'        => 'Boost',
            'description' => 'より多くのユーザー、サービス、商品で、成長の余地を。',
        ],
        'velocity' => [
            'name'        => 'Velocity',
            'description' => '事業拡大の準備ができたビジネスのために。',
        ],
        'quantum'  => [
            'name'        => 'Quantum',
            'description' => 'より多くのページと拡張性で、ビジネスを世界へ。',
        ],
        'nova'     => [
            'name'        => 'Nova',
            'description' => 'うちのビジネスは大きい。今すぐ大きなものが必要！',
        ],
    ],
];
