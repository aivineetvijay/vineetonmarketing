<?php
/**
 * Guides: the hub (/guides/) and one child page per guide (/guides/<slug>/).
 * Guides are pages, not posts, so they stay out of the Writing feed and the RSS feed, and inherit
 * page breadcrumbs (Home / Guides / guide). Bodies live in wordpress/content/guides/<slug>.json;
 * the runner (build/run-guides.php) passes them in $vv_guide_bodies and the image ids in $vv_guide_images.
 * Block types: intro, p, part (optional 5th item: its label), sub, step (children: p, rec, check, prompt, figure, list,
 * olist, table), figure, rec, check, prompt, list, olist, kit, glossary, trouble, checklist, next, faq.
 * prompt takes an optional label (default "Copy this message"); olist numbers its items; table/glossary/trouble take
 * a head row and rows (two columns or three).
 */
$e = function ( $s ) { return htmlspecialchars( $s, ENT_NOQUOTES ); };

/* Newest first: the hub lists guides in this order. */
$guides = array(
	array(
		'slug'    => 'how-to-create-google-business-profile',
		'num'     => '03',
		't'       => 'How to create a Google Business Profile and get on Google Search and Maps',
		'card_t'  => 'How to create a Google Business Profile for your business',
		'dek'     => 'How to create a Google Business Profile: choose the right profile, create it, verify it with a short video and fill it in so customers can call, find you and leave reviews. Four phases, each with a checkpoint, plus how to approach individual and business profiles, compared side by side for a doctor and her clinic.',
		'outcome' => 'A verified profile you control on Google Search and Maps, with the right category, contact details, photos and a link for collecting reviews.',
		'track'   => 'Local SEO',
		'topics'  => array( 'seo' ),
		'level'   => 'Beginner',
		'time'    => '15 min + review',
		'tools'   => array( 'Google Business Profile', 'Maps' ),
		'iso'     => '2026-12-30 09:00:00',
		'date'    => 'December 30, 2026',
		'checked' => 'Dec 30, 2026',
		'thumb'   => 'card-gbp-places', /* 1320x825, pins centred: hub card and social image. */
		'cta'     => 'Set up your profile',
		'banner'  => 'hero-gbp-places', /* 2400x1050, pins in the right half (x 1280-2400). */
		'banner_mobile' => 'mobile-gbp-places', /* 1200x750 (16:10), pins across the full width: tablets and phones. */
		'banner_alt' => 'Yellow map pins for a clinic, a doctor, a shop, a hair salon and a café on a black street map: the kinds of businesses and professionals a Google Business Profile puts on Google Maps',
		'figures' => array(
			'gbp-setup-phases'             => array( 'The four phases, and what customers see when you finish.', 'Diagram: check your profile type and search Maps, create the profile, verify it, then complete it with hours, description, services, photos and a review link; the verified profile on Google Search and Maps offers Call, Directions, Website and booking, and Reviews' ),
			'gbp-verification-video-shots' => array( 'Simplified storyboard of a verification video. Numbers match Step 3.3.', 'Storyboard of one continuous verification video of at least 30 seconds: a street sign for the location (1), the business signage with the profile name (2) and a staff-only door for authority (3)' ),
			'gbp-profile-edit-buttons'     => array( 'Simplified drawing of the owner buttons above your search results. Numbers are the steps in Phase 4.', 'Simplified Google Search result for your business with owner buttons: Edit profile (Steps 4.1, 4.2 and 4.5), Edit services (4.3), Booking (4.4), Photos (4.6 and 4.7) and Read reviews (4.8)' ),
		),
	),
	array(
		'slug'    => 'how-to-create-a-website',
		'num'     => '02',
		't'       => 'How to create a website for your business',
		'card_t'  => 'Create a website for your business with WordPress',
		'dek'     => 'Buy a domain, build your pages on WordPress, check the padlock and contact form, then get found on Google. Five phases, each with a checkpoint, written for complete beginners.',
		'outcome' => 'A live business website on your own domain, with Home, About, Services and Contact pages, a contact form, the padlock, and Google tools that show you who visits.',
		'track'   => 'Website',
		'topics'  => array( 'website', 'seo' ),
		'level'   => 'Beginner',
		'time'    => 'An afternoon',
		'tools'   => array( 'WordPress', 'Hostinger', 'Google tools' ),
		'iso'     => '2026-12-09 09:00:00',
		'date'    => 'December 9, 2026',
		'checked' => 'Dec 8, 2026',
		'thumb'   => 'card-business-website', /* 16:10 crop of the hero banner (x 1080-2400); phones keep its right side. */
		'cta'     => 'Build your site',
		'banner'  => 'hero-business-website', /* 2400x1050, made from assets/guides/hero-business-website.html. */
		'banner_alt' => 'A finished small business website at yourbusiness.com with the padlock, a Book a free consultation button, a visitors chart and a launch checklist of domain and hosting, WordPress pages, padlock and contact form, and found on Google',
		'figures' => array(
			'business-website-parts'               => array( 'How the parts of a website fit together.', 'Diagram: your domain name points to WordPress on your hosting, which serves your website with its pages and enquiry form; in Phase 5, Search Console, Google Analytics 4 and your Business Profile connect to the live site' ),
			'hostinger-wordpress-setup-steps'      => array( 'Simplified drawing of Hostinger’s WordPress setup in hPanel. Numbers match Step 3.1.', 'Simplified Hostinger hPanel WordPress setup: domain yourbusiness.com (1), admin email (2), admin password with Generate password (3) and the Edit link to change the admin username (4)' ),
			'wordpress-reading-settings-steps'     => array( 'Simplified drawing of WordPress Settings → Reading. Numbers match Steps 3.5 and 4.2.', 'Simplified WordPress Reading Settings: the Reading menu item (1), A static page with Homepage set to Home (2), the Discourage search engines box left unticked (3) and Save Changes (4)' ),
			'search-console-domain-property-steps' => array( 'Simplified drawing of Search Console’s property picker. Numbers match Step 5.1.', 'Simplified Google Search Console Select property type dialog: the Domain box with yourbusiness.com (1) and its Continue button (2); the URL prefix side is not used' ),
		),
	),
	array(
		'slug'    => 'claude-code-website',
		'num'     => '01',
		't'       => 'How to build a Claude Code website and put it online with GitHub and Vercel',
		'card_t'  => 'Build a Claude Code website and put it online with GitHub and Vercel',
		'dek'     => 'Claude Code builds your website, GitHub stores it, and Vercel puts it online. Set it up once in about 45 minutes, entirely in your browser, then every change goes live in a few clicks.',
		'outcome' => 'A live website on a .vercel.app address, and a safe ask → preview → merge loop for every change after that.',
		'track'   => 'AI tools',
		'topics'  => array( 'website', 'claude' ), /* hub topic cards; the first one labels the card */
		'level'   => 'Beginner',
		'time'    => '45 min',
		'tools'   => array( 'Claude Code', 'GitHub', 'Vercel' ),
		'iso'     => '2026-12-08 09:00:00',
		'date'    => 'December 8, 2026',
		'checked' => 'Dec 8, 2026',
		'thumb'   => 'card-claude-code-website', /* 16:10 crop of the hero banner: hub card and social image. */
		'cta'     => 'Build your website',
		'banner'  => 'hero-claude-code-website', /* 2400x1050; keep the focus in the right half (x 1200-2400). */
		'banner_alt' => 'Vineet Vijay next to a laptop running Claude with the prompt Build my website, beside a checklist of code, cloud hosting and launch, each ticked off',
		/* Diagram images (wordpress/assets/guides): name => caption, alt. Each has a portrait <name>-mobile version
		   with larger text, shown on phones instead of the wide diagram. */
		'figures' => array(
			'claude-code-github-vercel-flow'    => array( 'How the three tools pass your website along.', 'Flow diagram: you describe the change, Claude Code writes the files on a new branch, GitHub keeps every version and pull request, and Vercel builds a preview link for every branch and the live website after you merge' ),
			'github-new-repository-steps'       => array( 'Simplified drawing of GitHub’s new repository page. Numbers match the steps.', 'Simplified GitHub new repository page with the name my-site (step 1.2), Private visibility (1.3), Add a README file switched on (1.4) and the Create repository button (1.5)' ),
			'claude-code-new-task-steps'        => array( 'Simplified drawing of Claude Code at claude.ai/code. Numbers match the steps.', 'Simplified Claude Code screen at claude.ai/code with a website prompt, the my-site repository selector (step 3.1), the Accept edits mode (3.2) and the Create PR button on the Changes card (4.1)' ),
			'vercel-import-project-steps'       => array( 'Simplified drawing of Vercel’s import page. Numbers match the steps.', 'Simplified Vercel import page at vercel.com/new listing my-site with its Import button highlighted (step 5.4)' ),
			'claude-code-change-loop'           => array( 'The everyday loop for every change.', 'Loop diagram: ask Claude, open the preview, check if it looks right; if not, tell Claude the fix for a new preview; if yes, merge the pull request and Vercel updates the live site' ),
			'github-pull-request-preview-steps' => array( 'Simplified drawing of a pull request on GitHub. Numbers match the steps.', 'Simplified GitHub pull request with the Vercel bot comment and its Visit Preview button (step 6.3) and the Merge pull request button (step 6.5)' ),
		),
	),
);

