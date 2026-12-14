/* ==========================================================================
   Smart Merchant Solutions — Section 4 Option B Services Accordion
   ========================================================================== */

(() => {
  if (document.body.classList.contains("elementor-editor-active")) return;

  const items = Array.from(document.querySelectorAll("[data-srv-acc-item]"));
  if (!items.length) return;

  items.forEach((item) => {
    const btn = item.querySelector("[data-srv-acc-trigger]");
    if (!btn) return;
    btn.addEventListener("click", () => {
      const isOpen = item.classList.contains("is-open");
      items.forEach((other) => {
        other.classList.remove("is-open");
        const ob = other.querySelector("[data-srv-acc-trigger]");
        if (ob) ob.setAttribute("aria-expanded", "false");
      });
      if (!isOpen) {
        item.classList.add("is-open");
        btn.setAttribute("aria-expanded", "true");
      }
    });
  });
})();
