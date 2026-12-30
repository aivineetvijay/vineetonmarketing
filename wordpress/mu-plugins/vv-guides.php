<?php
/**
 * Plugin Name: VV Guides
 * Description: Front-end extras for the guide pages (/guides/<slug>/, pages with the vv_guide meta):
 *              a Copy button on every "Copy this message" prompt box, a route rail that highlights the section
 *              being read, a hero with the banner as its background on guides and the hub (preloaded, never lazy-loaded), and 301
 *              redirects for guides whose address changed.
 * Version:     1.4.6
 *
 * Install: copy to wp-content/mu-plugins/vv-guides.php (must-use plugins load automatically).
 */

defined( 'ABSPATH' ) || exit;

/* Permanent redirects for guides whose address changed (old path => new path). */
const VV_GUIDES_MOVED = array(
	'/guides/deploy-website-claude-code-github-vercel/' => '/guides/claude-code-website/', // 8 Dec 2026, keyword "Claude Code website".
	'/guides/create-website-for-business/' => '/guides/how-to-create-a-website/', // 10 Dec 2026, keyword "how to create a website".
	'/guides/google-business-profile/' => '/guides/how-to-create-google-business-profile/', // 30 Dec 2026, keyword "how to create Google Business Profile".
);
add_action( 'template_redirect', function () {
	$path = trailingslashit( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ) );
	if ( isset( VV_GUIDES_MOVED[ $path ] ) ) {
		$query = (string) wp_parse_url( $_SERVER['REQUEST_URI'], PHP_URL_QUERY );
		wp_safe_redirect( home_url( VV_GUIDES_MOVED[ $path ] ) . ( $query ? '?' . $query : '' ), 301, 'vv-guides' );
		exit;
	}
}, 1 );

function vv_guides_is_guide() {
	return is_page() && get_post_meta( get_queried_object_id(), 'vv_guide', true );
}

/* Pages with a background-image hero: every guide, and the Guides hub. */
function vv_guides_has_hero() {
	return is_page() && ( vv_guides_is_guide() || get_post_meta( get_queried_object_id(), 'vv_guides_hub', true ) );
}

/* The hero image is cropped with object-fit:cover, so it renders wider than the screen whenever it is wider
   than the box (a 3:1 photo in a 2.2:1 desktop stage, 2:1 tablet band or 16:10 phone band). "100vw" would make
   the browser pick a file that is then stretched, so the sizes hint is worked out from the image's own ratio. */
/* A guide can have its own 16:10 banner for tablets and phones (post meta vv_guide_banner_mobile). */
function vv_guides_mobile_banner() {
	$mid = vv_guides_is_guide() ? (int) get_post_meta( get_queried_object_id(), 'vv_guide_banner_mobile', true ) : 0;
	return ( $mid && wp_attachment_is_image( $mid ) ) ? $mid : 0;
}

function vv_guides_hero_sizes( $id ) {
	$m = wp_get_attachment_metadata( $id );
	$r = ( ! empty( $m['width'] ) && ! empty( $m['height'] ) ) ? $m['width'] / $m['height'] : 2;
	$f = function ( $x ) { return rtrim( rtrim( number_format( $x, 1, '.', '' ), '0' ), '.' ); };
	return '(max-width:767px) ' . $f( max( 100, $r * 62.5 ) ) . 'vw, (max-width:1024px) ' . $f( max( 100, $r * 50 ) ) . 'vw, '
		. 'max(100vw, ' . $f( $r * 560 ) . 'px, min(' . $f( $r * 46 ) . 'vw, ' . $f( $r * 720 ) . 'px))';
}

