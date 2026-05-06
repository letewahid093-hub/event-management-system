<?php

/**
 * Theme functions
 */

/* ===============================
   THEME SUPPORT
=================================*/
function hlftom_theme_setup() {
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'hlftom_theme_setup');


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
		'has_archive' => true,
        'publicly_queryable' => true,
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
	$price = get_post_meta($post->ID, '_event_price', true);
	$capacity = get_post_meta($post->ID, '_event_capacity', true);
	?>

	<label>Date:</label><br>
	<input type="date" name="event_date" value="<?php echo esc_attr($date); ?>" />
	<br><br>

	<label>Location:</label><br>
	<input type="text" name="event_location" value="<?php echo esc_attr($location); ?>" />
	<br><br>

	<label>Price:</label><br>
	<input type="number" name="event_price" value="<?php echo esc_attr($price); ?>" />
	<br><br>

	<label>Capacity:</label><br>
	<input type="number" name="event_capacity" value="<?php echo esc_attr($capacity); ?>" />

	<?php
}


/* ===============================
   SAVE META DATA
=================================*/
function hlftom_save_event_meta($post_id) {

	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

	if (!empty($_POST['event_date'])) {
		update_post_meta($post_id, '_event_date', sanitize_text_field($_POST['event_date']));
	}

	if (!empty($_POST['event_location'])) {
		update_post_meta($post_id, '_event_location', sanitize_text_field($_POST['event_location']));
	}

	if (!empty($_POST['event_price'])) {
		update_post_meta($post_id, '_event_price', sanitize_text_field($_POST['event_price']));
	}

	if (!empty($_POST['event_capacity'])) {
		update_post_meta($post_id, '_event_capacity', sanitize_text_field($_POST['event_capacity']));
	}
}
add_action('save_post', 'hlftom_save_event_meta');


/* ===============================
   REGISTRATION SYSTEM
=================================*/
function save_event_registration() {

	if (
		isset($_POST['name']) &&
		isset($_POST['email']) &&
		isset($_POST['event_id'])
	) {

		global $wpdb;
		$table = $wpdb->prefix . 'event_registrations';

		$name = sanitize_text_field($_POST['name']);
		$email = sanitize_email($_POST['email']);
		$event_id = intval($_POST['event_id']);

		$exists = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(*) FROM $table WHERE email = %s AND event_id = %d",
				$email,
				$event_id
			)
		);

		if ($exists == 0) {

			$wpdb->insert($table, array(
				'event_id' => $event_id,
				'name'     => $name,
				'email'    => $email
			));

			echo "<p class='event-form-success'>Registration successful!</p>";

		} else {
			echo "<p class='event-form-error'>You already registered for this event!</p>";
		}
	}
}
add_action('init', 'save_event_registration');


/* ===============================
   CREATE DATABASE TABLE
=================================*/
function create_registration_table() {

	global $wpdb;
	$table = $wpdb->prefix . 'event_registrations';

	$charset_collate = $wpdb->get_charset_collate();

	$sql = "CREATE TABLE $table (
		id INT AUTO_INCREMENT PRIMARY KEY,
		event_id INT,
		name VARCHAR(100),
		email VARCHAR(100)
	) $charset_collate;";

	require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
	dbDelta($sql);
}
add_action('init', 'create_registration_table');


/* ===============================
   STYLES
=================================*/
function event_theme_styles() {
    wp_enqueue_style(
        'main-style',
        get_stylesheet_uri(),
        array(),
        time()
    );
}
add_action('wp_enqueue_scripts', 'event_theme_styles');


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
   AUTO CREATE PAGES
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