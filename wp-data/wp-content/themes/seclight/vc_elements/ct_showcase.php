<?php
vc_map(array(
    'name' => 'Showcase',
    'base' => 'ct_showcase',
    'class'    => 'ct-icon-element',
    'description' => esc_html__( 'Showcase Displayed', 'seclight' ),
    'category' => esc_html__('CaseThemes Shortcodes', 'seclight'),
    'params' => array(

        array(
            'type' => 'textfield',
            'heading' => esc_html__('Title', 'seclight'),
            'param_name' => 'title',
            'description' => 'Enter title.',
            'admin_label' => true,
        ),
        array(
            'type' => 'vc_link',
            'class' => '',
            'heading' => esc_html__('Link', 'seclight'),
            'param_name' => 'title_link',
            'value' => '',
        ),

        array(
            'type' => 'attach_image',
            'heading' => esc_html__( 'Image', 'seclight' ),
            'param_name' => 'banner_image',
            'value' => '',
            'description' => esc_html__( 'Select icon image from media library.', 'seclight' ),
        ),
    )
));

class WPBakeryShortCode_ct_showcase extends CmsShortCode
{

    protected function content($atts, $content = null)
    {
        return parent::content($atts, $content);
    }
}

?>