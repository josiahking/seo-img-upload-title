<?php
/*
 * Plugin Name: JosiaLab Image Metadata Cleaner
 * Description: Cleans image attachment titles on upload and can use the cleaned title for missing alt text.
 * Version: 0.2.0
 * Author: Josiah Gerald
 * Author URI: https://geraldjosiah.blogspot.com/
 * License: GPL v2 or later
 * Plugin URI: https://github.com/josiahking/seo-img-upload-title
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires at least: 6.9
 * Requires PHP: 7.4
 * Text Domain: josialab-image-metadata-cleaner
*/
if ( ! defined( 'ABSPATH' ) ) exit;

define('JOSIALAB_IMAGE_METADATA_CLEANER_VERSION', '0.2.0');
define('JOSIALAB_IMAGE_METADATA_CLEANER_BASENAME', plugin_basename(__FILE__));
define('JOSIALAB_IMAGE_METADATA_CLEANER_TEXTDOMAIN', 'josialab-image-metadata-cleaner');
define('JOSIALAB_IMAGE_METADATA_CLEANER_SLUG', 'josialab-image-metadata-cleaner');

require_once plugin_dir_path(__FILE__).'settings.php';
$josialab_image_metadata_cleaner_settings = new josialab_image_metadata_cleaner_settings();

function josialab_image_metadata_cleaner_clean_title_field(array $metadata, int $attachment_id, string $context)
{
    if('create' !== $context){
        return $metadata;
    }
    if(!wp_attachment_is_image($attachment_id)){
        return $metadata;
    }
    $josialab_image_metadata_cleaner_settings = new josialab_image_metadata_cleaner_settings();
    $options = $josialab_image_metadata_cleaner_settings->get_options();
    $raw_title = get_the_title($attachment_id);
    // Remove Camera/device properties
    $clean = preg_replace(
        '/^(?:(?:DSCN?|IMG|GOPR)(?=\d)|(?:DSCN?|IMG|PXL|SAM|SAMSUNG|GOPR|DJI)[-_\s]+|(?:WhatsApp[-_\s]+Image|Screen[-_\s]+Shot|Screenshot|Photo|Image|Cropped|Capture)[-_\s]+)/i',
        '',
        $raw_title
    );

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

add_filter('wp_generate_attachment_metadata', 'josialab_image_metadata_cleaner_clean_title_field', 10, 3);

// Load and Run Settings

$josialab_image_metadata_cleaner_settings->register_hooks();

// Register activation hook

register_activation_hook(__FILE__, array($josialab_image_metadata_cleaner_settings, 'activate'));
