<?php
get_header();
?>
<main id="primary" class="site-main">
	<div class="container">
		<?php if ( is_home() ) : ?>
			<header class="page-header">
				<h1><?php esc_html_e( 'Beiträge', 'beispielseite' ); ?></h1>
			</header>
		<?php elseif ( is_archive() ) : ?>
			<?php the_archive_title( '<header class="page-header"><h1>', '</h1></header>' ); ?>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<div class="post-list">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
						<header class="entry-header">
							<h2 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<p class="entry-meta"><?php echo esc_html( get_the_date() ); ?></p>
						</header>
						<?php if ( has_post_thumbnail() ) : ?>
							<a class="post-thumbnail" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'large' ); ?></a>
						<?php endif; ?>
						<div class="entry-content"><?php the_excerpt(); ?></div>
						<a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Beitrag lesen', 'beispielseite' ); ?></a>
					</article>
				<?php endwhile; ?>
			</div>
			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 2,
					'prev_text' => __( 'Zurück', 'beispielseite' ),
					'next_text' => __( 'Weiter', 'beispielseite' ),
				)
			);
			?>
		<?php else : ?>
			<section class="empty-state">
				<h1><?php esc_html_e( 'Keine Beiträge gefunden', 'beispielseite' ); ?></h1>
				<p><?php esc_html_e( 'Erstellen Sie über WordPress einen ersten Beitrag.', 'beispielseite' ); ?></p>
			</section>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
