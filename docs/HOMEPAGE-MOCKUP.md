# Homepage Mockup — Living Stage 2a Notes

- **Branch:** `stage-2/homepage`
- **Design Direction:** Warm Organic Light ONLY (`#FBF9F5` Warm Alabaster, `#F3F0E9` Soft Ivory, `#FFFFFF` elevated cards, `#111318` ink, `#007BFF` SmartMerchant Blue 10% accent). No dark theme.
- **Typography:** `Plus Jakarta Sans` (`600`, `700`) + `Manrope` (`400`, `500`, `600`).
- **Elementor Target:** Unmodified Hello Elementor + Elementor Free + `smartmerchant-companion` plugin.

## Section 1 — Slim Nav & Direction A Full-Bleed Architectural Hardware Hero
- **Navigation:** Ultra-minimal slim 3-column Warm Alabaster bar (`1280px` max-width, `74px` height, crisp hairline border) with cropped 500px storefront icon (`smartmerchant-icon.png`), 4 centered links (`Solutions`, `About`, `FAQ`, `Contact`), 1 dark Signature Pill WhatsApp CTA (plus a compact 1-tap `WhatsApp` pill visible in the mobile header `<=900px` beside the 44px menu toggle), and keyboard-accessible drawer (`aria-label` toggle + `Escape` focus restore).
- **Hero (`min-height: 100svh`, Square / Stripe Terminal architectural daylight editorial style):**
  - Full-bleed natural-daylight photograph (`assets/hero-bluetap-editorial.jpg`, `1344×756`) starting cleanly below the `74px` header (`top: 74px`) with a right-anchored left-feathered rule on wide/short laptops (`min-aspect-ratio: 16/10`) so the BlueTap EPOS360 never clips vertically.
  - Strictly 3-element left editorial block: H1 (`Smarter payments, announced instantly.`, `-0.03em` tracking, `1.04` leading), 1 plain sentence naming **Touch 'n Go, MAE & BlueTap** + DuitNow QR Soundboxes, 1 WCAG AA SmartMerchant Cobalt Blue (`#0066DB`, `5.35:1`) Signature Pill CTA (`Explore Solutions →`), plus `0.78` opacity `SCROLL` cue.
  - Native 1:1 Elementor Free mapping (native Container + Image widget + Flexbox Column; wide-laptop mask and `elementor-editor-active` override live in `smartmerchant-companion` CSS).
- **Gate 2 Client Sign-Off Notes (from PM Review):**
  - Confirm client approval on the editorialized BlueTap screen (`Tap to Pay` UI) and convert `hero-bluetap-editorial.jpg` to WebP before Stage 4 packaging.
  - Confirm client approval on shortened `Smart Merchant` header wordmark vs. legacy `Smart Merchant Solutions`.
  - Gate 3: wire header `#solutions`, `#about`, `#contact` anchors to Option A multi-page routes once inner pages are built.
- **Motion Table:**
  - Background photo gentle settle (`scale(1.035 -> 1.0)`, `900ms cubic-bezier(0.23, 1, 0.32, 1)`).
  - Beat stagger (`0ms → 80ms → 170ms → 240ms`), `460ms cubic-bezier(0.23, 1, 0.32, 1)`, GPU-only `opacity` + `translateY(16px -> 0)`, full `prefers-reduced-motion` compliance.

## Section 2 — Company Profile & Metrics (Option C: Centered Statement + Open Hairline Rows)
- **Layout:** Centered monumental statement (`Trusted across 40,000+ Malaysian counters.`) + concise lead sentence on Warm Alabaster `#FBF9F5`, above a centered 4-column hairline metric strip (`20,000+ Shopee`, `10,000+ TikTok`, `10,000+ Project`, `5 ★ Rating by 10,000+ users`), followed by two open flush-left hairline rows (`Vision`, `Mission`) and a clean closing action row (`Get in touch →`).
- **Elementor Free 1:1 Mapping:** Native centered Flexbox block + 4-col Grid + 2-col Flex rows — zero custom widgets required.
- **Motion:** Native `IntersectionObserver` gentle rise (`opacity` + `translateY(16px -> 0)`, `500ms ease-out`, `70ms` stagger, `body.elementor-editor-active` & `prefers-reduced-motion` safe).
- **Gate 2 Verification Flag:** All 4 metrics (`40,000+`, `20,000+ Shopee`, `10,000+ TikTok`, `10,000+ Project`, `5 ★ Rating by 10,000+ users`) are included per Gate 1 mockup approval and remain flagged for client verification prior to live launch.

