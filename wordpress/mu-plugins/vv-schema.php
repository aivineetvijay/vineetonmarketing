<?php
/**
 * Plugin Name: VV Schema
 * Description: Enriches the Rank Math JSON-LD graph with Vineet Vijay's author (Person) profile, merges the post author into the site Person, and sets ProfilePage / CollectionPage types.
 * Version:     1.7.0
 *
 * Install: copy to wp-content/mu-plugins/vv-schema.php (must-use plugins load automatically).
 * Requires Rank Math SEO with the Schema (rich-snippet) module active.
 */

defined( 'ABSPATH' ) || exit;

/** Astra adds its own microdata (itemtype=...). Rank Math's JSON-LD replaces it. */
add_filter( 'astra_schema_enabled', '__return_false' );

/** Page IDs that describe the person (ProfilePage) and the essay index (CollectionPage). */
const VV_SCHEMA_PROFILE_PAGES    = array( 101, 253 ); // Home, Experience.
const VV_SCHEMA_COLLECTION_PAGES = array( 296 );      // Blog.
const VV_SCHEMA_HEADSHOT_ID      = 1192;
const VV_SCHEMA_BLOG_PAGE        = 296;
const VV_SCHEMA_LLMS_HUB         = 626;      // llms.txt Generator hub: also a free WebApplication.

/** Breadcrumbs (visible trail and BreadcrumbList): essays sit under the Blog page, not a category archive. */
add_filter( 'rank_math/frontend/breadcrumb/items', function ( $crumbs ) {
	if ( is_singular( 'post' ) && count( $crumbs ) >= 2 ) {
		return array( reset( $crumbs ), array( get_the_title( VV_SCHEMA_BLOG_PAGE ), get_permalink( VV_SCHEMA_BLOG_PAGE ) ), end( $crumbs ) );
	}
	/* Pages: leave out unpublished parents (e.g. the draft AI Tools page above the llms.txt hub) so no crumb links to a 404. */
	if ( is_page() ) {
		foreach ( get_post_ancestors( get_queried_object_id() ) as $anc ) {
			if ( 'publish' !== get_post_status( $anc ) ) {
				$url    = get_permalink( $anc );
				$crumbs = array_values( array_filter( $crumbs, function ( $c ) use ( $url, $anc ) { return ! isset( $c[1] ) || ( $c[1] !== $url && $c[1] !== get_page_link( $anc ) ); } ) );
			}
		}
	}
	return $crumbs;
} );

function vv_schema_person_id() {
	return home_url( '/#person' );
}

function vv_schema_person() {
	$bio   = 'Abu Dhabi-based digital marketing manager with ten years across healthcare, e-commerce, FMCG and luxury. Writes about AI in marketing, search, paid media and measurement.';
	$place = array(
		'@type'           => 'PostalAddress',
		'addressLocality' => 'Abu Dhabi',
		'addressCountry'  => 'AE',
	);
	$person = array(
		'@type'       => 'Person',
		'@id'         => vv_schema_person_id(),
		'name'        => 'Vineet Vijay',
		'url'         => home_url( '/' ),
		'jobTitle'    => 'Digital Marketing Manager',
		'worksFor'    => array( '@type' => 'Organization', 'name' => 'Yas Clinic', 'address' => $place ),
		'description' => $bio,
		'address'     => $place,
		'homeLocation' => array(
			'@type'   => 'Place',
			'name'    => 'Abu Dhabi, United Arab Emirates',
			'address' => $place,
		),
		'alumniOf'    => array(
			array( '@type' => 'CollegeOrUniversity', 'name' => 'Indian Institute of Management Calcutta', 'alternateName' => 'IIM Calcutta' ),
			array( '@type' => 'CollegeOrUniversity', 'name' => 'ICFAI Business School, Hyderabad', 'alternateName' => 'ICFAI Hyderabad' ),
			array( '@type' => 'CollegeOrUniversity', 'name' => 'Dayananda Sagar College of Engineering, Bangalore', 'alternateName' => 'DSCE Bangalore' ),
		),
		'knowsAbout'  => array( 'Digital marketing', 'AI in marketing', 'Search engine optimisation', 'AI search visibility', 'Paid media', 'Google Ads', 'Meta Ads', 'Programmatic advertising', 'Google Analytics 4', 'Marketing measurement', 'Healthcare marketing' ),
		'sameAs'      => array( 'https://www.linkedin.com/in/vineetvijay', 'https://www.instagram.com/vineet_vijay/' ),
	);
	$img = wp_get_attachment_image_src( VV_SCHEMA_HEADSHOT_ID, 'full' );
	if ( $img ) {
		$person['image'] = array(
			'@type'      => 'ImageObject',
			'@id'        => home_url( '/#personimage' ),
			'url'        => $img[0],
			'contentUrl' => $img[0],
			'width'      => $img[1],
			'height'     => $img[2],
			'caption'    => 'Vineet Vijay',
		);
	}
	return $person;
}

