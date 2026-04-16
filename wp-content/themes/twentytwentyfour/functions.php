<?php
/**
 * Theme functions
 */

/* ===============================
   EVENTS CUSTOM POST TYPE
=================================*/
function hlftom_create_event_posttype() {

	register_post_type('event', array(

		'labels' => array(
			'name'          => 'Events',
			'singular_name' => 'Event',
			'add_new'       => 'Add Event',
			'add_new_item'  => 'Add New Event',
			'edit_item'     => 'Edit Event',
			'view_item'     => 'View Event',
			'all_items'     => 'All Events'
		),

		'public' => true,

		// 🔥 REQUIRED FOR /events PAGE
		'has_archive' => true,

		// 🔥 FIXED PERMALINK STRUCTURE
		'rewrite' => array(
			'slug' => 'events',
			'with_front' => false
		),

		'show_in_rest' => true,

		'menu_icon' => 'dashicons-calendar',

		'supports' => array('title', 'editor', 'thumbnail')
	));
}
add_action('init', 'hlftom_create_event_posttype');


/* ===============================
   EVENT META BOX
=================================*/
function hlftom_add_event_meta_boxes() {
	add_meta_box(
		'event_details',
		'Event Details',
		'hlftom_event_meta_box_html',
		'event'
	);
}
add_action('add_meta_boxes', 'hlftom_add_event_meta_boxes');

function hlftom_event_meta_box_html($post) {

	$date = get_post_meta($post->ID, '_event_date', true);
	$location = get_post_meta($post->ID, '_event_location', true);
	?>

	<label>Date:</label><br>
	<input type="date" name="event_date" value="<?php echo esc_attr($date); ?>" />
	<br><br>

	<label>Location:</label><br>
	<input type="text" name="event_location" value="<?php echo esc_attr($location); ?>" />

	<?php
}


/* ===============================
   SAVE META DATA
=================================*/
function hlftom_save_event_meta($post_id) {

	// prevent autosave issues
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

	if (!empty($_POST['event_date'])) {
		update_post_meta($post_id, '_event_date', sanitize_text_field($_POST['event_date']));
	}

	if (!empty($_POST['event_location'])) {
		update_post_meta($post_id, '_event_location', sanitize_text_field($_POST['event_location']));
	}
}
add_action('save_post', 'hlftom_save_event_meta');


/* ===============================
   STYLES
=================================*/
function hlftom_load_styles() {
	wp_enqueue_style('event-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts','hlftom_load_styles');


/* ===============================
   NAV MENU
=================================*/
function event_theme_menus() {
	register_nav_menus(array(
		'main-menu' => 'Main Menu'
	));
}
add_action('after_setup_theme', 'event_theme_menus');


/* ===============================
   AUTO CREATE PAGES (RUN ONCE)
=================================*/
function create_default_pages() {

	$pages = array(
		'home'    => 'Home',
		'about'   => 'About',
		'events'  => 'Events',
		'contact' => 'Contact'
	);

	foreach ($pages as $slug => $title) {

		if (!get_page_by_path($slug)) {

			wp_insert_post(array(
				'post_title'   => $title,
				'post_name'    => $slug,
				'post_status'  => 'publish',
				'post_type'    => 'page'
			));
		}
	}
}

add_action('after_switch_theme', 'create_default_pages');
