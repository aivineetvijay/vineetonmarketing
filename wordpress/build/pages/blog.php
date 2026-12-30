<?php
/**
 * Blog (/writing/) and its eight essays — rebuilt from blog.html.
 * Essays are real WordPress posts (with categories, dates, excerpts and a
 * featured image) built with Elementor; the index filter uses native v4 tabs.
 */
$tone = array( 'deep' => 118, 'blue' => 115, 'warm' => 116, 'mono' => 117, 'mint' => 121, 'sand' => 122, 'rose' => 120, 'pearl' => 119 );
$posts = array(
	array( 'slug' => 'viral-hooks-of-2026', 'y' => 'Dec ’26', 'date' => 'December 29, 2026', 'iso' => '2026-12-29 07:00:00', 'cat' => 'Social Media',
		'tags' => array( 'Social Media', 'Strategy' ), 'also_cats' => array( 'Strategy' ),
		't' => '20 social media hooks that blew up in 2026.',
		'dek' => 'The social media hooks that blew up in 2026 are the ones you can finish in your head. Here are 20, with a simple example of each.',
		'min' => 7, 'tone' => 'sand', 'fmt' => 'Guide', 'body_src' => 'viral-hooks-of-2026',
		/* Primary keyword: viral hooks of 2026. Banners (uploaded 29 Dec 2026; sources assets/essays/viral-hooks-of-2026-banner-*.webp): 1561 = 1600x533 desktop, 1562 = 1600x1000 mobile + featured. Promo: default llms.txt generator. */
		'banner' => array( 1561, 1562 ), 'thumb' => 1562,
		'banner_alt' => 'Viral hooks of 2026 illustrated: Vineet Vijay with arms crossed beside the words 20 hooks that blew up in 2026',
		'related' => array( 'target-audience', 'run-social-media-ads', 'snapchat-advertising-uae', 'rank-in-ai-overviews' ),
		/* Marker look (mu-plugins/vv-skin-marker.php), from the design canvas, option A; 'title_mark' is the title word shown highlighted. */
		'skin' => 'marker', 'title_mark' => 'hooks' ),
	array( 'slug' => 'google-business-profile-doctors-uae', 'y' => 'Dec ’26', 'date' => 'December 17, 2026', 'iso' => '2026-12-17 09:00:00', 'cat' => 'SEO',
		'tags' => array( 'SEO' ),
		't' => 'Google Business Profile for UAE doctors, done right.',
		'dek' => 'Most doctors in the UAE should have their own Google Business Profile at the facility where they’re licensed. Here’s how to set it up and stay within Google’s and the regulators’ rules.',
		'min' => 5, 'tone' => 'rose', 'fmt' => 'Guide', 'body_src' => 'google-business-profile-doctors-uae',
		/* Banners (uploaded 21 Dec 2026 by another session; sources assets/essays/google-business-profile-doctors-uae-banner-*.webp): 1549 = 1600x533 desktop, 1550 = 1600x1000 mobile + featured. Promo: default llms.txt generator (no doctor presence checker page yet). */
		'banner' => array( 1549, 1550 ), 'thumb' => 1550,
		'banner_alt' => 'Google Business Profile for doctors in the UAE illustrated: Vineet Vijay at a laptop beside the words Grow Your Practice with Google Business Profile, get found online, build patient trust and attract more patients',
		'related' => array( 'sameas-schema', 'schema-markup-ai-visibility', 'rank-in-ai-overviews', 'schema-markup-for-real-estate' ) ),
	array( 'slug' => 'zero-click-search', 'y' => 'Dec ’26', 'date' => 'December 10, 2026', 'iso' => '2026-12-10 03:00:00', 'cat' => 'SEO',
		'tags' => array( 'SEO' ),
		't' => 'Zero-click search: not every search deserves a click.',
		'dek' => 'Zero-click search is when Google answers a query without sending a visit. You can’t win every click back, so sort your queries into Answer, Shortlist and Book, and fight for the clicks that pay.',
		'min' => 8, 'tone' => 'blue', 'fmt' => 'Guide', 'body_src' => 'zero-click-search',
		/* Banners (uploaded 10 Dec 2026; sources assets/essays/zero-click-search-banner-*.webp): 1534 = 1600x533 desktop, 1535 = 1600x1000 mobile + featured (artwork extended upward to 16:10 so the mobile crop keeps the title). */
		'banner' => array( 1534, 1535 ), 'thumb' => 1535,
		'banner_alt' => 'Zero-click search illustrated: Vineet Vijay beside the words Zero-Click Search, get discovered even when users don’t click',
		'related' => array( 'rank-in-ai-overviews', 'ai-visibility-score', 'on-page-seo-ai-search', 'digital-marketing-for-doctors' ),
		'promo' => array( 'url' => '/ai-tools/llms-txt-generator/healthcare/', 'title' => 'llms.txt for Healthcare', 'text' => 'Help AI engines describe your hospital or clinic correctly, in two minutes.', 'cta' => 'Try the generator →' ) ),
	array( 'slug' => 'target-audience', 'y' => 'Dec ’26', 'date' => 'December 7, 2026', 'iso' => '2026-12-07 06:00:00', 'cat' => 'Strategy',
		'tags' => array( 'Strategy' ),
		't' => 'Stop defining your target audience by age and gender.',
		'dek' => 'A target audience isn’t an age band. It’s a decision: who makes it, what triggers it, what they ask and where they ask it. Here’s how that played out for plastic surgery and diabetes care.',
		'min' => 8, 'tone' => 'warm', 'fmt' => 'Framework', 'body_src' => 'target-audience',
		/* Banners (uploaded 8 Dec 2026; sources assets/essays/target-audience-banner-*.webp): 1208 = 1600x534 desktop, 1209 = 1586x992 mobile + featured. */
		'banner' => array( 1208, 1209 ), 'thumb' => 1209,
		'banner_alt' => 'Target audience illustrated: Vineet Vijay beside the words Target Audience, reach the right people with the right message, with icons for audience groups, targeting and results',
		'related' => array( 'digital-marketing-for-doctors', 'run-social-media-ads', 'customer-match-ip-timestamp', 'snapchat-advertising-uae' ),
		'promo' => array( 'url' => '/ai-tools/utm-builder/healthcare/', 'title' => 'Healthcare UTM Builder', 'text' => 'Tag every channel by service line, so you can see which audience actually booked.', 'cta' => 'Build a link →' ) ),
	array( 'slug' => 'run-social-media-ads', 'y' => 'Nov ’26', 'date' => 'November 25, 2026', 'iso' => '2026-11-25 05:00:00', 'cat' => 'Paid Media',
		'tags' => array( 'Paid Media' ),
		't' => 'How to run paid social ads: the seven decisions that actually matter.',
		'dek' => 'To run social media ads that work, set the business goal first, track the real result, keep the structure simple and give Meta or TikTok a week to learn.',
		'min' => 11, 'tone' => 'mint', 'fmt' => 'Playbook', 'body_src' => 'run-social-media-ads',
		/* Banners (made by wordpress/assets/essays/upload-image.php logic): 1198 = 1600x533 desktop, 1199 = 1585x992 mobile + featured. */
		'banner' => array( 1198, 1199 ), 'thumb' => 1199,
		'banner_alt' => 'How to run social media ads illustrated: a marketer at a laptop beside a Meta and TikTok paid social ads plan that runs from the goal and tracking to the objective, creative, learning phase and customers, with Meta Pixel / CAPI and TikTok Events as the conversion signal and three to five ad creative variations',
		'related' => array( 'snapchat-advertising-uae', 'customer-match-ip-timestamp', 'digital-marketing-for-doctors', 'ai-visibility-score' ),
		'promo' => array( 'url' => '/ai-tools/utm-builder/', 'title' => 'UTM Builder', 'text' => 'Tag every paid social link in seconds, so your CRM knows which ad sent each lead.', 'cta' => 'Build a link →' ) ),
	array( 'slug' => 'on-page-seo-ai-search', 'y' => 'Nov ’26', 'date' => 'November 23, 2026', 'iso' => '2026-11-23 09:00:00', 'cat' => 'SEO',
		'tags' => array( 'SEO' ),
		't' => 'On-page SEO for AI search: what to keep, what to skip.',
		'dek' => 'Most on-page SEO for AI search is ordinary on-page SEO with a new name. Here are 12 popular AI tactics scored against Google’s guide: keep, skip or depends.',
		'min' => 8, 'tone' => 'blue', 'fmt' => 'Guide', 'body_src' => 'on-page-seo-ai-search',
		/* Banners (made by wordpress/assets/essays/upload-image.php): 1127 = 1600x534 desktop, 1128 = 1585x992 mobile + featured. */
		'banner' => array( 1127, 1128 ), 'thumb' => 1128,
		'banner_alt' => 'On-page SEO for AI search illustrated: a marketer at a laptop beside a checklist for Google, ChatGPT and Perplexity that keeps direct answers, a clear H1, named sources and a visible author, and skips content chunking, special AI schema, AI-only rewrites and llms.txt for Google',
		'related' => array( 'on-page-seo', 'rank-in-ai-overviews', 'schema-markup-ai-visibility', 'ai-visibility-score' ) ),
	array( 'slug' => 'businesses-in-chatgpt', 'y' => 'Nov ’26', 'date' => 'November 11, 2026', 'iso' => '2026-11-11 09:00:00', 'cat' => 'AI in Marketing',
		'tags' => array( 'AI in Marketing' ),
		't' => 'ChatGPT business profiles: what they mean for marketers.',
		'dek' => 'A ChatGPT business profile lets you claim your listing, correct your details and see how often ChatGPT mentions you. It won’t make you rank, but it puts you in control of your facts.',
		'min' => 6, 'tone' => 'blue', 'fmt' => 'News', 'body_src' => 'businesses-in-chatgpt',
		/* Banners (made by wordpress/assets/essays/upload-image.php): 1056 = 1600x534 desktop, 1057 = 1586x992 mobile + featured. */
		'banner' => array( 1056, 1057 ), 'thumb' => 1057,
		'banner_alt' => 'ChatGPT business profile illustrated: a marketer at a laptop with a business profile, reviews and ratings, website content and structured data feeding a ChatGPT answer that recommends a business for digital marketing services in Dubai',
		'related' => array( 'rank-in-ai-overviews', 'schema-markup-ai-visibility', 'sameas-schema', 'schema-markup-for-real-estate' ) ),
	array( 'slug' => 'on-page-seo', 'y' => 'Nov ’26', 'date' => 'November 10, 2026', 'iso' => '2026-11-10 05:00:00', 'cat' => 'SEO',
		'tags' => array( 'SEO' ),
		't' => 'On-page SEO: what it is, the key elements and how to do it.',
		'dek' => 'On-page SEO is the work you do on the page itself so search engines understand it, people choose it and AI tools can quote it. The key elements, best practices and a step-by-step process.',
		'min' => 15, 'tone' => 'blue', 'fmt' => 'Guide', 'body_src' => 'on-page-seo',
		/* Banners (made by wordpress/assets/essays/upload-image.php): 977 = 1600x534 desktop, 978 = 1586x992 mobile + featured. */
		'banner' => array( 977, 978 ), 'thumb' => 978,
		'banner_alt' => 'On-page SEO illustrated: a marketer at a laptop working through an on-page SEO checklist of title tag, meta description, headings and internal links, leading to optimised content, better relevance, higher rankings and more traffic',
		'related' => array( 'what-is-seo', 'rank-in-ai-overviews', 'schema-markup-ai-visibility', 'ai-visibility-score' ) ),
	array( 'slug' => 'what-is-seo', 'y' => 'Nov ’26', 'date' => 'November 2, 2026', 'iso' => '2026-11-02 09:00:00', 'cat' => 'SEO',
		'tags' => array( 'SEO' ),
		't' => 'What is SEO? A simple guide for everyone.',
		'dek' => 'SEO is the work of helping search engines find and understand your website, and helping people choose it, so you appear in search results without paying for each click.',
		'min' => 9, 'tone' => 'blue', 'fmt' => 'Guide', 'body_src' => 'what-is-seo',
		/* Banners (made by wordpress/assets/essays/upload-image.php): 915 = 1600x534 desktop, 916 = 1585x992 mobile + featured (new file names, -v2, so the CDN cannot serve the old placeholder banners). */
		'banner' => array( 915, 916 ), 'thumb' => 916,
		'banner_alt' => 'What is SEO illustrated: a marketer at a laptop searching what is SEO, with SEO under a magnifying glass leading to getting found on Google, attracting the right audience and growing your business',
		/* Sidebar "More essays", in this order (default: the four most recent other essays). */
		'related' => array( 'rank-in-ai-overviews', 'schema-markup-ai-visibility', 'ai-visibility-score', 'digital-marketing-for-doctors' ) ),
	array( 'slug' => 'ai-visibility-score', 'y' => 'Oct ’26', 'date' => 'October 26, 2026', 'iso' => '2026-10-26 09:00:00', 'cat' => 'Measurement',
		'tags' => array( 'Measurement' ),
		't' => 'What is an AI visibility score? And what’s actually worth measuring.',
		'dek' => 'An AI visibility score estimates how often AI tools mention your brand across a sample of prompts. It’s useful, but only once you know what your tool actually measured.',
		'min' => 10, 'tone' => 'sand', 'fmt' => 'Guide', 'body_src' => 'ai-visibility-score',
		'banner' => array( 851, 852 ), 'thumb' => 852,
		'related' => array( 'rank-in-ai-overviews', 'businesses-in-chatgpt', 'on-page-seo-ai-search', 'schema-markup-ai-visibility' ),
		'banner_alt' => 'AI visibility score illustrated: a marketer at a laptop with Google, ChatGPT, Perplexity and Claude feeding a dashboard that shows an AI visibility score of 78 out of 100, mentions, citations, sentiment, share of voice and a rising visibility trend, linked to AI Overviews, AI-generated answers and cited sources',
		/* Tool screenshots, site domain blurred (wordpress/assets/essays): marker => attachment id, caption, alt. */
		'figures' => array(
			'ai-visibility-score-arobis-checker.webp' => array( 839, 'Arobis free checker: 82/100, scored from site signals rather than live AI answers.', 'Arobis AI visibility checker showing an overall score of 82 and readiness scores for ChatGPT, Gemini, Claude and Perplexity' ),
			'ai-visibility-score-omnibound-audit.webp' => array( 840, 'Omnibound AI free audit: 26/100 visibility from 23 prompts across 4 engines.', 'Omnibound AI audit showing an AEO readiness score of 72, an AI visibility score of 26, a mention rate of 39 and a recommendation rate of 17' ),
			'ai-visibility-score-ahrefs-ai-responses.webp' => array( 841, 'Ahrefs Site Explorer: 25.9K AI responses, most of them from Google’s AI Overviews.', 'Ahrefs Site Explorer AI responses panel showing 25.9K responses across platforms, led by AI Overviews and AI Mode' ),
		) ),
	array( 'slug' => 'snapchat-advertising-uae', 'y' => 'Oct ’26', 'date' => 'October 26, 2026', 'iso' => '2026-10-26 07:00:00', 'cat' => 'Paid Media',
		'tags' => array( 'Paid Media' ),
		't' => 'Snapchat advertising in the UAE works for some brands. Here’s how to tell if it’s yours.',
		'dek' => 'Snapchat pays off for UAE brands that use what only it offers: chat inbox ads, takeover days and in-app lead forms. Here’s the public evidence and a five-point fit test.',
		'min' => 11, 'tone' => 'mint', 'fmt' => 'Playbook', 'body_src' => 'snapchat-advertising-uae',
		'banner' => array( 817, 818 ), 'thumb' => 818,
		'related' => array( 'run-social-media-ads', 'target-audience', 'customer-match-ip-timestamp', 'schema-markup-for-real-estate' ),
		'promo' => array( 'url' => '/ai-tools/utm-builder/', 'title' => 'UTM Builder', 'text' => 'Tag every Snapchat link, so your CRM knows which Snap sent each lead.', 'cta' => 'Build a link →' ),
		'banner_alt' => 'Snapchat advertising in the UAE illustrated: a woman in Dubai using Snapchat on her phone beside a Snapchat Ads dashboard for awareness, consideration and conversions, with cards for UAE audience targeting, reach, website visits and bookings, and promoting services, events and offers' ),
	array( 'slug' => 'digital-marketing-for-doctors', 'y' => 'Oct ’26', 'date' => 'October 13, 2026', 'iso' => '2026-10-13 07:00:00', 'cat' => 'Strategy',
		'tags' => array( 'Strategy', 'Paid Media' ),
		't' => 'Digital marketing for doctors: how I built the plan from zero.',
		'dek' => 'Digital marketing for surgeons and doctors should start at the booked appointment and work backwards. Here’s how I built the five-step Appointment Path, and the plastic surgeon story behind it.',
		'min' => 11, 'tone' => 'warm', 'fmt' => 'Playbook', 'body_src' => 'digital-marketing-for-doctors',
		/* Banners replaced 30 Dec 2026 (sources assets/essays/digital-marketing-for-doctors-banner-*-v2.webp): 1713 = 1600x533 desktop, 1714 = 1600x1000 mobile + featured. Previous: 760/761. */
		'banner' => array( 1713, 1714 ), 'thumb' => 1714,
		'related' => array( 'target-audience', 'customer-match-ip-timestamp', 'run-social-media-ads', 'sameas-schema' ),
		'promo' => array( 'url' => '/ai-tools/utm-builder/healthcare/', 'title' => 'Healthcare UTM Builder', 'text' => 'Tag every campaign by service line, so you can see which channel filled the diary.', 'cta' => 'Build a link →' ),
		'banner_alt' => 'Digital marketing for surgeons and doctors illustrated: Vineet Vijay with arms crossed beside the words Turn searches into appointments' ),
	array( 'slug' => 'sameas-schema', 'y' => 'Oct ’26', 'date' => 'October 9, 2026', 'iso' => '2026-10-09 07:00:00', 'cat' => 'AI in Marketing',
		'tags' => array( 'AI in Marketing', 'SEO' ),
		't' => 'What is sameAs schema? A plain-English guide for marketers.',
		'dek' => 'sameAs tells Google and AI tools which profiles are yours. What it is, who needs it, when to use it and how to add it without writing code.',
		'min' => 8, 'tone' => 'deep', 'fmt' => 'Guide', 'body_src' => 'sameas-schema',
		'banner' => array( 730, 731 ), 'thumb' => 731,
		'related' => array( 'schema-markup-ai-visibility', 'businesses-in-chatgpt', 'schema-markup-for-real-estate', 'rank-in-ai-overviews' ),
		'banner_alt' => 'sameAs schema illustrated: Organization JSON-LD listing a brand’s official Wikipedia, LinkedIn, YouTube and Instagram profiles, which Google connects to the brand’s search result' ),
	array( 'slug' => 'rank-in-ai-overviews', 'y' => 'Oct ’26', 'date' => 'October 8, 2026', 'iso' => '2026-10-08 06:00:00', 'cat' => 'AI in Marketing',
		'tags' => array( 'AI in Marketing', 'SEO' ),
		't' => 'How to rank in AI Overviews: what I learned getting cited.',
		'dek' => 'AI Overviews quote passages, not pages. Six citations from a DA 17 hospital site show what gets lifted, and the LIFT test turns it into a checklist.',
		'min' => 9, 'tone' => 'blue', 'fmt' => 'Framework', 'body_src' => 'rank-in-ai-overviews',
		/* Banners (made by wordpress/assets/essays/upload-image.php): 607 = 1600x534 desktop, 608 = 1586x992 mobile + featured. */
		'banner' => array( 607, 608 ), 'thumb' => 608,
		'related' => array( 'on-page-seo-ai-search', 'ai-visibility-score', 'schema-markup-ai-visibility', 'businesses-in-chatgpt' ),
		'banner_alt' => 'How to rank in AI Overviews: high-quality content, schema markup, internal and external links and technical SEO feeding a Google AI Overview, leading to more visibility, higher clicks, trusted authority and better engagement',
		/* Screenshot 587 = 1600x859 (made by wordpress/assets/essays/upload-image.php from reem-hospital-ai-overview-citations-source.webp). */
		'figures' => array(
			'reem-hospital-ai-overview-citations' => array( 587, 'AI Overviews citing Reem Hospital pages, 2024 to 2025. Cited sources are outlined in red.' ),
		) ),
	array( 'slug' => 'customer-match-ip-timestamp', 'y' => 'Oct ’26', 'date' => 'October 1, 2026', 'iso' => '2026-10-01 08:00:00', 'cat' => 'Paid Media',
		'tags' => array( 'Thought Leadership', 'Paid Media', 'Custom Data' ),
		't' => 'Customer Match IP address matching: Google Ads just learned to read your server logs.',
		'dek' => 'Google Ads can now match Customer Match lists on IP address and timestamp. It is a bigger change than the announcement suggests, and consent has to come first.',
		'min' => 2, 'tone' => 'mono', 'fmt' => 'News reaction', 'body_src' => 'customer-match-ip-timestamp',
		/* Banners (made by wordpress/assets/essays/upload-image.php): 581 = 1600x534 desktop, 582 = 1586x992 mobile + featured. */
		'banner' => array( 581, 582 ), 'thumb' => 582,
		'related' => array( 'run-social-media-ads', 'target-audience', 'digital-marketing-for-doctors', 'snapchat-advertising-uae' ),
		'promo' => array( 'url' => '/ai-tools/utm-builder/', 'title' => 'UTM Builder', 'text' => 'Tag every ad link, so your CRM can match each lead to the campaign that sent it.', 'cta' => 'Build a link →' ),
		'banner_alt' => 'Customer Match IP address matching illustrated: IP address, timestamp, customer data and hashed email signals connected to one person and combined into a matched Google Ads audience' ),
	array( 'slug' => 'schema-markup-for-real-estate', 'y' => 'Sep ’26', 'date' => 'September 30, 2026', 'iso' => '2026-09-30 10:00:00', 'cat' => 'AI in Marketing', 'tags' => array( 'AI in Marketing', 'SEO' ),
		't' => 'Schema markup for real estate: seven schemas every property site needs.',
		'dek' => 'Buyers increasingly meet your project in an AI answer first. Here are the seven schemas that make sure those facts come from your own website, and the brief to get them built.',
		'min' => 12, 'tone' => 'warm', 'fmt' => 'Guide', 'body_src' => 'schema-markup-for-real-estate',
		/* Banners (made by wordpress/assets/essays/upload-image.php): 540 = 1600x534 desktop, 541 = 1586x992 mobile + featured. */
		'banner' => array( 540, 541 ), 'thumb' => 541,
		'related' => array( 'sameas-schema', 'schema-markup-ai-visibility', 'snapchat-advertising-uae', 'rank-in-ai-overviews' ),
		'promo' => array( 'url' => '/ai-tools/llms-txt-generator/real-estate/', 'title' => 'llms.txt for Real Estate', 'text' => 'Give AI assistants your communities, projects and starting prices from your own site.', 'cta' => 'Build yours →' ),
		'banner_alt' => 'Schema markup for real estate illustrated: a modern villa listing mapped to Schema.org Residence JSON-LD (address, geo, numberOfRooms, amenityFeature) and shown as a rich property result in search',
		/* Screenshots (made by wordpress/assets/essays/upload-real-estate-shots.php): marker file => attachment id, caption. */
		'figures' => array(
			'emaar-the-oasis-community-page-breadcrumb.jpg' => array( 477, 'The Oasis by Emaar community page. The breadcrumb is visible to buyers but not marked up for machines. Screenshot taken 30 September 2026.' ),
		) ),
	array( 'slug' => 'schema-markup-ai-visibility', 'old_slug' => 'schema-is-the-new-resume', 'y' => 'Sep ’26', 'date' => 'September 30, 2026', 'iso' => '2026-09-30 07:00:00', 'cat' => 'AI in Marketing', 'tags' => array( 'AI in Marketing', 'SEO' ),
		't' => 'Schema markup is your website’s resume.',
		'dek' => 'Schema will not get you cited by ChatGPT or Google’s AI on its own. What it does is make sure the machines screening you read the right name, credentials and references.',
		'min' => 12, 'tone' => 'deep', 'fmt' => 'Framework',
		/* Banner art direction (attachment IDs made by wordpress/assets/essays/make-schema-banner.php):
		   452 = 1500x500 desktop, 453 = 1024x640 mobile, also the featured image (blog card + social). */
		'banner' => array( 452, 453 ), 'thumb' => 453,
		'related' => array( 'sameas-schema', 'schema-markup-for-real-estate', 'on-page-seo', 'ai-visibility-score' ),
		'banner_alt' => 'Schema markup illustrated: a resume mapped line by line to Schema.org Person JSON-LD (sameAs, alumniOf, worksFor, jobTitle, knowsAbout) and linked into a knowledge graph of entities',
		/* Long-form body lives in wordpress/content/essays/<slug>.json (made by html_to_blocks.py from the essay HTML). */
		'body_src' => 'schema-markup-ai-visibility' ),
	array( 'slug' => 'mmm-you-can-run-on-monday', 'draft' => true, 'y' => 'May ’26', 'date' => 'May 6, 2026', 'iso' => '2026-05-06 09:00:00', 'cat' => 'Measurement',
		't' => 'The MMM you can actually run on Monday.',
		'dek' => 'A practical recipe for a marketing mix model that does not require a data team.',
		'min' => 7, 'tone' => 'blue', 'body' => array(
			array( 'p', 'Marketing mix models used to be an enterprise project. Eighteen-month engagement, six-figure budget, three consultants in a room. The output was usually a slide nobody trusted.' ),
			array( 'p', 'That world is over. With modern tooling, a small in-house team can stand up a working MMM in three to four weeks. Here is the exact sequence I have used twice in the last year.' ),
			array( 'h3', 'Week one — clean the inputs' ),
			array( 'p', 'Every model is downstream of its data. Most MMMs fail not at the modelling step but at the data step. Spend the first week getting paid media, organic, email, and offline spend into a single weekly cadence with a consistent currency and a stable definition of revenue.' ),
			array( 'quote', 'A good MMM is mostly bookkeeping with a regression on top.', '— Engagement notes, 2025' ),
			array( 'h3', 'Week two — the model' ),
			array( 'p', 'I use Robyn or Meridian, depending on the team’s appetite for Python versus a hosted UI. Both will give you a working model with reasonable adstocks and saturation curves out of the box. The point of week two is not to optimise the model; it is to <strong>see</strong> the model.' ),
			array( 'h3', 'Week three — calibrate' ),
			array( 'p', 'Every model has prior beliefs about what is roughly true. Use a small geo-holdout test to calibrate the most contested channel — usually display or programmatic — and feed the result back as a prior. This is the step that separates an MMM from a horoscope.' ),
			array( 'p', 'Week four is presentation: a one-page executive view, a two-page channel view, a reproducible notebook. Then keep running it monthly. The model will get smarter the longer you live with it.' ),
		) ),
	array( 'slug' => 'ai-search-readiness', 'draft' => true, 'y' => 'Apr ’26', 'date' => 'April 22, 2026', 'iso' => '2026-04-22 09:00:00', 'cat' => 'SEO',
		't' => 'AI search readiness, in plain language.',
		'dek' => 'What "AI overviews" mean for content strategy — and the three changes most brands are still avoiding.',
		'min' => 8, 'tone' => 'warm', 'body' => array(
			array( 'p', 'Every CMO I speak to has heard about AI search. Most can’t tell me what their team is actually doing about it. In the gap between understanding and action lives the next two years of organic performance.' ),
			array( 'p', 'Here is the plainest version I can give of what is happening, what to do, and what to ignore.' ),
			array( 'h3', 'What is actually changing' ),
			array( 'p', 'Classic SERPs are not going away. They will continue to serve navigational queries (brand searches, specific product pages) for a long time. What is being eaten is the <em>informational</em> long tail — the questions people ask the engine and then click a result to read. That is now answered in-place.' ),
			array( 'h3', 'The three changes' ),
			array( 'ul', array( '<strong>Schema as a first-class citizen.</strong> Not an afterthought added by the SEO team. Engineered, audited, kept current.', '<strong>Author and source authority.</strong> Real bylines, real credentials, real citation discipline. The thin-content era is over for serious categories.', '<strong>Editorial point of view.</strong> Models reward brands that take a position. They penalise hedging the way readers always have.' ) ),
			array( 'p', 'None of these are technically difficult. All of them require an editorial culture most marketing teams have never built.' ),
		) ),
	array( 'slug' => 'stop-optimising-the-wrong-thing', 'draft' => true, 'y' => 'Apr ’26', 'date' => 'April 9, 2026', 'iso' => '2026-04-09 09:00:00', 'cat' => 'Paid Media',
		't' => 'Stop optimising the wrong thing.',
		'dek' => 'A short essay on the difference between click-through rate and incremental revenue, and why most teams still chase the first.',
		'min' => 5, 'tone' => 'mono', 'body' => array(
			array( 'p', 'There is a quiet little secret in paid media: click-through rate is mostly a proxy for whether your creative is misleading.' ),
			array( 'p', 'High CTR can mean the ad is great. It can also mean the ad is making a promise the landing page cannot keep. The way to tell which is which is to measure <strong>incremental</strong> revenue against a holdout — and most teams do not.' ),
			array( 'h3', 'Why this persists' ),
			array( 'p', 'CTR is daily. Incrementality is quarterly. Daily metrics get optimised because daily metrics are what humans see. The only fix is to put incrementality on the same dashboard, even if the number lags. It changes what the team chases.' ),
		) ),
	array( 'slug' => 'quarterly-cadence', 'draft' => true, 'y' => 'Mar ’26', 'date' => 'March 28, 2026', 'iso' => '2026-03-28 09:00:00', 'cat' => 'Strategy',
		't' => 'The quarterly cadence that fixed our forecast.',
		'dek' => 'An operating system for marketing leaders who keep getting blindsided by the board pack.',
		'min' => 6, 'tone' => 'mint', 'body' => array(
			array( 'p', 'Most marketing forecasts miss not because the model is wrong, but because the cadence is wrong. The team replans monthly, the board reads quarterly, and the gap between them is where the surprises live.' ),
			array( 'p', 'A six-week rolling plan with a quarterly anchor has solved this for me twice. Here is the structure.' ),
		) ),
	array( 'slug' => 'holdouts-not-optional', 'draft' => true, 'y' => 'Mar ’26', 'date' => 'March 14, 2026', 'iso' => '2026-03-14 09:00:00', 'cat' => 'Measurement',
		't' => 'Holdouts are not optional.',
		'dek' => 'A defence of the geo-holdout test, written for the marketing leader being told it is too expensive to run.',
		'min' => 7, 'tone' => 'sand', 'body' => array(
			array( 'p', 'Every quarter, a CMO somewhere is told that holdout testing is too expensive. The argument is always the same: switching off a channel for a few weeks in a few markets costs revenue. The argument is correct.' ),
			array( 'p', 'It is also irrelevant. Without holdouts, every penny you spend is justified by attribution models that nobody fully believes.' ),
		) ),
	array( 'slug' => 'three-creative-workflows', 'draft' => true, 'y' => 'Feb ’26', 'date' => 'February 26, 2026', 'iso' => '2026-02-26 09:00:00', 'cat' => 'AI in Marketing',
		't' => 'Three creative workflows that actually shipped.',
		'dek' => 'A look inside how three brands integrated generative tools without losing the brand voice.',
		'min' => 10, 'tone' => 'rose', 'body' => array(
			array( 'p', 'Generative tools are everywhere in marketing slide decks and almost nowhere in marketing production. The brands that have actually shipped have one thing in common: a clear visual language before the tools arrived.' ),
		) ),
	array( 'slug' => 'technical-debt-nobody-audits', 'draft' => true, 'y' => 'Feb ’26', 'date' => 'February 11, 2026', 'iso' => '2026-02-11 09:00:00', 'cat' => 'SEO',
		't' => 'The technical debt nobody is auditing.',
		'dek' => 'Rendering, indexation, and the parts of SEO that quietly compound against you.',
		'min' => 8, 'tone' => 'pearl', 'body' => array(
			array( 'p', 'Brands love a content audit. They will spend a quarter on it. Almost nobody runs a rendering audit, which is where most of the actual SEO debt lives.' ),
		) ),
);
$categories = array( 'AI in Marketing', 'SEO', 'Paid Media', 'Social Media', 'Strategy', 'Measurement' );
$cat_ids = array();
foreach ( $categories as $c ) {
	$term = term_exists( $c, 'category' );
	if ( ! $term ) { $term = wp_insert_term( $c, 'category' ); }
	$cat_ids[ $c ] = (int) ( is_array( $term ) ? $term['term_id'] : $term );
}

