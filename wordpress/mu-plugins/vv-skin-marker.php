<?php
/**
 * Plugin Name: VV Skin: Marker
 * Description: The "Marker" look (design canvas "Viral Hooks of 2026: blog banner", page "Blog page redesign", option A)
 *              for single essays that opt in with the post meta vv_skin = marker (set by build/pages/blog.php from an
 *              essay's 'skin' => 'marker'). Adds the body class vv-skin-marker, loads Poppins and Bebas Neue, and
 *              restyles the essay template's own classes: a light grey title band with a yellow topic tag and a
 *              highlighted word in the title (<em>), Poppins type in near-black, grey boxes for Key takeaways and
 *              the framework, a yellow Bonus Tip, hook tables with the hook in yellow highlight and a grey "Try it"
 *              column, a tall Bebas Neue pull quote, a numbered FAQ with yellow round icons, square tags and a
 *              plainer sidebar. Only this layer changes: the page content, the site header and the footer stay.
 *              Every rule is scoped to body.vv-skin-marker, so other pages are untouched.
 * Version:     1.0.0
 *
 * Install: copy to wp-content/mu-plugins/vv-skin-marker.php (must-use plugins load automatically).
 */

defined( 'ABSPATH' ) || exit;

function vv_skin_marker_on() {
	return is_singular( 'post' ) && 'marker' === get_post_meta( get_queried_object_id(), 'vv_skin', true );
}

add_filter( 'body_class', function ( $classes ) {
	if ( vv_skin_marker_on() ) { $classes[] = 'vv-skin-marker'; }
	return $classes;
} );

