<?php
/**
 * bellaworks functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package bellaworks
 */

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/theme-setup.php';

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/scripts.php';

/**
 * Custom Post Types.
 */
require get_template_directory() . '/inc/post-types.php';

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Custom functions that act independently of the theme templates.
 */
require get_template_directory() . '/inc/extras.php';

/**
 * Post Pagination
 */
require get_template_directory() . '/inc/pagination.php';


/**
 * Theme Specific additions.
 */
require get_template_directory() . '/inc/theme.php';

/**
 * Block & Disable All New User Registrations & Comments Completely.
 * Description:  This simple plugin blocks all users from being able to register no matter what, 
 *				 this also blocks comments from being able to be inserted into the database.
 */
require get_template_directory() . '/inc/block-all-registration-and-comments.php';

/**
 * Customizer additions.
 */
// require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
require get_template_directory() . '/inc/jetpack.php';

add_shortcode('custom_blog_cards', 'render_custom_blog_cards');

function render_custom_blog_cards($atts) {

    ob_start();

    $query = new WP_Query([
        'post_type'      => 'post',
        'posts_per_page' => 6,
        'post_status'    => 'publish',
    ]);

    if ($query->have_posts()) {
        echo '<div class="custom-blog-cards">';

        while ($query->have_posts()) {
            $query->the_post();
            ?>
            <div class="blog-card">
                <a href="<?php the_permalink(); ?>">
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="blog-thumb">
                            <?php the_post_thumbnail('medium'); ?>
                        </div>
                    <?php endif; ?>

                    <h3 aria-level="2"><?php the_title(); ?></h3>
                    <p><?php echo wp_trim_words(get_the_excerpt(), 18); ?></p>
                </a>
            </div>
			<style>
				img{
					max-width: 100% !important;
				}
				.custom-blog-cards img {
					max-height: 180px;
					overflow: hidden;
					object-fit:cover;
				}
				.custom-blog-cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}

.blog-card {
    background: #fff;
    border: 1px solid #e5e5e5;
    border-radius: 8px;
    overflow: hidden;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.blog-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

.blog-card a {
    text-decoration: none;
    color: inherit;
    display: block;
    height: 100%;
}

.blog-thumb img {
    width: 100%;
    height: auto;
    display: block;
}

.blog-card h3 {
    font-size: 18px;
    margin: 16px;
}

.blog-card p {
    font-size: 14px;
    line-height: 1.6;
    margin: 0 16px 16px;
    color: #666;
}

			</style>
            <?php
        }

        echo '</div>';
        wp_reset_postdata();
    }

    return ob_get_clean();
}
