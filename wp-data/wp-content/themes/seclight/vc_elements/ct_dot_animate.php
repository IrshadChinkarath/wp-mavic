<?php
vc_map(array(
    'name' => 'Dot Animated',
    'base' => 'ct_dot_animate',
    'class'    => 'ct-icon-element',
    'description' => esc_html__( 'Dot animated background for Row.', 'seclight' ),
    'category' => esc_html__('CaseThemes Shortcodes', 'seclight'),
    'params' => array(

        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Extra class name', 'seclight' ),
            'param_name' => 'el_class',
            'description' => esc_html__( 'Style particular content element differently - add a class name and refer to it in Custom CSS.', 'seclight' ),
            'group'            => esc_html__('Extra', 'seclight')
        ),

    )
));

class WPBakeryShortCode_ct_dot_animate extends CmsShortCode
{

    protected function content($atts, $content = null)
    {
        return parent::content($atts, $content);
    }
}

?>