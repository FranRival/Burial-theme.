<?php
/**
 * Hero de portada (funeraria).
 *
 * - Solo se carga en la portada (is_front_page, sin paginar).
 * - Una sola imagen (SVG ligero) con width/height, sin JS y sin CSS externo:
 *   el CSS va en linea (~1.4 KB) unicamente en esa pagina.
 *
 * Para cambiar textos, enlaces o la imagen edita orbital_hero_config()
 * o usa el filtro 'orbital_hero_config' desde un child theme.
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('orbital_hero_is_active')) :

    function orbital_hero_is_active() {
        return is_front_page() && !is_paged();
    }

endif;

if (!function_exists('orbital_hero_config')) :

    function orbital_hero_config() {
        $tagline = trim(get_bloginfo('description'));
        if ($tagline === '' || stripos($tagline, 'Just another WordPress') !== false) {
            $tagline = 'Servicios funerarios con atención cercana y humana, a cualquier hora del día.';
        }

        $config = array(
            'eyebrow' => get_bloginfo('name'),
            'title'   => 'Acompañamos a tu familia con respeto.',
            'text'    => $tagline,
            'btn1'    => array('Ver servicios', home_url('/servicios/')),
            'btn2'    => array('Contáctanos', home_url('/contacto/')),
            'image'   => get_template_directory_uri() . '/assets/images/hero-funeraria.svg',
            'width'   => 640,
            'height'  => 560,
        );

        return apply_filters('orbital_hero_config', $config);
    }

endif;

if (!function_exists('orbital_hero_css')) :

    function orbital_hero_css() {
        return '.hf{background:#F8F0EC;color:#3F2A22;overflow:hidden}'
            . '.hf-in{max-width:75rem;margin:0 auto;padding:2.5rem 1rem;display:grid;gap:2rem;align-items:center}'
            . '.hf-eyebrow{margin:0 0 1rem;font-size:.8125rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:#7A5446}'
            . '.hf .hf-title{margin:0;color:#3F2A22;font-size:clamp(2.6rem,7.5vw,5.25rem);font-weight:760;line-height:.95;letter-spacing:-.04em}'
            . '.hf-text{margin:1.5rem 0 0;max-width:34ch;font-size:1.15rem;line-height:1.55;color:#7B6258}'
            . '.hf-cta{display:flex;flex-wrap:wrap;gap:.75rem;margin-top:2rem}'
            . '.hf .hf-btn{display:inline-block;padding:.85rem 1.5rem;border-radius:999px;border:2px solid #7A5446;background:#7A5446;color:#FCF8F5;font-weight:700;text-decoration:none;line-height:1.2}'
            . '.hf .hf-btn.alt{background:transparent;color:#3F2A22;border-color:#3F2A22}'
            . '.hf .hf-btn:hover,.hf .hf-btn:focus-visible{background:#3F2A22;border-color:#3F2A22;color:#FCF8F5}'
            . '.hf-img{display:block;width:100%;height:auto}'
            . '@media(min-width:900px){.hf-in{grid-template-columns:.9fr 1.1fr;gap:3rem;padding:4rem 1rem}}';
    }

endif;

if (!function_exists('orbital_hero_enqueue_css')) :

    function orbital_hero_enqueue_css() {
        if (orbital_hero_is_active()) {
            wp_add_inline_style('orbital-style', orbital_hero_css());
        }
    }

endif;
add_action('wp_enqueue_scripts', 'orbital_hero_enqueue_css', 20);