## Section 3 — Our Solutions (Option C — Interactive Split List + Sticky Studio Preview)
- **Layout:** Asymmetric `5fr / 7fr` split on Warm Alabaster `#FBF9F5`. Left column holds 6 flush-left open hairline rows (`BlueTap EPOS360`, `Touch 'n Go GO Soundbox`, `MAE Soundbox`, `Touch 'n Go Lite Soundbox`, `Pocket Soundbox`, `1NCE SIM Card`) with zero card clutter and arrow-key accessibility; right column is a sticky Soft Ivory (`#F3F0E9`, `28px` radius) studio preview stage displaying the active device cutout, polished copy, 3-column spec ledger (`Connectivity`, `Settlement`, `Best For`), and dynamic pre-filled WhatsApp CTA (`#0066DB`).
- **Unified Transparent Studio Assets (`RGBA` PNG):** `bluetap-cutout.png`, `tng-go-cutout.png`, `mae-cutout.png`, `tng-lite-cutout.png`, `pocket-cutout.png`, and `1nce-sim-cutout.png` — flagged for client hardware-accuracy sign-off at Gate 2.
- **Elementor Free Mapping:** Maps cleanly to a single lightweight widget (`SmartMerchant Hardware Showcase`) inside `smartmerchant-companion` with full repeater controls (name, category, image, description, connectivity, settlement, best-for, WhatsApp text).

## Section 4 — Services & Why Smart Merchant (Option B — Approved)
- **Layout:** Asymmetric `5fr / 7fr` split pairing the warm counter photo (`hero-bluetap-editorial.jpg`, `rounded-3xl`, `scale(1.00)` hover) with a clean 3-item single-open hairline accordion (`Fraud Prevention Tools`, `Point of Sale Systems`, `Customer Support`) with minimal cobalt stroke icons, above a full-width 4-column open hairline Why Us strip (`Expertise`, `Innovation`, `Transparency`, `Customer-Centric`) collapsing cleanly to `2×2` at `≤1024px` and `1×4` at `≤640px`.
- **Elementor Free 1:1 Mapping:** Native 2-column Flex container + native Image widget + native Elementor Accordion widget + 4-column Grid container — zero custom widgets required.

## Section 5 — FAQ (Option B: Centered Single-Column Monograph — Approved)
- **Layout:** Centered `820px` reading column on Soft Ivory (`#F3F0E9`) providing a calm vertical cadence reset after two split sections (`Solutions` and `Services`). Contains the centered heading (`Common questions.`), 1-line merchant subhead, 6 hairline-divided single-open accordion rows covering all verified FAQ answers (TnG compatibility, 2 settlement methods, Wi-Fi vs. 4G SIM, MAE QRPayBiz requirement, 12-month warranty with Gate 1 grammar polish, and Malay/English/Chinese voice languages), and a quiet centered WhatsApp follow-up link below.
- **Elementor Free 1:1 Mapping:** 100% native Elementor Free (`Container` + `Heading` + `Text Editor` + `Accordion` widget) — zero custom widgets required.

## Section 6 — Split Guided Contact & Monumental Footer (Option A — Approved)
- **Layout:** Asymmetric `5fr / 7fr` split on Warm Alabaster (`#FBF9F5`) pairing direct Shah Alam office details (clickable `tel:+60199072928`, `tel:+60127992528`, `mailto:contact@smartmerchant.com.my`, Bukit Rimau address, and Smart Merchant Agent Network note) with a Soft Ivory (`#F3F0E9`, `28px` radius) tap-to-select guided WhatsApp builder (`BlueTap EPOS360`, `Touch 'n Go Soundbox`, `MAE Soundbox`, `1NCE IoT SIM`, `Become an Agent` + optional shop/city field + live message preview + Cobalt `#0066DB` CTA). Replaces the legacy 6-field + captcha Contact Us wall.
- **Monumental Footer:** Warm Organic Light 4-column directory (`Smart Merchant`, `Explore`, `Shah Alam Office`, `Follow` with verified Facebook, YouTube, TikTok, WhatsApp links) anchored by an edge-to-edge architectural `SMART MERCHANT` wordmark and baseline (`Legal Notice`, `Privacy Policy` wired to inner pages in Stage 2b).
- **Elementor Free Mapping:** Maps cleanly to a lightweight `SmartMerchant Guided Contact` widget + global footer template inside `smartmerchant-companion`.
