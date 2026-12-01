/* OneTaxPayroll: vanilla module replacing the React/Motion layer.
   Everything here is progressive: pages render fully without it. */

import { computeTax, inr } from "./tax.js";

const EMAIL = "support@onetaxpayroll.com";

/* ---------- Hero backdrops (ported from the React canvas painters) ---------- */

const PAINT = {
  silk(ctx, w, h, t) {
    const LINES = 22;
    ctx.lineWidth = 1.25;
    for (let i = 0; i < LINES; i++) {
      ctx.strokeStyle = `rgba(74,222,128,${0.1 + 0.45 * Math.sin((Math.PI * i) / (LINES - 1))})`;
      ctx.beginPath();
      for (let x = -10; x <= w + 10; x += 10) {
        const y =
          h * 0.52 +
          i * 7 +
          Math.sin(x * 0.0032 + t * 0.3 + i * 0.1) * h * 0.17 +
          Math.sin(x * 0.0012 - t * 0.17 + i * 0.06) * h * 0.11;
        ctx.lineTo(x, y);
      }
      ctx.stroke();
    }
  },

  swell(ctx, w, h, t) {
    [
      ["43,74,140", 0.3],
      ["16,132,104", 0.2],
      ["34,197,94", 0.14],
      ["74,222,128", 0.1],
    ].forEach(([rgb, alpha], i) => {
      ctx.beginPath();
      ctx.moveTo(-10, h + 10);
      for (let x = -10; x <= w + 10; x += 10) {
        ctx.lineTo(
          x,
          h * (0.5 + i * 0.13) +
            Math.sin(x * 0.004 + t * (0.22 + i * 0.07) + i * 1.7) * h * 0.08 +
            Math.sin(x * 0.0017 - t * 0.14 + i) * h * 0.05,
        );
      }
      ctx.lineTo(w + 10, h + 10);
      ctx.fillStyle = `rgba(${rgb},${alpha})`;
      ctx.fill();
    });
  },

  links(ctx, w, h, t) {
    const [COLS, ROWS, NEAR] = [8, 5, 150];
    const COUNT = COLS * ROWS;
    const rand = (n) => (Math.sin(n * 12.9898) * 43758.5453) % 1;
    const pts = Array.from({ length: COUNT }, (_, i) => [
      w * (0.3 + (0.7 * ((i % COLS) + 0.5 + 0.45 * rand(i + 1))) / COLS) + Math.sin(t * 0.13 + i) * 45,
      (h * (Math.floor(i / COLS) + 0.5 + 0.45 * rand(i + 60))) / ROWS + Math.cos(t * 0.11 + i * 1.3) * 35,
    ]);
    ctx.lineWidth = 1;
    pts.forEach(([x, y], i) => {
      for (let j = i + 1; j < COUNT; j++) {
        const d = Math.hypot(x - pts[j][0], y - pts[j][1]);
        if (d > NEAR) continue;
        ctx.strokeStyle = `rgba(74,222,128,${0.4 * (1 - d / NEAR)})`;
        ctx.beginPath();
        ctx.moveTo(x, y);
        ctx.lineTo(pts[j][0], pts[j][1]);
        ctx.stroke();
      }
      ctx.fillStyle = "rgba(74,222,128,0.75)";
      ctx.beginPath();
      ctx.arc(x, y, 2, 0, Math.PI * 2);
      ctx.fill();
    });
  },
};

