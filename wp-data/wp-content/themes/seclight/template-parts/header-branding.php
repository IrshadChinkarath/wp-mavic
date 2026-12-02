<?php
/**
 * Template part for displaying site branding
 */

$logo_dark = seclight_get_opt( 'logo', array( 'url' => get_template_directory_uri().'/assets/images/logo-dark.png', 'id' => '' ) );
$logo_light = seclight_get_opt( 'logo_light', array( 'url' => get_template_directory_uri().'/assets/images/logo-light.png', 'id' => '' ) );

$custom_header = seclight_get_page_opt('custom_header');
$p_logo_dark = seclight_get_page_opt('p_logo');
$p_logo_light = seclight_get_page_opt('p_logo_light');

if($custom_header && !empty($p_logo_dark['url'])) {
    $logo_dark['url'] = $p_logo_dark['url'];
}

if (!empty($logo_dark['id'])) {
    $logo_dark_src = wp_get_attachment_url($logo_dark['id']);
} else {
    $logo_dark_src = $logo_dark['url'] ?? '';
}

if ($logo_dark_src) {
    printf(
        '<a class="logo-dark" href="%1$s" title="%2$s" rel="home"><img src="%3$s" alt="%2$s"/></a>',
        esc_url( home_url( '/' ) ),
        esc_attr( get_bloginfo( 'name' ) ),
        esc_url( $logo_dark_src )
    );
}

if($custom_header && !empty($p_logo_light['url'])) {
    $logo_light['url'] = $p_logo_light['url'];
}

if (!empty($logo_light['id'])) {
    $logo_light_src = wp_get_attachment_url($logo_light['id']);
} else {
    $logo_light_src = $logo_light['url'] ?? '';
}

if ($logo_light_src) {
    printf(
        '<a class="logo-light" href="%1$s" title="%2$s" rel="home"><img src="%3$s" alt="%2$s"/></a>',
        esc_url( home_url( '/' ) ),
        esc_attr( get_bloginfo( 'name' ) ),
        esc_url( $logo_light_src )
    );
}