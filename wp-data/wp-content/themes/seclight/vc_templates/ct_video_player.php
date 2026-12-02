<?php
extract(shortcode_atts(array(
    'video_link' => '',
    'video_intro' => '',
    'video_intro_two' => '',
    'img_size' => 'full',
    'btn_video_style' => 'style1',
    'intro_style' => 'style1',
    'animation' => '',
    'el_class' => '',
), $atts));
$html_id = cmsHtmlID('ct-video');

$link = vc_build_link($video_link);
$a_href = 'https://www.youtube.com/watch?v=SF4aHwxHtZ0';
if ( strlen( $link['url'] ) > 0 ) {
    $a_href = $link['url'];
}
$animation_tmp = isset($animation) ? $animation : '';
$animation_classes = $this->getCSSAnimation( $animation_tmp ); ?>

<div id="<?php echo esc_attr($html_id);?>" class="ct-video-layout1 <?php if (!empty($video_intro)) { echo 'intro-added'; } else { echo 'no-intro'; } ?> <?php echo esc_attr( 'intro-'.$intro_style.' '.$el_class.' '.$animation_classes ); ?>">
    <div class="ct-video-inner">
        <?php if (!empty($video_intro)) : 
            $img = wpb_getImageBySize( array(
                'attach_id'  => $video_intro,
                'thumb_size' => $img_size,
                'class'      => '',
            ));
            $thumbnail = $img['thumbnail'];
            ?>
            <?php echo wp_kses_post($thumbnail); ?>
        <?php endif; ?>
        <a class="ct-video-button <?php echo esc_attr($btn_video_style); ?>" href="<?php echo esc_url($a_href);?>">
            <i class="fac fac-play"></i>
            <span class="line-video-animation line-video-1"></span>
            <span class="line-video-animation line-video-2"></span>
            <span class="line-video-animation line-video-3"></span>
        </a>
    </div>
</div>