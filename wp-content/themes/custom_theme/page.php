<?php get_header(); ?>

<main class="site-main">

<?php

if(have_posts()) :

while(have_posts()) : the_post(); ?>

<article>

<h1 class="page-title"><?php the_title(); ?></h1>

<div class="page-content">
<?php the_content(); ?>
</div>

<?php

/* Show API data only on contact page */

if(is_page('contact')){

/* Get current page from URL */
$page = isset($_GET['pg']) ? intval($_GET['pg']) : 1;

/* Fetch posts for that page */
$posts = get_posts_from_api($page,10);

?>

<h2>Posts From API</h2>

<table class="api-table">

<thead>
<tr>
<th>ID</th>
<th>Title</th>
<th>Body</th>
</tr>
</thead>

<tbody>

<?php foreach($posts as $post) : ?>

<tr>

<td><?php echo $post->id; ?></td>

<td><?php echo $post->title; ?></td>

<td><?php echo $post->body; ?></td>

</tr>

<?php endforeach; ?>

</tbody>

</table>
<!-- Pagination Buttons -->
<div class="pagination">

<?php if($page > 1): ?>
<a href="?pg=<?php echo $page-1; ?>">Previous</a>
<?php endif; ?>

<span>Page <?php echo $page; ?></span>

<a href="?pg=<?php echo $page+1; ?>">Next</a>

</div>
<?php
}
?>

</article>

<?php

endwhile;

endif;

?>

</main>

<?php get_footer(); ?>