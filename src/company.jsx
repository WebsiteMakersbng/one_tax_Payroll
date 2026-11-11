import { appServices } from "./data";
import { REASONS, STEPS, TRACKED } from "./content";
import { Backdrop, EMAIL, PHONE, Reveal, TEL, mailForm, wrap } from "./ui";

const DOTS = { backgroundImage: "radial-gradient(rgb(255 255 255 / 0.08) 1.5px, transparent 1.5px)", backgroundSize: "24px 24px" };
// category names in the order they first appear
const CATEGORIES = [...new Set(appServices.map((s) => s.category))];
// services with same-category neighbours, so the About page's file colours run in order
const FILES = appServices.toSorted((a, b) => CATEGORIES.indexOf(a.category) - CATEGORIES.indexOf(b.category));

function PageHero({ title, backdrop, children }) {
  return (
    <section className="relative overflow-hidden bg-navy-900 text-white">
      <Backdrop variant={backdrop} />
      <div className={`${wrap} relative py-16 lg:py-24`}>
        <h1 className="text-[clamp(2.5rem,6vw,4.25rem)] leading-[1.05] font-extrabold">{title}</h1>
        <p className="mt-4 max-w-xl leading-relaxed text-navy-200 sm:text-lg">{children}</p>
      </div>
    </section>
  );
}

export function AboutPage({ onQuote, onConsult }) {
  return (
    <>
      <PageHero title="Your compliance team." backdrop="swell">
        Payroll, GST, TDS, EPF and ESI, run by a Chartered Accountant-led team.
      </PageHero>

      <section className={`${wrap} py-16`}>
        <h2 className="h2 max-w-2xl">What we take off your desk.</h2>
        <p className="mt-3 text-lg text-navy-600">{appServices.length} services across {CATEGORIES.length} kinds of work. Open one to see how we run it.</p>
        {/* each service is a file: a tab coloured by its category, a sheet of paper that slides up on hover, and the file itself.
            The category colours step from the site's navy to its green, so related files sit together by colour. */}
        <ul className="mt-10 grid gap-x-5 gap-y-8 sm:grid-cols-2 lg:grid-cols-4">
          {FILES.map((s) => (
            <li key={s.id} className="group relative pt-8 transition-transform duration-300 hover:-translate-y-1.5"
              style={{ "--c": `color-mix(in oklab, var(--color-navy-700), var(--color-green-600) ${Math.round((CATEGORIES.indexOf(s.category) / (CATEGORIES.length - 1)) * 100)}%)` }}>
              <span aria-hidden="true" className="absolute inset-x-3 top-4 h-8 rounded-t-lg border-2 border-navy-100 bg-white transition-transform duration-300 group-hover:-translate-y-2.5" />
              <span className="absolute top-0 left-0 rounded-t-xl bg-(--c) px-4 pt-1.5 pb-2.5 text-sm font-bold text-white">{s.category}</span>
              <a href={`#/services/${s.id}`} className="reason relative flex h-full flex-col rounded-tl-none p-5">
                <span className="flex items-start justify-between">
                  <span className="grid h-11 w-11 place-items-center rounded-xl bg-(--c) text-lg text-white"><i className={s.icon} aria-hidden="true" /></span>
                  <i className="fa-solid fa-arrow-right mt-1 text-(--c) opacity-0 transition duration-300 group-hover:translate-x-1 group-hover:opacity-100" aria-hidden="true" />
                </span>
                <h3 className="mt-4 mb-4 text-lg leading-snug font-extrabold">{s.title.split(" (")[0]}</h3>
                <span className="mt-auto self-start rounded-full border-2 border-(--c)/20 bg-white px-3 py-1 text-xs font-bold text-(--c)">{s.badge}</span>
              </a>
            </li>
          ))}
        </ul>
      </section>

      <section className="bg-navy-50 py-16">
        <div className={`${wrap} grid gap-12 lg:grid-cols-2`}>
          <div>
            <h2 className="h2">How we work.</h2>
            <ul className="mt-8 space-y-7">
              {REASONS.map((r) => (
                <li key={r.title}>
                  <h3 className="text-xl font-extrabold">{r.title}</h3>
                  <p className="mt-1 max-w-md leading-relaxed text-navy-600">{r.text}</p>
                </li>
              ))}
            </ul>
          </div>
          <div className="self-start rounded-[2rem] bg-navy-900 p-8 text-white lg:sticky lg:top-28" style={DOTS}>
            <h2 className="text-2xl font-extrabold">What we are tracking for Tax Year 2026-27</h2>
            <ul className="mt-6 space-y-4">
              {TRACKED.map((t) => (
                <li key={t} className="flex items-start gap-3 leading-relaxed text-navy-200"><i className="fa-solid fa-circle-check mt-1 text-green-400" />{t}</li>
              ))}
            </ul>
          </div>
        </div>
      </section>

      <section className={`${wrap} py-16`}>
        <h2 className="h2 max-w-2xl">Working with us.</h2>
        <ol className="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
          {STEPS.map((s, i) => (
            <Reveal key={s.title} delay={i * 0.08}>
              <li className="card h-full p-6">
                <span className="font-display grid h-12 w-12 place-items-center rounded-full bg-green-500 text-xl font-extrabold text-white shadow-[0_4px_0_var(--color-green-700)]">{i + 1}</span>
                <h3 className="mt-4 text-xl font-extrabold">{s.title}</h3>
                <p className="mt-1 leading-relaxed text-navy-600">{s.text}</p>
              </li>
            </Reveal>
          ))}
        </ol>
        <div className="mt-10 flex flex-col gap-3 sm:flex-row">
          <button className="btn btn-green" onClick={onQuote}>Get a custom quote</button>
          <button className="btn btn-white" onClick={onConsult}>Book a CA consultation</button>
        </div>
      </section>
    </>
  );
}

