<?php

$orbital_customizer_defaults = array(
    'orbital_link_color' => '#2196f3',
    'orbital_navbar_background' => '#ffffff',
    'orbital_navbar_link_color' => '#000000',
    'orbital_layout_container' => 52,
    'orbital_layout_relation' => 30,
    'orbital_layout_sidebar_order' => 0,
    'orbital_layout_sidebar_sticky' => false,
    'orbital_layout_menu_orbital' => false,
    'orbital_layout_search_navbar' => false,
    'orbital_seo_analytics' => '',
    'orbital_seo_adsense' => '',
    'orbital_typo_logo' => false,
    'orbital_typo_headings' => false,
    'orbital_typo_body' => false,
    'orbital_loop_columns' => 'column-third',
    'orbital_loop_thumbnail' => true,
    'orbital_loop_excerpt' => true,
    'orbital_loop_excerpt_lenght' => 12,
    'orbital_loop_read_more' => esc_html__('Read more', 'orbital'),
    'orbital_loop_date' => true,
    'orbital_loop_category' => true,
    'orbital_loop_author' => false,
    'orbital_loop_cluster_img_width' => 390,
    'orbital_loop_cluster_img_height' => 200,
    'orbital_advertisment_device' => 'all',
    'orbital_cluster_columns' => 'column-third',
    'orbital_posts_default_thumbnail' => true,
    'orbital_posts_default_related' => true,
    'orbital_posts_show_category' => true,
    'orbital_performance_preload' => '',
    'orbital_performance_preconnect' => '',
    'orbital_performance_prefetch' => '',
    'orbital_performance_render_blocking_css' => false,
    'orbital_performance_render_blocking_js' => false,
    'orbital_performance_render_blocking_jquery' => false,
    'orbital_performance_lazy_load' => false,
    'orbital_quicklink_active' => false,
    'orbital_quicklink_default_urls' => '',
    'orbital_gdpr_general_popup_btn' => __('Guardar configuración', 'orbital'), 
    'orbital_gdpr_general_popup_title' => __('Configuración de Cookies', 'orbital'),
    'orbital_gdpr_general_link' => '#',
    'orbital_gdpr_general_text_link' => __('Lea nuestra política de cookies', 'orbital'),
    'orbital_gdpr_general_btn_settings' => __('Configuración', 'orbital'),
    'orbital_gdpr_general_btn_accept' => __('Aceptar', 'orbital'),
    'orbital_gdpr_general_message' => __('Usamos cookies y otras técnicas de rastreo para mejorar tu experiencia de navegación en nuestra web, para mostrarte contenidos personalizados y anuncios adecuados, para analizar el tráfico en nuestra web y para comprender de donde llegan nuestros visitantes.', 'orbital'),
    'orbital_gdpr_general_active' => false,
    'orbital_gdpr_general_mandatory' => true,
    'orbital_gdpr_functional_code' => '',
    'orbital_gdpr_functional_desc' => __('Estas cookies son utilizadas para proveerte una experiencia más personalizada y recordar tus elecciones en nuestra web.Por ejemplo, podemos utilizar cookies de funcionalidad para recordar tus preferencias de idioma o tus detalles de acceso.', 'orbital'),
    'orbital_gdpr_functional_text' => __('Cookies de funcionalidad', 'orbital'),
    'orbital_gdpr_functional_active' => true,
    'orbital_gdpr_performance_code' => '',
    'orbital_gdpr_performance_desc' => __('Estas cookies son utilizadas para recopilar información, para analizar el tráfico y la forma en que los usuarios utilizan nuestra web.Por ejemplo, estas cookies pueden recopilar datos como cuánto tiempo llevas navegado en nuestro sitio web o qué páginas visitas, cosa que nos ayuda a comprender cómo podemos mejorar nuestra web para ti.La información recopilada con estas cookies de rastreo y rendimiento no identifican a ningún visitante individual.', 'orbital'), 
    'orbital_gdpr_performance_text' => __('Cookies de rastreo y rendimiento', 'orbital'),
    'orbital_gdpr_performance_active' => true,
    'orbital_gdpr_analytics_ads_code' => '',
    'orbital_gdpr_analytics_ads_desc' => __('Estas cookies son utilizadas para enseñarte anuncios que pueden ser interesantes basados en tus costumbres de navegación.Estas cookies, servidas por nuestros proveedores de contenido y/o de publicidad, pueden combinar la información que ellos recogieron de nuestro sitio web con otra información recopilada por ellos en relación con las actividades de su navegador a través de su red de sitios web.Si eliges cancelar o inhabilitar las cookies de seguimiento y publicidad, seguirás viendo anuncios pero estos podrían no ser de tu interés.', 'orbital'),
    'orbital_gdpr_analytics_ads_text' => __('Cookies de seguimiento y publicidad', 'orbital'),
    'orbital_gdpr_analytics_ads_active' => true,
    'orbital_gdpr_other_code' => '',
    'orbital_gdpr_other_desc' => __('Otras cookies no contempladas en los puntos anteriores.', 'orbital'),
    'orbital_gdpr_other_text' => __('Otras Cookies', 'orbital'),
    'orbital_gdpr_other_active' => true,
    'orbital_gdpr_strictly_necessary_code' => '',
    'orbital_gdpr_strictly_necessary_desc' => __('Estos cookies son esenciales para proveerte los servicios disponibles en nuestra web y para permitirte utilizar algunas características de nuestra web.Sin estas cookies, no podemos proveer algunos servicios de nuestro sitio web.', 'orbital'),
    'orbital_gdpr_strictly_necessary_text' => __('Cookies estrictamente necesarias', 'orbital'),
    'orbital_gdpr_strictly_necessary_active' => true,
    'orbital_gdpr_general_position' => 'middle',
    'orbital_gdpr_general_change_position' => 'right'
);