/* ---------- Pages: hub, then one child page per guide ---------- */
$hub_id = vv_new( 'Guides', 'guides' );
wp_update_post( array( 'ID' => $hub_id, 'post_status' => 'publish', 'post_title' => 'Guides' ) );
update_post_meta( $hub_id, 'vv_guides_hub', 1 );
if ( ! empty( $vv_guide_images['hub-hero-vineet-window'] ) ) { update_post_meta( $hub_id, 'vv_guide_banner', (int) $vv_guide_images['hub-hero-vineet-window'] ); }

foreach ( $guides as $k => $g ) {
	if ( empty( $vv_guide_bodies[ $g['slug'] ] ) ) { return array( 'error' => 'Missing guide body: ' . $g['slug'] ); }
	$pid = vv_new( $g['t'], $g['slug'], $hub_id, 'page', array( 'post_date' => $g['iso'], 'post_date_gmt' => get_gmt_from_date( $g['iso'] ), 'edit_date' => true, 'post_excerpt' => $g['dek'] ) );
	$cur = get_post( $pid );
	if ( $cur->post_title !== $g['t'] || $cur->post_excerpt !== $g['dek'] || $cur->post_date !== $g['iso'] || 'publish' !== $cur->post_status ) {
		wp_update_post( array( 'ID' => $pid, 'post_title' => $g['t'], 'post_excerpt' => $g['dek'], 'post_status' => 'publish', 'post_date' => $g['iso'], 'post_date_gmt' => get_gmt_from_date( $g['iso'] ), 'edit_date' => true ) );
	}
	update_post_meta( $pid, 'vv_guide', 1 );
	if ( ! empty( $vv_guide_images[ $g['banner'] ] ) ) { update_post_meta( $pid, 'vv_guide_banner', (int) $vv_guide_images[ $g['banner'] ] ); }
	/* Optional phone/tablet banner (16:10): vv-guides.php swaps it in with <picture> at 1024px and below. */
	if ( ! empty( $g['banner_mobile'] ) && ! empty( $vv_guide_images[ $g['banner_mobile'] ] ) ) { update_post_meta( $pid, 'vv_guide_banner_mobile', (int) $vv_guide_images[ $g['banner_mobile'] ] ); } else { delete_post_meta( $pid, 'vv_guide_banner_mobile' ); }
	if ( ! empty( $vv_guide_images[ $g['thumb'] ] ) ) { set_post_thumbnail( $pid, $vv_guide_images[ $g['thumb'] ] ); }
	$guides[ $k ]['id']    = $pid;
	$guides[ $k ]['url']   = get_permalink( $pid );
	$guides[ $k ]['body']  = $vv_guide_bodies[ $g['slug'] ];
	$guides[ $k ]['steps'] = count( array_filter( $guides[ $k ]['body'], function ( $b ) { return 'step' === $b[0]; } ) );
	$guides[ $k ]['parts'] = count( array_filter( $guides[ $k ]['body'], function ( $b ) { return 'part' === $b[0] && '' !== $b[1]; } ) );
}

