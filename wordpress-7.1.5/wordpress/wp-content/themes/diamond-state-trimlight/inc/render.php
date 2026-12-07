<?php
/**
 * Front-end markup for Diamond State blocks.
 *
 * @package Diamond_State_Trimlight
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Open a block root element.
 *
 * @param string               $tag        Element name.
 * @param string               $class      Extra classes.
 * @param array<string, mixed> $attributes Block attributes, unused except to keep call sites obvious.
 * @param string               $extra      Raw extra attributes, already escaped.
 */
function dsl_open( $tag, $class, $extra = '' ) {
	$attrs = '';
	if ( class_exists( 'WP_Block_Supports' ) && ! empty( WP_Block_Supports::$block_to_render ) ) {
		$attrs = get_block_wrapper_attributes( array( 'class' => 'dsl ' . $class ) );
	}
	if ( '' === $attrs ) {
		$attrs = 'class="' . esc_attr( 'dsl ' . $class ) . '"';
	}
	echo '<' . tag_escape( $tag ) . ' ' . $attrs . $extra . '>';
}

/**
 * Site header.
 *
 * @param array<string, mixed> $attributes Block attributes.
 */
function dsl_render_site_header( $attributes, $content = '', $block = null ) {
	$links = dsl_items( $attributes, 'links' );
	$phone = dsl_str( $attributes, 'phone' );
	$logo  = dsl_str( $attributes, 'logoUrl' );
	$alt   = dsl_str( $attributes, 'logoAlt' );
	ob_start();
	dsl_open( 'header', 'dsl-header', ' data-dsl-nav' );
	echo dsl_rainbow();
	?>
	<div class="dsl-wrap dsl-header__bar">
		<a class="dsl-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php if ( $logo ) : ?>
				<img src="<?php echo esc_url( $logo ); ?>" alt="<?php echo esc_attr( $alt ); ?>">
			<?php else : ?>
				<?php echo esc_html( $alt ); ?>
			<?php endif; ?>
		</a>
		<nav class="dsl-header__nav" aria-label="<?php esc_attr_e( 'Primary', 'dsl' ); ?>">
			<?php echo dsl_nav_anchors( $links, 'dsl-header__link' ); ?>
		</nav>
		<div class="dsl-header__actions">
			<?php echo dsl_phone_link( $phone, 'dsl-phone dsl-header__phone' ); ?>
			<?php echo dsl_btn( dsl_str( $attributes, 'quoteLabel' ), dsl_str( $attributes, 'quoteUrl' ) ); ?>
		</div>
		<button type="button" class="dsl-header__toggle" data-menu-open aria-expanded="false" aria-label="<?php esc_attr_e( 'Open menu', 'dsl' ); ?>">
			<?php esc_html_e( 'Menu', 'dsl' ); ?>
		</button>
	</div>
	<div class="dsl-nav__panel" data-menu-panel hidden>
		<div class="dsl-nav__top">
			<?php if ( $logo ) : ?>
				<img src="<?php echo esc_url( $logo ); ?>" alt="">
			<?php endif; ?>
			<button type="button" class="dsl-header__toggle" data-menu-close><?php esc_html_e( 'Close', 'dsl' ); ?></button>
		</div>
		<nav class="dsl-nav__links" aria-label="<?php esc_attr_e( 'Mobile', 'dsl' ); ?>">
			<?php echo dsl_nav_anchors( $links, 'dsl-nav__link' ); ?>
			<?php echo dsl_phone_link( $phone, 'dsl-phone dsl-nav__phone' ); ?>
		</nav>
		<div class="dsl-nav__cta"><?php echo dsl_btn( dsl_str( $attributes, 'quoteLabel' ), dsl_str( $attributes, 'quoteUrl' ) ); ?></div>
	</div>
	</header>
	<?php
	return (string) ob_get_clean();
}

/**
 * Homepage hero slideshow.
 *
 * @param array<string, mixed> $attributes Block attributes.
 */
