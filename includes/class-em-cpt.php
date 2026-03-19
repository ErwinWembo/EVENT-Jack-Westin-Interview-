<?php
// Prevent direct file access
defined('ABSPATH') || exit;

// Handles registration of the "Event" custom post type and taxonomy
final class EM_CPT {

    public static function init(): void {
        // 'init' is when WP is ready to register post types and taxonomies
        add_action('init', [__CLASS__, 'register_post_type']);
        add_action('init', [__CLASS__, 'register_taxonomy']);
    }

    public static function register_post_type(): void {

        // Labels used across the admin UI (menus, buttons, messages)
        $labels = [
            'name'               => __('Events', 'event-manager'),
            'singular_name'      => __('Event', 'event-manager'),
            'add_new_item'       => __('Add New Event', 'event-manager'),
            'edit_item'          => __('Edit Event', 'event-manager'),
            'new_item'           => __('New Event', 'event-manager'),
            'view_item'          => __('View Event', 'event-manager'),
            'search_items'       => __('Search Events', 'event-manager'),
            'not_found'          => __('No events found.', 'event-manager'),
            'not_found_in_trash' => __('No events found in Trash.', 'event-manager'),
            'all_items'          => __('All Events', 'event-manager'),
            'menu_name'          => __('Events', 'event-manager'),
        ];

        // Configuration for the post type
        $args = [
            'labels'          => $labels,
            'public'          => true,          // visible on front-end and admin
            'show_in_rest'    => true,           // enables Gutenberg editor + REST API
            'has_archive'     => true,           // creates /events/ archive page
            'rewrite'         => ['slug' => 'events'],
            'menu_icon'       => 'dashicons-calendar-alt',
            'supports'        => ['title', 'editor', 'excerpt', 'thumbnail'],
            'menu_position'   => 5,             // position in admin sidebar
            'show_ui'         => true,
            'show_in_menu'    => true,
            'capability_type' => 'post',
            'map_meta_cap'    => true,
        ];

        register_post_type('event', $args);
    }

    public static function register_taxonomy(): void {

        // Labels for the Event Type taxonomy
        $labels = [
            'name'                  => __('Event Types', 'event-manager'),
            'singular_name'         => __('Event Type', 'event-manager'),
            'search_items'          => __('Search Event Types', 'event-manager'),
            'all_items'             => __('All Event Types', 'event-manager'),
            'edit_item'             => __('Edit Event Type', 'event-manager'),
            'add_new_item'          => __('Add New Event Type', 'event-manager'),
            'new_item_name'         => __('New Event Type Name', 'event-manager'),
            'menu_name'             => __('Event Types', 'event-manager'),
            'not_found'             => __('No event types found.', 'event-manager'),
            'no_terms'              => __('No event types', 'event-manager'),
            'items_list_navigation' => __('Event types list navigation', 'event-manager'),
            'items_list'            => __('Event types list', 'event-manager'),
            'back_to_items'         => __('Back to event types', 'event-manager'),
        ];

        $args = [
            'labels'            => $labels,
            'public'            => true,
            'show_in_rest'      => true,       // REST API + Gutenberg support
            'hierarchical'      => true,       // works like categories (parent/child)
            'rewrite'           => ['slug' => 'event-type'],
            'show_admin_column' => true,       // show column in event list table
        ];

        // Attach this taxonomy to the 'event' post type
        register_taxonomy('event_type', ['event'], $args);
    }
}
