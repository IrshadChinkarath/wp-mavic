<?php
if ( ! class_exists( 'ReduxFrameworkInstances' ) ) {
    return;
}
class seclight_css_generator
{
    /**
     * scssc class instance
     *
     * @access protected
     * @var scssc
     */
    protected $scssc = null;

    /**
     * ReduxFramework class instance
     *
     * @access protected
     * @var ReduxFramework
     */
    protected $redux = null;

    /**
     * Debug mode is turn on or not
     *
     * @access protected
     * @var boolean
     */
    protected $dev_mode = true;

    /**
     * opt_name of ReduxFramework
     *
     * @access protected
     * @var string
     */
    protected $opt_name = '';


    /**
     * Constructor
     */
    function __construct() {
        $this->opt_name = seclight_get_opt_name();

        if ( empty( $this->opt_name ) ) {
            return;
        }
        $this->dev_mode = seclight_get_opt( 'dev_mode', '0' ) === '1' ? true : false;
        add_filter( 'cms_scssc_on', '__return_true' );
        add_action( 'init', array( $this, 'init' ) );
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue' ), 20 );
    }

    /**
     * init hook - 10
     */
    function init() {
        if ( ! class_exists( 'scssc' ) ) {
            return;
        }

        $this->redux = ReduxFrameworkInstances::get_instance( $this->opt_name );

        if ( empty( $this->redux ) || ! $this->redux instanceof ReduxFramework ) {
            return;
        }
        add_action( 'wp', array( $this, 'generate_with_dev_mode' ) );
        add_action( "redux/options/{$this->opt_name}/saved", function () {
            $this->generate_file();
        } );
    }

    function generate_with_dev_mode() {
        if ( $this->dev_mode === true ) {
            $this->generate_file();
        }
    }

    /**
     * Generate options and css files
     */
    function generate_file() {
        $scss_dir = get_template_directory() . '/assets/scss/';
        $css_dir  = get_template_directory() . '/assets/css/';

        $this->scssc = new scssc();
        $this->scssc->setImportPaths( $scss_dir );

        $_options = $scss_dir . 'variables.scss';

        $this->redux->filesystem->execute( 'put_contents', $_options, array(
            'content' => preg_replace( "/(?<=[^\r]|^)\n/", "\r\n", $this->options_output() )
        ) );
        $css_file = $css_dir . 'theme.css';

        $this->scssc->setFormatter( 'scss_formatter' );
        $this->redux->filesystem->execute( 'put_contents', $css_file, array(
            'content' => preg_replace( "/(?<=[^\r]|^)\n/", "\r\n", $this->scssc->compile( '@import "theme.scss"' ) )
        ) );
    }

