<?php

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

get_header();

$is_home = is_front_page() || is_home();


?>
<!--    I AM HOME --> 
<?php if ( $is_home ) { 

get_template_part('partials/page', 'hero');

  ?>


<!--
<section class="py-6 text-center">
  <div class="container">

    <div class="lead text-muted col-md-8 offset-md-2 archive-description"><?php bloginfo('description') ?></div> 
  </div>
</section>
-->
<?php }  ?>

<section class="album py-5">
  <div class="container">
    <div class="row">


    <?php 
        if ( have_posts() ) : 
            while ( have_posts() ) : the_post();
                
              get_template_part('loops/cards');
                
            endwhile;
        else :
            _e( 'Sorry, no posts matched your criteria.', 'textdomain' );
        endif;
        ?>
    </div>

    <div class="row">
      <div class="col lead text-center w-100">
        <div class="d-inline-block"><?php picostrap_pagination() ?></div>
      </div><!-- /col -->
    </div> <!-- /row -->
  </div>

</section>
 
<?php get_footer();




