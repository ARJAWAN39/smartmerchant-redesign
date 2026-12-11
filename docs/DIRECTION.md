# Smart Merchant Solutions — Stage 1 Design Direction & Product Brief (Gate 1 Approved)

## 1. Product Brief
- **Client:** Smart Merchant Solutions (`https://smartmerchant.com.my/` — strictly **read-only / never touch**)
- **Business:** Malaysian merchant payment hardware & DuitNow QR Soundbox distributor (Touch 'n Go Soundboxes, BlueTap EPOS360 terminal, MAE Soundbox, 1NCE IoT SIM) + Merchant Agent Network, based in Bukit Rimau, Shah Alam, Selangor.
- **Audience:** Malaysian retail shops, cafés, F&B stalls, pasar malam/mobile sellers, SMEs, and prospective distribution agents.
- **Primary Conversion Actions:**
  1. Direct WhatsApp inquiry (`https://wa.me/60127992528`) with pre-selected product/intent.
  2. Explore Soundbox / Terminal hardware lineup and FAQ clarity (settlement, Wi-Fi/4G SIM, warranty, languages).
  3. Merchant Agent Network onboarding inquiries.

---

## 2. Approved Sitemap (Option A — Focused Multi-Page)

1. `/` **Home** — Breathable editorial overview (Navigation + Full-Bleed Hero, Company Story & Metrics, Featured Hardware Showcase with quick-spec drawer, Services & Why Us hairline rows, FAQ accordion, Guided Tap-to-Select Contact + WhatsApp handoff, Monumental Footer).
2. `/solutions/` **Solutions** — Dedicated hardware catalog holding every product spec, connectivity detail, and settlement breakdown cleanly without cramming the homepage.
3. `/about/` **About & Agents** — Company Profile, Vision, Mission, milestone metrics, and Smart Merchant Agent Network recruitment.
4. `/contact/` **Contact** — Guided tap-to-select contact + direct WhatsApp handoff + Shah Alam office details & clickable phone links.
5. `/legal-notice/` & `/privacy/` — Clean legal & privacy pages (flagging PDPA replacement before production launch).

---

## 3. Visual Direction (`/signature-design-taste` + `/elementorize`)

### Surface Mode (Warm Organic Light ONLY — No Dark Theme)
- **Single Mode — Mode B: Warm Organic Light (B2B Business Standard):**
  - Canvas (60%): Warm Alabaster `#FBF9F5` / Soft Ivory `#F3F0E9`
  - Elevated Cards: Crisp White `#FFFFFF` with soft diffuse daylight shadow (`0 20px 50px rgba(17,19,24,0.04)`) and warm hairline (`rgba(17,19,24,0.07)`)
  - Primary Ink / Framing (30%): Deep Charcoal `#111318` + Muted Slate `#525866`
- **No Dark Theme & No Theme Toggle:** Strictly light-mode corporate presentation per Gate 1 approval.

### 60-30-10 Brand Color (Honoring SmartMerchant Brand Blue at 10% Accent)
- **Accent (10%):** SmartMerchant Brand Blue **`#007BFF`** (hover/pressed `#0062CC`, soft tint `#EAF3FF` for subtle active pills/chips only) — honoring the existing logo & brand identity with disciplined editorial restraint instead of giant skewed blue blocks.
- **Zero AI-Slop:** No purple gradients, no yellow glow blobs, no fading CSS grids, no fake macOS window bars, no decorative bullet dots, no emojis-as-icons.

### Typography (Purely Modern Grotesque — Zero Serifs, Zero Italics)
- **Font Pairing:** `Plus Jakarta Sans` (Display / Headings, weights `600` & `700`, tight tracking `-0.03em`, leading `1.04`) + `Manrope` (Body & UI, weights `400` & `500`).
- **Strict Type Scale:** Max 4 sizes, max 2 weights per font, `text-wrap: balance`, zero orphan words, crisp refined button/card scale.
- **Copy Policy (Gate 1 Approved):** Keep all factual client content from `CONTENT-INVENTORY.md`, fixing obvious casing/grammar typos (`Smart Merchant Solutions`, `Mission`, `Pocket Soundbox`, `supports Wi-Fi and SIM card network`) and updating the outdated `June 2026` Bluetap note. Include all 4 metrics for the mockup while flagging them for client confirmation prior to live launch.

### Geometry & Spacing
- Single 8px HIG spacing grid; generous section whitespace.
- Pill buttons (`rounded-full`) with circular `→` / `↗` badge and `~100ms` `pointerdown` tactile press (`scale(0.97)`).
- Soft nested radii (`24px` outer containers, optically balanced `16px` inner panels — zero 90° corners).

### Top of Page (Navigation & Hero)
- **Navigation:** Ultra-minimal slim floating bar (existing SmartMerchant logo cleanly framed, 4 concise links `Solutions`, `About`, `FAQ`, `Contact`, and 1 Signature Pill CTA `WhatsApp Us →`) that morphs cleanly into a smooth mobile drawer.
- **Hero:** Full-bleed (`100vw × 100svh`) industry-fit hardware showcase (exact wireframe chosen by user before Stage 2a build), **1 concise sentence**, **1 Signature Pill CTA**, quiet `SCROLL` cue. Zero skewed blue overlays, zero hero stat strips, zero double CTAs, zero mouse-tilt jitter.

### Media & Broken Assets (Gate 1 Approved)
- **Logo & Product Photos:** Reuse existing SmartMerchant logo and product photos (saved locally inside `mockup/assets/` for reliability, replacing the garbled AI hero composite).
- **Broken `.MOV` Videos:** Omitted so there are zero broken media players.

### Motion System
- One snappy `ease-out` curve (`cubic-bezier(0.23, 1, 0.32, 1)`), beat-by-beat staggers (`0.00s → 0.08s → 0.17s`), rock-solid media hover (`scale(1.00)`), native `IntersectionObserver` + CSS/WAAPI in the shipped Elementor companion plugin (zero GSAP licensing conflicts), `prefers-reduced-motion` compliant, and editor-safe (`body.elementor-editor-active`).

---

## 4. Elementorize Compatibility Plan (Elementor Free)
- **Theme:** Unmodified **Hello Elementor**
- **Local Build Environment:** **EnvKit** (Nginx 1.28, PHP 8.5.12, MariaDB, WP-CLI 3.0.1)
- **Elementor Tier:** **Elementor Free** (no Elementor Pro or PRO Elements required)
- **Companion Plugin (`smartmerchant-companion`):** Single minimal GPL plugin handling:
  - Clean minimal Header & Footer markup/hooks on Hello Elementor (since Theme Builder requires Pro)
  - Hardware variant switcher & quick-spec drawer widget
  - Guided tap-to-select WhatsApp / inquiry form widget (since Elementor Form widget requires Pro)
  - Editor-safe scroll reveal & micro-interaction styles/scripts
- Every page heading, text block, container grid, image, accordion, and button uses **native Elementor Free containers & widgets**.

