<?php
/*
Template Name: Events Page
*/
get_header();
?>

<h1 style="text-align:center;">All Events</h1>

<div class="events-container">

<?php
$args = array(
    'post_type' => 'event',
    'posts_per_page' => -1,
    'orderby' => 'meta_value',
    'meta_key' => '_event_date',
    'order' => 'ASC'
);

$query = new WP_Query($args);

if ($query->have_posts()) :

    while ($query->have_posts()) : $query->the_post();

        $date = get_post_meta(get_the_ID(), '_event_date', true);
        $location = get_post_meta(get_the_ID(), '_event_location', true);
?>

    <div class="event-card">

        <!-- IMAGE FIX -->
       <?php if ( has_post_thumbnail() ) : ?>
    <?php the_post_thumbnail('medium'); ?>
<?php endif; ?>
        <p>📅 <strong>Date:</strong> <?php echo esc_html($date); ?></p>
        <p>📍 <strong>Location:</strong> <?php echo esc_html($location); ?></p>

        <div><?php the_content(); ?></div>

        <a class="event-btn" href="<?php echo esc_url(get_permalink()); ?>">
            View Event
        </a>

    </div>

<?php
    endwhile;

    wp_reset_postdata();

else :
    echo "<p style='text-align:center;'>No events found</p>";
endif;
?>

</div>

<?php get_footer(); ?>