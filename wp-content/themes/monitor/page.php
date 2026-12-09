<?php
/**
 * Default page template.
 *
 * @package Monitor
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<div class="wrap wrap--narrow page-head">
		<h1 class="display display--page page-head__title"><?php the_title(); ?></h1>
	</div>

	<div class="wrap wrap--narrow">
		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="article__media"><?php the_post_thumbnail( 'monitor-wide' ); ?></figure>
		<?php endif; ?>
		<div class="prose entry-content"><?php the_content(); ?></div>
	</div>
	<?php
endwhile;

get_footer();
