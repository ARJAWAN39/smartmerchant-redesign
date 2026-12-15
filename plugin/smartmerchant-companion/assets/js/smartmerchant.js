/* ==========================================================================
   Smart Merchant Companion — Editor-Safe Frontend Controller
   Header Scroll · Morphing Drawer · Hardware Showcase · Guided WhatsApp
   Scroll Reveals (threshold 0.02) · Native Elementor Preview Safe
   ========================================================================== */

(() => {
  const isEditor =
    document.body.classList.contains("elementor-editor-active") ||
    window.location.search.includes("elementor-preview");

  // Always reveal content immediately in Elementor Editor / Preview
  if (isEditor) {
    document.documentElement.classList.add("is-loaded");
    document.querySelectorAll("[data-reveal], .sm-scroll-reveal").forEach((el) => el.classList.add("is-visible"));
  } else {
    document.documentElement.classList.add("js-ready", "sm-anim-ready");

    // Apply beat-by-beat entrance choreography to native Elementor Hero widgets
    const heroCopy = document.querySelector(".sm-el-hero-copy");
    if (heroCopy) {
      const heroWidgets = Array.from(heroCopy.querySelectorAll(":scope > .elementor-element, :scope > .e-con-inner > .elementor-element"));
      heroWidgets.forEach((el, idx) => {
        el.classList.add("sm-beat", `sm-beat-${Math.min(idx + 1, 4)}`);
      });
    }
    const scrollCue = document.querySelector(".sm-el-hero-scroll");
    if (scrollCue) {
      scrollCue.classList.add("sm-beat", "sm-beat-4");
    }

    // Trigger hero beat entrance on next paint
    requestAnimationFrame(() => {
      requestAnimationFrame(() => {
        document.documentElement.classList.add("is-loaded");
      });
    });
  }

  // 1. Slim Header Scroll State & Morphing Mobile Drawer
  const header = document.querySelector("[data-header]");
  if (header && !isEditor) {
    const syncHeader = () => header.classList.toggle("is-scrolled", window.scrollY > 12);
    syncHeader();
    window.addEventListener("scroll", syncHeader, { passive: true });
  }

  const menuBtn = document.querySelector("[data-menu-toggle]");
  const drawer = document.querySelector("[data-mobile-drawer]");
  if (menuBtn && drawer && !isEditor) {
    const closeDrawer = (restoreFocus = false) => {
      const wasOpen = drawer.classList.contains("is-open");
      menuBtn.setAttribute("aria-expanded", "false");
      menuBtn.setAttribute("aria-label", "Open menu");
      drawer.classList.remove("is-open");
      drawer.setAttribute("aria-hidden", "true");
      header?.classList.remove("is-menu-open");
      if (restoreFocus && wasOpen) menuBtn.focus();
    };

    menuBtn.addEventListener("click", () => {
      const next = menuBtn.getAttribute("aria-expanded") !== "true";
      menuBtn.setAttribute("aria-expanded", String(next));
      menuBtn.setAttribute("aria-label", next ? "Close menu" : "Open menu");
      drawer.classList.toggle("is-open", next);
      drawer.setAttribute("aria-hidden", String(!next));
      header?.classList.toggle("is-menu-open", next);
    });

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

  // 2. Scroll Reveals (Auto-binds Elementor sections + [data-reveal] with smooth GPU rise)
  if (!isEditor) {
    const autoSelectors = [
      "[data-reveal]",
      ".sm-el-section .sm-el-center-760",
      ".sm-el-section .sm-el-center-820",
      ".sm-el-section .sm-el-metrics",
      ".sm-el-section .sm-el-statement-row",
      ".sm-el-section .sm-split-catalog",
      ".sm-el-section .sm-el-srv-photo",
      ".sm-el-section .sm-el-accordion",
      ".sm-el-section .sm-el-why-grid",
      ".sm-el-section .sm-contact-a",
      ".sm-el-section .sm-el-shell > .elementor-widget-heading",
      ".sm-el-section .sm-el-shell > .elementor-widget-text-editor",
      ".sm-el-section .sm-el-shell > .e-con-inner > .elementor-widget-heading",
      ".sm-el-section .sm-el-shell > .e-con-inner > .elementor-widget-text-editor",
      ".sm-footer__inner"
    ];

    const seen = new Set();
    const revealEls = [];
    document.querySelectorAll(autoSelectors.join(",")).forEach((el) => {
      if (seen.has(el) || el.closest(".sm-el-hero") || el.closest(".sm-el-section--top")) return;
      seen.add(el);
      if (!el.hasAttribute("data-reveal")) {
        el.classList.add("sm-scroll-reveal");
      }
      revealEls.push(el);
    });

    if (revealEls.length) {
      const reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
      if (reduced || !("IntersectionObserver" in window)) {
        revealEls.forEach((el) => el.classList.add("is-visible"));
      } else {
        const pending = new Set(revealEls);
        const revealEl = (el, delayMs = 0) => {
          if (!pending.has(el)) return;
          pending.delete(el);
          el.style.setProperty("--sm-reveal-delay", `${delayMs}ms`);
          el.classList.add("is-visible");
        };

        const checkInView = () => {
          const triggerY = window.innerHeight * 0.94;
          let batch = 0;
          pending.forEach((el) => {
            const rect = el.getBoundingClientRect();
            if (rect.top <= triggerY && rect.bottom >= 0) {
              revealEl(el, Math.min(batch * 65, 195));
              batch += 1;
            }
          });
          if (!pending.size) {
            window.removeEventListener("scroll", checkInView);
          }
        };

        const observer = new IntersectionObserver(
          (entries, obs) => {
            let batch = 0;
            entries.forEach((entry) => {
              if (entry.isIntersecting) {
                revealEl(entry.target, Math.min(batch * 65, 195));
                obs.unobserve(entry.target);
                batch += 1;
              }
            });
          },
          { threshold: 0.01, rootMargin: "0px 0px -12px 0px" }
        );
        revealEls.forEach((el) => observer.observe(el));
        window.addEventListener("scroll", checkInView, { passive: true });
        requestAnimationFrame(checkInView);
      }
    }
  }

  // 3. Hardware Showcase Widget Initializer
  function initShowcases(scope = document) {
    scope.querySelectorAll("[data-sm-showcase]").forEach((root) => {
      if (root.dataset.smInit === "1") return;
      root.dataset.smInit = "1";

      let catalog = [];
      try {
        catalog = JSON.parse(root.getAttribute("data-catalog") || "[]");
      } catch (e) {
        return;
      }
      if (!catalog.length) return;

      catalog.forEach((item) => {
        if (item.img) {
          const preload = new Image();
          preload.src = item.img;
        }
      });

      const rows = Array.from(root.querySelectorAll("[data-catalog-index]"));
      const stage = root.querySelector("[data-catalog-stage]");
      if (!rows.length || !stage) return;

      const sImg = stage.querySelector("[data-stage-c-img]");
      const sCat = stage.querySelector("[data-stage-c-cat]");
      const sTitle = stage.querySelector("[data-stage-c-title]");
      const sDesc = stage.querySelector("[data-stage-c-desc]");
      const sNet = stage.querySelector("[data-stage-c-net]");
      const sSettle = stage.querySelector("[data-stage-c-settle]");
      const sBest = stage.querySelector("[data-stage-c-best]");
      const sWa = stage.querySelector("[data-stage-c-wa]");

      let active = 0;
      let timer = null;

      const selectIndex = (idx) => {
        const item = catalog[idx];
        if (!item || idx === active) return;
        active = idx;

        rows.forEach((row, i) => row.setAttribute("aria-selected", String(i === idx)));

        const apply = () => {
          if (sImg && item.img) {
            sImg.src = item.img;
            sImg.alt = item.alt || item.name;
          }
          if (sCat) sCat.textContent = item.category;
          if (sTitle) sTitle.textContent = item.name;
          if (sDesc) sDesc.textContent = item.desc;
          if (sNet) sNet.textContent = item.network;
          if (sSettle) sSettle.textContent = item.settlement;
          if (sBest) sBest.textContent = item.bestFor;
          if (sWa) sWa.href = item.waUrl;
        };

        if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
          apply();
          return;
        }

        clearTimeout(timer);
        stage.classList.add("is-switching");
        timer = setTimeout(() => {
          apply();
          requestAnimationFrame(() => stage.classList.remove("is-switching"));
        }, 120);
      };

      rows.forEach((row, idx) => {
        row.addEventListener("click", () => selectIndex(idx));
        row.addEventListener("keydown", (event) => {
          if (event.key !== "ArrowDown" && event.key !== "ArrowUp") return;
          event.preventDefault();
          const next =
            event.key === "ArrowDown"
              ? (idx + 1) % rows.length
              : (idx - 1 + rows.length) % rows.length;
          rows[next].focus();
          selectIndex(next);
        });
      });
    });
  }

  // 4. Guided WhatsApp Contact Widget Initializer
  function initGuidedContacts(scope = document) {
    scope.querySelectorAll("[data-guided-contact]").forEach((root) => {
      if (root.dataset.smInit === "1") return;
      root.dataset.smInit = "1";

      const waDigits = (root.getAttribute("data-wa-number") || "60127992528").replace(/\D+/g, "");
      const waBase = `https://wa.me/${waDigits}?text=`;
      const chips = Array.from(root.querySelectorAll("[data-topic-chip]"));
      const input = root.querySelector("[data-shop-input]");
      const preview = root.querySelector("[data-wa-preview-text]");
      const cta = root.querySelector("[data-wa-cta]");
      let selectedTopic = chips[0]?.getAttribute("data-topic-chip") || "BlueTap EPOS360";

      const update = () => {
        const shop = (input?.value || "").trim();
        const message =
          selectedTopic === "Become an Agent"
            ? shop
              ? `Hi Smart Merchant, I'm interested in joining the Smart Merchant Agent Network (${shop}).`
              : "Hi Smart Merchant, I'm interested in joining the Smart Merchant Agent Network."
            : shop
              ? `Hi Smart Merchant, I'd like to inquire about ${selectedTopic} for ${shop}.`
              : `Hi Smart Merchant, I'd like to inquire about ${selectedTopic} for my business.`;

        if (preview) preview.textContent = message;
        if (cta) cta.setAttribute("href", waBase + encodeURIComponent(message));
      };

      chips.forEach((chip) => {
        chip.addEventListener("click", () => {
          selectedTopic = chip.getAttribute("data-topic-chip") || selectedTopic;
          chips.forEach((btn) => btn.setAttribute("aria-pressed", String(btn === chip)));
          update();
        });
      });

      if (input) input.addEventListener("input", update);
      update();
    });
  }

  // 5. Hairline Accordions (Services + FAQ when using semantic markup)
  function initAccordions(scope = document) {
    scope.querySelectorAll("[data-faq-list], .sm-srv-accordion").forEach((list) => {
      if (list.dataset.smInit === "1") return;
      list.dataset.smInit = "1";
      const items = Array.from(list.querySelectorAll("[data-faq-item], [data-srv-acc-item]"));
      items.forEach((item) => {
        const trigger = item.querySelector("[data-faq-trigger], [data-srv-acc-trigger]");
        if (!trigger) return;
        trigger.addEventListener("click", () => {
          const willOpen = !item.classList.contains("is-open");
          items.forEach((other) => {
            const on = other === item ? willOpen : false;
            other.classList.toggle("is-open", on);
            other
              .querySelector("[data-faq-trigger], [data-srv-acc-trigger]")
              ?.setAttribute("aria-expanded", String(on));
          });
        });
      });
    });
  }

  initShowcases();
  initGuidedContacts();
  initAccordions();

  // Re-init inside Elementor Editor when widgets re-render live
  window.addEventListener("elementor/frontend/init", () => {
    if (!window.elementorFrontend?.hooks) return;
    window.elementorFrontend.hooks.addAction("frontend/element_ready/sm_hardware_showcase.default", ($scope) => {
      initShowcases($scope[0]);
    });
    window.elementorFrontend.hooks.addAction("frontend/element_ready/sm_guided_contact.default", ($scope) => {
      initGuidedContacts($scope[0]);
    });
  });
})();
