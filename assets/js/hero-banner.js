/**
 * Luxury Hero Banner & Category Showcase Slider Initializers
 * JARWAYA JEWELS
 */
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Swiper === 'undefined') {
        return;
    }

    if (document.querySelector('.luxury-hero-slider')) {
        new Swiper('.luxury-hero-slider', {
            loop: true,
            effect: 'fade',
            fadeEffect: {
                crossFade: true
            },
            speed: 1000,
            autoplay: {
                delay: 5500,
                disableOnInteraction: false,
                pauseOnMouseEnter: true
            },
            pagination: {
                el: '.luxury-hero-slider .swiper-pagination',
                clickable: true
            },
            navigation: {
                nextEl: '.luxury-hero-slider .swiper-button-next',
                prevEl: '.luxury-hero-slider .swiper-button-prev'
            },
            keyboard: {
                enabled: true
            },
            a11y: {
                prevSlideMessage: 'Previous slide',
                nextSlideMessage: 'Next slide'
            }
        });
    }

    // Category Showcase Slider: displays 3 cards cleanly on desktop and activates
    // slider controls automatically whenever a 4th+ card is added (or on tablet/mobile)
    var catSwiperEl = document.querySelector('.categories-swiper');
    if (catSwiperEl) {
        var slideCount = catSwiperEl.querySelectorAll('.swiper-slide').length;
        var sliderWrap = catSwiperEl.closest('.categories-slider-wrap');

        function syncCategorySliderState(swiper) {
            if (!sliderWrap) return;
            var perView = Number(swiper.params.slidesPerView) || 3;
            sliderWrap.classList.toggle('has-slider-controls', slideCount > perView);
        }

        new Swiper('.categories-swiper', {
            slidesPerView: 1.15,
            spaceBetween: 20,
            watchOverflow: true,
            grabCursor: true,
            speed: 650,
            breakpoints: {
                640: {
                    slidesPerView: 2,
                    spaceBetween: 26
                },
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 36
                }
            },
            navigation: {
                nextEl: '.categories-nav-next',
                prevEl: '.categories-nav-prev'
            },
            pagination: {
                el: '.categories-swiper-pagination',
                clickable: true
            },
            on: {
                init: function () {
                    syncCategorySliderState(this);
                },
                breakpoint: function () {
                    syncCategorySliderState(this);
                },
                resize: function () {
                    syncCategorySliderState(this);
                }
            }
        });
    }
});
