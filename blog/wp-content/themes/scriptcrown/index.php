<?php get_header(); ?>
<div class="inner-banner-wrapper d-flex align-items-center"
    style="background-image: url('/assets/frontend/img/shape/breadcrumb-shep.png');">
    <div class="breadcumb-banner-right-img d-none d-lg-block"
        style="background-image: url('/assets/frontend/img/inner-banner-img-all.webp');"></div>
    <div class="container th-container4">
        <div class="row d-flex align-items-center">
            <div class="col-lg-6">
                <div class="breadcumb-content">
                    <h1 class="breadcumb-title">Blogs</h1>
                    <ul class="breadcumb-menu mb-4">
                        <li><a href="home-university.html">Home</a></li>
                        <li>Blogs</li>
                    </ul>
                    <p>Blogs</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (have_posts()):
    while (have_posts()):
        the_post(); ?>
        <h1><?php the_title(); ?></h1>
        <?php the_content(); ?>
    <?php endwhile; else: ?>
    <h1><?php _e('Not Found') ?></h1>
    <p><?php _e('Sorry,no posts matched your criteria.'); ?></p>
<?php endif; ?>

<?php get_footer(); ?>