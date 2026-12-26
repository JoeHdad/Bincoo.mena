---
name: Bincoo MENA
description: The official home of Bincoo smart coffee machines in the Middle East & North Africa.
colors:
  roastery-ivory: "#F5F2EC"
  linen: "#ECE7DE"
  paper-white: "#FFFFFF"
  cream-veil: "#FAF8F4"
  espresso-ink: "#15130F"
  roast-brown: "#39352E"
  ash-taupe: "#6E675C"
  studio-tile: "#F2EFEA"
  bincoo-crimson: "#E51F4D"
  bincoo-crimson-text: "#C8173F"
  bincoo-navy: "#004097"
  whatsapp-green: "#1A7F45"
  whatsapp-deep: "#156B3A"
  night-roast: "#0B0A09"
  night-roast-2: "#13110F"
  night-surface: "#171512"
  night-surface-2: "#1D1A16"
  night-ink: "#F4F0E8"
  night-ink-2: "#D9D2C6"
  night-muted: "#A0988B"
  night-crimson: "#F0365F"
typography:
  display:
    fontFamily: "Fraunces, Times New Roman, serif"
    fontSize: "clamp(2.8rem, 7.4vw, 6.6rem)"
    fontWeight: 400
    lineHeight: 1.04
    letterSpacing: "-0.02em"
    fontVariation: "\"opsz\" 144"
  headline:
    fontFamily: "Fraunces, Times New Roman, serif"
    fontSize: "clamp(2.2rem, 5vw, 4.2rem)"
    fontWeight: 400
    lineHeight: 1.04
    letterSpacing: "-0.02em"
  title:
    fontFamily: "Fraunces, Times New Roman, serif"
    fontSize: "clamp(1.4rem, 2.2vw, 1.9rem)"
    fontWeight: 400
    lineHeight: 1.15
  body:
    fontFamily: "Manrope, system-ui, sans-serif"
    fontSize: "16px"
    fontWeight: 400
    lineHeight: 1.6
  lead:
    fontFamily: "Manrope, system-ui, sans-serif"
    fontSize: "clamp(1.05rem, 1.4vw, 1.25rem)"
    fontWeight: 400
    lineHeight: 1.65
  label:
    fontFamily: "Manrope, system-ui, sans-serif"
    fontSize: "0.75rem"
    fontWeight: 700
    letterSpacing: "0.1em"
rounded:
  sm: "10px"
  md: "18px"
  lg: "28px"
  pill: "999px"
spacing:
  gutter: "clamp(16px, 4vw, 48px)"
  section: "clamp(80px, 12vw, 160px)"
  section-tight: "clamp(56px, 8vw, 100px)"
  max: "1320px"
components:
  button-primary:
    backgroundColor: "{colors.espresso-ink}"
    textColor: "{colors.roastery-ivory}"
    rounded: "{rounded.pill}"
    padding: "0 26px"
    height: "52px"
  button-primary-hover:
    backgroundColor: "{colors.bincoo-crimson}"
    textColor: "{colors.paper-white}"
  button-ghost:
    backgroundColor: "transparent"
    textColor: "{colors.espresso-ink}"
    rounded: "{rounded.pill}"
    padding: "0 26px"
    height: "52px"
  button-whatsapp:
    backgroundColor: "{colors.whatsapp-green}"
    textColor: "{colors.paper-white}"
    rounded: "{rounded.pill}"
    height: "52px"
  product-card:
    backgroundColor: "{colors.paper-white}"
    rounded: "{rounded.lg}"
  product-tile:
    backgroundColor: "{colors.studio-tile}"
  input:
    backgroundColor: "{colors.cream-veil}"
    textColor: "{colors.espresso-ink}"
    rounded: "12px"
    padding: "14px 16px"
    height: "52px"
  option-pill:
    rounded: "{rounded.pill}"
    padding: "0 18px 0 12px"
    height: "46px"
---

# Design System: Bincoo MENA

## Overview

