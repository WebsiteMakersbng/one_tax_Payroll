import { Fragment, useEffect, useRef, useState } from "react";
import { AnimatePresence, motion, useReducedMotion } from "motion/react";
import { appServices, tdsMasterChart2027 } from "./data";
import { FAQ, MONTH, PORTALS, REASONS, REVIEWS, SAMPLE_REVIEWS, STEPS } from "./content";
import { CoinMascot } from "./Mascot";
import { computeTax } from "./tax";
import { Backdrop, Reveal, spring, TaxBars, wrap } from "./ui";

const DATES = ["7", "11", "13", "15", "20", "22"];
const ordinal = (n) => n + (["11", "12", "13"].includes(n) ? "th" : { 1: "st", 2: "nd", 3: "rd" }[n.at(-1)] ?? "th");
const DOTS = { backgroundImage: "radial-gradient(rgb(255 255 255 / 0.08) 1.5px, transparent 1.5px)", backgroundSize: "24px 24px" };
const shortTitle = (s) => s.title.split(" (")[0];
const DAYS = MONTH.map((m) => Number(m.day ?? 30));
const RIDE = { duration: 0.9, ease: "easeInOut" };
const FLAG = <i className="fa-solid fa-flag-checkered" />;

// The statutory month as a 30-day dial: the coin rides the ring from due date to due date,
// each one ticks as it arrives and the centre shows what was just filed. Loops; holds the finished month under reduced motion.
function MonthDial() {
  const still = useReducedMotion();
  const [step, setStep] = useState(still ? MONTH.length : 0);
  useEffect(() => {
    if (still) return;
    const end = step >= MONTH.length;
    const t = setTimeout(() => setStep(end ? 0 : step + 1), end ? 4000 : step ? 2200 : 1400);
    return () => clearTimeout(t);
  }, [step, still]);
  const m = MONTH[step - 1];
  const turn = step ? DAYS[step - 1] / 30 : 0;
  return (
    <div className="relative mx-auto aspect-square w-full max-w-[26rem]">
      <ol className="sr-only" aria-label="Statutory due dates in a month">
        {MONTH.map((x) => <li key={x.title}>{x.day ? `${x.day}th: ` : ""}{x.title}. {x.note}</li>)}
      </ol>
      <div aria-hidden="true" className="absolute inset-0">
        {/* soft halo instead of a hard face, so the hero's moving lines still show through */}
        <div className="absolute inset-0 rounded-full" style={{ background: "radial-gradient(circle, rgb(7 18 48 / 0.85) 30%, rgb(34 197 94 / 0.12) 55%, transparent 70%)" }} />
        <div className="absolute inset-[1%] animate-[spin_90s_linear_infinite] rounded-full border border-dashed border-white/20 motion-reduce:animate-none">
          <span className="absolute -top-1 left-1/2 h-2 w-2 -translate-x-1/2 rounded-full bg-green-400 shadow-[0_0_10px_2px_var(--color-green-400)]" />
        </div>
        <svg viewBox="0 0 100 100" fill="none" className="absolute inset-0 h-full w-full overflow-visible">
          <defs>
            <linearGradient id="dial-arc" gradientUnits="userSpaceOnUse" x1="0" y1="0" x2="100" y2="100">
              <stop offset="0" stopColor="var(--color-green-300)" />
              <stop offset="1" stopColor="var(--color-green-600)" />
            </linearGradient>
          </defs>
          <g transform="rotate(-90 50 50)">
            <circle cx="50" cy="50" r="39" strokeWidth="4.5" className="stroke-navy-800/80" />
            <motion.circle cx="50" cy="50" r="39" strokeWidth="4.5" strokeLinecap="round" stroke="url(#dial-arc)" style={{ filter: "drop-shadow(0 0 1.5px var(--color-green-400))" }} initial={false} animate={{ pathLength: turn }} transition={RIDE} />
          </g>
        </svg>
        <div className="absolute inset-[23%] rounded-full border border-white/15 bg-linear-to-b from-navy-800/80 to-navy-950/90 shadow-[inset_0_2px_0_rgb(255_255_255/0.08),0_20px_40px_rgb(0_0_0/0.35)] backdrop-blur-md" />
        {MONTH.map((x, i) => {
          const a = (DAYS[i] / 30) * 2 * Math.PI;
          const isDone = i < step;
          // delay-700: the tick lands when the coin does
          return (
            <motion.span key={x.title} style={{ left: `${50 + 39 * Math.sin(a)}%`, top: `${50 - 39 * Math.cos(a)}%`, x: "-50%", y: "-50%" }}
              animate={{ scale: isDone ? [1, 1.3, 1] : 1 }} transition={{ delay: 0.7, duration: 0.4 }}
              className={`font-display absolute grid h-11 w-11 place-items-center rounded-full font-extrabold transition-colors delay-700 duration-300 ${isDone ? "bg-green-500 text-white shadow-[0_4px_0_var(--color-green-700)]" : "bg-navy-700 text-navy-200 shadow-[0_4px_0_var(--color-navy-950)]"}`}>
              <span className={`col-start-1 row-start-1 transition-opacity delay-700 ${isDone ? "opacity-0" : ""}`}>{x.day ?? FLAG}</span>
              <i className={`fa-solid fa-check col-start-1 row-start-1 transition-opacity delay-700 ${isDone ? "" : "opacity-0"}`} />
              {isDone && !still && <motion.span className="absolute inset-0 rounded-full border-2 border-green-400" initial={{ scale: 1, opacity: 0 }} animate={{ scale: 2.4, opacity: [0, 0.8, 0] }} transition={{ delay: 0.7, duration: 0.8 }} />}
            </motion.span>
          );
        })}
        <motion.div className="absolute inset-0" initial={false} animate={{ rotate: turn * 360 }} transition={RIDE}>
          {/* counter-rotated so the ₹ stays upright */}
          <motion.span style={{ x: "-50%", y: "-50%" }} initial={false} animate={{ rotate: -turn * 360 }} transition={RIDE}
            className="font-display absolute top-[18.5%] left-1/2 grid h-7 w-7 place-items-center rounded-full bg-white text-sm font-extrabold text-green-600 shadow-[0_0_14px_2px_rgb(74_222_128/0.6)]">
            ₹
          </motion.span>
        </motion.div>
        <div className="absolute inset-0 grid place-items-center text-center">
          <AnimatePresence mode="wait" initial={false}>
            <motion.div key={step} className="w-[44%]" initial={{ opacity: 0, y: 8 }} animate={{ opacity: 1, y: 0, transition: { delay: step ? 0.5 : 0, duration: 0.3 } }} exit={{ opacity: 0, transition: { duration: 0.2 } }}>
              <span className="font-display block text-4xl leading-none font-extrabold text-green-400 sm:text-5xl">
                {m ? (m.day ? <>{m.day}<sup className="text-lg">th</sup></> : FLAG) : <>1<sup className="text-lg">st</sup></>}
              </span>
              <span className="font-display mt-2 block leading-tight font-bold text-white sm:text-lg">{m ? m.title : "The month begins"}</span>
              <span className="mt-1 block text-xs text-navy-200 sm:text-sm">{m ? m.note : "Four due dates ahead"}</span>
              {m && (
                <motion.span initial={{ opacity: 0, scale: 2, rotate: -20 }} animate={{ opacity: 1, scale: 1, rotate: -6 }} transition={{ ...spring, delay: 0.9 }}
                  className="mt-3 inline-block rounded-lg border-2 border-green-400 px-2 py-0.5 text-xs font-extrabold tracking-widest text-green-400 uppercase">
                  On time
                </motion.span>
              )}
            </motion.div>
          </AnimatePresence>
        </div>
      </div>
    </div>
  );
}