$spec_cell = function ( $l, $k, $v ) {
	return vv_f( $l, array( 'gd-spec-cell' ), array( vv_p( "$l Label", $k, array( 'gd-spec-k' ), 'span' ), vv_p( "$l Value", $v, array( 'gd-spec-v' ), 'span' ) ) );
};
$chips = function ( $l, $tools ) {
	$c = array(); $i = 0;
	foreach ( $tools as $t ) { $i++; $c[] = vv_p( "$l Chip $i", $t, array( 'gd-chip' ), 'span' ); }
	return vv_f( "$l Chips", array( 'gd-chips' ), $c );
};
$closing = function ( $p ) {
	return vv_f( "$p Close", array( 'section', 'bg-ink' ), array( vv_f( "$p Close Inner", array( 'wrap' ), array(
		vv_f( "$p Close Split", array( 'split' ), array(
			vv_f( "$p Close Copy", array( 'col-6w' ), array(
				vv_p( "$p Close Eyebrow", 'Stuck on a setup?', array( 't-mono', 'muted-on-dark' ) ),
				vv_title_block( "$p Close", 'Ask for', 'the next guide.', true, 't-display', 'h2', array( 'mt-24' ) ),
			), array(), vv_ix() ),
			vv_f( "$p Close Action", array( 'col-5w' ), array(
				vv_p( "$p Close Text", 'Tell me the marketing or AI setup you keep putting off. The most requested ones get a tested, step-by-step guide next.', array( 't-body', 'muted-on-dark', 'measure-440' ) ),
				vv_f( "$p Close Buttons", array( 'btn-row', 'mt-32' ), array(
					vv_btn_dark( "$p Close Request Button", 'Request a guide', vv_url( '/contact/' ), true ),
					vv_btn_dark( "$p Close Subscribe Button", 'Get new guides', vv_url( '/writing/#subscribe' ) ),
				) ),
			), array(), vv_ix( 'scrollIn', 'slide', 120 ) ),
		) ),
	) ) ), array( 'tag' => 'section' ) );
};

/* ---------- Hub ---------- */
/* Library: topic cards (native v4 tabs, "All guides" first) select a topic; each panel is a three-across grid of
   guide cards with the guide's 16:10 thumbnail on top, ending with a "next guide" request card. */
