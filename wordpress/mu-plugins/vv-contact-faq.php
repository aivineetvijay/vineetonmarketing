<?php
/**
 * Plugin Name: VV Contact FAQ
 * Description: Contact page only (/contact/): restyles the FAQ accordion as a chat thread. Questions are the visitor's
 *              bubbles; opening one shows a short typing indicator, then Vineet's reply beside his photo.
 *              CSS only, scoped to the contact page. Markup, H3 headings and FAQ schema are unchanged.
 * Version: 1.0.2
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'wp_head', function () {
	if ( ! is_page( 'contact' ) ) { return; }
	$id    = get_queried_object_id();
	$photo = wp_get_attachment_image_url( 8, 'thumbnail' );
	$photo = $photo ? 'url("' . esc_url( $photo ) . '")' : 'linear-gradient(#d2d2d7,#d2d2d7)';
	$s     = 'body.page-id-' . (int) $id . ' .elementor';
	$css   = <<<CSS
{$s} .acc{--vvq-photo:{$photo};max-width:860px;background:var(--color-canvas-parchment,#f5f5f7);border:1px solid var(--color-hairline,#e0e0e0);border-radius:28px;overflow:hidden;gap:0;padding:0}
{$s} .acc::before{content:"Vineet Vijay  \\B7  usually replies within one working day";position:static;inset:auto;width:auto;height:auto;display:block;padding:22px 24px 22px 84px;min-height:44px;line-height:44px;background:radial-gradient(circle,#30b45a 0 5px,#fff 5.5px 7.5px,transparent 8px) 52px calc(50% + 14px)/18px 18px no-repeat,radial-gradient(circle closest-side,transparent 0 calc(100% - 1px),#fff 100%) 24px center/44px 44px no-repeat,var(--vvq-photo) 24px center/44px 44px no-repeat,var(--color-canvas,#fff);border-bottom:1px solid var(--color-hairline,#e0e0e0);font:600 15px/44px var(--font-text);color:var(--color-ink,#1d1d1f);letter-spacing:-0.01em}
{$s} .acc::after{content:"Your question isn\\2019t here? Send a note above \\2191";position:static;inset:auto;width:auto;height:auto;display:block;margin:14px 20px 12px;padding:14px 20px;border:1px solid var(--color-hairline,#e0e0e0);border-radius:999px;background:var(--color-canvas,#fff);font:400 15px/1.3 var(--font-text);color:var(--color-ink-muted-48,#6e6e73)}
{$s} .acc-item{border:0;padding:6px 20px}
{$s} .acc-item:first-of-type{padding-top:24px}
{$s} .acc-head{padding:0;gap:0;justify-content:flex-end;flex-wrap:wrap;cursor:pointer;list-style:none}
{$s} .acc-head::-webkit-details-marker{display:none}
{$s} .acc-num,{$s} .acc-icon{display:none}
{$s} .acc-title-slot{flex:0 1 78%;max-width:78%;display:flex;justify-content:flex-end}
{$s} .acc-title-row{width:fit-content;margin-left:auto;gap:0;padding:12px 18px;background:var(--color-canvas,#fff);border:1px solid var(--color-hairline,#e0e0e0);border-radius:22px 22px 6px 22px;transition:background .2s,border-color .2s,transform .2s}
{$s} .acc-title{font-family:var(--font-text);font-size:16px;font-weight:500;letter-spacing:0;line-height:1.4;color:var(--color-ink,#1d1d1f);transition:color .2s}
{$s} .acc-head:hover .acc-title-row{border-color:var(--color-ink,#1d1d1f);transform:translateY(-1px)}
{$s} .acc-head:focus-visible{outline:none}
{$s} .acc-head:focus-visible .acc-title-row{outline:2px solid var(--color-ink,#1d1d1f);outline-offset:3px}
{$s} .acc-item[open] .acc-title-row{background:var(--color-ink,#1d1d1f);border-color:var(--color-ink,#1d1d1f)}
{$s} .acc-item[open] .acc-title{color:#fff}
{$s} .acc-item[open] > .acc-head::after{content:"Read";flex:0 0 100%;text-align:right;padding:6px 6px 0 0;font:500 12px/1 var(--font-text);color:var(--color-ink-muted-48,#6e6e73)}
{$s} .acc-body{position:relative;display:flex;align-items:flex-end;gap:10px;padding:10px 0 14px}
{$s} .acc-body::before{content:"";position:static;inset:auto;flex:0 0 32px;width:32px;height:32px;border-radius:50%;background:var(--vvq-photo) center/cover no-repeat}
{$s} .acc-answer{width:fit-content;max-width:78%;margin:0;padding:12px 18px;background:var(--color-canvas,#fff);border-radius:22px 22px 22px 6px;font-size:16px;line-height:1.55;color:var(--color-ink-muted-80,#333);animation:vvq-in .35s ease-out .9s both}
{$s} .acc-body::after{content:"";position:absolute;inset:auto auto 14px 42px;width:66px;height:42px;border-radius:21px 21px 21px 6px;background:radial-gradient(circle,#8e8e93 0 3.5px,transparent 4px) 13px 50%/14px 14px no-repeat,radial-gradient(circle,#8e8e93 0 3.5px,transparent 4px) 26px 50%/14px 14px no-repeat,radial-gradient(circle,#8e8e93 0 3.5px,transparent 4px) 39px 50%/14px 14px no-repeat,var(--color-canvas,#fff);opacity:0;animation:vvq-typing .9s ease-in;pointer-events:none}
@keyframes vvq-typing{0%{opacity:0;transform:translateY(4px)}15%{opacity:1;transform:none}40%{opacity:.55}65%{opacity:1}90%{opacity:1}100%{opacity:0;visibility:hidden}}
@keyframes vvq-in{from{opacity:0;transform:translateY(6px) scale(.98)}to{opacity:1;transform:none}}
@media (max-width:767px){
{$s} .acc{border-radius:22px}
{$s} .acc::before{content:"Vineet Vijay";padding:16px 18px 16px 74px;background-position:44px calc(50% + 12px),18px center,18px center,0 0;background-size:18px 18px,40px 40px,40px 40px,auto}
{$s} .acc-item{padding:5px 14px}
{$s} .acc-title-slot,{$s} .acc-answer{max-width:86%}
{$s} .acc-title,{$s} .acc-answer{font-size:15px}
{$s} .acc::after{margin:12px 14px 10px}
}
@media (prefers-reduced-motion:reduce){
{$s} .acc-answer{animation:none}
{$s} .acc-body::after{display:none}
{$s} .acc-title-row{transition:none}
}
CSS;
	echo "<style id=\"vv-contact-faq\">\n" . $css . "\n</style>\n";
}, 99 );
