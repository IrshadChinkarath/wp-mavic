<?php
vc_map(
    array(
        'name'     => esc_html__('Pricing Grid', 'seclight'),
        'base'     => 'ct_pricing_grid',
        'class'    => 'ct-icon-element',
        'description' => esc_html__( 'Pricing Displayed', 'seclight' ),
        'category' => esc_html__('CaseThemes Shortcodes', 'seclight'),
        'params'   => array(
            array(
                'type' => 'cms_template_img',
                'param_name' => 'cms_template',
                'shortcode' => 'ct_pricing_grid',
                'heading' => esc_html__('Shortcode Template', 'seclight'),
                'admin_label' => true,
                'std' => 'ct_pricing_grid.php',
                'group' => esc_html__('Template', 'seclight'),
            ),
            /* Layout 1 */
            array(
                'type' => 'param_group',
                'heading' => esc_html__( 'Pricing', 'seclight' ),
                'param_name' => 'content_list',
                'description' => esc_html__( 'Enter values for team item', 'seclight' ),
                'value' => '',
                'group' => esc_html__('Source Settings', 'seclight'),
                'dependency' => array(
                    'element'=>'cms_template',
                    'value'=>array(
                        'ct_pricing_grid.php',
                    )
                ),
                'params' => array(
                    array(
                        'type' => 'textfield',
                        'heading' =>esc_html__('Title', 'seclight'),
                        'param_name' => 'title',
                        'admin_label' => true,
                        'group' => esc_html__('Source Settings', 'seclight'),
                    ),
                    array(
                        'type' => 'textfield',
                        'heading' =>esc_html__('Price', 'seclight'),
                        'param_name' => 'price',
                        'group' => esc_html__('Source Settings', 'seclight'),
                    ),
                    array(
                        'type' => 'textfield',
                        'heading' =>esc_html__('Currency', 'seclight'),
                        'param_name' => 'currency',
                        'group' => esc_html__('Source Settings', 'seclight'),
                    ),
                    array(
                        'type' => 'textfield',
                        'heading' =>esc_html__('Time', 'seclight'),
                        'param_name' => 'time',
                        'group' => esc_html__('Source Settings', 'seclight'),
                    ),
                    array(
                        'type' => 'param_group',
                        'heading' => esc_html__( 'Content List', 'seclight' ),
                        'param_name' => 'content',
                        'value' => '',
                        'group' => esc_html__('Source Settings', 'seclight'),
                        'params' => array(
                            array(
                                'type' => 'textarea',
                                'heading' =>esc_html__('Content Item', 'seclight'),
                                'param_name' => 'content_item',
                                'admin_label' => true,
                            ),
                            array(
                                'type' => 'dropdown',
                                'heading' => esc_html__('Supported', 'seclight'),
                                'param_name' => 'supported',
                                'value' => array(
                                    'Yes' => 'yes',
                                    'No' => 'no',
                                ),
                            ),
                        ),
                    ),
                    array(
                        'type' => 'textfield',
                        'heading' =>esc_html__('Button Text', 'seclight'),
                        'param_name' => 'button_text',
                        'group' => esc_html__('Source Settings', 'seclight'),
                    ),
                    array(
                        'type' => 'vc_link',
                        'class' => '',
                        'heading' => esc_html__('Button Link', 'seclight'),
                        'param_name' => 'item_link',
                        'value' => '',
                        'group' => esc_html__('Source Settings', 'seclight')
                    ),
                    array(
                        'type' => 'dropdown',
                        'heading' => esc_html__('Item Featured', 'seclight'),
                        'param_name' => 'featured',
                        'value' => array(
                            'No' => '',
                            'Yes' => 'is_featured',
                        ),
                    ),
                    array(
                        'type' => 'textfield',
                        'heading' =>esc_html__('Featured Text', 'seclight'),
                        'param_name' => 'featured_text',
                        'group' => esc_html__('Source Settings', 'seclight'),
                    ),
                ),
            ),
            /* Layout 2 */
            array(
                'type' => 'param_group',
                'heading' => esc_html__( 'Pricing', 'seclight' ),
                'param_name' => 'content_list_l2',
                'description' => esc_html__( 'Enter values for team item', 'seclight' ),
                'value' => '',
                'group' => esc_html__('Source Settings', 'seclight'),
                'dependency' => array(
                    'element'=>'cms_template',
                    'value'=>array(
                        'ct_pricing_grid--layout2.php',
                    )
                ),
                'params' => array(
                    array(
                        'type' => 'attach_image',
                        'heading' => esc_html__( 'Icon', 'seclight' ),
                        'param_name' => 'icon_image',
                        'value' => '',
                        'description' => esc_html__( 'Select icon image from media library.', 'seclight' ),
                    ),
                    array(
                        'type' => 'textfield',
                        'heading' =>esc_html__('Title', 'seclight'),
                        'param_name' => 'title',
                        'admin_label' => true,
                        'group' => esc_html__('Source Settings', 'seclight'),
                    ),
                    array(
                        'type' => 'textfield',
                        'heading' =>esc_html__('Price', 'seclight'),
                        'param_name' => 'price',
                        'group' => esc_html__('Source Settings', 'seclight'),
                    ),
                    array(
                        'type' => 'textfield',
                        'heading' =>esc_html__('Currency', 'seclight'),
                        'param_name' => 'currency',
                        'group' => esc_html__('Source Settings', 'seclight'),
                    ),
                    array(
                        'type' => 'textfield',
                        'heading' =>esc_html__('Time', 'seclight'),
                        'param_name' => 'time',
                        'group' => esc_html__('Source Settings', 'seclight'),
                    ),
                    array(
                        'type' => 'param_group',
                        'heading' => esc_html__( 'Content List', 'seclight' ),
                        'param_name' => 'content',
                        'value' => '',
                        'group' => esc_html__('Source Settings', 'seclight'),
                        'params' => array(
                            array(
                                'type' => 'textarea',
                                'heading' =>esc_html__('Content Item', 'seclight'),
                                'param_name' => 'content_item',
                                'admin_label' => true,
                            ),
                            array(
                                'type' => 'dropdown',
                                'heading' => esc_html__('Supported', 'seclight'),
                                'param_name' => 'supported',
                                'value' => array(
                                    'Yes' => 'yes',
                                    'No' => 'no',
                                ),
                            ),
                        ),
                    ),
                    array(
                        'type' => 'textfield',
                        'heading' =>esc_html__('Button Text', 'seclight'),
                        'param_name' => 'button_text',
                        'group' => esc_html__('Source Settings', 'seclight'),
                    ),
                    array(
                        'type' => 'vc_link',
                        'class' => '',
                        'heading' => esc_html__('Button Link', 'seclight'),
                        'param_name' => 'item_link',
                        'value' => '',
                        'group' => esc_html__('Source Settings', 'seclight')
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

class WPBakeryShortCode_ct_pricing_grid extends CmsShortCode
{
    protected function content($atts, $content = null)
    {
        $html_id = cmsHtmlID('ct-grid-service');
        $atts['html_id'] = $html_id;
        return parent::content($atts, $content);
    }
}

?>