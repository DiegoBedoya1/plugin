<?php
if (!defined('ABSPATH')) exit;

add_shortcode('faq_lista', function () {
    // Pide a WordPress solo las FAQ publicadas
    $faqs = get_posts([
        'post_type'   => 'faq',
        'post_status' => 'publish',
        'numberposts' => -1,
    ]);

    $html = '<div class="faq-lista">';
    foreach ($faqs as $faq) {
        $html .= '<details>';
        $html .= '<summary>' . esc_html($faq->post_title) . '</summary>';
        $html .= '<p>' . esc_html(wp_strip_all_tags($faq->post_content)) . '</p>';
        $html .= '</details>';
    }
    return $html . '</div>';
});