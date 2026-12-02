<?php
$atts_extra = shortcode_atts(array(
    'content_list'                  => '',
    'col_xl'               => 4,
    'col_lg'               => 4,
    'col_md'               => 3,
    'col_sm'               => 2,
    'col_xs'               => 1,
    'el_class'             => '',
    'animation'             => '',
    'img_size'             => '600x629',
), $atts);
$atts = array_merge($atts_extra, $atts);
extract($atts);
$animation_tmp = isset($animation) ? $animation : '';
$animation_classes = $this->getCSSAnimation( $animation_tmp );
$col_xl = 12 / $col_xl;
$col_lg = 12 / $col_lg;
$col_md = 12 / $col_md;
$col_sm = 12 / $col_sm;
$col_xs = 12 / $col_xs;
$grid_sizer = "col-xl-{$col_xl} col-lg-{$col_lg} col-md-{$col_md} col-sm-{$col_sm} col-{$col_xs}";
wp_enqueue_script('isotope');
wp_enqueue_script('imagesloaded');
wp_enqueue_script('seclight-isotope', get_template_directory_uri() . '/assets/js/isotope.ct.js', array('jquery'), '1.0.0', true);
$service_content_list = (array) vc_param_group_parse_atts( $content_list );
wp_enqueue_script( 'vc_waypoints' );
wp_enqueue_style( 'vc_animate-css' );
?>

<div id="<?php echo esc_attr($html_id) ?>" class="ct-grid ct-grid-service1 <?php echo esc_attr($el_class); ?>">

    <div class="ct-grid-inner ct-grid-masonry row animation-time" data-gutter="15">
        <div class="grid-sizer <?php echo esc_attr($grid_sizer); ?>"></div>
        <?php foreach ($service_content_list as $key => $value) {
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
            $item_link = isset($value['item_link']) ? $value['item_link'] : '';
            $link = vc_build_link($item_link);
            $a_href = '';
            $a_target = '';
            if ( strlen( $link['url'] ) > 0 ) {
                $a_href = $link['url'];
                $a_target = strlen( $link['target'] ) > 0 ? $link['target'] : '_self';
            }
            $icon_name = "icon_" . $icon_list;
            $icon_class = isset(${$icon_name}) ? ${$icon_name} : '';
            $item_class = "grid-item col-xl-{$col_xl} col-lg-{$col_lg} col-md-{$col_md} col-sm-{$col_sm} col-{$col_xs}";
            ?>
            <div class="<?php echo esc_attr($item_class); ?>">
                <div class="ct-service-inner <?php echo esc_attr($animation_classes); ?>">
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
                    <?php if(!empty($a_href)) : ?>
                        <a class="ct-view-more" href="<?php echo esc_url($a_href);?>" target="<?php  echo esc_attr($a_target); ?>"></a>
                    <?php endif; ?>
                </div>
            </div>
        <?php } ?>
    </div>

</div>