const CtaButtons = ({ onQuote, onConsult }) => (
  <>
    <button className="btn btn-green" onClick={onQuote}><span className="btn-coin" aria-hidden="true">₹</span>Get a custom quote</button>
    <button className="btn btn-ghost" onClick={onConsult}><i className="fa-regular fa-calendar-check" aria-hidden="true" />Book a CA consultation</button>
  </>
);

function Hero({ onQuote, onConsult }) {
  return (
    <section className="relative overflow-hidden bg-navy-900 text-white">
      <Backdrop />
      <div className={`${wrap} relative grid items-center gap-12 pt-12 pb-14 lg:grid-cols-[1.25fr_1fr] lg:py-24`}>
        <div>
          {/* the headline is the dial's four due dates; each gets struck under in turn as the page loads */}
          <h1 className="max-w-2xl text-balance text-[clamp(2.25rem,4.7vw,3.75rem)] leading-[1.06] font-extrabold">
            Every{" "}
            {DATES.map((d, i) => (
              <Fragment key={d}>
                {/* nowrap keeps the comma from starting the next line */}
                <span className="whitespace-nowrap">
                  <span className="relative inline-block">
                    {ordinal(d)}
                    <svg viewBox="0 0 100 12" preserveAspectRatio="none" fill="none" aria-hidden="true" className="absolute -bottom-[0.06em] left-0 h-[0.16em] w-full overflow-visible">
                      <motion.path d="M2 8 Q 28 1 52 6 T 98 4" vectorEffect="non-scaling-stroke" strokeWidth="4" strokeLinecap="round" className="stroke-green-400"
                        initial={{ pathLength: 0 }} animate={{ pathLength: 1 }} transition={{ duration: 0.35, delay: 0.5 + i * 0.3, ease: "easeOut" }} />
                    </svg>
                  </span>
                  {d !== "20" && ","}
                </span>
                {d === "20" ? " and " : " "}
              </Fragment>
            ))}
            filed on time.
          </h1>
          <motion.div initial={{ opacity: 0 }} animate={{ opacity: 1 }} transition={{ duration: 0.6, delay: 0.15 }}>
            <p className="mt-6 max-w-lg leading-relaxed text-navy-200 sm:text-lg">
              Those are the due dates for TDS, GSTR-1, EPF and ESIC, and GSTR-3B. A Chartered Accountant-led team runs your payroll and files each one before it falls due.
            </p>
            <div className="mt-8 flex flex-col gap-4 sm:flex-row">
              <CtaButtons onQuote={onQuote} onConsult={onConsult} />
            </div>
            <p className="mt-8 max-w-md text-sm leading-relaxed text-navy-300">
              Income tax returns, e-invoicing, bookkeeping and four more services run on the same retainer.{" "}
              <a href="#/services" className="font-bold whitespace-nowrap text-white underline decoration-green-400 decoration-2 underline-offset-4 hover:text-green-400">See all 12</a>
            </p>
          </motion.div>
        </div>
        <div>
          <p className="font-display mb-5 text-center text-lg font-bold">A month with OneTaxPayroll</p>
          <MonthDial />
        </div>
      </div>
    </section>
  );
}

