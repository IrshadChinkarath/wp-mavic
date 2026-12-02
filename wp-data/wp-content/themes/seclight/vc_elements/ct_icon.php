<?php
$args = array(
    'name' => 'Icons',
    'base' => 'ct_icon',
    'class'    => 'ct-icon-element',
    'description' => esc_html__( 'Icon Displayed', 'seclight' ),
    'category' => esc_html__('CaseThemes Shortcodes', 'seclight'),
    'params' => array(
        
        array(
            'type' => 'param_group',
            'heading' => esc_html__( 'Icon', 'seclight' ),
            'param_name' => 'icon',
            'description' => esc_html__( 'Enter values for team item', 'seclight' ),
            'value' => '',
            'params' => array(
                array(
                    'type' => 'iconpicker',
                    'heading' => esc_html__( 'Icon', 'seclight' ),
                    'param_name' => 'icon',
                    'value' => '',
                    'settings' => array(
                        'emptyIcon' => true,
                        'type' => 'fontawesome',
                        'iconsPerPage' => 200,
                    ),
                    'description' => esc_html__( 'Select icon from library.', 'seclight' ),
                    'admin_label' => true,
                ),
                array(
                    'type' => 'textfield',
                    'heading' =>esc_html__('Link', 'seclight'),
                    'param_name' => 'icon_link',
                    'admin_label' => true,
                ),
                array(
                    'type' => 'colorpicker',
                    'heading' => esc_html__('Color', 'seclight'),
                    'param_name' => 'color',
                    'value' => '',
                ),
            ),
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Extra class name', 'seclight' ),
            'param_name' => 'el_class',
            'description' => esc_html__( 'Style particular content element differently - add a class name and refer to it in Custom CSS.', 'seclight' ),
            'group'      => esc_html__('Extra', 'seclight'),
        ),
    ));
vc_map($args);

class WPBakeryShortCode_ct_icon extends CmsShortCode
{

    protected function content($atts, $content = null)
    {
        return parent::content($atts, $content);
    }
}

?>