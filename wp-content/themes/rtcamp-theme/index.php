<?php
get_header();
?>

<h1>Welcome to rtCamp WordPress Project</h1>

<?php
if ( have_posts() ) :
  while ( have_posts() ) : the_post();
    the_title('<h2>', '</h2>');
    the_content();
  endwhile;
else :
  echo '<p>No posts found</p>';
endif;
?>

<?php
get_footer();
