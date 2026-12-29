<?php

return [
    'regional-soon' => '더 많은 지역별 요금제가 곧 공개됩니다!',
    // ------------------------------------------------------------------
    // Shared pricing labels
    // ------------------------------------------------------------------
    'included'            => '포함',
    'not-included'        => '미포함',
    'recommended'         => '추천',
    'or'                  => '또는',
    'per-month'           => '/월',
    'per-year'            => '/년',
    'forever'             => '평생', // Free forever
    'buy-now'             => '무료로 시작하기',
    'saving'              => '{0}{1}<small>부터</small> <small>(-{2}%)</small>',
    'contact-sales'       => '영업팀 문의',
    'tax-info'            => '세금이 부과되지 않습니다. OtterNova는 부가가치세(VAT) 등록 사업자가 아닙니다.',
    'check-other-country' => '다른 국가의 요금제 보기:',
    'plan-country'        => [
        'global'   => '글로벌',
        'thailand' => '태국',
    ],
    'price'               => '요금',
    'price-per-month'     => '월 요금',
    'price-per-year'      => '연 요금',
    'features'            => [
        'name'                     => '기능',
        'limits'                   => '한도',
        'stores'                   => '매장/지점',
        'employees'                => '직원',
        'products'                 => '상품',
        'services'                 => '서비스',
        'variants'                 => '상품/서비스별 옵션',
        'webpages'                 => '웹페이지',
        'web_languages'            => '웹사이트 지원 언어 수',
        'image_per_artifact'       => '상품/서비스별 이미지',
        'image_per_webpage'        => '웹페이지별 이미지',
        'ai_credit_text_attempts'  => '상품/서비스/웹페이지별 AI 텍스트 생성 횟수 (최근 {0}일 기준)',
        'ai_credit_image_attempts' => 'AI 이미지 생성 횟수 (최근 {0}일 기준)',
        'private_session_booking'  => '개인 세션 예약',
        'session_registration'     => '그룹 세션 신청',
        'promotion'                => '마켓플레이스 페이지 프로모션',
    ],
    'payment-methods'     => [
        'title'         => '결제 수단',
        'bank-transfer' => '계좌 이체',
        'promptpay'     => 'PromptPay',
    ],

    // ------------------------------------------------------------------
    // Plans
    // ------------------------------------------------------------------
    // The key of each plan must match the key used in $plans in the view,
    // and each feature key must match an entry in that plan's 'features' list.
    'plans'               => [
        'free'     => [
            'name'        => '무료',
            'description' => '비즈니스를 온라인으로 옮기는 데 필요한 모든 것, 평생 무료로.',
        ],
        'boost'    => [
            'name'        => 'Boost',
            'description' => '더 많은 사용자, 서비스, 상품으로 성장할 여유를.',
        ],
        'velocity' => [
            'name'        => 'Velocity',
            'description' => '확장할 준비가 된 비즈니스를 위해.',
        ],
        'quantum'  => [
            'name'        => 'Quantum',
            'description' => '더 많은 페이지와 확장성으로 비즈니스를 세계로.',
        ],
        'nova'     => [
            'name'        => 'Nova',
            'description' => '우리 비즈니스는 커요, 지금 크게 필요해요!',
        ],
    ],
];
