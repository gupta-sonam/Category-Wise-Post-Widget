<?php

function cwpw_display_footer_widget_classic() {
    if ( is_active_sidebar( 'cwpw_sidebar' ) ) {
        include CWPW_PLUGIN_DIR . 'views/cwpw-widget-wrapper.php';
    }
}
add_action('get_footer', 'cwpw_display_footer_widget_classic', 5);
