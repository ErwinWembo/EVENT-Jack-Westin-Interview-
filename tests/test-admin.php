<?php
/**
 * Tests for admin meta boxes and meta save/retrieve.
 *
 * @package Event_Manager
 */

class Test_EM_Admin extends WP_UnitTestCase {

    /**
     * Test saving and retrieving event date meta.
     */
    public function test_save_event_date() {
        $post_id = $this->factory->post->create([ 'post_type' => 'event' ]);

        update_post_meta( $post_id, '_em_event_date', '2026-06-15' );
        $date = get_post_meta( $post_id, '_em_event_date', true );

        $this->assertEquals( '2026-06-15', $date );
    }

    /**
     * Test saving and retrieving event location meta.
     */
    public function test_save_event_location() {
        $post_id = $this->factory->post->create([ 'post_type' => 'event' ]);

        update_post_meta( $post_id, '_em_event_location', 'Paris, France' );
        $location = get_post_meta( $post_id, '_em_event_location', true );

        $this->assertEquals( 'Paris, France', $location );
    }

    /**
     * Test that empty meta returns empty string.
     */
    public function test_empty_meta_returns_empty() {
        $post_id = $this->factory->post->create([ 'post_type' => 'event' ]);

        $date     = get_post_meta( $post_id, '_em_event_date', true );
        $location = get_post_meta( $post_id, '_em_event_location', true );

        $this->assertEmpty( $date );
        $this->assertEmpty( $location );
    }

    /**
     * Test that date validation rejects bad formats.
     */
    public function test_date_format_validation() {
        $valid   = preg_match( '/^\d{4}-\d{2}-\d{2}$/', '2026-06-15' );
        $invalid = preg_match( '/^\d{4}-\d{2}-\d{2}$/', 'not-a-date' );

        $this->assertEquals( 1, $valid );
        $this->assertEquals( 0, $invalid );
    }

    /**
     * Test that custom columns are registered.
     */
    public function test_add_columns() {
        $columns = EM_Admin::add_columns([
            'cb'    => '<input type="checkbox" />',
            'title' => 'Title',
            'date'  => 'Date',
        ]);

        $this->assertArrayHasKey( 'em_date', $columns );
        $this->assertArrayHasKey( 'em_location', $columns );
    }

    /**
     * Test that custom columns appear after title.
     */
    public function test_columns_order() {
        $columns = EM_Admin::add_columns([
            'cb'    => '<input type="checkbox" />',
            'title' => 'Title',
            'date'  => 'Date',
        ]);

        $keys = array_keys( $columns );
        $title_pos    = array_search( 'title', $keys );
        $em_date_pos  = array_search( 'em_date', $keys );

        $this->assertGreaterThan( $title_pos, $em_date_pos );
    }

    /**
     * Test sortable columns include event date.
     */
    public function test_sortable_columns() {
        $columns = EM_Admin::sortable_columns([]);
        $this->assertArrayHasKey( 'em_date', $columns );
    }
}