$topics = array( 'website' => 'Website', 'paid' => 'Paid', 'seo' => 'SEO', 'claude' => 'Claude' );
$count  = function ( $n ) { return 0 === $n ? 'Coming soon' : ( 1 === $n ? '1 guide' : "$n guides" ); };
$card = function ( $p, $g ) use ( $topics, $e, $vv_guide_images ) {
	$body = array();
	if ( ! empty( $vv_guide_images[ $g['thumb'] ] ) ) {
		$body[] = vv_n( 'e-image', "$p Banner", array( 'gh-card-img' ), array( 'image' => array( 'src' => array( 'id' => (int) $vv_guide_images[ $g['thumb'] ] ), 'size' => 'large' ) ) );
	}
	$body[] = vv_f( "$p Body", array( 'gh-card-body' ), array(
		vv_p( "$p Track", $e( $topics[ $g['topics'][0] ] ) . ' · ' . $e( $g['level'] ), array( 'eyebrow-accent' ), 'span' ),
		vv_h( "$p Title", $e( $g['card_t'] ), array( 'gh-card-title' ), 'h2' ),
		vv_p( "$p Meta", $g['time'] . ' · ' . $g['steps'] . ' steps', array( 'gh-card-meta' ) ),
		vv_p( "$p Go", $e( $g['cta'] ?? 'Start the guide' ) . ' →', array( 'gh-card-go' ), 'span' ),
	) );
	return vv_link( "$p Card", array( 'gh-card' ), $g['url'], $body );
};
$soon = function ( $p, $topic, $empty ) {
	$text = $empty
		? "No $topic guide yet. Tell me the setup you keep putting off and it could be the first."
		: 'Websites, paid ads, SEO, Claude: tell me what you keep putting off.';
	return vv_link( "$p Request", array( 'gh-card-soon' ), vv_url( '/contact/' ), array(
		vv_p( "$p Request Track", 'Next up', array( 'eyebrow-accent' ), 'span' ),
		vv_h( "$p Request Title", 'Your setup could be the next guide.', array( 'gh-soon-title' ), 'h3' ),
		vv_p( "$p Request Text", $text, array( 'gh-soon-text' ) ),
		vv_p( "$p Request Go", 'Request a guide →', array( 'gd-go' ), 'span' ),
	) );
};
$panels = array( 'All guides' => array( null, $guides ) );
foreach ( $topics as $key => $name ) {
	$panels[ $name ] = array( $name, array_values( array_filter( $guides, function ( $g ) use ( $key ) { return in_array( $key, $g['topics'], true ); } ) ) );
}
$topic_tabs = array(); $topic_panels = array(); $i = 0;
foreach ( $panels as $label => $panel ) {
	$i++;
	list( $topic, $list ) = $panel;
	$topic_tabs[] = vv_n( 'e-tab', "Topic $i", array( 'gh-topic' ), array(), array(
		vv_p( "Topic $i Label", '<strong>' . $e( $label ) . '</strong><br>' . $count( count( $list ) ), array( 'gh-topic-label' ), 'span' ),
	) );
	$tiles = array(); $j = 0;
	foreach ( $list as $g ) { $j++; $tiles[] = $card( "Topic $i Guide $j", $g ); }
	$tiles[] = $soon( "Topic $i", $topic, ! $list );
	$topic_panels[] = vv_n( 'e-tab-content', "Topic $i Panel", array( 'tab-panel' ), array(), array( vv_g( "Topic $i Grid", array( 'gh-grid' ), $tiles ) ) );
}
$library_tabs = vv_n( 'e-tabs', 'Library Tabs', array( 'gh-tabs' ), array( 'default-active-tab' => 0 ), array(
	vv_n( 'e-tabs-menu', 'Library Topics', array( 'gh-topics' ), array(), $topic_tabs ),
	vv_n( 'e-tabs-content-area', 'Library Panels', array( 'tab-panels' ), array(), $topic_panels ),
) );

$rules = array(
	array( 'Steps', 'gd-mark-1', '', 'One action per step', 'Numbered steps you can follow with the guide open in one tab and the tool in the other. No theory in the way.' ),
	array( '✓ Checkpoint', 'gd-mark-2', '', 'Proof it worked', 'Every part ends with what you should see on screen, so you know you’re on track before moving on.' ),
	array( 'Do this, not that', 'gd-mark-3', '', 'The trap, named', 'Where beginners usually go wrong, called out at the step where it happens.' ),
	array( 'Fix-it table', 'gd-mark-4', '', 'What to do when it breaks', 'What you see, why it happens, and the fix. Then a final check to confirm everything works.' ),
);
$rule_nodes = array(); $i = 0;
foreach ( $rules as $r ) {
	$i++;
	$rule_nodes[] = vv_f( "Rule $i", array( 'gd-rule' ), array(
		vv_p( "Rule $i Mark", $r[0], array( 'gd-rule-mark', $r[1] ), 'span' ),
		vv_h( "Rule $i Title", $r[3], array( 'gd-rule-title' ), 'h3' ),
		vv_p( "Rule $i Text", $r[4], array( 't-body' ) ),
	), array(), vv_ix( 'scrollIn', 'slide', ( $i - 1 ) * 80 ) );
}