function vv_schema_is_person( $node ) {
	$type = isset( $node['@type'] ) ? (array) $node['@type'] : array();
	return in_array( 'Person', $type, true );
}

/** Point every reference to an author archive Person at the single site Person. */
function vv_schema_repoint( $value ) {
	if ( ! is_array( $value ) ) {
		return $value;
	}
	if ( isset( $value['@id'] ) && is_string( $value['@id'] ) && 0 === strpos( $value['@id'], home_url( '/author/' ) ) ) {
		return array( '@id' => vv_schema_person_id(), 'name' => 'Vineet Vijay' );
	}
	foreach ( $value as $k => $v ) {
		$value[ $k ] = vv_schema_repoint( $v );
	}
	return $value;
}

add_filter( 'rank_math/json_ld', function ( $data, $jsonld ) {
	if ( ! is_array( $data ) || empty( $data ) ) {
		return $data;
	}

	// One Person for the whole site: drop Rank Math's Person/Organization and author nodes.
	foreach ( $data as $k => $node ) {
		if ( is_array( $node ) && vv_schema_is_person( $node ) ) {
			unset( $data[ $k ] );
		}
	}
	$data = vv_schema_repoint( $data );
	$data = array( 'publisher' => vv_schema_person() ) + $data;

	$website = null;
	$webpage = null;
	foreach ( $data as $k => $node ) {
		$type = isset( $node['@type'] ) ? (array) $node['@type'] : array();
		if ( in_array( 'WebSite', $type, true ) ) {
			$website = $k;
		}
		if ( array_intersect( array( 'WebPage', 'ProfilePage', 'CollectionPage', 'AboutPage' ), $type ) ) {
			$webpage = $k;
		}
	}

	if ( null === $website ) {
		$data['WebSite'] = array(
			'@type'         => 'WebSite',
			'@id'           => home_url( '/#website' ),
			'url'           => home_url(),
			'name'          => 'Vineet Vijay',
			'alternateName' => 'vineetonmarketing.com',
			'publisher'     => array( '@id' => vv_schema_person_id() ),
			'inLanguage'    => get_bloginfo( 'language' ),
		);
	}

	if ( is_singular() ) {
		$post_id = get_queried_object_id();
		$url     = get_permalink( $post_id );
		if ( null === $webpage ) {
			$webpage          = 'WebPage';
			$data['WebPage']  = array(
				'@type'         => 'WebPage',
				'@id'           => $url . '#webpage',
				'url'           => $url,
				'name'          => wp_strip_all_tags( get_the_title( $post_id ) ) . ' - Vineet Vijay',
				'datePublished' => get_post_time( 'c', true, $post_id ),
				'dateModified'  => get_post_modified_time( 'c', true, $post_id ),
				'isPartOf'      => array( '@id' => home_url( '/#website' ) ),
				'inLanguage'    => get_bloginfo( 'language' ),
			);
			if ( isset( $data['BreadcrumbList']['@id'] ) ) {
				$data['WebPage']['breadcrumb'] = array( '@id' => $data['BreadcrumbList']['@id'] );
			}
		}
		if ( in_array( $post_id, VV_SCHEMA_PROFILE_PAGES, true ) ) {
			$data[ $webpage ]['@type']      = 'ProfilePage';
			$data[ $webpage ]['mainEntity'] = array( '@id' => vv_schema_person_id() );
			$data[ $webpage ]['about']      = array( '@id' => vv_schema_person_id() );
		} elseif ( in_array( $post_id, VV_SCHEMA_COLLECTION_PAGES, true ) || get_post_meta( $post_id, 'vv_guides_hub', true ) ) {
			$data[ $webpage ]['@type'] = 'CollectionPage';
			$data[ $webpage ]['about'] = array( '@id' => vv_schema_person_id() );
		}
	}

	// Guides (pages with vv_guide meta): a TechArticle by the site Person, part of the guide's WebPage.
	if ( is_page() && get_post_meta( get_queried_object_id(), 'vv_guide', true ) ) {
		$gid   = get_queried_object_id();
		$gurl  = get_permalink( $gid );
		$title = wp_strip_all_tags( html_entity_decode( get_the_title( $gid ), ENT_QUOTES, 'UTF-8' ) );
		$data['TechArticle'] = array(
			'@type'            => 'TechArticle',
			'@id'              => $gurl . '#article',
			'headline'         => $title,
			'name'             => $title,
			'description'      => wp_strip_all_tags( get_the_excerpt( $gid ) ),
			'url'              => $gurl,
			'datePublished'    => get_post_time( 'c', true, $gid ),
			'dateModified'     => get_post_modified_time( 'c', true, $gid ),
			'proficiencyLevel' => 'Beginner',
			'inLanguage'       => get_bloginfo( 'language' ),
			'isPartOf'         => array( '@id' => $gurl . '#webpage' ),
			'mainEntityOfPage' => array( '@id' => $gurl . '#webpage' ),
		);
		$kw = get_post_meta( $gid, 'rank_math_focus_keyword', true );
		if ( $kw ) { $data['TechArticle']['keywords'] = array_values( array_filter( array_map( 'trim', explode( ',', $kw ) ) ) ); }
		$thumb = get_post_thumbnail_id( $gid );
		if ( $thumb && ( $img = wp_get_attachment_image_src( $thumb, 'full' ) ) ) {
			$data['TechArticle']['image'] = array( '@type' => 'ImageObject', 'url' => $img[0], 'width' => $img[1], 'height' => $img[2] );
		}
	}

	// Essays and guides: author = the site Person; headline without the " - Vineet Vijay" title suffix.
	foreach ( $data as $k => $node ) {
		$type = isset( $node['@type'] ) ? (array) $node['@type'] : array();
		if ( array_intersect( array( 'BlogPosting', 'Article', 'NewsArticle', 'TechArticle' ), $type ) ) {
			$title                    = wp_strip_all_tags( html_entity_decode( get_the_title(), ENT_QUOTES, 'UTF-8' ) );
			$data[ $k ]['headline']   = $title;
			$data[ $k ]['name']       = $title;
			/* Author and publisher as typed Person objects (not bare @id references) so every schema
			   validator shows them in full; the @id still links them to the site Person node. */
			$author                   = array(
				'@type'    => 'Person',
				'@id'      => vv_schema_person_id(),
				'name'     => 'Vineet Vijay',
				'url'      => home_url( '/' ),
				'jobTitle' => 'Digital Marketing Manager',
				'sameAs'   => array( 'https://www.linkedin.com/in/vineetvijay', 'https://www.instagram.com/vineet_vijay/' ),
			);
			$data[ $k ]['author']     = $author;
			$data[ $k ]['publisher']  = array( '@type' => 'Person', '@id' => vv_schema_person_id(), 'name' => 'Vineet Vijay', 'url' => home_url( '/' ) );
		}
	}

	// FAQPage from an essay's visible FAQ section (post meta vv_faq: [[question, answer], ...]).
	if ( is_singular() ) {
		$faq = get_post_meta( get_queried_object_id(), 'vv_faq', true );
		if ( is_array( $faq ) && $faq ) {
			$url             = get_permalink( get_queried_object_id() );
			$data['FAQPage'] = array(
				'@type'      => 'FAQPage',
				'@id'        => $url . '#faq',
				'isPartOf'   => array( '@id' => $url . '#webpage' ),
				'inLanguage' => get_bloginfo( 'language' ),
				'mainEntity' => array_map( function ( $qa ) {
					return array(
						'@type'          => 'Question',
						'name'           => $qa[0],
						'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $qa[1] ),
					);
				}, $faq ),
			);
		}
	}

	// The llms.txt Generator hub is a free tool: describe it as a WebApplication by the site Person.
	if ( is_page( VV_SCHEMA_LLMS_HUB ) ) {
		$url = get_permalink( VV_SCHEMA_LLMS_HUB );
		$data['WebApplication'] = array(
			'@type'               => 'WebApplication',
			'@id'                 => $url . '#app',
			'name'                => 'llms.txt Generator',
			'url'                 => $url,
			'description'         => 'Free industry-specific llms.txt generators that turn a website into a clean, curated llms.txt file for AI assistants.',
			'applicationCategory' => 'BusinessApplication',
			'operatingSystem'     => 'Any (runs in the browser)',
			'browserRequirements' => 'Requires JavaScript',
			'isAccessibleForFree' => true,
			'offers'              => array( '@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD' ),
			'featureList'         => array( 'Real estate', 'Healthcare', 'E-commerce', 'Education', 'Finance and fintech', 'Publishers' ),
			'creator'             => array( '@id' => vv_schema_person_id() ),
			'isPartOf'            => array( '@id' => $url . '#webpage' ),
			'inLanguage'          => get_bloginfo( 'language' ),
		);
	}

	return $data;
}, 99, 2 );
