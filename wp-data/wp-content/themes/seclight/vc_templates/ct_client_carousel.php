<?php
extract(shortcode_atts(array(

    'client_item' => '',
    'hover_style' => 'hover-normal',

), $atts));

wp_enqueue_script( 'owl-carousel' );
wp_enqueue_script( 'seclight-carousel' );
$html_id = cmsHtmlID('ct-client-carousel');
extract(seclight_get_param_carousel($atts));
$clients = (array) vc_param_group_parse_atts($client_item);
if(!empty($clients)) : ?>
    <div id="<?php echo esc_attr($html_id);?>" class="ct-client-carousel default owl-carousel <?php echo esc_attr($hover_style); ?>" <?php echo !empty($carousel_data) ?  esc_attr($carousel_data) : '' ?>>
        <?php foreach ($clients as $key => $value) {
            $image = isset($value['image']) ? $value['image'] : '';
            $img = wpb_getImageBySize( array(
                'attach_id'  => $image,
                'thumb_size' => 'full',
                'class'      => '',
            ));
            $thumbnail = $img['thumbnail'];
            $client_link = isset($value['link']) ? $value['link'] : '';
            $link = vc_build_link($client_link);
            $a_href = '';
            $a_target = '';
            if ( strlen( $link['url'] ) > 0 ) {
                $a_href = $link['url'];
                $a_target = strlen( $link['target'] ) > 0 ? $link['target'] : '_self';
            } 
            ?>
            <div class="ct-client-item">
                <?php if(!empty($image)): ?>
                    <a href="<?php echo esc_url($a_href);?>" target="<?php  echo esc_attr($a_target); ?>">
                        <?php echo wp_kses_post($thumbnail); ?>
                    </a>
                <?php endif; ?>
            </div>
        <?php } ?>
    </div>
<?php endif; ?>