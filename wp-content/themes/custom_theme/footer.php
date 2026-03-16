<footer class="site-footer">

<div class="footer-container">

<!-- Column 1 : Logo + Description -->
<div class="footer-column footer-about">

<div class="footer-logo">

<img src="<?php echo get_template_directory_uri(); ?>/images/wordpress.png" alt="logo">

<h2><?php bloginfo('name'); ?></h2>

</div>

<p>
CodingNepal is a blog dedicated to providing valuable and informative
content about web development technologies such as HTML, CSS,
JavaScript, and WordPress.
</p>

</div>


<!-- Column 2 : About Links -->

<div class="footer-column">

<h3>ABOUT US</h3>

<ul>

<li><a href="#">Blog</a></li>
<li><a href="#">Services</a></li>
<li><a href="#">Projects</a></li>
<li><a href="#">Contact</a></li>

</ul>

</div>


<!-- Column 3 : Social Links -->

<div class="footer-column">

<h3>FOLLOW US</h3>

<div class="social-icons">

<a href="#">F</a>
<a href="#">I</a>
<a href="#">M</a>
<a href="#">Y</a>

</div>

</div>

</div>


<div class="footer-bottom">

<p>
Copyright © <?php echo date("Y"); ?> <?php bloginfo('name'); ?>
</p>

</div>

</footer>

<?php wp_footer(); ?>

</body>
</html>