function Portals() {
  return (
    <section className="border-b-2 border-navy-100 py-6" aria-label="Government portals we file on">
      <div className={`${wrap} flex items-center gap-6`}>
        <p className="shrink-0 text-sm font-bold text-navy-500 max-sm:hidden">We file directly on</p>
        <div className="overflow-hidden [mask-image:linear-gradient(90deg,transparent,#000_8%,#000_92%,transparent)]">
          <ul className="marquee">
            {[...PORTALS, ...PORTALS].map((p, i) => (
              <li key={i} aria-hidden={i >= PORTALS.length} className="font-display flex items-center gap-3 pr-10 text-xl font-bold whitespace-nowrap text-navy-700">
                <i className="fa-solid fa-circle-check text-green-500" />{p}
              </li>
            ))}
          </ul>
        </div>
      </div>
    </section>
  );
}

// Everything not listed here recurs monthly, which is how the tiles are grouped
const OCCASIONAL = ["itr", "fssai", "trademark", "msme"];
const GROUPS = [
  ["Runs every month", appServices.filter((s) => !OCCASIONAL.includes(s.id))],
  ["Yearly or one-time", appServices.filter((s) => OCCASIONAL.includes(s.id))],
];
const MAX_DOCS = 4;

function ServiceExplorer() {
  const [id, setId] = useState(appServices[0].id);
  const s = appServices.find((x) => x.id === id);
  const docs = [...new Set(s.subservices.flatMap((sub) => sub.docs.flatMap((d) => (typeof d === "string" ? d : d.items))))];
  const label = "mb-3 text-sm font-bold text-green-400";
  return (
    <div className="grid gap-6 lg:grid-cols-2">
      {/* below lg the groups dissolve into one swipeable row of tiles */}
      <div role="tablist" aria-label="Services" className="flex gap-2 overflow-x-auto pb-2 lg:block lg:space-y-6 lg:overflow-visible lg:pb-0">
        {GROUPS.map(([name, list]) => (
          <div key={name} role="presentation" className="contents lg:block">
            <p className="mb-2.5 text-sm font-bold text-navy-500 max-lg:hidden">{name}</p>
            <div role="presentation" className="contents lg:grid lg:grid-cols-2 lg:gap-2.5">
              {list.map((x) => {
                const on = x.id === id;
                return (
                  <button key={x.id} role="tab" aria-selected={on} onClick={() => setId(x.id)}
                    className={`relative flex shrink-0 cursor-pointer items-center gap-3 rounded-2xl border-2 p-2 pr-4 text-left transition-colors ${on ? "border-transparent text-white" : "border-navy-100 bg-white text-navy-700 shadow-[0_3px_0_var(--color-navy-100)] hover:border-green-400"}`}>
                    {on && <motion.span layoutId="tab" className="absolute -inset-0.5 rounded-2xl bg-navy-900 shadow-[0_3px_0_var(--color-navy-950)]" transition={{ type: "spring", stiffness: 400, damping: 32 }} />}
                    <span className={`relative grid h-10 w-10 shrink-0 place-items-center rounded-xl transition-colors ${on ? "bg-green-400 text-navy-950" : "bg-green-50 text-green-600"}`}><i className={x.icon} /></span>
                    <span className="font-display relative leading-tight font-bold whitespace-nowrap lg:whitespace-normal">{shortTitle(x)}</span>
                  </button>
                );
              })}
            </div>
          </div>
        ))}
      </div>
      <div role="tabpanel" className="self-start rounded-[2rem] bg-navy-900 p-6 text-white sm:p-8 lg:sticky lg:top-24 lg:min-h-[31rem]" style={DOTS}>
        <AnimatePresence mode="wait">
          <motion.div key={s.id} initial={{ opacity: 0 }} animate={{ opacity: 1 }} exit={{ opacity: 0 }} transition={{ duration: 0.15 }}>
            <div className="flex flex-wrap items-center gap-4">
              <span className="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-green-400 text-2xl text-navy-950 shadow-[0_5px_0_var(--color-green-700)]"><i className={s.icon} /></span>
              <div className="min-w-0 flex-1">
                <h3 className="text-2xl leading-tight font-extrabold">{shortTitle(s)}</h3>
                <p className="mt-1 text-sm font-bold text-green-400">{s.badge}</p>
              </div>
            </div>
            <p className="mt-5 leading-relaxed text-navy-200">{s.overview}</p>
            <div className="mt-6 grid gap-6 sm:grid-cols-2">
              <div>
                <h4 className={label}>We handle</h4>
                <ul className="space-y-2.5">
                  {s.subservices.map((sub) => (
                    <li key={sub.id} className="flex items-start gap-2.5 leading-snug font-bold"><i className="fa-solid fa-circle-check mt-1 text-green-400" />{sub.title}</li>
                  ))}
                </ul>
              </div>
              <div>
                <h4 className={label}>You send</h4>
                <ul className="space-y-2.5">
                  {docs.slice(0, MAX_DOCS).map((d) => (
                    <li key={d} className="flex items-start gap-2.5 leading-snug text-navy-100"><i className="fa-regular fa-file-lines mt-1 text-navy-300" />{d}</li>
                  ))}
                  {docs.length > MAX_DOCS && <li className="pl-6 text-sm text-navy-300">and {docs.length - MAX_DOCS} more</li>}
                </ul>
              </div>
            </div>
            <a href={`#/services/${s.id}`} className="btn btn-green mt-7">See workflow and documents</a>
            <p className="mt-6 border-t border-navy-700 pt-5 text-sm leading-relaxed text-navy-300">
              <i className="fa-solid fa-gavel mr-2 text-green-400" />{s.subservices[0].statute}
            </p>
          </motion.div>
        </AnimatePresence>
      </div>
    </div>
  );
}

