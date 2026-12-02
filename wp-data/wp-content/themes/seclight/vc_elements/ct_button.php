<?php
vc_map(array(
    'name' => 'Button',
    'base' => 'ct_button',
    'class'    => 'ct-icon-element',
    'description' => esc_html__( 'Button Displayed', 'seclight' ),
    'category' => esc_html__('CaseThemes Shortcodes', 'seclight'),
    'params' => array(
        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Text', 'seclight' ),
            'param_name' => 'button_text',
            'value' => '',
            'admin_label' => true,
            'group' => esc_html__('Button Settings', 'seclight')
        ),
        array(
            'type' => 'vc_link',
            'class' => '',
            'heading' => esc_html__('Link', 'seclight'),
            'param_name' => 'button_link',
            'value' => '',
            'group' => esc_html__('Button Settings', 'seclight')
        ),
        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Button Style', 'seclight'),
            'param_name' => 'button_style',
            'value' => array(
                'Default' => 'btn-default',
                'Type Preset' => 'btn-preset4',
                'Type Shape 1' => 'btn-shape1',
                'Type Shape 2' => 'btn-shape2',
                'Type Shape 3' => 'btn-shape3',
            ),
            'group' => esc_html__('Button Settings', 'seclight'),
        ),
        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Button Size', 'seclight'),
            'param_name' => 'button_size',
            'value' => array(
                'Default' => 'size-default',
                'Medium' => 'size-md',
                'Large' => 'size-lg',
            ),
            'group' => esc_html__('Button Settings', 'seclight'),
        ),
        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Align Large', 'seclight'),
            'param_name' => 'align_lg',
            'value' => array(
                'Left' => 'align-left',
                'Center' => 'align-center',
                'Right' => 'align-right',
            ),
            'edit_field_class' => 'vc_col-sm-3 vc_column',
            'group' => esc_html__('Button Settings', 'seclight'),
        ),
        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Align Medium', 'seclight'),
            'param_name' => 'align_md',
            'value' => array(
                'Left' => 'align-left-md',
                'Center' => 'align-center-md',
                'Right' => 'align-right-md',
            ),
            'edit_field_class' => 'vc_col-sm-3 vc_column',
            'group' => esc_html__('Button Settings', 'seclight'),
        ),
        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Align Small', 'seclight'),
            'param_name' => 'align_sm',
            'value' => array(
                'Left' => 'align-left-sm',
                'Center' => 'align-center-sm',
                'Right' => 'align-right-sm',
            ),
            'edit_field_class' => 'vc_col-sm-3 vc_column',
            'group' => esc_html__('Button Settings', 'seclight'),
        ),
        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Align Mini', 'seclight'),
            'param_name' => 'align_xs',
            'value' => array(
                'Left' => 'align-left-xs',
                'Center' => 'align-center-xs',
                'Right' => 'align-right-xs',
            ),
            'edit_field_class' => 'vc_col-sm-3 vc_column',
            'group' => esc_html__('Button Settings', 'seclight'),
        ),
        /* Padding */
        array(
            'type' => 'textfield',
            'heading' => esc_html__('Padding Top', 'seclight'),
            'param_name' => 'padding_top',
            'description' => 'Enter number.',
            'edit_field_class' => 'vc_col-sm-3 vc_column',
            'group' => esc_html__('Button Settings', 'seclight'),
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__('Padding Right', 'seclight'),
            'param_name' => 'padding_right',
            'description' => 'Enter number.',
            'edit_field_class' => 'vc_col-sm-3 vc_column',
            'group' => esc_html__('Button Settings', 'seclight'),
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__('Padding Bottom', 'seclight'),
            'param_name' => 'padding_bottom',
            'description' => 'Enter number.',
            'edit_field_class' => 'vc_col-sm-3 vc_column',
            'group' => esc_html__('Button Settings', 'seclight'),
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__('Padding Left', 'seclight'),
            'param_name' => 'padding_left',
            'description' => 'Enter number.',
            'edit_field_class' => 'vc_col-sm-3 vc_column',
            'group' => esc_html__('Button Settings', 'seclight'),
        ),
        /* Border radius */
        /* Padding */
        array(
            'type' => 'textfield',
            'heading' => esc_html__('Border Radius Top', 'seclight'),
            'param_name' => 'br_top',
            'description' => 'Enter number.',
            'edit_field_class' => 'vc_col-sm-3 vc_column',
            'group' => esc_html__('Button Settings', 'seclight'),
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__('Border Radius Right', 'seclight'),
            'param_name' => 'br_right',
            'description' => 'Enter number.',
            'edit_field_class' => 'vc_col-sm-3 vc_column',
            'group' => esc_html__('Button Settings', 'seclight'),
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__('Border Radius Bottom', 'seclight'),
            'param_name' => 'br_bottom',
            'description' => 'Enter number.',
            'edit_field_class' => 'vc_col-sm-3 vc_column',
            'group' => esc_html__('Button Settings', 'seclight'),
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__('Border Radius Left', 'seclight'),
            'param_name' => 'br_left',
            'description' => 'Enter number.',
            'edit_field_class' => 'vc_col-sm-3 vc_column',
            'group' => esc_html__('Button Settings', 'seclight'),
        ),
        array(
            'type' => 'dropdown',
            'heading' => esc_html__( 'Icon Library', 'seclight' ),
            'value' => array(
                esc_html__( 'Font Awesome 4', 'seclight' ) => 'fontawesome',
                esc_html__( 'Font Awesome 5', 'seclight' ) => 'fontawesome5',
                esc_html__( 'Material Design', 'seclight' ) => 'material_design',
                esc_html__( 'ET Line', 'seclight' ) => 'etline',
                esc_html__( 'Themify', 'seclight' ) => 'themify',
            ),
            'param_name' => 'icon_list',
            'description' => esc_html__( 'Select icon library.', 'seclight' ),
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
            'heading' => esc_html__( 'Icon Themify', 'seclight' ),
            'param_name' => 'icon_themify',
            'settings' => array(
                'emptyIcon' => true,
                'type' => 'themify',
                'iconsPerPage' => 200,
            ),
            'dependency' => array(
                'element' => 'icon_list',
                'value' => 'themify',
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
            'type' => 'textfield',
            'heading' => esc_html__( 'Icon Font Size', 'seclight' ),
            'param_name' => 'icon_font_size',
            'description' => esc_html__( 'Enter number.', 'seclight' ),
            'group' => esc_html__('Icon', 'seclight'),
        ),
        array(
            'type' => 'dropdown',
            'heading' => esc_html__('Icon Position', 'seclight'),
            'param_name' => 'icon_position',
            'value' => array(
                'Right' => 'icon-right',
                'Left' => 'icon-left',
            ),
            'group' => esc_html__('Icon', 'seclight'),
            'dependency' => array(
                'element' => 'icon_list',
                'value' => 'fontawesome5',
            ),
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Extra class name', 'seclight' ),
            'param_name' => 'el_class',
            'description' => esc_html__( 'Style particular content element differently - add a class name and refer to it in Custom CSS.', 'seclight' ),
            'group'            => esc_html__('Button Settings', 'seclight')
        ),
        array(
            'type' => 'animation_style',
            'heading' => esc_html__( 'Animation Style', 'seclight' ),
            'param_name' => 'animation',
            'description' => esc_html__( 'Choose your animation style', 'seclight' ),
            'admin_label' => false,
            'weight' => 0,
            'group' => esc_html__('Button Settings', 'seclight'),
        ),
    )
));

class WPBakeryShortCode_ct_button extends CmsShortCode
{

    protected function content($atts, $content = null)
    {
        return parent::content($atts, $content);
    }
}

?>