<?php
// Prevent direct file access
defined('ABSPATH') || exit;

final class EM_Templates {

    public static function init(): void {
        // Intercept WP template choice — lets us use our own templates
        add_filter('template_include', ['EM_Templates', 'load_template']);
        // Load our CSS on the front-end (not admin)
        add_action('wp_enqueue_scripts', ['EM_Templates', 'enqueue_styles']);
    }

    // Replace the theme template with ours if viewing an event
    public static function load_template(string $template): string {

        // Single event page (/events/my-event/)
        if (is_singular('event')) {
            $plugin_template = plugin_dir_path(EM_PLUGIN_FILE) . 'templates/single-event.php';
            if (file_exists($plugin_template)) {
                return $plugin_template;
            }
        }

        // Event archive page (/events/)
        if (is_post_type_archive('event')) {
            $plugin_template = plugin_dir_path(EM_PLUGIN_FILE) . 'templates/archive-event.php';
            if (file_exists($plugin_template)) {
                return $plugin_template;
            }
        }

        // Not an event page — don't change anything
        return $template;
    }

    // Only load the plugin CSS on event pages (not every page)
    public static function enqueue_styles(): void {
        if (is_singular('event') || is_post_type_archive('event')) {
            wp_enqueue_style(
                'em-styles',
                plugin_dir_url(EM_PLUGIN_FILE) . 'assets/css/event-manager.css',
                [],
                '0.1.0'
            );
        }
    }
}
