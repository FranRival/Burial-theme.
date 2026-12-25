<?php
/**
 * Hero de portada (ver inc/hero.php)
 *
 * @package WordPress
 * @subpackage Orbital
 */

if (!function_exists('orbital_hero_is_active') || !orbital_hero_is_active()) {
	return;
}

$hero = orbital_hero_config();
$tag = is_home() ? 'h1' : 'h2'; // evita un segundo h1 si la portada es una pagina estatica
?>
<section class="hf">
	<div class="hf-in">
		<div class="hf-copy">
			<p class="hf-eyebrow"><?php echo esc_html($hero['eyebrow']); ?></p>
			<<?php echo $tag; ?> class="hf-title"><?php echo esc_html($hero['title']); ?></<?php echo $tag; ?>>
			<p class="hf-text"><?php echo esc_html($hero['text']); ?></p>
			<div class="hf-cta">
				<a class="hf-btn" href="<?php echo esc_url($hero['btn1'][1]); ?>"><?php echo esc_html($hero['btn1'][0]); ?></a>
				<a class="hf-btn alt" href="<?php echo esc_url($hero['btn2'][1]); ?>"><?php echo esc_html($hero['btn2'][0]); ?></a>
			</div>
		</div>
		<img class="hf-img" src="<?php echo esc_url($hero['image']); ?>" width="<?php echo (int) $hero['width']; ?>" height="<?php echo (int) $hero['height']; ?>" alt="" fetchpriority="high" decoding="async">
	</div>
</section>
