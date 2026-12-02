<?php
$args = array(
    'name' => 'Portfolio Carousel',
    'base' => 'ct_portfolio_carousel',
    'class'    => 'ct-icon-element',
    'description' => esc_html__( 'Portfolio Carousel Displayed', 'seclight' ),
    'category' => esc_html__('CaseThemes Shortcodes', 'seclight'),
    'params' => array(

        /* Template */
        array(
            'type' => 'cms_template_img',
            'param_name' => 'cms_template',
            'shortcode' => 'ct_portfolio_carousel',
            'heading' => esc_html__('Shortcode Template', 'seclight'),
            'admin_label' => true,
            'group' => esc_html__('Template', 'seclight'),
            'std' => 'ct_portfolio_carousel.php'
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Extra class name', 'seclight' ),
            'param_name' => 'el_class',
            'description' => esc_html__( 'Style particular content element differently - add a class name and refer to it in Custom CSS.', 'seclight' ),
            'group'            => esc_html__('Template', 'seclight')
        ),
        array(
            'type' => 'param_group',
            'heading' => esc_html__( 'Content', 'seclight' ),
            'param_name' => 'content_list',
            'description' => esc_html__( 'Enter values for team item', 'seclight' ),
            'value' => '',
            'group' => esc_html__('Source Settings', 'seclight'),
            'params' => array(
                array(
                    'type' => 'textfield',
                    'heading' =>esc_html__('Title', 'seclight'),
                    'param_name' => 'title',
                    'admin_label' => true,
                    'group' => esc_html__('Source Settings', 'seclight'),
                ),
                array(
                    'type' => 'textfield',
                    'heading' =>esc_html__('Sub Title', 'seclight'),
                    'param_name' => 'subtitle',
                    'group' => esc_html__('Source Settings', 'seclight'),
                ),
                array(
                    'type' => 'vc_link',
                    'class' => '',
                    'heading' => esc_html__('Link', 'seclight'),
                    'param_name' => 'item_link',
                    'value' => '',
                    'group' => esc_html__('Source Settings', 'seclight')
                ),
                array(
                    'type' => 'attach_image',
                    'heading' => esc_html__( 'Image', 'seclight' ),
                    'param_name' => 'image',
                    'value' => '',
                    'description' => esc_html__( 'Select image from media library.', 'seclight' ),
                    'group' => esc_html__('Source Settings', 'seclight'),
                ),
            ),
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Image size', 'seclight' ),
            'param_name' => 'img_size',
            'value' => '',
            'description' => esc_html__( "Enter image size (Example: 'thumbnail', 'medium', 'large', 'full' or other sizes defined by theme). Alternatively enter size in pixels (Example: 200x100 (Width x Height).", 'seclight' ),
            'group'      => esc_html__('Source Settings', 'seclight')
        ),
    ));

$args = seclight_add_vc_extra_param($args);
vc_map($args);

class WPBakeryShortCode_ct_portfolio_carousel extends CmsShortCode
{

    protected function content($atts, $content = null)
    {
        $html_id = cmsHtmlID('ct-carousel-portfolio');
        $atts['html_id'] = $html_id;
        return parent::content($atts, $content);
    }
}

?>