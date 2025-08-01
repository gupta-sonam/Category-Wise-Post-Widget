<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class CWPW_Category_Wise_Post_Widget extends WP_Widget {

    public function __construct() {
        parent::__construct(
            'CWPW_Category_Wise_Post_Widget',
            __( 'Latest Posts from Category', 'category-wise-post-widget' ),
            array('description' => __( 'Displays recent posts from a selected category.', 'category-wise-post-widget' ) )
        );
    }

    public function widget( $args, $instance ) {
        $title        = apply_filters( 'widget_title', $instance['title'] ?? '' );
        $category     = $instance['category'] ?? 0;
        $number       = $instance['number'] ?? 5;
        $show_excerpt = ! empty( $instance['show_excerpt'] );
        $show_image   = ! empty( $instance['show_image'] );
        $layout       = $instance['layout'] ?? 'list';

        echo $args['before_widget'];

        if ( ! empty( $title ) ) {
            echo $args['before_title'] . esc_html( $title ) . $args['after_title'];
        }

        $query_args = apply_filters( 'cwpw_widget_query_args', array(
            'cat'            => $category,
            'posts_per_page' => $number,
            'post_status'    => 'publish',
        ), $instance );

        $query_args = apply_filters( 'cwpw_widget_query_args', $query_args, $instance );
        $posts = new WP_Query( $query_args );

        include CWPW_PLUGIN_DIR . 'views/cwpw-widget-output.php';

        echo $args['after_widget'];
    }


    public function form( $instance ) {
        $title          = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Latest Posts from Category', 'category-wise-post-widget' );
        $number         = ! empty( $instance['number'] ) ? absint( $instance['number'] ) : 5;
        $category       = ! empty( $instance['category'] ) ? $instance['category'] : '';
        $show_excerpt   = ! empty( $instance['show_excerpt'] ) ? 1 : 0;
        $show_image     = ! empty( $instance['show_image'] ) ? 1 : 0;
        $layout         = ! empty( $instance['layout'] ) ? $instance['layout'] : 'list';

        $categories = get_categories( [ 'hide_empty' => false ] );
        ?>
        <p>
            <label for="<?= $this->get_field_id( 'title' ); ?>"><?php _e('Title', 'category-wise-post-widget'); ?>:</label>
            <input class="widefat" id="<?= $this->get_field_id( 'title' ); ?>"
                name="<?= $this->get_field_name( 'title' ); ?>" type="text"
                value="<?= esc_attr( $title ); ?>" />
        </p>

        <p>
            <label for="<?= $this->get_field_id( 'number' ); ?>"><?php _e('Number of Posts', 'category-wise-post-widget');?>:</label>
            <input class="tiny-text" id="<?= $this->get_field_id( 'number' ); ?>"
                name="<?= $this->get_field_name( 'number' ); ?>" type="number" step="1" min="1"
                value="<?= esc_attr( $number ); ?>" size="3" />
        </p>

        <p>
            <label for="<?= $this->get_field_id( 'category' ); ?>"><?php _e('Select Category', 'category-wise-post-widget');?>:</label>
            <select class="widefat" id="<?= $this->get_field_id( 'category' ); ?>"
                    name="<?= $this->get_field_name( 'category' ); ?>">
                <?php foreach ( $categories as $cat ): ?>
                    <option value="<?= esc_attr( $cat->term_id ); ?>" <?= selected( $cat->term_id, $category ); ?>>
                        <?= esc_html( $cat->name ); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <input class="checkbox" type="checkbox" <?= checked( $show_excerpt ); ?> id="<?= $this->get_field_id( 'show_excerpt' ); ?>" name="<?= $this->get_field_name( 'show_excerpt' ); ?>" />
            <label for="<?= $this->get_field_id( 'show_excerpt' ); ?>"><?php _e('Show Excerpt', 'category-wise-post-widget'); ?></label>
        </p>

        <p>
            <input class="checkbox" type="checkbox" <?= checked( $show_image ); ?> id="<?= $this->get_field_id( 'show_image' ); ?>" name="<?= $this->get_field_name( 'show_image' ); ?>" />
            <label for="<?= $this->get_field_id( 'show_image' ); ?>"><?php _e('Show Featured Image', 'category-wise-post-widget'); ?></label>
        </p>

        <p>
            <label for="<?= $this->get_field_id( 'layout' ); ?>"><?php _e('Layout', 'category-wise-post-widget');?>:</label>
            <select id="<?= $this->get_field_id( 'layout' ); ?>" name="<?= $this->get_field_name( 'layout' ); ?>">
                <option value="list" <?= selected( $layout, 'list' ); ?>><?php _e('List', 'category-wise-post-widget'); ?></option>
                <option value="grid" <?= selected( $layout, 'grid' ); ?>><?php _e('Grid', 'category-wise-post-widget');?></option>
            </select>
        </p>
        <?php
    }


    public function update( $new_instance, $old_instance ) {
        $instance = array();
        $instance['title']        = sanitize_text_field( $new_instance['title'] );
        $instance['number']       = absint( $new_instance['number'] );
        $instance['category']     = absint( $new_instance['category'] );
        $instance['show_excerpt'] = ! empty( $new_instance['show_excerpt'] ) ? 1 : 0;
        $instance['show_image']   = ! empty( $new_instance['show_image'] ) ? 1 : 0;
        $instance['layout']       = in_array( $new_instance['layout'], array('list', 'grid') ) ? $new_instance['layout'] : 'list';

        return $instance;
    }

    public function shortcode_render($instance) {
        ob_start();
        
        $this->widget(array(
            'before_widget' => '<div class="cwpw-shortcode-container">',
            'after_widget'  => '</div>',
            'before_title'  => '<h2 class="cwpw-shortcode-title">',
            'after_title'   => '</h2>'
        ), $instance);
        
        return ob_get_clean();
    }

}
