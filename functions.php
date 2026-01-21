<?php
function ie_psicologias_scripts() {
    wp_enqueue_style('ie-style', get_stylesheet_uri(), array(), '4.0');
    
    // Custom Nexa Fonts
    if (file_exists(get_template_directory() . '/fonts.css')) {
        wp_enqueue_style('ie-nexa-fonts', get_template_directory_uri() . '/fonts.css', array(), '1.0');
    }
    
    // Google Fonts - EB Garamond (approximates Bagilean) & Nunito Sans (approximates Nexa)
    wp_enqueue_style('ie-fonts', 'https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400;0,500;1,400;1,500&family=Nunito+Sans:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;1,400&family=Cormorant+Garamond:ital,wght@0,400;1,400&family=Lora:ital,wght@0,400;1,400&family=Inter:wght@300;400;500&family=Outfit:wght@300;400;500&family=Montserrat:wght@300;400;500&display=swap');
    
    // Iconify for Solar icons
    wp_enqueue_script('iconify', 'https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js', array(), '1.0.7', true);
    
    // Dynamic CSS from settings
    wp_add_inline_style('ie-style', ie_get_dynamic_css());
}
add_action('wp_enqueue_scripts', 'ie_psicologias_scripts');

function ie_psicologias_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'gallery', 'caption'));
    
    // Elementor support
    add_theme_support('elementor');
    
    register_nav_menus(array(
        'primary' => __('Menu Principal', 'ie-psicologias'),
    ));
}
add_action('after_setup_theme', 'ie_psicologias_setup');

// Add custom Nexa font to Elementor font list
add_filter('elementor/fonts/additional_fonts', function($fonts) {
    $fonts['Nexa'] = 'system';
    return $fonts;
});

// Load Nexa font in Elementor editor
add_action('elementor/editor/after_enqueue_styles', function() {
    if (file_exists(get_template_directory() . '/fonts.css')) {
        wp_enqueue_style('ie-nexa-fonts-editor', get_template_directory_uri() . '/fonts.css', array(), '1.0');
    }
});

// Load Nexa font in Elementor preview
add_action('elementor/preview/enqueue_styles', function() {
    if (file_exists(get_template_directory() . '/fonts.css')) {
        wp_enqueue_style('ie-nexa-fonts-preview', get_template_directory_uri() . '/fonts.css', array(), '1.0');
    }
});

// ============================================
// CUSTOMIZER SETTINGS FUNCTIONS
// ============================================

/**
 * Get theme settings from JSON file
 */
function ie_get_settings() {
    $settings_file = get_template_directory() . '/settings.json';
    if (file_exists($settings_file)) {
        $content = file_get_contents($settings_file);
        return json_decode($content, true);
    }
    return array();
}

/**
 * Get a specific setting with default fallback
 */
function ie_get_setting($key, $default = '') {
    $settings = ie_get_settings();
    $keys = explode('.', $key);
    $value = $settings;
    
    foreach ($keys as $k) {
        if (isset($value[$k])) {
            $value = $value[$k];
        } else {
            return $default;
        }
    }
    
    return $value;
}

/**
 * Generate dynamic CSS from settings
 */
function ie_get_dynamic_css() {
    $settings = ie_get_settings();
    
    if (empty($settings)) {
        return '';
    }
    
    $colors = $settings['colors'] ?? array();
    $typography = $settings['typography'] ?? array();
    
    $css = ':root {';
    
    // Colors
    if (!empty($colors['primary'])) $css .= '--ie-primary: ' . $colors['primary'] . ';';
    if (!empty($colors['medium'])) $css .= '--ie-medium: ' . $colors['medium'] . ';';
    if (!empty($colors['gold'])) $css .= '--ie-gold: ' . $colors['gold'] . ';';
    if (!empty($colors['beige'])) $css .= '--ie-beige: ' . $colors['beige'] . ';';
    if (!empty($colors['lightBeige'])) $css .= '--ie-light-beige: ' . $colors['lightBeige'] . ';';
    if (!empty($colors['background'])) $css .= '--ie-background: ' . $colors['background'] . ';';
    if (!empty($colors['white'])) $css .= '--ie-white: ' . $colors['white'] . ';';
    
    // Typography
    if (!empty($typography['headingFont'])) {
        $css .= "--font-heading: '" . $typography['headingFont'] . "', Georgia, serif;";
    }
    if (!empty($typography['bodyFont'])) {
        $css .= "--font-body: '" . $typography['bodyFont'] . "', sans-serif;";
    }
    
    $css .= '}';
    
    return $css;
}

/**
 * AJAX handler for saving settings
 */
function ie_save_settings_ajax() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'ie_customizer_nonce')) {
        wp_send_json_error('Nonce verification failed');
        return;
    }
    
    // Get settings from POST
    $settings_json = stripslashes($_POST['settings']);
    $settings = json_decode($settings_json, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        wp_send_json_error('Invalid JSON');
        return;
    }
    
    // Save to file
    $settings_file = get_template_directory() . '/settings.json';
    $result = file_put_contents($settings_file, json_encode($settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    
    if ($result === false) {
        wp_send_json_error('Could not write to settings file');
        return;
    }
    
    wp_send_json_success('Settings saved successfully');
}
add_action('wp_ajax_ie_save_settings', 'ie_save_settings_ajax');
add_action('wp_ajax_nopriv_ie_save_settings', 'ie_save_settings_ajax');