    /**
     * Output options to _variables.scss
     *
     * @access protected
     * @return string
     */
    protected function options_output()
    {
        ob_start();

        $primary_color = seclight_get_opt( 'primary_color', '#e73d8e' );
        if ( !seclight_is_valid_color( $primary_color ) )
        {
            $primary_color = '#e73d8e';
        }
        printf( '$primary_color: %s;', esc_attr( $primary_color ) );

        $secondary_color = seclight_get_opt( 'secondary_color', '#0538af' );
        if ( !seclight_is_valid_color( $secondary_color ) )
        {
            $secondary_color = '#0538af';
        }
        printf( '$secondary_color: %s;', esc_attr( $secondary_color ) );

        $third_color = seclight_get_opt( 'third_color', '#00a0e8' );
        if ( !seclight_is_valid_color( $third_color ) )
        {
            $third_color = '#00a0e8';
        }
        printf( '$third_color: %s;', esc_attr( $third_color ) );

        $link_color = seclight_get_opt( 'link_color', '#e73d8e' );
        if ( !empty($link_color['regular']) && isset($link_color['regular']) )
        {
            printf( '$link_color: %s;', esc_attr( $link_color['regular'] ) );
        } else {
            echo '$link_color: #e73d8e;';
        }

        $link_color_hover = seclight_get_opt( 'link_color', '#5b5cfb' );
        if ( !empty($link_color['hover']) && isset($link_color['hover']) )
        {
            printf( '$link_color_hover: %s;', esc_attr( $link_color['hover'] ) );
        } else {
            echo '$link_color_hover: #5b5cfb;';
        }

        $link_color_active = seclight_get_opt( 'link_color', '#5b5cfb' );
        if ( !empty($link_color['active']) && isset($link_color['active']) )
        {
            printf( '$link_color_active: %s;', esc_attr( $link_color['active'] ) );
        } else {
            echo '$link_color_active: #5b5cfb;';
        }

        /* Gradient Color 1 */
        $gradient_color = seclight_get_opt( 'gradient_color' );
        if ( !empty($gradient_color['from']) && isset($gradient_color['from']) )
        {
            printf( '$gradient_color_from: %s;', esc_attr( $gradient_color['from'] ) );
        } else {
            echo '$gradient_color_from: '.$primary_color.';';
        }
        if ( !empty($gradient_color['to']) && isset($gradient_color['to']) )
        {
            printf( '$gradient_color_to: %s;', esc_attr( $gradient_color['to'] ) );
        } else {
            echo '$gradient_color_to: '.$primary_color.';';
        }

        /* Gradient Color 2 */
        $gradient_color2 = seclight_get_opt( 'gradient_color2' );
        if ( !empty($gradient_color2['from']) && isset($gradient_color2['from']) )
        {
            printf( '$gradient_color_from2: %s;', esc_attr( $gradient_color2['from'] ) );
        } else {
            echo '$gradient_color_from2: '.$primary_color.';';
        }
        if ( !empty($gradient_color2['to']) && isset($gradient_color2['to']) )
        {
            printf( '$gradient_color_to2: %s;', esc_attr( $gradient_color2['to'] ) );
        } else {
            echo '$gradient_color_to2: '.$primary_color.';';
        }

        /* Gradient Color 3 */
        $gradient_color3 = seclight_get_opt( 'gradient_color3' );
        if ( !empty($gradient_color3['from']) && isset($gradient_color3['from']) )
        {
            printf( '$gradient_color_from3: %s;', esc_attr( $gradient_color3['from'] ) );
        } else {
            echo '$gradient_color_from3: '.$primary_color.';';
        }
        if ( !empty($gradient_color3['to']) && isset($gradient_color3['to']) )
        {
            printf( '$gradient_color_to3: %s;', esc_attr( $gradient_color3['to'] ) );
        } else {
            echo '$gradient_color_to3: '.$primary_color.';';
        }

        /* Gradient Color 4 */
        $gradient_color4 = seclight_get_opt( 'gradient_color4' );
        if ( !empty($gradient_color4['from']) && isset($gradient_color4['from']) )
        {
            printf( '$gradient_color_from4: %s;', esc_attr( $gradient_color4['from'] ) );
        } else {
            echo '$gradient_color_from4: '.$primary_color.';';
        }
        if ( !empty($gradient_color4['to']) && isset($gradient_color4['to']) )
        {
            printf( '$gradient_color_to4: %s;', esc_attr( $gradient_color4['to'] ) );
        } else {
            echo '$gradient_color_to4: '.$primary_color.';';
        }

        /* Gradient Color 5 */
        $gradient_color5 = seclight_get_opt( 'gradient_color5' );
        if ( !empty($gradient_color5['from']) && isset($gradient_color5['from']) )
        {
            printf( '$gradient_color_from5: %s;', esc_attr( $gradient_color5['from'] ) );
        } else {
            echo '$gradient_color_from5: '.$primary_color.';';
        }
        if ( !empty($gradient_color5['to']) && isset($gradient_color5['to']) )
        {
            printf( '$gradient_color_to5: %s;', esc_attr( $gradient_color5['to'] ) );
        } else {
            echo '$gradient_color_to5: '.$primary_color.';';
        }

        /* Gradient Color 6 */
        $gradient_color6 = seclight_get_opt( 'gradient_color6' );
        if ( !empty($gradient_color6['from']) && isset($gradient_color6['from']) )
        {
            printf( '$gradient_color_from6: %s;', esc_attr( $gradient_color6['from'] ) );
        } else {
            echo '$gradient_color_from6: '.$primary_color.';';
        }
        if ( !empty($gradient_color6['to']) && isset($gradient_color6['to']) )
        {
            printf( '$gradient_color_to6: %s;', esc_attr( $gradient_color6['to'] ) );
        } else {
            echo '$gradient_color_to6: '.$primary_color.';';
        }

        /* Gradient Color 7 */
        $gradient_color7 = seclight_get_opt( 'gradient_color7' );
        if ( !empty($gradient_color7['from']) && isset($gradient_color7['from']) )
        {
            printf( '$gradient_color_from7: %s;', esc_attr( $gradient_color7['from'] ) );
        } else {
            echo '$gradient_color_from7: '.$primary_color.';';
        }
        if ( !empty($gradient_color7['to']) && isset($gradient_color7['to']) )
        {
            printf( '$gradient_color_to7: %s;', esc_attr( $gradient_color7['to'] ) );
        } else {
            echo '$gradient_color_to7: '.$primary_color.';';
        }

        /* Gradient Color 8 */
        $gradient_color8 = seclight_get_opt( 'gradient_color8' );
        if ( !empty($gradient_color8['from']) && isset($gradient_color8['from']) )
        {
            printf( '$gradient_color_from8: %s;', esc_attr( $gradient_color8['from'] ) );
        } else {
            echo '$gradient_color_from8: '.$primary_color.';';
        }
        if ( !empty($gradient_color8['to']) && isset($gradient_color8['to']) )
        {
            printf( '$gradient_color_to8: %s;', esc_attr( $gradient_color8['to'] ) );
        } else {
            echo '$gradient_color_to8: '.$primary_color.';';
        }

        /* Gradient Color 9 */
        $gradient_color9 = seclight_get_opt( 'gradient_color9' );
        if ( !empty($gradient_color9['from']) && isset($gradient_color9['from']) )
        {
            printf( '$gradient_color_from9: %s;', esc_attr( $gradient_color9['from'] ) );
        } else {
            echo '$gradient_color_from9: '.$primary_color.';';
        }
        if ( !empty($gradient_color9['to']) && isset($gradient_color9['to']) )
        {
            printf( '$gradient_color_to9: %s;', esc_attr( $gradient_color9['to'] ) );
        } else {
            echo '$gradient_color_to9: '.$primary_color.';';
        }

        /* Gradient Color 10 */
        $gradient_color10 = seclight_get_opt( 'gradient_color10' );
        if ( !empty($gradient_color10['from']) && isset($gradient_color10['from']) )
        {
            printf( '$gradient_color_from10: %s;', esc_attr( $gradient_color10['from'] ) );
        } else {
            echo '$gradient_color_from10: '.$primary_color.';';
        }
        if ( !empty($gradient_color10['to']) && isset($gradient_color10['to']) )
        {
            printf( '$gradient_color_to10: %s;', esc_attr( $gradient_color10['to'] ) );
        } else {
            echo '$gradient_color_to10: '.$primary_color.';';
        }

        /* Gradient Color 11 */
        $gradient_color11 = seclight_get_opt( 'gradient_color11' );
        if ( !empty($gradient_color11['from']) && isset($gradient_color11['from']) )
        {
            printf( '$gradient_color_from11: %s;', esc_attr( $gradient_color11['from'] ) );
        } else {
            echo '$gradient_color_from11: '.$primary_color.';';
        }
        if ( !empty($gradient_color11['to']) && isset($gradient_color11['to']) )
        {
            printf( '$gradient_color_to11: %s;', esc_attr( $gradient_color11['to'] ) );
        } else {
            echo '$gradient_color_to11: '.$primary_color.';';
        }

        /* Gradient Color 12 */
        $gradient_color12 = seclight_get_opt( 'gradient_color12' );
        if ( !empty($gradient_color12['from']) && isset($gradient_color12['from']) )
        {
            printf( '$gradient_color_from12: %s;', esc_attr( $gradient_color12['from'] ) );
        } else {
            echo '$gradient_color_from12: '.$primary_color.';';
        }
        if ( !empty($gradient_color12['to']) && isset($gradient_color12['to']) )
        {
            printf( '$gradient_color_to12: %s;', esc_attr( $gradient_color12['to'] ) );
        } else {
            echo '$gradient_color_to12: '.$primary_color.';';
        }

        /* Font */
        $body_default_font = seclight_get_opt( 'body_default_font', 'Poppins' );
        if (isset($body_default_font)) {
            echo '
                $body_default_font: '.esc_attr( $body_default_font ).';
            ';
        }

        $heading_default_font = seclight_get_opt( 'heading_default_font', 'Poppins' );
        if (isset($heading_default_font)) {
            echo '
                $heading_default_font: '.esc_attr( $heading_default_font ).';
            ';
        }

        return ob_get_clean();
    }

