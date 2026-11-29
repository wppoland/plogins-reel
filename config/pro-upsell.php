<?php
/**
 * PRO upsell content, generated from the plogins.com registry by
 * scripts/gen-pro-upsell.mjs. The admin upsell renders this; curate the
 * feature list to fit this plugin's settings screen (do not invent features).
 *
 * @package plogins-reel-pro
 */

defined('ABSPATH') || exit;

return [
    'name'       => 'Reel Pro',
    'url'        => 'https://plogins.com/plogins-reel-pro/pricing/',
    'campaign'   => 'plogins-reel',
    'locales'    => ['pl', 'de', 'es'],
    'sellable'   => true,
    'price_from' => 19,
    'currency'   => 'EUR',
    'lead'       => [
        'en' => '360° spin, autoplay rules, CDN lazy media and per-variation galleries (WooCommerce before 11.1) ship in the current PRO release.',
        'pl' => 'Wszystkie funkcje PRO, spin 360°, reguły autoplay, CDN lazy media i galeria per wariant (WooCommerce przed 11.1), są dostępne w bieżącym wydaniu.',
    ],
    'features'   => [
        [
            'en' => ['title' => 'Per-variation gallery (WooCommerce before 11.1)', 'desc' => 'Assign gallery images from the media library to each variation; the main image swaps when the variation is chosen. From WooCommerce 11.1 its own variation gallery field does this, and images already mapped keep working.'],
            'pl' => ['title' => 'Galeria dla wariantu (WooCommerce przed 11.1)', 'desc' => 'Przypisz obrazy z biblioteki mediów do każdego wariantu; główny obraz zmienia się po wyborze wariantu. Od WooCommerce 11.1 robi to własne pole galerii wariantu WooCommerce, a już przypisane obrazy działają dalej.'],
        ],
        [
            'en' => ['title' => '360-degree spin', 'desc' => 'Ordered spin frames on the Reel tab; drag/swipe/keyboard viewer with reserved aspect ratio above the gallery.'],
            'pl' => ['title' => 'Obrót 360 stopni', 'desc' => 'Kolejne klatki obrotu na zakładce Reel; podgląd nad galerią obraca się przeciąganiem, przesunięciem palca i strzałkami na klawiaturze, a miejsce na niego jest zarezerwowane z góry.'],
        ],
        [
            'en' => ['title' => 'Video autoplay rules', 'desc' => 'Reel > Video Autoplay: skip mobile autoplay, play in-view only and respect prefers-reduced-motion when FREE autoplay is on.'],
            'pl' => ['title' => 'Reguły autoodtwarzania wideo', 'desc' => 'Reel > Video Autoplay: bez autoodtwarzania na urządzeniach mobilnych, start dopiero, gdy wideo jest widoczne na ekranie, i uwzględnienie prefers-reduced-motion, gdy autoodtwarzanie w darmowym Reel jest włączone.'],
        ],
        [
            'en' => ['title' => 'CDN & lazy media', 'desc' => 'Reel > CDN Media: rewrite spin-frame and variation-gallery image URLs to a CDN origin and defer spin-frame preloads and self-hosted video until in-view.'],
            'pl' => ['title' => 'CDN i leniwe ładowanie', 'desc' => 'Reel > CDN Media: adresy klatek obrotu i obrazów galerii wariantów przepisane na CDN oraz ładowanie klatek i wideo z własnego serwera dopiero, gdy pojawią się na ekranie.'],
        ],
    ],
];
