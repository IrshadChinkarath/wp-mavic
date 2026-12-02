<?php
extract(shortcode_atts(array(
    'id'        => '',
    'title'        => '',
    'description'        => '',
    'layout'        => 'layout1',
    'animation' => '',
    'bg_box_color'  => '',
    'field_bg_color'  => '',
    'el_class'  => '',
), $atts));
$animation_tmp = isset($animation) ? $animation : '';
$animation_classes = $this->getCSSAnimation( $animation_tmp );
$uqid = uniqid();
if(class_exists('WPCF7')) { ?>
    <div id="ct-contact-form-<?php echo esc_attr($uqid);?>" class="ct-contact-form-<?php echo esc_attr($layout); ?> <?php echo esc_attr( $el_class.' '.$animation_classes )?>" <?php if($layout == 'layout3' && !empty($bg_box_color)) : ?>style="background-color: <?php echo esc_attr($bg_box_color); ?>;"<?php endif; ?>>
        <div class="ct-inline-css"  data-css="
        <?php if(!empty($field_bg_color)) : ?>
            #ct-contact-form-<?php echo esc_attr($uqid);?>.ct-contact-form-layout3 .wpcf7-form-control:not(.wpcf7-submit) {
                background-color: <?php echo esc_attr($field_bg_color); ?>;
            }
        <?php endif; ?>
        "></div>
        <div class="ct-contact-form-inner">
        	<?php if($layout == 'layout4' || $layout == 'layout5') : ?>
        		<h3 class="form-title"><?php echo esc_attr($title); ?></h3>
        	<?php endif; ?>
            <?php if($layout == 'layout5') : ?>
                <div class="form-description"><?php echo esc_attr($description); ?></div>
            <?php endif; ?>
            <?php echo do_shortcode('[contact-form-7 id="'.esc_attr( $id ).'"]'); ?>
        </div>
        <?php if($layout == 'layout5') : ?>
            <span class="fr-layer1"></span>
            <span class="fr-layer2"></span>
            <span class="fr-layer3"></span>
        <?php endif; ?>
    </div>
<?php } ?>