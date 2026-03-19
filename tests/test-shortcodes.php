<?php
/**
 * Tests for the [events] shortcode.
 *
 * @package Event_Manager
 */

class Test_EM_Shortcodes extends WP_UnitTestCase {

    /**
     * Test that the shortcode is registered.
     */
    public function test_shortcode_exists() {
        $this->assertTrue( shortcode_exists( 'events' ) );
    }

    /**
     * Test shortcode returns HTML with events.
     */
    public function test_shortcode_output_with_events() {
        $post_id = $this->factory->post->create([
            'post_type'   => 'event',
            'post_title'  => 'Shortcode Test Event',
            'post_status' => 'publish',
        ]);
        update_post_meta( $post_id, '_em_event_date', '2026-08-01' );

        // Clear any cached transient
        EM_Shortcodes::flush_cache();

        $output = do_shortcode( '[events]' );

        $this->assertStringContainsString( 'em-event-list', $output );
        $this->assertStringContainsString( 'Shortcode Test Event', $output );
        $this->assertStringContainsString( '2026-08-01', $output );
    }

    /**
     * Test shortcode with no events shows "not found" message.
     */
    public function test_shortcode_output_empty() {
        EM_Shortcodes::flush_cache();

        $output = do_shortcode( '[events]' );
        $this->assertStringContainsString( 'No events found.', $output );
    }

    /**
     * Test shortcode respects posts_per_page attribute.
     */
    public function test_shortcode_posts_per_page() {
        for ( $i = 0; $i < 5; $i++ ) {
            $pid = $this->factory->post->create([
                'post_type'   => 'event',
                'post_status' => 'publish',
            ]);
            update_post_meta( $pid, '_em_event_date', '2026-09-0' . ( $i + 1 ) );
        }

        EM_Shortcodes::flush_cache();

        $output = do_shortcode( '[events posts_per_page="2"]' );
        // Count how many event cards are rendered
        $count = substr_count( $output, 'em-event-card' );
        $this->assertEquals( 2, $count );
    }

    /**
     * Test shortcode filters by taxonomy type attribute.
     */
    public function test_shortcode_type_filter() {
        $concert_id = $this->factory->post->create([
            'post_type'   => 'event',
            'post_title'  => 'My Concert',
            'post_status' => 'publish',
        ]);
        update_post_meta( $concert_id, '_em_event_date', '2026-10-01' );
        wp_set_object_terms( $concert_id, 'concert', 'event_type' );

        $workshop_id = $this->factory->post->create([
            'post_type'   => 'event',
            'post_title'  => 'My Workshop',
            'post_status' => 'publish',
        ]);
        update_post_meta( $workshop_id, '_em_event_date', '2026-10-02' );
        wp_set_object_terms( $workshop_id, 'workshop', 'event_type' );

        EM_Shortcodes::flush_cache();

        $output = do_shortcode( '[events type="concert"]' );

        $this->assertStringContainsString( 'My Concert', $output );
        $this->assertStringNotContainsString( 'My Workshop', $output );
    }

    /**
     * Test that the transient cache is created after first render.
     */
    public function test_transient_cache_is_set() {
        EM_Shortcodes::flush_cache();

        do_shortcode( '[events]' );

        $cache_key = 'em_events_' . md5( wp_json_encode([
            'type'           => '',
            'posts_per_page' => '6',
        ]));

        $cached = get_transient( $cache_key );
        $this->assertNotFalse( $cached );
    }

    /**
     * Test that flush_cache clears transients.
     */
    public function test_flush_cache() {
        do_shortcode( '[events]' );
        EM_Shortcodes::flush_cache();

        $cache_key = 'em_events_' . md5( wp_json_encode([
            'type'           => '',
            'posts_per_page' => '6',
        ]));

        $cached = get_transient( $cache_key );
        $this->assertFalse( $cached );
    }
}
