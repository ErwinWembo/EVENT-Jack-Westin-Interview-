<?php
// Load the theme header (nav, <head>, etc.)
get_header();
?>

<div class="em-single-event">

<?php while (have_posts()) : the_post();
    // Fetch custom meta saved from the admin meta box
    $date     = get_post_meta(get_the_ID(), '_em_event_date', true);
    $location = get_post_meta(get_the_ID(), '_em_event_location', true);
    // Get taxonomy terms attached to this event (Concert, Workshop, etc.)
    $types    = get_the_terms(get_the_ID(), 'event_type');
?>

    <h1 class="em-single-title"><?php the_title(); ?></h1>

    <div class="em-single-meta">
        <?php if ($date) : ?>
            <span class="em-meta-date"><?php echo esc_html($date); ?></span>
        <?php endif; ?>

        <?php if ($location) : ?>
            <span class="em-meta-location"><?php echo esc_html($location); ?></span>
        <?php endif; ?>

        <?php if ($types && !is_wp_error($types)) : ?>
            <span class="em-meta-types">
                <?php
                // wp_list_pluck extracts the 'name' from each term object
                // implode joins them with commas
                echo esc_html(implode(', ', wp_list_pluck($types, 'name')));
                ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="em-single-content">
        <?php the_content(); ?>
    </div>

    <?php // Display the RSVP form and participant count ?>
    <?php EM_Notifications::render_rsvp_form(get_the_ID()); ?>

    <a class="em-back-link" href="<?php echo esc_url(get_post_type_archive_link('event')); ?>">
        <?php esc_html_e('Back to Events', 'event-manager'); ?>
    </a>

<?php endwhile; ?>

</div>

<?php
// Load the theme footer
get_footer();
?>