$hub_nodes = array(
	/* Hub hero: Vineet's portrait as the background (right half), headline and lead on the left; spec row below. */
	vv_f( 'Hub Hero', array( 'gd-hero' ), array(
		vv_f( 'Hub Hero Stage', array( 'gd-hero-stage' ), array(
			vv_img( 'Hub Hero Photo', (int) $vv_guide_images['hub-hero-vineet-window'], 'Vineet Vijay, digital marketing manager, in a black suit and paisley tie, standing by an office window', array( 'gd-hero-bg' ) ),
			vv_f( 'Hub Hero Shade', array( 'gd-hero-shade' ) ),
			vv_f( 'Hub Hero Over', array( 'wrap', 'gd-hero-over' ), array( vv_f( 'Hub Hero Text', array( 'gd-hub-text' ), array(
				vv_f( 'Hub Headline', array( 'hero-title' ), array(
					vv_h( 'Hub Title', 'Do it once.', array( 'gd-hub-title' ), 'h1' ),
					vv_p( 'Hub Title Aside', 'Do it right.', array( 'gd-hub-aside' ), 'span' ),
				), array(), vv_ix( 'load', 'slide', 80 ) ),
				vv_p( 'Hub Lead', 'Step-by-step setup guides for marketers: AI tools, analytics and ad platforms. Each one is tested end to end, written for beginners, and checked again when the tools change.', array( 'gd-dek' ), 'p' ),
			) ) ) ),
		) ),
		vv_f( 'Hub Hero Inner', array( 'wrap' ), array(
		vv_g( 'Hub Spec', array( 'gd-spec-4' ), array(
			$spec_cell( 'Hub Spec Format', 'Format', 'Numbered steps + checkpoints' ),
			$spec_cell( 'Hub Spec Level', 'Written for', 'Beginners first' ),
			$spec_cell( 'Hub Spec Tested', 'Tested', 'Every step, end to end' ),
			$spec_cell( 'Hub Spec Updated', 'Kept current', 'Rechecked when tools change' ),
		), vv_ix( 'load', 'fade', 300 ) ),
	) ) ), array( 'tag' => 'section' ) ),
	vv_f( 'Library', array( 'section', 'bg-parchment' ), array( vv_f( 'Library Inner', array( 'wrap' ), array(
		vv_sec_head( 'Library', '01', 'The library', 'Pick a topic · newest first' ),
		$library_tabs,
	) ) ), array( 'tag' => 'section' ), null, 'library' ),
	vv_f( 'Method', array( 'section', 'bg-canvas' ), array( vv_f( 'Method Inner', array( 'wrap' ), array(
		vv_sec_head( 'Method', '02', 'How every guide works', 'Same structure, every time' ),
		vv_title_block( 'Method', 'Built to follow,', 'not just to read.', false, 't-display', 'h2' ),
		vv_g( 'Method Rules', array( 'gd-rules', 'mt-64' ), $rule_nodes ),
	) ) ), array( 'tag' => 'section' ) ),
	$closing( 'Hub' ),
);
$out = array();
$out['guides'] = array( 'id' => $hub_id, 'result' => vv_build( $hub_id, $hub_nodes, 'document', 'replace_children' ) );

