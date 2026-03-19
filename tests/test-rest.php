<?php
/**
 * Tests for REST API custom fields.
 *
 * @package Event_Manager
 */

class Test_EM_Rest extends WP_UnitTestCase {

    /**
     * Test get_event_date callback returns correct value.
     */
    public function test_get_event_date() {
        $post_id = $this->factory->post->create([ 'post_type' => 'event' ]);
        update_post_meta( $post_id, '_em_event_date', '2026-07-20' );

        $result = EM_Rest::get_event_date([ 'id' => $post_id ]);
        $this->assertEquals( '2026-07-20', $result );
    }

    /**
     * Test get_event_date returns empty string when no date set.
     */
    public function test_get_event_date_empty() {
        $post_id = $this->factory->post->create([ 'post_type' => 'event' ]);

        $result = EM_Rest::get_event_date([ 'id' => $post_id ]);
        $this->assertEquals( '', $result );
    }

    /**
     * Test get_event_location callback.
     */
    public function test_get_event_location() {
        $post_id = $this->factory->post->create([ 'post_type' => 'event' ]);
        update_post_meta( $post_id, '_em_event_location', 'London, UK' );

        $result = EM_Rest::get_event_location([ 'id' => $post_id ]);
        $this->assertEquals( 'London, UK', $result );
    }

    /**
     * Test get_event_types returns term names.
     */
    public function test_get_event_types() {
        $post_id = $this->factory->post->create([ 'post_type' => 'event' ]);
        wp_set_object_terms( $post_id, [ 'Workshop', 'Meetup' ], 'event_type' );

        $result = EM_Rest::get_event_types([ 'id' => $post_id ]);
        $this->assertIsArray( $result );
        $this->assertContains( 'Workshop', $result );
        $this->assertContains( 'Meetup', $result );
    }

    /**
     * Test get_event_types returns empty array when no terms.
     */
    public function test_get_event_types_empty() {
        $post_id = $this->factory->post->create([ 'post_type' => 'event' ]);

        $result = EM_Rest::get_event_types([ 'id' => $post_id ]);
        $this->assertIsArray( $result );
        $this->assertEmpty( $result );
    }

    /**
     * Test get_rsvp_count with no RSVPs.
     */
    public function test_get_rsvp_count_zero() {
        $post_id = $this->factory->post->create([ 'post_type' => 'event' ]);

        $result = EM_Rest::get_rsvp_count([ 'id' => $post_id ]);
        $this->assertEquals( 0, $result );
    }

    /**
     * Test get_rsvp_count with RSVPs.
     */
    public function test_get_rsvp_count() {
        $post_id = $this->factory->post->create([ 'post_type' => 'event' ]);
        update_post_meta( $post_id, '_em_rsvps', [
            [ 'name' => 'Alice', 'email' => 'alice@test.com' ],
            [ 'name' => 'Bob',   'email' => 'bob@test.com' ],
        ]);

        $result = EM_Rest::get_rsvp_count([ 'id' => $post_id ]);
        $this->assertEquals( 2, $result );
    }
}
