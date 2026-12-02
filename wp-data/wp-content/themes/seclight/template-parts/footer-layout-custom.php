<?php
if(is_404()) {
    return true;
}
$footer_layout_custom = seclight_get_opt('footer_layout_custom');

$custom_footer = seclight_get_page_opt('custom_footer', 'false');
$footer_layout_custom_page = seclight_get_page_opt('footer_layout_custom');
if($custom_footer && !empty($footer_layout_custom_page) ) {
    $footer_layout_custom = $footer_layout_custom_page;
}
?>
<footer id="colophon" class="site-footer-custom">
    <?php if(!empty($footer_layout_custom)) :  ?>
        <div class="footer-custom-inner">
            <div class="container">
                <div class="row">
                        <style>
                        .logo-footer img, .ct-single-image.logo-footer img {
                            max-height: 35px !important;
                            height: 35px !important;
                            width: auto !important;
                        }
                        /* Footer Social Media Icons Fix & Modern Styling */
                        .ct-icon1 {
                            display: flex !important;
                            align-items: center !important;
                            gap: 10px !important;
                            margin-top: 15px !important;
                        }
                        .ct-icon1 a {
                            display: inline-flex !important;
                            text-decoration: none !important;
                        }
                        .ct-icon1 a i {
                            width: 36px !important;
                            height: 36px !important;
                            line-height: 36px !important;
                            border-radius: 50% !important;
                            background-color: #ffffff !important;
                            display: inline-flex !important;
                            align-items: center !important;
                            justify-content: center !important;
                            margin: 0 !important;
                            box-shadow: 0 2px 8px rgba(0,0,0,0.2) !important;
                            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
                            font-size: 16px !important;
                        }
                        /* SVG Masks for Crisp Brand Glyphs */
                        .fa-twitter::before {
                            content: "" !important;
                            display: inline-block !important;
                            width: 15px !important;
                            height: 15px !important;
                            background-color: currentColor !important;
                            -webkit-mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath d='M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z'/%3E%3C/svg%3E") no-repeat center / contain !important;
                            mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath d='M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z'/%3E%3C/svg%3E") no-repeat center / contain !important;
                        }
                        .fa-instagram::before {
                            content: "" !important;
                            display: inline-block !important;
                            width: 15px !important;
                            height: 15px !important;
                            background-color: currentColor !important;
                            -webkit-mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath d='M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.13-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z'/%3E%3C/svg%3E") no-repeat center / contain !important;
                            mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath d='M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.13-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z'/%3E%3C/svg%3E") no-repeat center / contain !important;
                        }
                        .fa-youtube::before {
                            content: "" !important;
                            display: inline-block !important;
                            width: 16px !important;
                            height: 16px !important;
                            background-color: currentColor !important;
                            -webkit-mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath d='M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z'/%3E%3C/svg%3E") no-repeat center / contain !important;
                            mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath d='M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z'/%3E%3C/svg%3E") no-repeat center / contain !important;
                        }
                        .fa-envelope::before {
                            content: "" !important;
                            display: inline-block !important;
                            width: 15px !important;
                            height: 15px !important;
                            background-color: currentColor !important;
                            -webkit-mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath d='M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z'/%3E%3C/svg%3E") no-repeat center / contain !important;
                            mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath d='M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z'/%3E%3C/svg%3E") no-repeat center / contain !important;
                        }
                        /* Footer Brand Colors */
                        .ct-icon1 a i.fa-twitter {
                            color: #111111 !important;
                        }
                        .ct-icon1 a i.fa-instagram {
                            color: #e1306c !important;
                        }
                        .ct-icon1 a i.fa-youtube {
                            color: #ff0000 !important;
                        }
                        .ct-icon1 a i.fa-envelope {
                            color: #0077b5 !important;
                        }
                        /* Footer Hover States */
                        .ct-icon1 a:hover i {
                            transform: translateY(-3px) scale(1.08) !important;
                            box-shadow: 0 6px 14px rgba(0,0,0,0.28) !important;
                        }
                        .ct-icon1 a:hover i.fa-twitter {
                            background-color: #000000 !important;
                            color: #ffffff !important;
                        }
                        .ct-icon1 a:hover i.fa-instagram {
                            background: radial-gradient(circle at 30% 107%, #fdf497 0%, #fdf497 5%, #fd5949 45%, #d6249f 60%, #285AEB 90%) !important;
                            color: #ffffff !important;
                        }
                        .ct-icon1 a:hover i.fa-youtube {
                            background-color: #ff0000 !important;
                            color: #ffffff !important;
                        }
                        .ct-icon1 a:hover i.fa-envelope {
                            background-color: #0077b5 !important;
                            color: #ffffff !important;
                        }
                        /* Header Social Media Styling */
                        .site-header-social {
                            display: inline-flex !important;
                            align-items: center !important;
                            gap: 8px !important;
                            margin-left: 15px !important;
                            vertical-align: middle !important;
                        }
                        .site-header-social a {
                            display: inline-flex !important;
                            align-items: center !important;
                            justify-content: center !important;
                            width: 32px !important;
                            height: 32px !important;
                            border-radius: 50% !important;
                            background-color: rgba(22, 33, 113, 0.08) !important;
                            color: #162171 !important;
                            margin: 0 !important;
                            text-decoration: none !important;
                            transition: all 0.25s ease !important;
                        }
                        .site-header-social a:hover {
                            transform: translateY(-2px) !important;
                            box-shadow: 0 3px 8px rgba(0,0,0,0.12) !important;
                        }
                        .site-header-social a:hover .fa-twitter {
                            color: #000000 !important;
                        }
                        .site-header-social a:hover .fa-instagram {
                            color: #e1306c !important;
                        }
                        .site-header-social a:hover .fa-youtube {
                            color: #ff0000 !important;
                        }
                        /* Copyright Text Dead Center Alignment */
                        .footer-bottom-preset1 {
                            width: 100% !important;
                            max-width: 100% !important;
                            flex: 0 0 100% !important;
                            margin-left: 0 !important;
                            margin-right: 0 !important;
                            left: 0 !important;
                            right: 0 !important;
                            box-sizing: border-box !important;
                            text-align: center !important;
                            background-color: #000000 !important;
                            box-shadow: 0 0 0 100vmax #000000 !important;
                            clip-path: inset(0 -100vmax) !important;
                        }
                        .footer-bottom-preset1 .wpb_column,
                        .footer-bottom-preset1 .vc_column-inner,
                        .footer-bottom-preset1 .wpb_wrapper,
                        .footer-bottom-preset1 .ct-text-block1.copyright,
                        .footer-bottom-preset1 .ct-text-block1.copyright p {
                            text-align: center !important;
                            margin-left: auto !important;
                            margin-right: auto !important;
                            float: none !important;
                            width: 100% !important;
                            flex: 0 0 100% !important;
                            max-width: 100% !important;
                        }
                        </style>
                        <?php seclight_content_by_slug($footer_layout_custom, 'footer'); ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</footer>