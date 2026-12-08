<?php
/**
 * Server-side runner for the Guides section. Fetches the build files from GitHub at $vv_base
 * (https://raw.githubusercontent.com/<owner>/<repo>/<ref>/wordpress/), then:
 *  1. uploads the guide diagrams (wordpress/assets/guides/*.webp) once, reusing them on later runs
 *     unless $vv_reupload is true;
 *  2. creates/updates the gd-* global classes (build/classes/guide-blocks.php);
 *  3. rebuilds /guides/ and every guide page (build/pages/guides.php) and publishes them;
 *  4. sets Rank Math meta from $vv_guide_meta (slug => [title, description, focus keyword]);
 *  5. puts "Guides" in the header menu after Writing.
 * Expects $vv_base and $vv_guides (slugs whose JSON body to load).
 */
$get = function ( $path ) use ( $vv_base ) {
	$r = wp_remote_get( $vv_base . $path . '?t=' . time(), array( 'timeout' => 30 ) );
	if ( 200 !== wp_remote_retrieve_response_code( $r ) ) { throw new Exception( 'fetch failed: ' . $path ); }
	return wp_remote_retrieve_body( $r );
};
$load = function ( $path, $vars = array() ) use ( $get ) {
	/* A unique file per load, never served from the opcode cache (a reused temp name returned the previous file). */
	$tmp = wp_tempnam( 'vv-' . md5( $path . microtime() ) );
	file_put_contents( $tmp, $get( $path ) );
	if ( function_exists( 'opcache_invalidate' ) ) { opcache_invalidate( $tmp, true ); }
	extract( $vars );
	$res = include $tmp;
	unlink( $tmp );
	return array( 'res' => $res, 'vars' => get_defined_vars() );
};
if ( ! function_exists( 'vv_build' ) ) { $load( 'build/vv-builder.php' ); }
$out = array();

/* 1. Diagrams. */
$images = array(
	'claude-code-github-vercel-flow'    => 'How Claude Code, GitHub and Vercel pass your website along',
	'github-new-repository-steps'       => 'GitHub new repository page, steps 1.2 to 1.5',
	'claude-code-new-task-steps'        => 'Claude Code new task, steps 3.1, 3.2 and 4.1',
	'vercel-import-project-steps'       => 'Vercel import page, step 5.4',
	'claude-code-change-loop'           => 'The ask, preview, merge loop for every change',
	'github-pull-request-preview-steps' => 'GitHub pull request with the Vercel preview, steps 6.3 and 6.5',
);
$vv_guide_images = array();
foreach ( $images as $name => $title ) {
	$have = get_posts( array( 'post_type' => 'attachment', 'name' => $name, 'numberposts' => 1, 'post_status' => 'inherit' ) );
	if ( $have && empty( $vv_reupload ) ) { $vv_guide_images[ $name ] = $have[0]->ID; continue; }
	$r = $load( 'assets/essays/upload-image.php', array( 'vv_src' => $get( 'assets/guides/' . $name . '.webp' ), 'vv_name' => $name, 'vv_alt' => $title, 'vv_title' => $title, 'vv_desc' => 'Diagram from the guide: How to put your website online with Claude Code, GitHub and Vercel.' ) )['res'];
	if ( empty( $r['id'] ) ) { return array( 'error' => 'upload failed', 'name' => $name, 'r' => $r ); }
	$vv_guide_images[ $name ] = $r['id'];
}
$out['images'] = $vv_guide_images;

/* 2. Global classes, in batches of 50 (the ability's limit). */
$vv_guide_classes = $load( 'build/classes/guide-blocks.php' )['vars']['vv_guide_classes'];
$existing = array();
foreach ( \Elementor\Modules\GlobalClasses\Global_Classes_Repository::make()->all()->get_items()->all() as $c ) { $existing[ $c['label'] ] = $c['id']; }
$ops = array();
foreach ( $vv_guide_classes as $label => $css ) {
	$ops[] = isset( $existing[ $label ] ) ? array( 'action' => 'update', 'id' => $existing[ $label ], 'css' => $css, 'mode' => 'replace' ) : array( 'action' => 'create', 'label' => $label, 'css' => $css );
}
$out['classes'] = array();
foreach ( array_chunk( $ops, 50 ) as $chunk ) {
	$res = wp_get_ability( 'elementor/manage-classes' )->execute( array( 'operations' => $chunk ) );
	if ( is_wp_error( $res ) ) { return array( 'error' => 'classes: ' . $res->get_error_message() ); }
	foreach ( $res['results'] as $x ) { if ( ! empty( $x['warnings'] ) || ( isset( $x['status'] ) && 'ok' !== $x['status'] && 'success' !== $x['status'] ) ) { $out['classes'][] = $x; } }
	$out['class_status'][] = $res['status'];
}

/* 3. Build + publish. */
$vv_guide_bodies = array();
foreach ( $vv_guides as $slug ) { $vv_guide_bodies[ $slug ] = json_decode( $get( 'content/guides/' . $slug . '.json' ), true ); }
$built = $load( 'build/pages/guides.php', array( 'vv_guide_bodies' => $vv_guide_bodies, 'vv_guide_images' => $vv_guide_images ) )['res'];
if ( isset( $built['error'] ) ) { return $built; }
foreach ( $built as $slug => $b ) { vv_publish( $b['id'] ); }
$out['built'] = $built;

/* 4. Rank Math meta. */
foreach ( $vv_guide_meta ?? array() as $slug => $m ) {
	if ( ! isset( $built[ $slug ] ) ) { continue; }
	$id = $built[ $slug ]['id'];
	update_post_meta( $id, 'rank_math_title', $m[0] );
	update_post_meta( $id, 'rank_math_description', $m[1] );
	update_post_meta( $id, 'rank_math_focus_keyword', $m[2] );
	update_post_meta( $id, 'rank_math_facebook_title', $m[0] );
	update_post_meta( $id, 'rank_math_facebook_description', $m[1] );
}

/* 5. Header menu: Experience, Writing, Guides, AI Tools. */
$menu = (int) ( get_nav_menu_locations()['primary'] ?? 0 );
$hub  = $built['guides']['id'];
$have = array_map( 'strval', wp_list_pluck( (array) wp_get_nav_menu_items( $menu ), 'object_id' ) );
if ( $menu && ! in_array( (string) $hub, $have, true ) ) {
	wp_update_nav_menu_item( $menu, 0, array( 'menu-item-title' => 'Guides', 'menu-item-object' => 'page', 'menu-item-object-id' => $hub, 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
}
$order = array( 'experience' => 1, 'writing' => 2, 'guides' => 3, 'ai-tools' => 4 );
foreach ( (array) wp_get_nav_menu_items( $menu ) as $item ) {
	$slug = get_post_field( 'post_name', $item->object_id );
	if ( isset( $order[ $slug ] ) && (int) $item->menu_order !== $order[ $slug ] ) { wp_update_post( array( 'ID' => $item->ID, 'menu_order' => $order[ $slug ] ) ); }
}
$out['menu'] = array_map( function ( $i ) { return $i->title; }, (array) wp_get_nav_menu_items( $menu ) );

if ( class_exists( '\RankMath\Sitemap\Cache' ) ) { \RankMath\Sitemap\Cache::invalidate_storage(); }
\Elementor\Plugin::$instance->files_manager->clear_cache();
do_action( 'litespeed_purge_all' );
$out['templates'] = array_map( function ( $b ) { return get_post_meta( $b['id'], '_wp_page_template', true ); }, $built );
$out['urls'] = array_map( function ( $b ) { return get_permalink( $b['id'] ); }, $built );
return $out;
