<?php
/**
 * Experience hero portrait, second pass. 4 December 2026. Run via Novamira execute-php.
 *
 * First pass reused the homepage's background-portrait styles; on this page the giant headline and the meta row
 * ran across the face. This pass gives the photo its own column:
 *  - Desktop/tablet: text column on the left (meta row, headline, intro), portrait column on the right (40% of the
 *    content width), top aligned with the meta row, standing on the bottom edge of the hero so the next section's
 *    hairline crops it. Headline scaled so "in the work." always fits its column.
 *  - Mobile: square head-and-shoulders portrait at the top of the hero, fading into white, then the text.
 *  - New images from Media 1188: 1100x1640 grayscale (background lifted to pure white) and 800x800 mobile crop.
 *    They replace 1190/1191 from the first pass, which are deleted.
 *  - Styles live in one global class "exp-hero" on the hero section (nested CSS, so it outranks the shared
 *    .wrap / .hero-meta / .t-huge rules without touching them), plus marker classes on the two images.
 */
require_once ABSPATH . 'wp-admin/includes/image.php';
wp_raise_memory_limit( 'image' );
$out = array();

/* ---------- Images ---------- */
$full = imagecreatefrompng( get_attached_file( 1188 ) );
if ( ! $full ) { throw new Exception( 'could not read source' ); }
$W = imagesx( $full ); $H = imagesy( $full );
$up = wp_upload_dir( '2026/12' ); $dir = $up['path'];

$d = imagecreatetruecolor( 1100, 1640 );
imagecopyresampled( $d, $full, 0, 0, 0, 0, 1100, 1640, $W, (int) round( $W * 1640 / 1100 ) );
imagefilter( $d, IMG_FILTER_GRAYSCALE );
imagefilter( $d, IMG_FILTER_CONTRAST, -6 );
for ( $x = 0; $x < 1100; $x++ ) {
	for ( $y = 0; $y < 1640; $y++ ) {
		$v = imagecolorat( $d, $x, $y ) & 0xFF;
		if ( $v >= 238 ) {
			$n = $v >= 248 ? 255 : (int) round( $v + ( 255 - $v ) * ( $v - 238 ) / 10 );
			imagesetpixel( $d, $x, $y, ( $n << 16 ) | ( $n << 8 ) | $n );
		}
	}
}
$fd = wp_unique_filename( $dir, 'vineet-vijay-experience-portrait-column.webp' );
imagewebp( $d, $dir . '/' . $fd, 82 );

$m = imagecreatetruecolor( 800, 800 );
imagecopyresampled( $m, $d, 0, 0, 0, 0, 800, 800, 1100, 1100 );
imagedestroy( $d );
for ( $y = 0; $y < 800; $y++ ) {
	$f = min( 1, ( 800 - $y ) / ( 800 * 0.22 ) );
	if ( $f >= 1 ) { continue; }
	for ( $x = 0; $x < 800; $x++ ) {
		$v = imagecolorat( $m, $x, $y ) & 0xFF;
		$n = (int) round( 255 - ( 255 - $v ) * $f );
		imagesetpixel( $m, $x, $y, ( $n << 16 ) | ( $n << 8 ) | $n );
	}
}
$fm = wp_unique_filename( $dir, 'vineet-vijay-experience-portrait-square.webp' );
imagewebp( $m, $dir . '/' . $fm, 80 );
imagedestroy( $m );
imagedestroy( $full );

$ids = array();
foreach ( array( 'desktop' => array( $fd, 'Vineet Vijay portrait (experience column)' ), 'mobile' => array( $fm, 'Vineet Vijay portrait (experience, mobile square)' ) ) as $k => $f ) {
	$path = $dir . '/' . $f[0];
	$aid  = wp_insert_attachment( array( 'post_mime_type' => 'image/webp', 'post_title' => $f[1], 'post_status' => 'inherit' ), $path );
	if ( is_wp_error( $aid ) || ! $aid ) { throw new Exception( 'insert failed ' . $k ); }
	wp_update_attachment_metadata( $aid, wp_generate_attachment_metadata( $aid, $path ) );
	update_post_meta( $aid, '_wp_attachment_image_alt', 'desktop' === $k ? 'Portrait of Vineet Vijay' : '' );
	$ids[ $k ] = $aid;
	$out[ $k ] = array( $aid, $up['url'] . '/' . $f[0], filesize( $path ) );
}

