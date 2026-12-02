<?php
$atts_extra = shortcode_atts(array(
    'source'               => '',
    'orderby'              => 'date',
    'order'                => 'DESC',
    'limit'                => '6',
    'post_ids'             => '',
    'img_size'             => '600x426',
    'el_class'             => '',
    'link_hash'            => '',
), $atts);
$atts = array_merge($atts_extra, $atts);
extract($atts);
extract(cms_get_posts_of_grid('post', $atts));
extract(seclight_get_param_carousel($atts));
wp_enqueue_script( 'owl-carousel' );
wp_enqueue_script( 'seclight-carousel' );
wp_enqueue_script( 'vc_waypoints' );
wp_enqueue_style( 'vc_animate-css' );
?>

<div id="<?php echo esc_attr($html_id) ?>" class="ct-grid ct-carousel-blog1 owl-carousel <?php echo esc_attr($el_class); ?>" <?php echo !empty($carousel_data) ?  esc_attr($carousel_data) : '' ?>>

    <?php
    if (is_array($posts)):
        foreach ($posts as $key => $post) {
            the_post(); 
            global $current_user;
            $post_link = (!empty($link_hash) && $link_hash !== 'false') || in_category('products', $post->ID) ? '#' : get_permalink($post->ID);
            ?>
            <div class="ct-carousel-item">
                <div class="grid-item-inner">
                    <?php if (has_post_thumbnail($post->ID) && wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), false)) { 
                        $img_id = get_post_thumbnail_id($post->ID);
                        $img = wpb_getImageBySize( array(
                            'attach_id'  => $img_id,
                            'thumb_size' => $img_size,
                            'class'      => '',
                        ));
                        $thumbnail = $img['thumbnail'];
                        ?>
                        <div class="item-featured">
                            <?php echo wp_kses_post($thumbnail); ?>
                            <div class="item-overlay">
                                <a  href="<?php echo esc_url($post_link); ?>">+</a>
                            </div>
                        </div>
                    <?php } ?>
                    <div class="item-body">
                        <?php if (!in_category('products', $post->ID)) { ?>
                            <ul class="item-meta">
                                <li class="item-date"><i class="fac fac-calendar-alt"></i><?php echo get_the_date(); ?></li>
                                <li class="item-author">
                                    <i class="fac fac-user"></i><span><?php echo esc_html__('By', 'seclight'); ?></span>&nbsp;<?php the_author_posts_link(); ?>
                                </li>
                            </ul>
                        <?php } else { 
                            $badge_text = 'Enterprise Product';
                            $badge_icon = 'fa-cube';
                            if ($post->ID == 100 || stripos($post->post_title, 'RestDine') !== false) {
                                $badge_text = 'Hotel & Restaurant ERP';
                                $badge_icon = 'fa-cutlery';
                            } elseif ($post->ID == 102 || stripos($post->post_title, 'AuraFlows') !== false) {
                                $badge_text = 'MT5 Algorithmic Bot';
                                $badge_icon = 'fa-line-chart';
                            } elseif ($post->ID == 104 || stripos($post->post_title, 'Clinical') !== false) {
                                $badge_text = 'Coming Soon / In Production';
                                $badge_icon = 'fa-clock-o';
                            }
                        ?>
                            <ul class="item-meta" style="margin-bottom: 8px;">
                                <li class="item-product-badge" style="color: #1f359e; font-weight: 700; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px;">
                                    <i class="fa <?php echo esc_attr($badge_icon); ?>" style="margin-right: 5px; color: #00a0e8;"></i><?php echo esc_html($badge_text); ?>
                                </li>
                            </ul>
                        <?php } ?>
                        <h3 class="item-title">
                            <a href="<?php echo esc_url($post_link); ?>"><?php echo esc_attr(get_the_title($post->ID)); ?></a>
                        </h3>
                        <div class="item-more">
                            <a class="btn btn-gray" href="<?php echo esc_url($post_link); ?>">
                                <?php if(!empty($text_more)) { 
                                    echo esc_attr($text_more);
                                } else {
                                    echo esc_html__('View more', 'seclight');
                                } ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php }
    endif; ?>
    
</div>