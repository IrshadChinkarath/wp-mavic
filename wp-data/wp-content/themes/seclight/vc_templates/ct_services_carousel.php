<?php
extract(shortcode_atts(array(

    'testimonial_item' => '',
    'el_class' => '',

), $atts));

wp_enqueue_script( 'owl-carousel' );
wp_enqueue_script( 'seclight-carousel' );
$html_id = cmsHtmlID('ct-service-carousel');
extract(seclight_get_param_carousel($atts));
$services = (array) vc_param_group_parse_atts($testimonial_item);
wp_enqueue_script( 'waypoints' );
wp_enqueue_script( 'vc_waypoints' );
wp_enqueue_style( 'vc_animate-css' );
if(!empty($services)) : ?>

    <div id="<?php echo esc_attr($html_id);?>" class="ct-services-layout1 owl-carousel <?php echo esc_attr( $el_class ); ?>" <?php echo !empty($carousel_data) ?  esc_attr($carousel_data) : '' ?>>
        <?php foreach ($services as $key => $value) {
            $title = isset($value['title']) ? $value['title'] : '';
            $description = isset($value['description']) ? $value['description'] : '';
            $icon_list = isset($value['icon_list']) ? $value['icon_list'] : 'fontawesome';
            $icon_fontawesome = isset($value['icon_fontawesome']) ? $value['icon_fontawesome'] : '';
            $icon_fontawesome5 = isset($value['icon_fontawesome5']) ? $value['icon_fontawesome5'] : '';
            $icon_material_design = isset($value['icon_material_design']) ? $value['icon_material_design'] : '';
            $icon_flaticon = isset($value['icon_flaticon']) ? $value['icon_flaticon'] : '';
            $icon_etline = isset($value['icon_etline']) ? $value['icon_etline'] : '';
            $icon_pe7stroke = isset($value['icon_pe7stroke']) ? $value['icon_pe7stroke'] : '';
            $icon_color = isset($value['icon_color']) ? $value['icon_color'] : '';
            $icon_bg_color = isset($value['icon_bg_color']) ? $value['icon_bg_color'] : '';
            $icon_weight = isset($value['icon_weight']) ? $value['icon_weight'] : '';
            $button_text = isset($value['button_text']) ? $value['button_text'] : '';
            $button_link = isset($value['button_link']) ? $value['button_link'] : '';
            $link = vc_build_link($button_link);
            $a_href = '';
            $a_target = '';
            if ( strlen( $link['url'] ) > 0 ) {
                $a_href = $link['url'];
                $a_target = strlen( $link['target'] ) > 0 ? $link['target'] : '_self';
            }
            $icon_name = "icon_" . $icon_list;
            $icon_class = isset(${$icon_name}) ? ${$icon_name} : '';
            ?>
            <div class="ct-service-item">
                <div class="ct-service-inner">
                    <?php if($icon_class):?>
                        <div class="ct-service-icon" style="<?php if(!empty($icon_color)) { echo 'color:'.esc_attr($icon_color).';'; } if(!empty($icon_bg_color)) { echo 'background-color:'.esc_attr($icon_bg_color).';'; echo 'box-shadow: 0px 6px 16px '.seclight_rgba($icon_bg_color, 0.36).';'; echo '-webkit-box-shadow: 0px 6px 16px '.seclight_rgba($icon_bg_color, 0.36).';'; } ?>">
                            <i class="<?php echo esc_attr($icon_class); ?> <?php if($icon_list == 'fontawesome5' && !empty($icon_weight)) { echo esc_attr($icon_weight); } ?>"></i>
                        </div>
                    <?php endif;?>
                    <div class="ct-service-meta">
                        <?php if(!empty($title)) : ?>
                            <h3 class="ct-service-title">
                                <?php echo wp_kses_post( $title ); ?>
                            </h3>
                        <?php endif;?>
                        <?php if(!empty($description)) : ?>
                            <div class="ct-service-content">
                                <?php echo wp_kses_post( $description ); ?>
                            </div>
                        <?php endif;?>
                    </div>
                    <?php if(!empty($button_text)) : ?>
                        <div class="ct-service-button">
                            <a class="ct-view-more" href="<?php echo esc_url($a_href);?>" target="<?php  echo esc_attr($a_target); ?>"><span class="text-gradient"><?php echo esc_attr($button_text); ?></span><i class="ct-arrow-right"></i></a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php } ?>
    </div>

<?php endif;?>