function orbital_customizer_sections() {

    $sections = array(
        //Sections
        array(
            'name' => 'orbital_layout',
            'title' => __('Layout Settings', 'orbital'),
            'description' => __('', 'orbital'),
            'priority' => 1001,
        ),
        array(
            'name' => 'orbital_posts',
            'title' => __('Posts Settings', 'orbital'),
            'description' => __('', 'orbital'),
            'priority' => 1001,
        ),
        array(
            'name' => 'orbital_typo',
            'title' => __('Typography Settings', 'orbital'),
            'description' => __('', 'orbital'),
            'priority' => 1001,
        ),
        array(
            'name' => 'orbital_loop',
            'title' => __('Loops Settings', 'orbital'),
            'description' => __('', 'orbital'),
            'priority' => 1002,
        ),
        array(
            'name' => 'orbital_seo',
            'title' => __('SEO Settings', 'orbital'),
            'description' => __('', 'orbital'),
            'priority' => 1003,
        ),
    );

    return $sections;
}

function orbital_customizer_settings() {
    global $orbital_customizer_defaults;
    $settings = array(
        //
        //  COLORS
        //

        array(
            'name' => 'orbital_link_color',
            'default' => $orbital_customizer_defaults['orbital_link_color'],
            'transport' => 'postMessage',
            'sanitize_callback' => 'orbital_sanitize_hex_color',
        ),
        array(
            'name' => 'orbital_navbar_background',
            'default' => $orbital_customizer_defaults['orbital_navbar_background'],
            'transport' => 'postMessage',
            'sanitize_callback' => 'orbital_sanitize_hex_color',
        ),
        array(
            'name' => 'orbital_navbar_link_color',
            'default' => $orbital_customizer_defaults['orbital_navbar_link_color'],
            'transport' => 'postMessage',
            'sanitize_callback' => 'orbital_sanitize_hex_color',
        ),
        //
        //  LAYOUT SETTINGS
        //
        array(
            'name' => 'orbital_layout_container',
            'default' => $orbital_customizer_defaults['orbital_layout_container'],
            'transport' => 'postMessage',
            'sanitize_callback' => 'orbital_sanitize_number_absint',
        ),
        array(
            'name' => 'orbital_layout_relation',
            'default' => $orbital_customizer_defaults['orbital_layout_relation'],
            'transport' => 'postMessage',
            'sanitize_callback' => 'orbital_sanitize_number_absint',
        ),
        array(
            'name' => 'orbital_layout_sidebar_order',
            'default' => $orbital_customizer_defaults['orbital_layout_sidebar_order'],
            'transport' => 'postMessage',
            'sanitize_callback' => 'orbital_sanitize_number_absint',
        ),
        array(
            'name' => 'orbital_layout_sidebar_sticky',
            'default' => $orbital_customizer_defaults['orbital_layout_sidebar_sticky'],
            'transport' => 'refresh',
            'sanitize_callback' => '',
        ),
        array(
            'name' => 'orbital_layout_search_navbar',
            'default' => $orbital_customizer_defaults['orbital_layout_search_navbar'],
            'transport' => 'refresh',
            'sanitize_callback' => '',
        ),
        array(
            'name' => 'orbital_layout_menu_orbital',
            'default' => $orbital_customizer_defaults['orbital_layout_menu_orbital'],
            'transport' => 'refresh',
            'sanitize_callback' => '',
        ),
        //
        // POSTS SETTINGS
        //
        array(
            'name' => 'orbital_posts_default_thumbnail',
            'default' => $orbital_customizer_defaults['orbital_posts_default_thumbnail'],
            'transport' => 'refresh',
            'sanitize_callback' => '',
        ),
        array(
            'name' => 'orbital_posts_default_related',
            'default' => $orbital_customizer_defaults['orbital_posts_default_related'],
            'transport' => 'refresh',
            'sanitize_callback' => '',
        ),
        array(
            'name' => 'orbital_posts_show_category',
            'default' => $orbital_customizer_defaults['orbital_posts_show_category'],
            'transport' => 'refresh',
            'sanitize_callback' => '',
        ),
       
        //
        // SEO SETTINGS
        //
        array(
            'name' => 'orbital_seo_analytics',
            'default' => $orbital_customizer_defaults['orbital_seo_analytics'],
            'transport' => 'refresh',
            'sanitize_callback' => 'orbital_sanitize_scripts',
        ),
        array(
            'name' => 'orbital_seo_adsense',
            'default' => $orbital_customizer_defaults['orbital_seo_adsense'],
            'transport' => 'refresh',
            'sanitize_callback' => 'orbital_sanitize_scripts',
        ),
        //
        //TYPO SETTINGS
        //
        array(
            'name' => 'orbital_typo_logo',
            'default' => $orbital_customizer_defaults['orbital_typo_logo'],
            'transport' => 'postMessage',
            'sanitize_callback' => 'orbital_sanitize_nohtml',
        ),
        array(
            'name' => 'orbital_typo_headings',
            'default' => $orbital_customizer_defaults['orbital_typo_headings'],
            'transport' => 'postMessage',
            'sanitize_callback' => 'orbital_sanitize_nohtml',
        ),
        array(
            'name' => 'orbital_typo_body',
            'default' => $orbital_customizer_defaults['orbital_typo_body'],
            'transport' => 'postMessage',
            'sanitize_callback' => 'orbital_sanitize_nohtml',
        ),
        //
        // LOOP SETTINGS
        //
        array(
            'name' => 'orbital_loop_thumbnail',
            'default' => $orbital_customizer_defaults['orbital_loop_thumbnail'],
            'transport' => 'refresh',
            'sanitize_callback' => 'orbital_sanitize_checkbox',
        ),
        array(
            'name' => 'orbital_loop_excerpt',
            'default' => $orbital_customizer_defaults['orbital_loop_excerpt'],
            'transport' => 'refresh',
            'sanitize_callback' => 'orbital_sanitize_checkbox',
        ),
        array(
            'name' => 'orbital_loop_excerpt_lenght',
            'default' => $orbital_customizer_defaults['orbital_loop_excerpt_lenght'],
            'transport' => 'refresh',
            'sanitize_callback' => 'orbital_sanitize_number_absint',
        ),
        array(
            'name' => 'orbital_loop_read_more',
            'default' => $orbital_customizer_defaults['orbital_loop_read_more'],
            'transport' => 'postMessage',
            'sanitize_callback' => 'orbital_sanitize_checkbox',
        ),
        array(
            'name' => 'orbital_loop_date',
            'default' => $orbital_customizer_defaults['orbital_loop_date'],
            'transport' => 'refresh',
            'sanitize_callback' => 'orbital_sanitize_checkbox',
        ),
        array(
            'name' => 'orbital_loop_category',
            'default' => $orbital_customizer_defaults['orbital_loop_category'],
            'transport' => 'refresh',
            'sanitize_callback' => 'orbital_sanitize_checkbox',
        ),
        array(
            'name' => 'orbital_loop_author',
            'default' => $orbital_customizer_defaults['orbital_loop_author'],
            'transport' => 'refresh',
            'sanitize_callback' => 'orbital_sanitize_checkbox',
        ),
        array(
            'name' => 'orbital_loop_cluster_img_width',
            'default' => $orbital_customizer_defaults['orbital_loop_cluster_img_width'],
            'transport' => 'refresh',
            'sanitize_callback' => 'orbital_sanitize_number_absint',
        ),
        array(
            'name' => 'orbital_loop_cluster_img_height',
            'default' => $orbital_customizer_defaults['orbital_loop_cluster_img_height'],
            'transport' => 'refresh',
            'sanitize_callback' => 'orbital_sanitize_number_absint',
        ),
    );


    return $settings;
}