// Proof shown inside the reason cards, all read from the service data
const SEC_MOVES = [["1002", "Salary"], ["1024", "Contractors"], ["1027", "Professionals"]].map(([code, what]) => {
  const t = tdsMasterChart2027.find((x) => x.code === code);
  return { what, from: t.oldSec, to: t.newSec.split(" [")[0] };
});
const SAMPLE = appServices[0].subservices[0];

// staggered slide-in for proof rows, played once when they scroll into view
const rise = (i) => ({ initial: { opacity: 0, x: -10 }, whileInView: { opacity: 1, x: 0 }, viewport: { once: true, margin: "-60px" }, transition: { delay: i * 0.15 } });
// one colour per small card, stepping from the site's navy to its green; .reason in index.css tints the card from it
const RAMP = ["#1b3670", "#16597a", "#108468", "#16a34a"];

// Two parts: the headline reason as a dark band (twelve services into one coin), then four light cards that each carry their own evidence
function Reasons({ onConsult }) {
  const [main, law, ca, cites, lists] = REASONS;
  const cards = [
    [law, "fa-scale-balanced", (
      <>
        <p className="text-xs font-bold text-navy-500">TDS sections, old to new</p>
        <ul className="mt-1 text-sm font-bold">
          {SEC_MOVES.map((m, i) => (
            <motion.li key={m.what} {...rise(i)} className="flex items-center justify-between gap-2 border-t border-navy-100 py-1.5">
              {m.what}
              <span className="whitespace-nowrap tabular-nums">
                <span className="font-normal text-navy-500 line-through">{m.from}</span>
                <i className="fa-solid fa-arrow-right mx-1.5 text-[10px] text-navy-300" role="img" aria-label="is now" />
                <span className="text-(--c)">{m.to}</span>
              </span>
            </motion.li>
          ))}
        </ul>
      </>
    )],
    [ca, "fa-user-tie", (
      <button className="btn btn-navy w-full px-3 py-2.5 text-sm" onClick={onConsult}><i className="fa-regular fa-calendar-check" aria-hidden="true" />Book a CA consultation</button>
    )],
    [cites, "fa-gavel", (
      <p className="border-l-4 border-(--c) pl-3 text-sm leading-snug font-bold">
        {SAMPLE.statute}
        <span className="mt-1 block text-xs font-normal text-navy-500">Cited in our payroll workflow</span>
      </p>
    )],
    [lists, "fa-list-check", (
      <ul className="space-y-2 text-sm font-bold">
        {SAMPLE.docs.map((d, i) => (
          <li key={d} className="flex items-center gap-2.5">
            <span className="grid h-5 w-5 shrink-0 place-items-center rounded-md border-2 border-(--c) text-[10px] text-(--c)">
              <motion.i className="fa-solid fa-check" aria-hidden="true" initial={{ scale: 0 }} whileInView={{ scale: 1 }} viewport={{ once: true, margin: "-60px" }} transition={{ ...spring, delay: 0.2 + i * 0.25 }} />
            </span>
            {d}
          </li>
        ))}
      </ul>
    )],
  ];
  return (
    <>
      <div className="grid items-center gap-x-12 gap-y-6 rounded-[2rem] px-6 py-8 text-white sm:px-10 lg:grid-cols-2"
        style={{ background: "radial-gradient(70% 150% at 100% 50%, rgb(34 197 94 / 0.32), transparent 65%), linear-gradient(115deg, var(--color-navy-950), var(--color-navy-800))" }}>
        <div>
          <h3 className="text-2xl leading-tight font-extrabold sm:text-3xl">{main.title}</h3>
          <p className="mt-2 max-w-md leading-relaxed text-navy-200">{main.text}</p>
        </div>
        <div className="flex items-center">
          <ul className="grid w-[72%] grid-cols-6 gap-1.5 sm:w-[62%] sm:gap-2">
            {appServices.map((s) => (
              <li key={s.id}>
                <a href={`#/services/${s.id}`} title={shortTitle(s)} className="grid aspect-square place-items-center rounded-lg bg-white/10 text-xs text-green-400 shadow-[0_3px_0_var(--color-navy-950)] transition-colors hover:bg-white/20 sm:rounded-xl sm:text-base">
                  <i className={s.icon} aria-hidden="true" /><span className="sr-only">{shortTitle(s)}</span>
                </a>
              </li>
            ))}
          </ul>
          <div className="relative min-w-6 flex-1 self-stretch">
            <svg viewBox="0 0 100 100" preserveAspectRatio="none" fill="none" aria-hidden="true" className="absolute inset-0 h-full w-full">
              {[25, 75].map((y) => (
                <path key={y} d={`M6 ${y} C 55 ${y} 45 50 94 50`} vectorEffect="non-scaling-stroke" strokeWidth="2.5" strokeLinecap="round" strokeDasharray="3 7" className="flow stroke-green-400" />
              ))}
            </svg>
          </div>
          <span aria-hidden="true" className="font-display grid h-12 w-12 shrink-0 place-items-center rounded-full bg-white text-2xl font-extrabold text-green-600 shadow-[0_0_0_6px_rgb(74_222_128/0.2),0_0_28px_rgb(74_222_128/0.6)] sm:h-16 sm:w-16 sm:text-3xl">₹</span>
        </div>
      </div>
      <div className="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        {cards.map(([r, icon, proof], i) => (
          <div key={r.title} className="reason flex flex-col p-6" style={{ "--c": RAMP[i] }}>
            <span className="grid h-11 w-11 place-items-center rounded-xl bg-(--c) text-lg text-white"><i className={`fa-solid ${icon}`} aria-hidden="true" /></span>
            <h3 className="mt-4 text-lg leading-snug font-extrabold">{r.title}</h3>
            <p className="mt-1.5 text-sm leading-relaxed text-navy-600">{r.text}</p>
            <div className="mt-auto pt-5">{proof}</div>
          </div>
        ))}
      </div>
    </>
  );
}