/* A post's categories: its primary 'cat' plus any 'also_cats' (it is listed under those tabs too; cards show 'cat'). */
$in_cat = function ( $p, $c ) { return $p['cat'] === $c || in_array( $c, $p['also_cats'] ?? array(), true ); };
$post_cats = function ( $p ) use ( $cat_ids ) { return array_values( array_unique( array_map( function ( $c ) use ( $cat_ids ) { return $cat_ids[ $c ]; }, array_merge( array( $p['cat'] ), $p['also_cats'] ?? array() ) ) ) ); };

/* Essays whose body comes from a JSON block file: the runner passes them in $vv_essay_bodies. */
foreach ( $posts as $k => $p ) {
	if ( isset( $p['body_src'] ) ) {
		if ( ! empty( $vv_only ) && ! in_array( $p['slug'], $vv_only, true ) ) { continue; } // not rebuilt in this run
		if ( empty( $vv_essay_bodies[ $p['body_src'] ] ) ) { return array( 'error' => 'Missing essay body: ' . $p['body_src'] ); }
		$posts[ $k ]['body'] = $vv_essay_bodies[ $p['body_src'] ];
	}
}

/* Unpublished essays ('draft' => true) are switched to draft (their content is kept) and left out of the
   blog index, the sidebars and the rebuild. Inline links to them are unwrapped to plain text below. */