export function ContactPage({ onQuote, onConsult }) {
  const way = "font-display block text-xl font-bold break-words text-white transition-colors hover:text-green-400 sm:text-2xl";
  return (
    <>
      <PageHero title="Talk to us." backdrop="links">
        Call, write, or send the form below.
      </PageHero>

      <section className={`${wrap} grid gap-8 py-16 lg:grid-cols-[1fr_1.2fr]`}>
        <div className="self-start rounded-[2rem] bg-navy-900 p-8 text-white" style={DOTS}>
          <p className="text-sm font-bold text-green-400">Phone</p>
          <a href={TEL} className={way}>{PHONE}</a>
          <p className="mt-6 text-sm font-bold text-green-400">Email</p>
          <a href={`mailto:${EMAIL}`} className={way}>{EMAIL}</a>
          <div className="mt-8 flex flex-col gap-3">
            <button className="btn btn-green" onClick={onQuote}>Get a custom quote</button>
            <button className="btn btn-white" onClick={onConsult}>Book a CA consultation</button>
          </div>
        </div>

        <form onSubmit={mailForm("Website enquiry")} className="card space-y-4 p-6 sm:p-8">
          <h2 className="text-2xl font-extrabold">Send a message</h2>
          <div className="grid gap-4 sm:grid-cols-2">
            <label className="block"><span className="label">Your name *</span>
              <input name="Name" required autoComplete="name" className="field" /></label>
            <label className="block"><span className="label">Company</span>
              <input name="Company" autoComplete="organization" className="field" /></label>
            <label className="block"><span className="label">Work email *</span>
              <input name="Email" type="email" required autoComplete="email" className="field" /></label>
            <label className="block"><span className="label">Phone</span>
              <input name="Phone" type="tel" autoComplete="tel" className="field" /></label>
          </div>
          <label className="block"><span className="label">What do you need help with?</span>
            <select name="Topic" className="field">
              {appServices.map((s) => <option key={s.id}>{s.title}</option>)}
              <option>Something else</option>
            </select></label>
          <label className="block"><span className="label">Message *</span>
            <textarea name="Message" required rows={5} className="field" /></label>
          <button className="btn btn-green w-full sm:w-auto">Send message</button>
          <p className="text-sm text-navy-500">This opens your email app with the message ready to send to {EMAIL}.</p>
        </form>
      </section>
    </>
  );
}
