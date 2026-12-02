<?php
/**
 * Template part for displaying default header layout
 */
$sticky_on = seclight_get_opt( 'sticky_on', false );
$search_on = seclight_get_opt( 'search_on', false );
$cart_on = seclight_get_opt( 'cart_on', false );
$cart_on_mobile = seclight_get_opt( 'cart_on_mobile', false );

$h_address = seclight_get_opt( 'h_address' );
$h_time = seclight_get_opt( 'h_time' );
$h_phone_label = seclight_get_opt( 'h_phone_label' );
$h_phone_number = seclight_get_opt( 'h_phone_number' );
$phone_result = preg_replace('#[ () ]*#', '', $h_phone_number);
?>
<header id="masthead" class="header-main">
    <div id="header-wrap" class="header-layout1 <?php if($sticky_on == 1) { echo 'is-sticky'; } else { echo 'no-sticky'; } ?>">
        <?php if(!empty($h_address) || !empty($h_time)) : ?>
            <div id="header-top" class="header-top-1">
                <div class="container">
                    <div class="row">
                        <?php if(!empty($h_address)) : ?>
                            <div class="header-top-address">
                                <i class="fac fac-map-marker-alt"></i>
                                <?php echo esc_attr($h_address); ?>
                            </div>
                        <?php endif; ?>
                        <?php if(!empty($h_time)) : ?>
                            <div class="header-top-time">
                                <i class="fac fac-clock"></i>
                                <?php echo esc_attr($h_time); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <div id="header-main" class="header-main">
            <div class="container">
                <div class="row">
                    <div class="header-branding">
                        <?php get_template_part( 'template-parts/header-branding' ); ?>
                    </div>
                    <div class="header-navigation">
                        <nav class="main-navigation">
                            <div class="main-navigation-inner">
                                <div class="menu-mobile-close"><i class="zmdi zmdi-close"></i></div>
                                <?php seclight_header_mobile_search(); ?>
                                <?php get_template_part( 'template-parts/header-menu' ); ?>
                                <?php if(!empty($h_phone_number)) : ?>
                                    <div class="site-menu-phone phone-mobile">
                                        <a class="menu-phone-icon" href="tel:<?php echo esc_attr($phone_result); ?>"><i class="fac fac-phone"></i></a>
                                        <div class="menu-phone-meta">
                                            <?php if(!empty($h_phone_label)) : ?>
                                                <label><?php echo esc_attr($h_phone_label); ?></label>
                                            <?php endif; ?>
                                            <a href="tel:<?php echo esc_attr($phone_result); ?>"><?php echo esc_attr($h_phone_number); ?></a>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </nav>
                        <div class="site-menu-right">
                            <?php if($search_on) : ?>
                                <span class="menu-right-item h-btn-search icon-box"><i class="fac fac-search"></i></span>
                            <?php endif; ?>
                            <?php if(class_exists('Woocommerce') && $cart_on) : ?>
                                <div class="menu-right-item menu-cart">
                                    <span class="h-btn-cart icon-box"><i class="fac fac-shopping-cart"></i><span class="cart-couter-items"><?php echo sprintf (_n( '%d', '%d', WC()->cart->cart_contents_count, 'seclight' ), WC()->cart->cart_contents_count ); ?></span></span>
                                    <div class="widget_shopping_cart">
                                        <div class="widget_shopping_cart_content">
                                            <?php woocommerce_mini_cart(); ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php if(!empty($h_phone_number)) : ?>
                            <div class="site-menu-phone">
                                <a class="menu-phone-icon" href="tel:<?php echo esc_attr($phone_result); ?>"><i class="fac fac-phone"></i></a>
                                <div class="menu-phone-meta">
                                    <?php if(!empty($h_phone_label)) : ?>
                                        <label><?php echo esc_attr($h_phone_label); ?></label>
                                    <?php endif; ?>
                                    <a href="tel:<?php echo esc_attr($phone_result); ?>"><?php echo esc_attr($h_phone_number); ?></a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="menu-mobile-overlay"></div>
                </div>
            </div>
            <div id="main-menu-mobile">
                <?php if (class_exists('Woocommerce') && $cart_on_mobile) : ?>
                    <div class="mobile-menu-cart">
                        <span class="h-btn-cart"><i class="fac fac-shopping-cart"></i><span class="cart-couter-items"><?php echo sprintf (_n( '%d', '%d', WC()->cart->cart_contents_count, 'seclight' ), WC()->cart->cart_contents_count ); ?></span></span>
                        <div class="widget_shopping_cart">
                            <div class="widget_shopping_cart_content">
                                <?php woocommerce_mini_cart(); ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <span class="btn-nav-mobile open-menu">
                    <span></span>
                </span>
            </div>
        </div>
    </div>
</header>