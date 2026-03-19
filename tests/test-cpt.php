<?php
/**
 * Tests for Custom Post Type and Taxonomy registration.
 *
 * @package Event_Manager
 */

class Test_EM_CPT extends WP_UnitTestCase {

    /**
     * Test that the 'event' post type is registered.
     */
    public function test_event_post_type_exists() {
        $this->assertTrue( post_type_exists( 'event' ) );
    }

    /**
     * Test that the event post type is public and has an archive.
     */
    public function test_event_post_type_args() {
        $pt = get_post_type_object( 'event' );

        $this->assertTrue( $pt->public );
        $this->assertTrue( $pt->has_archive );
        $this->assertTrue( $pt->show_in_rest );
        $this->assertEquals( 'dashicons-calendar-alt', $pt->menu_icon );
    }

    /**
     * Test that the event post type supports the right fields.
     */
    public function test_event_post_type_supports() {
        $this->assertTrue( post_type_supports( 'event', 'title' ) );
        $this->assertTrue( post_type_supports( 'event', 'editor' ) );
        $this->assertTrue( post_type_supports( 'event', 'excerpt' ) );
        $this->assertTrue( post_type_supports( 'event', 'thumbnail' ) );
        $this->assertFalse( post_type_supports( 'event', 'comments' ) );
    }

    /**
     * Test that the 'event_type' taxonomy is registered.
     */
    public function test_event_type_taxonomy_exists() {
        $this->assertTrue( taxonomy_exists( 'event_type' ) );
    }

    /**
     * Test that the taxonomy is hierarchical and attached to events.
     */
    public function test_event_type_taxonomy_args() {
        $tax = get_taxonomy( 'event_type' );

        $this->assertTrue( $tax->hierarchical );
        $this->assertTrue( $tax->public );
        $this->assertTrue( $tax->show_in_rest );
        $this->assertContains( 'event', $tax->object_type );
    }

    /**
     * Test creating an event post.
     */
    public function test_can_create_event() {
        $post_id = $this->factory->post->create([
            'post_type'  => 'event',
            'post_title' => 'Test Event',
        ]);

        $this->assertIsInt( $post_id );
        $this->assertEquals( 'event', get_post_type( $post_id ) );
        $this->assertEquals( 'Test Event', get_the_title( $post_id ) );
    }

    /**
     * Test assigning a taxonomy term to an event.
     */
    public function test_can_assign_event_type() {
        $post_id = $this->factory->post->create([ 'post_type' => 'event' ]);
        wp_set_object_terms( $post_id, 'Concert', 'event_type' );

        $terms = get_the_terms( $post_id, 'event_type' );
        $this->assertCount( 1, $terms );
        $this->assertEquals( 'Concert', $terms[0]->name );
    }
}
