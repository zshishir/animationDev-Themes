console.log("AnimationDev custom.js loaded");

document.addEventListener("DOMContentLoaded", function () {

    console.log("DOM Loaded");

    if (typeof Fancybox !== "undefined") {

        console.log("Fancybox Loaded");

        Fancybox.bind("[data-fancybox]");

    } else {

        console.log("Fancybox NOT Loaded");

    }

});
document.addEventListener("DOMContentLoaded", function () {

    if (document.querySelector(".featuredSwiper")) {

        new Swiper(".featuredSwiper", {

            slidesPerView: 4,
            spaceBetween: 30,
            loop: true,

            autoplay: {
                delay: 3000,
            },

            breakpoints: {

                320: {
                    slidesPerView: 1.2
                },

                768: {
                    slidesPerView: 2
                },

                1024: {
                    slidesPerView: 4
                }

            }

        });

    }

});

document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.animationdev-card').forEach(function (card) {

        card.addEventListener('click', function (e) {

            // Don't redirect when clicking any existing link/button
            if (
                e.target.closest('a') ||
                e.target.closest('button') ||
                e.target.closest('.animationdev-buttons')
            ) {
                return;
            }

            // Get product URL from the image link
            const productLink = card.querySelector('.animationdev-image-link');

            if (productLink) {
                window.location.href = productLink.href;
            }

        });

        // Make the card feel clickable
        card.style.cursor = 'pointer';

    });

});