function orbital_customizer_controls($fonts) {
    $controls = array(
        //
        //  COLOR CONTROLS
        //

        array(
            'setting' => 'orbital_link_color',
            'info' => array(
                'label' => __('Link Color', 'orbital'),
                'section' => 'colors',
                'settings' => 'orbital_link_color',
                'type' => 'color',
            )
        ),
        array(
            'setting' => 'orbital_navbar_background',
            'info' => array(
                'label' => __('Navbar Background Color', 'orbital'),
                'section' => 'colors',
                'settings' => 'orbital_navbar_background',
                'type' => 'color',
            )
        ),
        array(
            'setting' => 'orbital_navbar_link_color',
            'info' => array(
                'label' => __('Navbar Link Color', 'orbital'),
                'section' => 'colors',
                'settings' => 'orbital_navbar_link_color',
                'type' => 'color',
            )
        ),
        //
        //  LAYOUT CONTROLS
        //
        array(
            'setting' => 'orbital_layout_container',
            'info' => array(
                'label' => __('Container Width', 'orbital'),
                'section' => 'orbital_layout',
                'settings' => 'orbital_layout_container',
                'type' => 'range',
                'input_attrs' => array(
                    'min' => 36,
                    'max' => 96,
                    'step' => 0.5,
                ),
            )
        ),
        array(
            'setting' => 'orbital_layout_relation',
            'info' => array(
                'label' => __('Content-Sidebar Relation', 'orbital'),
                'section' => 'orbital_layout',
                'settings' => 'orbital_layout_relation',
                'type' => 'range',
                'input_attrs' => array(
                    'min' => 25,
                    'max' => 50,
                    'step' => 0.5,
                ),
            )
        ),
        array(
            'setting' => 'orbital_layout_sidebar_order',
            'info' => array(
                'type' => 'select',
                'section' => 'orbital_layout',
                'label' => __('Sidebar Order', 'orbital'),
                'settings' => 'orbital_layout_sidebar_order',
                'choices' => array(
                    -1 => 'Left',
                    0 => 'Right',
                ),
            )),
        array(
            'setting' => 'orbital_layout_sidebar_sticky',
            'info' => array(
                'label' => __('Sticky Sidebar', 'orbital'),
                'section' => 'orbital_layout',
                'settings' => 'orbital_layout_sidebar_sticky',
                'type' => 'checkbox',
            )
        ),
        array(
            'setting' => 'orbital_layout_search_navbar',
            'info' => array(
                'label' => __('Navbar Search', 'orbital'),
                'section' => 'orbital_layout',
                'settings' => 'orbital_layout_search_navbar',
                'type' => 'checkbox',
            )
        ),
        array(
            'setting' => 'orbital_layout_menu_orbital',
            'info' => array(
                'label' => __('Orbital Menu', 'orbital'),
                'section' => 'orbital_layout',
                'settings' => 'orbital_layout_menu_orbital',
                'type' => 'checkbox',
            )
        ),
        
        //
        //  POSTS CONTROLS
        //
        array(
            'setting' => 'orbital_posts_default_thumbnail',
            'info' => array(
                'label' => __('Show Thumbnails', 'orbital'),
                'section' => 'orbital_posts',
                'settings' => 'orbital_posts_default_thumbnail',
                'type' => 'checkbox',
            )
        ),
        array(
            'setting' => 'orbital_posts_default_related',
            'info' => array(
                'label' => __('Show Related Posts', 'orbital'),
                'section' => 'orbital_posts',
                'settings' => 'orbital_posts_default_related',
                'type' => 'checkbox',
            )
        ),
        array(
            'setting' => 'orbital_posts_show_category',
            'info' => array(
                'label' => __('Show Category Link', 'orbital'),
                'section' => 'orbital_posts',
                'settings' => 'orbital_posts_show_category',
                'type' => 'checkbox',
            )
        ),
       
        //
        //  SEO CONTROLS
        //
        array(
            'setting' => 'orbital_seo_analytics',
            'info' => array(
                'label' => __('Analytics Code', 'orbital'),
                'section' => 'position_options_analytics',
                'settings' => 'orbital_seo_analytics',
                'type' => 'textarea',
                'input_attrs' => array(
                    'placeholder' => __('Insert Analytics Code with script tag', 'orbital'),
                ),
            )
        ),
        array(
            'setting' => 'orbital_seo_adsense',
            'info' => array(
                'label' => __('Código de Adsense', 'orbital'),
                'section' => 'position_options_analytics',
                'settings' => 'orbital_seo_adsense',
                'type' => 'textarea',
                'input_attrs' => array(
                    'placeholder' => __('Inserta el código de Adsense con la etiqueta script', 'orbital'),
                ),
            )
        ),
        //
        // LOOPS CONTROLS
        //
        array(
            'setting' => 'orbital_loop_thumbnail',
            'info' => array(
                'label' => __('Show Thumbnails', 'orbital'),
                'section' => 'orbital_loop',
                'settings' => 'orbital_loop_thumbnail',
                'type' => 'checkbox',
            )
        ),
        array(
            'setting' => 'orbital_loop_excerpt',
            'info' => array(
                'label' => __('Show Excerpt', 'orbital'),
                'section' => 'orbital_loop',
                'settings' => 'orbital_loop_excerpt',
                'type' => 'checkbox',
            )
        ),
        array(
            'setting' => 'orbital_loop_date',
            'info' => array(
                'label' => __('Show Date', 'orbital'),
                'section' => 'orbital_loop',
                'settings' => 'orbital_loop_date',
                'type' => 'checkbox',
            )
        ),
        array(
            'setting' => 'orbital_loop_category',
            'info' => array(
                'label' => __('Show Category', 'orbital'),
                'section' => 'orbital_loop',
                'settings' => 'orbital_loop_category',
                'type' => 'checkbox',
            )
        ),
        array(
            'setting' => 'orbital_loop_author',
            'info' => array(
                'label' => __('Show Author', 'orbital'),
                'section' => 'orbital_loop',
                'settings' => 'orbital_loop_author',
                'type' => 'checkbox',
            )
        ),
        array(
            'setting' => 'orbital_loop_excerpt_lenght',
            'info' => array(
                'label' => __('Excerpt Length', 'orbital'),
                'section' => 'orbital_loop',
                'settings' => 'orbital_loop_excerpt_lenght',
                'type' => 'number',
                'input_attrs' => array(
                    'min' => 5,
                ),
            )
        ),
        array(
            'setting' => 'orbital_loop_columns',
            'info' => array(
                'type' => 'select',
                'section' => 'orbital_loop',
                'label' => __('Number of columns', 'orbital'),
                'settings' => 'orbital_loop_columns',
                'choices' => array(
                    'column' => 'List Mode',
                    'column-half' => '2 columns',
                    'column-third' => '3 columns',
                    'column-quarter' => '4 columns',
                ),
            )),
        array(
            'setting' => 'orbital_loop_read_more',
            'info' => array(
                'label' => __('Read More Text', 'orbital'),
                'section' => 'orbital_loop',
                'settings' => 'orbital_loop_read_more',
                'type' => 'text',
            )
        ),
        array(
            'setting' => 'orbital_loop_cluster_img_width',
            'info' => array(
                'label' => __('Cluster Image Width', 'orbital'),
                'description' => __('Es necesario regenerar todas las miniaturas', 'orbital'),
                'section' => 'orbital_loop',
                'settings' => 'orbital_loop_cluster_img_width',
                'type' => 'number',
                'input_attrs' => array(
                    'min' => 1,
                ),
            )
        ),
        array(
            'setting' => 'orbital_loop_cluster_img_height',
            'info' => array(
                'label' => __('Cluster Image Height', 'orbital'),
                'description' => __('Es necesario regenerar todas las miniaturas', 'orbital'),
                'section' => 'orbital_loop',
                'settings' => 'orbital_loop_cluster_img_height',
                'type' => 'number',
                'input_attrs' => array(
                    'min' => 1,
                ),
            )
        ),
        //
        // TYPO CONTROLS
        //
        array('setting' => 'orbital_typo_logo',
            'info' => array(
                'label' => __('Typo Logo', 'orbital'),
                'description' => __('Puedes introducir una URL. Por ejemplo de Google Fonts.', 'orbital'),
                'section' => 'orbital_typo',
                'settings' => 'orbital_typo_logo',
                'type' => 'select',
                'choices' => $fonts,
            )
        ),
        array('setting' => 'orbital_typo_headings',
            'info' => array(
                'label' => __('Typo Headings', 'orbital'),
                'description' => __('Puedes introducir una URL. Por ejemplo de Google Fonts.', 'orbital'),
                'section' => 'orbital_typo',
                'settings' => 'orbital_typo_headings',
                'type' => 'select',
                'choices' => $fonts,
            )
        ),
        array('setting' => 'orbital_typo_body',
            'info' => array(
                'label' => __('Typo Body', 'orbital'),
                'description' => __('Puedes introducir una URL. Por ejemplo de Google Fonts.', 'orbital'),
                'section' => 'orbital_typo',
                'settings' => 'orbital_typo_body',
                'type' => 'select',
                'choices' => $fonts,
            )
        )
    );
    return $controls;
}
