<?php get_header(); ?>

<h1>Our Projects</h1>

<?php
if ( have_posts() ) :

    while ( have_posts() ) : the_post();
?>

        <h2><?php the_title(); ?></h2>
        <p><?php the_content(); ?></p>

<?php
    endwhile;

else :
    echo "No Projects found";

endif;
?>

<?php get_footer(); ?>