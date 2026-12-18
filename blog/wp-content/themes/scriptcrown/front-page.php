<?php get_header(); ?>
<div class="inner-banner-wrapper d-flex align-items-center"
    style="background-image: url('/assets/frontend/img/shape/breadcrumb-shep.png');">
    <div class="breadcumb-banner-right-img d-none d-lg-block"
        style="background-image: url('/assets/frontend/img/inner-banner-img-all.webp');"></div>
    <div class="container th-container4">
        <div class="row d-flex align-items-center">
            <div class="col-lg-6">
                <div class="breadcumb-content">
                    <h1 class="breadcumb-title">Skillvarsity Blog</h1>
                    <ul class="breadcumb-menu mb-4">
                        <li><a href="https://www.skillvarsity.in/">Home</a></li>
                        <li>Blog</li>
                    </ul>
                    <p>SkillVarsity's blog on skill-based degrees: B.Com and BBA in finance, accounting, and digital marketing. Read comparisons, career scope, and course guides.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<section class="blog-area-1 overflow-hidden space" id="blog-sec">
    <div class="container">
        <div class="row mb-5">
            <?php $categories = get_categories(); ?>
            <ul class="category-widget">
                <?php foreach ($categories as $category) { ?>
                    <li>
                        <a href="<?php echo get_category_link($category->term_id); ?> ">
                            <?php echo $category->name; ?>
                        </a>
                    </li>
                <?php } ?>
            </ul>
        </div>
        <?php if (have_posts()) { ?>
            <div class="row gy-4">
                <?php while (have_posts()):
                    the_post(); ?>
                    <div class="col-lg-4">
                        <div class="blog-card wow fadeInUp">
                            <div class="blog-img position-relative">
                                <a href="<?php echo get_the_permalink(); ?>">
                                    <div class="blog-img-box position-relative overflow-hidden">
                                        <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="blog image">
                                        <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="blog image">
                                    </div>
                                </a>
                                <div class="blog-date">
                                    <h5 class="blog-date-title">
                                        <?php echo get_the_date('d'); ?>
                                    </h5>
                                    <p class="blog-date-text">
                                        <?php echo get_the_date('M,Y'); ?>
                                    </p>
                                </div>
                            </div>
                            <div class="blog-content">
                                <div class="blog-meta">
                                    <a class="author" href="#">
                                        <span class="author-icon"><i class="fal fa-user"></i></span>By
                                        <?php echo get_the_author(); ?></a>
                                    <a href="#"><span class="comment-icon"><i class="fal fa-eye"></i></span>
                                        <?php echo gt_get_post_view(); ?>
                                    </a>
                                </div>
                                <h3 class="box-title"><a
                                        href="<?php echo get_the_permalink(); ?>"><?php echo get_the_title(); ?></a></h3>
                                <p class="box-text">
                                    <?php echo get_the_excerpt(); ?>
                                </p>
                                <div class="">
                                    <a href="<?php echo get_the_permalink(); ?>"
                                        class="thm-btn bg-thm-color-white thm-color-one btn-rectangle">Read More <i
                                            class="fal fa-chevron-right ml-2"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
            <div class="row">
                <div class="col-12 text-center my-5">
                    <?php
                    the_posts_pagination(array(
                        'base' => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                        'total' => "5",
                        'current' => max(1, get_query_var('paged')),
                        'format' => '?paged=%#%',
                        'show_all' => false,
                        'type' => 'list',
                        'end_size' => 2,
                        'mid_size' => 1,
                        'prev_next' => true,
                        'prev_text' => sprintf('<span class="post-pagination__icon"><i class="icon-left-arrow"></i></span> %1$s', __('', 'scriptcrown')),
                        'next_text' => sprintf('%1$s <span class="post-pagination__icon"><i class="icon-right-arrow"></i></span>', __('', 'scriptcrown')),
                        'add_args' => false,
                        'add_fragment' => '',
                    ));
                    ?>
                </div>
            </div>
        <?php } else { ?>
            <h1><?php _e('Not Found') ?></h1>
            <p><?php _e('Sorry,no posts matched your criteria.'); ?></p>
        <?php } ?>
    </div>
</section>
<?php get_footer(); ?>