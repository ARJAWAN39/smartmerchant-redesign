/* ==========================================================================
   Smart Merchant Solutions — Section 3 Split Catalog Controller (Option C)
   Editor-safe, reduced-motion compliant, zero external dependencies
   ========================================================================== */

(() => {
  if (document.body.classList.contains("elementor-editor-active")) return;

  const CATALOG = {
    "bluetap": {
      name: "BlueTap EPOS360",
      category: "All-in-One Terminal",
      img: "assets/bluetap-cutout.png",
      alt: "BlueTap EPOS360 smart payment terminal transparent studio cutout",
      desc: "An all-in-one smart payment terminal built for Touch \u2019n Go DuitNow QR merchants. Accepts Static QR, Dynamic QR, and NFC Tap-to-Pay with a built-in display and instant voice alerts.",
      network: "Wi-Fi + 4G SIM",
      settlement: "Instant TnG eWallet or next working day to bank",
      bestFor: "Retail counters, cafés & multi-payment stores",
      wa: "Hi Smart Merchant, I would like to inquire about the BlueTap EPOS360 terminal."
    },
    "tng-go": {
      name: "Touch \u2019n Go GO Soundbox",
      category: "Flagship Soundbox",
      img: "assets/tng-go-cutout.png",
      alt: "Touch 'n Go GO Soundbox transparent studio cutout",
      desc: "The latest sleek, compact smart payment notification device for Touch \u2019n Go DuitNow QR merchants. Announces and displays every incoming payment instantly so staff never need to check their phone.",
      network: "Wi-Fi + 4G SIM",
      settlement: "Instant TnG eWallet or next working day to bank",
      bestFor: "Busy shops, cafés, stalls & small businesses",
      wa: "Hi Smart Merchant, I would like to inquire about the Touch 'n Go GO Soundbox."
    },
    "mae": {
      name: "MAE Soundbox",
      category: "Maybank QRPayBiz",
      img: "assets/mae-cutout.png",
      alt: "Maybank MAE Soundbox transparent studio cutout",
      desc: "Designed for merchants using Maybank QRPayBiz DuitNow QR. Accepts payments from all major Malaysian banking apps and eWallets with instant clear voice and visual confirmation.",
      network: "Wi-Fi + 4G SIM",
      settlement: "Instant settlement directly to your Maybank account",
      bestFor: "Maybank QRPayBiz shops, cafés & retail counters",
      wa: "Hi Smart Merchant, I would like to inquire about the MAE Soundbox."
    },
    "tng-lite": {
      name: "Touch \u2019n Go Lite Soundbox",
      category: "Countertop Soundbox",
      img: "assets/tng-lite-cutout.png",
      alt: "Touch 'n Go Lite Soundbox with DuitNow QR standee transparent studio cutout",
      desc: "A reliable countertop payment notification device for Touch \u2019n Go DuitNow QR merchants. Announces every successful payment through clear voice and LED numeric display so you never miss a sale.",
      network: "Wi-Fi + 4G SIM",
      settlement: "Instant TnG eWallet or next working day to bank",
      bestFor: "Busy shops, food stalls & everyday retail",
      wa: "Hi Smart Merchant, I would like to inquire about the Touch 'n Go Lite Soundbox."
    },
    "pocket": {
      name: "Pocket Soundbox",
      category: "Portable Soundbox",
      img: "assets/pocket-cutout.png",
      alt: "Touch 'n Go Pocket Soundbox portable transparent studio cutout",
      desc: "A compact, portable payment notification device for Touch \u2019n Go DuitNow QR merchants. Easy to carry or place on tight counters while confirming every QR payment with a clear voice alert.",
      network: "4G SIM card network",
      settlement: "Instant TnG eWallet or next working day to bank",
      bestFor: "Night markets, roadside stalls & mobile sellers",
      wa: "Hi Smart Merchant, I would like to inquire about the Pocket Soundbox."
    },
    "1nce-sim": {
      name: "1NCE SIM Card",
      category: "IoT Connectivity",
      img: "assets/1nce-sim-cutout.png",
      alt: "1NCE IoT SIM Card transparent studio cutout",
      desc: "Reliable IoT connectivity for your Soundbox without needing Wi-Fi. Insert the SIM and your device connects automatically to receive real-time payment alerts anywhere.",
      network: "Dedicated IoT cellular data",
      settlement: "12-month prepaid Soundbox data plan",
      bestFor: "Outdoor events, markets & stalls without Wi-Fi",
      wa: "Hi Smart Merchant, I would like to inquire about the 1NCE SIM Card 12-month plan."
    }
  };

  Object.values(CATALOG).forEach((item) => {
    const img = new Image();
    img.src = item.img;
  });

  const catalogRows = Array.from(document.querySelectorAll("[data-catalog-row]"));
  const stage = document.querySelector("[data-catalog-stage]");
  if (!catalogRows.length || !stage) return;

  const sImg = stage.querySelector("[data-stage-c-img]");
  const sCat = stage.querySelector("[data-stage-c-cat]");
  const sTitle = stage.querySelector("[data-stage-c-title]");
  const sDesc = stage.querySelector("[data-stage-c-desc]");
  const sNet = stage.querySelector("[data-stage-c-net]");
  const sSettle = stage.querySelector("[data-stage-c-settle]");
  const sBest = stage.querySelector("[data-stage-c-best]");
  const sWa = stage.querySelector("[data-stage-c-wa]");

  let current = "bluetap";
  let timer = null;

  const selectRow = (key) => {
    const item = CATALOG[key];
    if (!item || key === current) return;
    current = key;

    catalogRows.forEach((row) => {
      row.setAttribute("aria-selected", String(row.dataset.catalogRow === key));
    });

    const apply = () => {
      sImg.src = item.img;
      sImg.alt = item.alt;
      sCat.textContent = item.category;
      sTitle.textContent = item.name;
      sDesc.textContent = item.desc;
      sNet.textContent = item.network;
      sSettle.textContent = item.settlement;
      sBest.textContent = item.bestFor;
      sWa.href = `https://wa.me/60127992528?text=${encodeURIComponent(item.wa)}`;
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

  catalogRows.forEach((row, index) => {
    row.addEventListener("click", () => selectRow(row.dataset.catalogRow));
    row.addEventListener("keydown", (event) => {
      if (event.key !== "ArrowDown" && event.key !== "ArrowUp") return;
      event.preventDefault();
      const next =
        event.key === "ArrowDown"
          ? (index + 1) % catalogRows.length
          : (index - 1 + catalogRows.length) % catalogRows.length;
      catalogRows[next].focus();
      selectRow(catalogRows[next].dataset.catalogRow);
    });
  });
})();
