# Project Workflow, Gates & CI/CD

## Approval Gates (Stop & Wait for Explicit Yes)
1. **Gate 1 — Direction:** `CONTENT-INVENTORY.md`, unverified claims list, sitemap, and visual direction approved.
2. **Gate 2 — Homepage Mockup:** Section-by-section wireframe/build, self-screenshot audited across Desktop + Mobile and Light + Dark.
3. **Gate 3 — All Pages Mockup:** All inner pages approved before opening WordPress for Elementor conversion.
4. **Gate 4 — Any Real Site Write:** Local EnvKit WordPress first; `https://smartmerchant.com.my/` is strictly **read-only / never touch**.
5. **Gate 5 — Costs & Accounts:** Never upgrade or incur spend without explicit confirmation.

## Branching & Commits
- Work on stage/feature branches (e.g. `stage-1/research`, `stage-2/homepage`, `stage-3/elementor`) and merge cleanly into `main`.
- Use Conventional Commits: `feat(scope): ...`, `fix(scope): ...`, `docs(scope): ...`, `chore(scope): ...`.

## CI/CD (GitHub Actions)
- **CI (`.github/workflows/ci.yml`):** Runs on every push and PR. Checks mockup HTML (no dead `href="#"` links), PHP syntax (`php -l`) on `plugin/`, JSON validity on `kit/`, and dry-run packaging safety.
- **CD (`.github/workflows/release.yml`):** On tag push `v*.*.*`, builds `smartmerchant-companion-<tag>.zip` and `smartmerchant-elementor-kit-<tag>.zip` and publishes them to GitHub Releases for local WordPress / EnvKit import.