function startBackdrop(canvas) {
  const paint = PAINT[canvas.dataset.backdrop] ?? PAINT.silk;
  const ctx = canvas.getContext("2d");
  const still = matchMedia("(prefers-reduced-motion: reduce)").matches;
  let raf, w, h;

  const draw = (ms) => {
    const t = ms / 1000;
    if (canvas.getBoundingClientRect().bottom > 0) {
      ctx.clearRect(0, 0, w, h);
      [
        [0.8, 0.25, "34,197,94", 0.2],
        [0.3, 0.95, "43,74,140", 0.55],
      ].forEach(([x, y, rgb, alpha], i) => {
        const cx = w * (x + 0.08 * Math.sin(t * 0.15 + i * 2));
        const cy = h * (y + 0.1 * Math.cos(t * 0.11 + i));
        const glow = ctx.createRadialGradient(cx, cy, 0, cx, cy, Math.max(w, h) * 0.5);
        glow.addColorStop(0, `rgba(${rgb},${alpha})`);
        glow.addColorStop(1, `rgba(${rgb},0)`);
        ctx.fillStyle = glow;
        ctx.fillRect(0, 0, w, h);
      });
      paint(ctx, w, h, t);
    }
    if (!still) raf = requestAnimationFrame(draw);
  };

  const resize = () => {
    const dpr = Math.min(devicePixelRatio || 1, 2);
    w = canvas.clientWidth;
    h = canvas.clientHeight;
    canvas.width = w * dpr;
    canvas.height = h * dpr;
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    if (still) draw(0);
  };

  resize();
  addEventListener("resize", resize);
  if (!still) raf = requestAnimationFrame(draw);
}

/* ---------- Statutory month dial ---------- */

function startMonthDial(root) {
  const month = JSON.parse(root.dataset.month);
  const days = JSON.parse(root.dataset.days);
  const still = matchMedia("(prefers-reduced-motion: reduce)").matches;
  const arc = root.querySelector("[data-dial-arc]");
  const rotor = root.querySelector("[data-dial-rotor]");
  const coin = root.querySelector("[data-dial-coin]");
  const markers = [...root.querySelectorAll("[data-dial-marker]")];
  const center = {
    day: root.querySelector("[data-center-day]"),
    title: root.querySelector("[data-center-title]"),
    note: root.querySelector("[data-center-note]"),
    badge: root.querySelector("[data-center-badge]"),
  };
  const C = 2 * Math.PI * 39;
  arc.style.strokeDasharray = String(C);

  let step = 0;

  const render = () => {
    const turn = step ? days[step - 1] / 30 : 0;
    arc.style.transition = "stroke-dashoffset .9s ease-in-out";
    arc.style.strokeDashoffset = String(C * (1 - turn));
    const deg = turn * 360;
    rotor.style.transition = "transform .9s ease-in-out";
    rotor.style.transform = `rotate(${deg}deg)`;
    coin.style.transform = `translate(-50%, -50%) rotate(${-deg}deg)`;

    markers.forEach((m, i) => {
      const done = i < step;
      m.classList.toggle("is-done", done);
      const isCurrent = i === step - 1;
      m.classList.toggle("is-new", isCurrent);
    });

    const m = month[step - 1];
    if (!m) {
      center.day.innerHTML = '1<sup class="text-lg">st</sup>';
      center.title.textContent = "The month begins";
      center.note.textContent = "Four due dates ahead";
    } else {
      center.day.innerHTML = m.day ? `${m.day}<sup class="text-lg">th</sup>` : '<i class="fa-solid fa-flag-checkered"></i>';
      center.title.textContent = m.title;
      center.note.textContent = m.note;
    }
    center.badge.classList.toggle("hidden", !m);
    if (m) center.badge.style.animation = "none";
    if (m) {
      requestAnimationFrame(() => (center.badge.style.animation = ""));
    }
  };

  if (still) {
    step = month.length;
    render();
    return;
  }

  const tick = () => {
    step = step >= month.length ? 0 : step + 1;
    render();
    const wait = step === 0 ? 4000 : step === 1 ? 1400 : 2200;
    setTimeout(tick, wait);
  };
  setTimeout(tick, 1400);
}

/* ---------- Service explorer tabs ---------- */

function startExplorer(root) {
  const tabs = [...root.querySelectorAll("[data-tab]")];
  const panels = [...root.querySelectorAll("[data-panel]")];
  const select = (id) => {
    tabs.forEach((t) => {
      const on = t.dataset.tab === id;
      t.classList.toggle("is-active", on);
      t.setAttribute("aria-selected", on ? "true" : "false");
    });
    panels.forEach((p) => p.classList.toggle("is-active", p.dataset.panel === id));
  };
  tabs.forEach((t) => t.addEventListener("click", () => select(t.dataset.tab)));
}

