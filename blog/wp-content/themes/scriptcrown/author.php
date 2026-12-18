<?php
	get_header();
        $author_id = get_the_author_meta('ID');
        $author_name = get_the_author();
        $author_description = get_the_author_meta('description');
        $author_avatar = get_avatar($author_id, 120);
        $author_posts_url = get_author_posts_url($author_id);
?>

<div class="category-header">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="page_breadcrumb">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="https://www.icacourse.in" class="text-white">Home</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page"><a href="https://www.icacourse.in/blog/" class="text-white">Blog</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page"><?php echo $author_name; ?></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
    
<div class="section-padding">
        <div class="container">
            <div class="row">
                <?php echo do_shortcode('[starbox]'); ?>
            </div>
            
            <?php if(have_posts()) { ?>
            <div class="row">
                <?php while(have_posts()): the_post(); ?>  
                <!-- post -->
                <div class="col-xl-4 col-md-6">
                    <article class="post style_2 wow fadeInDown" data-wow-delay=".10ms">
                        <div class="post_img">
                            <?php if (has_post_thumbnail( $id ) ){ ?>
                                <?php $image = wp_get_attachment_image_src( get_post_thumbnail_id( $id ) , array('720','480') ); ?>
                                <img src="<?php echo $image[0]; ?>" alt="Image" class="image-fit" alt="<?php get_the_title(); ?>">
                                <?php } else { ?>
                                <img src="https://dummyimage.com/300x190" alt="<?php get_the_title(); ?>">
                            <?php } ?>
                        </div>
                        <div class="post_caption">
                            <ul class="post_meta">
                                <li>
                                    <i class="fal fa-calendar-alt"></i>
                                    <?php echo get_the_date('d'); ?> <?php echo get_the_date('M'); ?>,<?php echo get_the_date('Y'); ?>
                                </li>
                                <li>
                                    <i class="fal fa-eye"></i>
                                    <?php echo gt_get_post_view(); ?>
                                </li>
                            </ul>
                            <h4 class="post_title">
                                <a href="<?php echo get_the_permalink(); ?>"><?php echo get_the_title(); ?></a>
                            </h4>
                            <p class="post_text">
                                <?php echo get_the_excerpt(); ?>
                            </p>
                            <a href="<?php echo get_the_permalink(); ?>" class="thm-btn bg-thm-color-white thm-color-one btn-rectangle">Read More <i class="fal fa-chevron-right ml-2"></i></a>
                        </div>
                    </article>
                </div>
                <!-- post -->
                <?php endwhile;  ?>
            </div>   
           <div class="row">
                <div class="pagination"> 
                   <?php
                    // The Pagination Code
                    the_posts_pagination( array(
                        'prev_text'          => __( 'Previous page', 'custom-theme' ),
                        'next_text'          => __( 'Next page', 'custom-theme' ),
                        'before_page_number' => '<span class="screen-reader-text">' . __( 'Page', 'custom-theme' ) . ' </span>',
                    ) );
                    ?>
                </div>
            </div>
            <?php } else { ?>
            <h1><?php _e('Not Found')?></h1>
            <p><?php _e('Sorry,no posts matched your criteria.'); ?></p>
        <?php } ?> 
        </div>    
    </div>
<style>
        .post_title {
            font-size: 30px;
            line-height: 34px;
            margin-bottom: 15px;
            font-weight: 600;
            text-align: center;
        }
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-top: 2rem;
            margin-bottom: 2rem;
        }

        .page-numbers {
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            transition: background-color 0.2s ease-in-out, color 0.2s ease-in-out, border-color 0.2s ease-in-out;
            text-decoration: none;
            border: 1px solid #d1d5db;
            color: #4b5563;
        }
        
        .page-numbers:hover {
            background-color: #e5e7eb;
            color: #1f2937;
        }

        .page-numbers.current {
            background-color: #4f46e5;
            color: #ffffff;
            border-color: #4f46e5;
        }
        
        .page-numbers.current:hover {
            background-color: #4338ca;
            color: #ffffff;
        }

        /* Screen reader text for accessibility */
        .screen-reader-text {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }
</style>    
<?php get_footer(); ?>