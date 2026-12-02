<?php
extract(shortcode_atts(array(
    'title' => '',
    'button_text' => '',
    'button_link' => '',
    'el_class' => '',
    'animation' => '',
    'css' => '',
), $atts));
$css_class = apply_filters( VC_SHORTCODE_CUSTOM_CSS_FILTER_TAG, vc_shortcode_custom_css_class( $css, ' ' ), $this->settings['base'], $atts );
$link = vc_build_link($button_link);
$a_href = '';
$a_target = '';
if ( strlen( $link['url'] ) > 0 ) {
    $a_href = $link['url'];
    $a_target = strlen( $link['target'] ) > 0 ? $link['target'] : '_self';
}
$animation_tmp = isset($animation) ? $animation : '';
$animation_classes = $this->getCSSAnimation( $animation_tmp );

?>
<div class="ct-cta-wrapper <?php echo esc_attr($css_class.' '.$el_class.' '.$animation_classes); ?>">
    <div class="ct-cta-inner">
        <div class="ct-cta-holer">
            <h3 class="ct-cta-title"><?php echo wp_kses_post($title); ?></h3>
            <div class="ct-cta-button">
                <a class="btn" href="<?php echo esc_url($a_href);?>" target="<?php  echo esc_attr($a_target); ?>">
                    <?php echo esc_attr($button_text); ?>
                </a>
            </div>
        </div>
    </div>
</div>