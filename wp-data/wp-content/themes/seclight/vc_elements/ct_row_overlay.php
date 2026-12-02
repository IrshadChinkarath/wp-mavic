<?php
vc_map(array(
    'name' => 'Row Overlay',
    'base' => 'ct_row_overlay',
    'class'    => 'ct-icon-element',
    'description' => esc_html__( 'Overlay Color Displayed', 'seclight' ),
    'category' => esc_html__('CaseThemes Shortcodes', 'seclight'),
    'params' => array(
        
        array(    
            'type' => 'dropdown',
            'heading' => esc_html__('Type', 'seclight'),
            'param_name' => 'color',
            'value' => array(  
                'Regular' => 'regular',         
                'Gradient' => 'gradient',         
            ),
        ),
        array(    
            'type' => 'dropdown',
            'heading' => esc_html__('Flip', 'seclight'),
            'param_name' => 'flip',
            'value' => array(  
                'Horizontal' => 'horizontal',         
                'Vertical' => 'vertical',         
            ),
            'dependency' => array(
                'element'=>'color',
                'value'=>array(
                    'gradient',
                )
            ),
        ),
        array(
            'type' => 'colorpicker',
            'heading' => esc_html__('Color', 'seclight'),
            'param_name' => 'regular_color',
            'value' => '',
            'dependency' => array(
                'element'=>'color',
                'value'=>array(
                    'regular',
                )
            ),
        ),
        array(
            'type' => 'colorpicker',
            'heading' => esc_html__('Color 1', 'seclight'),
            'param_name' => 'gradient_color1',
            'value' => '',
            'edit_field_class' => 'vc_col-sm-6 vc_column',
            'dependency' => array(
                'element'=>'color',
                'value'=>array(
                    'gradient',
                )
            ),
            'description' => 'Default color gradient in theme option.',
        ),
        array(
            'type' => 'colorpicker',
            'heading' => esc_html__('Color 2', 'seclight'),
            'param_name' => 'gradient_color2',
            'value' => '',
            'edit_field_class' => 'vc_col-sm-6 vc_column',
            'dependency' => array(
                'element'=>'color',
                'value'=>array(
                    'gradient',
                )
            ),
            'description' => 'Default color gradient in theme option.',
        ),
        array(    
            'type' => 'dropdown',
            'heading' => esc_html__('Position', 'seclight'),
            'param_name' => 'position',
            'value' => array(  
                'in Row' => 'in-row',         
                'in Column' => 'in-column',         
            ),
        ),
        array(
            'type' => 'textfield',
            'heading' => esc_html__('Max Width', 'seclight'),
            'param_name' => 'm_width',
            'description' => 'Enter: ..px, ..%, ..em',
            'dependency' => array(
                'element'=>'position',
                'value'=>array(
                    'in-row',
                )
            ),
        ),
        array(
            'type' => 'attach_image',
            'heading' => esc_html__( 'Background Image', 'seclight' ),
            'param_name' => 'bg_image',
            'value' => '',
            'description' => esc_html__( 'Select background image from media library.', 'seclight' ),
            'dependency' => array(
                'element'=>'position',
                'value'=>array(
                    'in-row',
                )
            ),
        ),
        /* Extra */
        array(
            'type' => 'textfield',
            'heading' => esc_html__( 'Extra class name', 'seclight' ),
            'param_name' => 'el_class',
            'description' => esc_html__( 'Style particular content element differently - add a class name and refer to it in Custom CSS.', 'seclight' ),
            'group'            => esc_html__('Extra', 'seclight')
        ),
        
    )
));

class WPBakeryShortCode_ct_row_overlay extends CmsShortCode
{

    protected function content($atts, $content = null)
    {
        return parent::content($atts, $content);
    }
}

?>