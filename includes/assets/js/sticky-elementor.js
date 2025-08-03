(function ($) {
    "use strict";

    var WidgetStickyHandler = function ($scope, $) {

        var sticky_settings = $scope.data('settings') || {};
        var sticky_container = $scope[0];

        if (sticky_settings.sticel_sticky_enabled === 'yes') {

            var Admin_offset = 0;
            var baseFontSize = parseFloat(getComputedStyle(document.documentElement).fontSize); // for rem/em
            var parentHeight = $scope[0].parentElement.offsetHeight; // for %
            var vhBase = window.innerHeight; // for vh

            /** Offset */
            var sticky_offset = sticky_settings.sticel_sticky_top?.size,
                sticky_offset_unit = sticky_settings.sticel_sticky_top.unit || 'px';

            if (document.body.classList.contains('admin-bar')) {
                switch (sticky_offset_unit) {
                    case 'px':
                        Admin_offset += 32;
                        break;
                    case 'vh':
                        Admin_offset += (32 / vhBase) * 100;
                        break;
                    case 'rem':
                        Admin_offset += 32 / baseFontSize;
                        break;
                    case 'em':
                        Admin_offset += 32 / parseFloat(getComputedStyle(sticky_container).fontSize);
                        break;
                    case '%':
                        Admin_offset += (32 / parentHeight) * 100;
                        break;
                }
            }

            var logoImages = sticky_container.querySelectorAll('img');

            /** Padding */
            var sticky_padding_top = sticky_settings.sticel_sticky_padding?.top || 0,
                sticky_padding_left = sticky_settings.sticel_sticky_padding?.left || 0,
                sticky_padding_right = sticky_settings.sticel_sticky_padding?.right || 0,
                sticky_padding_bottom = sticky_settings.sticel_sticky_padding?.bottom || 0,

                sticky_padding_unit = sticky_settings.sticel_sticky_padding.unit || 'px';

            /** Rotation */
            var sticky_rotate_x = sticky_settings.sticel_rotate_x?.size || 0,
                sticky_rotate_x_unit = sticky_settings.sticel_rotate_x?.unit || 'deg';

            var sticky_rotate_y = sticky_settings.sticel_rotate_y?.size || 0,
                sticky_rotate_y_unit = sticky_settings.sticel_rotate_y?.unit || 'deg';


            /** Width */
            var sticky_width = sticky_settings.sticel_sticky_width?.size || '',
                sticky_width_unit = sticky_settings.sticel_sticky_width?.unit || 'px';

            /** BG */
            var sticky_bg_color = sticky_settings.sticel_sticky_background || '';

            /** Animation */
            var sticky_animation = sticky_settings.sticel_sticky_animation || 'none';

            /** Hide header after scroll */
            var hide_on_scroll_down = false;

            /** Delay scroll */
            var stickyDelay = parseInt(sticky_settings.sticel_sticky_delay || 0);

            var lastScrollTop = 0;


            /**Shrink Logo */

            var shrinkLogoHeight = sticky_settings.sticel_logo_shrink_height.size;

            if (window.innerWidth > 1025) {
                sticky_offset = sticky_settings.sticel_sticky_top?.size;
                sticky_offset_unit = sticky_settings.sticel_sticky_top.unit || 'px';

                if (document.body.classList.contains('admin-bar')) {
                    sticky_offset = sticky_settings.sticel_sticky_top?.size + Admin_offset;
                    sticky_offset_unit = sticky_settings.sticel_sticky_top.unit || 'px';
                }


                sticky_padding_top = sticky_settings.sticel_sticky_padding?.top || 0,
                    sticky_padding_left = sticky_settings.sticel_sticky_padding?.left || 0,
                    sticky_padding_right = sticky_settings.sticel_sticky_padding?.right || 0,
                    sticky_padding_bottom = sticky_settings.sticel_sticky_padding?.bottom || 0,
                    sticky_padding_unit = sticky_settings.sticel_sticky_padding.unit || 'px';

                sticky_rotate_x = sticky_settings.sticel_rotate_x?.size || 0;
                sticky_rotate_x_unit = sticky_settings.sticel_rotate_x?.unit || 'deg';
                sticky_rotate_y = sticky_settings.sticel_rotate_y?.size || 0;
                sticky_rotate_y_unit = sticky_settings.sticel_rotate_y?.unit || 'deg';

                sticky_width = sticky_settings.sticel_sticky_width?.size || '';
                sticky_width_unit = sticky_settings.sticel_sticky_width?.unit || 'px';

                sticky_bg_color = sticky_settings.sticel_sticky_background || '';

                hide_on_scroll_down = sticky_settings.hide_on_scroll_down === 'yes';

                stickyDelay = sticky_settings.sticel_sticky_delay || 0;

                shrinkLogoHeight = sticky_settings.sticel_logo_shrink_height.size;


            } else if (window.innerWidth <= 1024 && window.innerWidth > 767) {
                sticky_offset = sticky_settings.sticel_sticky_top_tablet?.size;
                sticky_offset_unit = sticky_settings.sticel_sticky_top_tablet?.unit || 'px';

                sticky_padding_top = sticky_settings.sticel_sticky_padding_tablet?.top || 0,
                    sticky_padding_left = sticky_settings.sticel_sticky_padding_tablet?.left || 0,
                    sticky_padding_right = sticky_settings.sticel_sticky_padding_tablet?.right || 0,
                    sticky_padding_bottom = sticky_settings.sticel_sticky_padding_tablet?.bottom || 0,
                    sticky_padding_unit = sticky_settings.sticel_sticky_padding_tablet?.unit || 'px';

                sticky_rotate_x = sticky_settings.sticel_rotate_x_tablet?.size || 0;
                sticky_rotate_x_unit = sticky_settings.sticel_rotate_x_tablet?.unit || 'deg';

                sticky_width = sticky_settings.sticel_sticky_width?.size || '';
                sticky_width_unit = sticky_settings.sticel_sticky_width?.unit || 'px';

                sticky_bg_color = sticky_settings.sticel_sticky_background_tablet || '';

                hide_on_scroll_down = sticky_settings.hide_on_scroll_down_tablet === 'yes';

                stickyDelay = sticky_settings.sticel_sticky_delay_tablet || 0;

                shrinkLogoHeight = sticky_settings.sticel_logo_shrink_height_tablet.size || shrinkLogoHeight;

            } else if (window.innerWidth <= 767) {
                sticky_offset = sticky_settings.sticel_sticky_top_mobile?.size;
                sticky_offset_unit = sticky_settings.sticel_sticky_top_mobile?.unit || 'px';

                sticky_padding_top = sticky_settings.sticel_sticky_padding_mobile?.top || 0,
                    sticky_padding_left = sticky_settings.sticel_sticky_padding_mobile?.left || 0,
                    sticky_padding_right = sticky_settings.sticel_sticky_padding_mobile?.right || 0,
                    sticky_padding_bottom = sticky_settings.sticel_sticky_padding_mobile?.bottom || 0,
                    sticky_padding_unit = sticky_settings.sticel_sticky_padding_mobile?.unit || 'px';

                sticky_rotate_x = sticky_settings.sticel_rotate_x_mobile?.size || 0;
                sticky_rotate_x_unit = sticky_settings.sticel_rotate_x_mobile?.unit || 'deg';

                sticky_width = sticky_settings.sticel_sticky_width_mobile?.size || '';
                sticky_width_unit = sticky_settings.sticel_sticky_width_mobile?.unit || 'px';

                sticky_bg_color = sticky_settings.sticel_sticky_background_mobile || '';

                hide_on_scroll_down = sticky_settings.hide_on_scroll_down_mobile === 'yes';

                stickyDelay = sticky_settings.sticel_sticky_delay_mobile || 0;

                shrinkLogoHeight = sticky_settings.sticel_logo_shrink_height_mobile.size || shrinkLogoHeight;

            }

            var originalOffsetTop = sticky_container.offsetTop + sticky_container.getBoundingClientRect().top + window.scrollY - document.documentElement.scrollTop;


            function onScrollStickyHandler() {

                var scrollTop = window.scrollY || document.documentElement.scrollTop;

                // if (scrollTop >= originalOffsetTop - parseInt(sticky_offset)) {
                // if (scrollTop > parseInt(sticky_offset)) {
                // if (scrollTop >= originalOffsetTop - sticky_offset) {
                //  if (scrollTop > 0 && scrollTop >= originalOffsetTop - parseInt(sticky_offset)) {
                // if (scrollTop > 0 && scrollTop >= originalOffsetTop - parseInt(sticky_offset) + stickyDelay) {
                // if (scrollTop > 0 && scrollTop >= originalOffsetTop - parseInt(sticky_offset) + parseInt(stickyDelay)) {

                if (scrollTop > parseInt(stickyDelay)) {


                    sticky_container.classList.add('yes-is-sticky');

                    sticky_container.classList.remove('sticel-anim-fade-in', 'sticel-anim-slide-up', 'sticel-anim-slide-down', 'sticel-anim-zoom-in', 'sticel-anim-flip-in');

                    if (sticky_animation !== 'none') {
                        sticky_container.classList.add('sticel-anim-' + sticky_animation);
                    }

                    if (sticky_container.classList.contains('yes-is-sticky')) {
                        sticky_container.style.top = sticky_offset + sticky_offset_unit;

                        sticky_container.style.padding = sticky_padding_top + sticky_padding_unit + ' ' + sticky_padding_right + sticky_padding_unit + ' ' + sticky_padding_bottom + sticky_padding_unit + ' ' + sticky_padding_left + sticky_padding_unit;

                        sticky_container.style.transform = 'rotateX(' + sticky_rotate_x + sticky_rotate_x_unit + ') rotateY(' + sticky_rotate_y + sticky_rotate_y_unit + ')';

                        sticky_container.style.width = sticky_width + sticky_width_unit;
                        sticky_container.style.backgroundColor = sticky_bg_color;
                    }

                    if (hide_on_scroll_down) {
                        if (scrollTop > lastScrollTop) {
                            sticky_container.classList.add('sticel-hide-on-scroll');
                        } else {
                            sticky_container.classList.remove('sticel-hide-on-scroll');
                        }
                        lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
                    }

                    logoImages.forEach(function (img) {
                        // Store original height if needed later
                        if (!img.dataset.originalHeight) {
                            img.dataset.originalHeight = img.offsetHeight;
                        }

                        // Add shrink class on sticky
                        if (!img.classList.contains('sticel-logo-shrink')) {
                            img.classList.add('sticel-logo-shrink');
                            img.style.removeProperty('height');
                        }

                        // Apply new height with !important
                        img.style.setProperty('height', shrinkLogoHeight + 'px', 'important');

                    });

                } else {

                    sticky_container.style.top = '';
                    sticky_container.style.padding = '';

                    sticky_container.style.transform = '';
                    sticky_container.style.transform = 'rotateX(0deg) rotateY(0deg)';

                    sticky_container.style.width = '';
                    sticky_container.style.backgroundColor = '';

                    sticky_container.classList.remove(
                        'sticel-anim-fade-in',
                        'sticel-anim-slide-up',
                        'sticel-anim-slide-down',
                        'sticel-anim-zoom-in',
                        'sticel-anim-flip-in'
                    );

                    logoImages.forEach(function (img) {
                        img.classList.remove('sticel-logo-shrink');
                        img.style.removeProperty('height');
                    });

                    sticky_container.classList.remove('yes-is-sticky');
                    // }
                }
            }

            window.addEventListener('scroll', onScrollStickyHandler);
            onScrollStickyHandler();
        }

        function WidgetsScrollStickyHandler() {
            var scrollTop = window.scrollY || document.documentElement.scrollTop;

            if (scrollTop > 0) {
                $(sticky_container).addClass('widgets-yes-is-sticky');
            } else {
                $(sticky_container).removeClass('widgets-yes-is-sticky');
            }
        }

        function hexToHue(hex) {
            const r = parseInt(hex.substr(1, 2), 16) / 255;
            const g = parseInt(hex.substr(3, 2), 16) / 255;
            const b = parseInt(hex.substr(5, 2), 16) / 255;

            const max = Math.max(r, g, b), min = Math.min(r, g, b);
            let h;
            if (max === min) {
                h = 0;
            } else if (max === r) {
                h = (60 * ((g - b) / (max - min)) + 360) % 360;
            } else if (max === g) {
                h = (60 * ((b - r) / (max - min)) + 120) % 360;
            } else {
                h = (60 * ((r - g) / (max - min)) + 240) % 360;
            }
            return Math.round(h);
        }

        window.addEventListener('scroll', WidgetsScrollStickyHandler);

        const backToTop = document.getElementById("sticky-back-to-top");

        if (backToTop) {
            window.addEventListener("scroll", () => {
                backToTop.style.display = window.scrollY > 300 ? "flex" : "none";
            });

            backToTop.addEventListener("click", () => {
                backToTop.classList.add("clicked-animation");
                window.scrollTo({
                    top: 0,
                    behavior: "smooth"
                });
                setTimeout(() => {
                    backToTop.classList.remove("clicked-animation");
                }, 500);
            });
        }


    };

    $(window).on('elementor/frontend/init', function () {
        elementorFrontend.hooks.addAction(
            'frontend/element_ready/container',
            WidgetStickyHandler
        );
    });

})(jQuery);