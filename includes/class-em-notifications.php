<?php
// Prevent direct file access
defined('ABSPATH') || exit;

final class EM_Notifications {

    public static function init(): void {
        // Fires whenever a post changes status (draft->publish, publish->trash, etc.)
        add_action('transition_post_status', ['EM_Notifications', 'send_notification'], 10, 3);
        // Process RSVP form submissions on every page load (early, so we can redirect)
        add_action('init', ['EM_Notifications', 'handle_rsvp']);
    }

    // Send email to admin when an event is published, updated, or trashed
    public static function send_notification(string $new_status, string $old_status, \WP_Post $post): void {
        // Only care about the 'event' post type
        if ($post->post_type !== 'event') {
            return;
        }

        // Ignore revisions and autosaves — they aren't real status changes
        if (wp_is_post_revision($post->ID) || wp_is_post_autosave($post->ID)) {
            return;
        }

        $admin_email = get_option('admin_email');
        $event_title = $post->post_title;
        $event_url   = get_permalink($post->ID);

        // First time published
        if ($new_status === 'publish' && $old_status !== 'publish') {
            /* translators: %s: event title */
            $subject = sprintf(__('New Event: %s', 'event-manager'), $event_title);
            /* translators: %1$s: event title, %2$s: event URL */
            $message = sprintf(
                __("A new event has been published:\n%1\$s\n\nView it here: %2\$s", 'event-manager'),
                $event_title, $event_url
            );
            wp_mail($admin_email, $subject, $message);
        }

        // Updated (was already published)
        if ($new_status === 'publish' && $old_status === 'publish') {
            /* translators: %s: event title */
            $subject = sprintf(__('Event Updated: %s', 'event-manager'), $event_title);
            /* translators: %1$s: event title, %2$s: event URL */
            $message = sprintf(
                __("An event has been updated:\n%1\$s\n\nView it here: %2\$s", 'event-manager'),
                $event_title, $event_url
            );
            wp_mail($admin_email, $subject, $message);
        }

        // Trashed
        if ($new_status === 'trash' && $old_status !== 'trash') {
            /* translators: %s: event title */
            $subject = sprintf(__('Event Trashed: %s', 'event-manager'), $event_title);
            /* translators: %s: event title */
            $message = sprintf(
                __("An event has been moved to trash:\n%s", 'event-manager'),
                $event_title
            );
            wp_mail($admin_email, $subject, $message);
        }
    }

    // Handle RSVP form submission (POST request from single-event template)
    public static function handle_rsvp(): void {
        // If no nonce or invalid nonce, bail — not our form
        if (!isset($_POST['em_rsvp_nonce']) || !wp_verify_nonce($_POST['em_rsvp_nonce'], 'em_rsvp')) {
            return;
        }

        // Sanitize inputs
        $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
        $name    = isset($_POST['name'])    ? sanitize_text_field($_POST['name']) : '';
        $email   = isset($_POST['email'])   ? sanitize_email($_POST['email']) : '';

        // All fields required
        if (!$post_id || !$name || !$email) {
            return;
        }

        // Append new RSVP to existing list stored in post meta
        $rsvps   = get_post_meta($post_id, '_em_rsvps', true);
        $rsvps   = is_array($rsvps) ? $rsvps : [];
        $rsvps[] = ['name' => $name, 'email' => $email];
        update_post_meta($post_id, '_em_rsvps', $rsvps);

        $event_title = get_the_title($post_id);

        // Confirmation email to the attendee
        /* translators: %s: event title */
        $rsvp_subject = sprintf(__('RSVP Confirmed: %s', 'event-manager'), $event_title);
        /* translators: %1$s: attendee name, %2$s: event title */
        $rsvp_body = sprintf(
            __("Hi %1\$s,\n\nYour attendance for \"%2\$s\" has been confirmed.\n\nThank you!", 'event-manager'),
            $name, $event_title
        );
        wp_mail($email, $rsvp_subject, $rsvp_body);

        // Notify admin about the new RSVP
        /* translators: %s: event title */
        $admin_subject = sprintf(__('New RSVP for: %s', 'event-manager'), $event_title);
        /* translators: %1$s: attendee name, %2$s: attendee email, %3$s: event title */
        $admin_body = sprintf(
            __("%1\$s (%2\$s) has RSVP'd for \"%3\$s\".", 'event-manager'),
            $name, $email, $event_title
        );
        wp_mail(get_option('admin_email'), $admin_subject, $admin_body);

        // Redirect back to the event page with a success flag
        wp_safe_redirect(add_query_arg('rsvp', 'success', get_permalink($post_id)));
        exit;
    }

    // Display the RSVP section on the single event template
    public static function render_rsvp_form(int $post_id): void {
        $rsvps = get_post_meta($post_id, '_em_rsvps', true);
        $count = is_array($rsvps) ? count($rsvps) : 0;

        // Show success message after redirect
        if (isset($_GET['rsvp']) && $_GET['rsvp'] === 'success') {
            echo '<p class="em-rsvp-success">'
                . esc_html__('Thank you! Your RSVP has been confirmed.', 'event-manager')
                . '</p>';
        }
        ?>
        <div class="em-rsvp-section">
            <h3><?php esc_html_e('RSVP', 'event-manager'); ?></h3>
            <p class="em-rsvp-count">
                <?php
                /* translators: %d: number of confirmed participants */
                printf(esc_html__('%d participant(s) confirmed', 'event-manager'), $count);
                ?>
            </p>

            <form class="em-rsvp-form" method="post">
                <?php wp_nonce_field('em_rsvp', 'em_rsvp_nonce'); ?>
                <input type="hidden" name="post_id" value="<?php echo esc_attr($post_id); ?>">

                <input type="text" name="name" required
                       placeholder="<?php esc_attr_e('Your name', 'event-manager'); ?>">

                <input type="email" name="email" required
                       placeholder="<?php esc_attr_e('Your email', 'event-manager'); ?>">

                <button type="submit"><?php esc_html_e('Confirm Attendance', 'event-manager'); ?></button>
            </form>
        </div>
        <?php
    }
}
