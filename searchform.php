<form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
    <label for="search">
        <span class="screen-reader-text">Search for:</span>
    </label>
    <input type="search" 
           name="s" 
           id="search" 
           placeholder="Search..." 
           value="<?php echo get_search_query(); ?>" />
    <input type="submit" value="Search" />
    <input type="hidden" value="post" name="post_type" id="post_type" />
</form>
