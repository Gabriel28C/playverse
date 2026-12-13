<?php

return [
    'name' => 'PlayVerse',
    'tagline' => 'Tu próxima partida empieza con la comunidad correcta.',
    'terms_version' => '1.0',

    'presence_minutes' => 5,

    'avatar_colors' => [
        '#b8ff3d', '#8b5cf6', '#22d3ee', '#fb7185',
        '#f59e0b', '#34d399', '#f472b6', '#60a5fa',
    ],

    'community_colors' => [
        '#b8ff3d', '#8b5cf6', '#22d3ee', '#fb7185',
        '#f59e0b', '#34d399', '#f472b6', '#60a5fa',
    ],

    'platforms' => [
        'PC' => 'PC',
        'PlayStation' => 'PlayStation',
        'Xbox' => 'Xbox',
        'Nintendo Switch' => 'Nintendo Switch',
        'Crossplay' => 'Crossplay',
    ],

    'stores' => [
        'steam' => ['label' => 'Steam', 'initials' => 'ST', 'color' => '#66c0f4'],
        'epic' => ['label' => 'Epic Games Store', 'initials' => 'EP', 'color' => '#f5f5f5'],
        'playstation' => ['label' => 'PlayStation Store', 'initials' => 'PS', 'color' => '#4f8ef7'],
        'xbox' => ['label' => 'Xbox Store', 'initials' => 'XB', 'color' => '#52c46a'],
        'nintendo' => ['label' => 'Nintendo eShop', 'initials' => 'NS', 'color' => '#ff5c5c'],
        'microsoft' => ['label' => 'Microsoft Store', 'initials' => 'MS', 'color' => '#4cc2ff'],
        'riot' => ['label' => 'Riot Client', 'initials' => 'RG', 'color' => '#ff4655'],
        'ea' => ['label' => 'EA App', 'initials' => 'EA', 'color' => '#ff6b3d'],
        'gog' => ['label' => 'GOG', 'initials' => 'G', 'color' => '#a97cff'],
        'hoyoverse' => ['label' => 'HoYoverse', 'initials' => 'HY', 'color' => '#42e8ff'],
        'googleplay' => ['label' => 'Google Play', 'initials' => 'GP', 'color' => '#34a853'],
        'appstore' => ['label' => 'App Store', 'initials' => 'AS', 'color' => '#0a84ff'],
        'battlenet' => ['label' => 'Battle.net', 'initials' => 'BN', 'color' => '#148eff'],
    ],

    'skill_levels' => [
        'casual' => 'Casual',
        'intermedio' => 'Intermedio',
        'competitivo' => 'Competitivo',
    ],

    'report_reasons' => [
        'hate' => 'Discurso de odio o acoso',
        'harassment' => 'Acoso o intimidación',
        'spam' => 'Spam o contenido engañoso',
        'violence' => 'Violencia o amenazas',
        'inappropriate' => 'Contenido inapropiado',
        'other' => 'Otro motivo',
    ],
];