add_action( 'wp_head', function () {
	if ( ! vv_skin_marker_on() ) { return; }
	echo '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>'
		. '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bebas+Neue&amp;family=Poppins:ital,wght@0,400;0,500;0,600;1,600&amp;display=swap">' . "\n";
	$s = 'body.vv-skin-marker ';
	$band = 'box-shadow:0 0 0 100vmax var(--mk-paper);clip-path:inset(0 -100vmax);background:var(--mk-paper);';
	$css = array(
		/* Palette and type for everything inside the essay section. */
		$s . '.art-hero{--mk-ink:#141414;--mk-paper:#f1f1ef;--mk-signal:#fccf03;--mk-slate:#5c5c58;--font-display:Poppins,"Century Gothic",sans-serif;--font-text:Poppins,"Century Gothic",sans-serif;--color-ink:#141414;--color-ink-muted-80:#141414;--color-ink-muted-48:#5c5c58;--color-hairline:#141414;--color-primary:#141414;padding-top:0;-webkit-font-smoothing:antialiased}',
		$s . '.art-hero a{color:inherit}',
		/* Title band: each block paints the grey full-width behind itself, so the band ends under the meta row. */
		$s . '.back-link{' . $band . 'margin:0;padding:40px 0 0;font-size:16px;font-weight:500;color:var(--mk-ink)}',
		$s . '.back-link a{text-decoration:underline;text-decoration-color:var(--mk-signal);text-decoration-thickness:3px;text-underline-offset:7px}',
		$s . '.art-eyebrow{' . $band . 'margin:0;padding:28px 0 20px;gap:16px}',
		$s . '.art-eyebrow .eyebrow-sep{display:none}',
		$s . '.art-eyebrow .feed-meta-text{font-size:15px;text-transform:none;letter-spacing:0;color:var(--mk-slate)}',
		$s . '.art-eyebrow .text-accent{background:var(--mk-signal);color:var(--mk-ink);font-weight:600;padding:5px 9px}',
		$s . '.art-title{' . $band . 'max-width:none;padding:0 0 64px;font-size:clamp(44px,7.2vw,104px);font-weight:600;letter-spacing:-.045em;line-height:1.04}',
		$s . '.art-title em{font-style:italic;background:var(--mk-signal);padding:0 .14em 0 .08em;-webkit-box-decoration-break:clone;box-decoration-break:clone}',
		$s . '.art-meta{' . $band . 'margin:0;padding:20px 0 56px;border-width:2px 0 0;border-color:var(--mk-ink)}',
		$s . '.meta-k{font-size:16px;text-transform:none;letter-spacing:0;color:var(--mk-slate);margin-bottom:6px}',
		$s . '.art-meta-v{font-size:18px;font-weight:600;letter-spacing:-.01em}',
		/* Article and sidebar. */
		$s . '.art-layout{margin:0;padding-top:56px;gap:56px}',
		$s . '.art-main{width:auto;flex:1 1 0}',
		$s . '.art-aside{width:250px;flex:0 0 250px;gap:40px}',
		$s . '.art-body,' . $s . '.art-footer{max-width:none;margin:0;padding:0}',
		$s . '.art-body{margin-top:48px;gap:24px}',
		$s . '.art-p{font-size:18px;line-height:1.6;letter-spacing:0;max-width:720px}',
		$s . '.art-p strong{font-weight:600}',
		$s . '.art-p a u{text-decoration:underline;text-decoration-color:var(--mk-signal);text-decoration-thickness:2px;text-underline-offset:4px}',
		/* Pull lines (a paragraph that is all bold), then the lead (the first paragraph). */
		$s . '.art-p:has(> strong:only-child){border-top:2px solid var(--mk-ink);padding-top:20px;margin-top:16px;font-size:23px;line-height:1.35;letter-spacing:-.02em}',
		$s . '.art-body > .art-p:first-child{border:0;padding:0;margin:0;font-size:24px;line-height:1.5;letter-spacing:-.01em}',
		$s . '.art-body > .art-p:first-child strong{font-weight:500}',
		$s . '.art-h3{font-size:clamp(30px,3.4vw,48px);letter-spacing:-.045em;line-height:1.12;margin-top:48px}',
		/* Key takeaways. */
		$s . '.art-box{background:var(--mk-paper);border:0;padding:32px 36px;margin:12px 0}',
		$s . '.art-box > .t-mono{font-size:26px;font-weight:600;letter-spacing:-.02em;line-height:1.3;text-transform:none;color:var(--mk-ink)}',
		$s . '.art-box .art-p-sm,' . $s . '.art-callout .art-p-sm{font-size:17px;line-height:1.55;color:var(--mk-ink)}',
		/* In this article: two columns. */
		$s . '.art-toc{display:block;columns:2 300px;column-gap:32px;border-width:2px 0 0;border-color:var(--mk-ink);padding:20px 0 0;margin-top:8px}',
		$s . '.art-toc > .t-mono{column-span:all;font-size:16px;font-weight:600;letter-spacing:0;text-transform:none;color:var(--mk-ink);margin-bottom:12px}',
		$s . '.art-toc .bullet{break-inside:avoid;padding:6px 0;gap:14px}',
		$s . '.art-toc .toc-mark{font-size:16px;line-height:1.5;color:var(--mk-slate)}',
		$s . '.art-toc-link{font-size:17px;line-height:1.5;text-decoration:none}',
		$s . '.art-toc-link a:hover{text-decoration:underline;text-decoration-color:var(--mk-signal);text-decoration-thickness:3px}',
		/* Hook tables (the roomy table). */
		$s . '.art-thr-4r,' . $s . '.art-tr-4r{grid-template-columns:25fr 27fr 26fr 22fr;column-gap:0}',
		$s . '.art-thr-4r{padding:0;border-bottom:2px solid var(--mk-ink)}',
		$s . '.art-thr-4r > *{padding:16px 20px 14px 0;font-size:16px;font-weight:600}',
		$s . '.art-thr-4r > :nth-child(3){background:var(--mk-paper)}',
		$s . '.art-thr-4r > :nth-child(n+3),' . $s . '.art-tr-4r > :nth-child(n+3){padding-left:20px}',
		$s . '.art-tr-4r{padding:0;border-bottom:1px solid var(--mk-ink)}',
		$s . '.art-tr-4r > .art-cell-r{padding:16px 20px 18px 0;gap:6px}',
		$s . '.art-tr-4r > .art-cell-r:nth-child(3){background:var(--mk-paper)}',
		$s . '.art-tr-4r > .art-cell-r:nth-child(n+3){padding-left:20px}',
		$s . '.art-tr-4r > .art-cell-r:nth-child(4){padding-right:0}',
		$s . '.art-td-r{font-size:16px;line-height:1.55;color:var(--mk-ink)}',
		$s . '.art-tr-4r > :nth-child(3) .art-td-r{font-weight:500}',
		$s . '.art-tr-4r > :first-child strong{background:var(--mk-signal);padding:.1em .3em .14em;font-size:19px;line-height:1.62;font-weight:600;letter-spacing:-.02em;-webkit-box-decoration-break:clone;box-decoration-break:clone}',
		$s . '.art-td-r a,' . $s . '.art-td a{color:var(--mk-ink)}',
		/* The data table. */
		$s . '.art-thr-4,' . $s . '.art-tr-4{grid-template-columns:44fr 30fr 26fr}',
		$s . '.art-thr-4{border-bottom-width:2px;border-color:var(--mk-ink)}',
		$s . '.art-tr-4 > .art-cell:first-child .art-td{font-weight:600}',
		$s . '.art-tr-4{border-color:var(--mk-ink)}',
		$s . '.art-th{font-size:16px}',
		$s . '.art-td{font-size:17px;color:var(--mk-ink)}',
		$s . '.art-tr-4 > .art-cell:nth-child(n+2) .art-td{font-size:22px;font-weight:600}',
		$s . '.art-cite{font-size:15px}',
		/* Pull quote. */
		$s . '.art-quote{border:0;padding:0;margin:40px 0 8px;max-width:900px}',
		$s . '.art-quote-text{font-family:"Bebas Neue",Impact,sans-serif;font-weight:400;font-size:clamp(44px,5vw,68px);line-height:1;letter-spacing:0;text-transform:uppercase}',
		/* Framework box. */
		$s . '.art-callout{background:var(--mk-paper);border:0;border-radius:0;padding:32px 36px;gap:8px}',
		$s . '.art-callout > .t-mono{font-size:15px;letter-spacing:0;text-transform:none;color:var(--mk-slate)}',
		$s . '.art-callout > .art-callout-title{font-size:clamp(30px,3.2vw,44px);font-weight:600;letter-spacing:-.045em;line-height:1.15;margin-bottom:12px}',
		$s . '.art-callout .bullet{border-top:1px solid var(--mk-ink);padding:16px 0;gap:20px}',
		$s . '.art-callout .bullet:last-child{padding-bottom:0}',
		$s . '.art-callout .sm-mark{font-size:16px;font-weight:600;color:var(--mk-ink)}',
		/* Bonus tip. */
		$s . '.art-note{background:var(--mk-signal);border-radius:0;padding:28px 32px;gap:10px}',
		$s . '.art-note .art-callout-title{font-size:24px;font-weight:600;letter-spacing:-.025em}',
		$s . '.art-note .art-p-sm{font-size:17px;line-height:1.6;color:var(--mk-ink);max-width:760px}',
		/* FAQ. */
		$s . '.acc{border-top:1px solid var(--mk-ink)}',
		$s . '.acc-item{border-color:var(--mk-ink)}',
		$s . '.art-acc-head{padding:18px 0}',
		$s . '.acc-num{font-size:18px;letter-spacing:0;color:var(--mk-slate);flex:0 0 28px}',
		$s . '.art-acc-title{font-size:19px;font-weight:600;letter-spacing:-.015em}',
		$s . '.acc-icon{background:var(--mk-signal);border-radius:50%;color:var(--mk-ink)}',
		$s . '.acc-body{padding-left:48px}',
		$s . '.acc-body p{font-size:17px;line-height:1.6;color:var(--mk-ink);max-width:720px}',
		/* Closing question. */
		$s . '.art-cta{border-width:2px 0 0;border-color:var(--mk-ink);padding-top:28px;margin-top:28px;max-width:720px}',
		$s . '.art-cta .art-callout-title{font-size:24px;font-weight:600;letter-spacing:-.025em}',
		$s . '.art-cta .art-p-sm{font-size:18px;color:var(--mk-ink)}',
		$s . '.art-cta-link{color:var(--mk-ink);font-size:18px}',
		$s . '.art-cta-link a,' . $s . '.gen-cta{text-decoration:underline;text-decoration-color:var(--mk-signal);text-decoration-thickness:3px;text-underline-offset:7px}',
		/* Tags and author. */
		$s . '.art-footer{margin-top:56px}',
		$s . '.art-tags{border:0;padding:0;gap:12px}',
		$s . '.itag{border:2px solid var(--mk-ink);border-radius:0;background:none;backdrop-filter:none;padding:3px 8px}',
		$s . '.itag-dot{display:none}',
		$s . '.itag-label{font-size:15px;font-weight:600;color:var(--mk-ink)}',
		$s . '.author-card{border-top:1px solid var(--mk-ink);padding-top:28px;margin-top:32px;max-width:760px}',
		$s . '.author-name{font-size:24px;letter-spacing:-.025em}',
		$s . '.author-role{font-size:15px;color:var(--mk-slate)}',
		$s . '.author-bio{font-size:17px;line-height:1.6;color:var(--mk-ink);max-width:640px}',
		/* Sidebar. */
		$s . '.art-aside .t-mono{font-size:18px;font-weight:600;letter-spacing:0;text-transform:none;color:var(--mk-ink);line-height:1.4;border-bottom:2px solid var(--mk-ink);padding-bottom:14px}',
		$s . '.art-aside .stack{gap:0}',
		$s . '.aside-item{border-color:var(--mk-ink);padding:18px 0;gap:6px}',
		$s . '.aside-item .feed-meta-text{font-size:15px;text-transform:none;letter-spacing:0;color:var(--mk-slate)}',
		$s . '.aside-item .aside-title{font-size:18px;line-height:1.35;letter-spacing:-.015em}',
		$s . '.aside-item:hover .aside-title{text-decoration:underline;text-decoration-color:var(--mk-signal);text-decoration-thickness:3px}',
		$s . '.gen-card{background:var(--mk-paper);border:0;border-radius:0;padding:24px;gap:14px}',
		$s . '.gen-pill{background:var(--mk-signal);border:0;border-radius:0;padding:4px 9px}',
		$s . '.gen-pill .status-dot{display:none}',
		$s . '.gen-pill .status-label{font-size:14px;font-weight:600;letter-spacing:0;text-transform:none;color:var(--mk-ink)}',
		$s . '.gen-card .aside-title{font-size:22px;letter-spacing:-.025em}',
		$s . '.gen-card .art-p-sm{font-size:17px;color:var(--mk-ink)}',
		$s . '.gen-cta{font-size:17px;font-weight:600;color:var(--mk-ink)}',
		/* Tablet and phone: the essay template already stacks the sidebar under the article. */
		'@media (max-width:1024px){' . $s . '.art-aside{width:100%;flex:1 1 auto}}',
		'@media (max-width:767px){'
			. $s . '.back-link{padding-top:24px}'
			. $s . '.art-title{padding-bottom:40px}'
			. $s . '.art-meta{padding-bottom:36px}'
			. $s . '.art-layout{padding-top:32px}'
			. $s . '.art-body{margin-top:32px}'
			. $s . '.art-body > .art-p:first-child{font-size:21px}'
			. $s . '.art-p:has(> strong:only-child){font-size:21px}'
			. $s . '.art-box,' . $s . '.art-callout,' . $s . '.art-note{padding:24px 20px}'
			. $s . '.art-tr-4r{grid-template-columns:1fr;border-top:2px solid var(--mk-ink);border-bottom:0;padding:18px 0 26px;gap:0}'
			. $s . '.art-tr-4r > .art-cell-r{padding:0 0 12px}'
			. $s . '.art-tr-4{grid-template-columns:1fr}'
			. $s . '.art-tr-4r > .art-cell-r:nth-child(3){padding:14px 16px;margin-bottom:14px}'
			. $s . '.art-tr-4r > .art-cell-r:nth-child(4){padding:0}'
			. $s . '.art-tr-4r > :nth-child(-n+2) .art-td-label{display:none}'
			. $s . '.art-tr-4r .art-td-label{font-size:15px;letter-spacing:0;text-transform:none;color:var(--mk-slate)}'
			. $s . '.art-tr-4r > :first-child{padding-bottom:14px}'
			. $s . '.art-tr-4r > :first-child strong{font-size:21px}'
			. $s . '.acc-body{padding-left:40px}'
			. '}',
		'@media (prefers-reduced-motion:reduce){' . $s . '.art-title{transition:none}}',
	);
	echo '<style id="vv-skin-marker">' . implode( '', $css ) . "</style>\n";
}, 30 );