/* ---------- Reviews carousel ---------- */

function startCarousel(track, prev, next) {
  const sync = () => {
    prev.disabled = track.scrollLeft < 8;
    next.disabled = track.scrollLeft + track.clientWidth > track.scrollWidth - 8;
  };
  const slide = (dir) => track.scrollBy({ left: dir * (track.firstElementChild.offsetWidth + 20) });
  prev.addEventListener("click", () => slide(-1));
  next.addEventListener("click", () => slide(1));
  track.addEventListener("scroll", sync);
  addEventListener("resize", sync);
  sync();
}

/* ---------- Live table filter (TDS chart) ---------- */

function startLiveFilter(root) {
  const input = root.querySelector("[data-filter-input]");
  const counter = root.querySelector("[data-row-count]");
  const table = document.querySelector("[data-rows]");
  if (!input || !table) return;
  const rows = [...table.querySelectorAll("tr[data-search]")];
  const empty = table.querySelector("[data-empty]");

  const apply = () => {
    const q = input.value.toLowerCase().trim();
    let shown = 0;
    rows.forEach((row) => {
      const hit = !q || row.dataset.search.includes(q);
      row.classList.toggle("hidden", !hit);
      if (hit) shown++;
    });
    if (empty) empty.classList.toggle("hidden", shown > 0);
    if (counter) counter.textContent = String(shown);
  };
  input.addEventListener("input", apply);
  apply();
}

/* ---------- Tax calculator (shared with tests via assets/tax.js) ---------- */

function startCalculator(root) {
  const inputs = [...root.querySelectorAll("[data-calc-input]")];
  const bars = [...root.querySelectorAll("[data-bar]")];
  const values = [...root.querySelectorAll("[data-bar-value]")];
  const verdict = root.querySelector("[data-calc-verdict]");

  const apply = () => {
    const raw = {};
    inputs.forEach((i) => (raw[i.name] = i.value));
    const { newTax, oldTax } = computeTax(raw);
    const max = Math.max(newTax, oldTax, 1);
    const amounts = { "New Tax Regime": newTax, "Old Tax Regime": oldTax };

    bars.forEach((bar) => (bar.style.width = `${(amounts[bar.dataset.bar] / max) * 100}%`));
    values.forEach((v) => (v.textContent = inr(amounts[v.dataset.barValue])));

    const diff = Math.round(oldTax) - Math.round(newTax);
    if (diff > 0) {
      verdict.innerHTML = `<strong class="text-green-700">New Regime saves ${inr(diff)}!</strong> Ideal choice for Tax Year 2026-27 without investment proofs.`;
    } else if (diff < 0) {
      verdict.innerHTML = `<strong class="text-navy-700">Old Regime saves ${inr(-diff)}!</strong> Submitting 80C &amp; HRA proof reduces tax outflow.`;
    } else {
      verdict.textContent = "Both tax regimes result in identical tax liability for Tax Year 2026-27.";
    }
  };

  inputs.forEach((i) => i.addEventListener("input", apply));
}

/* ---------- Forms: send submissions through the server-side mail endpoint ---------- */

