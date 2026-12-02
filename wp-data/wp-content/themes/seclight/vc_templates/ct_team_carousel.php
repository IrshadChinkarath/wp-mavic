<?php
extract(shortcode_atts(array(

    'content_list' => '',
    'title_color' => '',
    'img_size' => 'full',
    'el_class' => '',
    'animation' => '',

), $atts));
wp_enqueue_script( 'owl-carousel' );
wp_enqueue_script( 'seclight-carousel' );
$html_id = cmsHtmlID('ct-team-carousel');
extract(seclight_get_param_carousel($atts));
$el_content_list = array();
$el_content_list = (array) vc_param_group_parse_atts( $content_list );
$animation_tmp = isset($animation) ? $animation : '';
$animation_classes = $this->getCSSAnimation( $animation_tmp );

if(!empty($el_content_list)) : ?>
<div id="<?php echo esc_attr($html_id);?>" class="ct-carousel-team1  owl-carousel <?php echo esc_attr($el_class.' '.$animation_classes ); ?>" <?php echo !empty($carousel_data) ?  esc_attr($carousel_data) : '' ?>>
    <?php foreach ($el_content_list as $key => $value) {
        $title = isset($value['title']) ? $value['title'] : '';
        $position = isset($value['position']) ? $value['position'] : '';
        $item_link = isset($value['item_link']) ? $value['item_link'] : '';
        $link = vc_build_link($item_link);
        $a_href = '';
        $a_target = '_self';
        if ( strlen( $link['url'] ) > 0 ) {
            $a_href = $link['url'];
            $a_target = strlen( $link['target'] ) > 0 ? $link['target'] : '_self';
        }
        $image = isset($value['image']) ? $value['image'] : '';
        $img = wpb_getImageBySize( array(
            'attach_id'  => $image,
            'thumb_size' => $img_size,
            'class'      => '',
        ));
        $thumbnail = $img['thumbnail'];
        $social = isset($value['social']) ? $value['social'] : '';
        $el_social = (array) vc_param_group_parse_atts( $social );
        $bg_color_from = isset($value['bg_color_from']) ? $value['bg_color_from'] : '';
        $bg_color_to = isset($value['bg_color_to']) ? $value['bg_color_to'] : '';
        ?>
        <div id="ct-team-item-<?php echo esc_attr($key+1); ?>" class="ct-team-item">
            <div class="ct-inline-css"  data-css="
                <?php if(!empty($bg_color_from) && !empty($bg_color_to)) : ?>
                    #ct-team-item-<?php echo esc_attr($key+1); ?> .grid-item-inner .ct-team-overlay {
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
            <div class="grid-item-inner">
                <div class="ct-team-overlay"></div>
                <?php if(!empty($image)) { ?>
                    <div class="team-featured">
                        <?php echo wp_kses_post($thumbnail); ?>
                    </div>
                <?php } ?>
                <h3 class="team-title">
                    <?php if(!empty($a_href)) : ?><a href="<?php echo esc_url($a_href);?>" target="<?php  echo esc_attr($a_target); ?>"><?php endif; ?>
                        <?php echo esc_attr($title); ?>
                    <?php if(!empty($a_href)) : ?></a><?php endif; ?>
                </h3>
                <div class="team-position">
                    <?php echo esc_attr($position); ?>
                </div>
                <div class="team-social">
                    <?php foreach ($el_social as $key => $value) {
                        $social_link = isset($value['social_link']) ? $value['social_link'] : '';
                        $icon_class = isset($value['icon']) ? $value['icon'] : ''; ?>
                        <a href="<?php echo esc_url($social_link); ?>" target="_blank"><i class="<?php echo esc_attr( $icon_class ); ?>"></i></a>
                    <?php } ?>
                </div>
            </div>
        </div>
    <?php } ?>
</div>
<?php endif;?>