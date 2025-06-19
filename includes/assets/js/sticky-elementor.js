jQuery(window).on('elementor/frontend/init', function () {
    elementorFrontend.hooks.addAction('frontend/element_ready/container', function ($scope, $) {
        var settings = $scope.data('settings') || {};

        if (settings.sticel_sticky_enabled === 'yes') {
            var offset = parseInt(settings.sticel_sticky_top || 0);
            var originalStyles = {
                position: $scope.css('position'),
                top: $scope.css('top'),
                width: $scope.css('width'),
                zIndex: $scope.css('z-index'),
                backgroundColor: $scope.css('background-color'),
                paddingTop: $scope.css('padding-top'),
                paddingRight: $scope.css('padding-right'),
                paddingBottom: $scope.css('padding-bottom'),
                paddingLeft: $scope.css('padding-left')
            };

            jQuery(window).on('scroll.sticky-elementor', function () {
                if (jQuery(window).scrollTop() > offset) {
                    if (!$scope.hasClass('sticky-element-active')) {
                        $scope.addClass('sticky-element-active').css({
                            position: 'fixed',
                            top: offset + 'px',
                            zIndex: '9999',
                            width: settings.sticel_sticky_width || $scope.outerWidth() + 'px',
                            backgroundColor: settings.sticel_sticky_background || originalStyles.backgroundColor,
                            paddingTop: settings.sticel_sticky_padding?.top + 'px' || originalStyles.paddingTop,
                            paddingRight: settings.sticel_sticky_padding?.right + 'px' || originalStyles.paddingRight,
                            paddingBottom: settings.sticel_sticky_padding?.bottom + 'px' || originalStyles.paddingBottom,
                            paddingLeft: settings.sticel_sticky_padding?.left + 'px' || originalStyles.paddingLeft
                        });

                        // if (settings.sticel_sticky_animation) {
                        //     $scope.addClass(settings.sticel_sticky_animation);
                        // }
                    }
                } else {
                    $scope.removeClass('sticky-element-active').css(originalStyles);

                    // if (settings.sticel_sticky_animation) {
                    //     $scope.removeClass(settings.sticel_sticky_animation);
                    // }
                }
            });
        }
    });
});
