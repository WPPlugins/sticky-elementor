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

            }

            // var placeholder = document.createElement('div');
            // placeholder.style.height = sticky_container.offsetHeight + 'px';
            // placeholder.style.display = 'none';
            // sticky_container.parentNode.insertBefore(placeholder, sticky_container);

            var originalOffsetTop = sticky_container.offsetTop + sticky_container.getBoundingClientRect().top + window.scrollY - document.documentElement.scrollTop;


            function onScrollStickyHandler() {

                var scrollTop = window.scrollY || document.documentElement.scrollTop;

                if (scrollTop > parseInt(sticky_offset)) { 
                // if (scrollTop >= originalOffsetTop - sticky_offset) {
                    
                    sticky_container.classList.add('yes-is-sticky');

                    sticky_container.classList.remove('sticel-anim-fade-in', 'sticel-anim-slide-up', 'sticel-anim-slide-down', 'sticel-anim-zoom-in', 'sticel-anim-flip-in');

                    if (sticky_animation !== 'none') {
                        sticky_container.classList.add('sticel-anim-' + sticky_animation);
                    }

                    // placeholder.style.display = 'block';
                    // sticky_container.style.position = 'fixed';
                    // sticky_container.style.zIndex = '9999';

                    if (sticky_container.classList.contains('yes-is-sticky')) {
                        sticky_container.style.top = sticky_offset + sticky_offset_unit;

                        sticky_container.style.padding = sticky_padding_top + sticky_padding_unit + ' ' + sticky_padding_right + sticky_padding_unit + ' ' + sticky_padding_bottom + sticky_padding_unit + ' ' + sticky_padding_left + sticky_padding_unit;

                        sticky_container.style.transform = 'rotateX(' + sticky_rotate_x + sticky_rotate_x_unit + ') rotateY(' + sticky_rotate_y + sticky_rotate_y_unit + ')';

                        sticky_container.style.width = sticky_width + sticky_width_unit;
                        sticky_container.style.backgroundColor = sticky_bg_color;
                    }



                } else {

                    // if (sticky_container.classList.contains('yes-is-sticky')) {
                        // placeholder.style.display = 'none';
                        // sticky_container.style.position = '';
                        // sticky_container.style.zIndex = '';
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


                        sticky_container.classList.remove('yes-is-sticky');
                    // }
                }
            }

            window.addEventListener('scroll', onScrollStickyHandler);
        }

        function WidgetsScrollStickyHandler() {
            var scrollTop = window.scrollY || document.documentElement.scrollTop;

            if (scrollTop > 0) {
                $(sticky_container).addClass('widgets-yes-is-sticky');
            } else {
                $(sticky_container).removeClass('widgets-yes-is-sticky');
            }
        }

        window.addEventListener('scroll', WidgetsScrollStickyHandler);
    };

    $(window).on('elementor/frontend/init', function () {
        elementorFrontend.hooks.addAction(
            'frontend/element_ready/container',
            WidgetStickyHandler
        );
    });

})(jQuery);