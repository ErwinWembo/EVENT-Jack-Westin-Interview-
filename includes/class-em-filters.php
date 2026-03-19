<?php
// Prevent direct file access
defined('ABSPATH') || exit;

final class EM_Filters {

    public static function init(): void {
        // Hook into WP query before it runs — allows us to modify it
        add_action('pre_get_posts', ['EM_Filters', 'filter_events_query']);
    }

    // Output the filter/search form on the archive page
    public static function render_filter_form(): void {

        // Fetch all event_type terms that have at least one event
        $types = get_terms([
            'taxonomy'   => 'event_type',
            'hide_empty' => true,
        ]);

        // Read current filter values from the URL (?event_type=xxx&date_from=xxx...)
        // sanitize_text_field strips dangerous characters
        $current_type = isset($_GET['event_type']) ? sanitize_text_field($_GET['event_type']) : '';
        $date_from    = isset($_GET['date_from'])  ? sanitize_text_field($_GET['date_from'])  : '';
        $date_to      = isset($_GET['date_to'])    ? sanitize_text_field($_GET['date_to'])    : '';
        $search       = isset($_GET['em_search'])  ? sanitize_text_field($_GET['em_search'])  : '';
        ?>

        <form class="em-filter-form" method="get"
              action="<?php echo esc_url(get_post_type_archive_link('event')); ?>">

            <!-- Dropdown: filter by event type -->
            <select name="event_type">
                <option value=""><?php esc_html_e('All Types', 'event-manager'); ?></option>
                <?php if (!empty($types) && !is_wp_error($types)) :
                    foreach ($types as $type) : ?>
                        <option value="<?php echo esc_attr($type->slug); ?>"
                            <?php selected($current_type, $type->slug); ?>>
                            <?php echo esc_html($type->name); ?>
                        </option>
                    <?php endforeach;
                endif; ?>
            </select>

            <!-- Date range inputs -->
            <input type="date" name="date_from"
                   value="<?php echo esc_attr($date_from); ?>">

            <input type="date" name="date_to"
                   value="<?php echo esc_attr($date_to); ?>">

            <!-- Keyword search -->
            <input type="text" name="em_search"
                   value="<?php echo esc_attr($search); ?>"
                   placeholder="<?php esc_attr_e('Search events...', 'event-manager'); ?>">

            <button type="submit"><?php esc_html_e('Filter', 'event-manager'); ?></button>
        </form>

        <?php
    }

    // Modify the main WP query on the event archive based on filter params
    public static function filter_events_query(\WP_Query $query): void {

        // Only run on the front-end, main query, event archive
        if (is_admin() || !$query->is_main_query() || !$query->is_post_type_archive('event')) {
            return;
        }

        // Filter by taxonomy if selected
        if (!empty($_GET['event_type'])) {
            $query->set('tax_query', [[
                'taxonomy' => 'event_type',
                'field'    => 'slug',
                'terms'    => sanitize_text_field($_GET['event_type']),
            ]]);
        }

        // Build date range meta query
        $meta_query = [];

        if (!empty($_GET['date_from'])) {
            $meta_query[] = [
                'key'     => '_em_event_date',
                'value'   => sanitize_text_field($_GET['date_from']),
                'compare' => '>=',
                'type'    => 'DATE',
            ];
        }

        if (!empty($_GET['date_to'])) {
            $meta_query[] = [
                'key'     => '_em_event_date',
                'value'   => sanitize_text_field($_GET['date_to']),
                'compare' => '<=',
                'type'    => 'DATE',
            ];
        }

        if (!empty($meta_query)) {
            $query->set('meta_query', $meta_query);
        }

        // Keyword search
        if (!empty($_GET['em_search'])) {
            $query->set('s', sanitize_text_field($_GET['em_search']));
        }
    }
}
