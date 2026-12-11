# SmartMerchant Redesign

Redesign of `https://smartmerchant.com.my/` (strictly **read-only / never touch**) using the **Elementorize** 5-stage workflow (Elementor Free + Hello Elementor) and **Signature Design Taste** system (**Warm Organic Light** B2B design, honoring SmartMerchant's brand blue).

## Repository Layout

- `docs/` — Stage 1 research (`CONTENT-INVENTORY.md`, `DIRECTION.md`), living stage notes, and workflow rules.
- `mockup/` — Interactive HTML/CSS/JS prototype (single source of truth once approved at Gates 2 & 3).
- `plugin/` — Companion WordPress plugin for custom Elementor widgets and motion controls (unmodified Hello Elementor theme).
- `kit/` — Exported Elementor Website Kit JSON/manifests.
- `scripts/` — Verification and packaging helpers.

## Workflow & Commit Strategy (Hybrid Conventional Commits)

- **Stage 1 (Research & Direction):** Commit once `CONTENT-INVENTORY.md`, sitemap, and direction pass Gate 1 (`docs(research): ...`).
- **Stage 2a (Homepage Mockup):** **Section-by-section** commits after Desktop + Mobile and Light + Dark audit & user approval (`feat(home): ...`).
- **Stage 2b (Inner Pages Mockup):** **Page-by-page** commits (`feat(pages): ...`).
- **Stage 3 & 4 (Elementor Build & Packaging):** **Page-by-page** Elementor conversions, feature commits for the companion plugin (`feat(plugin): ...`), and version tags (`v1.0.0`) for Release ZIPs.

See [docs/WORKFLOW.md](docs/WORKFLOW.md) for gates and CI/CD details.