/* Banner: preload it (with its srcset) so the first fold paints with the image. */
add_action( 'wp_head', function () {
	if ( ! vv_guides_has_hero() ) {
		return;
	}
	$id  = (int) get_post_meta( get_queried_object_id(), 'vv_guide_banner', true );
	$src = $id ? wp_get_attachment_image_url( $id, 'full' ) : '';
	if ( ! $src ) {
		return;
	}
	$set = wp_get_attachment_image_srcset( $id, 'full' );
	$mid = vv_guides_mobile_banner();
	echo '<link rel="preload" as="image" href="' . esc_url( $src ) . '"'
		. ( $set ? ' imagesrcset="' . esc_attr( $set ) . '" imagesizes="' . esc_attr( vv_guides_hero_sizes( $id ) ) . '"' : '' )
		. ( $mid ? ' media="(min-width:1025px)"' : '' )
		. ' fetchpriority="high">' . "\n";
	if ( $mid ) {
		$mset = wp_get_attachment_image_srcset( $mid, 'full' );
		echo '<link rel="preload" as="image" href="' . esc_url( wp_get_attachment_image_url( $mid, 'full' ) ) . '"'
			. ( $mset ? ' imagesrcset="' . esc_attr( $mset ) . '" imagesizes="100vw"' : '' )
			. ' media="(max-width:1024px)" fetchpriority="high">' . "\n";
	}
}, 2 );

/* Hero with the banner as its background, printed in <head> so the first paint is already laid out.
   Desktop: the image covers the whole stage, anchored right; the headline column takes at most 46% of the
   content width (620px max) on the left, over a black-to-clear fade. So a background image needs its focus
   in the right half: 2400x1050 with the left 1200px kept plain.
   Tablet and phone (1024px and below): the image is a band above the text (2:1 on tablets, 16:10 on phones,
   still anchored right, so x 300/720-2400 shows), fading into black where the headline starts. */
