<?php
extract(shortcode_atts(array(
    'title' => '',
    'subtitle' => '',
    'content_info' => '',
    'icon_list' => 'fontawesome',
    'icon_fontawesome' => '',
    'icon_fontawesome5' => '',
    'icon_material_design' => '',
    'icon_flaticon' => '',
    'icon_weight' => '',
    'el_class' => '',
    'animation' => '',
), $atts));
$icon_name = "icon_" . $icon_list;
$icon_class = isset(${$icon_name}) ? ${$icon_name} : '';
$animation_tmp = isset($animation) ? $animation : '';
$animation_classes = $this->getCSSAnimation( $animation_tmp );
wp_enqueue_script( 'vc_waypoints' );
wp_enqueue_style( 'vc_animate-css' );
?>
<div class="ct-contact-info-layout1 <?php echo esc_attr($el_class.' '.$animation_classes); ?>">
	<div class="contact-info-inner">
        <?php if($icon_class):?>
            <div class="ct-contact-info-icon">
                <i class="<?php echo esc_attr($icon_class); ?> <?php if($icon_list == 'fontawesome5' && !empty($icon_weight)) { echo esc_attr($icon_weight); } ?>"></i>
            </div>
        <?php endif;?>
        <div class="ct-contact-info-holder">
            <h3 class="ct-contact-info-title"><?php echo esc_attr($title); ?></h3>
            <h6 class="ct-contact-info-subtitle"><?php echo esc_attr($subtitle); ?></h6>
            <div class="ct-contact-info-content">
                <?php echo wp_kses_post( $content_info ); ?>
            </div>
        </div>
	</div>
</div>