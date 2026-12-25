<?php
/**
 * Miniaturas externas: usa una URL guardada en un campo personalizado como
 * imagen destacada, SIN descargarla a la Biblioteca de medios.
 *
 * Uso con WP All Import (seccion "Custom Fields"):
 *   Name:  external_thumb
 *   Value: {thumb[1]}
 * y deja vacia la seccion "Images" (asi no descarga nada).
 *
 * Todas las plantillas del tema que usan has_post_thumbnail(),
 * the_post_thumbnail() o get_the_post_thumbnail_url() funcionan sin cambios.
 * Si un post tiene una imagen destacada real, esa tiene prioridad.
 *
 * @package WordPress
 * @subpackage Orbital
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!defined('ORBITAL_EXT_THUMB_KEY')) {
    define('ORBITAL_EXT_THUMB_KEY', 'external_thumb');
}

// ID "falso" = BASE + ID del post. Nunca choca con un adjunto real.
if (!defined('ORBITAL_EXT_THUMB_BASE')) {
    define('ORBITAL_EXT_THUMB_BASE', 2000000000);
}

/**
 * URL externa (http/https) del post, o '' si no tiene.
 */
function orbital_ext_thumb_url($post = null) {
    $post = get_post($post);
    if (!$post) {
        return '';
    }
    $url = get_post_meta($post->ID, ORBITAL_EXT_THUMB_KEY, true);
    if (!is_string($url) || $url === '') {
        return '';
    }
    return esc_url_raw(trim($url), array('http', 'https'));
}

/**
 * get_post_thumbnail_id(): si no hay imagen real, devuelve el ID falso.
 */
function orbital_ext_thumb_id($thumbnail_id, $post = null) {
    if ($thumbnail_id) {
        return $thumbnail_id;
    }
    $post = get_post($post);
    if ($post && orbital_ext_thumb_url($post) !== '') {
        return ORBITAL_EXT_THUMB_BASE + (int) $post->ID;
    }
    return $thumbnail_id;
}
add_filter('post_thumbnail_id', 'orbital_ext_thumb_id', 10, 2);

/**
 * has_post_thumbnail() -> true cuando hay URL externa.
 */
function orbital_ext_has_thumb($has_thumbnail, $post = null) {
    return $has_thumbnail || orbital_ext_thumb_url($post) !== '';
}
add_filter('has_post_thumbnail', 'orbital_ext_has_thumb', 10, 2);

/**
 * get_the_post_thumbnail_url() y similares: resuelve el ID falso a la URL.
 */
function orbital_ext_thumb_downsize($out, $attachment_id, $size) {
    $attachment_id = (int) $attachment_id;
    if ($attachment_id < ORBITAL_EXT_THUMB_BASE) {
        return $out;
    }
    $url = orbital_ext_thumb_url($attachment_id - ORBITAL_EXT_THUMB_BASE);
    return $url !== '' ? array($url, 0, 0, false) : $out;
}
add_filter('image_downsize', 'orbital_ext_thumb_downsize', 10, 3);

/**
 * the_post_thumbnail() / get_the_post_thumbnail(): markup propio, ligero.
 */
function orbital_ext_thumb_html($html, $post_id, $thumbnail_id, $size, $attr) {
    $thumbnail_id = (int) $thumbnail_id;
    if ($thumbnail_id && $thumbnail_id < ORBITAL_EXT_THUMB_BASE) {
        return $html; // imagen destacada real
    }
    $url = orbital_ext_thumb_url($post_id);
    if ($url === '') {
        return $html;
    }

    $attr = wp_parse_args($attr, array('class' => '', 'alt' => ''));
    $size_name = is_array($size) ? implode('x', array_map('intval', $size)) : (string) $size;
    $class = 'attachment-' . sanitize_html_class($size_name) . ' wp-post-image ' . $attr['class'];
    $class = trim(preg_replace('/(^|\s)lazy(?=\s|$)/', ' ', $class)); // 'lazy' del tema necesita data-src
    $alt = $attr['alt'] !== '' ? $attr['alt'] : get_the_title($post_id);

    return sprintf(
        '<img src="%s" class="%s" alt="%s" loading="%s" decoding="async">',
        esc_url($url),
        esc_attr($class),
        esc_attr($alt),
        is_singular() ? 'eager' : 'lazy'
    );
}
add_filter('post_thumbnail_html', 'orbital_ext_thumb_html', 10, 5);