$unpublished = array();
foreach ( $posts as $k => $p ) {
	if ( empty( $p['draft'] ) ) { continue; }
	$unpublished[] = $p['slug'];
	$old = get_posts( array( 'post_type' => 'post', 'name' => $p['slug'], 'post_status' => 'any', 'numberposts' => 1 ) );
	if ( $old && 'publish' === $old[0]->post_status ) { wp_update_post( array( 'ID' => $old[0]->ID, 'post_status' => 'draft' ) ); }
	unset( $posts[ $k ] );
}
$posts = array_values( $posts );

/* Create (or reuse) the posts first so every card can link to them. */
foreach ( $posts as $k => $p ) {
	/* A renamed essay keeps its post (and WordPress redirects the old slug). */
	if ( ! empty( $p['old_slug'] ) && ! get_page_by_path( $p['slug'], OBJECT, 'post' ) ) {
		$old = get_page_by_path( $p['old_slug'], OBJECT, 'post' );
		if ( $old ) { wp_update_post( array( 'ID' => $old->ID, 'post_name' => $p['slug'] ) ); }
	}
	$pid = vv_new( wp_strip_all_tags( $p['t'] ), $p['slug'], 0, 'post', array(
		'post_date' => $p['iso'], 'post_date_gmt' => get_gmt_from_date( $p['iso'] ), 'edit_date' => true,
		'post_excerpt' => $p['dek'], 'post_category' => $post_cats( $p ),
	) );
	/* Keep title, excerpt and date in step with this file (only touched when they differ). */
	$cur = get_post( $pid );
	$want = array( 'post_title' => wp_strip_all_tags( $p['t'] ), 'post_excerpt' => $p['dek'], 'post_date' => $p['iso'] );
	if ( $cur->post_title !== $want['post_title'] || $cur->post_excerpt !== $want['post_excerpt'] || $cur->post_date !== $want['post_date'] ) {
		wp_update_post( array_merge( array( 'ID' => $pid, 'post_date_gmt' => get_gmt_from_date( $p['iso'] ), 'edit_date' => true ), $want ) );
	}
	/* Category and tags follow this file on every run (vv_new only sets them when the post is created). */
	$want_cats = $post_cats( $p ); $have_cats = wp_get_post_categories( $pid ); sort( $want_cats ); sort( $have_cats );
	if ( $have_cats !== $want_cats ) { wp_set_post_categories( $pid, $want_cats ); }
	/* Optional page look: 'skin' sets the vv_skin meta that a mu-plugin styles (e.g. 'marker'). */
	if ( ! empty( $p['skin'] ) ) { update_post_meta( $pid, 'vv_skin', $p['skin'] ); } else { delete_post_meta( $pid, 'vv_skin' ); }
	if ( ! empty( $p['also_cats'] ) ) { update_post_meta( $pid, 'rank_math_primary_category', $cat_ids[ $p['cat'] ] ); } // 'cat' is the primary category (breadcrumbs, card label)
	if ( isset( $p['tags'] ) ) { wp_set_post_tags( $pid, $p['tags'], false ); }
	set_post_thumbnail( $pid, $p['thumb'] ?? $tone[ $p['tone'] ] );
	$posts[ $k ]['id'] = $pid;
	$posts[ $k ]['url'] = vv_url( '/' . $p['slug'] . '/' );
}

