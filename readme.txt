
== Description ==

Event Manager adds a full event management system to WordPress:

- **Custom Post Type** "Event" with a "Event Type" taxonomy (hierarchical)
- **Admin meta boxes** for event date and location, with custom sortable columns
- **Front-end templates** for single events and archive listing
- **[events] shortcode** to embed event lists anywhere (supports `type` and `posts_per_page` attributes)
- **Filtering** by event type, date range, and keyword search on the archive page
- **Email notifications** to admin on event publish/update/trash
- **RSVP system** with confirmation emails to attendees and admin
- **REST API** custom fields: event_date, event_location, event_types, rsvp_count
- **i18n ready** with .pot file generated via `wp i18n make-pot`
- **Transient caching** on shortcode queries, auto-flushed on event save/delete
- **Security**: nonce verification, capability checks, input sanitization, output escaping

== Installation ==

1. Clone or copy the plugin folder into `wp-content/plugins/`
2. Activate via WP Admin > Plugins, or run `wp plugin activate event-manager`
3. Go to Settings > Permalinks and click "Save" to flush rewrite rules

Or generate from scratch with WP-CLI:
`wp scaffold plugin event-manager --activate`

== Usage ==

= Shortcode =
- `[events]` — displays up to 6 upcoming events
- `[events type="concert"]` — filter by event type slug
- `[events posts_per_page="3"]` — limit number of events shown

= REST API =
Events are available at `/wp-json/wp/v2/event` with custom fields included in the response.

= Filters =
The archive page at `/events/` includes a filter form (type, date range, keyword).

== File Structure ==

event-manager.php              — Main plugin entry point
includes/class-em-cpt.php      — CPT + taxonomy registration
includes/class-em-admin.php    — Meta boxes, columns, save logic
includes/class-em-templates.php — Template routing + CSS enqueue
includes/class-em-shortcodes.php — [events] shortcode with caching
includes/class-em-filters.php  — Archive filter form + query modification
includes/class-em-notifications.php — Email notifications + RSVP
includes/class-em-rest.php     — REST API custom fields
templates/single-event.php     — Single event template
templates/archive-event.php    — Event archive template
assets/css/event-manager.css   — Front-end styles
languages/event-manager.pot    — Translation template
tests/                         — PHPUnit test files

== Running Tests ==

1. Set up the WP test suite:
   `bash bin/install-wp-tests.sh <db_name> <db_user> <db_pass> localhost latest`
2. Run: `phpunit`

== Changelog ==

= 0.1.0 =
* Registered "Event" CPT and "Event Type" taxonomy
* Meta boxes (date, location) with nonce + capability checks
* Custom admin columns (date, location) with sortable date
* Front-end templates (single + archive) with CSS
* [events] shortcode with type filter and transient caching
* Archive filter form (type, date range, keyword search)
* Email notifications on event status changes
* RSVP system with confirmation emails
* REST API fields (date, location, types, rsvp_count)
* i18n: all strings wrapped, .pot file generated
* PHPUnit tests for CPT, admin, REST API, and shortcodes
