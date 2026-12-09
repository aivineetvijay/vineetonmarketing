<?php
/**
 * Global classes for the Guides section (/guides/ hub and every /guides/<slug>/ page).
 * The Guides look is a "field manual": dark spec-sheet heroes, a numbered route rail, step badges,
 * checkpoint / recommendation boxes and a dark prompt block, so a guide never reads like an essay.
 * Created through Elementor's manage-classes ability; each class is standalone.
 */
$vv_guide_classes = array(
	/* ---------- Shared: dark hero ---------- */
	'gd-hero'        => 'position: relative; display: flex; flex-direction: column; padding: 0px 0px 56px 0px; background-color: var(--color-surface-black); @media(--mobile){ padding: 0px 0px 40px 0px; }',
	/* Background-image stage of the guide hero. Layout lives in mu-plugins/vv-guides.php (vv_guides_hero_css): */
	/* absolute positioning, object-position and gradients are written there so they render in the first paint. */
	'gd-hero-stage'  => 'position: relative; display: flex; flex-direction: column; justify-content: center; padding: 0px;',
	'gd-hero-bg'     => 'display: block; width: 100%;',
	'gd-hero-shade'  => 'display: block;',
	'gd-hero-over'   => 'position: relative;',
	'gd-hub-text'    => 'display: flex; flex-direction: column; min-width: 0px; padding: 0px;',
	'gd-back'        => 'font-family: var(--font-text); font-size: 13px; color: var(--color-body-muted); letter-spacing: -0.01em; line-height: 1.3; margin: 0px 0px 40px 0px; align-self: flex-start; &:hover { color: var(--color-on-dark); } @media(--mobile){ margin: 0px 0px 24px 0px; }',
	'gd-kicker'      => 'display: flex; flex-direction: row; flex-wrap: wrap; align-items: center; gap: 10px; padding: 0px; margin: 0px 0px 24px 0px; @media(--mobile){ margin: 0px 0px 14px 0px; }',
	'gd-tag'         => 'width: auto; font-family: var(--font-text); font-size: 11px; color: var(--color-on-dark); letter-spacing: 0.12em; text-transform: uppercase; line-height: 1.2; padding: 6px 12px 6px 12px; border-width: 1px; border-style: solid; border-color: var(--color-on-dark-border); border-radius: 999px;',
	'gd-tag-solid'   => 'width: auto; font-family: var(--font-text); font-size: 11px; font-weight: 600; color: var(--color-surface-black); letter-spacing: 0.12em; text-transform: uppercase; line-height: 1.2; padding: 7px 12px 7px 12px; background-color: var(--color-on-dark); border-radius: 999px;',
	'gd-hub-title'   => 'font-family: var(--font-display); font-weight: 600; font-size: clamp(56px, 8.5vw, 140px); color: var(--color-on-dark); letter-spacing: -0.045em; line-height: 0.92; margin: 0px; padding: 8px 0px 0px 0px; @media(--mobile){ font-size: clamp(48px, 14vw, 72px); padding: 40px 0px 0px 0px; }',
	'gd-hub-aside'   => 'font-family: var(--font-display); font-weight: 300; font-style: italic; font-size: clamp(56px, 8.5vw, 140px); color: var(--color-body-muted); letter-spacing: -0.045em; line-height: 0.92; margin: 0px; @media(--mobile){ font-size: clamp(48px, 14vw, 72px); }',
	'gd-title'       => 'max-width: 760px; font-family: var(--font-display); font-weight: 600; font-size: clamp(36px, 3.7vw, 60px); color: var(--color-on-dark); letter-spacing: -0.03em; line-height: 1.02; margin: 0px; @media(--mobile){ font-size: clamp(28px, 8vw, 38px); line-height: 1.06; }',
	'gd-dek'         => 'max-width: 620px; font-family: var(--font-display); font-weight: 300; font-size: clamp(18px, 1.5vw, 22px); color: var(--color-body-muted); letter-spacing: -0.01em; line-height: 1.45; margin: 22px 0px 0px 0px; @media(--mobile){ font-size: 17px; margin: 14px 0px 0px 0px; }',
	/* Spec sheet: label / value cells divided by hairlines. */
	'gd-spec'        => 'display: grid; grid-template-columns: repeat(5, 1fr); grid-template-rows: auto; padding: 0px; margin: 0px 0px 0px 0px; border-width: 1px 0px 1px 0px; border-style: solid; border-color: var(--color-on-dark-border); @media(--tablet){ grid-template-columns: repeat(3, 1fr); } @media(--mobile){ grid-template-columns: repeat(2, 1fr); margin: 28px 0px 0px 0px; }',
	'gd-spec-4'      => 'display: grid; grid-template-columns: repeat(4, 1fr); grid-template-rows: auto; padding: 0px; margin: 64px 0px 0px 0px; border-width: 1px 0px 1px 0px; border-style: solid; border-color: var(--color-on-dark-border); @media(--tablet){ grid-template-columns: repeat(2, 1fr); } @media(--mobile){ grid-template-columns: 1fr; margin: 40px 0px 0px 0px; }',
	'gd-spec-cell'   => 'display: flex; flex-direction: column; gap: 8px; padding: 20px 20px 20px 0px; min-width: 0px; @media(--mobile){ gap: 4px; padding: 10px 12px 10px 0px; }',
	'gd-spec-k'      => 'font-family: var(--font-text); font-size: 11px; color: var(--color-body-muted); letter-spacing: 0.12em; text-transform: uppercase; line-height: 1.2;',
	'gd-spec-v'      => 'font-family: var(--font-display); font-weight: 600; font-size: 18px; color: var(--color-on-dark); letter-spacing: -0.01em; line-height: 1.3; @media(--mobile){ font-size: 15px; }',
	'gd-outcome'     => 'display: flex; flex-direction: row; gap: 20px; align-items: flex-start; padding: 22px 24px 22px 24px; margin: 32px 0px 0px 0px; max-width: 900px; border-width: 1px; border-style: solid; border-color: var(--color-on-dark-border); border-radius: 14px; @media(--mobile){ flex-direction: column; gap: 8px; padding: 18px 18px 18px 18px; margin: 24px 0px 0px 0px; }',
	'gd-outcome-k'   => 'flex: 0 0 auto; font-family: var(--font-text); font-size: 11px; color: var(--color-status-live); letter-spacing: 0.12em; text-transform: uppercase; line-height: 1.9;',
	'gd-outcome-v'   => 'font-family: var(--font-text); font-size: 17px; color: var(--color-on-dark); letter-spacing: -0.01em; line-height: 1.5; @media(--mobile){ font-size: 16px; }',
	'gd-byline'      => 'display: flex; flex-direction: row; align-items: center; gap: 12px; padding: 0px; margin: 28px 0px 0px 0px; @media(--mobile){ margin: 18px 0px 0px 0px; }',
	'gd-byline-text' => 'font-family: var(--font-text); font-size: 14px; color: var(--color-body-muted); letter-spacing: -0.01em; line-height: 1.4;',

	/* Guide first fold: tighter hero, text + banner split, banner and phone/desktop figure swaps. */
	'gd-hero-split'  => 'display: grid; grid-template-columns: 1.05fr 1fr; grid-template-rows: auto; gap: 56px; align-items: center; padding: 0px; @media(--tablet){ grid-template-columns: 1fr; gap: 32px; } @media(--mobile){ grid-template-columns: 1fr; gap: 24px; }',
	'gd-hero-text'   => 'display: flex; flex-direction: column; min-width: 0px; padding: 0px;',
	'gd-banner'      => 'display: block; width: 100%; max-width: 100%; height: auto; aspect-ratio: 16 / 10; object-fit: cover; border-radius: 18px;',
	'gd-fig-desktop' => 'display: block; width: 100%; height: auto; border-radius: 10px; border-width: 1px; border-style: solid; border-color: var(--color-hairline); @media(--mobile){ display: none; }',
	'gd-fig-mobile'  => 'display: none; width: 100%; height: auto; border-radius: 10px; border-width: 1px; border-style: solid; border-color: var(--color-hairline); @media(--mobile){ display: block; }',
	'gd-prompt-head' => 'display: flex; flex-direction: row; justify-content: space-between; align-items: center; gap: 12px; padding: 0px; min-height: 36px;',

	/* ---------- Hub: guide index ---------- */
	'gd-list'        => 'display: flex; flex-direction: column; gap: 20px; padding: 0px;',
	'gd-card'        => 'display: grid; grid-template-columns: 120px 1fr 280px; gap: 40px; align-items: stretch; padding: 36px 36px 36px 36px; background-color: var(--color-canvas); border-width: 1px; border-style: solid; border-color: var(--color-hairline); border-radius: 20px; &:hover { border-color: var(--color-ink); } @media(--tablet){ grid-template-columns: 80px 1fr; gap: 28px; } @media(--mobile){ grid-template-columns: 1fr; gap: 20px; padding: 24px 22px 24px 22px; }',
	'gd-card-soon'   => 'display: grid; grid-template-columns: 120px 1fr 280px; gap: 40px; align-items: center; padding: 32px 36px 32px 36px; border-width: 1px; border-style: dashed; border-color: var(--color-ink-muted-48); border-radius: 20px; &:hover { border-color: var(--color-ink); } @media(--tablet){ grid-template-columns: 80px 1fr; gap: 28px; } @media(--mobile){ grid-template-columns: 1fr; gap: 14px; padding: 24px 22px 24px 22px; }',
	'gd-card-num'    => 'font-family: var(--font-display); font-weight: 600; font-size: clamp(56px, 6vw, 96px); color: var(--color-ink); letter-spacing: -0.05em; line-height: 0.9; @media(--mobile){ font-size: 48px; }',
	'gd-card-num-soon' => 'font-family: var(--font-display); font-weight: 300; font-size: clamp(56px, 6vw, 96px); color: var(--color-ink-muted-48); letter-spacing: -0.05em; line-height: 0.9; @media(--mobile){ font-size: 48px; }',
	'gd-card-body'   => 'display: flex; flex-direction: column; gap: 14px; min-width: 0px; padding: 0px;',
	'gd-card-title'  => 'font-family: var(--font-display); font-weight: 600; font-size: clamp(26px, 2.4vw, 36px); color: var(--color-ink); letter-spacing: -0.025em; line-height: 1.08; margin: 0px;',
	'gd-card-text'   => 'font-family: var(--font-text); font-size: 16px; color: var(--color-ink-muted-80); letter-spacing: -0.01em; line-height: 1.55;',
	'gd-chips'       => 'display: flex; flex-direction: row; flex-wrap: wrap; gap: 8px; padding: 0px; margin: 6px 0px 0px 0px;',
	'gd-chip'        => 'width: auto; font-family: var(--font-mono); font-size: 12px; color: var(--color-ink); line-height: 1.2; padding: 6px 10px 6px 10px; background-color: var(--color-canvas-parchment); border-radius: 6px;',
	'gd-card-spec'   => 'display: flex; flex-direction: column; justify-content: space-between; gap: 18px; padding: 0px 0px 0px 28px; border-width: 0px 0px 0px 1px; border-style: solid; border-color: var(--color-hairline); @media(--tablet){ grid-column: 2; padding: 18px 0px 0px 0px; border-width: 1px 0px 0px 0px; } @media(--mobile){ grid-column: 1; }',
	'gd-kv-list'     => 'display: flex; flex-direction: column; padding: 0px;',
	'gd-kv'          => 'display: flex; flex-direction: row; justify-content: space-between; gap: 12px; padding: 9px 0px 9px 0px; border-width: 0px 0px 1px 0px; border-style: dashed; border-color: var(--color-hairline);',
	'gd-kv-k'        => 'font-family: var(--font-text); font-size: 12px; color: var(--color-ink-muted-48); letter-spacing: 0.1em; text-transform: uppercase; line-height: 1.5;',
	'gd-kv-v'        => 'font-family: var(--font-text); font-size: 14px; font-weight: 600; color: var(--color-ink); line-height: 1.5; text-align: right;',
	'gd-go'          => 'font-family: var(--font-text); font-size: 15px; font-weight: 600; color: var(--color-primary); line-height: 1.4;',
	/* "How every guide works" rules. */
	'gd-rules'       => 'display: grid; grid-template-columns: repeat(4, 1fr); grid-template-rows: auto; gap: 0px; padding: 0px; border-width: 1px 0px 0px 0px; border-style: solid; border-color: var(--color-ink); @media(--tablet){ grid-template-columns: repeat(2, 1fr); } @media(--mobile){ grid-template-columns: 1fr; }',
	'gd-rule'        => 'display: flex; flex-direction: column; gap: 14px; padding: 28px 28px 28px 0px; @media(--mobile){ padding: 22px 0px 22px 0px; border-width: 0px 0px 1px 0px; border-style: solid; border-color: var(--color-hairline); }',
	'gd-rule-mark'   => 'width: auto; align-self: flex-start; font-family: var(--font-text); font-size: 12px; font-weight: 600; letter-spacing: 0.08em; line-height: 1.2; padding: 6px 10px 6px 10px; border-radius: 6px;',
	'gd-mark-1'      => 'color: var(--color-on-dark); background-color: var(--color-ink);',
	'gd-mark-2'      => 'color: #1d7a3a; background-color: rgba(52, 199, 89, 0.14);',
	'gd-mark-3'      => 'color: #9a5b00; background-color: rgba(255, 159, 10, 0.16);',
	'gd-mark-4'      => 'color: var(--color-primary); background-color: rgba(0, 113, 227, 0.10);',
	'gd-rule-title'  => 'font-family: var(--font-display); font-weight: 600; font-size: 22px; color: var(--color-ink); letter-spacing: -0.015em; line-height: 1.2; margin: 0px;',

	/* ---------- Guide page: route rail + main column ---------- */
	'gd-layout'      => 'display: flex; flex-direction: row; gap: 72px; align-items: flex-start; padding: 0px; @media(--tablet){ gap: 40px; } @media(--mobile){ flex-direction: column; gap: 40px; }',
	'gd-faq'         => 'display: flex; flex-direction: column; padding: 0px; border-width: 1px 0px 0px 0px; border-style: solid; border-color: var(--color-hairline);',
	'gd-faq-item'    => 'display: flex; flex-direction: column; gap: 8px; padding: 22px 0px 22px 0px; border-width: 0px 0px 1px 0px; border-style: solid; border-color: var(--color-hairline);',
	'gd-faq-q'       => 'font-family: var(--font-display); font-weight: 600; font-size: 20px; color: var(--color-ink); letter-spacing: -0.015em; line-height: 1.3; margin: 0px;',
	'gd-rail'        => 'position: sticky; top: 110px; width: 260px; flex: 0 0 260px; display: flex; flex-direction: column; gap: 4px; padding: 0px; @media(--tablet){ width: 220px; flex: 0 0 220px; } @media(--mobile){ position: static; width: 100%; flex: 0 0 auto; padding: 20px 20px 16px 20px; background-color: var(--color-canvas-parchment); border-radius: 14px; }',
	'gd-rail-head'   => 'display: flex; flex-direction: row; justify-content: space-between; align-items: center; padding: 0px 0px 14px 0px; margin: 0px 0px 6px 0px; border-width: 0px 0px 2px 0px; border-style: solid; border-color: var(--color-ink);',
	'gd-rail-item'   => 'display: flex; flex-direction: row; gap: 12px; align-items: baseline; padding: 7px 0px 7px 0px;',
	'gd-rail-num'    => 'flex: 0 0 26px; font-family: var(--font-mono); font-size: 12px; color: var(--color-ink-muted-48); line-height: 1.5;',
	'gd-rail-link'   => 'font-family: var(--font-text); font-size: 14px; color: var(--color-ink-muted-80); letter-spacing: -0.01em; line-height: 1.45; &:hover { color: var(--color-primary); }',
	'gd-main'        => 'display: flex; flex-direction: column; gap: 24px; flex: 1 1 auto; min-width: 0px; max-width: 780px; padding: 0px;',
	'gd-intro'       => 'font-family: var(--font-display); font-weight: 400; font-size: clamp(22px, 1.9vw, 28px); color: var(--color-ink); letter-spacing: -0.015em; line-height: 1.4; @media(--mobile){ font-size: 20px; }',
	'gd-p'           => 'font-family: var(--font-text); font-size: 18px; color: var(--color-ink-muted-80); letter-spacing: -0.01em; line-height: 1.65; @media(--mobile){ font-size: 17px; line-height: 1.6; }',
	/* Part header: mono label over a large heading, ruled in ink. */
	'gd-part'        => 'display: flex; flex-direction: column; gap: 12px; padding: 28px 0px 0px 0px; margin: 48px 0px 4px 0px; border-width: 2px 0px 0px 0px; border-style: solid; border-color: var(--color-ink); @media(--mobile){ margin: 28px 0px 0px 0px; padding: 20px 0px 0px 0px; }',
	'gd-part-label'  => 'font-family: var(--font-mono); font-size: 12px; color: var(--color-primary); letter-spacing: 0.14em; text-transform: uppercase; line-height: 1.2;',
	'gd-part-title'  => 'font-family: var(--font-display); font-weight: 600; font-size: clamp(28px, 2.8vw, 40px); color: var(--color-ink); letter-spacing: -0.025em; line-height: 1.1; margin: 0px; @media(--mobile){ font-size: 26px; }',
	'gd-sub'         => 'font-family: var(--font-display); font-weight: 600; font-size: 22px; color: var(--color-ink); letter-spacing: -0.015em; line-height: 1.25; margin: 16px 0px 0px 0px;',
	/* Step: number badge + content, joined by a rail line. */
	'gd-step'        => 'display: grid; grid-template-columns: 64px 1fr; gap: 20px; padding: 0px 0px 8px 0px; @media(--mobile){ grid-template-columns: 48px 1fr; gap: 14px; }',
	'gd-step-badge'  => 'width: 64px; height: 36px; display: flex; align-items: center; justify-content: center; font-family: var(--font-mono); font-size: 14px; font-weight: 600; color: var(--color-on-dark); line-height: 1; background-color: var(--color-ink); border-radius: 999px; @media(--mobile){ width: 48px; height: 30px; font-size: 12px; }',
	'gd-step-body'   => 'display: flex; flex-direction: column; gap: 16px; min-width: 0px; padding: 2px 0px 28px 0px; border-width: 0px 0px 1px 0px; border-style: solid; border-color: var(--color-hairline);',
	'gd-step-title'  => 'font-family: var(--font-display); font-weight: 600; font-size: 22px; color: var(--color-ink); letter-spacing: -0.015em; line-height: 1.3; margin: 4px 0px 0px 0px; @media(--mobile){ font-size: 19px; margin: 2px 0px 0px 0px; }',
	'gd-step-p'      => 'font-family: var(--font-text); font-size: 17px; color: var(--color-ink-muted-80); letter-spacing: -0.01em; line-height: 1.6; @media(--mobile){ font-size: 16px; }',
	/* Boxes. */
	'gd-check'       => 'display: flex; flex-direction: column; gap: 8px; padding: 16px 20px 16px 20px; background-color: rgba(52, 199, 89, 0.09); border-width: 1px; border-style: solid; border-color: rgba(52, 199, 89, 0.45); border-radius: 12px;',
	'gd-check-k'     => 'font-family: var(--font-text); font-size: 12px; font-weight: 700; color: #1d7a3a; letter-spacing: 0.12em; text-transform: uppercase; line-height: 1.2;',
	'gd-rec'         => 'display: flex; flex-direction: column; gap: 8px; padding: 16px 20px 16px 20px; background-color: rgba(0, 113, 227, 0.06); border-width: 0px 0px 0px 4px; border-style: solid; border-color: var(--color-primary); border-radius: 0px 12px 12px 0px;',
	'gd-rec-k'       => 'font-family: var(--font-text); font-size: 12px; font-weight: 700; color: var(--color-primary); letter-spacing: 0.12em; text-transform: uppercase; line-height: 1.2;',
	'gd-dont'        => 'display: flex; flex-direction: column; gap: 8px; padding: 16px 20px 16px 20px; background-color: rgba(255, 159, 10, 0.10); border-width: 0px 0px 0px 4px; border-style: solid; border-color: #c77700; border-radius: 0px 12px 12px 0px;',
	'gd-dont-k'      => 'font-family: var(--font-text); font-size: 12px; font-weight: 700; color: #9a5b00; letter-spacing: 0.12em; text-transform: uppercase; line-height: 1.2;',
	'gd-box-p'       => 'font-family: var(--font-text); font-size: 16px; color: var(--color-ink); letter-spacing: -0.01em; line-height: 1.55;',
	'gd-prompt'      => 'display: flex; flex-direction: column; gap: 12px; padding: 20px 22px 22px 22px; background-color: var(--color-surface-black); border-radius: 14px;',
	'gd-prompt-k'    => 'font-family: var(--font-text); font-size: 11px; color: var(--color-body-muted); letter-spacing: 0.14em; text-transform: uppercase; line-height: 1.2;',
	'gd-prompt-text' => 'font-family: var(--font-mono); font-size: 15px; color: var(--color-on-dark); line-height: 1.65; @media(--mobile){ font-size: 14px; }',
	/* Kit list (Before you start). */
	'gd-kit'         => 'display: grid; grid-template-columns: repeat(2, 1fr); grid-template-rows: auto; gap: 0px; padding: 0px; border-width: 1px 0px 0px 0px; border-style: solid; border-color: var(--color-hairline); @media(--mobile){ grid-template-columns: 1fr; }',
	'gd-kit-item'    => 'display: grid; grid-template-columns: 28px 1fr; gap: 10px; padding: 18px 20px 18px 0px; border-width: 0px 0px 1px 0px; border-style: solid; border-color: var(--color-hairline); @media(--mobile){ padding: 16px 0px 16px 0px; }',
	'gd-kit-mark'    => 'font-family: var(--font-text); font-size: 16px; font-weight: 700; color: var(--color-status-live); line-height: 1.5;',
	'gd-kit-body'    => 'display: flex; flex-direction: column; gap: 4px; min-width: 0px; padding: 0px;',
	'gd-kit-title'   => 'font-family: var(--font-text); font-size: 16px; font-weight: 600; color: var(--color-ink); line-height: 1.45;',
	'gd-kit-text'    => 'font-family: var(--font-text); font-size: 15px; color: var(--color-ink-muted-80); line-height: 1.55;',
	/* Three-column fix-it table (stacks into labelled cards on mobile). */
	'gd-thr-3'       => 'display: grid; grid-template-columns: 1fr 1fr 1.3fr; column-gap: 20px; padding: 10px 0px 10px 0px; border-width: 0px 0px 2px 0px; border-style: solid; border-color: var(--color-ink); @media(--mobile){ display: none; }',
	'gd-tr-3'        => 'display: grid; grid-template-columns: 1fr 1fr 1.3fr; column-gap: 20px; padding: 14px 0px 14px 0px; border-width: 0px 0px 1px 0px; border-style: solid; border-color: var(--color-hairline); @media(--mobile){ grid-template-columns: 1fr; gap: 10px; padding: 16px 0px 16px 0px; }',
	/* Final checklist. */
	'gd-list'        => 'display: flex; flex-direction: column; gap: 8px; padding: 0px;',
	'gd-li'          => 'display: grid; grid-template-columns: 22px 1fr; gap: 6px; padding: 0px;',
	'gd-li-mark'     => 'font-family: var(--font-text); font-size: 17px; font-weight: 700; color: var(--color-primary); line-height: 1.6;',
	'gd-checklist'   => 'display: flex; flex-direction: column; padding: 0px;',
	'gd-tick'        => 'display: grid; grid-template-columns: 36px 1fr; gap: 12px; padding: 16px 0px 16px 0px; border-width: 0px 0px 1px 0px; border-style: solid; border-color: var(--color-hairline);',
	'gd-tick-box'    => 'width: 22px; height: 22px; margin: 3px 0px 0px 0px; border-width: 2px; border-style: solid; border-color: var(--color-ink); border-radius: 6px;',
	/* Level up: next-step cards. */
	'gd-next'        => 'display: grid; grid-template-columns: repeat(2, 1fr); grid-template-rows: auto; gap: 16px; padding: 0px; @media(--mobile){ grid-template-columns: 1fr; }',
	'gd-next-card'   => 'display: flex; flex-direction: column; gap: 10px; padding: 22px 22px 22px 22px; border-width: 1px; border-style: solid; border-color: var(--color-hairline); border-radius: 14px;',
	'gd-next-num'    => 'font-family: var(--font-mono); font-size: 12px; color: var(--color-primary); letter-spacing: 0.12em; line-height: 1.2;',
	'gd-next-title'  => 'font-family: var(--font-display); font-weight: 600; font-size: 19px; color: var(--color-ink); letter-spacing: -0.01em; line-height: 1.3; margin: 0px;',
	/* End of guide: "Done" band. */
	'gd-done'        => 'display: flex; flex-direction: column; gap: 12px; padding: 28px 28px 28px 28px; margin: 40px 0px 0px 0px; background-color: var(--color-canvas-parchment); border-radius: 16px; @media(--mobile){ padding: 22px 20px 22px 20px; }',
	'gd-done-title'  => 'font-family: var(--font-display); font-weight: 600; font-size: 24px; color: var(--color-ink); letter-spacing: -0.015em; line-height: 1.25; margin: 0px;',
	'gd-done-links'  => 'display: flex; flex-direction: row; flex-wrap: wrap; gap: 24px; padding: 4px 0px 0px 0px;',

	/* Hub library (/guides/): topic cards (native v4 tabs) and a three-across grid of guide cards with a
	   banner on top. justify-content: flex-start on gh-topics overrides e-tabs-menu's default centring, which
	   pushed the first card out of view in the mobile scroller. */

	'gh-tabs'       => 'display: flex; flex-direction: column; gap: 28px; padding: 0px; @media(--mobile){ gap: 20px; }',

	/* Topic cards (e-tab). justify-content: flex-start overrides e-tabs-menu's default centring, which pushed the
	   first card out of view in the mobile scroller. */
	/* Topic cards (e-tab). The label paragraph holds <strong>Topic</strong><br>count. */
	'gh-topics'     => 'display: grid; grid-template-columns: repeat(5, 1fr); justify-content: flex-start; gap: 12px; padding: 0px; @media(--tablet){ grid-template-columns: repeat(3, 1fr); } @media(--mobile){ display: flex; flex-direction: row; flex-wrap: nowrap; justify-content: flex-start; overflow: auto; gap: 10px; padding: 0px 0px 4px 0px; }',
	'gh-topic'      => 'width: auto; min-width: 0px; cursor: pointer; padding: 18px 20px 18px 20px; border-width: 1px; border-style: solid; border-color: var(--color-hairline); border-radius: 14px; background-color: var(--color-canvas); color: var(--color-ink-muted-80); font-family: var(--font-mono); font-size: 12px; line-height: 1.5; letter-spacing: 0.04em; text-align: left; transition: border-color 0.2s, background-color 0.2s, color 0.2s; &:hover { border-color: var(--color-ink); } &.e--selected { background-color: var(--color-surface-black); border-color: var(--color-surface-black); color: var(--color-on-dark); } @media(--mobile){ flex-shrink: 0; padding: 12px 16px 12px 16px; border-radius: 12px; }',
	'gh-topic-label'=> 'margin: 0px; font-family: var(--font-mono); font-size: 12px; line-height: 1.6; letter-spacing: 0.04em; color: inherit;',

	/* Guide grid: three across on desktop, two on tablet; compact rows on mobile. */
	'gh-grid'       => 'display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; padding: 0px; @media(--tablet){ grid-template-columns: repeat(2, 1fr); } @media(--mobile){ grid-template-columns: 1fr; gap: 12px; }',
	'gh-card'       => 'display: flex; flex-direction: column; min-width: 0px; padding: 0px; overflow: hidden; background-color: var(--color-canvas); border-width: 1px; border-style: solid; border-color: var(--color-hairline); border-radius: 16px; transition: border-color 0.2s, transform 0.2s; &:hover { border-color: var(--color-ink); transform: translateY(-2px); } @media(--mobile){ display: grid; grid-template-columns: 104px 1fr; align-items: center; gap: 14px; padding: 10px; border-radius: 14px; }',
	'gh-card-img'   => 'display: block; width: 100%; max-width: 100%; height: auto; aspect-ratio: 16 / 10; object-fit: cover; border-radius: 0px; @media(--mobile){ aspect-ratio: 1 / 1; object-position: 100% 50%; border-radius: 10px; }',
	'gh-card-body'  => 'display: flex; flex-direction: column; flex-grow: 1; gap: 8px; min-width: 0px; padding: 18px 20px 20px 20px; @media(--mobile){ gap: 6px; padding: 0px; }',
	'gh-card-title' => 'margin: 0px; font-family: var(--font-display); font-weight: 600; font-size: 20px; line-height: 1.22; letter-spacing: -0.015em; color: var(--color-ink); @media(--mobile){ font-size: 16px; }',
	'gh-card-meta'  => 'margin: 0px; font-family: var(--font-mono); font-size: 12px; line-height: 1.5; color: var(--color-ink-muted-48);',
	'gh-card-go'    => 'display: inline-flex; align-self: flex-start; align-items: center; gap: 6px; margin: 10px 0px 0px 0px; padding: 11px 18px 11px 18px; border-radius: 999px; background-color: var(--color-surface-black); font-family: var(--font-text); font-weight: 600; font-size: 14px; line-height: 1.2; color: var(--color-on-dark); transition: background-color 0.2s; &:hover { background-color: var(--color-primary); } @media(--mobile){ display: none; }',

	/* "Next guide" card: fills the empty slot in every topic and links to the request form. */
	'gh-card-soon'  => 'display: flex; flex-direction: column; justify-content: center; gap: 10px; min-width: 0px; min-height: 260px; padding: 24px; border-width: 1px; border-style: dashed; border-color: var(--color-ink-muted-48); border-radius: 16px; transition: border-color 0.2s; &:hover { border-color: var(--color-ink); } @media(--mobile){ min-height: 0px; padding: 18px; border-radius: 14px; }',
	'gh-soon-title' => 'margin: 0px; font-family: var(--font-display); font-weight: 600; font-size: 20px; line-height: 1.22; letter-spacing: -0.015em; color: var(--color-ink); @media(--mobile){ font-size: 16px; }',
	'gh-soon-text'  => 'margin: 0px; font-family: var(--font-text); font-size: 14px; line-height: 1.5; color: var(--color-ink-muted-80);',
);
