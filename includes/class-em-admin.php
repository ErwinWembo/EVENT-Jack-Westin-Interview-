<?php
// Prevent direct file access
defined('ABSPATH') || exit;

final class EM_Admin {

    public static function init(): void {
        // When an event is saved, run save_meta (10 = priority, 2 = number of args passed)
        add_action('save_post_event', ['EM_Admin', 'save_meta'], 10, 2);
        // When WP prepares the edit screen, add our custom meta box
        add_action('add_meta_boxes', ['EM_Admin', 'add_meta_boxes']);
        // When WP renders a custom column cell in the events list
        add_action('manage_event_posts_custom_column', ['EM_Admin', 'render_columns'], 10, 2);
        // Tell WP which columns can be sorted
        add_filter('manage_edit-event_sortable_columns', ['EM_Admin', 'sortable_columns']);
        // Modify the columns shown in the events list table
        add_filter('manage_event_posts_columns', ['EM_Admin', 'add_columns']);
    }

    // Register a meta box on the event edit screen
    public static function add_meta_boxes(): void {
        add_meta_box(
            'em_event_details',                    
            __('Event Details', 'event-manager'),  
            ['EM_Admin', 'render_meta_box'],        
            'event',                                
            'normal',                               
            'high'                                  
        );
    }

    // Output the meta box HTML (date + location fields)
    public static function render_meta_box(\WP_Post $post): void {
        // Get saved values (empty string if nothing saved yet)
        $date     = get_post_meta($post->ID, '_em_event_date', true);
        $location = get_post_meta($post->ID, '_em_event_location', true);

        // Hidden security token — must match in save_meta() for CSRF protection
        wp_nonce_field('em_save_event_meta', 'em_event_nonce');
        ?>
        <p>
            <label for="em_event_date"><?php esc_html_e('Event Date:', 'event-manager'); ?></label><br>
            <input type="date" id="em_event_date" name="em_event_date"
                   value="<?php echo esc_attr($date); ?>">
        </p>
        <p>
            <label for="em_event_location"><?php esc_html_e('Location:', 'event-manager'); ?></label><br>
            <input type="text" id="em_event_location" name="em_event_location"
                   value="<?php echo esc_attr($location); ?>" style="width:100%;">
        </p>
        <?php
    }

    // Save the meta box data when the event is saved
    public static function save_meta(int $post_id, \WP_Post $post): void {
        // Skip WP auto-saves (drafts saved automatically every few seconds)
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        // Verify the nonce to make sure the request comes from our form
        if (!isset($_POST['em_event_nonce']) || !wp_verify_nonce($_POST['em_event_nonce'], 'em_save_event_meta')) {
            return;
        }
        // Check the user has permission to edit this post
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        // Sanitize and save the date (only if valid YYYY-MM-DD format)
        if (isset($_POST['em_event_date'])) {
            $date = sanitize_text_field($_POST['em_event_date']);
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                update_post_meta($post_id, '_em_event_date', $date);
            } else {
                delete_post_meta($post_id, '_em_event_date');
            }
        }

        // Sanitize and save the location
        if (isset($_POST['em_event_location'])) {
            $location = sanitize_text_field($_POST['em_event_location']);
            update_post_meta($post_id, '_em_event_location', $location);
        }
    }

    // Add custom columns (date + location) right after the title column
    public static function add_columns(array $columns): array {
        $new = [];
        foreach ($columns as $key => $label) {
            $new[$key] = $label;
            if ($key === 'title') {
                $new['em_date']     = __('Event Date', 'event-manager');
                $new['em_location'] = __('Location', 'event-manager');
            }
        }
        return $new;
    }

    // Fill each custom column cell with the right value
    public static function render_columns(string $column, int $post_id): void {
        if ($column === 'em_date') {
            echo esc_html(get_post_meta($post_id, '_em_event_date', true) ?: '—');
        }
        if ($column === 'em_location') {
            echo esc_html(get_post_meta($post_id, '_em_event_location', true) ?: '—');
        }
    }

    // Allow sorting by event date in the admin list
    public static function sortable_columns(array $columns): array {
        $columns['em_date'] = 'em_date';
        return $columns;
    }
}