**Creative North Star: open decision.** The client has not chosen a named metaphor yet. Candidates offered: "The Showroom Counter", "The Specialty Bar", "The Trade Catalogue". Until one is chosen, the confirmed mood below is the bar every change is measured against.

The site should feel **premium and calm**: a quiet editorial frame in warm ivory and espresso black, with the machines as the subject. A variable serif (Fraunces) carries headlines with an italic accent word, a clean geometric sans (Manrope) carries everything else, and Bincoo crimson is used sparingly as the one active color. Product photos sit on light "studio tiles" in both themes, so a machine always looks like it is on a showroom counter. Motion is slow, eased and reveal-based, never bouncy.

Confirmed rejections: it must never look like a **discount or deals store** (sale badges, countdowns, loud price callouts), a **SaaS product site** (purple–blue gradients, icon-tile grids, glassy dashboards) or a **neon tech aesthetic** (black with glowing accents, gamer energy).

**Key Characteristics:**
- Warm ivory light theme and deep roast dark theme, switched by a toggle and remembered.
- Serif display headlines with one italic accent phrase; sans body text.
- Products on light studio tiles with `mix-blend-mode: multiply`, in both themes.
- One accent color (Bincoo crimson); WhatsApp green only on WhatsApp actions.
- No small labels or decorative numerals above headings; context follows the heading.
- Generous section spacing and quiet motion: the hero slider and scroll reveals only, with reduced-motion support.

## Colors

A warm, low-saturation neutral palette of ivory, linen and espresso, with a single crimson accent taken from the Bincoo logo.

