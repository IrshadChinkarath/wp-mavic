<?php
$args = array(
    'name' => 'Team Carousel',
    'base' => 'ct_team_carousel',
    'class'    => 'ct-icon-element',
    'description' => esc_html__( 'Team Displayed', 'seclight' ),
    'category' => esc_html__('CaseThemes Shortcodes', 'seclight'),
    'params' => array(

        /* Template */
        array(
            'type' => 'cms_template_img',
            'param_name' => 'cms_template',
            'shortcode' => 'ct_team_carousel',
            'heading' => esc_html__('Shortcode Template', 'seclight'),
            'admin_label' => true,
            'std' => 'ct_team_carousel.php',
            'group' => esc_html__('Template', 'seclight'),
        ),

        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Extra class name', 'seclight' ),
            'param_name' => 'el_class',
            'description' => esc_html__( 'Style particular content element differently - add a class name and refer to it in Custom CSS.', 'seclight' ),
            'group'            => esc_html__('Template', 'seclight')
        ),
        array(
            'type' => 'animation_style',
            'heading' => esc_html__( 'Animation Style', 'seclight' ),
            'param_name' => 'animation',
            'description' => esc_html__( 'Choose your animation style', 'seclight' ),
            'admin_label' => false,
            'weight' => 0,
            'group' => esc_html__('Template', 'seclight'),
        ),
        
        array(
            'type' => 'param_group',
            'heading' => esc_html__( 'Content', 'seclight' ),
            'param_name' => 'content_list',
            'description' => esc_html__( 'Enter values for team item', 'seclight' ),
            'value' => '',
            'group' => esc_html__('Source Settings', 'seclight'),
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_team_carousel.php',
                )
            ),
            'params' => array(
                array(
                    'type' => 'attach_image',
                    'heading' => esc_html__( 'Image', 'seclight' ),
                    'param_name' => 'image',
                    'value' => '',
                    'description' => esc_html__( 'Select image from media library.', 'seclight' ),
                    'group' => esc_html__('Source Settings', 'seclight'),
                ),
                array(
                    'type' => 'textfield',
                    'heading' =>esc_html__('Title', 'seclight'),
                    'param_name' => 'title',
                    'admin_label' => true,
                    'group' => esc_html__('Source Settings', 'seclight'),
                ),
                array(
                    'type' => 'textfield',
                    'heading' =>esc_html__('Position', 'seclight'),
                    'param_name' => 'position',
                    'admin_label' => true,
                    'group' => esc_html__('Source Settings', 'seclight'),
                ),
                array(
                    'type' => 'vc_link',
                    'class' => '',
                    'heading' => esc_html__('Item Link', 'seclight'),
                    'param_name' => 'item_link',
                    'value' => '',
                    'group' => esc_html__('Source Settings', 'seclight')
                ),
                array(
                    'type' => 'param_group',
                    'heading' => esc_html__( 'Social List', 'seclight' ),
                    'param_name' => 'social',
                    'description' => esc_html__( 'Enter values for team social', 'seclight' ),
                    'value' => '',
                    'group' => esc_html__('Source Settings', 'seclight'),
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
                            'param_name' => 'social_link',
                            'admin_label' => true,
                        ),
                    ),
                ),
                array(
                    'type' => 'colorpicker',
                    'heading' => esc_html__('Background Color From', 'seclight'),
                    'param_name' => 'bg_color_from',
                    'value' => '',
                    'edit_field_class' => 'vc_col-sm-6 vc_column',
                ),
                array(
                    'type' => 'colorpicker',
                    'heading' => esc_html__('Background Color To', 'seclight'),
                    'param_name' => 'bg_color_to',
                    'value' => '',
                    'edit_field_class' => 'vc_col-sm-6 vc_column',
                ),
            ),
        ),

        array(
            'type' => 'param_group',
            'heading' => esc_html__( 'Content', 'seclight' ),
            'param_name' => 'content_list_l2',
            'description' => esc_html__( 'Enter values for team item', 'seclight' ),
            'value' => '',
            'group' => esc_html__('Source Settings', 'seclight'),
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_team_carousel--layout2.php',
                )
            ),
            'params' => array(
                array(
                    'type' => 'attach_image',
                    'heading' => esc_html__( 'Image', 'seclight' ),
                    'param_name' => 'image',
                    'value' => '',
                    'description' => esc_html__( 'Select image from media library.', 'seclight' ),
                    'group' => esc_html__('Source Settings', 'seclight'),
                ),
                array(
                    'type' => 'textfield',
                    'heading' =>esc_html__('Title', 'seclight'),
                    'param_name' => 'title',
                    'admin_label' => true,
                    'group' => esc_html__('Source Settings', 'seclight'),
                ),
                array(
                    'type' => 'textfield',
                    'heading' =>esc_html__('Position', 'seclight'),
                    'param_name' => 'position',
                    'admin_label' => true,
                    'group' => esc_html__('Source Settings', 'seclight'),
                ),
                array(
                    'type' => 'vc_link',
                    'class' => '',
                    'heading' => esc_html__('Link Item Details', 'seclight'),
                    'param_name' => 'link_item_detail',
                    'value' => '',
                    'group' => esc_html__('Source Settings', 'seclight')
                ),
            ),
        ),

        array(
            'type' => 'param_group',
            'heading' => esc_html__( 'Content', 'seclight' ),
            'param_name' => 'content_list_l3',
            'description' => esc_html__( 'Enter values for team item', 'seclight' ),
            'value' => '',
            'group' => esc_html__('Source Settings', 'seclight'),
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_team_carousel--layout3.php',
                )
            ),
            'params' => array(
                array(
                    'type' => 'attach_image',
                    'heading' => esc_html__( 'Image', 'seclight' ),
                    'param_name' => 'image',
                    'value' => '',
                    'description' => esc_html__( 'Select image from media library.', 'seclight' ),
                    'group' => esc_html__('Source Settings', 'seclight'),
                ),
                array(
                    'type' => 'textfield',
                    'heading' =>esc_html__('Title', 'seclight'),
                    'param_name' => 'title',
                    'admin_label' => true,
                    'group' => esc_html__('Source Settings', 'seclight'),
                ),
                array(
                    'type' => 'textfield',
                    'heading' =>esc_html__('Position', 'seclight'),
                    'param_name' => 'position',
                    'admin_label' => true,
                    'group' => esc_html__('Source Settings', 'seclight'),
                ),
                array(
                    'type' => 'param_group',
                    'heading' => esc_html__( 'Social', 'seclight' ),
                    'param_name' => 'social',
                    'description' => esc_html__( 'Enter values for team item', 'seclight' ),
                    'value' => '',
                    'group' => esc_html__('Source Settings', 'seclight'),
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
                            'param_name' => 'social_link',
                            'admin_label' => true,
                        ),
                    ),
                ),
            ),
        ),

        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Image size', 'seclight' ),
            'param_name' => 'img_size',
            'value' => '',
            'description' => esc_html__( 'Enter image size (Example: "thumbnail", "medium", "large", "full" or other sizes defined by theme). Alternatively enter size in pixels (Example: 200x100 (Width x Height).', 'seclight' ),
            'group'      => esc_html__('Source Settings', 'seclight'),
            'dependency' => array(
                'element'=>'cms_template',
                'value'=>array(
                    'ct_team_carousel.php',
                )
            ),
        ),


    ));

$args = seclight_add_vc_extra_param($args);
vc_map($args);

class WPBakeryShortCode_ct_team_carousel extends CmsShortCode
{

    protected function content($atts, $content = null)
    {
        return parent::content($atts, $content);
    }
}

?>