add_action( 'wp_head', function () {
	if ( ! vv_guides_has_hero() ) {
		return;
	}
	?>
<style id="vv-guides-hero">
.elementor .gd-hero .gd-hero-stage{min-height:clamp(560px,46vw,720px);padding:56px 0 72px;overflow:hidden;background:#000}
.elementor .gd-hero .gd-hero-bg{position:absolute;top:0;left:0;width:100%;height:100%;max-width:none;object-fit:cover;object-position:right center;border-radius:0;z-index:0}
.elementor .gd-hero .gd-hero-shade{position:absolute;top:0;right:0;bottom:0;left:0;z-index:1;pointer-events:none;background:linear-gradient(90deg,#000 0%,rgba(0,0,0,.92) 30%,rgba(0,0,0,.5) 47%,rgba(0,0,0,0) 60%),linear-gradient(0deg,#000 0%,rgba(0,0,0,0) 18%)}
.elementor .gd-hero .gd-hero-over{position:relative;z-index:2;width:100%}
.elementor .gd-hero .gd-hero-text{width:min(620px,46%)}
.elementor .gd-hero .gd-hub-text{width:min(760px,52%)}
/* Hub photo is 3:1: on ultra-wide screens it is cropped top and bottom, so keep the head in and crop the chest. */
.elementor .gd-hero .gd-hero-stage:has(.gd-hub-text) .gd-hero-bg{object-position:right top}
@media (max-width:1024px){
.elementor .gd-hero .gd-hero-stage{display:block;min-height:0;padding:0 0 36px}
.elementor .gd-hero .gd-hero-bg{position:relative;height:auto;aspect-ratio:2/1}
.elementor .gd-hero .gd-hero-shade{bottom:auto;width:100%;aspect-ratio:2/1;background:linear-gradient(0deg,#000 0%,rgba(0,0,0,0) 45%)}
.elementor .gd-hero .gd-hero-over{margin-top:-64px}
.elementor .gd-hero .gd-hero-text,.elementor .gd-hero .gd-hub-text{width:100%}
}
/* With a phone/tablet banner the image sits in a <picture>, and the band is 16:10 on tablets too, so it shows whole. */
.elementor .gd-hero .gd-hero-stage picture{display:contents}
@media (max-width:1024px){
.elementor .gd-hero .gd-hero-stage:has(picture) .gd-hero-bg,.elementor .gd-hero .gd-hero-stage:has(picture) .gd-hero-shade{aspect-ratio:16/10;object-position:center}
}
@media (max-width:767px){
.elementor .gd-hero .gd-hero-bg,.elementor .gd-hero .gd-hero-shade{aspect-ratio:16/10}
.elementor .gd-hero .gd-hero-stage{padding-bottom:8px}
.elementor .gd-hero .gd-hero-over{margin-top:-40px}
}
</style>
	<?php
}, 3 );

/* The banner is in the first fold: never lazy-load it. Runs after every other filter. */
add_filter( 'wp_content_img_tag', function ( $img ) {
	if ( ! preg_match( '/class="[^"]*\b(?:gd-banner|gd-hero-bg)\b/', $img ) ) {
		return $img;
	}
	/* Runs last: drop whatever loading/fetchpriority other filters set, then set each exactly once. */
	$img = preg_replace( '/\s(?:loading|fetchpriority)="[^"]*"/', '', $img );
	/* Elementor's image carries the attachment ID as id="1426"; WordPress's own as class wp-image-1426. */
	if ( preg_match( '/class="[^"]*\bgd-hero-bg\b/', $img ) && preg_match( '/\sid="(\d+)"|wp-image-(\d+)/', $img, $m ) && wp_attachment_is_image( (int) ( $m[1] ?: $m[2] ) ) ) {
		$img = preg_replace( '/\ssizes="[^"]*"/', '', $img );
		$img = preg_replace( '/^<img/', '<img sizes="' . esc_attr( vv_guides_hero_sizes( (int) ( $m[1] ?: $m[2] ) ) ) . '"', $img );
	}
	$img = preg_replace( '/^<img/', '<img loading="eager" fetchpriority="high"', $img );
	/* Phone/tablet banner: art direction with <picture>, so each screen downloads only its own image. */
	$mid = preg_match( '/class="[^"]*\bgd-hero-bg\b/', $img ) ? vv_guides_mobile_banner() : 0;
	if ( $mid ) {
		$mset = wp_get_attachment_image_srcset( $mid, 'full' );
		$img  = '<picture><source media="(max-width:1024px)" srcset="' . esc_attr( $mset ? $mset : wp_get_attachment_image_url( $mid, 'full' ) ) . '" sizes="100vw">' . $img . '</picture>';
	}
	return $img;
}, 999 );

/* Hub guide cards: the thumbnail is about 440px wide on desktop, half the screen on tablets and a 104px square
   on phones (a 16:10 image cropped to a square renders 1.6x as wide: about 170px). Without a sizes hint the
   browser assumes the full screen width and downloads the largest file. On phones the square keeps the right
   side of the image, so card thumbnails should have the face or main subject on the right. */
add_filter( 'wp_content_img_tag', function ( $img ) {
	if ( ! preg_match( '/class="[^"]*\bgh-card-img\b/', $img ) ) {
		return $img;
	}
	$img = preg_replace( '/\ssizes="[^"]*"/', '', $img );
	return preg_replace( '/^<img/', '<img sizes="(max-width:767px) 170px, (max-width:1024px) 50vw, 440px"', $img );
}, 999 );

/* Copy button on each prompt box. The button is added by script, so pages without JavaScript show no dead button. */
add_action( 'wp_footer', function () {
	if ( ! vv_guides_is_guide() ) {
		return;
	}
	?>
<style id="vv-guides-copy">
.gd-prompt .vv-copy{display:inline-flex;align-items:center;gap:8px;min-height:36px;padding:8px 16px;border:1px solid rgba(255,255,255,.32);border-radius:999px;background:rgba(255,255,255,.08);color:#fff;font:600 13px/1 var(--font-text,Inter,sans-serif);letter-spacing:.01em;cursor:pointer;transition:background .15s,color .15s,border-color .15s}
.gd-prompt .vv-copy:hover{background:#fff;color:#000;border-color:#fff}
.gd-prompt .vv-copy:focus-visible{outline:2px solid #2997ff;outline-offset:2px}
.gd-prompt .vv-copy.is-done{background:#34c759;border-color:#34c759;color:#04220d}
.gd-prompt .vv-copy svg{width:14px;height:14px;flex:0 0 auto}
.gd-rail-link a{color:inherit;transition:color .15s}
.gd-rail-item .gd-rail-num{transition:color .15s}
.gd-rail-item.is-active .gd-rail-link,.gd-rail-item.is-active .gd-rail-num{color:var(--color-primary,#0071e3)}
.gd-rail-item.is-active .gd-rail-link{font-weight:600}
</style>
<script id="vv-guides-copy-js">
(function () {
	var icon = '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="5" y="5" width="9" height="9" rx="2"/><path d="M11 5V3.5A1.5 1.5 0 0 0 9.5 2h-6A1.5 1.5 0 0 0 2 3.5v6A1.5 1.5 0 0 0 3.5 11H5"/></svg>';
	function copy(text) {
		if (navigator.clipboard && window.isSecureContext) { return navigator.clipboard.writeText(text); }
		return new Promise(function (ok, fail) {
			var t = document.createElement('textarea');
			t.value = text; t.setAttribute('readonly', ''); t.style.position = 'fixed'; t.style.opacity = '0';
			document.body.appendChild(t); t.select();
			try { document.execCommand('copy') ? ok() : fail(); } catch (e) { fail(e); }
			document.body.removeChild(t);
		});
	}
	function init() {
		var live = document.createElement('span');
		live.setAttribute('aria-live', 'polite');
		live.style.cssText = 'position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap';
		document.body.appendChild(live);
		document.querySelectorAll('.gd-prompt').forEach(function (box) {
			var text = box.querySelector('.gd-prompt-text');
			if (!text || box.querySelector('.vv-copy')) { return; }
			var head = box.querySelector('.gd-prompt-head') || box;
			var b = document.createElement('button');
			b.type = 'button';
			b.className = 'vv-copy';
			b.setAttribute('aria-label', 'Copy this message');
			b.innerHTML = icon + '<span>Copy</span>';
			b.addEventListener('click', function () {
				copy(text.innerText.trim()).then(function () {
					b.classList.add('is-done');
					b.querySelector('span').textContent = 'Copied';
					live.textContent = 'Message copied to the clipboard';
					setTimeout(function () { b.classList.remove('is-done'); b.querySelector('span').textContent = 'Copy'; live.textContent = ''; }, 2000);
				}, function () {
					b.querySelector('span').textContent = 'Select and copy';
				});
			});
			head.appendChild(b);
		});
	}
	/* Route rail: highlight the section being read. A section is current once its top passes 35% of the
	   viewport height; at the very bottom of the page the last section wins. */
	function spy() {
		var items = [];
		document.querySelectorAll('.gd-rail-item').forEach(function (item) {
			var a = item.querySelector('a[href^="#"]');
			var t = a && document.getElementById(decodeURIComponent(a.getAttribute('href').slice(1)));
			if (t) { items.push({ item: item, a: a, t: t }); }
		});
		if (!items.length) { return; }
		var current = null, ticking = false;
		function update() {
			ticking = false;
			var line = window.innerHeight * 0.35, next = null;
			items.forEach(function (x) { if (x.t.getBoundingClientRect().top <= line) { next = x; } });
			if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4) { next = items[items.length - 1]; }
			if (next === current) { return; }
			if (current) { current.item.classList.remove('is-active'); current.a.removeAttribute('aria-current'); }
			if (next) { next.item.classList.add('is-active'); next.a.setAttribute('aria-current', 'location'); }
			current = next;
		}
		function onScroll() { if (!ticking) { ticking = true; requestAnimationFrame(update); } }
		window.addEventListener('scroll', onScroll, { passive: true });
		window.addEventListener('resize', onScroll);
		update();
	}
	function start() { init(); spy(); }
	if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', start); } else { start(); }
})();
</script>
	<?php
}, 30 );