// Steps 1-2 happen once; 3-4 are the loop that repeats every month, so they get their own dark panel
function Steps() {
  const groups = [
    ["Once, to get started", "fa-flag", STEPS.slice(0, 2)],
    ["Then every month", "fa-rotate", STEPS.slice(2)],
  ];
  return (
    <div className="relative grid gap-5 lg:grid-cols-2">
      {groups.map(([name, icon, steps], g) => (
        <div key={name} className={`flex flex-col rounded-[2rem] p-5 sm:p-6 ${g ? "text-white" : "border-2 border-navy-100 bg-navy-50"}`}
          style={g ? { background: "radial-gradient(80% 120% at 100% 0%, rgb(34 197 94 / 0.3), transparent 60%), linear-gradient(140deg, var(--color-navy-900), var(--color-navy-800))" } : undefined}>
          <p className={`font-display mb-4 flex items-center gap-2.5 text-lg font-bold ${g ? "text-green-400" : "text-navy-600"}`}>
            <i className={`fa-solid ${icon} ${g ? "animate-[spin_8s_linear_infinite] motion-reduce:animate-none" : ""}`} aria-hidden="true" />{name}
          </p>
          <ol start={g * 2 + 1} className="grid flex-1 gap-3 sm:grid-cols-2">
            {steps.map((s, i) => (
              <li key={s.title} className={`rounded-2xl p-5 ${g ? "bg-white/10" : "bg-white shadow-[0_4px_0_var(--color-navy-100)]"}`}>
                <span className="font-display grid h-11 w-11 place-items-center rounded-full bg-green-400 text-lg font-extrabold text-navy-950 shadow-[0_4px_0_var(--color-green-700)]">{g * 2 + i + 1}</span>
                <h3 className="mt-4 text-lg leading-snug font-extrabold">{s.title}</h3>
                <p className={`mt-1.5 text-sm leading-relaxed ${g ? "text-navy-200" : "text-navy-600"}`}>{s.text}</p>
              </li>
            ))}
          </ol>
        </div>
      ))}
      <span aria-hidden="true" className="absolute top-1/2 left-1/2 grid h-11 w-11 -translate-1/2 place-items-center rounded-full border-4 border-white bg-green-400 text-navy-950 max-lg:hidden"><i className="fa-solid fa-arrow-right" /></span>
    </div>
  );
}