$e = function ( $s ) { return htmlspecialchars( $s, ENT_NOQUOTES ); };
$feed_card = function ( $l, $p ) use ( $tone, $e ) {
	return vv_link( $l, array( 'feed-card' ), $p['url'], array(
		vv_img( "$l Banner", $p['thumb'] ?? $tone[ $p['tone'] ], '', array( 'feed-img' ) ),
		vv_f( "$l Body", array( 'feed-body' ), array(
			vv_f( "$l Meta", array( 'feed-meta' ), array(
				vv_p( "$l Category", $e( $p['cat'] ), array( 'feed-meta-text', 'text-accent' ), 'span' ),
				vv_p( "$l Dot 1", '•', array( 'feed-meta-text' ), 'span' ),
				vv_p( "$l Month", $p['y'], array( 'feed-meta-text' ), 'span' ),
				vv_p( "$l Dot 2", '•', array( 'feed-meta-text' ), 'span' ),
				vv_p( "$l Minutes", $p['min'] . ' min', array( 'feed-meta-text' ), 'span' ),
			) ),
			vv_h( "$l Title", $e( $p['t'] ), array( 'feed-title' ), 'h2' ), // h2: the page goes h1 -> card titles, no level skipped
			vv_p( "$l Dek", $e( $p['dek'] ), array( 'feed-dek' ) ),
		) ),
	) );
};

