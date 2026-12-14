<?php

return [
    'regional-soon' => '即将推出各地区专属价格！',
    // ------------------------------------------------------------------
    // Shared pricing labels
    // ------------------------------------------------------------------
    'included'            => '包含',
    'not-included'        => '不包含',
    'recommended'         => '推荐',
    'or'                  => '或',
    'per-month'           => '/月',
    'per-year'            => '/年',
    'forever'             => '永久', // Free forever
    'buy-now'             => '立即开始',
    'saving'              => '<small>低至</small> {0}{1} <small>(-{2}%)</small>',
    'contact-sales'       => '联系销售团队',
    'tax-info'            => '无需缴税。OtterNova并非已注册增值税的实体。',
    'check-other-country' => '查看其他国家的配套：',
    'plan-country'        => [
        'global'   => '全球',
        'thailand' => '泰国',
    ],
    'price'               => '价格',
    'price-per-month'     => '每月价格',
    'price-per-year'      => '每年价格',
    'features'            => [
        'name'                     => '功能',
        'limits'                   => '限额',
        'stores'                   => '门店/分店',
        'employees'                => '员工',
        'products'                 => '产品',
        'services'                 => '服务',
        'variants'                 => '每项产品/服务的规格',
        'webpages'                 => '网页',
        'web_languages'            => '网站语言数量',
        'image_per_artifact'       => '每项产品/服务的图片',
        'image_per_webpage'        => '每个网页的图片',
        'ai_credit_text_attempts'  => '每项产品/服务/网页的AI文字生成次数（任意{0}天内）',
        'ai_credit_image_attempts' => 'AI图片生成次数（任意{0}天内）',
        'private_session_booking'  => '私人课程预约',
        'session_registration'     => '团体课程报名',
        'promotion'                => '在商城页面展示促销',
    ],
    'payment-methods'     => [
        'title'         => '付款方式',
        'bank-transfer' => '银行转账',
        'promptpay'     => 'PromptPay',
    ],

    // ------------------------------------------------------------------
    // Plans
    // ------------------------------------------------------------------
    // The key of each plan must match the key used in $plans in the view,
    // and each feature key must match an entry in that plan's 'features' list.
    'plans'               => [
        'free'     => [
            'name'        => '免费',
            'description' => '让您的生意上网所需的一切，永久免费。',
        ],
        'boost'    => [
            'name'        => 'Boost',
            'description' => '更多用户、服务和产品，为成长留出空间。',
        ],
        'velocity' => [
            'name'        => 'Velocity',
            'description' => '为准备扩张的企业而打造。',
        ],
        'quantum'  => [
            'name'        => 'Quantum',
            'description' => '更多页面、更大扩展空间，带您的生意走向世界。',
        ],
        'nova'     => [
            'name'        => 'Nova',
            'description' => '我的生意很大，现在就要大的！',
        ],
    ],
];
