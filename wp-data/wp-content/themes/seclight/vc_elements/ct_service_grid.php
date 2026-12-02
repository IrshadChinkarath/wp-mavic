<?php
vc_map(
    array(
        'name'     => esc_html__('Services Grid', 'seclight'),
        'base'     => 'ct_service_grid',
        'class'    => 'ct-icon-element',
        'description' => esc_html__( 'Services Displayed', 'seclight' ),
        'category' => esc_html__('CaseThemes Shortcodes', 'seclight'),
        'params'   => array(
            array(
                'type' => 'cms_template_img',
                'param_name' => 'cms_template',
                'shortcode' => 'ct_service_grid',
                'heading' => esc_html__('Shortcode Template', 'seclight'),
                'admin_label' => true,
                'std' => 'ct_service_grid.php',
                'group' => esc_html__('Template', 'seclight'),
            ),
            /* Layout 1 */
            array(
                'type' => 'param_group',
                'heading' => esc_html__( 'Services Item', 'seclight' ),
                'value' => '',
                'param_name' => 'content_list',
                'dependency' => array(
                    'element'=>'cms_template',
                    'value'=>array(
                        'ct_service_grid.php',
                    )
                ),
                'params' => array(
                    array(
                        'type' => 'textfield',
                        'heading' =>esc_html__('Title', 'seclight'),
                        'param_name' => 'title',
                        'admin_label' => true,
                    ),
                    array(
                        'type' => 'textarea',
                        'heading' => esc_html__('Content', 'seclight'),
                        'param_name' => 'description',
                        'description' => 'Enter content.',
                    ),
                    /* Icon */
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
                    ),

                    array(
                        'type' => 'colorpicker',
                        'heading' => esc_html__('Icon Color', 'seclight'),
                        'param_name' => 'icon_color',
                        'value' => '',
                    ),

                    array(
                        'type' => 'colorpicker',
                        'heading' => esc_html__('Icon Background Color', 'seclight'),
                        'param_name' => 'icon_bg_color',
                        'value' => '',
                    ),

                    array(
                        'type' => 'vc_link',
                        'heading' => __ ( 'Item Link', 'seclight' ),
                        'param_name' => 'item_link',
                        'value' => '',
                    ),
                    
                ),
            ),
            /* Layout 2 */
            array(
                'type' => 'param_group',
                'heading' => esc_html__( 'Services Item', 'seclight' ),
                'value' => '',
                'param_name' => 'content_list_l2',
                'dependency' => array(
                    'element'=>'cms_template',
                    'value'=>array(
                        'ct_service_grid--layout2.php',
                    )
                ),
                'params' => array(
                    array(
                        'type' => 'textfield',
                        'heading' =>esc_html__('Title', 'seclight'),
                        'param_name' => 'title',
                        'admin_label' => true,
                    ),
                    array(
                        'type' => 'textarea',
                        'heading' => esc_html__('Content', 'seclight'),
                        'param_name' => 'description',
                        'description' => 'Enter content.',
                    ),
                    array(
                        'type' => 'attach_image',
                        'heading' => esc_html__( 'Icon Image', 'seclight' ),
                        'param_name' => 'icon_image',
                        'value' => '',
                        'description' => esc_html__( 'Select icon image from media library.', 'seclight' ),
                    ),

                    array(
                        'type' => 'textfield',
                        'heading' =>esc_html__('Button Text', 'seclight'),
                        'param_name' => 'btn_text',
                    ),
                    array(
                        'type' => 'vc_link',
                        'heading' => __ ( 'Button Link', 'seclight' ),
                        'param_name' => 'btn_link',
                        'value' => '',
                    ),
                    array(
                        'type' => 'colorpicker',
                        'heading' => esc_html__('Background Color From', 'seclight'),
                        'param_name' => 'bg_color_from',
                        'value' => '',
                        'edit_field_class' => 'vc_col-sm-6 vc_column',
                    ),
                    array(
                        'type' => 'colorpicker',
                        'heading' => esc_html__('Background Color To', 'seclight'),
                        'param_name' => 'bg_color_to',
                        'value' => '',
                        'edit_field_class' => 'vc_col-sm-6 vc_column',
                    ),
                    
                ),
            ),
            array(
                "type"             => "dropdown",
                "heading"          => esc_html__( "Columns XS", 'seclight' ),
                "param_name"       => "col_xs",
                "edit_field_class" => "ct-col-5",
                "value"            => array( 1, 2, 3, 4 ),
                "std"              => 1,
                "group"            => 'Column Settings',
            ),
            array(
                "type"             => "dropdown",
                "heading"          => esc_html__( "Columns SM", 'seclight' ),
                "param_name"       => "col_sm",
                "edit_field_class" => "ct-col-5",
                "value"            => array( 1, 2, 3, 4 ),
                "std"              => 2,
                "group"            => 'Column Settings',
            ),
            array(
                "type"             => "dropdown",
                "heading"          => esc_html__( "Columns MD", 'seclight' ),
                "param_name"       => "col_md",
                "edit_field_class" => "ct-col-5",
                "value"            => array( 1, 2, 3, 4, 5 ),
                "std"              => 3,
                "group"            => 'Column Settings',
            ),
            array(
                "type"             => "dropdown",
                "heading"          => esc_html__( "Columns LG", 'seclight' ),
                "param_name"       => "col_lg",
                "edit_field_class" => "ct-col-5",
                "value"            => array( 1, 2, 3, 4, 5, 6 ),
                "std"              => 4,
                "group"            => 'Column Settings',
            ),
            array(
                "type"             => "dropdown",
                "heading"          => esc_html__( "Columns XL", 'seclight' ),
                "param_name"       => "col_xl",
                "edit_field_class" => "ct-col-5",
                "value"            => array( 1, 2, 3, 4, 5, 6 ),
                "std"              => 4,
                "group"            => 'Column Settings',
            ),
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
    )
);

class WPBakeryShortCode_ct_service_grid extends CmsShortCode
{
    protected function content($atts, $content = null)
    {
        $html_id = cmsHtmlID('ct-grid-portfolio');
        $atts['html_id'] = $html_id;
        return parent::content($atts, $content);
    }
}

?>