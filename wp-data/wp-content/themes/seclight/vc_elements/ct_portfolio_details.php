<?php
vc_map(
    array(
        'name'     => esc_html__('Portfolio Details', 'seclight'),
        'base'     => 'ct_portfolio_details',
        'class'    => 'ct-icon-element',
        'description' => esc_html__( 'Portfolio Details Displayed', 'seclight' ),
        'category' => esc_html__('CaseThemes Shortcodes', 'seclight'),
        'params'   => array(
            array(
                'type' => 'param_group',
                'heading' => esc_html__( 'Content Item', 'seclight' ),
                'value' => '',
                'param_name' => 'content_list',
                'params' => array(
                    array(
                        'type' => 'textfield',
                        'heading' =>esc_html__('Label', 'seclight'),
                        'param_name' => 'label',
                        'admin_label' => true,
                    ),
                    array(
                        'type' => 'textarea',
                        'heading' => esc_html__('Content', 'seclight'),
                        'param_name' => 'description',
                        'description' => 'Enter content.',
                    ),
                    array(
                        'type' => 'vc_link',
                        'heading' => __ ( 'Link', 'seclight' ),
                        'param_name' => 'link',
                        'value' => '',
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
                ),
            ),
        )
    )
);

class WPBakeryShortCode_ct_portfolio_details extends CmsShortCode
{
    protected function content($atts, $content = null)
    {
        return parent::content($atts, $content);
    }
}

?>