function Tools() {
  const preview = computeTax({ income: 1200000, deductions: 200000, hra: 100000 });
  return (
    <div className="grid gap-5 lg:grid-cols-2">
      <a href="#/tds" className="card group flex flex-col p-7 transition-colors hover:border-green-400">
        <h3 className="text-xl font-extrabold">Look up any TDS or TCS rate</h3>
        <p className="mt-2 text-navy-600">Search by return code, old section or new IT Act 2025 section.</p>
        <div className="my-6 overflow-hidden rounded-2xl border-2 border-navy-100">
          {tdsMasterChart2027.filter((t) => ["1002", "1024", "1027"].includes(t.code)).map((t) => (
            <div key={t.code} className="flex items-center gap-3 border-b-2 border-navy-100 p-3 last:border-0">
              <span className="rounded-lg bg-navy-900 px-2 py-1 text-sm font-bold text-white tabular-nums">{t.code}</span>
              <span className="flex-1 text-sm font-bold">{t.nature}</span>
              <span className="font-display font-extrabold whitespace-nowrap text-green-600">{t.rate}</span>
            </div>
          ))}
        </div>
        <span className="btn btn-navy mt-auto self-start">Open the rate chart</span>
      </a>
      <a href="#/calculator" className="card group flex flex-col p-7 transition-colors hover:border-green-400">
        <h3 className="text-xl font-extrabold">Compare the new and old tax regime</h3>
        <p className="mt-2 text-navy-600">Tax Year 2026-27 slabs, with the ₹75,000 standard deduction.</p>
        <div className="my-6 space-y-4 rounded-2xl border-2 border-navy-100 p-4">
          <p className="text-sm font-bold text-navy-500">Example: ₹12,00,000 gross salary</p>
          <TaxBars {...preview} />
        </div>
        <span className="btn btn-navy mt-auto self-start">Try the calculator</span>
      </a>
    </div>
  );
}

