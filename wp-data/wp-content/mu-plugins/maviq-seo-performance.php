<?php
/**
 * Plugin Name: Maviq SEO & Performance Optimization
 * Description: Comprehensive On-Page SEO (Meta tags, Open Graph, Twitter Cards, Schema.org JSON-LD), Preconnects, and Performance enhancements.
 */

// 1. Update Blog Title & Description
add_action('init', function() {
    if (get_option('blogname') !== 'Maviq IT Solutions — Cloud ERP & Algorithmic Trading Bots') {
        update_option('blogname', 'Maviq IT Solutions — Cloud ERP & Algorithmic Trading Bots');
    }
    if (get_option('blogdescription') !== 'Leading enterprise tech company in Calicut, Kerala providing RestDine ERP, AuraFlows MT5 algorithmic trading bots, and bespoke software solutions.') {
        update_option('blogdescription', 'Leading enterprise tech company in Calicut, Kerala providing RestDine ERP, AuraFlows MT5 algorithmic trading bots, and bespoke software solutions.');
    }
});

// 2. Add Comprehensive SEO Meta Tags, Social Graphs & JSON-LD to <head>
add_action('wp_head', function() {
    $site_url = site_url();
    $current_url = is_front_page() ? $site_url . '/' : get_permalink();
    $title = is_front_page() ? 'Maviq IT Solutions | Cloud ERP, RestDine & AuraFlows Trading Bots' : wp_get_document_title();
    $description = 'Maviq IT Solutions (MAVIQIT.COM) is a premier technology firm based in Calicut, Kerala, India. We build RestDine Hotel & Restaurant ERP, AuraFlows institutional MT5 algorithmic trading bots, and scalable enterprise cloud software.';
    $logo_url = $site_url . '/wp-content/themes/seclight/assets/images/logo-dark.png';
    ?>
    <!-- Maviq SEO Meta Tags -->
    <meta name="description" content="<?php echo esc_attr($description); ?>">
    <meta name="keywords" content="Maviq IT, Maviq IT Solutions, MAVIQIT.COM, RestDine ERP, AuraFlows, MT5 Trading Bot, Cloud ERP Kerala, Hotel ERP Calicut, Restaurant POS, Hospital ERP, Textile ERP, Algorithmic Trading India">
    <meta name="author" content="Maviq IT Solutions">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <link rel="canonical" href="<?php echo esc_url($current_url); ?>">

    <!-- Open Graph (Facebook, LinkedIn, WhatsApp) -->
    <meta property="og:locale" content="en_US">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo esc_attr($title); ?>">
    <meta property="og:description" content="<?php echo esc_attr($description); ?>">
    <meta property="og:url" content="<?php echo esc_url($current_url); ?>">
    <meta property="og:site_name" content="Maviq IT Solutions">
    <meta property="og:image" content="<?php echo esc_url($logo_url); ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">

    <!-- Twitter Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@maviqit">
    <meta name="twitter:creator" content="@maviqit">
    <meta name="twitter:title" content="<?php echo esc_attr($title); ?>">
    <meta name="twitter:description" content="<?php echo esc_attr($description); ?>">
    <meta name="twitter:image" content="<?php echo esc_url($logo_url); ?>">

    <!-- Performance: DNS Prefetch & Preconnect for Google Fonts & CDN -->
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//fonts.gstatic.com">

    <!-- Schema.org Organization & LocalBusiness JSON-LD -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": "Organization",
          "@id": "https://maviqit.com/#organization",
          "name": "Maviq IT Solutions",
          "url": "https://maviqit.com",
          "logo": {
            "@type": "ImageObject",
            "url": "<?php echo esc_url($logo_url); ?>",
            "caption": "Maviq IT Solutions Logo"
          },
          "sameAs": [
            "https://www.youtube.com/@MaviqIT",
            "https://x.com/maviqit?s=11",
            "https://www.instagram.com/maviqit?stkn=MWxucmllOWlicjI1aA=="
          ],
          "contactPoint": [
            {
              "@type": "ContactPoint",
              "telephone": "+91-98765-43210",
              "contactType": "customer service",
              "email": "support@maviqit.com",
              "areaServed": ["IN", "AE", "SA"],
              "availableLanguage": ["English", "Malayalam", "Arabic"]
            }
          ]
        },
        {
          "@type": "LocalBusiness",
          "@id": "https://maviqit.com/#localbusiness",
          "name": "Maviq IT Solutions",
          "url": "https://maviqit.com",
          "image": "<?php echo esc_url($logo_url); ?>",
          "email": "support@maviqit.com",
          "telephone": "+91-98765-43210",
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "28/43F Krishna Building, Thondayadu",
            "addressLocality": "Calicut",
            "addressRegion": "Kerala",
            "postalCode": "673017",
            "addressCountry": "IN"
          },
          "openingHoursSpecification": [
            {
              "@type": "OpeningHoursSpecification",
              "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"],
              "opens": "09:00",
              "closes": "18:30"
            }
          ]
        },
        {
          "@type": "WebSite",
          "@id": "https://maviqit.com/#website",
          "url": "https://maviqit.com",
          "name": "Maviq IT Solutions",
          "description": "<?php echo esc_attr($description); ?>",
          "publisher": {
            "@id": "https://maviqit.com/#organization"
          }
        }
      ]
    }
    </script>
    <?php
}, 1);

// 3. Performance Enhancements: Disable Emojis and unnecessary bloat
add_action('init', function() {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
    
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'wp_generator');
});

// 4. Performance: Enable Native Image Lazy Loading & Async Decoding across the board
add_filter('wp_get_attachment_image_attributes', function($attr) {
    if (empty($attr['loading'])) {
        $attr['loading'] = 'lazy';
    }
    $attr['decoding'] = 'async';
    return $attr;
});
