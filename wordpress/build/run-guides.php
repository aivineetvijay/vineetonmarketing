<?php
/**
 * Runner for the Guides section (/guides/ and every /guides/<slug>/ page).
 *
 * Paste everything below the docblock into Novamira execute-php (no <?php tag), with $vv_base set to
 * https://raw.githubusercontent.com/aivineetvijay/vineetonmarketing/<commit>/wordpress/.
 * Every include runs at the top level of the call: on this host an include made inside a closure or
 * inside an included file returned 1 without running the file (8 December 2026).
 *
 * Diagrams are uploaded separately with assets/essays/upload-image.php (one include per image, at the
 * top level; it overwrites $out, so keep results in other variables). This runner looks them up by name.
 *
 * Steps: gd-* global classes (build/classes/guide-blocks.php), rebuild + publish the hub and guides
 * (build/pages/guides.php), Rank Math meta, header menu (Experience, Writing, Guides, AI Tools), cache purge.
 */
$vv_guides = array( 'how-to-create-google-business-profile', 'how-to-create-a-website', 'claude-code-website' );
$vv_guide_meta = array(
	'guides' => array( 'Step-by-Step Marketing & AI Setup Guides | Vineet Vijay', 'Tested, beginner-friendly setup guides for marketers: AI tools, analytics and ad platforms, with numbered steps, checkpoints and a fix-it table.', 'marketing setup guides' ),
	'how-to-create-google-business-profile' => array( 'How to Create Google Business Profile: Step-by-Step Guide', 'How to create Google Business Profile step by step: pick the right profile type, create it, verify it and fill it in to show on Google Search and Maps.', 'how to create Google Business Profile, how to create a Google Business Profile, Google Business Profile, Google Business Profile verification' ),
	'how-to-create-a-website' => array( 'How to Create a Website for Your Business (2026 Guide)', 'How to create a website step by step: buy a domain and hosting, build your pages on WordPress, add a contact form and get found on Google. For beginners.', 'how to create a website, create a website for your business, how to make a website, WordPress business website' ),
	'claude-code-website' => array( 'Claude Code Website: Build Yours & Put It Online in 45 Min', 'Build a Claude Code website and put it online with GitHub and Vercel in about 45 minutes, all in your browser. Beginner steps, checkpoints and an FAQ.', 'Claude Code website, build a website with Claude Code, Claude Code GitHub Vercel' ),
);
$vv_image_names = array( 'claude-code-github-vercel-flow', 'github-new-repository-steps', 'claude-code-new-task-steps', 'vercel-import-project-steps', 'claude-code-change-loop', 'github-pull-request-preview-steps', 'banner-claude-code-github-vercel', 'hero-claude-code-website', 'card-claude-code-website', 'hub-hero-vineet-window', 'hero-business-website', 'card-business-website', 'business-website-parts', 'hostinger-wordpress-setup-steps', 'wordpress-reading-settings-steps', 'search-console-domain-property-steps', 'business-website-parts-mobile', 'hostinger-wordpress-setup-steps-mobile', 'wordpress-reading-settings-steps-mobile', 'search-console-domain-property-steps-mobile', 'hero-google-business-profile', 'card-google-business-profile', 'gbp-setup-phases', 'gbp-verification-video-shots', 'gbp-profile-edit-buttons', 'gbp-setup-phases-mobile', 'gbp-verification-video-shots-mobile', 'gbp-profile-edit-buttons-mobile', 'claude-code-github-vercel-flow-mobile', 'github-new-repository-steps-mobile', 'claude-code-new-task-steps-mobile', 'vercel-import-project-steps-mobile', 'claude-code-change-loop-mobile', 'github-pull-request-preview-steps-mobile' );

$vv_fetch = array();
$vv_files = array( 'build/vv-builder.php', 'build/classes/guide-blocks.php', 'build/pages/guides.php' );
foreach ( $vv_guides as $vv_s ) { $vv_files[] = 'content/guides/' . $vv_s . '.json'; }
foreach ( $vv_files as $vv_p ) {
	$vv_r = wp_remote_get( $vv_base . $vv_p, array( 'timeout' => 30 ) );
	if ( 200 !== wp_remote_retrieve_response_code( $vv_r ) ) { return 'fetch failed: ' . $vv_p; }
	$vv_fetch[ $vv_p ] = wp_remote_retrieve_body( $vv_r );
}
$vv_tmp1 = wp_tempnam( 'vv-b-' . md5( microtime() ) ); file_put_contents( $vv_tmp1, $vv_fetch['build/vv-builder.php'] );
$vv_tmp2 = wp_tempnam( 'vv-c-' . md5( microtime() ) ); file_put_contents( $vv_tmp2, $vv_fetch['build/classes/guide-blocks.php'] );
$vv_tmp3 = wp_tempnam( 'vv-g-' . md5( microtime() ) ); file_put_contents( $vv_tmp3, $vv_fetch['build/pages/guides.php'] );
if ( ! function_exists( 'vv_build' ) ) { include $vv_tmp1; }
include $vv_tmp2;
if ( empty( $vv_guide_classes ) ) { return 'no classes'; }

