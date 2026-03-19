<?php
// Prevent direct file access
defined('ABSPATH') || exit;

final class EM_Shortcodes {

    public static function init(): void {
        // Register [events] shortcode — users can drop it into any page
        add_shortcode('events', [__CLASS__, 'render_events']);
        // Clear the cache whenever an event is created, updated, or deleted
        add_action('save_post_event', [__CLASS__, 'flush_cache']);
        add_action('delete_post', [__CLASS__, 'flush_cache']);
    }

    // Builds the HTML for the [events] shortcode
    // Accepts attributes: type (taxonomy slug), posts_per_page (limit)
    public static function render_events(array $atts): string {
        // Merge user attributes with defaults
        $atts = shortcode_atts([
            'type'           => '',
            'posts_per_page' => 6,
        ], $atts, 'events');

        // Build a unique cache key based on shortcode attributes
        $cache_key = 'em_events_' . md5(wp_json_encode($atts));

        // Check if we already have cached HTML for these params
        $cached = get_transient($cache_key);
        if ($cached !== false) {
            return $cached;
        }

        // Build the WP_Query args — fetch events ordered by date ASC
        $query_args = [
            'post_type'      => 'event',
            'posts_per_page' => intval($atts['posts_per_page']),
            'orderby'        => 'meta_value',
            'meta_key'       => '_em_event_date',
            'order'          => 'ASC',
        ];

        // If a type is specified, filter by taxonomy
        if (!empty($atts['type'])) {
            $query_args['tax_query'] = [[
                'taxonomy' => 'event_type',
                'field'    => 'slug',
                'terms'    => sanitize_text_field($atts['type']),
            ]];
        }

        $query = new \WP_Query($query_args);

        // Shortcodes must return HTML, not echo it
        // ob_start captures all output so we can return it as a string
        ob_start();
        ?>
        <div class="em-event-list">
        <?php if ($query->have_posts()) : ?>
            <?php while ($query->have_posts()) : $query->the_post();
                $date     = get_post_meta(get_the_ID(), '_em_event_date', true);
                $location = get_post_meta(get_the_ID(), '_em_event_location', true);
                $types    = get_the_terms(get_the_ID(), 'event_type');
            ?>
                <article class="em-event-card">
                    <h2 class="em-card-title">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h2>
                    <div class="em-card-meta">
                        <?php if ($date) : ?>
                            <span class="em-meta-date"><?php echo esc_html($date); ?></span>
                        <?php endif; ?>
                        <?php if ($location) : ?>
                            <span class="em-meta-location"><?php echo esc_html($location); ?></span>
                        <?php endif; ?>
                        <?php if ($types && !is_wp_error($types)) : ?>
                            <span class="em-meta-types"><?php echo esc_html(implode(', ', wp_list_pluck($types, 'name'))); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="em-card-excerpt"><?php the_excerpt(); ?></div>
                </article>
            <?php endwhile; ?>
        <?php else : ?>
            <p><?php esc_html_e('No events found.', 'event-manager'); ?></p>
        <?php endif; ?>
        </div>
        <?php
        wp_reset_postdata();
        $html = ob_get_clean();

        // Store in cache for 5 minutes
        set_transient($cache_key, $html, 5 * MINUTE_IN_SECONDS);

        return $html;
    }

    // Delete all cached shortcode HTML when events change
    public static function flush_cache(): void {
        global $wpdb;
        $wpdb->query(
            "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_em_events_%' OR option_name LIKE '_transient_timeout_em_events_%'"
        );
    }
}
