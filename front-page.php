<?php
get_header();
$beispielseite_about_page    = get_page_by_path( 'ueber-uns' );
$beispielseite_contact_page  = get_page_by_path( 'kontakt' );
$beispielseite_about_url     = $beispielseite_about_page ? get_permalink( $beispielseite_about_page ) : home_url( '/#ueber-uns' );
$beispielseite_contact_url   = $beispielseite_contact_page ? get_permalink( $beispielseite_contact_page ) : home_url( '/#kontakt' );
$beispielseite_recent_posts  = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'no_found_rows'       => true,
		'ignore_sticky_posts' => true,
	)
);
?>
<main id="primary" class="site-main">
	<section class="hero">
		<div class="container hero-inner">
			<p class="eyebrow"><?php esc_html_e( 'Willkommen', 'beispielseite' ); ?></p>
			<h1><?php bloginfo( 'name' ); ?></h1>
			<p class="hero-text">
				<?php
				$beispielseite_tagline = get_bloginfo( 'description', 'display' );
				echo esc_html( $beispielseite_tagline ? $beispielseite_tagline : __( 'Eine neue WordPress-Seite mit Beispielinhalten.', 'beispielseite' ) );
				?>
			</p>
			<div class="hero-actions">
				<a class="button" href="<?php echo esc_url( $beispielseite_about_url ); ?>"><?php esc_html_e( 'Über uns entdecken', 'beispielseite' ); ?></a>
				<a class="button button-secondary" href="<?php echo esc_url( $beispielseite_contact_url ); ?>"><?php esc_html_e( 'Kontakt aufnehmen', 'beispielseite' ); ?></a>
			</div>
		</div>
	</section>

	<section id="ueber-uns" class="section">
		<div class="container">
			<div class="section-heading">
				<p class="eyebrow"><?php esc_html_e( 'Beispielseite', 'beispielseite' ); ?></p>
				<h2><?php esc_html_e( 'Über dieses Theme', 'beispielseite' ); ?></h2>
			</div>
			<div class="feature-grid">
				<article class="feature-card">
					<h3><?php esc_html_e( 'Responsiv', 'beispielseite' ); ?></h3>
					<p><?php esc_html_e( 'Das Layout passt sich Smartphone, Tablet und Desktop-Bildschirmen an.', 'beispielseite' ); ?></p>
				</article>
				<article class="feature-card">
					<h3><?php esc_html_e( 'Flexibel', 'beispielseite' ); ?></h3>
					<p><?php esc_html_e( 'Seiten, Beiträge, Menüs, Logos und Bilder lassen sich über WordPress verwalten.', 'beispielseite' ); ?></p>
				</article>
				<article class="feature-card">
					<h3><?php esc_html_e( 'Ohne Abhängigkeiten', 'beispielseite' ); ?></h3>
					<p><?php esc_html_e( 'Das Theme benötigt keine externen Frameworks oder JavaScript-Bibliotheken.', 'beispielseite' ); ?></p>
				</article>
			</div>
		</div>
	</section>

	<section id="beitraege" class="section section-muted">
		<div class="container">
			<div class="section-heading">
				<p class="eyebrow"><?php esc_html_e( 'Neuigkeiten', 'beispielseite' ); ?></p>
				<h2><?php esc_html_e( 'Aktuelle Beiträge', 'beispielseite' ); ?></h2>
			</div>
			<?php if ( $beispielseite_recent_posts->have_posts() ) : ?>
				<div class="post-grid">
					<?php
					while ( $beispielseite_recent_posts->have_posts() ) :
						$beispielseite_recent_posts->the_post();
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
							<?php if ( has_post_thumbnail() ) : ?>
								<a class="post-thumbnail" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'medium' ); ?></a>
							<?php endif; ?>
							<h3 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p><?php echo esc_html( get_the_excerpt() ); ?></p>
							<a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Beitrag lesen', 'beispielseite' ); ?></a>
						</article>
					<?php endwhile; ?>
				</div>
			<?php else : ?>
				<p class="empty-state"><?php esc_html_e( 'Sobald Sie einen Beitrag erstellen, erscheint er hier.', 'beispielseite' ); ?></p>
			<?php endif; ?>
			<?php wp_reset_postdata(); ?>
		</div>
	</section>

	<section id="kontakt" class="section">
		<div class="container contact-panel">
			<div>
				<p class="eyebrow"><?php esc_html_e( 'Kontakt', 'beispielseite' ); ?></p>
				<h2><?php esc_html_e( 'Bereit für Ihre eigene Seite?', 'beispielseite' ); ?></h2>
				<p><?php esc_html_e( 'Ersetzen Sie die Beispielinhalte über den WordPress-Editor.', 'beispielseite' ); ?></p>
			</div>
			<a class="button button-secondary" href="<?php echo esc_url( $beispielseite_contact_url ); ?>"><?php esc_html_e( 'Kontaktseite öffnen', 'beispielseite' ); ?></a>
		</div>
	</section>
</main>
<?php
get_footer();