/* 1. Global classes, in batches of 50 (the ability's limit). */
$vv_existing = array();
foreach ( \Elementor\Modules\GlobalClasses\Global_Classes_Repository::make()->all()->get_items()->all() as $vv_c ) { $vv_existing[ $vv_c['label'] ] = $vv_c['id']; }
$vv_ops = array();
foreach ( $vv_guide_classes as $vv_label => $vv_css ) {
	$vv_ops[] = isset( $vv_existing[ $vv_label ] ) ? array( 'action' => 'update', 'id' => $vv_existing[ $vv_label ], 'css' => $vv_css, 'mode' => 'replace' ) : array( 'action' => 'create', 'label' => $vv_label, 'css' => $vv_css );
}
$vv_class_res = array();
foreach ( array_chunk( $vv_ops, 50 ) as $vv_chunk ) {
	$vv_cr = wp_get_ability( 'elementor/manage-classes' )->execute( array( 'operations' => $vv_chunk ) );
	if ( is_wp_error( $vv_cr ) ) { return 'classes: ' . $vv_cr->get_error_message(); }
	$vv_class_res[] = $vv_cr['status'];
}

/* 2. Build + publish. */
$vv_guide_bodies = array();
foreach ( $vv_guides as $vv_s ) { $vv_guide_bodies[ $vv_s ] = json_decode( $vv_fetch[ 'content/guides/' . $vv_s . '.json' ], true ); }
$vv_guide_images = array();
foreach ( $vv_image_names as $vv_n ) {
	$vv_a = get_posts( array( 'post_type' => 'attachment', 'name' => $vv_n, 'numberposts' => 1, 'post_status' => 'inherit' ) );
	if ( ! $vv_a ) { return 'missing image ' . $vv_n; }
	$vv_guide_images[ $vv_n ] = $vv_a[0]->ID;
}
$vv_built = include $vv_tmp3;
unlink( $vv_tmp1 ); unlink( $vv_tmp2 ); unlink( $vv_tmp3 );
if ( ! is_array( $vv_built ) || isset( $vv_built['error'] ) ) { return array( 'build' => $vv_built ); }
foreach ( $vv_built as $vv_b ) { vv_publish( $vv_b['id'] ); }

/* 3. Rank Math meta. */
foreach ( $vv_guide_meta as $vv_s => $vv_m ) {
	if ( ! isset( $vv_built[ $vv_s ] ) ) { continue; }
	$vv_id = $vv_built[ $vv_s ]['id'];
	update_post_meta( $vv_id, 'rank_math_title', $vv_m[0] );
	update_post_meta( $vv_id, 'rank_math_description', $vv_m[1] );
	update_post_meta( $vv_id, 'rank_math_focus_keyword', $vv_m[2] );
	update_post_meta( $vv_id, 'rank_math_facebook_title', $vv_m[0] );
	update_post_meta( $vv_id, 'rank_math_facebook_description', $vv_m[1] );
}

/* 4. Header menu: Experience, Writing, Guides, AI Tools. */
$vv_menu = (int) ( get_nav_menu_locations()['primary'] ?? 0 );
$vv_hub  = (int) $vv_built['guides']['id'];
/* Remove any "Guides" item that does not point at the hub (a failed first run left one with no page). */
foreach ( get_posts( array( 'post_type' => 'nav_menu_item', 'numberposts' => -1, 'post_status' => 'any', 'tax_query' => array( array( 'taxonomy' => 'nav_menu', 'field' => 'term_id', 'terms' => $vv_menu ) ) ) ) as $vv_mi ) {
	if ( 'Guides' === $vv_mi->post_title && (int) get_post_meta( $vv_mi->ID, '_menu_item_object_id', true ) !== $vv_hub ) { wp_delete_post( $vv_mi->ID, true ); }
}
$vv_have = array_map( 'intval', wp_list_pluck( (array) wp_get_nav_menu_items( $vv_menu ), 'object_id' ) );
if ( $vv_menu && ! in_array( $vv_hub, $vv_have, true ) ) {
	wp_update_nav_menu_item( $vv_menu, 0, array( 'menu-item-title' => 'Guides', 'menu-item-object' => 'page', 'menu-item-object-id' => $vv_hub, 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) );
}
$vv_order = array( 'experience' => 1, 'writing' => 2, 'guides' => 3, 'ai-tools' => 4 );
foreach ( (array) wp_get_nav_menu_items( $vv_menu ) as $vv_item ) {
	$vv_slug = get_post_field( 'post_name', $vv_item->object_id );
	if ( isset( $vv_order[ $vv_slug ] ) && (int) $vv_item->menu_order !== $vv_order[ $vv_slug ] ) { wp_update_post( array( 'ID' => $vv_item->ID, 'menu_order' => $vv_order[ $vv_slug ] ) ); }
}

if ( class_exists( '\RankMath\Sitemap\Cache' ) ) { \RankMath\Sitemap\Cache::invalidate_storage(); }
\Elementor\Plugin::$instance->files_manager->clear_cache();
do_action( 'litespeed_purge_all' );
return array(
	'classes' => $vv_class_res,
	'built'   => array_map( function ( $b ) { return array( $b['id'], get_permalink( $b['id'] ), get_post_meta( $b['id'], '_wp_page_template', true ) ); }, $vv_built ),
	'menu'    => array_map( function ( $i ) { return $i->title . ' ' . $i->menu_order; }, (array) wp_get_nav_menu_items( $vv_menu ) ),
);
