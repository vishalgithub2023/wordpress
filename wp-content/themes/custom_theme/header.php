<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>

<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">

<?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<header class="site-header">

<div class="header-container">

<!-- Site Logo / Title -->
<div class="site-branding">

<h1 class="site-title">
<a href="<?php echo home_url(); ?>">
<?php bloginfo('name'); ?>
</a>
</h1>

<p class="site-description">
<?php bloginfo('description'); ?>
</p>

</div>

<!-- Navigation -->
<nav class="main-navigation">

<?php
wp_nav_menu(array(
'theme_location' => 'primary-menu',
'menu_class' => 'nav-menu',
'container' => false
));
?>

</nav>

</div>

</header>

<div class="container">