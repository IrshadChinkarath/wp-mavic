<?php
/**
 * Plugin Name: Maviq Single Page Navigation & Menu Underline Fix
 * Description: Ensures only the active menu item displays the underline, enables scrollspy, and fixes on-page anchor scrolling.
 */

// 1. Remove automatic current-menu-item classes from all hash menu items except #home on initial render
add_filter('nav_menu_css_class', function($classes, $item, $args) {
    if (isset($args->theme_location) && $args->theme_location === 'primary') {
        if (strpos($item->url, '#') !== false) {
            $classes = array_diff($classes, [
                'current-menu-item',
                'current_page_item',
                'current-menu-ancestor',
                'current_page_ancestor',
                'current-menu-parent',
                'current_page_parent'
            ]);
            // Only #home starts active at initial load
            if (strpos($item->url, '#home') !== false) {
                $classes[] = 'current-menu-item';
                $classes[] = 'active';
            }
        }
    }
    return $classes;
}, 20, 3);

// 2. Inject CSS so only active or hovered menu item shows the underline
add_action('wp_head', function() {
    ?>
    <style id="maviq-menu-line-fix">
        /* Reset all lines to hidden by default */
        #header-wrap .primary-menu > li > a .line-menu,
        #header-wrap.header-layout2 .primary-menu > li > a .line-menu {
            width: 0% !important;
            left: -15px !important;
            transition: all 0.3s cubic-bezier(0.25, 1, 0.5, 1) !important;
        }

        /* Show line ONLY on active (.current-menu-item, .current, .active) or :hover */
        #header-wrap .primary-menu > li:hover > a .line-menu,
        #header-wrap .primary-menu > li.current-menu-item > a .line-menu,
        #header-wrap .primary-menu > li.current > a .line-menu,
        #header-wrap .primary-menu > li.active > a .line-menu,
        #header-wrap.header-layout2 .primary-menu > li:hover > a .line-menu,
        #header-wrap.header-layout2 .primary-menu > li.current-menu-item > a .line-menu,
        #header-wrap.header-layout2 .primary-menu > li.current > a .line-menu,
        #header-wrap.header-layout2 .primary-menu > li.active > a .line-menu,
        #header-wrap.header-layout2 .primary-menu > li > a.current .line-menu,
        #header-wrap.header-layout2 .primary-menu > li > a.active .line-menu {
            width: 100% !important;
            left: 0 !important;
        }

        /* Text color matching active state */
        #header-wrap.header-layout2 .primary-menu > li:hover > a,
        #header-wrap.header-layout2 .primary-menu > li.current-menu-item > a,
        #header-wrap.header-layout2 .primary-menu > li.current > a,
        #header-wrap.header-layout2 .primary-menu > li.active > a,
        #header-wrap.header-layout2 .primary-menu > li > a.current,
        #header-wrap.header-layout2 .primary-menu > li > a.active {
            color: #1f359e !important;
        }
    </style>
    <?php
}, 99);

// 3. Inject JavaScript for dynamic ScrollSpy & smooth anchor scrolling
add_action('wp_footer', function() {
    ?>
    <script id="maviq-scrollspy-script">
    (function($) {
        $(document).ready(function() {
            var $menuItems = $('.primary-menu > li');
            var $menuLinks = $('.primary-menu > li > a[href*="#"]');

            function updateScrollSpy() {
                var scrollPos = $(window).scrollTop() + 140;
                var currentSection = '';

                $menuLinks.each(function() {
                    var href = $(this).attr('href');
                    var hashIdx = href.indexOf('#');
                    if (hashIdx !== -1) {
                        var hash = href.substring(hashIdx);
                        if (hash && hash !== '#' && $(hash).length) {
                            var top = $(hash).offset().top;
                            var height = $(hash).outerHeight();
                            if (scrollPos >= top && scrollPos < top + height) {
                                currentSection = hash;
                            }
                        }
                    }
                });

                if ($(window).scrollTop() < 250 || !currentSection) {
                    currentSection = '#home';
                }

                $menuItems.removeClass('current-menu-item current active');
                $menuLinks.removeClass('current active');

                $menuLinks.each(function() {
                    var href = $(this).attr('href');
                    if (href.indexOf(currentSection) !== -1) {
                        $(this).addClass('current active');
                        $(this).parent('li').addClass('current-menu-item current active');
                    }
                });
            }

            // Smooth click scroll with header offset
            $menuLinks.on('click', function(e) {
                var href = $(this).attr('href');
                var hashIdx = href.indexOf('#');
                if (hashIdx !== -1) {
                    var hash = href.substring(hashIdx);
                    if (hash && $(hash).length) {
                        e.preventDefault();
                        var headerHeight = $('#header-wrap').outerHeight() || 95;
                        var targetTop = $(hash).offset().top - headerHeight + 5;
                        if (hash === '#home') targetTop = 0;

                        $('html, body').stop().animate({
                            scrollTop: targetTop
                        }, 500, function() {
                            updateScrollSpy();
                        });
                    }
                }
            });

            $(window).on('scroll resize', updateScrollSpy);
            setTimeout(updateScrollSpy, 200);
        });
    })(jQuery);
    </script>
    <?php
}, 99);
