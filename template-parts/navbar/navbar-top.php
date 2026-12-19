

<?php do_action('orbital_before_navbar'); ?>

<header class="site-header<?php if (orbital_customize_option('orbital_layout_menu_orbital')) {
	echo ' with-header';
	} ?> <?php if (get_header_image()) {
		echo 'center-navbar';
	} ?>">
	<div class="container">

		<?php if (! get_header_image()) : ?>
			<div class="site-logo">

				<?php
				if (has_custom_logo()) {
					orbital_the_custom_logo();
				} else { ?>
					<a href="<?php echo esc_url(home_url()); ?>"><?php bloginfo('name'); ?></a>
				<?php }  ?>

			</div>

		<?php endif; ?>

		<?php if (has_nav_menu('primary')) : ?>
			<nav class="site-navbar site-navbar-right">
				<?php
				wp_nav_menu(array(
					'theme_location' => 'primary',
					'container' => false,
					'fallback_cb' => 'orbital_default_menu',
					'items_wrap' => '<ul>%3$s</ul>', ));
					?>
				<?php if (orbital_customize_option('orbital_layout_search_navbar')) { ?>
					<div class="site-search">
						<script>
							function orbital_expand_navbar() {

								var element = document.getElementById("search-navbar");

								if (element.classList.contains('expand-searchform')) {
									element.classList.remove("expand-searchform");
									return;
								} else {
									element.classList.add("expand-searchform");
									document.getElementById("search-input").focus();
								}

							}
						</script>
						<a href="#" onclick="orbital_expand_navbar()" class="text-center"><img alt="<?php esc_html_e('Search', 'orbital') ?>" width="20" height="20" src="<?php echo get_template_directory_uri(); ?>/assets/images/icons/search.svg"></a> 
					</div>
				<?php } ?>
			</nav>
			
			<div class="site-trigger">
				<a class="site-nav-trigger">
					<span></span>
				</a>
			</div>

		<?php endif; ?>
	</div>
</header>

	<?php do_action('orbital_after_navbar'); ?>