function Reviews() {
  const ref = useRef(null);
  const [atStart, setAtStart] = useState(true);
  const [atEnd, setAtEnd] = useState(false);
  const sync = () => {
    const el = ref.current;
    setAtStart(el.scrollLeft < 8);
    setAtEnd(el.scrollLeft + el.clientWidth > el.scrollWidth - 8);
  };
  useEffect(sync, []);
  // one card (plus the gap-5) per click
  const slide = (dir) => ref.current.scrollBy({ left: dir * (ref.current.firstElementChild.offsetWidth + 20) });
  const arrow = "grid h-12 w-12 cursor-pointer place-items-center rounded-full border-2 border-navy-100 bg-white text-navy-700 shadow-[0_4px_0_var(--color-navy-100)] transition hover:border-green-400 hover:text-green-600 active:translate-y-1 active:shadow-none disabled:pointer-events-none disabled:opacity-40";
  return (
    <>
      <div className={`${wrap} mb-8 flex items-end justify-between gap-4`}>
        <h2 className="h2">What clients say.</h2>
        <div className="flex gap-2.5">
          <button className={arrow} aria-label="Previous reviews" disabled={atStart} onClick={() => slide(-1)}><i className="fa-solid fa-arrow-left" aria-hidden="true" /></button>
          <button className={arrow} aria-label="Next reviews" disabled={atEnd} onClick={() => slide(1)}><i className="fa-solid fa-arrow-right" aria-hidden="true" /></button>
        </div>
      </div>
      <ul ref={ref} onScroll={sync} className="flex snap-x snap-mandatory scroll-pl-4 gap-5 overflow-x-auto scroll-smooth px-4 pb-2 [scrollbar-width:none] motion-reduce:scroll-auto lg:scroll-pl-[max(1rem,calc((100vw-70rem)/2))] lg:px-[max(1rem,calc((100vw-70rem)/2))]">
        {REVIEWS.map((r, i) => (
          <li key={i} className="reason flex w-[85vw] max-w-md shrink-0 snap-start flex-col p-7 sm:p-8" style={{ "--c": RAMP[i % RAMP.length] }}>
            <div className="flex items-center justify-between">
              <span className="grid h-11 w-11 place-items-center rounded-xl bg-(--c) text-lg text-white"><i className="fa-solid fa-quote-left" aria-hidden="true" /></span>
              <span className="text-sm text-amber-400" role="img" aria-label="5 out of 5 stars">
                {[...Array(5)].map((_, n) => <i key={n} className="fa-solid fa-star ml-0.5" />)}
              </span>
            </div>
            <blockquote className="font-display mt-5 flex-1 text-xl leading-snug font-bold">{r.quote}</blockquote>
            <p className="mt-6 border-t-2 border-(--c)/15 pt-4 font-bold">{r.who}<span className="block text-sm font-normal text-navy-600">{r.where}</span></p>
          </li>
        ))}
      </ul>
      {SAMPLE_REVIEWS && <p className={`${wrap} mt-3 text-sm text-navy-500`}>Sample reviews shown for layout. Replace with real client reviews before launch.</p>}
    </>
  );
}

