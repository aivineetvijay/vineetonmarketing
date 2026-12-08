<?php
/**
 * Guides hub (/guides/, page 1307): the library under the original hero (topic cards + guide grid).
 * The hero, "How every guide works" and "Ask for the next guide" sections are left as they are.
 *
 * To add a guide: add one row to $guides (newest first). Its topic card count, the "All guides" grid and
 * the topic's own grid all update on the next build. The banner is the guide's 16:10 featured image
 * (1600x1000 WebP, like banner-claude-code-github-vercel.webp); its alt text comes from the Media Library.
 *
 * Returns the root nodes; the runner builds it, puts it right after the hero, removes the old library
 * and publishes.
 */
$topics = array(
	'website' => 'Website',
	'paid'    => 'Paid',
	'seo'     => 'SEO',
	'claude'  => 'Claude',
);
/* slug under /guides/, card title, topic keys (a guide can sit under several; the first one is its label),
   level, time, steps, banner attachment id */
$guides = array(
	array( 'claude-code-website', 'Build a Claude Code website and put it online with GitHub and Vercel', array( 'website', 'claude' ), 'Beginner', '45 min', 26, 1324 ),
);

$count = function ( $n ) { return 0 === $n ? 'Coming soon' : ( 1 === $n ? '1 guide' : "$n guides" ); };
$contact = vv_url( '/contact/' );

$card = function ( $p, $g ) use ( $topics ) {
	return vv_link( "$p Card", array( 'gh-card' ), vv_url( '/guides/' . $g[0] . '/' ), array(
		vv_n( 'e-image', "$p Banner", array( 'gh-card-img' ), array( 'image' => array( 'src' => array( 'id' => $g[6] ), 'size' => 'large' ) ) ),
		vv_f( "$p Body", array( 'gh-card-body' ), array(
			vv_p( "$p Track", $topics[ $g[2][0] ] . ' · ' . $g[3], array( 'eyebrow-accent' ), 'span' ),
			vv_h( "$p Title", $g[1], array( 'gh-card-title' ), 'h2' ),
			vv_p( "$p Meta", $g[4] . ' · ' . $g[5] . ' steps', array( 'gh-card-meta' ) ),
			vv_p( "$p Go", 'Start the guide →', array( 'gh-card-go' ), 'span' ),
		) ),
	) );
};
$soon = function ( $p, $topic, $empty ) use ( $contact ) {
	$text = $empty
		? "No $topic guide yet. Tell me the setup you keep putting off and it could be the first."
		: 'Websites, paid ads, SEO, Claude: tell me what you keep putting off.';
	return vv_link( "$p Request", array( 'gh-card-soon' ), $contact, array(
		vv_p( "$p Request Track", 'Next up', array( 'eyebrow-accent' ), 'span' ),
		vv_h( "$p Request Title", 'Your setup could be the next guide.', array( 'gh-soon-title' ), 'h3' ),
		vv_p( "$p Request Text", $text, array( 'gh-soon-text' ) ),
		vv_p( "$p Request Go", 'Request a guide →', array( 'gd-go' ), 'span' ),
	) );
};

/* One topic card + panel per topic, with "All guides" first. */
$panels = array( 'All guides' => array( null, $guides ) );
foreach ( $topics as $key => $name ) {
	$panels[ $name ] = array( $name, array_values( array_filter( $guides, function ( $g ) use ( $key ) { return in_array( $key, $g[2], true ); } ) ) );
}
$tabs = array(); $contents = array(); $i = 0;
foreach ( $panels as $label => $panel ) {
	$i++;
	list( $topic, $list ) = $panel;
	$tabs[] = vv_n( 'e-tab', "Topic $i", array( 'gh-topic' ), array(), array(
		vv_p( "Topic $i Label", '<strong>' . esc_html( $label ) . '</strong><br>' . $count( count( $list ) ), array( 'gh-topic-label' ), 'span' ),
	) );
	$cards = array(); $j = 0;
	foreach ( $list as $g ) { $j++; $cards[] = $card( "Topic $i Guide $j", $g ); }
	$cards[] = $soon( "Topic $i", $topic, ! $list );
	$contents[] = vv_n( 'e-tab-content', "Topic $i Panel", array( 'tab-panel' ), array(), array( vv_g( "Topic $i Grid", array( 'gh-grid' ), $cards ) ) );
}

/* Same section spacing and parchment band as the rest of the site. */
$library = vv_f( 'Library', array( 'section', 'bg-parchment' ), array( vv_f( 'Library Inner', array( 'wrap' ), array(
	vv_sec_head( 'Library', '01', 'The library', 'Pick a topic · newest first' ),
	vv_n( 'e-tabs', 'Library Tabs', array( 'gh-tabs' ), array( 'default-active-tab' => 0 ), array(
		vv_n( 'e-tabs-menu', 'Library Topics', array( 'gh-topics' ), array(), $tabs ),
		vv_n( 'e-tabs-content-area', 'Library Panels', array( 'tab-panels' ), array(), $contents ),
	) ),
) ) ), array( 'tag' => 'section' ), null, 'library' );

return array( $library );
