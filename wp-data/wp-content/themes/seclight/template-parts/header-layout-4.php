<?php
/**
 * Template part for displaying default header layout
 */
$sticky_on = seclight_get_opt( 'sticky_on', false );
$search_on = seclight_get_opt( 'search_on', false );
$hidden_sidebar_on = seclight_get_opt( 'hidden_sidebar_on', false );
$cart_on = seclight_get_opt( 'cart_on', false );
$cart_on_mobile = seclight_get_opt( 'cart_on_mobile', false );

$h_address = seclight_get_opt( 'h_address' );
$h_time = seclight_get_opt( 'h_time' );

$h_btn_text = seclight_get_opt( 'h_btn_text' );
$h_btn_link_type = seclight_get_opt( 'h_btn_link_type', 'page' );
$h_btn_link = seclight_get_opt( 'h_btn_link' );
$h_btn_link_custom = seclight_get_opt( 'h_btn_link_custom' );
$h_btn_target = seclight_get_opt( 'h_btn_target', '_self' );
if($h_btn_link_type == 'page') {
    $h_btn_url = get_permalink($h_btn_link);
} else {
    $h_btn_url = $h_btn_link_custom;
}
?>
<header id="masthead" class="header-main">
    <div id="header-wrap" class="header-layout4 header-transparent <?php if($sticky_on == 1) { echo 'is-sticky'; } else { echo 'no-sticky'; } ?>">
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
                            <?php if($hidden_sidebar_on) : ?>
                                <div class="menu-right-item h-hidden-sidebar icon-box">
                                    <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 60.123 60.123" style="enable-background:new 0 0 60.123 60.123;" xml:space="preserve"><g><path d="M57.124,51.893H16.92c-1.657,0-3-1.343-3-3s1.343-3,3-3h40.203c1.657,0,3,1.343,3,3S58.781,51.893,57.124,51.893z"/><path d="M57.124,33.062H16.92c-1.657,0-3-1.343-3-3s1.343-3,3-3h40.203c1.657,0,3,1.343,3,3C60.124,31.719,58.781,33.062,57.124,33.062z"/><path d="M57.124,14.231H16.92c-1.657,0-3-1.343-3-3s1.343-3,3-3h40.203c1.657,0,3,1.343,3,3S58.781,14.231,57.124,14.231z"/><circle cx="4.029" cy="11.463" r="4.029"/><circle cx="4.029" cy="30.062" r="4.029"/><circle cx="4.029" cy="48.661" r="4.029"/></g></svg>
                                </div>
                            <?php endif; ?>
                        </div>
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