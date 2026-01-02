 <article id="post-<?php the_ID();?>" <?php post_class(); ?>>
                <header>
                <h2>
                    <a href="<?php the_permalink(); ?>" ></a>
                    <?php the_title(); ?>
                    <?php if('post' == get_post_type() ): ?>
                </h2>
                <?php if(has_post_thumbnail()):?>
                <a href="<?php the_permalink(); ?>">
                    <?php the_post_thumbnail(array(275,275)); ?>
                </a>
                  <?php endif; ?>
                <div class="meta-info">
                    <?php_e('Posted in','wp-devs')?><p><?php echo get_the_date(); ?> by <?php the_author_posts_link(); ?></p>
                    < <?php if(has_category()):?>
                <?php_e('Categories','wp-devs')?>:<p> <?php the_category(' '); ?></p>
                 <?php endif; ?>
                 <?php if(has_tag()):?>
                    <?php_e('Tags','wp-devs')?>:<p> <?php the_tags(' ', ' '); ?></p>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </header>
                <?php the_excerpt(); ?>
            </article>