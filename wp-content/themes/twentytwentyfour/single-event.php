<?php get_header(); ?>

<div class="event-page">

    <?php if ( has_post_thumbnail() ) : ?>
        <div class="event-image">
            <?php the_post_thumbnail('large'); ?>
        </div>
    <?php endif; ?>

    <h1><?php the_title(); ?></h1>

    <?php
    $date = get_post_meta(get_the_ID(), '_event_date', true);
    $location = get_post_meta(get_the_ID(), '_event_location', true);
    ?>

    <p>📅 <?php echo $date; ?></p>
    <p>📍 <?php echo $location; ?></p>

    <div class="event-content">
        <?php the_content(); ?>
    </div>

    <h3>Register</h3>

    <form method="post" class="event-form">
        <input type="hidden" name="event_id" value="<?php echo get_the_ID(); ?>">

        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>

        <button type="submit">Register</button>
    </form>

</div>

<?php get_footer(); ?>