    /**
     * Hooked wp_enqueue_scripts - 20
     * Make sure that the handle is enqueued from earlier wp_enqueue_scripts hook.
     */
    function enqueue()
    {
        $css = $this->inline_css();
        if ( ! empty( $css ) ) {
            wp_add_inline_style( 'seclight-theme', $this->dev_mode ? $css : seclight_css_minifier( $css ) );
        }
    }

    /**
     * Generate inline css based on theme options
     */
    protected function inline_css()
    {
        ob_start();

        /* Logo */
        $logo_maxh = seclight_get_opt( 'logo_maxh' );

        if(!empty($logo_maxh['height'])) {
            echo '#header-wrap .header-branding a img {
                max-height: '.esc_attr( $logo_maxh['height'] ).';
            }';
        }

        /* Menu */
        $menu_text_transform = seclight_get_opt( 'menu_text_transform' );
        if ( !empty( $menu_text_transform ) ) {
            printf( '.primary-menu > li > a { text-transform: %s !important; }', esc_attr($menu_text_transform) );
        }
        $menu_font_size = seclight_get_opt( 'menu_font_size' );
        if ( !empty( $menu_font_size ) ) {
            printf( '.primary-menu > li > a { font-size: %s'.'px !important; }', esc_attr($menu_font_size) );
        }
        $menu_letter_spacing = seclight_get_opt( 'menu_letter_spacing' );
        if ( !empty( $menu_letter_spacing ) ) {
            printf( '.primary-menu > li > a { letter-spacing: %s'.'px !important; }', esc_attr($menu_letter_spacing) );
        }
        
