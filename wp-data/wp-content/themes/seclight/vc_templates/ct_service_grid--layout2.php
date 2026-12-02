<?php
$atts_extra = shortcode_atts(array(
    'content_list_l2'                  => '',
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
$service_content_list = (array) vc_param_group_parse_atts( $content_list_l2 );
wp_enqueue_script( 'vc_waypoints' );
wp_enqueue_style( 'vc_animate-css' );
?>

<div id="<?php echo esc_attr($html_id) ?>" class="ct-grid ct-grid-service2 <?php echo esc_attr($el_class); ?>">

    <div class="ct-grid-inner ct-grid-masonry animation-time" data-gutter="15">
        <div class="grid-sizer <?php echo esc_attr($grid_sizer); ?>"></div>
        <?php foreach ($service_content_list as $key => $value) {
            $title = isset($value['title']) ? $value['title'] : '';
            $description = isset($value['description']) ? $value['description'] : '';
            $icon_image = isset($value['icon_image']) ? $value['icon_image'] : '';
            $img = wpb_getImageBySize( array(
                'attach_id'  => $icon_image,
                'thumb_size' => 'full',
                'class'      => '',
            ));
            $thumbnail = $img['thumbnail'];
            $bg_color_from = isset($value['bg_color_from']) ? $value['bg_color_from'] : '';
            $bg_color_to = isset($value['bg_color_to']) ? $value['bg_color_to'] : '';
            $btn_text = isset($value['btn_text']) ? $value['btn_text'] : '';
            $btn_link = isset($value['btn_link']) ? $value['btn_link'] : '';
            $link = vc_build_link($btn_link);
            $a_href = '';
            $a_target = '';
            if ( strlen( $link['url'] ) > 0 ) {
                $a_href = $link['url'];
                $a_target = strlen( $link['target'] ) > 0 ? $link['target'] : '_self';
            }
            $item_class = "grid-item col-xl-{$col_xl} col-lg-{$col_lg} col-md-{$col_md} col-sm-{$col_sm} col-{$col_xs}";
            ?>
            <div id="ct-grid-item-<?php echo esc_attr($key+1); ?>" class="<?php echo esc_attr($item_class); ?>">
                <div class="ct-inline-css"  data-css="
                    <?php if(!empty($bg_color_from) && !empty($bg_color_to)) : ?>
                        #ct-grid-item-<?php echo esc_attr($key+1); ?> .ct-service-inner .ct-service-overlay {
                            background-image: -webkit-gradient(linear, left top, right top, from(<?php echo esc_attr($bg_color_to); ?>), to(<?php echo esc_attr($bg_color_from); ?>));
                            background-image: -webkit-linear-gradient(left, <?php echo esc_attr($bg_color_to); ?>, <?php echo esc_attr($bg_color_from); ?>);
                            background-image: -moz-linear-gradient(left, <?php echo esc_attr($bg_color_to); ?>, <?php echo esc_attr($bg_color_from); ?>);
                            background-image: -ms-linear-gradient(left, <?php echo esc_attr($bg_color_to); ?>, <?php echo esc_attr($bg_color_from); ?>);
                            background-image: -o-linear-gradient(left, <?php echo esc_attr($bg_color_to); ?>, <?php echo esc_attr($bg_color_from); ?>);
                            background-image: linear-gradient(left, <?php echo esc_attr($bg_color_to); ?>, <?php echo esc_attr($bg_color_from); ?>);
                            filter: progid:DXImageTransform.Microsoft.gradient(startColorStr='<?php echo esc_attr($bg_color_to); ?>', endColorStr='<?php echo esc_attr($bg_color_from); ?>', gradientType='1');
                        }
                    <?php endif; ?>">
                </div>
                <div class="ct-service-inner <?php echo esc_attr($animation_classes); ?>">
                    <div class="ct-service-overlay"></div>
                    <?php if($icon_image):?>
                        <div class="ct-service-icon">
                            <?php echo wp_kses_post($thumbnail); ?>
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
                    <?php if(!empty($btn_text)) : ?>
                        <a class="ct-view-more" href="<?php echo esc_url($a_href);?>" target="<?php  echo esc_attr($a_target); ?>"><?php echo esc_attr($btn_text); ?><i class="ct-arrow-right"></i></a>
                    <?php endif; ?>
                </div>
            </div>
        <?php } ?>
    </div>

</div>