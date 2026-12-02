<?php
vc_map(array(
    "name" => 'Single Image',
    "base" => "ct_single_image",
    'class'    => 'ct-icon-element',
    'description' => esc_html__( 'Single Image', 'seclight' ),
    'category' => esc_html__('CaseThemes Shortcodes', 'seclight'),
    "params" => array(

        array(
            'type' => 'attach_image',
            'heading' => esc_html__( 'Image', 'seclight' ),
            'param_name' => 'image',
            'value' => '',
            'description' => esc_html__( 'Select image from media library.', 'seclight' ),
        ),

        array(
            "type" => "vc_link",
            "class" => "",
            "heading" => esc_html__("Link", 'seclight'),
            "param_name" => "image_link",
            "value" => '',
        ),

        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Source Type', 'seclight'),
            'param_name' => 'source_type',
            'value' => array(
                'Image' => 'img',
                'Background' => 'bg',
            ),
        ),

        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Image Height', 'seclight' ),
            'param_name' => 'img_height',
            'value' => '',
            'description' => esc_html__( 'Enter number. Default: 300', 'seclight' ),
            'dependency' => array(
                'element'=>'source_type',
                'value'=>array(
                    'bg',
                )
            ),
        ),

        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Image size', 'seclight' ),
            'param_name' => 'img_size',
            'value' => '',
            'description' => esc_html__( 'Enter image size (Example: "thumbnail", "medium", "large", "full" or other sizes defined by theme). Alternatively enter size in pixels (Example: 200x100 (Width x Height)).', 'seclight' ),
            'dependency' => array(
                'element'=>'source_type',
                'value'=>array(
                    'img',
                )
            ),
        ),

        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Image Align', 'seclight'),
            'param_name' => 'image_align',
            'value' => array(
                'Left' => 'text-left',
                'Center' => 'text-center',
                'Right' => 'text-right',
            ),
        ),

        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Image Hover Parallax', 'seclight'),
            'param_name' => 'hover_parallax',
            'value' => array(
                'No' => '',
                'Yes' => 'hover-parallax',
            ),
        ),

        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Image Block Revealers', 'seclight'),
            'param_name' => 'block_revealers',
            'value' => array(
                'No' => 'no',
                'Yes' => 'yes',
            ),
        ),

        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Direction', 'seclight'),
            'param_name' => 'direction',
            'value' => array(
                'Left to Right' => 'lr',
                'Right to Left' => 'rl',
                'Top to Bottom' => 'tb',
                'Bottom to Top' => 'bt',
            ),
            'dependency' => array(
                'element'=>'block_revealers',
                'value'=>array(
                    'yes',
                )
            ),
        ),

        array(
            'type' => 'colorpicker',
            'heading' => esc_html__('Overlay Color', 'seclight'),
            'param_name' => 'overlay_color',
            'value' => '',
            'dependency' => array(
                'element'=>'block_revealers',
                'value'=>array(
                    'yes',
                )
            ),
        ),

        array(
            'type' => 'css_editor',
            'heading' => esc_html__( 'Css', 'seclight' ),
            'param_name' => 'css',
            'group' => esc_html__( 'Design options', 'seclight' ),
        ),

        /* Extra */
        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Extra class name', 'seclight' ),
            'param_name' => 'el_class',
            'description' => esc_html__( 'Style particular content element differently - add a class name and refer to it in Custom CSS.', 'seclight' ),
            'group'            => esc_html__('Extra', 'seclight')
        ),
        array(
            'type' => 'animation_style',
            'heading' => esc_html__( 'Animation Style', 'seclight' ),
            'param_name' => 'animation',
            'description' => esc_html__( 'Choose your animation style', 'seclight' ),
            'admin_label' => false,
            'weight' => 0,
            "group" => esc_html__("Extra", 'seclight'),
        ),
    )
));

class WPBakeryShortCode_ct_single_image extends CmsShortCode
{

    protected function content($atts, $content = null)
    {
        return parent::content($atts, $content);
    }
}

?>