/* ---------- Global classes ---------- */
$hero_css = 'position: relative;
& .exp-portrait { position: absolute; inset-inline-end: calc(80px + max(0px, (100% - 1520px) / 2)); inset-block-end: 0; inset-block-start: auto; width: calc((min(100%, 1520px) - 160px) * 0.4); height: calc(100% - 80px); max-width: none; object-fit: cover; object-position: 50% 0%; z-index: 1; }
& .exp-portrait-mobile { display: none; }
& .wrap { padding-inline-end: calc(40px + (min(100%, 1440px) - 80px) * 0.4 + 56px); }
& .hero-meta { grid-template-columns: 1.35fr 1fr 1fr; }
& .hero-line p, & .hero-line span { font-size: max(min(12vw, 72px), min(8.2vw, 136px)); }
@media(--mobile) {
& .exp-portrait { display: none; }
& .exp-portrait-mobile { display: block; width: calc(100% - 40px); height: auto; max-width: none; aspect-ratio: 1 / 1; object-fit: cover; object-position: 50% 0%; margin: 0 20px 28px; }
& .wrap { padding-inline-end: 20px; }
& .hero-meta { grid-template-columns: 1fr; }
}';
$existing = array();
foreach ( \Elementor\Modules\GlobalClasses\Global_Classes_Repository::make()->all()->get_items()->all() as $c ) { $existing[ $c['label'] ] = $c['id']; }
$ops = array();
foreach ( array( 'exp-portrait', 'exp-portrait-mobile' ) as $l ) {
	if ( ! isset( $existing[ $l ] ) ) { $ops[] = array( 'action' => 'create', 'label' => $l, 'css' => 'display: block;' ); }
}
$ops[] = isset( $existing['exp-hero'] )
	? array( 'action' => 'update', 'label' => 'exp-hero', 'css' => $hero_css, 'mode' => 'replace' )
	: array( 'action' => 'create', 'label' => 'exp-hero', 'css' => $hero_css );
$r = wp_get_ability( 'elementor/manage-classes' )->execute( array( 'operations' => $ops ) );
if ( is_wp_error( $r ) ) { throw new Exception( $r->get_error_message() ); }
$existing = array();
foreach ( \Elementor\Modules\GlobalClasses\Global_Classes_Repository::make()->all()->get_items()->all() as $c ) {
	$existing[ $c['label'] ] = $c['id'];
	if ( 'exp-hero' === $c['label'] ) { $out['hero_variants'] = $c['variants']; }
}
foreach ( array( 'exp-portrait', 'exp-portrait-mobile', 'exp-hero' ) as $l ) { if ( ! isset( $existing[ $l ] ) ) { throw new Exception( 'class missing ' . $l ); } }
$hid = $existing['exp-hero'];

/* ---------- Experience hero ---------- */
$pid  = 253;
$data = json_decode( get_post_meta( $pid, '_elementor_data', true ), true );
if ( '7436a41d' !== $data[0]['id'] ) { throw new Exception( 'hero layout changed' ); }
$els = $data[0]['elements'];
if ( 'e-image' !== ( $els[0]['widgetType'] ?? '' ) || 'e-image' !== ( $els[1]['widgetType'] ?? '' ) ) { throw new Exception( 'portrait widgets not found' ); }
$data[0]['elements'][0]['settings']['classes']['value'] = array( $existing['exp-portrait'] );
$data[0]['elements'][0]['settings']['image']['value']['src']['value']['id']['value'] = $ids['desktop'];
$data[0]['elements'][1]['settings']['classes']['value'] = array( $existing['exp-portrait-mobile'] );
$data[0]['elements'][1]['settings']['image']['value']['src']['value']['id']['value'] = $ids['mobile'];
$hc = $data[0]['settings']['classes']['value'];
if ( ! in_array( $hid, $hc, true ) ) { $hc[] = $hid; }
$data[0]['settings']['classes']['value'] = $hc;
update_post_meta( $pid, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );

/* Retire the first-pass images. */
foreach ( array( 1190, 1191 ) as $old ) { if ( get_post( $old ) ) { wp_delete_attachment( $old, true ); $out['deleted'][] = $old; } }

delete_post_meta( $pid, '_elementor_element_cache' );
delete_post_meta( $pid, '_elementor_css' );
if ( function_exists( 'vv_refresh_text_copy' ) ) { vv_refresh_text_copy( $pid ); }
\Elementor\Plugin::$instance->files_manager->clear_cache();
do_action( 'litespeed_purge_all' );
return $out;