function startMailForms() {
  document.querySelectorAll("[data-mail-form]").forEach((form) => {
    form.addEventListener("submit", async (e) => {
      e.preventDefault();
      const status = form.querySelector("[data-form-status]");
      const button = form.querySelector('button[type="submit"]');
      if (!status || !button || button.disabled) return;

      const fields = {};
      for (const [key, value] of new FormData(form)) {
        if (Object.hasOwn(fields, key)) {
          fields[key] = Array.isArray(fields[key]) ? [...fields[key], value] : [fields[key], value];
        } else {
          fields[key] = value;
        }
      }

      const originalLabel = button.textContent;
      button.disabled = true;
      button.setAttribute("aria-busy", "true");
      button.textContent = "Sending...";
      status.className = "text-sm text-navy-500";
      status.textContent = "Sending your message...";

      try {
        const response = await fetch(form.dataset.mailEndpoint, {
          method: "POST",
          headers: { "Content-Type": "application/json", Accept: "application/json" },
          body: JSON.stringify({ form: form.dataset.mailForm, fields }),
        });
        const result = await response.json().catch(() => ({}));
        if (!response.ok) throw new Error(result.message || "We couldn't send your message. Please try again.");
        if (typeof result.message !== "string") throw new Error("We couldn't confirm that your message was sent. Please try again.");

        status.className = "text-sm font-semibold text-green-700";
        status.textContent = result.message;
        form.reset();
      } catch (error) {
        status.className = "text-sm font-semibold text-red-700";
        status.textContent = error instanceof Error ? error.message : "We couldn't send your message. Please try again.";
      } finally {
        button.disabled = false;
        button.removeAttribute("aria-busy");
        button.textContent = originalLabel;
      }
    });
  });
}

/* ---------- Modals ---------- */

function startModals() {
  document.querySelectorAll("[data-modal-open]").forEach((btn) => {
    btn.addEventListener("click", () => {
      document.getElementById(`modal-${btn.dataset.modalOpen}`)?.showModal();
    });
  });
  document.querySelectorAll("dialog").forEach((dialog) => {
    dialog.querySelectorAll("[data-modal-close]").forEach((btn) => btn.addEventListener("click", () => dialog.close()));
    dialog.addEventListener("click", (e) => {
      if (e.target === dialog) dialog.close();
    });
  });
}

/* ---------- Mobile nav ---------- */

function startNav() {
  const toggle = document.getElementById("nav-toggle");
  const nav = document.getElementById("mobile-nav");
  if (!toggle || !nav) return;
  toggle.addEventListener("click", () => {
    const open = nav.classList.toggle("hidden") === false;
    toggle.setAttribute("aria-expanded", open ? "true" : "false");
    toggle.firstElementChild.className = `fa-solid ${open ? "fa-xmark" : "fa-bars"}`;
  });
}

/* ---------- Scroll reveals ---------- */

function startReveals() {
  const targets = document.querySelectorAll(".reveal, .rise");
  if (!targets.length) return;
  // Anything already on screen should never wait for the observer, so a
  // mis-positioned viewport cannot leave the top of the page blank.
  const above = (el) => el.getBoundingClientRect().top < innerHeight + 60;
  if (!("IntersectionObserver" in window)) {
    targets.forEach((el) => el.classList.add("is-visible"));
    return;
  }
  const io = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("is-visible");
          io.unobserve(entry.target);
        }
      });
    },
    { rootMargin: "-60px 0px -60px 0px" },
  );
  targets.forEach((el) => {
    if (above(el)) el.classList.add("is-visible");
    else io.observe(el);
  });
}

/* ---------- Tax bars animate in on load ---------- */

function startTaxBars() {
  document.querySelectorAll("[data-bar]").forEach((bar) => {
    const pct = bar.style.getPropertyValue("--pct");
    if (pct) {
      setTimeout(() => (bar.style.width = pct), 60);
    }
  });
}

/* ---------- Boot ---------- */

function boot() {
  document.querySelectorAll("canvas[data-backdrop]").forEach(startBackdrop);
  document.querySelector("[data-month-dial]") && startMonthDial(document.querySelector("[data-month-dial]"));
  document.querySelectorAll("[data-explorer]").forEach(startExplorer);

  const track = document.querySelector("[data-carousel]");
  if (track) {
    startCarousel(track, document.querySelector("[data-carousel-prev]"), document.querySelector("[data-carousel-next]"));
  }

  const filter = document.querySelector("[data-live-filter]");
  if (filter) startLiveFilter(filter);

  const calc = document.querySelector("[data-calculator]");
  if (calc) startCalculator(calc);

  startMailForms();
  startModals();
  startNav();
  startReveals();
  startTaxBars();
}

if (document.readyState === "loading") {
  addEventListener("DOMContentLoaded", boot);
} else {
  boot();
}
