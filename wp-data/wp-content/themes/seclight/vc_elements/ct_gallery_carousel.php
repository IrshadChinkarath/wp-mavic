<?php
$args = array(
    'name' => 'Image Gallery Carousel',
    'base' => 'ct_gallery_carousel',
    'class'    => 'ct-icon-element',
    'description' => esc_html__( 'Image Gallery Displayed', 'seclight' ),
    'category' => esc_html__('CaseThemes Shortcodes', 'seclight'),
    'params' => array(

        array(
            'type' => 'attach_images',
            'heading' => esc_html__( 'Images', 'seclight' ),
            'param_name' => 'images',
            'value' => '',
            'description' => esc_html__( 'Select images from media library.', 'seclight' ),
        ),

        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Image size', 'seclight' ),
            'param_name' => 'img_size',
            'value' => '',
            'description' => esc_html__( 'Enter image size (Example: "thumbnail", "medium", "large", "full" or other sizes defined by theme). Alternatively enter size in pixels (Example: 200x100 (Width x Height).', 'seclight' ),
        ),

        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Extra class name', 'seclight' ),
            'param_name' => 'el_class',
            'description' => esc_html__( 'Style particular content element differently - add a class name and refer to it in Custom CSS.', 'seclight' ),
        ),

        array(
            'type' => 'animation_style',
            'heading' => esc_html__( 'Animation Style', 'seclight' ),
            'param_name' => 'animation',
            'description' => esc_html__( 'Choose your animation style', 'seclight' ),
            'admin_label' => false,
            'weight' => 0,
        ),
    ));

$args = seclight_add_vc_extra_param($args);
vc_map($args);

class WPBakeryShortCode_ct_gallery_carousel extends CmsShortCode
{

    protected function content($atts, $content = null)
    {
        return parent::content($atts, $content);
    }
}

?>