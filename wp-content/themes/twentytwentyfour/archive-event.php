<?php get_header(); ?>

<h1 style="text-align:center;">All Events</h1>

<div class="events-container">

<?php
if (have_posts()) :

    while (have_posts()) : the_post();

        $date = get_post_meta(get_the_ID(), '_event_date', true);
        $location = get_post_meta(get_the_ID(), '_event_location', true);
?>

    <div class="event-card">

        <?php if (has_post_thumbnail()) {
            the_post_thumbnail('medium');
        } ?>

        <h2><?php the_title(); ?></h2>

        <p>📅 <?php echo esc_html($date); ?></p>
        <p>📍 <?php echo esc_html($location); ?></p>

        <a href="<?php the_permalink(); ?>">View Event</a>

    </div>

<?php
    endwhile;

else :
    echo "<p>No events found</p>";
endif;
?>

</div>

<?php get_footer(); ?>