<?php
$args = array(
    'name' => 'Testimonial Carousel',
    'base' => 'ct_testimonial_carousel',
    'class'    => 'ct-icon-element',
    'description' => esc_html__( 'Testimonial Carousel Displayed', 'seclight' ),
    'category' => esc_html__('CaseThemes Shortcodes', 'seclight'),
    'params' => array(

        /* Template */
        array(
            'type' => 'cms_template_img',
            'param_name' => 'cms_template',
            'shortcode' => 'ct_testimonial_carousel',
            'heading' => esc_html__('Shortcode Template', 'seclight'),
            'admin_label' => true,
            'group' => esc_html__('Template', 'seclight'),
            'std' => 'ct_testimonial_carousel.php'
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Extra class name', 'seclight' ),
            'param_name' => 'el_class',
            'description' => esc_html__( 'Style particular content element differently - add a class name and refer to it in Custom CSS.', 'seclight' ),
            'group'            => esc_html__('Template', 'seclight')
        ),
        /* Layout 1 */
        array(
            'type' => 'param_group',
            'heading' => esc_html__( 'Testimonial Item', 'seclight' ),
            'value' => '',
            'param_name' => 'testimonial_item',
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_testimonial_carousel.php',
                )
            ),
            'params' => array(
                array(
                    'type' => 'textfield',
                    'heading' =>esc_html__('Title', 'seclight'),
                    'param_name' => 'title',
                    'admin_label' => true,
                ),
                array(
                    'type' => 'textfield',
                    'heading' =>esc_html__('Position', 'seclight'),
                    'param_name' => 'position',
                    'admin_label' => true,
                ),
                array(
                    'type' => 'textarea',
                    'heading' => esc_html__('Content', 'seclight'),
                    'param_name' => 'content',
                ),
                array(
                    'type' => 'attach_image',
                    'heading' => esc_html__( 'Image', 'seclight' ),
                    'param_name' => 'image',
                    'value' => '',
                    'description' => esc_html__( 'Select image from media library. Default size: 370x440', 'seclight' ),
                ),
                array(
                    'type' => 'textfield',
                    'heading' =>esc_html__('Read More Text', 'seclight'),
                    'param_name' => 'read_more_text',
                ),
                array(
                    'type' => 'vc_link',
                    'heading' =>esc_html__('Read More Link', 'seclight'),
                    'param_name' => 'read_more_link',
                ),
            ),
        ),

        /* Layout 2 */
        array(
            'type' => 'param_group',
            'heading' => esc_html__( 'Testimonial Item', 'seclight' ),
            'value' => '',
            'param_name' => 'testimonial_item_l2',
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_testimonial_carousel--layout2.php',
                )
            ),
            'params' => array(
                array(
                    'type' => 'textfield',
                    'heading' =>esc_html__('Title', 'seclight'),
                    'param_name' => 'title',
                    'admin_label' => true,
                ),
                array(
                    'type' => 'textarea',
                    'heading' => esc_html__('Content', 'seclight'),
                    'param_name' => 'content',
                ),
                array(
                    'type' => 'attach_image',
                    'heading' => esc_html__( 'Image', 'seclight' ),
                    'param_name' => 'image',
                    'value' => '',
                    'description' => esc_html__( 'Select image from media library. Default size: 370x440', 'seclight' ),
                ),
                array(
                    'type' => 'dropdown',
                    'heading' => esc_html__('Rating', 'seclight'),
                    'param_name' => 'rating',
                    'value' => array(
                        '5 Star' => 'star5',
                        '4 Star' => 'star4',
                        '3 Star' => 'star3',
                        '2 Star' => 'star2',
                        '1 Star' => 'star1',
                    ),
                ),
            ),
        ),

        /* Layout 3 */
        array(
            'type' => 'param_group',
            'heading' => esc_html__( 'Testimonial Item', 'seclight' ),
            'value' => '',
            'param_name' => 'testimonial_item_l3',
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_testimonial_carousel--layout3.php',
                )
            ),
            'params' => array(
                array(
                    'type' => 'textfield',
                    'heading' =>esc_html__('Title', 'seclight'),
                    'param_name' => 'title',
                    'admin_label' => true,
                ),
                array(
                    'type' => 'textfield',
                    'heading' => esc_html__('Position', 'seclight'),
                    'param_name' => 'position',
                ),
                array(
                    'type' => 'textarea',
                    'heading' => esc_html__('Content', 'seclight'),
                    'param_name' => 'content',
                ),
                array(
                    'type' => 'attach_image',
                    'heading' => esc_html__( 'Image', 'seclight' ),
                    'param_name' => 'image',
                    'value' => '',
                    'description' => esc_html__( 'Select image from media library. Default size: 370x440', 'seclight' ),
                ),
                array(
                    'type' => 'dropdown',
                    'heading' => esc_html__('Rating', 'seclight'),
                    'param_name' => 'rating',
                    'value' => array(
                        '5 Star' => 'star5',
                        '4 Star' => 'star4',
                        '3 Star' => 'star3',
                        '2 Star' => 'star2',
                        '1 Star' => 'star1',
                    ),
                ),
            ),
        ),

    ));

$args = seclight_add_vc_extra_param($args);
vc_map($args);

class WPBakeryShortCode_ct_testimonial_carousel extends CmsShortCode
{

    protected function content($atts, $content = null)
    {
        return parent::content($atts, $content);
    }
}

?>