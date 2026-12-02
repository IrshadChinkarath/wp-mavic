<?php
if (!function_exists('seclight_font_flaticon')) :

    add_filter( 'vc_iconpicker-type-flaticon', 'seclight_font_flaticon' );
    /**
    * awesome class.
    * 
    * @return string[]
    * @author CaseThemes
    */
    function seclight_font_flaticon( $icons ) {
        $flaticon = array (
            array( 'flaticon-start-up'                   => esc_html( 'flaticon-start-up' ) ),
            array( 'flaticon-light-bulb'                   => esc_html( 'flaticon-light-bulb' ) ),
            array( 'flaticon-safe-shield-protection'                   => esc_html( 'flaticon-safe-shield-protection' ) ),
            array( 'flaticon-pie-chart'                   => esc_html( 'flaticon-pie-chart' ) ),
            array( 'flaticon-layers'                   => esc_html( 'flaticon-layers' ) ),
            array( 'flaticon-browser'                   => esc_html( 'flaticon-browser' ) ),
            array( 'flaticon-goal'                   => esc_html( 'flaticon-goal' ) ),
            array( 'flaticon-magnifying-glass'                   => esc_html( 'flaticon-magnifying-glass' ) ),
            array( 'flaticon-target'                   => esc_html( 'flaticon-target' ) ),
            array( 'flaticon-earth-globe'                   => esc_html( 'flaticon-earth-globe' ) ),
            array( 'flaticon-e-mail-envelope'                   => esc_html( 'flaticon-e-mail-envelope' ) ),
            array( 'flaticon-one-finger-click'                   => esc_html( 'flaticon-one-finger-click' ) ),
            array( 'flaticon-bank-building'                   => esc_html( 'flaticon-bank-building' ) ),
            array( 'flaticon-tracking'                   => esc_html( 'flaticon-tracking' ) ),
            array( 'flaticon-options'                   => esc_html( 'flaticon-options' ) ),
            array( 'flaticon-settings'                   => esc_html( 'flaticon-settings' ) ),
        );
        return array_merge( $icons, $flaticon );
    }
endif;