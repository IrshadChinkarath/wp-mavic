<?php
vc_map(array(
    'name' => 'Fancy Box',
    'base' => 'ct_fancybox',
    'class'    => 'ct-icon-element',
    'description' => esc_html__( 'Fancy Box Displayed', 'seclight' ),
    'category' => esc_html__('CaseThemes Shortcodes', 'seclight'),
    'params' => array(

        /* Template */
        array(
            'type' => 'cms_template_img',
            'param_name' => 'cms_template',
            'shortcode' => 'ct_fancybox',
            'heading' => esc_html__('Shortcode Template', 'seclight'),
            'std' => 'ct_fancybox.php',
            'group' => esc_html__('Template', 'seclight'),
        ),
        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Preset Color', 'seclight'),
            'param_name' => 'preset',
            'value' => array(
                'Preset Color 1' => 'preset1',
                'Preset Color 2' => 'preset2',
                'Preset Color 3' => 'preset3',
                'Preset Color 4' => 'preset4',
            ),
            'group' => esc_html__('Template', 'seclight'),
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_fancybox--layout7.php',
                )
            ),
        ),

        /* Title */
        array(
            'type' => 'textarea',
            'heading' => esc_html__('Title', 'seclight'),
            'param_name' => 'title',
            'description' => 'Enter title.',
            'group' => esc_html__('Title', 'seclight'),
            'admin_label' => true,
        ),
        array(
            'type' => 'colorpicker',
            'heading' => esc_html__('Text Color', 'seclight'),
            'param_name' => 'title_color',
            'value' => '',
            'group' => esc_html__('Title', 'seclight'),
            'edit_field_class' => 'vc_col-sm-4 vc_column',
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__('Font Size', 'seclight'),
            'param_name' => 'title_font_size',
            'description' => 'Enter number.',
            'group' => esc_html__('Title', 'seclight'),
            'edit_field_class' => 'vc_col-sm-4 vc_column',
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__('Line Height', 'seclight'),
            'param_name' => 'title_line_height',
            'description' => 'Enter number.',
            'group' => esc_html__('Title', 'seclight'),
            'edit_field_class' => 'vc_col-sm-4 vc_column',
        ),

        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Number Order', 'seclight' ),
            'param_name' => 'number',
            'value' => '',
            'group' => esc_html__('Title', 'seclight'),
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_fancybox--layout3.php',
                )
            ),
        ),

        array(
            'type' => 'colorpicker',
            'heading' => esc_html__('Number Color', 'seclight'),
            'param_name' => 'number_color',
            'value' => '',
            'group' => esc_html__('Title', 'seclight'),
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_fancybox--layout3.php',
                )
            ),
        ),

        /* Description */

        array(
            'type' => 'textarea',
            'heading' => esc_html__('Description', 'seclight'),
            'param_name' => 'description',
            'description' => 'Enter description.',
            'group' => esc_html__('Description', 'seclight'),
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_fancybox.php',
                    'ct_fancybox--layout2.php',
                    'ct_fancybox--layout3.php',
                    'ct_fancybox--layout4.php',
                    'ct_fancybox--layout5.php',
                    'ct_fancybox--layout6.php',
                    'ct_fancybox--layout7.php',
                    'ct_fancybox--layout8.php',
                    'ct_fancybox--layout9.php',
                )
            ),
        ),
        array(
            'type' => 'colorpicker',
            'heading' => esc_html__('Text Color', 'seclight'),
            'param_name' => 'description_color',
            'value' => '',
            'group' => esc_html__('Description', 'seclight'),
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_fancybox.php',
                    'ct_fancybox--layout2.php',
                    'ct_fancybox--layout3.php',
                    'ct_fancybox--layout4.php',
                    'ct_fancybox--layout5.php',
                    'ct_fancybox--layout6.php',
                    'ct_fancybox--layout7.php',
                    'ct_fancybox--layout8.php',
                    'ct_fancybox--layout9.php',
                )
            ),
        ),

        /* Icon */
        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Icon Box Preset', 'seclight'),
            'param_name' => 'icon_box_preset',
            'value' => array(
                'Preset Color 1' => 'preset1',
                'Preset Color 2' => 'preset2',
                'Preset Color 3' => 'preset3',
                'Preset Color 4' => 'preset4',
            ),
            'group' => esc_html__('Icon', 'seclight'),
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_fancybox--layout9.php',
                )
            ),
        ),
        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Icon Type', 'seclight'),
            'param_name' => 'icon_type',
            'value' => array(
                'Icon' => 'icon',
                'Image' => 'image',
            ),
            'group' => esc_html__('Icon', 'seclight'),
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_fancybox.php',
                    'ct_fancybox--layout2.php',
                    'ct_fancybox--layout3.php',
                    'ct_fancybox--layout4.php',
                    'ct_fancybox--layout5.php',
                    'ct_fancybox--layout6.php',
                    'ct_fancybox--layout7.php',
                    'ct_fancybox--layout8.php',
                    'ct_fancybox--layout9.php',
                )
            ),
        ),
        array(
            'type' => 'attach_image',
            'heading' => esc_html__( 'Icon Image', 'seclight' ),
            'param_name' => 'icon_image',
            'value' => '',
            'description' => esc_html__( 'Select icon image from media library.', 'seclight' ),
            'dependency' => array(
                'element'=>'icon_type',
                'value'=>array(
                    'image',
                )
            ),
            'group' => esc_html__('Icon', 'seclight'),
        ),
        array(
            'type' => 'dropdown',
            'heading' => esc_html__( 'Icon Library', 'seclight' ),
            'value' => array(
                esc_html__( 'Font Awesome 4', 'seclight' ) => 'fontawesome',
                esc_html__( 'Font Awesome 5', 'seclight' ) => 'fontawesome5',
                esc_html__( 'Material Design', 'seclight' ) => 'material_design',
                esc_html__( 'Flaticon', 'seclight' ) => 'flaticon',
                esc_html__( 'ET Line', 'seclight' ) => 'etline',
                esc_html__( '7 Stroke', 'seclight' ) => 'pe7stroke',
            ),
            'param_name' => 'icon_list',
            'description' => esc_html__( 'Select icon library.', 'seclight' ),
            'dependency' => array(
                'element' => 'icon_type',
                'value' => 'icon',
            ),
            'group' => esc_html__('Icon', 'seclight'),
        ),
        array(
            'type' => 'iconpicker',
            'heading' => esc_html__( 'Icon Material', 'seclight' ),
            'param_name' => 'icon_material_design',
            'settings' => array(
                'emptyIcon' => true,
                'type' => 'material-design',
                'iconsPerPage' => 200,
            ),
            'dependency' => array(
                'element' => 'icon_list',
                'value' => 'material_design',
            ),
            'description' => esc_html__( 'Select icon from library.', 'seclight' ),
            'group' => esc_html__('Icon', 'seclight'),
        ),
        array(
            'type' => 'iconpicker',
            'heading' => esc_html__( 'Icon FontAwesome 4', 'seclight' ),
            'param_name' => 'icon_fontawesome',
            'value' => '',
            'settings' => array(
                'emptyIcon' => true,
                'type' => 'fontawesome',
                'iconsPerPage' => 200,
            ),
            'dependency' => array(
                'element' => 'icon_list',
                'value' => 'fontawesome',
            ),
            'description' => esc_html__( 'Select icon from library.', 'seclight' ),
            'group' => esc_html__('Icon', 'seclight'),
        ),  

        array(
            'type' => 'iconpicker',
            'heading' => esc_html__( 'Icon FontAwesome 5', 'seclight' ),
            'param_name' => 'icon_fontawesome5',
            'value' => '',
            'settings' => array(
                'emptyIcon' => true,
                'type' => 'awesome5',
                'iconsPerPage' => 200,
            ),
            'dependency' => array(
                'element' => 'icon_list',
                'value' => 'fontawesome5',
            ),
            'description' => esc_html__( 'Select icon from library.', 'seclight' ),
            'group' => esc_html__('Icon', 'seclight'),
        ),  

        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Icon Weight', 'seclight'),
            'param_name' => 'icon_weight',
            'value' => array(
                'Solid' => '',
                'Regular' => 'icon-far',
                'Light' => 'icon-fal',
                'Brands' => 'icon-fab',
            ),
            'group' => esc_html__('Icon', 'seclight'),
            'dependency' => array(
                'element' => 'icon_list',
                'value' => 'fontawesome5',
            ),
        ),

        array(
            'type' => 'iconpicker',
            'heading' => esc_html__( 'Flaticon', 'seclight' ),
            'param_name' => 'icon_flaticon',
            'settings' => array(
                'emptyIcon' => true,
                'type' => 'flaticon',
                'iconsPerPage' => 200,
            ),
            'dependency' => array(
                'element' => 'icon_list',
                'value' => 'flaticon',
            ),
            'description' => esc_html__( 'Select icon from library.', 'seclight' ),
            'group' => esc_html__('Icon', 'seclight'),
        ),
        array(
            'type' => 'iconpicker',
            'heading' => esc_html__( 'Icon ET Line', 'seclight' ),
            'param_name' => 'icon_etline',
            'settings' => array(
                'emptyIcon' => true,
                'type' => 'etline',
                'iconsPerPage' => 200,
            ),
            'dependency' => array(
                'element' => 'icon_list',
                'value' => 'etline',
            ),
            'description' => esc_html__( 'Select icon from library.', 'seclight' ),
            'group' => esc_html__('Icon', 'seclight'),
        ),
        array(
            'type' => 'iconpicker',
            'heading' => esc_html__( 'Icon 7 Stroke', 'seclight' ),
            'param_name' => 'icon_pe7stroke',
            'settings' => array(
                'emptyIcon' => true,
                'type' => 'pe7stroke',
                'iconsPerPage' => 200,
            ),
            'dependency' => array(
                'element' => 'icon_list',
                'value' => 'pe7stroke',
            ),
            'description' => esc_html__( 'Select icon from library.', 'seclight' ),
            'group' => esc_html__('Icon', 'seclight'),
        ),

        array(
            'type' => 'colorpicker',
            'heading' => esc_html__('Icon Color', 'seclight'),
            'param_name' => 'icon_color',
            'value' => '',
            'group' => esc_html__('Icon', 'seclight'),
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_fancybox--layout2.php',
                )
            ),
        ),

        array(
            'type' => 'colorpicker',
            'heading' => esc_html__('Icon Background Color', 'seclight'),
            'param_name' => 'icon_bg_color',
            'value' => '',
            'group' => esc_html__('Icon', 'seclight'),
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_fancybox--layout2.php',
                )
            ),
        ),

        /* Button */
        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Button Text', 'seclight' ),
            'param_name' => 'button_text',
            'value' => '',
            'group' => esc_html__('Button', 'seclight'),
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_fancybox--layout2.php',
                    'ct_fancybox--layout4.php',
                )
            ),
        ),
        array(
            'type' => 'vc_link',
            'heading' => __ ( 'Button Link', 'seclight' ),
            'param_name' => 'button_link',
            'value' => '',
            'group' => esc_html__('Button', 'seclight'),
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_fancybox--layout2.php',
                    'ct_fancybox--layout4.php',
                )
            ),
        ),

        array(
            'type' => 'vc_link',
            'heading' => __ ( 'Item Link', 'seclight' ),
            'param_name' => 'item_link',
            'value' => '',
            'group' => esc_html__('Link', 'seclight'),
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_fancybox--layout3.php',
                    'ct_fancybox--layout5.php',
                    'ct_fancybox--layout7.php',
                )
            ),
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
            'group' => esc_html__('Extra', 'seclight'),
        ),
    )
));

class WPBakeryShortCode_ct_fancybox extends CmsShortCode
{

    protected function content($atts, $content = null)
    {
        return parent::content($atts, $content);
    }
}

?>