<?php
/*
Plugin Name: Poshtibot Chat Widget
Plugin URI: https://poshtibot.com
Description: AI customer support chat widget for WordPress.
Version: 1.0.1
Author: Poshtibot
*/

if (!defined('ABSPATH')) {
    exit;
}

class PoshtibotChatWidget {

    public function __construct() {
        add_action('admin_menu', [$this, 'add_admin_menu']);
        add_action('admin_init', [$this, 'register_settings']);
        add_action('wp_footer', [$this, 'inject_widget']);
    }

    public function add_admin_menu() {
        add_menu_page(
            'پشتیبات',
            'پشتیبات',
            'manage_options',
            'poshtibot-settings',
            [$this, 'settings_page'],
            'dashicons-format-chat'
        );
    }

    public function register_settings() {
        register_setting(
            'poshtibot_settings_group',
            'poshtibot_chatbot_id'
        );
    }

    public function settings_page() {
        include plugin_dir_path(__FILE__) . 'admin/settings-page.php';
    }

    public function inject_widget() {

        $chatbot_id = get_option('poshtibot_chatbot_id');

        if (!$chatbot_id) {
            return;
        }

        echo '
        <script
            src="https://widget.poshtibot.com/widget.js"
            data-chatbot-id="' . esc_attr($chatbot_id) . '"
            defer
        ></script>
        ';
    }
}

new PoshtibotChatWidget();