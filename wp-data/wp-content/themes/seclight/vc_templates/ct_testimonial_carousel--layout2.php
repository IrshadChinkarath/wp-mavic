<?php
extract(shortcode_atts(array(

    'testimonial_item_l2' => '',
    'title_color' => '',
    'content_color' => '',
    'position_color' => '',
    'el_class' => '',

), $atts));

wp_enqueue_script( 'owl-carousel' );
wp_enqueue_script( 'seclight-carousel' );
$html_id = cmsHtmlID('ct-testimonial-carousel');
extract(seclight_get_param_carousel($atts));
$testimonials = (array) vc_param_group_parse_atts($testimonial_item_l2);
if(!empty($testimonials)) : ?>
    <div id="<?php echo esc_attr($html_id);?>" class="ct-testimonial ct-testimonial-carousel2 owl-carousel <?php echo esc_attr( $el_class ); ?>" <?php echo !empty($carousel_data) ?  esc_attr($carousel_data) : '' ?>>
        <?php foreach ($testimonials as $key => $value) {
            $title = isset($value['title']) ? $value['title'] : '';
            $rating = isset($value['rating']) ? $value['rating'] : '';
            $content = isset($value['content']) ? $value['content'] : '';
            $image = isset($value['image']) ? $value['image'] : ''; ?>
            <div class="testimonial-item">
                <div class="testimonial-item-front">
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
                    <div class="testimonial-rating <?php echo esc_attr($rating); ?>">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>

                <div class="testimonial-item-back">
                    <div class="testimonial-icon text-gradient">“</div>
                    <?php if(!empty($image)) { ?>
                        <div class="testimonial-featured">
                            <?php echo wp_kses_post($thumbnail); ?>
                        </div>
                    <?php } ?>
                    <div class="testimonial-content" style="<?php if(!empty($content_color)) { echo 'color:'.esc_attr($content_color).';'; } ?>"><?php echo wp_kses_post($content); ?></div>
                    <h3 class="testimonial-title" style="<?php if(!empty($title_color)) { echo 'color:'.esc_attr($title_color).';'; } ?>"><?php echo esc_attr($title); ?></h3>
                    <div class="testimonial-rating <?php echo esc_attr($rating); ?>">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
<?php endif;?>