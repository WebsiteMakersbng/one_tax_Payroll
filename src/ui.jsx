import { useEffect, useRef } from "react";
import { motion } from "motion/react";
import { inr } from "./tax";

export const EMAIL = "support@onetaxpayroll.com";
export const PHONE = "+91 98765 43210";
export const TEL = `tel:${PHONE.replaceAll(" ", "")}`;

export const spring = { type: "spring", stiffness: 260, damping: 18 };
export const wrap = "mx-auto max-w-6xl px-4";

export function Reveal({ delay = 0, className, children }) {
  return (
    <motion.div className={className} initial={{ opacity: 0, y: 14 }} whileInView={{ opacity: 1, y: 0 }} viewport={{ once: true, margin: "-60px" }} transition={{ duration: 0.5, ease: "easeOut", delay }}>
      {children}
    </motion.div>
  );
}

// What moves over the glows, one per hero so the pages don't share a background. Each gets (ctx, width, height, seconds).
const PAINT = {
  // home: slow "silk" lines
  silk(ctx, w, h, t) {
    const LINES = 22;
    ctx.lineWidth = 1.25;
    for (let i = 0; i < LINES; i++) {
      ctx.strokeStyle = `rgba(74,222,128,${0.1 + 0.45 * Math.sin((Math.PI * i) / (LINES - 1))})`;
      ctx.beginPath();
      for (let x = -10; x <= w + 10; x += 10) {
        const y = h * 0.52 + i * 7
          + Math.sin(x * 0.0032 + t * 0.3 + i * 0.1) * h * 0.17
          + Math.sin(x * 0.0012 - t * 0.17 + i * 0.06) * h * 0.11;
        ctx.lineTo(x, y);
      }
      ctx.stroke();
    }
  },
  // about: layered translucent swells rolling along the bottom, each at its own pace
  swell(ctx, w, h, t) {
    [["43,74,140", 0.3], ["16,132,104", 0.2], ["34,197,94", 0.14], ["74,222,128", 0.1]].forEach(([rgb, alpha], i) => {
      ctx.beginPath();
      ctx.moveTo(-10, h + 10);
      for (let x = -10; x <= w + 10; x += 10) {
        ctx.lineTo(x, h * (0.5 + i * 0.13)
          + Math.sin(x * 0.004 + t * (0.22 + i * 0.07) + i * 1.7) * h * 0.08
          + Math.sin(x * 0.0017 - t * 0.14 + i) * h * 0.05);
      }
      ctx.lineTo(w + 10, h + 10);
      ctx.fillStyle = `rgba(${rgb},${alpha})`;
      ctx.fill();
    });
  },
  // contact: drifting points that link up when they come close
  links(ctx, w, h, t) {
    const [COLS, ROWS, NEAR] = [8, 5, 150];
    const COUNT = COLS * ROWS;
    // each point's home is a jittered grid cell fixed by its index: evenly spread, and no state kept between frames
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

// Code-drawn looping backdrop for the navy heroes: a moving pattern over two drifting glows.
// Stands in for a background video: no file to download, sharp at any size, one still frame under reduced motion.
export function Backdrop({ variant = "silk" }) {
  const ref = useRef(null);
  useEffect(() => {
    const c = ref.current;
    const ctx = c.getContext("2d");
    const still = matchMedia("(prefers-reduced-motion: reduce)").matches;
    let raf, w, h;
    const draw = (ms) => {
      const t = ms / 1000;
      // skip the work once the hero has scrolled out of view
      if (c.getBoundingClientRect().bottom > 0) {
        ctx.clearRect(0, 0, w, h);
        [[0.8, 0.25, "34,197,94", 0.2], [0.3, 0.95, "43,74,140", 0.55]].forEach(([x, y, rgb, alpha], i) => {
          const cx = w * (x + 0.08 * Math.sin(t * 0.15 + i * 2));
          const cy = h * (y + 0.1 * Math.cos(t * 0.11 + i));
          const glow = ctx.createRadialGradient(cx, cy, 0, cx, cy, Math.max(w, h) * 0.5);
          glow.addColorStop(0, `rgba(${rgb},${alpha})`);
          glow.addColorStop(1, `rgba(${rgb},0)`);
          ctx.fillStyle = glow;
          ctx.fillRect(0, 0, w, h);
        });
        PAINT[variant](ctx, w, h, t);
      }
      if (!still) raf = requestAnimationFrame(draw);
    };
    const resize = () => {
      const dpr = Math.min(devicePixelRatio || 1, 2);
      [w, h] = [c.clientWidth, c.clientHeight];
      [c.width, c.height] = [w * dpr, h * dpr];
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      if (still) draw(0);
    };
    resize();
    addEventListener("resize", resize);
    if (!still) raf = requestAnimationFrame(draw);
    return () => {
      cancelAnimationFrame(raf);
      removeEventListener("resize", resize);
    };
  }, []);
  return (
    <>
      <canvas ref={ref} aria-hidden="true" className="absolute inset-0 h-full w-full" />
      {/* keeps the copy on the left readable over the moving pattern */}
      <div className="absolute inset-0" style={{ background: "linear-gradient(90deg, rgb(11 27 63 / 0.92) 0%, rgb(11 27 63 / 0.4) 55%, rgb(11 27 63 / 0) 100%)" }} />
    </>
  );
}

export const Eyebrow =({ children }) => <span className="text-sm font-bold text-green-600">{children}</span>;

export const Breadcrumb = ({ current }) => (
  <nav className="mb-5 flex flex-wrap items-center gap-2 text-sm font-bold text-navy-500">
    <a href="#/" className="hover:text-green-600">Home</a>
    <i className="fa-solid fa-chevron-right text-[10px]" />
    <span className="text-navy-900">{current}</span>
  </nav>
);

// shortcut: no backend, forms open the visitor's mail app with the details filled in; swap for a form API when one exists
export const mailForm = (subject, done) => (e) => {
  e.preventDefault();
  const body = [...new FormData(e.target)].map(([k, v]) => `${k}: ${v}`).join("\n");
  location.href = `mailto:${EMAIL}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
  done?.();
};

export function TaxBars({ newTax, oldTax }) {
  const max = Math.max(newTax, oldTax, 1);
  return [["New Tax Regime", newTax, "bg-green-500"], ["Old Tax Regime", oldTax, "bg-navy-700"]].map(([label, tax, color]) => (
    <div key={label}>
      <div className="flex items-baseline justify-between font-bold">
        <span className="text-sm text-navy-600">{label}</span>
        <span className="font-display text-xl font-extrabold tabular-nums">{inr(tax)}</span>
      </div>
      <div className="mt-1 h-5 overflow-hidden rounded-full bg-navy-100">
        <motion.div className={`h-full rounded-full ${color}`} initial={{ width: "0%" }} animate={{ width: `${(tax / max) * 100}%` }} transition={{ duration: 0.5, ease: "easeOut" }} />
      </div>
    </div>
  ));
}
