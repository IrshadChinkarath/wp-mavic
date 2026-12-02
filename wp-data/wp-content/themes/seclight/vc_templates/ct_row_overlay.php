<?php
$gradient_color5 = seclight_get_opt( 'gradient_color5' );
$primary_gradient1 = $gradient_color5['from'];
$primary_gradient2 = $gradient_color5['to'];
extract(shortcode_atts(array(                                  
    'color' => 'regular',                                                                                                                                                                                             
    'regular_color' => '',                                                                                                                                                                                             
    'gradient_color1' => $primary_gradient1,                                                                                                                                                                                             
    'gradient_color2' => $primary_gradient2,                                                                                                                                                                                             
    'position' => 'in-row',                                                                                                                                                                                          
    'flip' => 'horizontal',                                                                                                                                                                                            
    'm_width' => '',                                                                                                                                                                                                                                                                                                                                                                                        
    'bg_image' => '',                                                                                                                                                                                                                                                                                                                                                                                        
    'el_class' => '',                                                                                                                                                                                                                                                                                                                                                                                        
), $atts));
$html_id = cmsHtmlID('ct-row-overlay');
$bg_image_url = '';
if (!empty($bg_image)) {
    $attachment_image = wp_get_attachment_image_src($bg_image, 'full');
    $bg_image_url = $attachment_image[0];
}
?>

<div id="<?php echo esc_attr($html_id) ?>" 
	class="ct-row-overlay <?php echo esc_attr( $el_class.' '.$position ); ?> <?php if($color == 'gradient') { echo 'color-gradient'; } ?>"  
	<?php if($color == 'regular') : ?> style="background-color: <?php echo esc_attr( $regular_color ); ?>" <?php endif; ?>>

	<?php if($position == 'in-row' && !empty($m_width)) { ?>
		<div class="ct-inline-css"  data-css="
		    #<?php echo esc_attr( $html_id ); ?>.ct-row-overlay {
				width: <?php echo esc_attr($m_width); ?>;
			}
		"></div>
	<?php } ?>

	<?php if($color == 'gradient' && $flip == 'horizontal') { ?>
		<div class="ct-inline-css"  data-css="
		    #<?php echo esc_attr( $html_id ); ?>.color-gradient {
				background-image: -webkit-gradient(linear, left bottom, left top, from(<?php echo esc_attr($gradient_color1); ?>), to(<?php echo esc_attr($gradient_color2); ?>));
				background-image: -webkit-linear-gradient(center bottom, <?php echo esc_attr($gradient_color1); ?>, <?php echo esc_attr($gradient_color2); ?>);
				background-image:    -moz-linear-gradient(center bottom, <?php echo esc_attr($gradient_color1); ?>, <?php echo esc_attr($gradient_color2); ?>);
				background-image:     -ms-linear-gradient(center bottom, <?php echo esc_attr($gradient_color1); ?>, <?php echo esc_attr($gradient_color2); ?>);
				background-image:      -o-linear-gradient(center bottom, <?php echo esc_attr($gradient_color1); ?>, <?php echo esc_attr($gradient_color2); ?>);
				background-image:         linear-gradient(center bottom, <?php echo esc_attr($gradient_color1); ?>, <?php echo esc_attr($gradient_color2); ?>);
				filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='<?php echo esc_attr($gradient_color1); ?>', endColorstr='<?php echo esc_attr($gradient_color2); ?>', GradientType=1 );
			}
		"></div>
	<?php } ?>

	<?php if($color == 'gradient' && $flip == 'vertical') { ?>
		<div class="ct-inline-css"  data-css="
		    #<?php echo esc_attr( $html_id ); ?>.color-gradient {
				background-image: -webkit-gradient(linear, left top, right top, from(<?php echo esc_attr($gradient_color1); ?>), to(<?php echo esc_attr($gradient_color2); ?>));
				background-image: -webkit-linear-gradient(center left, <?php echo esc_attr($gradient_color1); ?>, <?php echo esc_attr($gradient_color2); ?>);
				background-image:    -moz-linear-gradient(center left, <?php echo esc_attr($gradient_color1); ?>, <?php echo esc_attr($gradient_color2); ?>);
				background-image:     -ms-linear-gradient(center left, <?php echo esc_attr($gradient_color1); ?>, <?php echo esc_attr($gradient_color2); ?>);
				background-image:      -o-linear-gradient(center left, <?php echo esc_attr($gradient_color1); ?>, <?php echo esc_attr($gradient_color2); ?>);
				background-image:         linear-gradient(center left, <?php echo esc_attr($gradient_color1); ?>, <?php echo esc_attr($gradient_color2); ?>);
				filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='<?php echo esc_attr($gradient_color1); ?>', endColorstr='<?php echo esc_attr($gradient_color2); ?>', GradientType=1 );
				background-color: transparent;
			}
		"></div>
	<?php } ?>

	<?php if(!empty($bg_image_url)) { ?>
        <div class="ct-row-overlay-image" style="background-image: url(<?php echo esc_url( $bg_image_url ); ?>);"></div>
    <?php } ?>
</div>