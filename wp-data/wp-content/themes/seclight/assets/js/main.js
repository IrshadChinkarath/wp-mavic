;(function ($) {

    "use strict";

    /* ===================
     Page reload
     ===================== */
    var scroll_top;
    var window_height;
    var window_width;
    var scroll_status = '';
    var lastScrollTop = 0;
    $(window).on('load', function () {
        $(".ct-loader").addClass('ct-loaded');
        window_width = $(window).width();
        seclight_col_offset();
        seclight_header_sticky();
        seclight_scroll_to_top();
        seclight_quantity_icon();
    });
    $(window).on('resize', function () {
        window_width = $(window).width();
       seclight_col_offset();
       seclight_header_sticky();
    });

    $(window).on('scroll', function () {
        scroll_top = $(window).scrollTop();
        window_height = $(window).height();
        window_width = $(window).width();
        if (scroll_top < lastScrollTop) {
            scroll_status = 'up';
        } else {
            scroll_status = 'down';
        }
        lastScrollTop = scroll_top;
       seclight_header_sticky();
       seclight_scroll_to_top();
    });

    $(document).ready(function () {

        /* =================
         Pie Chart
         =================== */
        $('.vc_pie_chart').each(function () {
            var pie_color = $(this).attr('data-pie-color');
            $(this).find('.vc_pie_chart_value').css('color', pie_color );
        });

        /* =================
         Menu Dropdown
         =================== */
        var $menu = $('.main-navigation');
        $menu.find('.primary-menu li').each(function () {
            var $submenu = $(this).find('> ul.sub-menu');
            if ($submenu.length == 1) {
                $(this).hover(function () {
                    if ($submenu.offset().left + $submenu.width() > $(window).width()) {
                        $submenu.addClass('back');
                    } else if ($submenu.offset().left < 0) {
                        $submenu.addClass('back');
                    }
                }, function () {
                    $submenu.removeClass('back');
                });
            }
        });
        $(".header-menu-toggle").on('click', function () {
            $(this).toggleClass('active');
            $(this).parents('.header-main').find('.header-navigation').toggle(600);
            $(this).parents('.header-main').find('.header-navigation').toggleClass('navigation-open');
        })
        /* =================
         Menu Mobile
         =================== */
        $('.main-navigation li.menu-item-has-children').append('<span class="main-menu-toggle"></span>');
        $('.main-menu-toggle').on('click', function () {
            $(this).parent().find('> .sub-menu').toggleClass('submenu-open');
            $(this).parent().find('> .sub-menu').slideToggle();
        });

        $("#main-menu-mobile .open-menu").on('click', function () {
            $(this).toggleClass('opened');
            $('.header-navigation').toggleClass('navigation-open');
            $('.menu-mobile-overlay').toggleClass('active');
            $('body').toggleClass('ovhidden');
        })

        $(".menu-mobile-close").on('click', function () {
            $(this).parents('.header-navigation').removeClass('navigation-open');
            $('.menu-mobile-overlay').removeClass('active');
            $('#main-menu-mobile .open-menu').removeClass('opened');
            $('body').removeClass('ovhidden');
        })

        $(".menu-mobile-overlay").on('click', function () {
            $(this).parents('#header-main').find('.header-navigation').removeClass('navigation-open');
            $(this).removeClass('active');
            $('#main-menu-mobile .open-menu').removeClass('opened');
            $('.header-navigation').removeClass('navigation-open');
            $('body').removeClass('ovhidden');
        })

        $(".primary-menu li a").on('click', function () {
            $(this).parents('.header-navigation').removeClass('navigation-open');
            $('.menu-mobile-overlay').removeClass('active');
            $('#main-menu-mobile .open-menu').removeClass('opened');
            $('.header-navigation').removeClass('navigation-open');
            $('body').removeClass('ovhidden');
        })

        /*
         ==================
         Menu Fullscreen
         ==================
         */
        var _child_gr = $(document).find(".ct-menu-fullscreen").find('ul.sub-menu');
        _child_gr.each(function () {
            var _this_gr = $(this);
            _this_gr.prepend('<li class="sub-menu-title">' + _this_gr.prev().html() + '</li>');
        });
        
        $('.header-menu-popup span').on('click', function (e) {
            e.preventDefault();
            $(this).parents('body').find('.ct-menu-fullscreen-wrap').toggleClass('open');
            $(this).parents('body').addClass('ovhidden');
        });

        $('.menu-fullscreen-head').on('click', function (e) {
            e.preventDefault();
            $(this).parents('.ct-menu-fullscreen-wrap').removeClass('open');
            $(this).parents('body').removeClass('ovhidden');
        });

        /* ===================
         Search Toggle
         ===================== */
        $('.h-btn-search').on('click', function (e) {
            e.preventDefault();
            $('.ct-search-popup').removeClass('remove').toggleClass('open');
            $('.widget_shopping_cart').removeClass('open');
            $('.ct-hidden-sidebar').removeClass('open');
            setTimeout(function () {
                $('.ct-search-popup').find('.search-field').focus();
            }, 200);
        });

        $('.h-hidden-sidebar').on('click', function (e) {
            e.preventDefault();
            $('.ct-hidden-sidebar').removeClass('remove').toggleClass('open');
            $('.widget_shopping_cart').removeClass('open');
        });
        
        $(document).on('click','.ct-close',function(e){
            $(this).parent().addClass('remove').removeClass('open');
            $(this).parents('.ct-modal').addClass('remove').removeClass('open');
            $(this).parent('.ct-modal').addClass('remove').removeClass('open');
            $(this).parent('.ct-hidden-sidebar').addClass('remove').removeClass('open');
            $(this).parents('body').removeClass('ovhidden');
            e.preventDefault();
        });
        $(document).on('click', function (e) {
            if (e.target.className == 'ct-modal ct-search-popup open')
                $('.ct-search-popup').removeClass('open').addClass('remove');
            if (e.target.className == 'ct-hidden-sidebar open')
                $('.ct-hidden-sidebar').removeClass('open').addClass('remove');
        });
        $(document).on('keyup',function(evt) {
            if (evt.keyCode == 27) {
               $('.ct-modal').addClass('remove').removeClass('open');
               $('.ct-hidden-sidebar').removeClass('open');
            }
        });

        /* Video 16:9 */
        $('.entry-video iframe').each(function () {
            var v_width = $(this).width();

            v_width = v_width / (16 / 9);
            $(this).attr('height', v_width + 35);
        });
        $('.entry-video .wp-video').each(function () {
            var v_width = $(this).width();

            v_width = (v_width / (16 / 9)) + 32;
            $(this).css('height', v_width + 'px');
        });
        $('.entry-video-intro .button-video').each(function () {
            $(this).on('click', function () {
                $(this).parents('.entry-video-intro').addClass('offintro');
                $(this).parents('.entry-video').find('.wp-video').addClass('onvideo');
                $(this).parents('.entry-video').find('.mejs-overlay-button').trigger('click');
            });
        });
        /* Images Light Box - Gallery:True */
        $('.images-light-box').each(function () {
            $(this).magnificPopup({
                delegate: 'a.light-box',
                type: 'image',
                gallery: {
                    enabled: true
                },
                mainClass: 'mfp-fade',
            });
        });

        $('.images-light-box-carousel').each(function () {
            $(this).magnificPopup({
                delegate: '.owl-item a.light-box',
                type: 'image',
                gallery: {
                    enabled: true
                },
                mainClass: 'mfp-fade',
            });
        });

        $('.image-light-box').each(function () {
            $(this).magnificPopup({
                delegate: 'a.light-box',
                type: 'image',
                gallery: {
                    enabled: false
                },
                mainClass: 'mfp-fade',
            });
        });

        /* Video Light Box */
        $('.ct-video-button, .btn-video, .btn-icon-popup, .slider-video-hidden').magnificPopup({
            type: 'iframe',
            mainClass: 'mfp-fade',
            removalDelay: 160,
            preloader: false,
            fixedContentPos: false
        });

        setTimeout(function () {
            $('.team-video-button').magnificPopup({
                type: 'iframe',
                mainClass: 'mfp-fade',
                removalDelay: 160,
                preloader: false,
                fixedContentPos: false
            });
        }, 350);

        /* =================
        WooCommerce
        =================== */
        $('#review_form').find("#comment").each(function (ev) {
            if (!$(this).val()) {
                $(this).attr("placeholder", "Your review *");
            }
        });

        $('.widget_product_search .search-field').find("input[type='text']").each(function (ev) {
            if (!$(this).val()) {
                $(this).attr("placeholder", "Search and Press Enter");
            }
        });

        $('.widget_newsletterwidget, .ct-newsletter').each(function () {
            var email_text = $(this).find('.tnp-field-email label').text();
            $(this).find('.tnp-field-email label').remove();
            $(this).find(".tnp-email").each(function (ev) {
                if (!$(this).val()) {
                    $(this).attr("placeholder", email_text);
                }
            });
            var firstname_text = $(this).find('.tnp-field-firstname label').text();
            $(this).find('.tnp-field-firstname label').remove();
            $(this).find(".tnp-firstname").each(function (ev) {
                if (!$(this).val()) {
                    $(this).attr("placeholder", firstname_text);
                }
            });
            var lastname_text = $(this).find('.tnp-field-lastname label').text();
            $(this).find('.tnp-field-lastname label').remove();
            $(this).find(".tnp-lastname").each(function (ev) {
                if (!$(this).val()) {
                    $(this).attr("placeholder", lastname_text);
                }
            });
        });

        $('.input-filled').each(function () {
            var input_icon = $(this).find('.input-icon');
            $(this).find('.wpcf7-form-control-wrap').append(input_icon);
        });

        $('.widget.woocommerce').each(function () {
            $(this).find('.widget-title').on('click', function () {
                $(this).toggleClass('opened');
                $(this).parent().find('.widget-content-inner').slideToggle();
            });
        });

        $('.site-menu-right .h-btn-cart, .mobile-menu-cart .h-btn-cart').on('click', function (e) {
            e.preventDefault();
            $(this).parents('#header-wrap').find('.widget_shopping_cart').toggleClass('open');
            $('.ct-hidden-sidebar').removeClass('open');
            $('.ct-search-popup').removeClass('open');
            $('.ct-form-user').removeClass('open');
        });

        /* ====================
         Scroll To Top
         ====================== */
        $('.ct-scroll-top').on('click', function () {
            $('html, body').animate({scrollTop: 0}, 800);
            return false;
        });

        $('.ct-scroll-top i').on('click', function () {
            $('html, body').animate({scrollTop: 0}, 800);
            return false;
        });

        /* =================
        Add Class
        =================== */
        $('.wpcf7-select').parent().addClass('wpcf7-menu');
        /* =================
         Row & VC Column Animation
         =================== */
        $('.vc_row.wpb_row.vc_row-fluid').each(function () {
            var vctime = 100;
            var vc_inner = $(this).children().length;
            var _vci = vc_inner - 1;
            $(this).find('> .wpb_animate_when_almost_visible').each(function (index, obj) {
                $(this).css('animation-delay', vctime + 'ms');
                if (_vci === index) {
                    vctime = 100;
                    _vci = _vci + vc_inner;
                } else {
                    vctime = vctime + 100;
                }
            })
        });
        $('.animation-time').each(function () {
            var vctime = 20;
            var vc_inner = $(this).children().length;
            var _vci = vc_inner - 1;
            $(this).find('> .grid-item > .grid-item-inner').each(function (index, obj) {
                $(this).css('animation-delay', vctime + 'ms');
                if (_vci === index) {
                    vctime = 20;
                    _vci = _vci + vc_inner;
                } else {
                    vctime = vctime + 30;
                }
            });
        });

        $('.ct-accordion').each(function () {
            $(this).find('.card-title a').on('click', function (e) {
                e.preventDefault();
                var card = $(this).parents('.card');
                var card_id = card.attr("id");
                $(this).parents('.ct-accordion').find('.card:not(#' + card_id + ')').removeClass("active");
                if(card.hasClass('active')){
                    card.removeClass('active');
                }
                else{
                    card.addClass('active');
                }
            });
        });

        /* =================
         The clicked item should be in center in owl carousel
         =================== */
        var $owl_item = $('.owl-active-click');
        $owl_item.children().each(function (index) {
            $(this).attr('data-position', index);
        });
        $(document).on('click', '.owl-active-click .owl-item > div', function () {
            $owl_item.trigger('to.owl.carousel', $(this).data('position'));
        });

        /* =================
         Multi Select
         =================== */
        $('select:not(.country_select):not(.state_select)').each(function () {
            $(this).niceSelect();
        });

        setTimeout(function () {
            $('.bookly-form select').each(function () {
                $(this).niceSelect();
            });
        }, 1400);
        /* =================
         Woocomerce
         =================== */
        
        $('.widget_products ul li').each(function () {
            var img_h = $(this).find('img').outerHeight();
            $(this).parents('.product_list_widget').find('li').css('min-height', img_h + 'px');
        });

        var author_text = $('#review_form .comment-form-author').find('label').text();
        $('#review_form .comment-form-author').find('label').remove();
        $('#review_form .comment-form-author').find("input").each(function (ev) {
            if (!$(this).val()) {
                $(this).attr("placeholder", author_text);
            }
        });
        var email_text = $('#review_form .comment-form-email').find('label').text();
        $('#review_form .comment-form-email').find('label').remove();
        $('#review_form .comment-form-email').find("input").each(function (ev) {
            if (!$(this).val()) {
                $(this).attr("placeholder", email_text);
            }
        });

        var bil_first_name = $('#customer_details #billing_first_name_field').find('label').text();
        $('#customer_details #billing_first_name_field').find('label').remove();
        $('#customer_details #billing_first_name_field').find("input").each(function (ev) {
            if (!$(this).val()) {
                $(this).attr("placeholder", bil_first_name);
            }
        });
        var ship_first_name = $('#customer_details #shipping_first_name_field').find('label').text();
        $('#customer_details #shipping_first_name_field').find('label').remove();
        $('#customer_details #shipping_first_name_field').find("input").each(function (ev) {
            if (!$(this).val()) {
                $(this).attr("placeholder", ship_first_name);
            }
        });

        var bil_last_name = $('#customer_details #billing_last_name_field').find('label').text();
        $('#customer_details #billing_last_name_field').find('label').remove();
        $('#customer_details #billing_last_name_field').find("input").each(function (ev) {
            if (!$(this).val()) {
                $(this).attr("placeholder", bil_last_name);
            }
        });
        var ship_last_name = $('#customer_details #shipping_last_name_field').find('label').text();
        $('#customer_details #shipping_last_name_field').find('label').remove();
        $('#customer_details #shipping_last_name_field').find("input").each(function (ev) {
            if (!$(this).val()) {
                $(this).attr("placeholder", ship_last_name);
            }
        });

        var bil_company_name = $('#customer_details #billing_company_field').find('label').text();
        $('#customer_details #billing_company_field').find('label').remove();
        $('#customer_details #billing_company_field').find("input").each(function (ev) {
            if (!$(this).val()) {
                $(this).attr("placeholder", bil_company_name);
            }
        });
        var ship_company_name = $('#customer_details #shipping_company_field').find('label').text();
        $('#customer_details #shipping_company_field').find('label').remove();
        $('#customer_details #shipping_company_field').find("input").each(function (ev) {
            if (!$(this).val()) {
                $(this).attr("placeholder", ship_company_name);
            }
        });

        var bil_postcode_name = $('#customer_details #billing_postcode_field').find('label').text();
        $('#customer_details #billing_postcode_field').find('label').remove();
        $('#customer_details #billing_postcode_field').find("input").each(function (ev) {
            if (!$(this).val()) {
                $(this).attr("placeholder", bil_postcode_name);
            }
        });
        var ship_postcode_name = $('#customer_details #shipping_postcode_field').find('label').text();
        $('#customer_details #shipping_postcode_field').find('label').remove();
        $('#customer_details #shipping_postcode_field').find("input").each(function (ev) {
            if (!$(this).val()) {
                $(this).attr("placeholder", ship_postcode_name);
            }
        });

        var bil_city_name = $('#customer_details #billing_city_field').find('label').text();
        $('#customer_details #billing_city_field').find('label').remove();
        $('#customer_details #billing_city_field').find("input").each(function (ev) {
            if (!$(this).val()) {
                $(this).attr("placeholder", bil_city_name);
            }
        });
        var ship_city_name = $('#customer_details #shipping_city_field').find('label').text();
        $('#customer_details #shipping_city_field').find('label').remove();
        $('#customer_details #shipping_city_field').find("input").each(function (ev) {
            if (!$(this).val()) {
                $(this).attr("placeholder", ship_city_name);
            }
        });

        var bil_phone_name = $('#customer_details #billing_phone_field').find('label').text();
        $('#customer_details #billing_phone_field').find('label').remove();
        $('#customer_details #billing_phone_field').find("input").each(function (ev) {
            if (!$(this).val()) {
                $(this).attr("placeholder", bil_phone_name);
            }
        });
        var bil_email_name = $('#customer_details #billing_email_field').find('label').text();
        $('#customer_details #billing_email_field').find('label').remove();
        $('#customer_details #billing_email_field').find("input").each(function (ev) {
            if (!$(this).val()) {
                $(this).attr("placeholder", bil_email_name);
            }
        });

        /* =================
         One Page
         =================== */
        if( $('.primary-menu > li > a').hasClass('item-one-page') ) {
            $('.primary-menu').singlePageNav({
                currentClass: 'current',
                changeHash: false,
                scrollSpeed: 1200,
                scrollThreshold: 0.5,
                filter: '.item-one-page',
                easing: 'swing',
            });
        }

        $('.primary-menu > li > .item-one-page').parent().removeClass('current-menu-item').removeClass('current_page_item');
        $('.primary-menu > li > .item-one-page').on('click', function (e) {
            var _link = $(this).attr('href');
            var _id_data = e.currentTarget.hash;
            if (_link && (!_id_data || $(_id_data).length !== 1)) {
                window.location.href = _link;
            }
            return false;
        });

        if($('#header-wrap').hasClass('is-sticky')) {
            var offsetHeaderData = 95;
            var offsetHeaderWrap = $('#header-wrap').outerHeight();
            $('.item-one-page').parents('.site').find('.entry-content > .vc_row').attr('data-offset', offsetHeaderData);
            $('.item-one-page').parents('.site').find('.entry-content > #section-home.vc_row').attr('data-offset', offsetHeaderWrap);
        }
        $('.el-btn-link').on('click', function(e) {
            var id_scroll = $(this).attr('href');
            var offsetScroll = $('#header-main').outerHeight();
            e.preventDefault();
            $("html, body").animate({ scrollTop: $(id_scroll).offset().top - offsetScroll }, 600);
        });

        $('.menu-landing a').on('click', function(e) {
            var landing_id_scroll = $(this).attr('href');
            e.preventDefault();
            $("html, body").animate({ scrollTop: $(landing_id_scroll).offset().top - 0 }, 600);
        });

        /* =================
         Element
         =================== */
        $('.ctf-author-box-link').removeAttr('target');

        $('.entry-content > .vc_row, .post-type-content > .vc_row').each(function () {
            var _ele_col = $(this).find(".ct-row-overlay.in-column"),
                _ele_row = $(this).find(".ct-row-overlay.in-row"),
                _col = _ele_col.parents(".vc_column-inner"),
                _row = _ele_row.parents(".wpb_column");

            _col.before(_ele_col.clone());
            _ele_col.remove();

            _row.before(_ele_row.clone());
            _ele_row.remove();

            var _el_text_below = $(this).find(".ct-row-text-below"),
                _row_text_below = _el_text_below.parents(".wpb_column");
            _row_text_below.before(_el_text_below.clone());
            _el_text_below.remove();


            var _el_img_section = $(this).find(".ct-image-section.slide-based"),
                _row_img_section = _el_img_section.parents(".wpb_column");
            _row_img_section.before(_el_img_section.clone());
            _el_img_section.remove();

            var _el_dot_animate = $(this).find(".ct-dot-animated"),
                _row_dot_animate = _el_dot_animate.parents(".wpb_column");
            _row_dot_animate.before(_el_dot_animate.clone());
            _el_dot_animate.remove();

        });

        /* =================
         Login
         =================== */
        $('.btn-sign-up').on('click', function () {
            $(this).parents('.ct-modal-content').find('.ct-user-register').addClass('u-open').removeClass('u-close');
            $(this).parents('.ct-modal-content').find('.ct-user-login').addClass('u-close').removeClass('u-open');
        });
        $('.btn-sign-in').on('click', function () {
            $(this).parents('.ct-modal-content').find('.ct-user-login').addClass('u-open').removeClass('u-close');
            $(this).parents('.ct-modal-content').find('.ct-user-register').addClass('u-close').removeClass('u-open');
        });
        $('.btn-user').on('click', function () {
            $('.ct-user-popup').addClass('open').removeClass('remove');
        });

        /* ALL */
        $('.ct-content-scroll ').enscroll();
        setTimeout(function () {
            $('.team-holder').each(function () {
                $(this).find('.team-social-button').on('click', function () {
                    $(this).parent().addClass('show-social');
                });
            });
        }, 100);
        $('.wpcf7-textarea').parents('.input-filled').addClass('wpcf7-textarea-wrap');
        
        /* =================
         Move Angled & Overlay for Row VC
         =================== */
        $('.entry-content > .vc_row').each(function () {
            var _angled = $(this).find(".ct-angled-wrapper"),
                _row = _angled.parents(".wpb_column");
            _row.after(_angled.clone());
            _angled.remove();
        });

        $('img.wp-post-image').removeAttr('width').removeAttr('height').removeAttr('sizes');

        /* Same Height */
        $('.vc_row .col-same-height').matchHeight();

        $(".pointer-open").on('click', function () {
            $(this).parent().toggleClass('open');
        })

        $('.scroll-to-content a').on('click', function(e) {
            var id_scroll = $(this).attr('href');
            e.preventDefault();
            $("html, body").animate({ scrollTop: $(id_scroll).offset().top - 0 }, 600);
        });

        $(".item-social .social-label").on('click', function () {
            $(this).toggleClass('opened');
        });

        $('.ct-grid-pricing1').each(function () {
            $(this).find('.grid-item-inner').hover(function () {
                $(this).parents('.vc_row').find('.grid-item-inner').removeClass('is_featured');
                $(this).addClass('is_featured');
            });
        });

        $('.vc_row').each(function () {
            $(this).find('.ct-fancybox-layout5').hover(function () {
                $(this).parents('.vc_row').find('.ct-fancybox-layout5').removeClass('is_active');
                $(this).addClass('is_active');
            });
        });

        $('.ct-item-hover').each(function () {
            $(this).hover(function () {
                $(this).parents('.vc_row').find('.ct-item-active').removeClass('ct-item-active');
                $(this).addClass('ct-item-active');
            });
        });

        /* Page Title Scroll Opacity */
        var fadeStart=250,fadeUntil=450,fading = $('.page-title-inner');
        $(window).bind('scroll', function(){
            var offset = $(document).scrollTop()
                ,opacity=0
            ;
            if( offset<=fadeStart ){
                opacity=1;
            }else if( offset<=fadeUntil ){
                opacity=1-offset/fadeUntil;
            }
            fading.css('opacity',opacity);
        });

        /* Login Form */
        $('.menu-user').click(function (e) {
            e.preventDefault();
            $(this).parent().find('.ct-form-login').toggleClass('open');
            $('.widget_shopping_cart').removeClass('open');
            $('.ct-form-register').removeClass('open');
            $('.widget_shopping_cart').removeClass('open');
        });

        $('.user-register-form span').click(function (e) {
            e.preventDefault();
            $(this).parents('.site').find('.ct-form-login').removeClass('open');
            $('.ct-form-register').addClass('open');
        });

        $('.user-login-form span').click(function (e) {
            e.preventDefault();
            $(this).parents().find('.ct-form-register').removeClass('open');
            $('.ct-form-login').addClass('open');
            $('.widget_shopping_cart').removeClass('open');
        });

        $('.vc_row').each(function () {
            var $this = $(this)
            if ($this.find('.hover-parallax').length > 0) {
                $this.mousemove(function (e) {
                    seclight_hover_parallax(e, ".hover-parallax", -80, $this);
                });
            }
        });

        $( 'p:empty' ).remove();

        $(".choose-demo").on('click', function () {
            $(this).parents('.ct-demo-bar').toggleClass('active');
        })

        $('.comment-reply a').append( '<i class="fa fa-angle-right"></i>' );
        $('.vc_wp_custommenu.style-default a').append( '<i class="fac fac-angle-right"></i>' );

        $( ".vc_tta-style-tab-pricing .vc_tta-tabs-list" ).wrap( "<div class='vc_tta-tabs-container-inner'></div>" );
        $( ".vc_tta-style-tab-pricing .vc_tta-panel-body" ).wrap( "<div class='vc_tta-panel-body-height'></div>" );

        $('.vc_tta-style-tab-pricing .vc_tta-panel-body-height').each(function () {
            var allDivs = $(this);
            var dvSmallest = allDivs[0];
            $(allDivs).each(function() {
                if ($(this).height() < $(dvSmallest).height())
                    dvSmallest = $(this);
            });
            var dv_min_height = $(dvSmallest).outerHeight();
            $('.vc_tta-style-tab-pricing .vc_tta-panel-body-height').css('height', dv_min_height + 'px');
        });
        
    });

    /* =================
     Hover Parallax
     =================== */
    function seclight_hover_parallax(e, target, movement, $this) {
        var relX = e.pageX - $this.offset().left;
        var relY = e.pageY - $this.offset().top;
        TweenMax.to(target, 1, {
            x: (relX - $this.width() / 2) / $this.width() * movement,
            y: (relY - $this.height() / 2) / $this.height() * movement
        });
    }

    /* =================
     Column Absolute
     =================== */
    function seclight_col_offset() {
        var w_vc_row_lg = ($('#content').width() - 1170) / 2;
        var w_vc_row_md = ($('#content').width() - 1500) / 2;
        if (window_width > 1200) {
            $('.col-offset-right > .vc_column-inner').css('padding-right', w_vc_row_lg + 'px');
            $('.col-offset-left > .vc_column-inner').css('padding-left', w_vc_row_lg + 'px');

            $('.rtl .col-offset-right > .vc_column-inner').css('padding-right', 0 + 'px');
            $('.rtl .col-offset-right > .vc_column-inner').css('padding-left', w_vc_row_lg + 'px');
            $('.rtl .col-offset-left > .vc_column-inner').css('padding-left', 0 + 'px');
            $('.rtl .col-offset-left > .vc_column-inner').css('padding-right', w_vc_row_lg + 'px');
            
            $('.col-offset-right > .col-offset-inner').css('padding-right', w_vc_row_lg + 'px');
            $('.col-offset-left > .col-offset-inner').css('padding-left', w_vc_row_lg + 'px');
        }
        if (window_width > 1560) {
            $('.col-offset-left-md > .vc_column-inner').css('padding-left', w_vc_row_md + 'px');
            $('.col-offset-right-md > .vc_column-inner').css('padding-right', w_vc_row_md + 'px');
        }
    }

    function seclight_header_sticky() {
        var offsetTop = $('#header-wrap').outerHeight();
        var h_header = $('.fixed-height').outerHeight();
        var offsetTopAnimation = offsetTop + 200;
        if($('#header-wrap').hasClass('is-sticky')) {
            if (scroll_top > offsetTopAnimation) {
                $('#header-main').addClass('h-fixed');
            } else {
                $('#header-main').removeClass('h-fixed');   
            }
        }
        if (window_width > 1200) {
            $('.fixed-height').css({
                'height': h_header
            });
        }
    }

    /* ====================
     Scroll To Top
     ====================== */
    function seclight_scroll_to_top() {
        if (scroll_top < window_height) {
            $('.ct-scroll-top').addClass('off').removeClass('on');
        }
        if (scroll_top > window_height) {
            $('.ct-scroll-top').addClass('on').removeClass('off');
        }
    }

    function seclight_quantity_icon() {
        $('#content .quantity').append('<span class="quantity-icon"><i class="quantity-down fa fa-sort-desc"></i><i class="quantity-up fa fa-sort-asc"></i></span>');
        $('.quantity-up').on('click', function () {
            $(this).parents('.quantity').find('input[type="number"]').get(0).stepUp();
        });
        $('.quantity-down').on('click', function () {
            $(this).parents('.quantity').find('input[type="number"]').get(0).stepDown();
        });
        $('.woocommerce-cart-form .actions .button').removeAttr('disabled');
    }

    $( document ).ajaxComplete(function() {
       seclight_quantity_icon();
    });

})(jQuery);