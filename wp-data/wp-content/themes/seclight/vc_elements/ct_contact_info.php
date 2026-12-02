<?php
vc_map(array(
    'name' => 'Contact Info',
    'base' => 'ct_contact_info',
    'class'    => 'ct-icon-element',
    'description' => esc_html__( 'Contact Info Displayed', 'seclight' ),
    'category' => esc_html__('CaseThemes Shortcodes', 'seclight'),
    'params' => array(

        array(
            'type' => 'cms_template_img',
            'param_name' => 'cms_template',
            'shortcode' => 'ct_contact_info',
            'heading' => esc_html__('Shortcode Template', 'seclight'),
            'admin_label' => true,
            'std' => 'ct_contact_info.php',
            'group' => esc_html__('Template', 'seclight'),
        ),

        array(
            'type' => 'textfield',
            'heading' => esc_html__('Title', 'seclight'),
            'param_name' => 'title',
            'description' => 'Enter title.',
            'admin_label' => true,
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_contact_info.php',
                )
            ),
        ),

        array(
            'type' => 'textfield',
            'heading' => esc_html__('Sub Title', 'seclight'),
            'param_name' => 'subtitle',
            'description' => 'Enter sub title.',
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_contact_info.php',
                )
            ),
        ),

        array(
            'type' => 'textarea',
            'heading' =>esc_html__('Content', 'seclight'),
            'param_name' => 'content_info',
        ),

        /* Icon */
        array(
            'type' => 'dropdown',
            'heading' => esc_html__( 'Icon Library', 'seclight' ),
            'value' => array(
                esc_html__( 'Font Awesome', 'seclight' ) => 'fontawesome',
                esc_html__( 'Font Awesome 5', 'seclight' ) => 'fontawesome5',
                esc_html__( 'Material Design', 'seclight' ) => 'material_design',
                esc_html__( 'Flaticon', 'seclight' ) => 'flaticon',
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

class WPBakeryShortCode_ct_contact_info extends CmsShortCode
{

    protected function content($atts, $content = null)
    {
        return parent::content($atts, $content);
    }
}

?>