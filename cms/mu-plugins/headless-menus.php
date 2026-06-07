<?php
/**
 * Plugin Name: Headless Menus
 * Description: Registers nav menu locations for headless frontend.
 */

add_action('after_setup_theme', function () {
    register_nav_menus([
        'primary_menu' => __('Primary Menu', 'headless'),
        'footer_menu'  => __('Footer Menu', 'headless'),
    ]);
});