/* ---------- Blog index ---------- */
$blog_id = vv_new( 'Writing', 'writing' ); // URL /writing/ (was /blog/, 301-redirected by mu-plugins/vv-redirects.php)
$panels = array();
$live_cats = array_values( array_filter( $categories, function ( $c ) use ( $posts, $in_cat ) { foreach ( $posts as $p ) { if ( $in_cat( $p, $c ) ) { return true; } } return false; } ) );
foreach ( array_merge( array( 'All' ), $live_cats ) as $cat ) {
	$cards = array();
	foreach ( $posts as $p ) {
		if ( 'All' === $cat || $in_cat( $p, $cat ) ) { $cards[] = $feed_card( "$cat · " . $p['slug'], $p ); }
	}
	$panels[ $e( $cat ) ] = array( 'name' => 'All' === $cat ? 'All essays' : $e( $cat ), 'cards' => $cards );
}
$out = array();
$out['blog'] = array( 'id' => $blog_id, 'result' => vv_build( $blog_id, array(
	vv_hero( 'Blog',
		array( vv_meta_block( 'Blog', 'Field notes', 'Working theory, written down' ), vv_meta_block( 'Blog', 'Cadence', '~ one essay a fortnight' ), vv_meta_block( 'Blog', 'Topics', 'AI, SEO, paid, measurement, strategy' ) ),
		'Working<br>theory,', 'written down.', false,
		'Short essays on AI in marketing, search, paid media, and the operating systems behind growing teams.'
	),
	vv_f( 'Essays', array( 'section-sm', 'pt-24', 'bg-canvas' ), array(
		vv_f( 'Essays Inner', array( 'wrap' ), array(
			vv_tabs( 'Essays', array_map( function ( $x ) { return $x; }, $panels ), function ( $i, $panel ) {
				$n = count( $panel['cards'] );
				return vv_f( "Essays Feed Panel $i", array( 'stack' ), array(
					vv_f( "Essays Feed Head $i", array( 'sec-head', 'feed-head' ), array(
						vv_f( "Essays Feed Head $i Left", array( 'sec-head-l' ), array(
							vv_p( "Essays Feed Head $i Index", $panel['name'], array( 'sec-idx' ), 'span' ),
							vv_p( "Essays Feed Head $i Label", $n . ' published', array( 'sec-label' ), 'span' ),
						) ),
						vv_p( "Essays Feed Head $i Note", 'Most recent first', array( 'sec-note' ) ),
					) ),
					vv_f( "Essays Feed $i", array( 'feed' ), $panel['cards'] ),
				) );
			} ),
		) ),
	), array( 'tag' => 'section' ) ),
	vv_subscribe( 'Blog' ),
), 'document', 'replace_children' ) );

