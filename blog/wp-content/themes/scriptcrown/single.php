<?php get_header(); ?>
<?php gt_set_post_view(); ?>
<section class="th-blog-wrapper blog-details space-top space-extra2-bottom overflow-hidden">
    <div class="container th-container2">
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
        <div class="row justify-content-center">
            <div class="col-xl-9">
                <div class="th-blog blog-single">
                    <div class="blog-img">
                        <?php if (has_post_thumbnail($id)) { ?>
                            <?php $image = wp_get_attachment_image_src(get_post_thumbnail_id($id), array('720', '480')); ?>
                            <?php $alt = get_post_meta(get_post_thumbnail_id($id), '_wp_attachment_image_alt', true); ?>
                            <img src="<?php echo $image[0]; ?>" alt="<?php echo $alt; ?>">
                        <?php } else { ?>
                            <img src="https://dummyimage.com/770x350" alt="blog details">
                        <?php } ?>
                    </div>
                    <div class="container th-container4">
                    <div class="row">
                        <div class="col-xxl-5">
                                <div class="breadcumb-content">
                                    <ul class="breadcumb-menu">
                                        <li><a href="https://www.skillvarsity.in/">Home</a></li>
                                        <li><a href="https://www.skillvarsity.in/blog/">Blog</a></li>
                                    </ul>
                                    <br />
                                    <h1 class="breadcumb-title"><?php echo get_the_title(); ?></h1>
                                    <br />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="blog-content">
                        <div class="blog-meta">
                            <a href="#"><i class="far fa-user"></i>by <?php echo get_the_author(); ?></a>
                            <a href="#"><i class="far fa-clock"></i>
                                <?php echo get_the_date(); ?>
                            </a>
                            <a href="#"><i class="far fa-eye"></i>
                                <?php echo gt_get_post_view(); ?>
                            </a>
                        </div>
                        <div class="page--item">
                            <?php the_content() ?>
                        </div>
                        <div class="share-links clearfix ">
                            <div class="row justify-content-between">
                                <div class="col-md-auto">
                                    <span class="share-links-title">Tags:</span>
                                    <div class="tagcloud">
                                        <?php $posttags = get_the_tags();
                                        if ($posttags) {
                                            ?>
                                            <?php foreach ($posttags as $tag) { ?>
                                                <a href="<?php echo get_tag_link($tag->term_id); ?>">
                                                    <?php echo $tag->name; ?>
                                                </a>
                                            <?php } ?>
                                        <?php } ?>

                                    </div>
                                </div>
                                <div class="col-md-auto text-xl-end">
                                    <span class="share-links-title">Share this article:</span>
                                    <div class="th-social style2 align-items-center">
                                        <a target="_blank"
                                            href="https://www.facebook.com/sharer/sharer.php?u=<?php echo get_permalink(); ?>"><i
                                                class="fab fa-facebook-f"></i></a>
                                        <a target="_blank"
                                            href="https://twitter.com/intent/tweet?url=<?php echo get_permalink(); ?>&text=<?php echo get_the_title(); ?>"><i
                                                class="fab fa-twitter"></i></a>
                                        <a target="_blank"
                                            href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo get_permalink(); ?>&title=<?php echo get_the_title(); ?>"><i
                                                class="fab fa-linkedin-in"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <div class="shape-mockup movingX d-none d-xl-block" data-bottom="12%" data-right="0%">
            <img src="/assets/frontend/img/shape/shape-1.png" alt="shape">
        </div>
    </div>

</section>

<!-- Section End -->
<?php get_footer(); ?>