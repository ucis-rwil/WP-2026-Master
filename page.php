<?php
// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

get_header();

// Prepare the post (page template = single post)
if ( have_posts() ) {
    the_post();
}

get_template_part('partials/page', 'hero');

?>

<div id="container-content-page" class="container">
    <div class="row">
        <div class="col-md-10 offset-md-1 py-5">


            <?php
            // Output page content (no second loop)
            the_content();
            ?>

        </div>
    </div>
</div>

<?php get_footer(); ?>
