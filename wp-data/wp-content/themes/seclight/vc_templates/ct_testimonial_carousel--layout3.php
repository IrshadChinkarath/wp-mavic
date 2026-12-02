<?php
extract(shortcode_atts(array(

    'testimonial_item_l3' => '',
    'title_color' => '',
    'content_color' => '',
    'position_color' => '',
    'el_class' => '',

), $atts));

wp_enqueue_script( 'owl-carousel' );
wp_enqueue_script( 'seclight-carousel' );
$html_id = cmsHtmlID('ct-testimonial-carousel');
extract(seclight_get_param_carousel($atts));
$testimonials = (array) vc_param_group_parse_atts($testimonial_item_l3);
if(!empty($testimonials)) : ?>
    <div id="<?php echo esc_attr($html_id);?>" class="ct-testimonial ct-testimonial-carousel3 owl-carousel <?php echo esc_attr( $el_class ); ?>" <?php echo !empty($carousel_data) ?  esc_attr($carousel_data) : '' ?>>
        <?php foreach ($testimonials as $key => $value) {
            $title = isset($value['title']) ? $value['title'] : '';
            $rating = isset($value['rating']) ? $value['rating'] : '';
            $content = isset($value['content']) ? $value['content'] : '';
            $position = isset($value['position']) ? $value['position'] : '';
            $image = isset($value['image']) ? $value['image'] : ''; ?>
            <div class="testimonial-item">
                <div class="testimonial-top">
                    <div class="testimonial-content"><?php echo wp_kses_post($content); ?></div>
                    <div class="testimonial-rating <?php echo esc_attr($rating); ?>">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
                <div class="testimonial-bottom">
                    <?php if(!empty($image)) { 
                        $img = wpb_getImageBySize( array(
                            'attach_id'  => $image,
                            'thumb_size' => '57x57',
                            'class'      => '',
                        ));
                        $thumbnail = $img['thumbnail'];
                        ?>
                        <div class="testimonial-featured">
                            <?php echo wp_kses_post($thumbnail); ?>
                        </div>
                    <?php } ?>
                    <div class="testimonial-meta">
                        <h3 class="testimonial-title" style="<?php if(!empty($title_color)) { echo 'color:'.esc_attr($title_color).';'; } ?>"><?php echo esc_attr($title); ?></h3>
                        <div class="testimonial-position"><?php echo esc_attr($position); ?></div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
<?php endif;?>