<?php
extract(shortcode_atts(array(

    'testimonial_item' => '',
    'title_color' => '',
    'content_color' => '',
    'position_color' => '',
    'el_class' => '',

), $atts));

wp_enqueue_script( 'owl-carousel' );
wp_enqueue_script( 'seclight-carousel' );
$html_id = cmsHtmlID('ct-testimonial-carousel');
extract(seclight_get_param_carousel($atts));
$testimonials = (array) vc_param_group_parse_atts($testimonial_item);
if(!empty($testimonials)) : ?>
    <div id="<?php echo esc_attr($html_id);?>" class="ct-testimonial ct-testimonial-carousel1 owl-carousel <?php echo esc_attr( $el_class ); ?>" <?php echo !empty($carousel_data) ?  esc_attr($carousel_data) : '' ?>>
        <?php foreach ($testimonials as $key => $value) {
            $title = isset($value['title']) ? $value['title'] : '';
            $position = isset($value['position']) ? $value['position'] : '';
            $content = isset($value['content']) ? $value['content'] : '';
            $read_more_text = isset($value['read_more_text']) ? $value['read_more_text'] : '';
            $read_more_link = isset($value['read_more_link']) ? $value['read_more_link'] : '';
            $link = vc_build_link($read_more_link);
            $a_href = '';
            $a_target = '';
            if ( strlen( $link['url'] ) > 0 ) {
                $a_href = $link['url'];
                $a_target = strlen( $link['target'] ) > 0 ? $link['target'] : '_self';
            }
            $image = isset($value['image']) ? $value['image'] : ''; ?>
            <div class="testimonial-item">
                <div class="testimonial-icon text-gradient">“</div>
                <div class="testimonial-icon text-gray">“</div>
                <?php if(!empty($image)) { 
                    $img = wpb_getImageBySize( array(
                        'attach_id'  => $image,
                        'thumb_size' => '150x150',
                        'class'      => '',
                    ));
                    $thumbnail = $img['thumbnail'];
                    ?>
                    <div class="testimonial-featured">
                        <?php echo wp_kses_post($thumbnail); ?>
                    </div>
                <?php } ?>
                <div class="testimonial-content" style="<?php if(!empty($content_color)) { echo 'color:'.esc_attr($content_color).';'; } ?>"><?php echo wp_kses_post($content); ?></div>
                <h3 class="testimonial-title" style="<?php if(!empty($title_color)) { echo 'color:'.esc_attr($title_color).';'; } ?>"><?php echo esc_attr($title); ?></h3>
                <div class="testimonial-position" style="<?php if(!empty($position_color)) { echo 'color:'.esc_attr($position_color).';'; } ?>"><?php echo esc_attr($position); ?></div>
                <?php if(!empty($read_more_text)) : ?>
                    <div class="testimonial-readmore">
                        <a class="btn" href="<?php echo esc_url($a_href);?>" target="<?php  echo esc_attr($a_target); ?>" style="line-height: 50px;margin-top: 20px;margin-bottom: 10px;"><?php echo esc_attr($read_more_text); ?></a>
                    </div>
                <?php endif; ?>
            </div>
        <?php } ?>
    </div>
<?php endif;?>