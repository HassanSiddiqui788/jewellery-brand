<?php
/**
 * JARWAYA JEWELS — Editorial Journal Articles Registry
 * Preserves existing URL routes (`blog/posts/<slug>/index.php` and `blog/article.php?post=<slug>`)
 * while providing cohesive, authentic jewellery brand articles.
 */

if (!function_exists('get_journal_articles')) {
    /**
     * @return array<int, array<string, mixed>>
     */
    function get_journal_articles(): array
    {
        return [
            [
                'slug' => 'the-creative-journey-5-steps-to-reawaken-inspiration',
                'title' => 'Sculptural Balance: Designing Modern Jewels That Endure',
                'category' => 'Craftsmanship',
                'date' => 'November 18, 2026',
                'read_time' => '4 min read',
                'image' => 'assets/images/2020/04/tamara-bellis-nbC4EyCxhb8-unsplash-1024x683.jpg',
                'inline_image' => 'assets/images/home-luxury/promo-ethnic.jpg',
                'excerpt' => 'How deliberate weight, warm metallic tones, and architectural proportion come together behind every JARWAYA silhouette.',
                'quote' => 'True refinement lives where proportion feels effortless on the skin—neither too heavy nor easily forgotten.',
                'lead' => 'Every memorable piece of jewellery starts long before a clasp is soldered or a stone bezel is set. It begins with observing how light traces an angular collarbone or catches a soft cuff at dusk.',
                'sections' => [
                    [
                        'heading' => 'Harmony Over Ornament',
                        'body' => 'When designing across contemporary Western styles and expressive Eastern silhouettes, our atelier looks first at silhouette geometry. A bracelet link should articulate silently along the wrist, while chandelier earrings must stay comfortable through long evening gatherings.'
                    ],
                    [
                        'heading' => 'Surface Luminosity & Finish',
                        'body' => 'Brushed antique finishes soften bold silhouettes, whereas mirror-polished bevels catch candlelit warmth. Pairing coffee-bronze undertones with silver crystal facets allows a single collection to shift gracefully between celebratory ceremonies and everyday dressing.'
                    ],
                ],
            ],
            [
                'slug' => 'the-inspiration-behind-the-universal-strength-collection',
                'title' => 'Western Chains & Heritage Drops: Curating Two Aesthetics',
                'category' => 'Collections',
                'date' => 'November 04, 2026',
                'read_time' => '5 min read',
                'image' => 'assets/images/2020/04/rashid-khreiss-My2R_GyYnvg-unsplash-1024x630.jpg',
                'inline_image' => 'assets/images/home-luxury/hero-western-silver.jpg',
                'excerpt' => 'Exploring the dialogue between sculpted Western cuffs and celebratory filigree pieces designed for Pakistani wardrobes.',
                'quote' => 'A modern jewellery box bridges occasions seamlessly—clean minimal chains by afternoon, commanding filigree by night.',
                'lead' => 'Contemporary wardrobes rarely belong to a single aesthetic. Morning hours call for crisp architectural lines, while evening occasions invite dramatic lustre and rhythmic movement.',
                'sections' => [
                    [
                        'heading' => 'Layering Without Visual Noise',
                        'body' => 'Start with a smooth herringbone or box chain resting high on the collarbone, then balance it with a delicate pendant an inch below. Leaving negative space between tiers lets each link structure breathe clearly.'
                    ],
                    [
                        'heading' => 'Honouring Traditional Occasions',
                        'body' => 'When pairing ethnic earrings or statement collar necklaces with richly textured attire, let one focal jewel anchor the neckline or frame the face so the ensemble remains composed and dignified.'
                    ],
                ],
            ],
            [
                'slug' => 'inspiration-behind-the-new-chakras-collection',
                'title' => 'Selecting Statement Necklaces for Every Neckline',
                'category' => 'Styling Guide',
                'date' => 'October 22, 2026',
                'read_time' => '4 min read',
                'image' => 'assets/images/2020/04/carmen-lopez-oeFneUxJya4-unsplash-706x1024.jpg',
                'inline_image' => 'assets/images/2020/10/05-1.jpg',
                'excerpt' => 'A practical atelier guide to pairing collared, plunging, and classic scoop necklines with the right necklace length.',
                'quote' => 'The finest necklace frames the fabric line cleanly rather than competing against embroidery or lapels.',
                'lead' => 'Choosing a necklace often comes down to proportion relative to your neckline. The right drop length elongates posture and directs attention effortlessly toward the face.',
                'sections' => [
                    [
                        'heading' => 'Collars & Structured Lapels',
                        'body' => 'Compact chokers and crisp filigree collars mirror structured necklines beautifully. Pair open shirt collars with fine pendants that fall smoothly inside the open V-line.'
                    ],
                    [
                        'heading' => 'Minimal Studs vs. Chandelier Drops',
                        'body' => 'If a necklace carries detailed stonework, balance the silhouette with clean sculptural studs. Conversely, when opting for sleek cuffs and bare necklines, dramatic drop earrings bring instant equilibrium.'
                    ],
                ],
            ],
            [
                'slug' => 'holiday-inspiration-the-night-sky',
                'title' => 'Evening Silhouettes: Styling Under Low Ambient Light',
                'category' => 'Editorial',
                'date' => 'October 09, 2026',
                'read_time' => '3 min read',
                'image' => 'assets/images/2020/04/wu-yi-1eLUs_frRpU-unsplash-1024x630.jpg',
                'inline_image' => 'assets/images/home-luxury/hero-ethnic-gold.jpg',
                'excerpt' => 'How faceted silver baguettes and warm gold-toned bracelets capture candlelight across formal dinner settings.',
                'quote' => 'In twilight lighting, polished curved metal speaks louder than size alone.',
                'lead' => 'Jewellery comes alive differently after sunset. Under warm chandelier light or soft evening lamps, smooth undulating links and precision-cut stones reflect subtle gleams with every gesture.',
                'sections' => [
                    [
                        'heading' => 'Wrist Architecture in Motion',
                        'body' => 'Stacked tennis bracelets paired alongside one wide mesh cuff catch light every time a glass is lifted or a shawl draped. Keeping tones unified—either all antique silver or champagne gold—creates effortless sophistication.'
                    ],
                ],
            ],
            [
                'slug' => 'introducing-the-beautiful-you-in-honor-of-autism-awareness',
                'title' => 'The Art of Thoughtful Jewellery Gifting',
                'category' => 'Styling Guide',
                'date' => 'September 27, 2026',
                'read_time' => '4 min read',
                'image' => 'assets/images/2020/04/brooke-cagle-kElEigko7PU-unsplash-1024x630.jpg',
                'inline_image' => 'assets/images/home-luxury/promo-gift.jpg',
                'excerpt' => 'How to choose timeless keepsake bracelets, versatile earrings, and keepsake boxing for memorable celebrations.',
                'quote' => 'A keepsake becomes meaningful when presentation, proportion, and daily wearability meet.',
                'lead' => 'Selecting jewellery for someone close involves observing the small silhouettes they already gravitate toward—whether subtle metallic links, dainty geometric studs, or classic pearl accents.',
                'sections' => [
                    [
                        'heading' => 'Adjustable Sizing & Comfort',
                        'body' => 'Extender bracelets and timeless stud earrings offer natural gifting confidence, eliminating guesswork around exact measurements while preserving heirloom poise.'
                    ],
                ],
            ],
            [
                'slug' => 'end-of-year-reflections',
                'title' => 'Preserving Luminosity: Essential Care for Your Collection',
                'category' => 'Craftsmanship',
                'date' => 'September 12, 2026',
                'read_time' => '4 min read',
                'image' => 'assets/images/2020/04/andreea-ch-sg04qE6u5kU-unsplash-1024x683.jpg',
                'inline_image' => 'assets/images/2020/09/image_68_v2.jpg',
                'excerpt' => 'Practical routines for storing, buffing, and safeguarding cherished bracelets, earrings, and necklaces across seasons.',
                'quote' => 'Five quiet seconds with a soft polishing cloth after evening wear keeps pieces radiant for years.',
                'lead' => 'Even the most resilient stainless alloys and fine finishes appreciate gentle stewardship. Keeping pieces separated avoids fine micro-scratches and preserves mirror luster.',
                'sections' => [
                    [
                        'heading' => 'Storage & Perfume Discipline',
                        'body' => 'Always apply fragrance and skincare before fastening necklaces and wrist cuffs. After wearing, wipe surfaces gently with a dry lint-free cloth and store inside separate soft pouches away from humidity.'
                    ],
                ],
            ],
        ];
    }

    function get_journal_article_by_slug(string $slug): ?array
    {
        $slug = basename(trim($slug));
        foreach (get_journal_articles() as $article) {
            if ($article['slug'] === $slug) {
                return $article;
            }
        }
        return null;
    }
}
