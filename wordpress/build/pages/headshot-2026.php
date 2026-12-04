<?php
/**
 * New studio headshot (Media ID 1188, "Vineet v2", white background). 4 December 2026. Run via Novamira execute-php.
 *
 *  1. Three web copies from the 1717x2560 scaled original:
 *     - Experience portrait (desktop): 1200x1200 WebP, grayscale, contrast up, 92% opacity, fades in from the left
 *       and out at top and bottom, so it sits on the white canvas like the homepage hero portrait.
 *     - Experience portrait (mobile): 800x800 WebP, grayscale at 55% opacity, fades out at the bottom.
 *     - Headshot 2026: 800x800 colour crop of the face, for author avatars and the schema Person image.
 *  2. Experience page (253): both portraits go into the hero with the homepage's own classes
 *     (hero-portrait, hero-portrait-mobile); the hero inner gets layer-top so text sits above the photo.
 *  3. Every Elementor document that shows attachment 8 (old headshot) now shows the new headshot.
 *  4. vv-schema.php: VV_SCHEMA_HEADSHOT_ID 8 -> new headshot ID (backup kept as .bak-20261204).
 */
require_once ABSPATH . 'wp-admin/includes/image.php';
wp_raise_memory_limit( 'image' );
$out = array();

$src = get_attached_file( 1188 ); // .../2026/12/Vineet-v2-scaled.png (1717x2560)
if ( ! $src || ! file_exists( $src ) ) { throw new Exception( 'source missing' ); }
$up  = wp_upload_dir( '2026/12' );
$dir = $up['path'];

$full = imagecreatefrompng( $src );
if ( ! $full ) { throw new Exception( 'could not read PNG' ); }
$W = imagesx( $full ); $H = imagesy( $full );

/* ---------- Experience portrait, desktop: square crop from the top (head to waist) ---------- */
$side = min( $W, $H );
$d = imagecreatetruecolor( 1200, 1200 );
imagealphablending( $d, false ); imagesavealpha( $d, true );
imagecopyresampled( $d, $full, 0, 0, 0, 0, 1200, 1200, $side, $side );
imagefilter( $d, IMG_FILTER_GRAYSCALE );
imagefilter( $d, IMG_FILTER_CONTRAST, -5 );
for ( $x = 0; $x < 1200; $x++ ) {
	$fx = min( 1, $x / ( 1200 * 0.38 ) );
	for ( $y = 0; $y < 1200; $y++ ) {
		$fy = min( 1, $y / ( 1200 * 0.08 ), ( 1200 - $y ) / ( 1200 * 0.15 ) );
		$f  = $fx * $fy * 0.92;
		$v  = imagecolorat( $d, $x, $y ) & 0xFF;
		imagesetpixel( $d, $x, $y, imagecolorallocatealpha( $d, $v, $v, $v, (int) round( 127 - 127 * $f ) ) );
	}
}
$fd = wp_unique_filename( $dir, 'vineet-vijay-experience-portrait.webp' );
imagewebp( $d, $dir . '/' . $fd, 82 );
imagedestroy( $d );

/* ---------- Experience portrait, mobile ---------- */
$m = imagecreatetruecolor( 800, 800 );
imagealphablending( $m, false ); imagesavealpha( $m, true );
imagecopyresampled( $m, $full, 0, 0, 0, 0, 800, 800, $side, $side );
imagefilter( $m, IMG_FILTER_GRAYSCALE );
imagefilter( $m, IMG_FILTER_CONTRAST, -5 );
for ( $y = 0; $y < 800; $y++ ) {
	$f = min( 1, ( 800 - $y ) / ( 800 * 0.35 ) ) * 0.55;
	$a = (int) round( 127 - 127 * $f );
	for ( $x = 0; $x < 800; $x++ ) {
		$v = imagecolorat( $m, $x, $y ) & 0xFF;
		imagesetpixel( $m, $x, $y, imagecolorallocatealpha( $m, $v, $v, $v, $a ) );
	}
}
$fm = wp_unique_filename( $dir, 'vineet-vijay-experience-portrait-mobile.webp' );
imagewebp( $m, $dir . '/' . $fm, 80 );
imagedestroy( $m );

/* ---------- Headshot 2026: colour face crop ---------- */
$cx = (int) round( $W * 0.45 ); $cs = (int) round( $W * 0.76 ); $cy = (int) round( $H * 0.01 );
$cx0 = max( 0, min( $W - $cs, $cx - (int) ( $cs / 2 ) ) );
$h = imagecreatetruecolor( 800, 800 );
imagecopyresampled( $h, $full, 0, 0, $cx0, $cy, 800, 800, $cs, $cs );
$fh = wp_unique_filename( $dir, 'vineet-vijay-headshot-2026.webp' );
imagewebp( $h, $dir . '/' . $fh, 85 );
imagedestroy( $h );
imagedestroy( $full );

