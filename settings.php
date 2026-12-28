<?php

if ( ! defined( 'ABSPATH' ) ) exit;

class Seo_Img_Upload_Title_Settings
{

    /**
     * Settings default
     *
     */
    public function get_defaults()
    {
        return array(
            'standalone_numbers'    => 1,
            'collapse_spaces'       => 1,
            'use_fallback'          => 1,
            'use_title_for_alt'     => 1,
        );
    }

    /**
     * Activate plugin 
     * Register settings default options
     */
    public function activate()
    {
        add_option(SEO_IMG_UPLOAD_TITLE_SLUG.'_options', $this->get_options());
    }

    /**
     * Register settings hooks
     */
    public function register_hooks()
    {
        add_action('admin_menu', array($this, 'add_settings_page'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('admin_enqueue_scripts', array($this, 'load_admin_settings_assets'));
        add_filter(
            'plugin_action_links_' . SEO_IMG_UPLOAD_TITLE_BASENAME,
            array($this, 'add_plugin_action_link')
        );
    }


    /**
     * Add quick settings link to the plugin screen
     */
    public function add_plugin_action_link(array $links )
    {
        $url = add_query_arg(
            'page',
            SEO_IMG_UPLOAD_TITLE_SLUG,
            admin_url( 'options-general.php' )
        );
        $settings_link = sprintf(
            '<a href="%s">%s</a>',
            esc_url( $url ),
            esc_html__('Settings', SEO_IMG_UPLOAD_TITLE_TEXTDOMAIN)
        );
        array_unshift( $links, $settings_link);

        return $links;
    }

    /**
     * Add settings page
     * 
     */
    public function add_settings_page()
    {
        add_options_page(
            __('SEO Image Upload Title', SEO_IMG_UPLOAD_TITLE_TEXTDOMAIN),
            __('SEO Image Upload Title', SEO_IMG_UPLOAD_TITLE_TEXTDOMAIN),
            'manage_options',
            SEO_IMG_UPLOAD_TITLE_SLUG,
            array($this, 'settings_page')
        );
    }

    /**
     * Settings Page
     * 
     */
    public function settings_page()
    {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }
        ?>
        <div class="wrap">
            <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
            <form action="options.php" method="post">
            <?php
                settings_fields( SEO_IMG_UPLOAD_TITLE_SLUG.'_group' );
                do_settings_sections( SEO_IMG_UPLOAD_TITLE_SLUG );
                submit_button( 'Save Settings' );
            ?>
            </form>
        </div>

        <?php
    }
    /**
     * Load assets
     * 
     */
    public function load_admin_settings_assets()
    {
        wp_enqueue_style(
            SEO_IMG_UPLOAD_TITLE_SLUG,
            plugin_dir_url( __FILE__).'css/admin.css',
            array(),
            SEO_IMG_UPLOAD_TITLE_VERSION
        );
    }

    /**
     * Register settings, section and form
     * 
     */
    public function register_settings()
    {
        register_setting(
            SEO_IMG_UPLOAD_TITLE_SLUG.'_group',
            SEO_IMG_UPLOAD_TITLE_SLUG.'_options',
            array(
                'type'              => 'array',
                'default'           => $this->get_defaults(),
                'sanitize_callback' => array( $this, 'sanitize')
            ),
        );

        add_settings_section(
            SEO_IMG_UPLOAD_TITLE_SLUG. '-general-section',
            'General Configuration',
            '',
            SEO_IMG_UPLOAD_TITLE_SLUG
        );

        add_settings_field(
            SEO_IMG_UPLOAD_TITLE_SLUG.'-standalone-numbers',
            'Remove standalone numbers/dates',
            array($this, 'render_standalone_numbers'),
            SEO_IMG_UPLOAD_TITLE_SLUG,
            SEO_IMG_UPLOAD_TITLE_SLUG. '-general-section'
        );

        add_settings_field(
            SEO_IMG_UPLOAD_TITLE_SLUG.'-collapse-spaces',
            'Collapse white spaces',
            array($this, 'render_collapse_spaces'),
            SEO_IMG_UPLOAD_TITLE_SLUG,
            SEO_IMG_UPLOAD_TITLE_SLUG. '-general-section'
        );

        add_settings_field(
            SEO_IMG_UPLOAD_TITLE_SLUG.'-use-fallback',
            'Use Blog/Site Title as Fallback',
            array($this, 'render_use_fallback'),
            SEO_IMG_UPLOAD_TITLE_SLUG,
            SEO_IMG_UPLOAD_TITLE_SLUG. '-general-section'
        );

        add_settings_field(
            SEO_IMG_UPLOAD_TITLE_SLUG.'-use-title-for-alt',
            'Use Title for Alt',
            array($this, 'render_use_title_for_alt'),
            SEO_IMG_UPLOAD_TITLE_SLUG,
            SEO_IMG_UPLOAD_TITLE_SLUG. '-general-section'
        );
    }

    /**
     * Sanitize options
     */
    Public function sanitize(array $input)
    {
        $sanitized = array();
        $sanitized['standalone_numbers'] = ! empty( $input['standalone_numbers'] ) ? 1 : 0;
        $sanitized['collapse_spaces'] = ! empty( $input['collapse_spaces'] ) ? 1 : 0;
        $sanitized['use_fallback'] = ! empty( $input['use_fallback'] ) ? 1 : 0;
        $sanitized['use_title_for_alt'] = ! empty( $input['use_title_for_alt'] ) ? 1 : 0;
        return $sanitized;
    }

    /**
     * Get Options
     * 
     */
    public function get_options()
    {
        $defaults = $this->get_defaults();
        $saved = get_option(SEO_IMG_UPLOAD_TITLE_SLUG.'_options', array());

        return wp_parse_args($saved, $defaults);
    }

    /**
     * Setting fields render function
     * Standalone numbers
     */
    public function render_standalone_numbers()
    {
        $options = $this->get_options();
        $checked = ! empty( $options['standalone_numbers'] ) ? 'checked' : '';
        echo '<input type="checkbox" name="'.SEO_IMG_UPLOAD_TITLE_SLUG.'_options[standalone_numbers]" value="1" ' . $checked . '>';
    }

    /**
     * Setting fields render function
     * Collapse white spaces
     */
    public function render_collapse_spaces()
    {
        $options = $this->get_options();
        $checked = ! empty( $options['collapse_spaces'] ) ? 'checked' : '';
        echo '<input type="checkbox" name="'.SEO_IMG_UPLOAD_TITLE_SLUG.'_options[collapse_spaces]" value="1" ' . $checked . '>';
    }

    /**
     * Setting fields render function
     * Use Blog Title as fallback
     */
    public function render_use_fallback()
    {
        $options = $this->get_options();
        $checked = ! empty( $options['use_fallback'] ) ? 'checked' : '';
        echo '<input type="checkbox" name="'.SEO_IMG_UPLOAD_TITLE_SLUG.'_options[use_fallback]" value="1" ' . $checked . '>';
    }

    /**
     * Setting fields render function
     * Use title for Alt
     */
    public function render_use_title_for_alt()
    {
        $options = $this->get_options();
        $checked = ! empty( $options['use_title_for_alt'] ) ? 'checked' : '';
        echo '<input type="checkbox" name="'.SEO_IMG_UPLOAD_TITLE_SLUG.'_options[use_title_for_alt]" value="1" ' . $checked . '>';
    }
}