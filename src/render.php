<?php

function cwpw_render_block($attributes) {
    $title        = $attributes['title'] ?? '' ;
    $category     = $attributes['category'] ?? 0;
    $number       = $attributes['number'] ?? 5;
    $show_excerpt = ! empty( $attributes['show_excerpt'] );
    $show_image   = ! empty( $attributes['show_image'] );
    $layout       = $attributes['layout'] ?? 'list';
    
    $query_args = array(
        'cat' => $category,
        'posts_per_page' => $number,
        'post_status'    => 'publish'
    );
    
    $posts = new WP_Query($query_args);
    ob_start();
    require_once CWPW_PLUGIN_DIR . 'views/cwpw-widget-output.php';
    return ob_get_clean();
}