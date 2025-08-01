<?php

if (!defined('ABSPATH')) exit;

$layout = $layout ?? 'list';
$show_image = $show_image ?? false;
$show_excerpt = $show_excerpt ?? false;
?>

<?php if ($posts->have_posts()) : ?>
    <div class="cwpw-container">
        <?php if (!empty($title)) : ?>
            <h3 class="cwpw-title"><?php echo esc_html($title); ?></h3>
        <?php endif; ?>
        
        <div class="cwpw-posts cwpw-layout-<?php echo esc_attr($layout); ?>">
            <?php while ($posts->have_posts()) : $posts->the_post(); ?>
                <article class="cwpw-post">
                    <?php if ($show_image && has_post_thumbnail()) : ?>
                        <figure class="cwpw-post-thumbnail">
                            <a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
                                <?php the_post_thumbnail('medium', [
                                    'alt' => esc_attr(get_the_title())
                                ]); ?>
                            </a>
                        </figure>
                    <?php endif; ?>

                    <div class="cwpw-post-content">
                        <h4 class="cwpw-post-title">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h4>
                        
                        <?php if ($show_excerpt) : ?>
                            <div class="cwpw-post-excerpt">
                                <?php echo wp_kses_post(get_the_excerpt()); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
    </div>
<?php else : ?>
    <p class="cwpw-no-posts">
        <?php esc_html_e('No posts found.', 'category-wise-post-widget'); ?>
    </p>
<?php endif; ?>

<?php wp_reset_postdata(); ?>