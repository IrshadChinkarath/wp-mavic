<?php
extract(shortcode_atts(array(
    'align_lg' => 'align-left',
    'align_md' => 'align-left-md',
    'align_sm' => 'align-left-sm',
    'align_xs' => 'align-left-xs',
    'nav_style' => 'style1',
    'animation' => '',
    'el_class' => '',
), $atts));
$animation_tmp = isset($animation) ? $animation : '';
$animation_classes = $this->getCSSAnimation( $animation_tmp );
?>
<div class="ct-nav-carousel <?php echo esc_attr($nav_style.' '.$align_lg.' '.$align_md.' '.$align_sm.' '.$align_xs.' '.$el_class.' '.$animation_classes); ?>">
    <div class="owl-prev"><i class="ct-arrow-left"></i><span class="line2"></span><span class="line3"></span><span class="line4"></span></div>
	<div class="owl-next"><i class="ct-arrow-right"></i><span class="line2"></span><span class="line3"></span><span class="line4"></span></div>
</div>