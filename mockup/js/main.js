/* ==========================================================================
   Smart Merchant Solutions — Section 1 Slim Nav Scroll & Morphing Drawer
   Editor-safe, reduced-motion compliant, zero external dependencies
   ========================================================================== */

(() => {
  // Editor safety (Elementorize Rule)
  if (document.body.classList.contains("elementor-editor-active")) return;

  // Beat-by-beat hero entrance
  requestAnimationFrame(() => {
    document.documentElement.classList.add("is-loaded");
  });

  // --- Subtle Header Scroll State ---
  const header = document.querySelector("[data-header]");
  if (header) {
    const syncHeader = () => {
      header.classList.toggle("is-scrolled", window.scrollY > 12);
    };
    syncHeader();
    window.addEventListener("scroll", syncHeader, { passive: true });
  }

  // --- Mobile Morphing Drawer ---
  const menuBtn = document.querySelector("[data-menu-toggle]");
  const drawer = document.querySelector("[data-mobile-drawer]");

  if (menuBtn && drawer) {
    const closeDrawer = (restoreFocus = false) => {
      const wasOpen = drawer.classList.contains("is-open");
      menuBtn.setAttribute("aria-expanded", "false");
      menuBtn.setAttribute("aria-label", "Open menu");
      drawer.classList.remove("is-open");
      drawer.setAttribute("aria-hidden", "true");
      header?.classList.remove("is-menu-open");
      if (restoreFocus && wasOpen) menuBtn.focus();
    };

    const toggleDrawer = () => {
      const next = menuBtn.getAttribute("aria-expanded") !== "true";
      menuBtn.setAttribute("aria-expanded", String(next));
      menuBtn.setAttribute("aria-label", next ? "Close menu" : "Open menu");
      drawer.classList.toggle("is-open", next);
      drawer.setAttribute("aria-hidden", String(!next));
      header?.classList.toggle("is-menu-open", next);
    };

    menuBtn.addEventListener("click", toggleDrawer);

    drawer.querySelectorAll("a").forEach((link) => {
      link.addEventListener("click", () => closeDrawer(false));
    });

    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape") closeDrawer(true);
    });

    document.addEventListener("click", (event) => {
      if (
        drawer.classList.contains("is-open") &&
        !drawer.contains(event.target) &&
        !menuBtn.contains(event.target)
      ) {
        closeDrawer(false);
      }
    });
  }

  // --- Section Scroll Reveals (Native IntersectionObserver, zero dependencies) ---
  const revealEls = document.querySelectorAll("[data-reveal]");
  if (revealEls.length) {
    const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    if (reducedMotion || !("IntersectionObserver" in window)) {
      revealEls.forEach((el) => el.classList.add("is-visible"));
    } else {
      const observer = new IntersectionObserver(
        (entries, obs) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              entry.target.classList.add("is-visible");
              obs.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.14, rootMargin: "0px 0px -40px 0px" }
      );
      revealEls.forEach((el) => observer.observe(el));
    }
  }
})();