### Primary
- **Bincoo Crimson** (#E51F4D; #F0365F in dark): the only accent. Used for the button hover fill, active slider progress, step dots, tick marks, rules and focus rings. Never used for large fills or body text.
- **Crimson Text** (#C8173F in light; #F0365F in dark, token `--accent-text`): the same crimson darkened for small text (required marks, errors, spec-band labels, links in chat). 5.1:1 on ivory and 4.7:1 on linen; the bright crimson fails AA as small text.
- **Bincoo Navy** (#004097): reserved for the Bincoo logo script in the light theme. Not used in UI.

### Neutral
- **Roastery Ivory** (#F5F2EC): light page background.
- **Linen** (#ECE7DE): alternate section background (`.section--alt`).
- **Paper White** (#FFFFFF) / **Cream Veil** (#FAF8F4): cards and form fields.
- **Studio Tile** (#F2EFEA; #EEEBE5 in dark): the light surface behind every product cutout, in both themes.
- **Espresso Ink** (#15130F): text and primary buttons in the light theme.
- **Roast Brown** (#39352E): secondary text and lead paragraphs.
- **Ash Taupe** (#6E675C): muted text, captions and labels.
- **Night Roast** (#0B0A09 / #13110F) with **Night Surface** (#171512 / #1D1A16) and **Night Ink** (#F4F0E8): the dark theme's background, surfaces and text.
- Lines are ink at 12% (`--line`) and 22% (`--line-strong`) opacity.

### Functional
- **WhatsApp Green** (#1A7F45, hover #156B3A, tokens `--wa` / `--wa-deep`): every WhatsApp action and nothing else. White text reaches 5.0:1.

### Named Rules
**The One Accent Rule.** Crimson is the only chromatic accent in the interface. If a second color starts to carry meaning, it is wrong.
**The Studio Tile Rule.** Product cutouts always sit on Studio Tile with `mix-blend-mode: multiply`, in light and dark themes alike. Never place a white-background cutout directly on a dark surface.

## Typography

**Display font:** Fraunces (variable, optical size 144 for headlines), fallback Times New Roman. Soft, editorial and warm; the italic light (300) is used for accent phrases, big outlined numerals and pull quotes.
**Body font:** Manrope (400–800), fallback system-ui. Clean and geometric for body, UI and labels.

### Hierarchy
- **Display** (Fraunces 400, clamp(2.8rem, 7.4vw, 6.6rem), line-height 1.04, -0.02em): the hero headline only.
- **Headline** (Fraunces 400, clamp(2.2rem, 5vw, 4.2rem), 1.04): section titles, with one `<em>` accent phrase in italic 300.
- **Title** (Fraunces 400, clamp(1.4rem, 2.2vw, 1.9rem), 1.15): card and feature titles.
- **Lead** (Manrope 400, clamp(1.05rem, 1.4vw, 1.25rem), 1.65, max 58ch): intro paragraphs in Roast Brown.
- **Body** (Manrope 400, 16px, 1.6): running text.
- **Label** (Manrope 700, 0.75rem minimum, 0.1–0.14em tracking, uppercase): form field labels, spec and comparison row labels, card tags and the card category under a machine name. Never placed above a heading.

### Named Rules
**The One Italic Rule.** A headline gets at most one italic accent phrase. Two italics in one line flatten the hierarchy.
**The No Kicker Rule.** No eyebrow label or decorative numeral sits above a heading. Context goes after the heading (the machine type under a product title, the category under a card name) or into the copy. Numbers appear only where they carry a real sequence, as in "How it works".
**The 12px Floor.** No text below 0.75rem (12px), including tags, labels and footer headings.

## Layout

- Container: max 1320px, side gutter clamp(16px, 4vw, 48px), centered with `margin-inline: auto`.
- Section rhythm: clamp(80px, 12vw, 160px) vertical padding; tight sections clamp(56px, 8vw, 100px). Alternate sections switch to Linen.
- Section heads: a grid of eyebrow, headline and lead with a 22px gap, max 860px; "split" heads put the lead beside the headline from 900px up.
- Product grid: 3 columns, 2 below 1240px, 1 below 900px (max 560px wide).
- Breakpoints: 1240px, 1100px (nav collapses to the burger menu), 900px (two-column layouts stack), 600px (phone).
- Header: sticky, 76px tall (68px from 900px down); turns into blurred glass after scrolling and hides on scroll down.

## Elevation & Depth

Mostly flat: surfaces are separated by tone and hairlines (`box-shadow: 0 0 0 1px var(--line)`) rather than by shadow. Lift appears only on hover and on the main floating elements.

**Shadow Vocabulary**
- `--shadow-sm` (0 1px 2px ink/6%, 0 2px 8px ink/5%): small hover lift on contact rows.
- `--shadow-lg` (0 30px 80px -30px ink/28%, 0 12px 30px -18px ink/18%): hover state of cards, the hero tile, the inquiry form and the chat panel.
- Crimson glow (0 14px 30px -12px crimson/55%): primary button hover only.

A fixed film-grain overlay (opacity 0.035 light, 0.05 dark) adds a faint tactile texture over the whole page.

## Shapes

- Radii: 10px small, 18px for cards and rows, 28px for large tiles, cards and the form, 12px for inputs and thumbnails, fully round (999px) for buttons, pills and chips.
- Borders are drawn as inset box-shadows (1px hairlines), not CSS borders, so hover states can thicken them without layout shift.
- Circular marks: the "Exclusively through KUVANI" badge, the WhatsApp floating button and the chat avatar.

## Components

**Buttons.** Pill-shaped, 52px tall (42px small), Manrope 600. Primary is Espresso Ink with ivory text; on hover a crimson layer slides up from the bottom (0.55s, ease-out) and the arrow icon nudges 4px forward. Ghost buttons use a 1px inset line. WhatsApp buttons are green with a darker green hover layer. Active state scales to 0.98. Focus uses the global 2px crimson outline with a 3px offset.

**Product card.** White card, 28px radius, hairline edge. The top is a square Studio Tile with the cutout at 9% padding (multiply blend); on hover the card lifts 8px, gains `--shadow-lg`, and the image scales 1.06 and swaps to the alternate colour if there is one. Body: uppercase category label, Fraunces title, muted description, then a footer row with the reference price and colour swatches, then a "View details" button and a WhatsApp quote button.

**Spec chips.** Floating white pills over the hero tile, each with a 30px round icon (one crimson, the rest ink), drifting on a slow 7s float.

**Option pills.** On product pages, colour and configuration choices are 46px pills; the selected one gets a 2px ink inset ring.

**Inputs.** 52px fields with 12px radius, Cream Veil fill and a hairline; on focus the line turns ink with a 4px crimson-tinted halo. Invalid fields turn the line crimson and show a crimson message below.

**Navigation.** Text links with a crimson underline that draws in from the left on hover; the active page keeps it. Below 1100px a round burger opens a full-screen menu with large Fraunces links, and a round WhatsApp button (44px) stays in the header next to it.

**Product page on phones.** Name, machine type and price come before the gallery (4:3). Once the main buttons scroll above the screen, a full-width WhatsApp bar slides up from the bottom and the chat launcher moves above it.

**Buy dock (signature).** A surface plate (22px radius) overlapping the bottom of the hero tile, changing with the slider: machine name, price, colour swatches and the crimson "Buy now" button (crimson fill is reserved for buying; product cards use it too, with pickable colours) (#C8173F, white 5.8:1). Picking a colour swaps the photo and the cart link and holds the slider. The tile height follows the screen (`--tile-h`), so the dock is always on the first screen; below 900px the machine and dock come before the headline. Harmony shows "On request" and a WhatsApp button.

**Cart and checkout.** WooCommerce pages use the same tokens through `assets/css/shop.css`, loaded by `wordpress/bincoo-shop.php` (design only; no prices, orders or payment). Slim header with logo and WhatsApp, open form on the page background, one surface plate for the totals, crimson pill for the main action. Preview with `python tools/shop_preview.py`; it cannot place orders.

**Button labels.** One label per behaviour: "Shop now" (header) goes to the machine cards; "Find a distributor" always goes to the contact form; anything that opens WhatsApp says so ("Ask on WhatsApp") and is green.

**Chat assistant (signature).** A round launcher bottom-right (52px on phones, turning ivory over the dark footer) opens a panel with a crimson italic "B" avatar. Assistant messages are surface bubbles with a hairline; user messages are ink bubbles. Errors get a crimson-tinted edge and a WhatsApp fallback button.

## Do's and Don'ts

### Do:
- **Do** keep crimson (#E51F4D / #F0365F) as the only accent and use it in small doses.
- **Do** put every product cutout on Studio Tile (#F2EFEA) with `mix-blend-mode: multiply`, in both themes.
- **Do** write headlines in Fraunces with at most one italic accent phrase.
- **Do** use logical CSS properties (`margin-inline`, `padding-inline-start`, `inset-inline`) so the planned Arabic version can flip to right-to-left.
- **Do** keep motion slow and eased (`cubic-bezier(.16, 1, .3, 1)`), limited to the hero slider and scroll reveals, and disabled under `prefers-reduced-motion`.
- **Do** keep content visible by default: reveals hide content only after the script has taken charge (`.reveal-ready`), and the hero and preloader have CSS fail-safes.
- **Do** use `--accent-text` for any crimson text and `--wa` for every WhatsApp action.
- **Do** check every change in both the light and dark themes.

### Don't:
- **Don't** add sale badges, countdown timers, strikethrough prices or "limited offer" language; the site must never read as a deals store.
- **Don't** use purple–blue gradients, icon-tile feature grids or glassy dashboard cards (SaaS look).
- **Don't** use neon glows, black-with-glow accents or gamer styling (the distributor banner is a flat panel).
- **Don't** add marquees, floating or spinning ornaments, pulsing dots, scroll progress bars or scroll-jacking galleries; the brief is premium and calm.
- **Don't** put eyebrow labels or decorative numerals above headings.
- **Don't** invent testimonials, partner logos, distributor names or warranty claims.
- **Don't** use photos of people where a product photo will do.
- **Don't** hand-edit generated HTML; change `tools/build.py` and rebuild.
