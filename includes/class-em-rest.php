<?php
// Prevent direct file access
defined('ABSPATH') || exit;

final class EM_Rest {

    public static function init(): void {
        // Hook into the REST API initialization to add custom fields
        add_action('rest_api_init', [__CLASS__, 'register_fields']);
    }

    // Add extra fields to the /wp-json/wp/v2/event endpoint
    public static function register_fields(): void {

        // Expose event date in the REST response
        register_rest_field('event', 'event_date', [
            'get_callback'    => [__CLASS__, 'get_event_date'],
            'update_callback' => null, // read-only
            'schema'          => [
                'type'        => 'string',
                'description' => __('Event date (YYYY-MM-DD)', 'event-manager'),
            ],
        ]);

        // Expose event location
        register_rest_field('event', 'event_location', [
            'get_callback'    => [__CLASS__, 'get_event_location'],
            'update_callback' => null,
            'schema'          => [
                'type'        => 'string',
                'description' => __('Event location', 'event-manager'),
            ],
        ]);

        // Expose taxonomy terms as an array of names
        register_rest_field('event', 'event_types', [
            'get_callback'    => [__CLASS__, 'get_event_types'],
            'update_callback' => null,
            'schema'          => [
                'type'        => 'array',
                'description' => __('Event type terms', 'event-manager'),
            ],
        ]);

        // Expose RSVP count
        register_rest_field('event', 'rsvp_count', [
            'get_callback'    => [__CLASS__, 'get_rsvp_count'],
            'update_callback' => null,
            'schema'          => [
                'type'        => 'integer',
                'description' => __('Number of RSVPs', 'event-manager'),
            ],
        ]);
    }

    // Callbacks — each receives the post array from the REST API

    public static function get_event_date(array $post): string {
        return get_post_meta($post['id'], '_em_event_date', true) ?: '';
    }

    public static function get_event_location(array $post): string {
        return get_post_meta($post['id'], '_em_event_location', true) ?: '';
    }

    public static function get_event_types(array $post): array {
        $terms = get_the_terms($post['id'], 'event_type');
        if (!$terms || is_wp_error($terms)) {
            return [];
        }
        return wp_list_pluck($terms, 'name');
    }

    public static function get_rsvp_count(array $post): int {
        $rsvps = get_post_meta($post['id'], '_em_rsvps', true);
        return is_array($rsvps) ? count($rsvps) : 0;
    }
}