/* ---------- Register the three files in the Media Library ---------- */
$files = array(
	'desktop'  => array( $fd, 'Vineet Vijay portrait (experience)', '' ),
	'mobile'   => array( $fm, 'Vineet Vijay portrait (experience, mobile)', '' ),
	'headshot' => array( $fh, 'Vineet Vijay headshot 2026', 'Vineet Vijay' ),
);
$ids = array();
foreach ( $files as $k => $f ) {
	$path = $dir . '/' . $f[0];
	$aid  = wp_insert_attachment( array( 'post_mime_type' => 'image/webp', 'post_title' => $f[1], 'post_status' => 'inherit' ), $path );
	if ( is_wp_error( $aid ) || ! $aid ) { throw new Exception( 'insert failed ' . $k ); }
	wp_update_attachment_metadata( $aid, wp_generate_attachment_metadata( $aid, $path ) );
	update_post_meta( $aid, '_wp_attachment_image_alt', $f[2] );
	$ids[ $k ] = $aid;
	$out[ $k ] = array( $aid, $up['url'] . '/' . $f[0], filesize( $path ) );
}

/* ---------- Experience hero ---------- */
$pid  = 253;
$data = json_decode( get_post_meta( $pid, '_elementor_data', true ), true );
if ( ! $data ) { throw new Exception( 'no elementor data' ); }
if ( false !== strpos( wp_json_encode( $data ), 'Experience Portrait' ) ) { throw new Exception( 'already applied' ); }
if ( '7436a41d' !== $data[0]['id'] || '7fd10f5a' !== $data[0]['elements'][0]['id'] ) { throw new Exception( 'hero layout changed' ); }
$img = array();
foreach ( array( array( 'desktop', 'g-9ca9303', 'Experience Portrait', 'Portrait of Vineet Vijay' ), array( 'mobile', 'g-7b07e3c', 'Experience Portrait Mobile', '' ) ) as $p ) {
	$img[] = array(
		'id' => substr( md5( uniqid( $p[0], true ) ), 0, 7 ), 'elType' => 'widget', 'widgetType' => 'e-image', 'elements' => array(),
		'editor_settings' => array( 'title' => $p[2] ), 'version' => '0.0',
		'settings' => array(
			'classes' => array( '$$type' => 'classes', 'value' => array( $p[1] ) ),
			'image'   => array( '$$type' => 'image', 'value' => array(
				'src'  => array( '$$type' => 'image-src', 'value' => array(
					'id'  => array( '$$type' => 'image-attachment-id', 'value' => $ids[ $p[0] ] ),
					'alt' => array( '$$type' => 'string', 'value' => $p[3] ),
				) ),
				'size' => array( '$$type' => 'string', 'value' => 'full' ),
			) ),
		),
	);
}
array_unshift( $data[0]['elements'], $img[0], $img[1] );
$data[0]['elements'][2]['settings']['classes']['value'][] = 'g-ea5b16a'; // layer-top on Experience Hero Inner
update_post_meta( $pid, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
$out['experience'] = 'portrait added';

/* ---------- Old headshot (8) -> new headshot everywhere in Elementor data ---------- */
global $wpdb;
$needle = '"image-attachment-id","value":8}';
$rows = $wpdb->get_results( $wpdb->prepare( "SELECT post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key = '_elementor_data' AND meta_value LIKE %s", '%' . $wpdb->esc_like( $needle ) . '%' ) );
$swapped = array();
foreach ( $rows as $r ) {
	$n = 0;
	$new = str_replace( $needle, '"image-attachment-id","value":' . $ids['headshot'] . '}', $r->meta_value, $n );
	update_post_meta( (int) $r->post_id, '_elementor_data', wp_slash( $new ) );
	$swapped[ $r->post_id ] = $n;
}
$out['avatars_swapped'] = $swapped;

/* ---------- Caches ---------- */
$touched = array_merge( array( $pid ), array_map( 'intval', array_keys( $swapped ) ) );
foreach ( $touched as $t ) {
	delete_post_meta( $t, '_elementor_element_cache' );
	delete_post_meta( $t, '_elementor_css' );
	if ( function_exists( 'vv_refresh_text_copy' ) ) { vv_refresh_text_copy( $t ); }
}

/* ---------- Schema image ---------- */
$sf = WPMU_PLUGIN_DIR . '/vv-schema.php';
$sc = file_get_contents( $sf );
if ( false === strpos( $sc, 'const VV_SCHEMA_HEADSHOT_ID      = 8;' ) ) { throw new Exception( 'schema constant not found' ); }
copy( $sf, WP_CONTENT_DIR . '/vv-schema.php.bak-20261204' );
file_put_contents( $sf, str_replace( 'const VV_SCHEMA_HEADSHOT_ID      = 8;', 'const VV_SCHEMA_HEADSHOT_ID      = ' . $ids['headshot'] . ';', $sc ) );
$out['schema_md5'] = md5_file( $sf );

\Elementor\Plugin::$instance->files_manager->clear_cache();
do_action( 'litespeed_purge_all' );
return $out;