/* ---------- Guide pages ---------- */
foreach ( $guides as $g ) {
	/* Inline links: keep them visibly underlined (Elementor resets <a> inside text). */
	array_walk_recursive( $g['body'], function ( &$v ) { if ( is_string( $v ) ) { $v = preg_replace( '#<a ([^>]*)>(?!<u>)(.*?)</a>#s', '<a $1><u>$2</u></a>', $v ); } } );
	$fig = function ( $l, $key ) use ( $g, $vv_guide_images, $e ) {
		$f = $g['figures'][ $key ];
		$imgs = array( vv_img( "$l Figure Image", (int) $vv_guide_images[ $key ], $f[1], array( isset( $vv_guide_images[ $key . '-mobile' ] ) ? 'gd-fig-desktop' : 'art-shot' ) ) );
		if ( isset( $vv_guide_images[ $key . '-mobile' ] ) ) { $imgs[] = vv_img( "$l Figure Image Mobile", (int) $vv_guide_images[ $key . '-mobile' ], $f[1], array( 'gd-fig-mobile' ) ); }
		return vv_f( "$l Figure", array( 'art-figure' ), array_merge( $imgs, array( vv_p( "$l Figure Caption", $e( $f[0] ), array( 'art-cite' ) ) ) ) );
	};
	/* Blue box for Recommended and Tip, amber for everything else ("Do this, not that", cautions). */
	$box = function ( $l, $kind, $label, $html ) {
		$map = array( 'rec' => array( 'gd-rec', 'gd-rec-k' ), 'dont' => array( 'gd-dont', 'gd-dont-k' ), 'check' => array( 'gd-check', 'gd-check-k' ) );
		return vv_f( "$l Box", array( $map[ $kind ][0] ), array( vv_p( "$l Box Label", $label, array( $map[ $kind ][1] ), 'span' ), vv_p( "$l Box Text", $html, array( 'gd-box-p' ) ) ) );
	};
	$prompt = function ( $l, $text, $label = 'Copy this message' ) use ( $e ) {
		return vv_f( "$l Prompt", array( 'gd-prompt' ), array(
			vv_f( "$l Prompt Head", array( 'gd-prompt-head' ), array( vv_p( "$l Prompt Label", $e( $label ), array( 'gd-prompt-k' ), 'span' ) ) ),
			vv_p( "$l Prompt Text", $e( $text ), array( 'gd-prompt-text' ) ),
		) );
	};
	$list = function ( $l, $items, $numbered = false ) {
		$li = array(); $j = 0;
		foreach ( $items as $it ) {
			$j++;
			$li[] = vv_f( "$l Item $j", array( 'gd-li' ), array( vv_p( "$l Item $j Mark", $numbered ? $j . '.' : '•', array( 'gd-li-mark' ), 'span' ), vv_p( "$l Item $j Text", $it, array( 'gd-step-p' ) ) ) );
		}
		return vv_f( "$l List", array( 'gd-list' ), $li );
	};
	/* Tables: two columns use the glossary layout, three the stacked-on-phones layout. */
	$table = function ( $l, $head, $trs ) {
		if ( 2 === count( $head ) ) {
			$rows = array( vv_f( "$l Table Head", array( 'art-thr' ), array( vv_p( "$l Table Head 1", $head[0], array( 'art-th' ) ), vv_p( "$l Table Head 2", $head[1], array( 'art-th' ) ) ) ) );
			foreach ( $trs as $j => $tr ) {
				$rows[] = vv_f( "$l Row $j", array( 'art-tr' ), array( vv_p( "$l Row $j Cell 1", $tr[0], array( 'art-td' ) ), vv_p( "$l Row $j Cell 2", $tr[1], array( 'art-td' ) ) ) );
			}
			return vv_f( "$l Table", array( 'art-table' ), $rows );
		}
		$cols = array();
		foreach ( $head as $c => $th ) { $cols[] = vv_p( "$l Table Head $c", $th, array( 'art-th' ) ); }
		$rows = array( vv_f( "$l Table Head", array( 'gd-thr-3' ), $cols ) );
		foreach ( $trs as $j => $tr ) {
			$cols = array();
			foreach ( $tr as $c => $td ) {
				$cols[] = vv_f( "$l Row $j Cell $c", array( 'art-cell' ), array( vv_p( "$l Row $j Cell $c Label", $head[ $c ], array( 'art-td-label' ) ), vv_p( "$l Row $j Cell $c Text", $td, array( 0 === $c ? 'art-th' : 'art-td' ) ) ) );
			}
			$rows[] = vv_f( "$l Row $j", array( 'gd-tr-3' ), $cols );
		}
		return vv_f( "$l Table", array( 'art-table' ), $rows );
	};
	$body = array(); $rail = array(); $faq = array(); $i = 0; $r = 0;
	foreach ( $g['body'] as $b ) {
		$i++; $l = "Block $i";
		switch ( $b[0] ) {
			case 'intro': $body[] = vv_p( "$l Intro", $b[1], array( 'gd-intro' ) ); break;
			case 'p':     $body[] = vv_p( "$l Paragraph", $b[1], array( 'gd-p' ) ); break;
			case 'sub':   $body[] = vv_h( "$l Subheading", $e( $b[1] ), array( 'gd-sub' ), 'h3' ); break;
			case 'figure': $body[] = $fig( $l, $b[1] ); break;
			case 'rec':    $body[] = $box( $l, in_array( $b[1], array( 'Recommended', 'Tip' ), true ) ? 'rec' : 'dont', $b[1], $b[2] ); break;
			case 'list':   $body[] = $list( $l, $b[1] ); break;
			case 'olist':  $body[] = $list( $l, $b[1], true ); break;
			case 'check':  $body[] = $box( $l, 'check', '✓ Checkpoint', $b[1] ); break;
			case 'prompt': $body[] = $prompt( $l, $b[1], isset( $b[2] ) ? $b[2] : 'Copy this message' ); break;
			case 'part':
				$label = isset( $b[4] ) ? $b[4] : ( '' !== $b[1] ? 'Part ' . $b[1] . ' of ' . $g['parts'] : ( ( 'faq' === $b[3] ? 'FAQ' : ( in_array( $b[3], array( 'troubleshooting', 'check-its-working', 'level-up', 'sources' ), true ) ? 'After setup' : 'Overview' ) ) ) );
				$body[] = vv_f( "$l Part", array( 'gd-part' ), array(
					vv_p( "$l Part Label", $label, array( 'gd-part-label' ), 'span' ),
					vv_n( 'e-heading', "$l Part Title", array( 'gd-part-title' ), array( 'tag' => 'h2', 'title' => $e( $b[2] ) ), array(), null, $b[3] ),
				) );
				$r++;
				$rail[] = vv_f( "Rail Item $r", array( 'gd-rail-item' ), array(
					vv_p( "Rail Item $r Number", '' !== $b[1] ? sprintf( '%02d', (int) $b[1] ) : '—', array( 'gd-rail-num' ), 'span' ),
					vv_p( "Rail Item $r Link", $e( $b[2] ), array( 'gd-rail-link' ), 'p', '#' . $b[3] ),
				) );
				break;
			case 'step':
				$kids = array( vv_h( "$l Step Title", $e( $b[2] ), array( 'gd-step-title' ), 'h3' ) ); $j = 0;
				foreach ( $b[3] as $c ) {
					$j++; $cl = "$l Step Item $j";
					switch ( $c[0] ) {
						case 'p':      $kids[] = vv_p( "$cl Text", $c[1], array( 'gd-step-p' ) ); break;
						case 'check':  $kids[] = $box( $cl, 'check', '✓ Checkpoint', $c[1] ); break;
						case 'rec':    $kids[] = $box( $cl, in_array( $c[1], array( 'Recommended', 'Tip' ), true ) ? 'rec' : 'dont', $c[1], $c[2] ); break;
						case 'list':   $kids[] = $list( $cl, $c[1] ); break;
						case 'olist':  $kids[] = $list( $cl, $c[1], true ); break;
						case 'table':  $kids[] = $table( $cl, $c[1], $c[2] ); break;
						case 'prompt': $kids[] = $prompt( $cl, $c[1], isset( $c[2] ) ? $c[2] : 'Copy this message' ); break;
						case 'figure': $kids[] = $fig( $cl, $c[1] ); break;
					}
				}
				$body[] = vv_f( "$l Step", array( 'gd-step' ), array(
					vv_p( "$l Step Badge", $b[1], array( 'gd-step-badge' ), 'span' ),
					vv_f( "$l Step Body", array( 'gd-step-body' ), $kids ),
				) );
				break;
			case 'kit':
				$items = array(); $j = 0;
				foreach ( $b[1] as $it ) {
					$j++;
					$items[] = vv_f( "$l Kit $j", array( 'gd-kit-item' ), array(
						vv_p( "$l Kit $j Mark", '✓', array( 'gd-kit-mark' ), 'span' ),
						vv_f( "$l Kit $j Body", array( 'gd-kit-body' ), array( vv_p( "$l Kit $j Title", $e( $it[0] ), array( 'gd-kit-title' ) ), vv_p( "$l Kit $j Text", $it[1], array( 'gd-kit-text' ) ) ) ),
					) );
				}
				$body[] = vv_g( "$l Kit", array( 'gd-kit' ), $items );
				break;
			case 'glossary':
			case 'trouble':
				$body[] = $table( $l, $b[1], $b[2] );
				break;
			case 'checklist':
				$items = array(); $j = 0;
				foreach ( $b[1] as $it ) {
					$j++;
					$items[] = vv_f( "$l Tick $j", array( 'gd-tick' ), array( vv_f( "$l Tick $j Box", array( 'gd-tick-box' ) ), vv_p( "$l Tick $j Text", $it, array( 'gd-step-p' ) ) ) );
				}
				$body[] = vv_f( "$l Checklist", array( 'gd-checklist' ), $items );
				break;
			case 'next':
				$items = array(); $j = 0;
				foreach ( $b[1] as $it ) {
					$j++;
					$items[] = vv_f( "$l Next $j", array( 'gd-next-card' ), array(
						vv_p( "$l Next $j Number", sprintf( '%02d', $j ), array( 'gd-next-num' ), 'span' ),
						vv_h( "$l Next $j Title", $e( $it[0] ), array( 'gd-next-title' ), 'h3' ),
						vv_p( "$l Next $j Text", $it[1], array( 'gd-kit-text' ) ),
					) );
				}
				$body[] = vv_g( "$l Next", array( 'gd-next' ), $items );
				break;
			case 'faq':
				/* Visible questions and answers; the same pairs go to post meta vv_faq for the FAQPage schema. */
				$items = array(); $j = 0;
				foreach ( $b[1] as $qa ) {
					$j++;
					$items[]  = vv_f( "$l Question $j", array( 'gd-faq-item' ), array(
						vv_h( "$l Question $j Title", $e( $qa[0] ), array( 'gd-faq-q' ), 'h3' ),
						vv_p( "$l Question $j Answer", $qa[1], array( 'gd-step-p' ) ),
					) );
					$faq[] = array( $qa[0], wp_strip_all_tags( $qa[1] ) );
				}
				$body[] = vv_f( "$l FAQ", array( 'gd-faq' ), $items );
				break;
		}
	}
	/* End of guide: done band + author. */
	$body[] = vv_f( 'Done', array( 'gd-done' ), array(
		vv_p( 'Done Label', 'You’re live', array( 'gd-part-label' ), 'span' ),
		vv_h( 'Done Title', 'Found a step that looks different on your screen?', array( 'gd-done-title' ), 'h2' ),
		vv_p( 'Done Text', 'Tools change their buttons often. Tell me which step, and I’ll recheck and update the guide.', array( 'gd-step-p' ) ),
		vv_f( 'Done Links', array( 'gd-done-links' ), array(
			vv_p( 'Done Report Link', 'Report a changed step →', array( 'art-cta-link' ), 'p', vv_url( '/contact/' ) ),
			vv_p( 'Done Guides Link', 'All guides →', array( 'art-cta-link' ), 'p', vv_url( '/guides/' ) ),
		) ),
	) );
	$body[] = vv_g( 'Author Card', array( 'author-card' ), array(
		vv_img( 'Author Card Photo', 8, 'Vineet Vijay', array( 'avatar-lg' ) ),
		vv_f( 'Author Card Text', array( 'stack' ), array(
			vv_p( 'Author Card Name', 'Vineet Vijay', array( 'author-name' ) ),
			vv_p( 'Author Card Role', 'Digital Marketing Manager · Abu Dhabi', array( 'author-role' ) ),
			vv_p( 'Author Card Bio', 'Ten years across healthcare, e-commerce, FMCG, luxury and fintech. Currently Digital Marketing Manager at Yas Clinic, Abu Dhabi. I test every guide end to end before it goes up.', array( 'author-bio' ) ),
		) ),
	) );

	$tool_list = implode( ', ', $g['tools'] );
	$nodes = array(
		/* First fold: the banner fills the hero behind the headline (text on the left, the image's focus area on
		   the right); on tablets and phones it becomes a band above the text. Spec sheet below. */
		vv_f( 'Guide Hero', array( 'gd-hero' ), array(
			vv_f( 'Guide Hero Stage', array( 'gd-hero-stage' ), array(
				vv_img( 'Guide Banner', (int) $vv_guide_images[ $g['banner'] ], $g['banner_alt'], array( 'gd-hero-bg' ) ),
				vv_f( 'Guide Hero Shade', array( 'gd-hero-shade' ) ),
				vv_f( 'Guide Hero Over', array( 'wrap', 'gd-hero-over' ), array(
					vv_f( 'Guide Hero Text', array( 'gd-hero-text' ), array(
						vv_f( 'Guide Kicker', array( 'gd-kicker' ), array(
							vv_p( 'Guide Kicker Number', 'Guide ' . $g['num'], array( 'gd-tag-solid' ), 'span' ),
							vv_p( 'Guide Kicker Track', $e( $g['track'] ), array( 'gd-tag' ), 'span' ),
							vv_p( 'Guide Kicker Level', $e( $g['level'] ), array( 'gd-tag' ), 'span' ),
						) ),
						vv_n( 'e-heading', 'Guide Title', array( 'gd-title' ), array( 'tag' => 'h1', 'title' => $e( $g['t'] ) ) ),
						vv_p( 'Guide Dek', $e( $g['dek'] ), array( 'gd-dek' ) ),
						vv_f( 'Guide Byline', array( 'gd-byline' ), array(
							vv_img( 'Guide Byline Photo', 8, 'Vineet Vijay', array( 'avatar-sm' ) ),
							vv_p( 'Guide Byline Text', 'By Vineet Vijay · Published ' . $g['date'], array( 'gd-byline-text' ), 'span' ),
						) ),
					) ),
				) ),
			) ),
			vv_f( 'Guide Hero Inner', array( 'wrap' ), array(
			vv_g( 'Guide Spec', array( 'gd-spec' ), array(
				$spec_cell( 'Guide Spec Time', 'Time', $g['time'] ),
				$spec_cell( 'Guide Spec Steps', 'Steps', $g['parts'] . ' parts · ' . $g['steps'] . ' steps' ),
				$spec_cell( 'Guide Spec Level', 'Level', $e( $g['level'] ) . ', no code' ),
				$spec_cell( 'Guide Spec Tools', 'Tools', $e( $tool_list ) ),
				$spec_cell( 'Guide Spec Checked', 'Last checked', $g['checked'] ),
			) ),
			vv_f( 'Guide Outcome', array( 'gd-outcome' ), array(
				vv_p( 'Guide Outcome Label', 'You finish with', array( 'gd-outcome-k' ), 'span' ),
				vv_p( 'Guide Outcome Text', $e( $g['outcome'] ), array( 'gd-outcome-v' ) ),
			) ),
		) ) ), array( 'tag' => 'section' ) ),
		vv_f( 'Guide Body', array( 'section', 'bg-canvas' ), array( vv_f( 'Guide Body Inner', array( 'wrap' ), array(
			vv_f( 'Guide Layout', array( 'gd-layout' ), array(
				vv_f( 'Route', array( 'gd-rail' ), array_merge( array(
					vv_f( 'Route Head', array( 'gd-rail-head' ), array(
						vv_p( 'Route Label', 'Route', array( 't-mono' ), 'span' ),
						vv_p( 'Route Count', $g['steps'] . ' steps', array( 't-mono' ), 'span' ),
					) ),
				), $rail ), array( 'tag' => 'nav' ) ),
				vv_f( 'Guide Main', array( 'gd-main' ), $body, array( 'tag' => 'article' ) ),
			) ),
		) ) ), array( 'tag' => 'section' ) ),
		$closing( 'Guide' ),
	);
	if ( $faq ) { update_post_meta( $g['id'], 'vv_faq', $faq ); } else { delete_post_meta( $g['id'], 'vv_faq' ); }
	$out[ $g['slug'] ] = array( 'id' => $g['id'], 'steps' => $g['steps'], 'result' => vv_build( $g['id'], $nodes, 'document', 'replace_children' ) );
}
return $out;
