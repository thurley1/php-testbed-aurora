<?php
/**
 * Plugin Name: Aurora Events
 * Description: A classic procedural WordPress plugin — registers a custom post type and filters content.
 * Version: 1.2.0
 * Author: Aurora
 */

if (!defined('ABSPATH')) {
    exit;
}

require_once __DIR__ . '/includes/render.php';

add_action('init', 'aurora_events_register_type');
add_action('wp_enqueue_scripts', 'aurora_events_assets');
add_filter('the_content', 'aurora_events_append_schedule');

function aurora_events_register_type()
{
    register_post_type('aurora_event', [
        'public'   => true,
        'label'    => 'Events',
        'supports' => ['title', 'editor', 'thumbnail'],
    ]);
}

function aurora_events_assets()
{
    wp_enqueue_style('aurora-events', plugins_url('assets/events.css', __FILE__));
}

/**
 * Branchy content filter so the plugin has a non-trivial procedural function to measure.
 */
function aurora_events_append_schedule($content)
{
    if (!is_singular('aurora_event')) {
        return $content;
    }
    $when = get_post_meta(get_the_ID(), 'event_date', true);
    if (empty($when)) {
        return $content;
    } elseif (strtotime($when) < time()) {
        $badge = '<span class="past">Past event</span>';
    } else {
        $badge = '<span class="upcoming">Upcoming</span>';
    }
    return $content . aurora_events_render_badge($badge);
}
