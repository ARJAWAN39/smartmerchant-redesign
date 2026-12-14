/* ==========================================================================
   Section 5 — FAQ Single-Open Accordion (Option B — Approved)
   ========================================================================== */

(function () {
  const list = document.querySelector("[data-faq-list]");
  if (!list) return;

  const items = Array.from(list.querySelectorAll("[data-faq-item]"));

  const setOpen = (targetItem, open) => {
    items.forEach((item) => {
      const trigger = item.querySelector("[data-faq-trigger]");
      const shouldOpen = item === targetItem ? open : false;
      item.classList.toggle("is-open", shouldOpen);
      if (trigger) {
        trigger.setAttribute("aria-expanded", String(shouldOpen));
      }
    });
  };

  items.forEach((item) => {
    const trigger = item.querySelector("[data-faq-trigger]");
    if (!trigger) return;

    trigger.addEventListener("click", () => {
      const isOpen = item.classList.contains("is-open");
      setOpen(item, !isOpen);
    });
  });
})();
