<?php
$atts_extra = shortcode_atts(array(
    'title'                  => '',
    'position'                  => '',
    'social'                  => '',
    'image'                  => '',
    'img_size'             => '371x360',
    'email'             => '',
    'phone'             => '',
    'address'             => '',
    'button_text'             => '',
    'button_link'             => '',
    
    'el_class'             => '',
    'animation'             => '',
), $atts);
$atts = array_merge($atts_extra, $atts);
extract($atts);
$animation_tmp = isset($animation) ? $animation : '';
$animation_classes = $this->getCSSAnimation( $animation_tmp );
$img = wpb_getImageBySize( array(
    'attach_id'  => $image,
    'thumb_size' => $img_size,
    'class'      => '',
));
$thumbnail = $img['thumbnail'];
$el_social = (array) vc_param_group_parse_atts( $social );
$link = vc_build_link($button_link);
$a_href = '';
$a_target = '';
if ( strlen( $link['url'] ) > 0 ) {
    $a_href = $link['url'];
    $a_target = strlen( $link['target'] ) > 0 ? $link['target'] : '_self';
}
?>

<div id="<?php echo esc_attr($html_id) ?>" class="ct-team-details <?php echo esc_attr($el_class.' '.$animation_classes); ?>">
    
    <div class="ct-team-inner">
        <div class="team-featured">
            <?php echo wp_kses_post($thumbnail); ?>
        </div>
        <div class="team-body">
            <div class="team-meta">
                <h3 class="team-title"><?php echo esc_attr($title); ?></h3>
                <div class="team-position">
                    <?php echo esc_attr($position); ?>
                </div>
            </div>
            <ul class="team-info">
                <?php if(!empty($email)) : ?>
                    <li><a href="mailto:<?php echo esc_attr($email); ?>"><i class="fac fac-envelope"></i><?php echo esc_attr($email); ?></a></li>
                <?php endif; ?>
                <?php if(!empty($phone)) : ?>
                    <li><a href="tel:<?php echo esc_attr($phone); ?>"><i class="fac fac-phone"></i><?php echo esc_attr($phone); ?></a></li>
                <?php endif; ?>
                <?php if(!empty($address)) : ?>
                    <li class="info-address"><i class="fac fac-map-marker-alt"></i><?php echo esc_attr($address); ?></li>
                <?php endif; ?>
            </ul>
            <div class="team-holder">
                <?php if(!empty($button_text)) : ?>
                    <div class="team-button">
                        <a class="btn btn-gradient1" href="<?php echo esc_url($a_href);?>" target="<?php  echo esc_attr($a_target); ?>"><?php echo esc_attr($button_text); ?></a>
                    </div>
                <?php endif; ?>
                <div class="team-social">
                    <?php foreach ($el_social as $key => $value) {
                        $social_link = isset($value['social_link']) ? $value['social_link'] : '';
                        $icon_class = isset($value['icon']) ? $value['icon'] : ''; ?>
                        <a href="<?php echo esc_url($social_link); ?>" target="_blank"><i class="<?php echo esc_attr( $icon_class ); ?>"></i></a>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

</div>