<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main" class="content-main">
	<?php if ( is_archive() ) : ?>
		<header>
			<?php the_archive_title( '<h1>', '</h1>' ); ?>
			<?php the_archive_description(); ?>
		</header>
	<?php elseif ( is_search() ) : ?>
		<h1><?php printf( esc_html__( 'Search results for %s', 'geyk-renewal' ), esc_html( get_search_query( false ) ) ); ?></h1>
	<?php endif; ?>

	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class(); ?> id="post-<?php the_ID(); ?>">
				<?php if ( is_singular() ) : ?>
					<h1><?php the_title(); ?></h1>
					<?php if ( is_single() && 'post' === get_post_type() ) : ?>
						<p class="post-date"><?php echo esc_html( get_the_date() ); ?></p>
					<?php endif; ?>
					<div class="entry-content"><?php the_content(); ?></div>
					<?php wp_link_pages(); ?>
					<?php the_tags( '<p class="post-tags">', ' · ', '</p>' ); ?>
				<?php else : ?>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<?php the_excerpt(); ?>
				<?php endif; ?>
			</article>
			<?php if ( is_singular() && ( comments_open() || get_comments_number() ) ) : ?>
				<?php comments_template(); ?>
			<?php endif; ?>
		<?php endwhile; ?>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<h1><?php esc_html_e( 'Page not found', 'geyk-renewal' ); ?></h1>
		<?php get_search_form(); ?>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
