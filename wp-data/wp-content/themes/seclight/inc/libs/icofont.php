<?php
if (!function_exists('seclight_font_icofont')) :

    add_filter( 'vc_iconpicker-type-icofont', 'seclight_font_icofont' );
    /**
    * awesome class.
    * 
    * @return string[]
    * @author CaseThemes
    */
    function seclight_font_icofont( $icons ) {
        $icofont = array (
            
        );
        return array_merge( $icons, $icofont );
    }
endif;