export function Home({ onQuote, onConsult }) {
  return (
    <>
      <Hero onQuote={onQuote} onConsult={onConsult} />
      <Portals />

      <section id="services" className={`${wrap} scroll-mt-24 py-16`}>
        <Reveal className="mb-10 max-w-2xl">
          <h2 className="h2">Twelve kinds of compliance, one team.</h2>
          <p className="mt-4 text-lg text-navy-600">Pick a service to see what it covers.</p>
        </Reveal>
        <ServiceExplorer />
      </section>

      <section className="bg-navy-50 py-16">
        <div className={wrap}>
          <Reveal className="mb-10 max-w-2xl">
            <h2 className="h2">Why finance teams hand this to us.</h2>
          </Reveal>
          <Reasons onConsult={onConsult} />
        </div>
      </section>

      <section className={`${wrap} py-16`}>
        <div className="mb-10 flex flex-wrap items-end justify-between gap-6">
          <div>
            <h2 className="h2">From first call to filed return.</h2>
            <p className="mt-4 max-w-xl text-lg text-navy-600">Four steps, and the last two repeat every month without you chasing anyone.</p>
          </div>
          <button className="btn btn-green" onClick={onQuote}>Start with a quote</button>
        </div>
        <Steps />
      </section>

      <section className="bg-navy-50 py-16">
        <div className={wrap}>
          <Reveal className="mb-10 max-w-2xl">
            <h2 className="h2">Free tools for Tax Year 2026-27.</h2>
          </Reveal>
          <Tools />
        </div>
      </section>

      <section className="py-16">
        <Reviews />
      </section>

      <section className="bg-linear-to-b from-green-50 to-green-100 py-16">
        <div className={`${wrap} grid gap-10 lg:grid-cols-[1fr_1.4fr]`}>
          <div className="self-start lg:sticky lg:top-28">
            <h2 className="h2">Questions we hear every month.</h2>
            <p className="mt-4 text-lg text-navy-600">Something else? <a href="#/contact" className="font-bold text-green-700 underline">Ask us directly.</a></p>
            <CoinMascot className="mx-auto mt-6 w-48 lg:mx-0 lg:mt-8 lg:w-64" />
          </div>
          <div className="space-y-3">
            {FAQ.map((f) => (
              <details key={f.q} className="card group px-6 py-1 open:border-green-400">
                <summary className="font-display flex cursor-pointer list-none items-center justify-between gap-4 py-4 text-lg font-bold [&::-webkit-details-marker]:hidden">
                  {f.q}
                  <i className="fa-solid fa-plus text-green-500 transition-transform duration-300 group-open:rotate-45" />
                </summary>
                <p className="pb-5 leading-relaxed text-navy-600">{f.a}</p>
              </details>
            ))}
          </div>
        </div>
      </section>

      <section className="px-4 py-16">
        <div className="relative mx-auto max-w-6xl overflow-hidden rounded-[2.5rem] bg-navy-900 px-6 py-16 text-center text-white">
          <Backdrop />
          <div className="relative mx-auto max-w-3xl">
            <h2 className="text-[clamp(1.9rem,4vw,2.75rem)] leading-tight font-extrabold tracking-tight">Hand over this month's filings.</h2>
            <p className="mx-auto mt-4 max-w-xl text-lg text-navy-200">Tell us your headcount and services for a retainer quote, or talk to a Chartered Accountant first.</p>
            <div className="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
              <CtaButtons onQuote={onQuote} onConsult={onConsult} />
            </div>
          </div>
        </div>
      </section>
    </>
  );
}
