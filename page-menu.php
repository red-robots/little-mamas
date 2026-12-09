
<?php
/**
 * Template Name: Menu
 */

get_header(); ?>

<div id="primary" class="content-area subpage pagemenu">
    <main id="main" data-id="<?php the_ID(); ?>" class="site-main wrapper" role="main">

        <?php while (have_posts()) : the_post(); ?>

            <?php $custom_title = get_field("custom_page_title"); ?>

            <header class="pageheader">
                <h1 class="entry-title">
                    <span><?php echo $custom_title ? esc_html($custom_title) : get_the_title(); ?></span>
                </h1>
            </header>

            <div class="entry-content text-center">
                <div class="midwrap">
                    <?php the_content(); ?>
                </div>
            </div>

            <?php /* FOOD MENU */ ?>

            <?php
            $placeholder = get_bloginfo("template_url") . "/images/menu-placeholder.png";
            $menus = get_field("menus", "option");
            ?>

            <?php if ($menus) : ?>

                <section class="page-food-menu cf">
                    <div class="menu-types">

                        <?php foreach ($menus as $m) :

                            $menuImg = $m['image'];
                            $link_or_file = $m['link_or_file'];

                            $style = ($menuImg && !empty($menuImg['url']))
                                ? ' style="background-image:url(' . esc_url($menuImg['url']) . ')"'
                                : '';

                            $hasImg = ($menuImg) ? 'hasimage' : 'noimage';

                            if ($link_or_file == 'link') {
                                $pagelink = !empty($m['link']) ? $m['link'] : '';
                            } else {
                                $pagelink = !empty($m['pdf_link']) ? $m['pdf_link'] : '';
                            }

                            // Handle ACF fields that return arrays.
                            if (is_array($pagelink)) {
                                $pagelink = $pagelink['url'] ?? '';
                            }

                        ?>

                            <a class="type" href="<?php echo esc_url($pagelink); ?>">
                                <span class="inside">

                                    <div class="menu-image <?php echo esc_attr($hasImg); ?>"<?php echo $style; ?>>
                                        <img src="<?php echo esc_url($placeholder); ?>" alt="" aria-hidden="true" class="placeholder" />
                                    </div>

                                    <span class="menu-name">
                                        <span><?php echo esc_html($m['title']); ?></span>
                                    </span>

                                </span>
                            </a>

                        <?php endforeach; ?>

                    </div>
                </section>

            <?php endif; ?>

        <?php endwhile; ?>

    </main><!-- #main -->
</div><!-- #primary -->

<?php get_footer(); ?>