        $main_menu_color = seclight_get_opt( 'main_menu_color' );
        if ( !empty( $main_menu_color['regular'] ) ) {
            echo '@media screen and (min-width: 992px) {';
                printf( '.header-main:not(.h-fixed) .primary-menu > li > a, #header-wrap .header-main:not(.h-fixed) .site-header-social a { color: %s !important; }', esc_attr($main_menu_color['regular']) );
                printf( '.header-main:not(.h-fixed) .primary-menu > li > a .line-menu { background-color: %s !important; }', esc_attr($main_menu_color['regular']) );
            echo '}';
        }
        if ( !empty( $main_menu_color['hover'] ) ) {
            echo '@media screen and (min-width: 992px) {';
                printf( '.header-main:not(.h-fixed) .primary-menu > li > a:hover, #header-wrap .header-main:not(.h-fixed) .site-header-social a:hover { color: %s !important; }', esc_attr($main_menu_color['hover']) );
                printf( '.header-main:not(.h-fixed) .primary-menu > li > a:hover .line-menu { background-color: %s !important; }', esc_attr($main_menu_color['hover']) );
            echo '}';
        }
        if ( !empty( $main_menu_color['active'] ) ) {
            echo '@media screen and (min-width: 992px) {';
                printf( '.header-main:not(.h-fixed) .primary-menu > li > a.current, .header-main:not(.h-fixed) .primary-menu > li.current_page_item > a, .header-main:not(.h-fixed) .primary-menu > li.current-menu-item > a, .header-main:not(.h-fixed) .primary-menu > li.current_page_ancestor > a, .header-main:not(.h-fixed) .primary-menu > li.current-menu-ancestor > a { color: %s !important; }', esc_attr($main_menu_color['active']) );
            echo '}';
        }
        $main_menu_color_sticky = seclight_get_opt( 'main_menu_color_sticky' );
        if ( !empty( $main_menu_color_sticky['regular'] ) ) {
            echo '@media screen and (min-width: 992px) {';
                printf( '.header-main.h-fixed .primary-menu > li > a, #header-wrap .header-main.h-fixed .site-header-social a { color: %s !important; }', esc_attr($main_menu_color_sticky['regular']) );
                printf( '.header-main.h-fixed .primary-menu > li > a .line-menu { background-color: %s !important; }', esc_attr($main_menu_color_sticky['regular']) );
            echo '}';
        }
        if ( !empty( $main_menu_color_sticky['hover'] ) ) {
            echo '@media screen and (min-width: 992px) {';
                printf( '.header-main.h-fixed .primary-menu > li > a:hover, #header-wrap .header-main.h-fixed .site-header-social a:hover { color: %s !important; }', esc_attr($main_menu_color_sticky['hover']) );
                printf( '.header-main.h-fixed .primary-menu > li > a:hover .line-menu { background-color: %s !important; }', esc_attr($main_menu_color_sticky['hover']) );
            echo '}';
        }
        if ( !empty( $main_menu_color_sticky['active'] ) ) {
            echo '@media screen and (min-width: 992px) {';
                printf( '.header-main.h-fixed .primary-menu > li > a.current, .header-main.h-fixed .primary-menu > li.current_page_item > a, .header-main.h-fixed .primary-menu > li.current-menu-item > a, .header-main.h-fixed .primary-menu > li.current_page_ancestor > a, .header-main.h-fixed .primary-menu > li.current-menu-ancestor > a { color: %s !important; }', esc_attr($main_menu_color_sticky['active']) );
            echo '}';
        }
        $main_menu_color_sub = seclight_get_opt( 'main_menu_color_sub' );
        if ( !empty( $main_menu_color_sub['regular'] ) ) {
            echo '@media screen and (min-width: 992px) {';
                printf( '.primary-menu .sub-menu li a { color: %s !important; }', esc_attr($main_menu_color_sub['regular']) );
            echo '}';
        }
        if ( !empty( $main_menu_color_sub['hover'] ) ) {
            echo '@media screen and (min-width: 992px) {';
                printf( '.primary-menu .sub-menu li > a:hover { color: %s !important; }', esc_attr($main_menu_color_sub['hover']) );
            echo '}';
        }
        if ( !empty( $main_menu_color_sub['active'] ) ) {
            echo '@media screen and (min-width: 992px) {';
                printf( '.primary-menu .sub-menu li.current_page_item > a, .primary-menu .sub-menu li.current-menu-item > a, .primary-menu .sub-menu li.current_page_ancestor > a, .primary-menu .sub-menu li.current-menu-ancestor > a, .primary-menu .sub-menu li.current-menu-parent > a { color: %s !important; }', esc_attr($main_menu_color_sub['active']) );
            echo '}';
        }

