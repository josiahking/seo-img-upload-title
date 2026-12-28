<?php
/*
 * Plugin Name: SEO Image Upload Title
 * Description: Normalize the title and alt of an image automatically after upload, remove unfriendly SEO characters.
 * Version: 0.2.0
 * Author: Josiah Gerald
 * Author URI: https://geraldjosiah.blogpspot.com/
 * License: GPL v2 or later
 * Plugin URI: https://github.com/josiahking/seo-img-upload-title
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Text Domain: seo-img-upload-title
*/
if ( ! defined( 'ABSPATH' ) ) exit;

define('SEO_IMG_UPLOAD_TITLE_VERSION', "0.2.0");
define('SEO_IMG_UPLOAD_TITLE_BASENAME', plugin_basename(__FILE__));
define('SEO_IMG_UPLOAD_TITLE_TEXTDOMAIN', "seo-img-upload-title");
define('SEO_IMG_UPLOAD_TITLE_SLUG', "seo-img-upload-title");

require_once plugin_dir_path(__FILE__).'settings.php';
$settings = new Seo_Img_Upload_Title_Settings();

function seo_img_upload_title_clean_title_field(array $metadata, int $attachment_id, string $context)
{
    if('create' !== $context){
        return $metadata;
    }
    if(!wp_attachment_is_image($attachment_id)){
        return $metadata;
    }
    $settings = new Seo_Img_Upload_Title_Settings();
    $options = $settings->get_options();
    $raw_title = get_the_title($attachment_id);
    // Remove Camera/device properties
    $clean = preg_replace('/^(img|dsc|screenshot|photo|image|img|cropped)[-_]*/i', '', $raw_title);

    // Replace hyphens, underscore, dots with space
    $clean = preg_replace('/[-_.,]+/',' ', $clean);

    // Remove standalone numbers/dates
    if($options['standalone_numbers'] == 1){
        $clean = preg_replace('/\b\d+\b/', '', $clean);
    }
    // Collapse white spaces and trim end
    if($options['collapse_spaces'] == 1){
        $clean = trim( preg_replace('/\s+/', ' ', $clean));
    }
    // Fallback if filename is pure numbers
    if($options['use_fallback'] == 1){
        if( empty($clean)){
            $clean = get_bloginfo('name') . ' Image';
        }
    }
    // Convert to title case
    $seo_title = ucwords(strtolower($clean));
    $seo_title = sanitize_text_field( $seo_title);

    //Update WP Image title 
    wp_update_post([
        'ID' => $attachment_id,
        'post_title' => sanitize_text_field( $seo_title ),
    ]);

    if($options['use_title_for_alt'] == 1){
        if(empty(get_post_meta($attachment_id, '_wp_attachment_image_alt', true))){
            update_post_meta($attachment_id, '_wp_attachment_image_alt', $seo_title);
        }
    }

    return $metadata;
}

add_filter('wp_generate_attachment_metadata', 'seo_img_upload_title_clean_title_field', 10, 3);

// Load and Run Settings

$settings->register_hooks();

// Register activation hook

register_activation_hook(__FILE__, array($settings, 'activate'));
