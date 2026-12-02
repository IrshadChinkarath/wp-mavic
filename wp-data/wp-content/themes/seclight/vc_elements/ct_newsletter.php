<?php
/**
 * Newsletter form for VC
 * Require Newsletter plugin to be installed
 */

if(class_exists('Newsletter')) {
    $forms = array_filter( (array) get_option( 'newsletter_forms', array() ) );

    $forms_list = array(
        esc_html__( 'Default Form', 'seclight' ) => 'default'
    );

    if ( $forms )
    {
        $index = 1;
        foreach ( $forms as $key => $form )
        {
            $forms_list[ sprintf( esc_html__( 'Form %s', 'seclight' ), $index ) ] = $key;
            $index ++;
        }
    }

    vc_map(array(
        "name" => 'Newsletter',
        "base" => "ct_newsletter",
        'class'    => 'ct-icon-element',
        'description' => esc_html__( 'Newsletter Form', 'seclight' ),
        "category" => esc_html__('CaseThemes Shortcodes', 'seclight'),
        "params" => array(
            array(
                'type'        => 'dropdown',
                'heading'     => esc_html__( 'Newsletter Form', 'seclight' ),
                'description' => esc_html__( 'Pick default or custom forms from Newsletter Plugin.', 'seclight' ),
                'value'       => $forms_list,
                'admin_label' => true,
                'param_name'  => 'form'
            ),
            array(
                'type' => 'textfield',
                'heading' => esc_html__( 'Email Label', 'seclight' ),
                'param_name' => 'email_label',
            ),
            array(
                'type' => 'dropdown',
                'heading' => esc_html__('Layout', 'seclight'),
                'param_name' => 'layout',
                'value' => array(
                    'Layout 1' => 'layout1',
                    'Layout 2' => 'layout2',
                ),
            ),
            array(
                'type' => 'textfield',
                'heading' => esc_html__( 'Title', 'seclight' ),
                'param_name' => 'fr_title',
                'dependency' => array(
                    'element'=>'layout',
                    'value'=>array(
                        'layout2',
                    )
                ),
            ),
            array(
                'type' => 'textfield',
                'heading' => esc_html__( 'Sub Title', 'seclight' ),
                'param_name' => 'fr_sub_title',
                'dependency' => array(
                    'element'=>'layout',
                    'value'=>array(
                        'layout2',
                    )
                ),
            ),
            array(
                'type' => 'colorpicker',
                'heading' => esc_html__('Input Color', 'seclight'),
                'param_name' => 'input_color',
                'value' => '',
            ),
            array(
                'type' => 'colorpicker',
                'heading' => esc_html__('Input Background Color', 'seclight'),
                'param_name' => 'input_bg_color',
                'value' => '',
            ),
            array(
                'type' => 'colorpicker',
                'heading' => esc_html__('Button Background Color', 'seclight'),
                'param_name' => 'button_bg_color',
                'value' => '',
            ),
            array(
                "type" => "textfield",
                "heading" => esc_html__( "Extra class name", 'seclight' ),
                "param_name" => "el_class",
                "description" => esc_html__( "Style particular content element differently - add a class name and refer to it in Custom CSS.", 'seclight' ),
                'group' => esc_html__('Extra', 'seclight'),
            ),
        )
    ));

    class WPBakeryShortCode_ct_newsletter extends CmsShortCode
    {

        protected function content($atts, $content = null)
        {
            return parent::content($atts, $content);
        }
    }
} ?>