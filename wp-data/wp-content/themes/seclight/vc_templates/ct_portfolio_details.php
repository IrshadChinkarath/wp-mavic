<?php 
extract(shortcode_atts(array(
    'content_list' => '',
), $atts));
$portfolio_content_list = (array) vc_param_group_parse_atts( $content_list );
?>

<ul class="ct-portfolio-details">
    <?php foreach ($portfolio_content_list as $key => $value) {
        $label = isset($value['label']) ? $value['label'] : '';
        $description = isset($value['description']) ? $value['description'] : '';
        $icon_list = isset($value['icon_list']) ? $value['icon_list'] : 'fontawesome';
        $icon_fontawesome = isset($value['icon_fontawesome']) ? $value['icon_fontawesome'] : '';
        $icon_fontawesome5 = isset($value['icon_fontawesome5']) ? $value['icon_fontawesome5'] : '';
        $icon_material_design = isset($value['icon_material_design']) ? $value['icon_material_design'] : '';
        $icon_flaticon = isset($value['icon_flaticon']) ? $value['icon_flaticon'] : '';
        $icon_etline = isset($value['icon_etline']) ? $value['icon_etline'] : '';
        $icon_pe7stroke = isset($value['icon_pe7stroke']) ? $value['icon_pe7stroke'] : '';
        $icon_weight = isset($value['icon_weight']) ? $value['icon_weight'] : '';
        $item_link = isset($value['link']) ? $value['link'] : '';
        $link = vc_build_link($item_link);
        $a_href = '';
        $a_target = '';
        if ( strlen( $link['url'] ) > 0 ) {
            $a_href = $link['url'];
            $a_target = strlen( $link['target'] ) > 0 ? $link['target'] : '_self';
        }
        $icon_name = "icon_" . $icon_list;
        $icon_class = isset(${$icon_name}) ? ${$icon_name} : '';
        ?>
        <li>
            <?php if($icon_class):?>
                <i class="<?php echo esc_attr($icon_class); ?> <?php if($icon_list == 'fontawesome5' && !empty($icon_weight)) { echo esc_attr($icon_weight); } ?>"></i>
            <?php endif;?>
            <label><?php echo esc_attr($label); ?></label>
            <?php if(!empty($a_href)) : ?><a href="<?php echo esc_url($a_href);?>" target="<?php  echo esc_attr($a_target); ?>"><?php endif; ?>
                <?php echo esc_attr($description); ?>
            <?php if(!empty($a_href)) : ?></a><?php endif; ?>
        </li>
    <?php } ?>
</ul>      