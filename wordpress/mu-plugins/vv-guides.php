<?php
/**
 * Plugin Name: VV Guides
 * Description: Front-end extras for the guide pages (/guides/<slug>/, pages with the vv_guide meta):
 *              a Copy button on every "Copy this message" prompt box, and a fast first fold (the hero banner is
 *              preloaded and never lazy-loaded).
 * Version:     1.0.3
 *
 * Install: copy to wp-content/mu-plugins/vv-guides.php (must-use plugins load automatically).
 */

defined( 'ABSPATH' ) || exit;

function vv_guides_is_guide() {
	return is_page() && get_post_meta( get_queried_object_id(), 'vv_guide', true );
}

/* Banner: preload it (with its srcset) so the first fold paints with the image. */
add_action( 'wp_head', function () {
	if ( ! vv_guides_is_guide() ) {
		return;
	}
	$id  = (int) get_post_meta( get_queried_object_id(), 'vv_guide_banner', true );
	$src = $id ? wp_get_attachment_image_url( $id, 'full' ) : '';
	if ( ! $src ) {
		return;
	}
	$set = wp_get_attachment_image_srcset( $id, 'full' );
	echo '<link rel="preload" as="image" href="' . esc_url( $src ) . '"'
		. ( $set ? ' imagesrcset="' . esc_attr( $set ) . '" imagesizes="(max-width: 1024px) 100vw, 50vw"' : '' )
		. ' fetchpriority="high">' . "\n";
}, 2 );

/* The banner is in the first fold: never lazy-load it. Runs after every other filter. */
add_filter( 'wp_content_img_tag', function ( $img ) {
	if ( ! preg_match( '/class="[^"]*\bgd-banner\b/', $img ) ) {
		return $img;
	}
	/* Runs last: drop whatever loading/fetchpriority other filters set, then set each exactly once. */
	$img = preg_replace( '/\s(?:loading|fetchpriority)="[^"]*"/', '', $img );
	return preg_replace( '/^<img/', '<img loading="eager" fetchpriority="high"', $img );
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
	if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', init); } else { init(); }
})();
</script>
	<?php
}, 30 );