function dsl_render_hero( $attributes, $content = '', $block = null ) {
	$slides = array_values( array_filter( dsl_items( $attributes, 'slides' ), 'is_array' ) );
	$total  = count( $slides );
	$first  = $total ? $slides[0] : array();
	ob_start();
	dsl_open( 'section', 'dsl-hero', ' data-dsl-hero' );
	foreach ( $slides as $index => $slide ) {
		$url   = dsl_str( $slide, 'url' );
		$title = dsl_str( $slide, 'title' );
		$tag   = dsl_str( $slide, 'tag' );
		if ( '' === $url ) {
			continue;
		}
		$active = 0 === $index;
		?>
		<div class="dsl-hero__slide<?php echo $active ? ' is-active is-drift' : ''; ?>" data-slide <?php echo $active ? '' : 'aria-hidden="true"'; ?>>
			<img
				src="<?php echo esc_url( $url ); ?>"
				alt="<?php echo esc_attr( $title ); ?>"
				data-title="<?php echo esc_attr( $title ); ?>"
				data-tag="<?php echo esc_attr( $tag ); ?>"
				<?php echo $active ? 'fetchpriority="high"' : 'loading="lazy"'; ?>
				decoding="async"
			>
		</div>
		<?php
	}
	?>
	<div class="dsl-hero__shade" aria-hidden="true"></div>
	<div class="dsl-hero__content">
		<div class="dsl-rise">
			<h1 class="dsl-h1"><?php echo esc_html( dsl_str( $attributes, 'heading' ) ); ?></h1>
			<?php if ( dsl_str( $attributes, 'text' ) ) : ?>
				<p class="dsl-hero__text"><?php echo esc_html( dsl_str( $attributes, 'text' ) ); ?></p>
			<?php endif; ?>
			<div class="dsl-actions">
				<?php echo dsl_btn( dsl_str( $attributes, 'quoteLabel' ), dsl_str( $attributes, 'quoteUrl' ) ); ?>
				<?php echo dsl_phone_link( dsl_str( $attributes, 'phone' ), 'dsl-phone dsl-hero__phone' ); ?>
			</div>
		</div>
	</div>
	<?php if ( $total > 1 ) : ?>
		<div class="dsl-hero__dots" role="tablist" aria-label="<?php esc_attr_e( 'Hero photos', 'dsl' ); ?>">
			<?php foreach ( $slides as $index => $slide ) : ?>
				<button
					type="button"
					class="dsl-hero__dot<?php echo 0 === $index ? ' is-active' : ''; ?>"
					data-dot
					role="tab"
					aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>"
					aria-label="<?php echo esc_attr( dsl_str( $slide, 'title' ) . ', photo ' . ( $index + 1 ) . ' of ' . $total ); ?>"
				></button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
	<p class="dsl-sr" data-live aria-live="polite"><?php echo esc_html( trim( dsl_str( $first, 'title' ) . ( dsl_str( $first, 'tag' ) ? ', ' . dsl_str( $first, 'tag' ) : '' ) ) ); ?></p>
	</section>
	<?php
	return (string) ob_get_clean();
}

/**
 * Three feature cards.
 *
 * @param array<string, mixed> $attributes Block attributes.
 */