        /* Menu Mobile */
        $mobile_header_bgcolor = seclight_get_opt( 'mobile_header_bgcolor' );
        if(!empty($mobile_header_bgcolor)) {
            echo '@media screen and (max-width: 991px) {';
                echo 'body #header-wrap #header-main {
                    background-color: '.esc_attr( $mobile_header_bgcolor ).' !important;
                }';
            echo '}';
        }

        $mobile_icon_menu_color = seclight_get_opt( 'mobile_icon_menu_color' );
        if(!empty($mobile_icon_menu_color)) {
            echo '@media screen and (max-width: 991px) {';
                echo '#main-menu-mobile .btn-nav-mobile::before, #main-menu-mobile .btn-nav-mobile::after, #main-menu-mobile .btn-nav-mobile span {
                    background-color: '.esc_attr( $mobile_icon_menu_color ).' !important;
                }';
            echo '}';
        }

        $header_menu_bgcolor = seclight_get_opt( 'header_menu_bgcolor' );
        if(!empty($header_menu_bgcolor)) {
            echo '@media screen and (max-width: 991px) {';
                echo '.header-navigation .main-navigation {
                    background-color: '.esc_attr( $header_menu_bgcolor ).' !important;
                }';
                echo '.primary-menu > li > a:hover, .primary-menu > li > a.current {
                    background-color: transparent;
                }';
            echo '}';
        }

        $main_menu_color_mobile = seclight_get_opt( 'main_menu_color_mobile' );
        if(!empty($main_menu_color_mobile["regular"])) {
            echo '@media screen and (max-width: 991px) {';
                echo '.primary-menu li a, .main-menu-toggle::before {
                    color: '.esc_attr( $main_menu_color_mobile["regular"] ).' !important;
                }';
            echo '}';
        }
        if(!empty($main_menu_color_mobile["hover"])) {
            echo '@media screen and (max-width: 991px) {';
                echo '.primary-menu li a:hover {
                    color: '.esc_attr( $main_menu_color_mobile["hover"] ).' !important;
                }';
            echo '}';
        }
        if(!empty($main_menu_color_mobile["active"])) {
            echo '@media screen and (max-width: 991px) {';
                echo '.primary-menu > li.current-menu-item > a, , .primary-menu > li.current_page_item > a, .primary-menu > li.current_page_ancestor > a, .primary-menu > li.current-menu-ancestor > a {
                    color: '.esc_attr( $main_menu_color_mobile["active"] ).' !important;
                }';
            echo '}';
        }

        /* Page Title */
        $pagetitle_bg_color = seclight_get_opt( 'pagetitle_bg_color' );
        if(!empty($pagetitle_bg_color['rgba'])) {
            echo '#pagetitle.bg-overlay:before {
                background-image: none;
            }';
        }

        /* Content */
        $post_text_align = seclight_get_opt( 'post_text_align', 'inherit' );
        if($post_text_align == 'justify') {
            echo '.single-post .content-area .entry-content p {
                text-align: justify;
            }';
        }

        /* Custom Css */
        $custom_css = seclight_get_opt( 'site_css' );
        if(!empty($custom_css)) { echo esc_attr($custom_css); }

        return ob_get_clean();
    }
}

new seclight_css_generator();