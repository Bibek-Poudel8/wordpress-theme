<?php get_headers(); ?>

<div id="content" class="site-content">
    <div id="primary" class="content-area">
        <main id="main" class="site-main">
            <div class="container">
                <div class="error-404">
                    <header>
                        <h1><?php _e('Page not found','wp-devs') ;?></h1>
                        <p><?php_e('Unfortunately,the page you tried to read doesnot exist on this site.','wp-devs') ;?></p>
                    </header>
                    <div class="error">
                        <p><?php _e('How about doing a search?','wp-devs')?></p>
                        <?php get_search_form(); ?>
                        <?php
                        the_widget('WP_Widget_Recent_Posts',array(
                            'title'=>__('Latest Posts','wp-devs'),
                            'number'=>3,
                        ));?>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<?php get_footer(); ?>