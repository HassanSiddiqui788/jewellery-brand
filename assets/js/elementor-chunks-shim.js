/**
 * Pre-registers safe Elementor dynamic chunk modules so elementor-frontend.min.js
 * never attempts network fetches for missing optional chunk bundles.
 */
(function (w) {
    'use strict';
    var chunks = w.__elementorChunks = w.__elementorChunks || {};
    var names = [
        'section-stretched-section',
        'background-slideshow',
        'background-video',
        'section-shapes',
        'container-shapes',
        'container-grid-container',
        'handles-position',
        'accordion',
        'alert',
        'counter',
        'progress',
        'tabs',
        'toggle',
        'video',
        'image-carousel',
        'text-editor',
        'wp-audio',
        'nested-tabs',
        'nested-accordion',
        'contact-buttons',
        'floating-bars-var-1',
        'text-path',
        'lightbox-lightbox',
        'share-link'
    ];
    function StubModule() {}
    StubModule.prototype = { onInit: function () {}, bindEvents: function () {} };
    names.forEach(function (name) {
        if (!chunks[name]) {
            chunks[name] = { __esModule: true, default: StubModule };
        }
    });
})(window);
