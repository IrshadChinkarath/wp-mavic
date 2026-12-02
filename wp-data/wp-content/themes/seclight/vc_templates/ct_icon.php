<?php
extract(shortcode_atts(array(
    'icon' => '',
    'align' => 'left',
    'el_class' => '',
), $atts));
$ct_icon = array();
$ct_icon = (array) vc_param_group_parse_atts( $icon );

if(!empty($ct_icon)) : ?>
    <div class="ct-icon1 text-<?php echo esc_attr($align); ?> <?php echo esc_attr($el_class); ?>">
        <?php foreach ($ct_icon as $key => $value) {
            $icon_link = isset($value['icon_link']) ? $value['icon_link'] : '';
            $color = isset($value['color']) ? $value['color'] : '';
            $icon_class = isset($value['icon']) ? $value['icon'] : ''; ?>
            <a href="<?php echo esc_url($icon_link); ?>" target="_blank"><i class="<?php echo esc_attr( $icon_class ); ?>" style="<?php if(!empty($color)) { echo 'color:'.esc_attr($color).';'; } ?>"></i></a>
        <?php } ?>
    </div>
<?php endif;?>