<?php
    if(class_exists('WPCF7')) {
        $cf7 = get_posts( 'post_type="wpcf7_contact_form"&numberposts=-1' );

        $contact_forms = array();
        if ( $cf7 ) {
            foreach ( $cf7 as $cform ) {
                $contact_forms[ $cform->post_title ] = $cform->ID;
            }
        } else {
            $contact_forms[ esc_html__( 'No contact forms found', 'seclight' ) ] = 0;
        }

        vc_map(array(
            'name' => 'Contact Form',
            'base' => 'ct_contact_form',
            'class'    => 'ct-icon-element',
            'description' => esc_html__( 'Contact Form 7', 'seclight' ),
            'category' => esc_html__('CaseThemes Shortcodes', 'seclight'),
            'params' => array(

                array(
                    'type' => 'dropdown',
                    'heading' => esc_html__('Layout', 'seclight'),
                    'param_name' => 'layout',
                    'value' => array(
                        'Layout 1 (Default)' => 'layout1',
                        'Layout 2 (Light)' => 'layout2',
                        'Layout 3 (Light)' => 'layout3',
                        'Layout 4 (Seo)' => 'layout4',
                        'Layout 5 (Seo)' => 'layout5',
                    ),
                ),

                array(
                    'type' => 'colorpicker',
                    'heading' => esc_html__('Box Background Color', 'seclight'),
                    'param_name' => 'bg_box_color',
                    'value' => '',
                    'dependency' => array(
                        'element'=>'layout',
                        'value'=>array(
                            'layout3',
                        )
                    ),
                ),

                array(
                    'type' => 'colorpicker',
                    'heading' => esc_html__('Fields Background Color', 'seclight'),
                    'param_name' => 'field_bg_color',
                    'value' => '',
                    'dependency' => array(
                        'element'=>'layout',
                        'value'=>array(
                            'layout3',
                        )
                    ),
                ),

                array(
                    'type' => 'textfield',
                    'heading' => esc_html__( 'Title', 'seclight' ),
                    'param_name' => 'title',
                    'dependency' => array(
                        'element'=>'layout',
                        'value'=>array(
                            'layout4',
                            'layout5',
                        )
                    ),
                ),
                array(
                    'type' => 'textarea',
                    'heading' => esc_html__('Description', 'seclight'),
                    'param_name' => 'description',
                    'dependency' => array(
                        'element'=>'layout',
                        'value'=>array(
                            'layout5',
                        )
                    ),
                ),

                array(
                    'type' => 'dropdown',
                    'heading' => esc_html__( 'Select Contact Form', 'seclight' ),
                    'param_name' => 'id',
                    'value' => $contact_forms,
                    'save_always' => true,
                    'admin_label' => true,
                    'description' => esc_html__( 'Choose previously created contact form from the drop down list.', 'seclight' ),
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

        class WPBakeryShortCode_ct_contact_form extends CmsShortCode
        {

            protected function content($atts, $content = null)
            {
                return parent::content($atts, $content);
            }
        }
    }
?>