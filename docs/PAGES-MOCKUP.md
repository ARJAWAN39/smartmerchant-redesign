# Inner Pages Mockup — Stage 2b Notes (Option A Multi-Page Sitemap)

- **Branch:** `stage-2/pages`
- **Design System:** Strictly inherits the Gate 2 approved Warm Organic Light system (`tokens.css`, `base.css`, `hero.css`, `sections.css`, `solutions.css`, `services.css`, `faq.css`, `contact.css`) plus one minimal shared inner-page stylesheet (`pages.css`).
- **Global Navigation Wiring:** Header, mobile drawer, and Monumental Footer across all 6 HTML pages (`index.html`, `solutions.html`, `about.html`, `contact.html`, `legal-notice.html`, `privacy.html`) link to real multi-page routes with `aria-current="page"` active states and zero dead `href="#"` placeholders.

## Pages Built & Verified

1. **`solutions.html` (`/solutions/`) — Approved & Committed (`5155433`):**
   - Compact editorial intro + `Get a Recommendation ↗` + `Compare all 6 specs ↓`.
   - Interactive 6-device hardware studio showcase (equal-height split on Desktop, 3×2 selector above stage on Tablet, horizontal swipeable pill rail above stage on Mobile).
   - 6-device comparison matrix (architectural table on Desktop/Tablet; clean stacked spec cards on `≤640px` Mobile).
   - 3-column Setup Essentials strip (Wi-Fi ↔ 4G SIM, Malay/English/Chinese voice alerts, 12-month warranty) + closing WhatsApp/FAQ CTA band.

2. **`about.html` (`/about/`) — Approved & Committed (`f8d3996`):**
   - Editorial intro (`Empowering 40,000+ Malaysian counters with reliable payments.`) + verified 4-metric strip (`20,000+ Shopee`, `10,000+ TikTok`, `10,000+ Project`, `5 ★ Rating by 10,000+ users`).
   - Open flush-left `Company Profile`, `Vision`, and `Mission` rows.
   - 4-pillar `Why Smart Merchant` band on Soft Ivory (`Expertise`, `Innovation`, `Transparency`, `Customer-Centric`).
   - Dedicated **Smart Merchant Agent Network** split section (`Individual Agents`, `Agency Business Partners`, `Project & Multi-Outlet Rollouts`, clickable Shah Alam office lines, pre-filled `Apply via WhatsApp ↗`).

3. **`contact.html` (`/contact/`) — Approved & Committed (`1a8ffec`):**
   - Approved Split Guided WhatsApp Builder paired with clickable Shah Alam phones (`+6019-907 2928`, `+6012-799 2528`), `contact@smartmerchant.com.my`, Bukit Rimau address, and Agent Network cross-link.
   - `Before you order.` 3-question pre-order FAQ monograph (Wi-Fi/4G SIM, Maybank QRPayBiz eligibility, 12-month warranty) with link to full homepage FAQ.

4. **`legal-notice.html` (`/legal-notice/`) — Ready for Gate 3 Review:**
   - Clean editorial business imprint with verified Smart Merchant Solutions Shah Alam contact details, third-party trademark notice, and compatibility accuracy disclaimer.
   - *Client launch check:* Add SSM business registration number if Smart Merchant wishes to publish it.

5. **`privacy.html` (`/privacy/`) — Ready for Gate 3 Review:**
   - Clean Malaysian **Personal Data Protection Act 2010 (PDPA)**-structured privacy notice replacing the broken legacy EU GDPR template.
   - Clearly displays a pre-launch legal review notice banner and accurately reflects direct WhatsApp/phone/email communication without fabricated cookie/Matomo/analytics claims.

## Elementor Free Mapping (Stage 3 Prep)
- Shared header & monumental footer live once in `smartmerchant-companion` (or global template) across all 6 WordPress pages.
- `solutions.html`, `about.html`, `contact.html`, `legal-notice.html`, and `privacy.html` map cleanly to native Elementor Free Flexbox Containers + Accordion + Heading/Text widgets + our 2 lightweight companion widgets (`SmartMerchant Hardware Showcase` and `SmartMerchant Guided Contact`).
