<?php
vc_map(array(
    'name' => 'Heading',
    'base' => 'ct_heading',
    'class'    => 'ct-icon-element',
    'description' => esc_html__( 'Heading Displayed', 'seclight' ),
    'category' => esc_html__('CaseThemes Shortcodes', 'seclight'),
    'params' => array(
        array(
            'type' => 'cms_template_img',
            'param_name' => 'cms_template',
            'shortcode' => 'ct_heading',
            'heading' => esc_html__('Shortcode Template', 'seclight'),
            'admin_label' => true,
            'std' => 'ct_heading.php',
            'group' => esc_html__('Template', 'seclight'),
        ),
        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Text Source', 'seclight'),
            'param_name' => 'text_source',
            'value' => array(
                'Custom Text' => 'custom-text',
                'Post or Page Title' => 'post-page-title',
            ),
            'admin_label' => true,
            'group' => esc_html__('Title', 'seclight'),
        ),
        array(
            'type' => 'textarea',
            'heading' => esc_html__( 'Text', 'seclight' ),
            'param_name' => 'text',
            'value' => '',
            'admin_label' => true,
            'dependency' => array(
                'element'=>'text_source',
                'value'=>array(
                    'custom-text',
                )
            ),
            'group' => esc_html__('Title', 'seclight'),
        ),
        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Element tag', 'seclight'),
            'param_name' => 'tag',
            'value' => array(
                'h1' => 'h1',
                'h2' => 'h2',
                'h3' => 'h3',
                'h4' => 'h4',
                'h5' => 'h5',
                'h6' => 'h6',
                'p' => 'p',
                'div' => 'div',
            ),
            'std' => 'h3',
            'group' => esc_html__('Title', 'seclight'),
        ),
        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Text align large', 'seclight'),
            'param_name' => 'align_lg',
            'value' => array(
                'left' => 'align-left',
                'right' => 'align-right',
                'center' => 'align-center',
            ),
            'edit_field_class' => 'vc_col-sm-3 vc_column',
            'group' => esc_html__('Title', 'seclight'),
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_heading.php',
                    'ct_heading--layout2.php',
                )
            ),
        ),
        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Text align medium', 'seclight'),
            'param_name' => 'align_md',
            'value' => array(
                'left' => 'align-left-md',
                'right' => 'align-right-md',
                'center' => 'align-center-md',
            ),
            'edit_field_class' => 'vc_col-sm-3 vc_column',
            'group' => esc_html__('Title', 'seclight'),
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_heading.php',
                    'ct_heading--layout2.php',
                )
            ),
        ),
        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Text align small', 'seclight'),
            'param_name' => 'align_sm',
            'value' => array(
                'left' => 'align-left-sm',
                'right' => 'align-right-sm',
                'center' => 'align-center-sm',
            ),
            'edit_field_class' => 'vc_col-sm-3 vc_column',
            'group' => esc_html__('Title', 'seclight'),
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_heading.php',
                    'ct_heading--layout2.php',
                )
            ),
        ),
        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Text align mini', 'seclight'),
            'param_name' => 'align_xs',
            'value' => array(
                'left' => 'align-left-xs',
                'right' => 'align-right-xs',
                'center' => 'align-center-xs',
            ),
            'edit_field_class' => 'vc_col-sm-3 vc_column',
            'group' => esc_html__('Title', 'seclight'),
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_heading.php',
                    'ct_heading--layout2.php',
                )
            ),
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__('Margin top', 'seclight'),
            'param_name' => 'margin_top',
            'description' => 'Enter number.',
            'edit_field_class' => 'vc_col-sm-3 vc_column',
            'group' => esc_html__('Title', 'seclight'),
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__('Margin right', 'seclight'),
            'param_name' => 'margin_right',
            'description' => 'Enter number.',
            'edit_field_class' => 'vc_col-sm-3 vc_column',
            'group' => esc_html__('Title', 'seclight'),
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__('Margin bottom', 'seclight'),
            'param_name' => 'margin_bottom',
            'description' => 'Enter number.',
            'edit_field_class' => 'vc_col-sm-3 vc_column',
            'group' => esc_html__('Title', 'seclight'),
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__('Margin left', 'seclight'),
            'param_name' => 'margin_left',
            'description' => 'Enter number.',
            'edit_field_class' => 'vc_col-sm-3 vc_column',
            'group' => esc_html__('Title', 'seclight'),
        ),

        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Font size large', 'seclight' ),
            'param_name' => 'font_size',
            'value' => '',
            'description' => 'Enter number.',
            'edit_field_class' => 'vc_col-sm-3 vc_column',
            'group' => esc_html__('Title', 'seclight'),
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Font size medium', 'seclight' ),
            'param_name' => 'font_size_md',
            'value' => '',
            'description' => 'Enter number.',
            'edit_field_class' => 'vc_col-sm-3 vc_column',
            'group' => esc_html__('Title', 'seclight'),
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Font size small', 'seclight' ),
            'param_name' => 'font_size_sm',
            'value' => '',
            'description' => 'Enter number.',
            'edit_field_class' => 'vc_col-sm-3 vc_column',
            'group' => esc_html__('Title', 'seclight'),
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Font size mini', 'seclight' ),
            'param_name' => 'font_size_xs',
            'value' => '',
            'description' => 'Enter number.',
            'edit_field_class' => 'vc_col-sm-3 vc_column',
            'group' => esc_html__('Title', 'seclight'),
        ),

        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Line height large', 'seclight' ),
            'param_name' => 'line_height',
            'value' => '',
            'description' => 'Enter number.',
            'edit_field_class' => 'vc_col-sm-3 vc_column',
            'group' => esc_html__('Title', 'seclight'),
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Line height medium', 'seclight' ),
            'param_name' => 'line_height_md',
            'value' => '',
            'description' => 'Enter number.',
            'edit_field_class' => 'vc_col-sm-3 vc_column',
            'group' => esc_html__('Title', 'seclight'),
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Line height small', 'seclight' ),
            'param_name' => 'line_height_sm',
            'value' => '',
            'description' => 'Enter number.',
            'edit_field_class' => 'vc_col-sm-3 vc_column',
            'group' => esc_html__('Title', 'seclight'),
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Line height mini', 'seclight' ),
            'param_name' => 'line_height_xs',
            'value' => '',
            'description' => 'Enter number.',
            'edit_field_class' => 'vc_col-sm-3 vc_column',
            'group' => esc_html__('Title', 'seclight'),
        ),
        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Text Transform', 'seclight'),
            'param_name' => 'text_transform',
            'value' => array(
                'None' => 'none',
                'Inherit' => 'inherit',
                'Uppercase' => 'uppercase',
                'Capitalize' => 'capitalize',
                'Lowercase' => 'lowercase',
            ),
            'std' => 'none',
            'group' => esc_html__('Title', 'seclight'),
        ),
        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Font Weight', 'seclight'),
            'param_name' => 'font_weight',
            'value' => array(
                'Default' => '',
                'Bold 700' => '700',
                'Bold 800' => '800',
                'Bold 900' => '900',
                'SemiBold' => '600',
                'Medium' => '500',
                'Normal' => '400',
            ),
            'std' => 'none',
            'group' => esc_html__('Title', 'seclight'),
        ),
        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Font Style', 'seclight'),
            'param_name' => 'font_style',
            'value' => array(
                'Normal' => '',
                'Italic' => 'italic',
            ),
            'std' => 'none',
            'group' => esc_html__('Title', 'seclight'),
        ),
        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Show Divider', 'seclight'),
            'param_name' => 'divider',
            'value' => array(
                'No' => '',
                'Yes' => 'yes',
            ),
            'std' => '',
            'group' => esc_html__('Title', 'seclight'),
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_heading.php',
                )
            ),
        ),
        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Divider Style', 'seclight'),
            'param_name' => 'divider_style',
            'value' => array(
                'Style 1' => 'style1',
                'Style 2 (Color Preset)' => 'style2',
            ),
            'std' => '',
            'group' => esc_html__('Title', 'seclight'),
            'dependency' => array(
                'element'=>'divider',
                'value'=>array(
                    'yes',
                )
            ),
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Letter Spacing', 'seclight' ),
            'param_name' => 'letter_spacing',
            'value' => '',
            'description' => 'Enter ..px, ..em',
            'group' => esc_html__('Title', 'seclight'),
        ),
        array(
            'type' => 'colorpicker',
            'heading' => esc_html__('Text Color', 'seclight'),
            'param_name' => 'text_color',
            'value' => '',
            'group' => esc_html__('Title', 'seclight'),
        ),
        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Custom Google Fonts', 'seclight'),
            'param_name' => 'custom_fonts',
            'value' => array(
                'No' => 'false',
                'Yes' => 'true',
            ),
            'group' => esc_html__('Title', 'seclight'),
        ),
        array(
            'type' => 'google_fonts',
            'param_name' => 'google_fonts',
            'value' => 'font_family:Abril%20Fatface%3Aregular|font_style:400%20regular%3A400%3Anormal',
            'settings' => array(
                'fields' => array(
                    'font_family_description' => esc_html__( 'Select font family.', 'seclight' ),
                    'font_style_description' => esc_html__( 'Select font styling.', 'seclight' ),
                ),
            ),
            'dependency' => array(
                'element'=>'custom_fonts',
                'value'=>array(
                    'true',
                )
            ),
            'group' => esc_html__('Title', 'seclight'),
        ),
        
        /* Sub Title */
        array(
            'type' => 'textarea',
            'heading' => esc_html__( 'Sub Title', 'seclight' ),
            'param_name' => 'subtitle',
            'value' => '',
            'group'      => esc_html__('Sub Title', 'seclight'),
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_heading--layout2.php',
                )
            ),
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Font Size', 'seclight' ),
            'param_name' => 'subtitle_font_size',
            'value' => '',
            'description' => 'Enter number.',
            'group'      => esc_html__('Sub Title', 'seclight'),
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_heading--layout2.php',
                )
            ),
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Line Height', 'seclight' ),
            'param_name' => 'subtitle_line_height',
            'value' => '',
            'description' => 'Enter number.',
            'group'      => esc_html__('Sub Title', 'seclight'),
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_heading--layout2.php',
                )
            ),
        ),
        array(
            'type' => 'colorpicker',
            'heading' => esc_html__('Color', 'seclight'),
            'param_name' => 'subtitle_color',
            'value' => '',
            'group'      => esc_html__('Sub Title', 'seclight'),
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_heading--layout2.php',
                )
            ),
        ),
        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Style', 'seclight'),
            'param_name' => 'sub_title_style',
            'value' => array(
                'Style 1' => 'style1',
                'Style 2' => 'style2',
                'Style 3' => 'style3',
                'Style 4' => 'style4',
                'Style 5' => 'style5',
            ),
            'group' => esc_html__('Sub Title', 'seclight'),
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_heading--layout2.php',
                )
            ),
        ),

        /* Description */
        array(
            'type' => 'textarea',
            'heading' => esc_html__( 'Description', 'seclight' ),
            'param_name' => 'description',
            'value' => '',
            'group'      => esc_html__('Description', 'seclight'),
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Font Size', 'seclight' ),
            'param_name' => 'description_font_size',
            'value' => '',
            'description' => 'Enter number.',
            'group'      => esc_html__('Description', 'seclight'),
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Line Height', 'seclight' ),
            'param_name' => 'description_line_height',
            'value' => '',
            'description' => 'Enter number.',
            'group'      => esc_html__('Description', 'seclight'),
        ),
        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Font Weight', 'seclight'),
            'param_name' => 'font_weight_desc',
            'value' => array(
                'Default' => '',
                'Bold 700' => '700',
                'Bold 800' => '800',
                'SemiBold' => '600',
                'Medium' => '500',
                'Normal' => '400',
            ),
            'std' => 'none',
            'group' => esc_html__('Description', 'seclight'),
        ),
        array(
            'type' => 'colorpicker',
            'heading' => esc_html__('Color', 'seclight'),
            'param_name' => 'description_color',
            'value' => '',
            'group'      => esc_html__('Description', 'seclight'),
        ),
        /* Extra */
        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Extra class name', 'seclight' ),
            'param_name' => 'el_class',
            'description' => esc_html__( 'Style particular content element differently - add a class name and refer to it in Custom CSS.', 'seclight' ),
            'group'      => esc_html__('Extra', 'seclight'),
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

class WPBakeryShortCode_ct_heading extends CmsShortCode
{

    protected function content($atts, $content = null)
    {
        $html_id = cmsHtmlID('ct-heading');
        $atts['html_id'] = $html_id;
        return parent::content($atts, $content);
    }
}

?>