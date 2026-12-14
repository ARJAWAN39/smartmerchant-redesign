/* ==========================================================================
   Section 6 — Split Guided WhatsApp Builder (Option A — Approved)
   ========================================================================== */

(function () {
  const WA_BASE = "https://wa.me/60127992528?text=";
  const root = document.querySelector("[data-guided-contact]");
  if (!root) return;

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
    if (cta) cta.setAttribute("href", WA_BASE + encodeURIComponent(message));
  };

  chips.forEach((chip) => {
    chip.addEventListener("click", () => {
      selectedTopic = chip.getAttribute("data-topic-chip") || selectedTopic;
      chips.forEach((btn) => btn.setAttribute("aria-pressed", String(btn === chip)));
      update();
    });
  });

  if (input) {
    input.addEventListener("input", update);
  }

  update();
})();
