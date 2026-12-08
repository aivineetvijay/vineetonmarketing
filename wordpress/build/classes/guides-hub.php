<?php
/**
 * Global classes for the Guides hub (/guides/): a compact dark hero, topic cards that select a topic
 * (native v4 tabs) and a dense grid of guide cards with a banner image on top.
 * Created through Elementor's manage-classes ability; the guide pages keep their own gd-* classes.
 */
$vv_guides_hub_classes = array(
	/* Compact hero: title, aside and intro on one band so the topics and guides start above the fold. */
	'gh-hero'       => 'position: relative; display: flex; flex-direction: column; padding: 40px 0px 44px 0px; background-color: var(--color-surface-black); @media(--mobile){ padding: 24px 0px 32px 0px; }',
	'gh-hero-row'   => 'display: flex; flex-direction: row; justify-content: space-between; align-items: flex-end; gap: 48px; padding: 0px; @media(--tablet){ flex-direction: column; align-items: flex-start; gap: 18px; } @media(--mobile){ flex-direction: column; align-items: flex-start; gap: 14px; }',
	'gh-headline'   => 'display: flex; flex-direction: row; flex-wrap: wrap; align-items: baseline; gap: 16px; width: auto; padding: 0px;  @media(--mobile){ gap: 10px; }',
	'gh-title'      => 'margin: 0px; font-family: var(--font-display); font-weight: 600; font-size: clamp(44px, 5.4vw, 84px); line-height: 0.95; letter-spacing: -0.045em; color: var(--color-on-dark); @media(--mobile){ font-size: 40px; }',
	'gh-title-aside'=> 'margin: 0px; font-family: var(--font-display); font-weight: 300; font-style: italic; font-size: clamp(44px, 5.4vw, 84px); line-height: 0.95; letter-spacing: -0.045em; color: var(--color-body-muted); @media(--mobile){ font-size: 40px; }',
	'gh-dek'        => 'max-width: 440px; margin: 0px; font-family: var(--font-text); font-size: 16px; line-height: 1.55; letter-spacing: -0.01em; color: var(--color-body-muted); @media(--mobile){ font-size: 15px; }',

	/* Library band directly under the hero. */
	'gh-library'    => 'position: relative; display: flex; flex-direction: column; padding: 36px 0px 96px 0px; background-color: var(--color-canvas-parchment); @media(--mobile){ padding: 24px 0px 64px 0px; }',
	'gh-tabs'       => 'display: flex; flex-direction: column; gap: 28px; padding: 0px; @media(--mobile){ gap: 20px; }',

	/* Topic cards (e-tab). justify-content: flex-start overrides e-tabs-menu's default centring, which pushed the
	   first card out of view in the mobile scroller. */
	/* Topic cards (e-tab). The label paragraph holds <strong>Topic</strong><br>count. */
	'gh-topics'     => 'display: grid; grid-template-columns: repeat(5, 1fr); justify-content: flex-start; gap: 12px; padding: 0px; @media(--tablet){ grid-template-columns: repeat(3, 1fr); } @media(--mobile){ display: flex; flex-direction: row; flex-wrap: nowrap; justify-content: flex-start; overflow: auto; gap: 10px; padding: 0px 0px 4px 0px; }',
	'gh-topic'      => 'width: auto; min-width: 0px; cursor: pointer; padding: 18px 20px 18px 20px; border-width: 1px; border-style: solid; border-color: var(--color-hairline); border-radius: 14px; background-color: var(--color-canvas); color: var(--color-ink-muted-80); font-family: var(--font-mono); font-size: 12px; line-height: 1.5; letter-spacing: 0.04em; text-align: left; transition: border-color 0.2s, background-color 0.2s, color 0.2s; &:hover { border-color: var(--color-ink); } &.e--selected { background-color: var(--color-surface-black); border-color: var(--color-surface-black); color: var(--color-on-dark); } @media(--mobile){ flex-shrink: 0; padding: 12px 16px 12px 16px; border-radius: 12px; }',
	'gh-topic-label'=> 'margin: 0px; font-family: var(--font-mono); font-size: 12px; line-height: 1.6; letter-spacing: 0.04em; color: inherit;',

	/* Guide grid: four across on desktop, two on tablet; compact rows on mobile. */
	'gh-grid'       => 'display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; padding: 0px; @media(--tablet){ grid-template-columns: repeat(2, 1fr); } @media(--mobile){ grid-template-columns: 1fr; gap: 12px; }',
	'gh-card'       => 'display: flex; flex-direction: column; min-width: 0px; padding: 0px; overflow: hidden; background-color: var(--color-canvas); border-width: 1px; border-style: solid; border-color: var(--color-hairline); border-radius: 16px; transition: border-color 0.2s, transform 0.2s; &:hover { border-color: var(--color-ink); transform: translateY(-2px); } @media(--mobile){ display: grid; grid-template-columns: 104px 1fr; align-items: center; gap: 14px; padding: 10px; border-radius: 14px; }',
	'gh-card-img'   => 'display: block; width: 100%; max-width: 100%; height: auto; aspect-ratio: 16 / 10; object-fit: cover; border-radius: 0px; @media(--mobile){ aspect-ratio: 1 / 1; border-radius: 10px; }',
	'gh-card-body'  => 'display: flex; flex-direction: column; flex-grow: 1; gap: 8px; min-width: 0px; padding: 18px 20px 20px 20px; @media(--mobile){ gap: 6px; padding: 0px; }',
	'gh-card-title' => 'margin: 0px; font-family: var(--font-display); font-weight: 600; font-size: 20px; line-height: 1.22; letter-spacing: -0.015em; color: var(--color-ink); @media(--mobile){ font-size: 16px; }',
	'gh-card-meta'  => 'margin: 0px; font-family: var(--font-mono); font-size: 12px; line-height: 1.5; color: var(--color-ink-muted-48);',
	'gh-card-go'    => 'margin: 6px 0px 0px 0px; font-family: var(--font-text); font-weight: 600; font-size: 14px; line-height: 1.4; color: var(--color-primary); @media(--mobile){ display: none; }',

	/* "Next guide" card: fills the empty slot in every topic and links to the request form. */
	'gh-card-soon'  => 'display: flex; flex-direction: column; justify-content: center; gap: 10px; min-width: 0px; min-height: 260px; padding: 24px; border-width: 1px; border-style: dashed; border-color: var(--color-ink-muted-48); border-radius: 16px; transition: border-color 0.2s; &:hover { border-color: var(--color-ink); } @media(--mobile){ min-height: 0px; padding: 18px; border-radius: 14px; }',
	'gh-soon-title' => 'margin: 0px; font-family: var(--font-display); font-weight: 600; font-size: 20px; line-height: 1.22; letter-spacing: -0.015em; color: var(--color-ink); @media(--mobile){ font-size: 16px; }',
	'gh-soon-text'  => 'margin: 0px; font-family: var(--font-text); font-size: 14px; line-height: 1.5; color: var(--color-ink-muted-80);',
);
