<?php
vc_map(array(
    'name' => 'Call To Action',
    'base' => 'ct_cta',
    'class'    => 'ct-icon-element',
    'description' => esc_html__( 'Call to action Displayed', 'seclight' ),
    'category' => esc_html__('CaseThemes Shortcodes', 'seclight'),
    'params' => array(

        array(
            'type' => 'textarea',
            'heading' => esc_html__('Element Title', 'seclight'),
            'param_name' => 'title',
            'description' => 'Enter title.',
            'admin_label' => true,
        ),

        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Button Text', 'seclight' ),
            'param_name' => 'button_text',
            'value' => '',
            'admin_label' => true,
        ),
        array(
            'type' => 'vc_link',
            'class' => '',
            'heading' => esc_html__('Button Link', 'seclight'),
            'param_name' => 'button_link',
            'value' => '',
        ),
        array(
            'type' => 'css_editor',
            'heading' => esc_html__( 'Css', 'seclight' ),
            'param_name' => 'css',
            'group' => esc_html__( 'Design options', 'seclight' ),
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
));

class WPBakeryShortCode_ct_cta extends CmsShortCode
{

    protected function content($atts, $content = null)
    {
        return parent::content($atts, $content);
    }
}

?>