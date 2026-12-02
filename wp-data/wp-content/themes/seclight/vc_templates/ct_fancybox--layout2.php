<?php
extract(shortcode_atts(array(
    'title' => '',
    'title_color' => '',
    'title_font_size' => '',
    'title_line_height' => '',

    'description' => '',
    'description_color' => '',

    'icon_type' => 'icon',
    'icon_list' => 'fontawesome',
    'icon_fontawesome' => '',
    'icon_fontawesome5' => '',
    'icon_material_design' => '',
    'icon_flaticon' => '',
    'icon_etline' => '',
    'icon_pe7stroke' => '',
    'icon_image' => '',
    'icon_color' => '',
    'icon_bg_color' => '',
    'icon_weight' => '',

    'button_text' => '',
    'button_link' => '',

    'animation' => '',
    'el_class' => '',
), $atts));
$link = vc_build_link($button_link);
$a_href = '';
$a_target = '';
if ( strlen( $link['url'] ) > 0 ) {
    $a_href = $link['url'];
    $a_target = strlen( $link['target'] ) > 0 ? $link['target'] : '_self';
}
$icon_image_url = '';
if (!empty($icon_image)) {
    $attachment_image = wp_get_attachment_image_src($icon_image, 'full');
    $icon_image_url = $attachment_image[0];
}
$icon_name = "icon_" . $icon_list;
$icon_class = isset(${$icon_name}) ? ${$icon_name} : '';
$animation_tmp = isset($animation) ? $animation : '';
$animation_classes = $this->getCSSAnimation( $animation_tmp );
wp_enqueue_script( 'vc_waypoints' );
wp_enqueue_style( 'vc_animate-css' );
?>
<div class="ct-fancybox-layout2 <?php echo esc_attr($el_class.' '.$animation_classes); ?>">
	<div class="ct-fancybox-inner">
		<?php if(!empty($icon_image_url) && $icon_type == 'image' ) { ?>
            <div class="ct-fancybox-icon" style="<?php if(!empty($icon_color)) { echo 'color:'.esc_attr($icon_color).';'; } if(!empty($icon_bg_color)) { echo 'background-color:'.esc_attr($icon_bg_color).';'; echo 'box-shadow: 0px 6px 16px '.seclight_rgba($icon_bg_color, 0.36).';'; echo '-webkit-box-shadow: 0px 6px 16px '.seclight_rgba($icon_bg_color, 0.36).';'; } ?>">
                <img class="icon-main" src="<?php echo esc_url( $icon_image_url ); ?>" alt="<?php echo esc_attr( $title ); ?>"/>
            </div>
        <?php } else { ?>
            <?php if($icon_class):?>
                <div class="ct-fancybox-icon" style="<?php if(!empty($icon_color)) { echo 'color:'.esc_attr($icon_color).';'; } if(!empty($icon_bg_color)) { echo 'background-color:'.esc_attr($icon_bg_color).';'; echo 'box-shadow: 0px 6px 16px '.seclight_rgba($icon_bg_color, 0.36).';'; echo '-webkit-box-shadow: 0px 6px 16px '.seclight_rgba($icon_bg_color, 0.36).';'; } ?>">
                    <i class="<?php echo esc_attr($icon_class); ?> <?php if($icon_list == 'fontawesome5' && !empty($icon_weight)) { echo esc_attr($icon_weight); } ?>"></i>
                </div>
            <?php endif;?>
        <?php } ?>
        <div class="ct-fancybox-meta">
            <?php if(!empty($title)) : ?>
                <h3 class="ct-fancybox-title" style="<?php if(!empty($title_color)) { echo 'color:'.esc_attr($title_color).';'; } if(!empty($title_font_size)) { echo 'font-size:'.esc_attr($title_font_size).'px;'; } if(!empty($title_line_height)) { echo 'line-height:'.esc_attr($title_line_height).'px;'; } ?>">
                    <?php echo wp_kses_post( $title ); ?>
                </h3>
            <?php endif;?>
            <?php if(!empty($description)) : ?>
                <div class="ct-fancybox-content" style="<?php if(!empty($description_color)) { echo 'color:'.esc_attr($description_color).';'; } ?>">
                    <?php echo wp_kses_post( $description ); ?>
                </div>
            <?php endif;?>
        </div>
        <?php if(!empty($button_text)) : ?>
            <div class="ct-fancybox-button">
                <a class="ct-view-more" href="<?php echo esc_url($a_href);?>" target="<?php  echo esc_attr($a_target); ?>"><span class="text-gradient"><?php echo esc_attr($button_text); ?></span><i class="ct-arrow-right"></i></a>
            </div>
        <?php endif; ?>
	</div>
</div>