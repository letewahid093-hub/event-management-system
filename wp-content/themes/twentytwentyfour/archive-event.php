<?php get_header(); ?>

<h1>All Events</h1>

<div class="grid">

<?php while (have_posts()) : the_post(); ?>

    <div class="card">
        <h2><?php the_title(); ?></h2>

        <?php
        $date = get_post_meta(get_the_ID(), '_event_date', true);
        $location = get_post_meta(get_the_ID(), '_event_location', true);
        ?>

        <p>📅 <?php echo $date; ?></p>
        <p>📍 <?php echo $location; ?></p>

       <a class="event-btn" href="<?php echo esc_url(get_permalink()); ?>">
    View Event
</a>
    </div>

<?php endwhile; ?>

</div>

<?php get_footer(); ?>