/* ---------- Essays ---------- */
$n = count( $posts );
/* Bulleted (•) or numbered (1.) list built from flex rows, so theme list styles never apply. */
$list = function ( $l, $type, $items, $text_c, $mark_c ) {
	$rows = array(); $j = 0;
	foreach ( $items as $item ) {
		$j++;
		$rows[] = vv_f( "$l Point $j", array( 'bullet' ), array( vv_p( "$l Point $j Mark", 'ol' === $type ? $j . '.' : '•', $mark_c, 'span' ), vv_p( "$l Point $j Text", $item, $text_c ) ) );
	}
	return vv_f( "$l List", array( 'bullet-list' ), $rows );
};
foreach ( $posts as $k => $p ) {
	/* $vv_only (optional): rebuild only these essay slugs; the others keep their live content untouched. */
	if ( ! empty( $vv_only ) && ! in_array( $p['slug'], $vv_only, true ) ) { continue; }
	$body = array(); $i = 0;
	/* Inline links: Elementor resets <a> inside text (all: unset) and strips classes/styles, so wrap
	   the link text in <u> to keep links visibly underlined. */
	if ( $unpublished ) {
		$dead = '#<a href="[^"]*/(?:' . implode( '|', array_map( 'preg_quote', $unpublished ) ) . ')/?"[^>]*>(.*?)</a>#s';
		array_walk_recursive( $p['body'], function ( &$v ) use ( $dead ) { if ( is_string( $v ) ) { $v = preg_replace( $dead, '$1', $v ); } } );
	}
	array_walk_recursive( $p['body'], function ( &$v ) {
		if ( is_string( $v ) ) { $v = preg_replace( '#<a ([^>]*)>(?!<u>)(.*?)</a>#s', '<a $1><u>$2</u></a>', $v ); }
	} );
	/* FAQ sections (question h3s + answer paragraphs after the "faq" h2) render as the site's accordion. */
	$blocks = array(); $in_faq = false;
	foreach ( $p['body'] as $b ) {
		if ( 'h2' === $b[0] ) { $in_faq = ( 'faq' === $b[2] ); }
		elseif ( $in_faq && 'h3s' === $b[0] ) { if ( 'faq' !== end( $blocks )[0] ) { $blocks[] = array( 'faq', array() ); } $blocks[ count( $blocks ) - 1 ][1][] = array( $b[1], array() ); continue; }
		elseif ( $in_faq && 'p' === $b[0] && 'faq' === end( $blocks )[0] ) { $f = &$blocks[ count( $blocks ) - 1 ][1]; $f[ count( $f ) - 1 ][1][] = $b[1]; unset( $f ); continue; }
		else { $in_faq = $in_faq && 'faq' !== end( $blocks )[0]; }
		$blocks[] = $b;
	}
	foreach ( $blocks as $b ) {
		$i++;
		switch ( $b[0] ) {
			case 'p':  $body[] = vv_p( "Body $i Paragraph", $b[1], array( 'art-p' ) ); break;
			case 'h3': $body[] = vv_h( "Body $i Heading", $e( $b[1] ), array( 'art-h3' ), 'h3' ); break;
			case 'ul': $body[] = $list( "Body $i", 'ul', $b[1], array( 'art-p' ), array( 'bullet-mark', 'art-mark' ) ); break;
			case 'quote':
				$quote = array( vv_p( "Body $i Quote Text", $e( $b[1] ), array( 'art-quote-text' ) ) );
				if ( '' !== $b[2] ) { $quote[] = vv_p( "Body $i Quote Cite", $e( $b[2] ), array( 'art-cite' ) ); }
				$body[] = vv_f( "Body $i Quote", array( 'art-quote' ), $quote );
				break;
			/* Long-form blocks (see wordpress/content/essays/html_to_blocks.py). */
			case 'h2': $body[] = vv_n( 'e-heading', "Body $i Section Heading", array( 'art-h3' ), array( 'tag' => 'h2', 'title' => $b[1] ), array(), null, $b[2] ); break;
			case 'h3s': $body[] = vv_h( "Body $i Subheading", $b[1], array( 'art-sub' ), 'h3' ); break;
			case 'cite': $body[] = vv_p( "Body $i Caption", $b[1], array( 'art-cite' ) ); break;
			case 'ol': $body[] = $list( "Body $i", 'ol', $b[1], array( 'art-p' ), array( 'bullet-mark', 'art-mark' ) ); break;
			case 'box':
				$body[] = vv_f( "Body $i Summary", array( 'art-box' ), array( vv_p( "Body $i Summary Label", $b[1], array( 't-mono' ) ), $list( "Body $i Summary", $b[2], $b[3], array( 'art-p-sm' ), array( 'sm-mark' ) ) ) );
				break;
			case 'toc':
				$rows = array(); $j = 0;
				foreach ( $b[2] as $t ) {
					$j++;
					$rows[] = vv_f( "Body $i Contents $j", array( 'bullet' ), array( vv_p( "Body $i Contents $j Number", $j . '.', array( 'toc-mark' ), 'span' ), vv_p( "Body $i Contents $j Link", $t[0], array( 'art-toc-link' ), 'p', '#' . $t[1] ) ) );
				}
				$body[] = vv_f( "Body $i Contents", array( 'art-toc' ), array_merge( array( vv_p( "Body $i Contents Label", $b[1], array( 't-mono' ) ) ), $rows ), array( 'tag' => 'nav' ) );
				break;
			case 'code':
				$lines = array_map( function ( $line ) { return preg_replace_callback( '/^ +/', function ( $m ) { return str_repeat( '&nbsp;', strlen( $m[0] ) ); }, htmlspecialchars( $line, ENT_NOQUOTES ) ); }, $b[1] );
				$body[] = vv_p( "Body $i Code Sample", implode( '<br>', $lines ), array( 'art-code' ) );
				break;
			case 'table':
				/* Optional 4th item 'roomy': the spacious variant (wide tables only). */
				$wide = count( $b[1] ) > 2; $roomy = $wide && 'roomy' === ( $b[3] ?? '' ); $rows = array(); $cols = array();
				$td = $roomy ? 'art-td-r' : 'art-td';
				foreach ( $b[1] as $c => $th ) { $cols[] = vv_p( "Body $i Table Head $c", $th, array( 'art-th' ) ); }
				$rows[] = vv_f( "Body $i Table Head", array( $roomy ? 'art-thr-4r' : ( $wide ? 'art-thr-4' : 'art-thr' ) ), $cols );
				foreach ( $b[2] as $r => $tr ) {
					$cols = array();
					foreach ( $tr as $c => $tdv ) {
						/* Wide tables stack into labelled cards on mobile, so each cell carries its column label. */
						$cols[] = $wide
							? vv_f( "Body $i Row $r Cell $c", array( $roomy ? 'art-cell-r' : 'art-cell' ), array( vv_p( "Body $i Row $r Cell $c Label", $b[1][ $c ], array( 'art-td-label' ) ), vv_p( "Body $i Row $r Cell $c Text", $tdv, array( $td ) ) ) )
							: vv_p( "Body $i Row $r Cell $c", $tdv, array( 'art-td' ) );
					}
					$rows[] = vv_f( "Body $i Row $r", array( $roomy ? 'art-tr-4r' : ( $wide ? 'art-tr-4' : 'art-tr' ) ), $cols );
				}
				$body[] = vv_f( "Body $i Table", array( 'art-table' ), $rows );
				break;
			case 'callout':
				$body[] = vv_f( "Body $i Framework", array( 'art-callout' ), array( vv_p( "Body $i Framework Label", $b[1], array( 't-mono' ) ), vv_p( "Body $i Framework Title", $b[2], array( 'art-callout-title' ) ), $list( "Body $i Framework", $b[3], $b[4], array( 'art-p-sm' ), array( 'sm-mark' ) ) ) );
				break;
			case 'note':
				$body[] = vv_f( "Body $i Actions", array( 'art-note' ), array( vv_p( "Body $i Actions Title", $b[1], array( 'art-callout-title' ) ), $list( "Body $i Actions", $b[2], $b[3], array( 'art-p-sm' ), array( 'sm-mark' ) ) ) );
				break;
			/* Text box (Bonus Tip, compliance note): ['tip', title or '', paragraph]. Same box as the action list. */
			case 'tip':
				$body[] = vv_f( "Body $i Tip", array( 'art-note' ), array_merge( '' !== $b[1] ? array( vv_p( "Body $i Tip Title", $b[1], array( 'art-callout-title' ) ) ) : array(), array( vv_p( "Body $i Tip Text", $b[2], array( 'art-p-sm' ) ) ) ) );
				break;
			case 'cta':
				$body[] = vv_f( "Body $i Closing", array( 'art-cta' ), array_merge( array( vv_p( "Body $i Closing Question", $b[1], array( 'art-callout-title' ) ) ), '' !== $b[2] ? array( vv_p( "Body $i Closing Text", $b[2], array( 'art-p-sm' ) ) ) : array(), array( vv_p( "Body $i Closing Link", $b[3], array( 'art-cta-link' ), 'p', $b[4] ) ),
					/* Optional second link (text, href). */
					isset( $b[6] ) ? array( vv_p( "Body $i Closing Link 2", $b[5], array( 'art-cta-link' ), 'p', $b[6] ) ) : array() ) );
				break;
			case 'faq':
				$items = array(); $j = 0;
				foreach ( $b[1] as $qa ) {
					$j++; $answers = array(); $k = 0;
					foreach ( $qa[1] as $para ) { $k++; $answers[] = vv_p( "Body $i Question $j Answer $k", $para, array( 'art-p-sm' ) ); }
					$items[] = vv_acc_item( "Body $i Question $j", array( 'acc-item' ), array( 'art-acc-head' ), sprintf( '%02d', $j ), array( 'acc-num' ), $qa[0], array( 'art-acc-title' ), array( 'acc-icon' ), array( 'acc-body' ), $answers );
				}
				/* FAQPage schema comes from the vv_faq post meta (vv-schema.php), so the widget's own FAQ schema stays off. */
				$body[] = vv_n( 'e-accordion', "Body $i FAQ Accordion", array( 'acc' ), array( 'default_state' => 'first_expanded', 'max_expanded' => 'one', 'show_icon' => true, 'faq_schema' => false ), $items );
				break;
			/* Card grid: ['cards', [[number, title (h3), text, try line, link line or ''], ...]]. */
			case 'cards':
				$cards = array(); $j = 0;
				foreach ( $b[1] as $cd ) {
					$j++;
					$kids = array(
						vv_p( "Body $i Card $j Number", $cd[0], array( 'hk-num' ) ),
						vv_h( "Body $i Card $j Title", $cd[1], array( 'hk-title' ), 'h3' ),
						vv_p( "Body $i Card $j Text", $cd[2], array( 'hk-text' ) ),
						vv_p( "Body $i Card $j Try", $cd[3], array( 'hk-try' ) ),
					);
					if ( '' !== $cd[4] ) { $kids[] = vv_p( "Body $i Card $j Link", $cd[4], array( 'hk-watch' ) ); }
					$cards[] = vv_f( "Body $i Card $j", array( 'hk-card' ), $kids );
				}
				$body[] = vv_f( "Body $i Cards", array( 'hk-grid' ), $cards );
				break;
			case 'figure':
				$fig = $p['figures'][ $b[1] ];
				$body[] = vv_f( "Body $i Screenshot", array( 'art-figure' ), array(
					vv_img( "Body $i Screenshot Image", $fig[0], $fig[2] ?? '', ( wp_get_attachment_image_src( $fig[0], 'full' )[1] ?? 0 ) < 1100 ? array( 'art-shot', 'art-shot-sm' ) : array( 'art-shot' ) ),
					vv_p( "Body $i Screenshot Caption", $e( $fig[1] ), array( 'art-cite' ) ),
				) );
				break;
			case 'diagram':
				$cols = array(); $c = 0;
				foreach ( $b[3] as $col ) {
					$c++; $kids = array( vv_p( "Body $i Diagram Column $c Label", $col[0], array( 'dg-label' ) ) ); $k = 0;
					foreach ( $col[2] as $box ) {
						$k++;
						$indent = $col[1] ? array() : ( $k > 1 ? array( 'dg-indent-' . min( 3, $k - 1 ) ) : array() );
						if ( ! $col[1] && $k > 1 ) { $kids[] = vv_p( "Body $i Diagram Column $c Arrow $k", '↓', array_merge( array( 'dg-arrow' ), $indent ) ); }
						$kids[] = vv_f( "Body $i Diagram Column $c Box $k", array_merge( array( $col[1] ? 'dg-box-dashed' : 'dg-box' ), $indent ), array(
							vv_p( "Body $i Diagram Column $c Box $k Title", $box[0], array( 'dg-box-title' ) ),
							vv_p( "Body $i Diagram Column $c Box $k Text", $box[1], array( 'dg-box-sub' ) ),
						) );
					}
					$cols[] = vv_f( "Body $i Diagram Column $c", array( 'dg-col' ), $kids );
				}
				$body[] = vv_f( "Body $i Diagram", array( 'art-callout' ), array(
					vv_p( "Body $i Diagram Label", $b[1], array( 't-mono' ) ), vv_p( "Body $i Diagram Title", $b[2], array( 'art-callout-title' ) ),
					vv_f( "Body $i Diagram Columns", array( 'dg-cols' ), $cols ), vv_p( "Body $i Diagram Caption", $b[4], array( 'art-cite' ) ),
				) );
				break;
			case 'compare':
				$cols = array(); $c = 0; $marks = array( 'good' => '✓', 'bad' => '✗', 'warn' => '~' );
				foreach ( $b[3] as $col ) {
					$c++; $kids = array( vv_p( "Body $i Compare Column $c Label", $col[0], array( 'dg-label' ) ) ); $k = 0;
					foreach ( $col[1] as $row ) {
						$k++;
						$kids[] = vv_f( "Body $i Compare Column $c Row $k", array( 'cmp-row' ), array( vv_p( "Body $i Compare Column $c Row $k Mark", $marks[ $row[0] ], array( 'cmp-' . $row[0] ), 'span' ), vv_p( "Body $i Compare Column $c Row $k Text", $row[1], array( 'art-td' ) ) ) );
					}
					$cols[] = vv_f( "Body $i Compare Column $c", array( 'dg-col' ), $kids );
				}
				$body[] = vv_f( "Body $i Compare", array( 'art-callout' ), array(
					vv_p( "Body $i Compare Label", $b[1], array( 't-mono' ) ), vv_p( "Body $i Compare Title", $b[2], array( 'art-callout-title' ) ),
					vv_f( "Body $i Compare Columns", array( 'dg-cols' ), $cols ), vv_p( "Body $i Compare Caption", $b[4], array( 'art-cite' ) ),
				) );
				break;
			case 'brief':
				$kids = array( vv_p( "Body $i Brief Label", $b[1], array( 't-mono' ) ), vv_p( "Body $i Brief Title", $b[2], array( 'art-callout-title' ) ) ); $k = 0;
				foreach ( $b[3] as $part ) {
					$k++;
					$kids[] = 'p' === $part[0] ? vv_p( "Body $i Brief Part $k", $part[1], array( 'art-p-sm' ) ) : $list( "Body $i Brief Part $k", $part[0], $part[1], array( 'art-p-sm' ), array( 'sm-mark' ) );
				}
				$body[] = vv_f( "Body $i Brief", array( 'art-callout' ), $kids );
				break;
			case 'img':
				$body[] = vv_f( "Body $i Figure", array( 'art-figure' ), array(
					vv_img( "Body $i Figure Image", $tone[ $b[1] ], '', array( 'tile-img', 'art-figure-img' ) ),
					vv_f( "Body $i Caption Row", array( 'caption-row' ), array( vv_p( "Body $i Caption", $e( $b[2] ), array( 'art-cite' ) ) ) ),
				) );
				break;
		}
	}
	$tags = array(); $j = 0;
	foreach ( array( $e( $p['cat'] ), $p['fmt'] ?? 'Field note', $p['min'] . ' min' ) as $t ) {
		$j++;
		$tags[] = vv_f( "Tag $j", array( 'itag' ), array( vv_p( "Tag $j Dot", '●', array( 'itag-dot' ), 'span' ), vv_p( "Tag $j Label", $t, array( 'itag-label' ), 'span' ) ) );
	}
	/* Sidebar suggestions: the essay's own 'related' list if it has one, else the four most recent other essays. */
	$others = array_slice( array_values( array_filter( $posts, function ( $o ) use ( $p ) { return $o['slug'] !== $p['slug']; } ) ), 0, 4 );
	if ( ! empty( $p['related'] ) ) {
		$by_slug = array_column( $posts, null, 'slug' );
		$others  = array_values( array_filter( array_map( function ( $s ) use ( $by_slug ) { return $by_slug[ $s ] ?? null; }, $p['related'] ) ) );
	}
	$suggest = array(); $j = 0;
	foreach ( $others as $o ) {
		$j++;
		$suggest[] = vv_link( "Suggestion $j", array( 'aside-item' ), $o['url'], array(
			vv_p( "Suggestion $j Category", $e( $o['cat'] ), array( 'feed-meta-text', 'text-accent' ), 'span' ),
			vv_h( "Suggestion $j Title", $e( $o['t'] ), array( 'aside-title' ), 'h3' ),
			vv_p( "Suggestion $j Meta", $o['y'] . ' · ' . $o['min'] . ' min', array( 'feed-meta-text' ), 'span' ),
		) );
	}
	/* Sidebar tool promo: the essay's own 'promo' (url, title, text, cta) if it has one, else the llms.txt generator. */
	$promo = array_merge( array( 'url' => '/ai-tools/llms-txt-generator/', 'title' => 'llms.txt generator', 'text' => 'Help AI assistants describe your business accurately.', 'cta' => 'Build yours →' ), $p['promo'] ?? array() );
	$meta_cell = function ( $l, $label, $value_nodes ) { return vv_f( $l, array( 'meta-cell' ), array_merge( array( vv_p( "$l Label", $label, array( 'meta-k' ) ) ), $value_nodes ) ); };
	$nodes = array(
		vv_f( 'Article Hero', array( 'art-hero', 'art-end', 'bg-canvas' ), array( vv_f( 'Article Hero Inner', array( 'wrap' ), array(
			vv_p( 'Back To Writing', '← All writing', array( 'back-link' ), 'p', vv_url( '/writing/' ) ),
			vv_f( 'Article Eyebrow', array( 'art-eyebrow' ), array(
				vv_p( 'Eyebrow Category', $e( $p['cat'] ), array( 'feed-meta-text', 'text-accent' ), 'span' ),
				vv_p( 'Eyebrow Separator 1', '—', array( 'eyebrow-sep' ), 'span' ),
				vv_p( 'Eyebrow Date', $p['date'], array( 'feed-meta-text' ), 'span' ),
				vv_p( 'Eyebrow Separator 2', '—', array( 'eyebrow-sep' ), 'span' ),
				vv_p( 'Eyebrow Reading Time', $p['min'] . ' min read', array( 'feed-meta-text' ), 'span' ),
			), array(), vv_ix( 'load', 'fade' ) ),
			vv_n( 'e-heading', 'Article Title', array( 'art-title' ), array( 'tag' => 'h1', 'title' => empty( $p['title_mark'] ) ? $e( $p['t'] ) : preg_replace( '/\b' . preg_quote( $e( $p['title_mark'] ), '/' ) . '\b/', '<em>$0</em>', $e( $p['t'] ), 1 ) ), array(), vv_ix( 'load', 'slide', 100 ) ),
			vv_g( 'Article Meta', array( 'art-meta' ), array(
				$meta_cell( 'Meta Author', 'Author', array( vv_f( 'Meta Author Value', array( 'author-inline' ), array( vv_img( 'Meta Author Photo', 1192, 'Vineet Vijay', array( 'avatar-sm' ) ), vv_p( 'Meta Author Name', 'Vineet Vijay', array( 'art-meta-v' ), 'span' ) ) ) ) ),
				$meta_cell( 'Meta Published', 'Published', array( vv_p( 'Meta Published Value', $p['date'], array( 'art-meta-v' ) ) ) ),
				$meta_cell( 'Meta Reading', 'Reading time', array( vv_p( 'Meta Reading Value', $p['min'] . ' min', array( 'art-meta-v' ) ) ) ),
				$meta_cell( 'Meta Topic', 'Topic', array( vv_p( 'Meta Topic Value', $e( $p['cat'] ), array( 'art-meta-v' ) ) ) ),
			) ),
			/* Two-part layout from the banner down: article (~82%) + sidebar (~15%); stacks on tablet/mobile. */
			vv_f( 'Article Layout', array( 'art-layout' ), array(
				vv_f( 'Article Main', array( 'art-main' ), array(
					...( isset( $p['banner'] )
						? array( vv_img( 'Article Banner', $p['banner'][0], $p['banner_alt'] ?? '', array( 'art-banner-desktop' ) ), vv_img( 'Article Banner Mobile', $p['banner'][1], $p['banner_alt'] ?? '', array( 'art-banner-mobile' ) ) )
						: array( vv_img( 'Article Banner', $tone[ $p['tone'] ], '', array( 'tile-img', 'art-banner' ) ) ) ),
					vv_f( 'Article Text', array( 'art-body', 'art-body-flush' ), $body, array( 'tag' => 'article' ) ),
					vv_f( 'Article Footer', array( 'art-footer', 'art-footer-flush' ), array(
						vv_f( 'Article Tags', array( 'art-tags' ), $tags ),
						vv_g( 'Author Card', array( 'author-card' ), array(
							vv_img( 'Author Card Photo', 1192, 'Vineet Vijay', array( 'avatar-lg' ) ),
							vv_f( 'Author Card Text', array( 'stack' ), array(
								vv_p( 'Author Card Name', 'Vineet Vijay', array( 'author-name' ) ),
								vv_p( 'Author Card Role', 'Digital Marketing Manager · Abu Dhabi', array( 'author-role' ) ),
								vv_p( 'Author Card Bio', 'Ten years across healthcare, e-commerce, FMCG, luxury and fintech. Currently Digital Marketing Manager at Yas Clinic, Abu Dhabi. Previously at House of Comms, Reem Hospital, Wavemaker (WPP) and Interactive Avenues (IPG).', array( 'author-bio' ) ),
							) ),
						) ),
					) ),
				) ),
				vv_f( 'Article Sidebar', array( 'art-aside' ), array(
					vv_f( 'Sidebar Essays', array( 'stack' ), array(
						vv_p( 'Sidebar Essays Heading', 'More essays', array( 't-mono' ) ),
						vv_f( 'Sidebar Essays List', array( 'aside-list' ), $suggest ),
					) ),
					/* Promo for a free tool (replaced the empty ad/promo image slot, 9 October 2026); see $promo above. */
					vv_link( 'Sidebar Tool Promo', array( 'gen-card' ), vv_url( $promo['url'] ), array(
						vv_f( 'Sidebar Tool Promo Top', array( 'gen-top' ), array(
							vv_f( 'Sidebar Tool Promo Status', array( 'gen-pill' ), array(
								vv_p( 'Sidebar Tool Promo Status Dot', '●', array( 'status-dot' ), 'span' ),
								vv_p( 'Sidebar Tool Promo Status Label', 'Free tool', array( 'status-label' ), 'span' ),
							) ),
						) ),
						vv_f( 'Sidebar Tool Promo Body', array( 'gen-body' ), array(
							vv_p( 'Sidebar Tool Promo Title', $e( $promo['title'] ), array( 'aside-title' ) ),
							vv_p( 'Sidebar Tool Promo Text', $e( $promo['text'] ), array( 'art-p-sm' ) ),
						) ),
						vv_p( 'Sidebar Tool Promo Action', $e( $promo['cta'] ), array( 'gen-cta' ), 'span' ),
					) ),
				), array( 'tag' => 'aside' ) ),
			) ),
		) ) ), array( 'tag' => 'section' ) ),
		vv_subscribe( 'Article' ),
	);
	$out[ $p['slug'] ] = array( 'id' => $p['id'], 'result' => vv_build( $p['id'], $nodes, 'document', 'replace_children' ) );
}
return $out;
