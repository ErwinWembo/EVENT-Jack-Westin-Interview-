<?php
// Load theme header
get_header();
?>

<div class="em-archive">

    <h1 class="em-archive-title"><?php esc_html_e('Events', 'event-manager'); ?></h1>

    <?php // Render the filter/search form (type dropdown, date range, keyword) ?>
    <?php EM_Filters::render_filter_form(); ?>

    <?php if (have_posts()) : ?>

        <div class="em-event-list">

        <?php while (have_posts()) : the_post();
            $date     = get_post_meta(get_the_ID(), '_em_event_date', true);
            $location = get_post_meta(get_the_ID(), '_em_event_location', true);
            $types    = get_the_terms(get_the_ID(), 'event_type');
        ?>

            <article class="em-event-card">
                <h2 class="em-card-title">
                    <a href="<?php the_permalink(); ?>">
                        <?php the_title(); ?>
                    </a>
                </h2>

                <div class="em-card-meta">
                    <?php if ($date) : ?>
                        <span class="em-meta-date"><?php echo esc_html($date); ?></span>
                    <?php endif; ?>

                    <?php if ($location) : ?>
                        <span class="em-meta-location"><?php echo esc_html($location); ?></span>
                    <?php endif; ?>

                    <?php if ($types && !is_wp_error($types)) : ?>
                        <span class="em-meta-types">
                            <?php echo esc_html(implode(', ', wp_list_pluck($types, 'name'))); ?>
                        </span>
                    <?php endif; ?>
                </div>

                <div class="em-card-excerpt">
                    <?php the_excerpt(); ?>
                </div>
            </article>

        <?php endwhile; ?>

        </div>

    <?php else : ?>
        <p><?php esc_html_e('No events found.', 'event-manager'); ?></p>
    <?php endif; ?>

</div>

<?php
// Load theme footer
get_footer();
?>
