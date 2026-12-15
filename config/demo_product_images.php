<?php

declare(strict_types=1);

/**
 * Centralized Temporary Demo Product Image Mapping
 *
 * IMPORTANT:
 * - Demo images are stored locally under `assets/images/demo-products/` and are NOT saved in MySQL.
 * - To replace any temporary demo photo with your actual product photograph later, simply
 *   change the filename below (e.g. 'western-gold-earrings.jpg' => 'my-original-earrings.jpg').
 *   Zero database updates required.
 */
return [
    'base_dir' => 'assets/images/demo-products/',

    // Primary mapping by Database Product ID (`products.id`)
    'by_id' => [
        1 => 'western-layered-necklace.jpg',   // Splash Golden Necklace (Necklaces - Western)
        2 => 'kundan-necklace.jpg',            // Exuberant Golden Necklace (Necklaces - Ethnic)
        3 => 'gold-minimalist-bracelet.jpg',   // Miro Jewelry Golden Bracelet (Bracelets - Western)
        4 => 'ethnic-bracelet.jpg',            // Blush Golden Bracelet (Bracelets - Ethnic)
        5 => 'ethnic-jhumka-earrings.jpg',     // Portlligat Golden Earrings (Earrings - Ethnic)
        6 => 'western-gold-earrings.jpg',      // Curves Golden Earrings (Earrings - Western)
    ],

    // Secondary mapping by Product Slug (handles slug lookups & detail pages)
    'by_slug' => [
        'splash-golden-necklace'        => 'western-layered-necklace.jpg',
        'exuberant-golden-necklace'     => 'kundan-necklace.jpg',
        'miro-jewelry-golden-bracelet'  => 'gold-minimalist-bracelet.jpg',
        'blush-golden-bracelet'         => 'ethnic-bracelet.jpg',
        'arquitectura-golden-bracelet'  => 'ethnic-bracelet.jpg',
        'portlligat-golden-earrings'    => 'ethnic-jhumka-earrings.jpg',
        'curves-golden-earrings'        => 'western-gold-earrings.jpg',
    ],

    // Multi-image gallery angles per product slug (for product detail pages)
    'gallery_by_slug' => [
        'splash-golden-necklace'       => ['western-layered-necklace.jpg', 'western-statement-necklace.jpg'],
        'exuberant-golden-necklace'    => ['kundan-necklace.jpg', 'western-statement-necklace.jpg'],
        'miro-jewelry-golden-bracelet' => ['gold-minimalist-bracelet.jpg', 'western-cuff-bracelet.jpg'],
        'blush-golden-bracelet'        => ['ethnic-bracelet.jpg', 'western-cuff-bracelet.jpg'],
        'arquitectura-golden-bracelet' => ['ethnic-bracelet.jpg', 'western-cuff-bracelet.jpg'],
        'portlligat-golden-earrings'   => ['ethnic-jhumka-earrings.jpg', 'kundan-earrings.jpg'],
        'curves-golden-earrings'       => ['western-gold-earrings.jpg', 'western-silver-earrings.jpg'],

        // Uploaded Earrings multi-view galleries (stored in assets/images/uploads/products/earrings/)
        'gold-sphere-threader-earrings' => [
            'assets/images/uploads/products/earrings/gold-sphere-threader-main.jpg',
            'assets/images/uploads/products/earrings/gold-sphere-threader-flatlay.jpg',
            'assets/images/uploads/products/earrings/gold-sphere-threader-worn.jpg',
        ],
        'heart-bar-threader-earrings' => [
            'assets/images/uploads/products/earrings/heart-bar-threader-gold.jpg',
            'assets/images/uploads/products/earrings/heart-bar-threader-silver.jpg',
        ],
        'emerald-geometric-gold-studs' => [
            'assets/images/uploads/products/earrings/emerald-geometric-studs-main.jpg',
            'assets/images/uploads/products/earrings/emerald-geometric-studs-worn.jpg',
            'assets/images/uploads/products/earrings/emerald-geometric-studs-collection.jpg',
        ],
        'obsidian-geometric-gold-studs' => [
            'assets/images/uploads/products/earrings/obsidian-geometric-studs-main.jpg',
            'assets/images/uploads/products/earrings/obsidian-geometric-studs-worn.jpg',
        ],
        'emerald-gem-heart-gold-studs' => [
            'assets/images/uploads/products/earrings/emerald-heart-studs-main.jpg',
            'assets/images/uploads/products/earrings/emerald-heart-studs-model.jpg',
        ],
        'crystal-gem-heart-gold-studs' => [
            'assets/images/uploads/products/earrings/crystal-heart-studs-main.jpg',
            'assets/images/uploads/products/earrings/crystal-heart-studs-studio.jpg',
            'assets/images/uploads/products/earrings/crystal-heart-studs-worn.jpg',
            'assets/images/uploads/products/earrings/crystal-heart-studs-model.jpg',
        ],

        // Uploaded Necklaces multi-view galleries (stored in assets/images/uploads/products/necklaces/)
        'golden-clover-charm-necklace' => [
            'assets/images/uploads/products/necklaces/golden-clover-charm-main.jpg',
            'assets/images/uploads/products/necklaces/golden-clover-charm-flatlay.jpg',
        ],
        'enamel-heart-pearl-necklace' => [
            'assets/images/uploads/products/necklaces/enamel-heart-pearl-necklace.jpg',
        ],
        'halo-azure-silver-pendant' => [
            'assets/images/uploads/products/necklaces/halo-azure-silver-pendant.jpg',
        ],
        'solitaire-heart-gold-pendant' => [
            'assets/images/uploads/products/necklaces/solitaire-heart-gold-pendant.jpg',
        ],
        'geometric-triangle-silver-pendant' => [
            'assets/images/uploads/products/necklaces/geometric-triangle-silver-pendant.jpg',
        ],
    ],

    // Category fallback mapping (for any newly added products without an ID/slug override)
    'by_category' => [
        'necklaces' => 'western-layered-necklace.jpg',
        'bracelets' => 'gold-minimalist-bracelet.jpg',
        'earrings'  => 'western-gold-earrings.jpg',
    ],

    // Ultimate fallback image
    'default' => 'western-layered-necklace.jpg',
];
