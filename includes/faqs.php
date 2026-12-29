<?php
if (!defined('ABSPATH')) exit;

add_action('init', function () {
    register_post_type('faq', [
        'labels'          => ['name' => 'FAQ', 'singular_name' => 'FAQ'],
        'public'          => false,
        'show_ui'         => true,
        'menu_icon'       => 'dashicons-editor-help',
        'supports'        => ['title', 'editor'],
        'capability_type' => 'page',
        'map_meta_cap'    => true,
    ]);

    register_taxonomy('faq_categoria', 'faq', [
        'labels'            => ['name' => 'Categorías', 'singular_name' => 'Categoría'],
        'public'            => false,
        'show_ui'           => true,
        'hierarchical'      => true,
        'show_admin_column' => true,
    ]);
});

// Si falta título, respuesta o categoría, no se publica
add_filter('wp_insert_post_data', function ($data, $postarr) {
    if ($data['post_type'] !== 'faq' || $data['post_status'] !== 'publish') {
        return $data;
    }

    $categorias = $postarr['tax_input']['faq_categoria']
        ?? wp_get_object_terms($postarr['ID'] ?? 0, 'faq_categoria', ['fields' => 'ids']);

    if (trim($data['post_title']) === '' || trim($data['post_content']) === ''
        || empty(array_filter((array) $categorias))) {
        $data['post_status'] = 'draft';
    }
    return $data;
}, 10, 2);