function dsl_render_points( $attributes, $content = '', $block = null ) {
	ob_start();
	dsl_open( 'section', 'dsl-section dsl-points' );
	?>
	<div class="dsl-wrap">
		<h2 class="dsl-h2 dsl-center reveal"><?php echo esc_html( dsl_str( $attributes, 'heading' ) ); ?></h2>
		<div class="dsl-points__grid stagger">
			<?php foreach ( dsl_items( $attributes, 'items' ) as $item ) : ?>
				<?php if ( ! is_array( $item ) ) { continue; } ?>
				<div class="dsl-card reveal">
					<h3 class="dsl-h3"><?php echo esc_html( dsl_str( $item, 'title' ) ); ?></h3>
					<p><?php echo esc_html( dsl_str( $item, 'text' ) ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	</section>
	<?php
	return (string) ob_get_clean();
}

/**
 * Image and text split.
 *
 * @param array<string, mixed> $attributes Block attributes.
 */
function dsl_render_split( $attributes, $content = '', $block = null ) {
	ob_start();
	dsl_open( 'section', 'dsl-section dsl-split' );
	?>
	<div class="dsl-wrap dsl-split__grid stagger">
		<?php if ( dsl_str( $attributes, 'imageUrl' ) ) : ?>
			<img class="dsl-media reveal" src="<?php echo esc_url( dsl_str( $attributes, 'imageUrl' ) ); ?>" alt="<?php echo esc_attr( dsl_str( $attributes, 'imageAlt' ) ); ?>" loading="lazy" decoding="async">
		<?php endif; ?>
		<div class="dsl-split__copy reveal">
			<h2 class="dsl-h2"><?php echo esc_html( dsl_str( $attributes, 'heading' ) ); ?></h2>
			<?php echo dsl_paragraphs( dsl_str( $attributes, 'body' ), 'dsl-lead' ); ?>
		</div>
	</div>
	</section>
	<?php
	return (string) ob_get_clean();
}

/**
 * Selected installs that link to the portfolio page.
 *
 * @param array<string, mixed> $attributes Block attributes.
 */
function dsl_render_work_grid( $attributes, $content = '', $block = null ) {
	$href = dsl_url( dsl_str( $attributes, 'linkUrl' ) );
	ob_start();
	dsl_open( 'section', 'dsl-section dsl-work' );
	?>
	<div class="dsl-wrap">
		<div class="dsl-split-head">
			<h2 class="dsl-h2"><?php echo esc_html( dsl_str( $attributes, 'heading' ) ); ?></h2>
			<?php if ( dsl_str( $attributes, 'linkLabel' ) && $href ) : ?>
				<a class="dsl-link" href="<?php echo esc_url( $href ); ?>"><?php echo esc_html( dsl_str( $attributes, 'linkLabel' ) ); ?></a>
			<?php endif; ?>
		</div>
		<div class="dsl-work__grid stagger">
			<?php foreach ( dsl_items( $attributes, 'items' ) as $item ) : ?>
				<?php
				if ( ! is_array( $item ) || '' === dsl_str( $item, 'url' ) ) {
					continue;
				}
				$item_href = dsl_url( dsl_str( $item, 'href' ) ? dsl_str( $item, 'href' ) : dsl_str( $attributes, 'linkUrl' ) );
				?>
				<a class="dsl-shot reveal" href="<?php echo esc_url( $item_href ); ?>">
					<span class="zoom"><img class="dsl-media" src="<?php echo esc_url( dsl_str( $item, 'url' ) ); ?>" alt="<?php echo esc_attr( dsl_str( $item, 'title' ) ); ?>" loading="lazy" decoding="async"></span>
					<p class="dsl-shot__title"><?php echo esc_html( dsl_str( $item, 'title' ) ); ?></p>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
	</section>
	<?php
	return (string) ob_get_clean();
}

/**
 * Quote over a photo.
 *
 * @param array<string, mixed> $attributes Block attributes.
 */
function dsl_render_quote_band( $attributes, $content = '', $block = null ) {
	ob_start();
	dsl_open( 'section', 'dsl-quote' );
	if ( dsl_str( $attributes, 'imageUrl' ) ) :
		?>
		<img class="dsl-quote__bg" src="<?php echo esc_url( dsl_str( $attributes, 'imageUrl' ) ); ?>" alt="" loading="lazy" decoding="async">
	<?php endif; ?>
	<div class="dsl-quote__shade" aria-hidden="true"></div>
	<div class="dsl-quote__inner reveal">
		<p class="dsl-quote__text"><?php echo esc_html( dsl_str( $attributes, 'quote' ) ); ?></p>
		<?php if ( dsl_str( $attributes, 'attribution' ) ) : ?>
			<p class="dsl-quote__by"><?php echo esc_html( dsl_str( $attributes, 'attribution' ) ); ?></p>
		<?php endif; ?>
	</div>
	</section>
	<?php
	return (string) ob_get_clean();
}

/**
 * Questions and answers.
 *
 * @param array<string, mixed> $attributes Block attributes.
 */
function dsl_render_faq( $attributes, $content = '', $block = null ) {
	ob_start();
	dsl_open( 'section', 'dsl-section dsl-faq' );
	?>
	<div class="dsl-wrap dsl-faq__grid">
		<div class="reveal">
			<h2 class="dsl-h2 dsl-h2--fixed"><?php echo esc_html( dsl_str( $attributes, 'heading' ) ); ?></h2>
			<?php if ( dsl_str( $attributes, 'intro' ) ) : ?>
				<p class="dsl-faq__intro"><?php echo esc_html( dsl_str( $attributes, 'intro' ) ); ?></p>
			<?php endif; ?>
			<div class="dsl-faq__button"><?php echo dsl_btn( dsl_str( $attributes, 'buttonLabel' ), dsl_str( $attributes, 'buttonUrl' ) ); ?></div>
		</div>
		<dl class="dsl-faq__list stagger">
			<?php foreach ( dsl_items( $attributes, 'items' ) as $item ) : ?>
				<?php if ( ! is_array( $item ) ) { continue; } ?>
				<div class="dsl-faq__item reveal">
					<dt><?php echo esc_html( dsl_str( $item, 'q' ) ); ?></dt>
					<dd><?php echo esc_html( dsl_str( $item, 'a' ) ); ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	</div>
	</section>
	<?php
	return (string) ob_get_clean();
}

/**
 * Closing call to action.
 *
 * @param array<string, mixed> $attributes Block attributes.
 */
function dsl_render_cta( $attributes, $content = '', $block = null ) {
	ob_start();
	dsl_open( 'section', 'dsl-cta' );
	?>
	<div class="reveal">
		<h2 class="dsl-h2 dsl-h2--fixed"><?php echo esc_html( dsl_str( $attributes, 'heading' ) ); ?></h2>
		<?php if ( dsl_str( $attributes, 'text' ) ) : ?>
			<p class="dsl-cta__text"><?php echo esc_html( dsl_str( $attributes, 'text' ) ); ?></p>
		<?php endif; ?>
		<div class="dsl-actions dsl-actions--center">
			<?php echo dsl_btn( dsl_str( $attributes, 'buttonLabel' ), dsl_str( $attributes, 'buttonUrl' ), 'light' ); ?>
			<?php echo dsl_phone_link( dsl_str( $attributes, 'phone' ), 'dsl-phone dsl-cta__phone' ); ?>
		</div>
	</div>
	</section>
	<?php
	return (string) ob_get_clean();
}

/**
 * Interior page hero.
 *
 * @param array<string, mixed> $attributes Block attributes.
 */
function dsl_render_page_hero( $attributes, $content = '', $block = null ) {
	ob_start();
	dsl_open( 'section', 'dsl-page-hero' );
	if ( dsl_str( $attributes, 'imageUrl' ) ) :
		?>
		<img class="dsl-page-hero__bg" src="<?php echo esc_url( dsl_str( $attributes, 'imageUrl' ) ); ?>" alt="" fetchpriority="high" decoding="async">
	<?php endif; ?>
	<div class="dsl-page-hero__shade" aria-hidden="true"></div>
	<div class="dsl-page-hero__content">
		<div class="dsl-wrap dsl-rise">
			<h1><?php echo esc_html( dsl_str( $attributes, 'title' ) ); ?></h1>
			<?php if ( dsl_str( $attributes, 'subtitle' ) ) : ?>
				<p><?php echo esc_html( dsl_str( $attributes, 'subtitle' ) ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	</section>
	<?php
	return (string) ob_get_clean();
}

/**
 * Filterable portfolio and lightbox.
 *
 * @param array<string, mixed> $attributes Block attributes.
 */
function dsl_render_portfolio( $attributes, $content = '', $block = null ) {
	$items = array();
	$tags  = array();
	foreach ( dsl_items( $attributes, 'items' ) as $item ) {
		if ( ! is_array( $item ) || '' === dsl_str( $item, 'url' ) ) {
			continue;
		}
		$items[] = $item;
		$tag = dsl_str( $item, 'tag' );
		if ( '' !== $tag && ! in_array( $tag, $tags, true ) ) {
			$tags[] = $tag;
		}
	}
	$count = count( $items );
	ob_start();
	dsl_open( 'section', 'dsl-section dsl-section--md dsl-portfolio', ' data-dsl-portfolio' );
	?>
	<div class="dsl-wrap">
		<div class="dsl-portfolio__bar">
			<div class="dsl-filters">
				<button type="button" class="is-active" data-filter="All"><?php esc_html_e( 'All', 'dsl' ); ?></button>
				<?php foreach ( $tags as $tag ) : ?>
					<button type="button" data-filter="<?php echo esc_attr( $tag ); ?>"><?php echo esc_html( $tag ); ?></button>
				<?php endforeach; ?>
			</div>
			<p class="dsl-count" data-count><?php echo esc_html( $count . ' ' . ( 1 === $count ? 'project' : 'projects' ) ); ?></p>
		</div>
		<div class="dsl-portfolio__grid stagger">
			<?php foreach ( $items as $item ) : ?>
				<?php $full = dsl_str( $item, 'full' ) ? dsl_str( $item, 'full' ) : dsl_str( $item, 'url' ); ?>
				<button
					type="button"
					class="dsl-shot reveal"
					data-item
					data-tag="<?php echo esc_attr( dsl_str( $item, 'tag' ) ); ?>"
					data-full="<?php echo esc_url( $full ); ?>"
					data-title="<?php echo esc_attr( dsl_str( $item, 'title' ) ); ?>"
				>
					<span class="zoom"><img class="dsl-media" src="<?php echo esc_url( dsl_str( $item, 'url' ) ); ?>" alt="<?php echo esc_attr( dsl_str( $item, 'title' ) ); ?>" loading="lazy" decoding="async"></span>
					<p class="dsl-shot__name"><?php echo esc_html( dsl_str( $item, 'title' ) ); ?></p>
					<p class="dsl-shot__tag"><?php echo esc_html( dsl_str( $item, 'tag' ) ); ?></p>
				</button>
			<?php endforeach; ?>
		</div>
		<div class="dsl-portfolio__cta">
			<h2 class="dsl-h2 dsl-h2--fixed"><?php echo esc_html( dsl_str( $attributes, 'ctaHeading' ) ); ?></h2>
			<?php if ( dsl_str( $attributes, 'ctaText' ) ) : ?>
				<p><?php echo esc_html( dsl_str( $attributes, 'ctaText' ) ); ?></p>
			<?php endif; ?>
			<div class="dsl-portfolio__button"><?php echo dsl_btn( dsl_str( $attributes, 'ctaLabel' ), dsl_str( $attributes, 'ctaUrl' ) ); ?></div>
		</div>
	</div>
	</section>
	<?php
	return (string) ob_get_clean();
}

/**
 * Contact details and message form.
 *
 * @param array<string, mixed> $attributes Block attributes.
 */
function dsl_render_contact( $attributes, $content = '', $block = null ) {
	$preview = defined( 'REST_REQUEST' ) && REST_REQUEST;
	$sent    = ! $preview && isset( $_GET['dsl_sent'] ) && '1' === $_GET['dsl_sent'];
	$error   = ! $preview && isset( $_GET['dsl_error'] ) && '1' === $_GET['dsl_error'];
	$page    = get_permalink();
	if ( ! is_string( $page ) || '' === $page ) {
		$page = home_url( '/' );
	}
	$page = remove_query_arg( array( 'dsl_sent', 'dsl_error' ), $page );
	ob_start();
	dsl_open( 'section', 'dsl-section dsl-section--md dsl-contact' );
	?>
	<div class="dsl-wrap dsl-contact__grid">
		<div class="reveal">
			<?php if ( dsl_str( $attributes, 'imageUrl' ) ) : ?>
				<img class="dsl-media" src="<?php echo esc_url( dsl_str( $attributes, 'imageUrl' ) ); ?>" alt="<?php echo esc_attr( dsl_str( $attributes, 'imageAlt' ) ); ?>" loading="lazy" decoding="async">
			<?php endif; ?>
			<?php if ( dsl_str( $attributes, 'leadTitle' ) ) : ?>
				<p class="dsl-contact__lead"><?php echo esc_html( dsl_str( $attributes, 'leadTitle' ) ); ?></p>
			<?php endif; ?>
			<p class="dsl-contact__note">
				<?php echo esc_html( dsl_str( $attributes, 'leadBefore' ) ); ?>
				<?php
				$phone_link = dsl_phone_link( dsl_str( $attributes, 'phone' ), 'dsl-phone dsl-phone--brand' );
				if ( $phone_link ) {
					echo ' ' . $phone_link . '.';
				}
				?>
			</p>
			<div class="dsl-contact__cta"><?php echo dsl_btn( dsl_str( $attributes, 'quoteLabel' ), dsl_str( $attributes, 'quoteUrl' ) ); ?></div>
			<dl class="dsl-info">
				<?php foreach ( dsl_items( $attributes, 'info' ) as $row ) : ?>
					<?php
					if ( ! is_array( $row ) ) {
						continue;
					}
					$href = dsl_str( $row, 'href' );
					?>
					<div>
						<dt><?php echo esc_html( dsl_str( $row, 'label' ) ); ?></dt>
						<dd>
							<?php if ( '' !== $href ) : ?>
								<?php $resolved = dsl_url( $href ); ?>
								<a href="<?php echo esc_url( $resolved ); ?>"<?php echo dsl_external_attrs( $resolved ); ?>><?php echo esc_html( dsl_str( $row, 'value' ) ); ?></a>
							<?php else : ?>
								<?php echo esc_html( dsl_str( $row, 'value' ) ); ?>
							<?php endif; ?>
						</dd>
					</div>
				<?php endforeach; ?>
			</dl>
			<div class="dsl-social">
				<?php if ( dsl_str( $attributes, 'facebookUrl' ) ) : ?>
					<a href="<?php echo esc_url( dsl_str( $attributes, 'facebookUrl' ) ); ?>" target="_blank" rel="noreferrer noopener"><?php echo esc_html( dsl_str( $attributes, 'facebookLabel' ) ); ?></a>
				<?php endif; ?>
				<?php if ( dsl_str( $attributes, 'instagramUrl' ) ) : ?>
					<a href="<?php echo esc_url( dsl_str( $attributes, 'instagramUrl' ) ); ?>" target="_blank" rel="noreferrer noopener"><?php echo esc_html( dsl_str( $attributes, 'instagramLabel' ) ); ?></a>
				<?php endif; ?>
			</div>
		</div>
		<div class="reveal">
			<h2 class="dsl-h2 dsl-h2--fixed"><?php echo esc_html( dsl_str( $attributes, 'formHeading' ) ); ?></h2>
			<?php if ( $sent ) : ?>
				<div class="dsl-thanks">
					<p class="dsl-thanks__title"><?php echo esc_html( dsl_str( $attributes, 'thanksHeading' ) ); ?></p>
					<p><?php echo esc_html( dsl_str( $attributes, 'thanksText' ) ); ?></p>
					<a class="dsl-inline" href="<?php echo esc_url( $page ); ?>"><?php echo esc_html( dsl_str( $attributes, 'anotherLabel' ) ); ?></a>
				</div>
			<?php else : ?>
				<?php if ( $error ) : ?>
					<p class="dsl-form-error" role="alert"><?php esc_html_e( 'Something went wrong. Please call us or try again.', 'dsl' ); ?></p>
				<?php endif; ?>
				<form class="dsl-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"<?php echo $preview ? ' onsubmit="return false;"' : ''; ?>>
					<input type="hidden" name="action" value="dsl_contact">
					<input type="hidden" name="redirect" value="<?php echo esc_url( $page ); ?>">
					<?php wp_nonce_field( 'dsl_contact' ); ?>
					<div class="dsl-hp" aria-hidden="true">
						<label><?php esc_html_e( 'Company', 'dsl' ); ?><input type="text" name="company" tabindex="-1" autocomplete="off"></label>
					</div>
					<label class="dsl-field">
						<span><?php esc_html_e( 'Your name', 'dsl' ); ?></span>
						<input required name="name" autocomplete="name" placeholder="<?php esc_attr_e( 'Jane Smith', 'dsl' ); ?>">
					</label>
					<div class="dsl-form__row">
						<label class="dsl-field">
							<span><?php esc_html_e( 'Email', 'dsl' ); ?></span>
							<input required type="email" name="email" autocomplete="email" placeholder="<?php esc_attr_e( 'name@email.com', 'dsl' ); ?>">
						</label>
						<label class="dsl-field">
							<span><?php esc_html_e( 'Phone', 'dsl' ); ?></span>
							<input type="tel" name="phone" data-dsl-phone inputmode="tel" autocomplete="tel" pattern="\(\d{3}\) \d{3}-\d{4}" title="<?php esc_attr_e( 'Enter a 10-digit phone number', 'dsl' ); ?>" placeholder="<?php esc_attr_e( '(501) 555-0100', 'dsl' ); ?>">
						</label>
					</div>
					<label class="dsl-field">
						<span><?php esc_html_e( 'How can we help?', 'dsl' ); ?></span>
						<textarea required name="msg" rows="5" placeholder="<?php esc_attr_e( 'Tell us about your home or business.', 'dsl' ); ?>"></textarea>
					</label>
					<button class="dsl-btn" type="submit"<?php echo $preview ? ' disabled' : ''; ?>><?php esc_html_e( 'Send message', 'dsl' ); ?></button>
				</form>
			<?php endif; ?>
		</div>
	</div>
	</section>
	<?php
	return (string) ob_get_clean();
}

/**
 * Site footer.
 *
 * @param array<string, mixed> $attributes Block attributes.
 */
function dsl_render_site_footer( $attributes, $content = '', $block = null ) {
	$logo = dsl_str( $attributes, 'logoUrl' );
	ob_start();
	dsl_open( 'footer', 'dsl-footer' );
	echo dsl_rainbow();
	?>
	<div class="dsl-wrap dsl-footer__inner">
		<div class="dsl-footer__grid">
			<div>
				<a class="dsl-footer__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php if ( $logo ) : ?>
						<img src="<?php echo esc_url( $logo ); ?>" alt="<?php echo esc_attr( dsl_str( $attributes, 'logoAlt' ) ); ?>">
					<?php else : ?>
						<?php echo esc_html( dsl_str( $attributes, 'logoAlt' ) ); ?>
					<?php endif; ?>
				</a>
				<p class="dsl-footer__blurb"><?php echo esc_html( dsl_str( $attributes, 'blurb' ) ); ?></p>
			</div>
			<div>
				<p class="dsl-footer__label"><?php echo esc_html( dsl_str( $attributes, 'phoneHeading' ) ); ?></p>
				<p class="dsl-footer__address"><?php echo nl2br( esc_html( dsl_str( $attributes, 'address' ) ) ); ?></p>
				<?php echo dsl_phone_link( dsl_str( $attributes, 'phone' ), 'dsl-phone dsl-phone--brand dsl-footer__phone' ); ?>
				<?php if ( dsl_str( $attributes, 'email' ) ) : ?>
					<a class="dsl-footer__email" href="<?php echo esc_url( 'mailto:' . dsl_str( $attributes, 'email' ) ); ?>"><?php echo esc_html( dsl_str( $attributes, 'email' ) ); ?></a>
				<?php endif; ?>
			</div>
			<div>
				<nav class="dsl-footer__links" aria-label="<?php esc_attr_e( 'Footer', 'dsl' ); ?>">
					<?php echo dsl_nav_anchors( dsl_items( $attributes, 'links' ), 'dsl-footer__link' ); ?>
					<?php if ( dsl_str( $attributes, 'facebookUrl' ) ) : ?>
						<a href="<?php echo esc_url( dsl_str( $attributes, 'facebookUrl' ) ); ?>" target="_blank" rel="noreferrer noopener"><?php echo esc_html( dsl_str( $attributes, 'facebookLabel' ) ); ?></a>
					<?php endif; ?>
					<?php if ( dsl_str( $attributes, 'instagramUrl' ) ) : ?>
						<a href="<?php echo esc_url( dsl_str( $attributes, 'instagramUrl' ) ); ?>" target="_blank" rel="noreferrer noopener"><?php echo esc_html( dsl_str( $attributes, 'instagramLabel' ) ); ?></a>
					<?php endif; ?>
				</nav>
				<div class="dsl-footer__cta"><?php echo dsl_btn( dsl_str( $attributes, 'quoteLabel' ), dsl_str( $attributes, 'quoteUrl' ) ); ?></div>
			</div>
		</div>
		<p class="dsl-footer__copy">© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( dsl_str( $attributes, 'copyright' ) ); ?></p>
	</div>
	</footer>
	<?php
	return (string) ob_get_clean();
}

/**
 * Simple message used by the 404 template.
 *
 * @param array<string, mixed> $attributes Block attributes.
 */
function dsl_render_message( $attributes, $content = '', $block = null ) {
	ob_start();
	dsl_open( 'section', 'dsl-message' );
	?>
	<div class="dsl-wrap">
		<h1 class="dsl-h2"><?php echo esc_html( dsl_str( $attributes, 'title' ) ); ?></h1>
		<?php if ( dsl_str( $attributes, 'text' ) ) : ?>
			<p><?php echo esc_html( dsl_str( $attributes, 'text' ) ); ?></p>
		<?php endif; ?>
		<div class="dsl-actions">
			<?php echo dsl_btn( dsl_str( $attributes, 'buttonLabel' ), dsl_str( $attributes, 'buttonUrl' ) ); ?>
			<?php echo dsl_phone_link( dsl_str( $attributes, 'phone' ), 'dsl-phone dsl-phone--brand' ); ?>
		</div>
	</div>
	</section>
	<?php
	return (string) ob_get_clean();
}
