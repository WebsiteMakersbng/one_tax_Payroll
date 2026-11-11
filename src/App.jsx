import { useEffect, useRef, useState, useSyncExternalStore } from "react";
import { AnimatePresence, MotionConfig, motion } from "motion/react";
import { appServices } from "./data";
import { Home } from "./Home";
import { AboutPage, ContactPage } from "./company";
import { CalculatorPage, ServicePage, TdsPage } from "./pages";
import { EMAIL, PHONE, TEL, mailForm } from "./ui";

const NAV = [
  ["#/services", "Services"],
  ["#/tds", "TDS chart"],
  ["#/calculator", "Calculator"],
  ["#/about", "About"],
  ["#/contact", "Contact"],
];
const QUOTE_SERVICES = [
  "End-to-End Payroll", "Billing & E-Invoicing", "TDS/TCS Compliance (IT Act 2025)", "Income Tax Returns",
  "EPFO Payroll", "GST Full Suite", "Bookkeeping & BRS", "ESIC Filings",
  "Professional Tax", "FSSAI Food License", "Trademark Application", "MSME Registration",
];

const subscribe = (cb) => {
  addEventListener("hashchange", cb);
  return () => removeEventListener("hashchange", cb);
};
const useHash = () => useSyncExternalStore(subscribe, () => location.hash || "#/");

function Logo() {
  return (
    <a href="#/" className="group flex items-center gap-2.5">
      <span className="grid h-11 w-11 shrink-0 place-items-center rounded-full border-2 border-green-500 bg-green-50 p-1 transition-transform duration-300 group-hover:scale-110 group-hover:-rotate-12">
        <svg viewBox="0 0 100 100" className="h-full w-full text-green-500" aria-hidden="true">
          <ellipse cx="50" cy="50" rx="46" ry="36" fill="none" stroke="currentColor" strokeWidth="7" />
          <path d="M 20 40 Q 50 25 80 32 L 75 65 Q 45 58 15 68 Z" fill="#fff" />
          <text x="50" y="54" fontFamily="Arial, sans-serif" fontWeight="bold" fontSize="24" fill="#15803d" textAnchor="middle">₹</text>
        </svg>
      </span>
      <span>
        <span className="font-display block text-2xl leading-none font-extrabold tracking-tight text-white">
          One<span className="text-green-400">Tax</span>Payroll
        </span>
        <span className="mt-1 block text-[11px] font-bold text-green-400">Your Business. Our Compliance</span>
      </span>
    </a>
  );
}

function Header({ current, onQuote }) {
  const [open, setOpen] = useState(false);
  const link = (href) => `rounded-xl px-3 py-2 font-bold transition hover:bg-navy-800 hover:text-white ${current === href ? "text-green-400" : "text-navy-200"}`;
  return (
    <header className="sticky top-0 z-40 bg-navy-900">
      <div className="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-3">
        <Logo />
        <nav className="hidden items-center lg:flex">
          {NAV.map(([href, label]) => <a key={href} href={href} className={link(href)}>{label}</a>)}
        </nav>
        <div className="flex items-center gap-2">
          <button className="btn btn-green max-sm:hidden" onClick={onQuote}>Get a quote</button>
          <button className="grid h-11 w-11 cursor-pointer place-items-center rounded-xl border-2 border-navy-700 text-lg text-white lg:hidden" aria-label="Menu" aria-expanded={open} onClick={() => setOpen(!open)}>
            <i className={`fa-solid ${open ? "fa-xmark" : "fa-bars"}`} />
          </button>
        </div>
      </div>
      <AnimatePresence>
        {open && (
          <motion.nav initial={{ height: 0, opacity: 0 }} animate={{ height: "auto", opacity: 1 }} exit={{ height: 0, opacity: 0 }} className="overflow-hidden border-t-2 border-navy-800 lg:hidden">
            <div className="flex flex-col gap-1 px-4 py-3" onClick={() => setOpen(false)}>
              {NAV.map(([href, label]) => <a key={href} href={href} className={link(href)}>{label}</a>)}
              <button className="btn btn-green mt-2 mb-1" onClick={onQuote}>Get a quote</button>
            </div>
          </motion.nav>
        )}
      </AnimatePresence>
    </header>
  );
}

function Footer() {
  const heading = "mb-3 font-display text-lg font-bold text-white";
  const hover = "transition hover:text-green-400";
  return (
    <footer className="bg-navy-950 text-navy-200">
      <div className="mx-auto grid max-w-6xl gap-10 px-4 py-14 md:grid-cols-[1.3fr_2fr_1fr_1fr]">
        <div>
          <Logo />
          <p className="mt-4 max-w-xs text-sm leading-relaxed">Payroll, invoicing and Income Tax Act 2025 compliance for Tax Year 2026-27.</p>
        </div>
        <div>
          <h3 className={heading}>Services</h3>
          <ul className="grid gap-x-6 gap-y-2 text-sm sm:grid-cols-2">
            {appServices.map((s) => (
              <li key={s.id}><a href={`#/services/${s.id}`} className={hover}>{s.title.split(" (")[0]}</a></li>
            ))}
          </ul>
        </div>
        <div>
          <h3 className={heading}>Company</h3>
          <ul className="space-y-2 text-sm">
            {NAV.slice(1).map(([href, label]) => <li key={href}><a href={href} className={hover}>{label}</a></li>)}
          </ul>
        </div>
        <div>
          <h3 className={heading}>Contact</h3>
          <ul className="space-y-2 text-sm">
            <li><a href={TEL} className={hover}>{PHONE}</a></li>
            <li><a href={`mailto:${EMAIL}`} className={`break-all ${hover}`}>{EMAIL}</a></li>
          </ul>
        </div>
      </div>
      <p className="border-t border-navy-800 px-4 py-4 text-center text-xs text-navy-300">© {new Date().getFullYear()} OneTaxPayroll. Your Business. Our Compliance.</p>
    </footer>
  );
}

// Native <dialog> gives focus trapping, Esc-to-close and the backdrop for free
function Modal({ open, onClose, icon, title, sub, children }) {
  const ref = useRef(null);
  useEffect(() => {
    const d = ref.current;
    if (open && !d.open) d.showModal();
    if (!open && d.open) d.close();
  }, [open]);
  return (
    <dialog ref={ref} onClose={onClose} onClick={(e) => e.target === ref.current && onClose()} className="m-auto w-[calc(100%-2rem)] max-w-lg rounded-3xl border-2 border-navy-100 bg-white p-0 text-navy-900 backdrop:bg-navy-950/60 backdrop:backdrop-blur-sm">
      <div className="relative p-6 sm:p-8">
        <button onClick={onClose} aria-label="Close" className="absolute top-4 right-4 grid h-9 w-9 cursor-pointer place-items-center rounded-full text-lg text-navy-500 hover:bg-navy-50">
          <i className="fa-solid fa-xmark" />
        </button>
        <h3 className="flex items-center gap-2 pr-8 text-2xl font-extrabold"><i className={`${icon} text-green-500`} /> {title}</h3>
        <p className="mt-1 mb-5 text-sm text-navy-500">{sub}</p>
        {children}
      </div>
    </dialog>
  );
}

export default function App() {
  const hash = useHash();
  const [modal, setModal] = useState(null);
  const [, page, id] = hash.split("/");
  const service = page === "services" && appServices.find((s) => s.id === id);
  const actions = { onQuote: () => setModal("quote"), onConsult: () => setModal("consult") };
  const close = () => setModal(null);

  useEffect(() => {
    if (page === "services" && !service) document.getElementById("services")?.scrollIntoView();
    else scrollTo({ top: 0, behavior: "instant" });
  }, [hash]);

  let key = "home";
  let view = <Home {...actions} />;
  if (service) [key, view] = [service.id, <ServicePage service={service} {...actions} />];
  else if (page === "tds") [key, view] = ["tds", <TdsPage />];
  else if (page === "calculator") [key, view] = ["calculator", <CalculatorPage {...actions} />];
  else if (page === "about") [key, view] = ["about", <AboutPage {...actions} />];
  else if (page === "contact") [key, view] = ["contact", <ContactPage {...actions} />];

  return (
    <MotionConfig reducedMotion="user">
      <div className="bg-green-500 px-4 py-1.5 text-center text-xs font-bold text-navy-950 sm:text-sm">
        Tax Year 2026-27 is live: IT Act 2025 Forms 130-133, Sec 392/393/394 and the ₹25,000 EPFO wage cap
      </div>
      <Header current={`#/${page || ""}`} onQuote={actions.onQuote} />
      <motion.main key={key} initial={{ opacity: 0 }} animate={{ opacity: 1 }} transition={{ duration: 0.35 }} className="min-h-[70vh] overflow-x-clip">
        {view}
      </motion.main>
      <Footer />

      <Modal open={modal === "quote"} onClose={close} icon="fa-solid fa-file-invoice-dollar" title="Request a retainer quote" sub="Tell us your headcount and the services you need.">
        <form onSubmit={mailForm("Retainership quote request", close)} className="space-y-4">
          <label className="block"><span className="label">Company / Entity Name *</span>
            <input name="Company" required placeholder="e.g. Acme Digital Solutions Pvt Ltd" className="field" /></label>
          <div className="grid gap-3 sm:grid-cols-2">
            <label className="block"><span className="label">Phone Number *</span>
              <input name="Phone" type="tel" required placeholder={PHONE} className="field" /></label>
            <label className="block"><span className="label">Headcount Range</span>
              <select name="Headcount" className="field">
                <option>1 - 15 Employees</option><option>16 - 50 Employees</option><option>51 - 200 Employees</option><option>200+ Enterprise</option>
              </select></label>
          </div>
          <fieldset>
            <legend className="label">Select Services Required:</legend>
            <div className="grid max-h-40 gap-2 overflow-y-auto rounded-2xl border-2 border-navy-100 bg-navy-50 p-3 text-sm font-bold sm:grid-cols-2">
              {QUOTE_SERVICES.map((s, i) => (
                <label key={s} className="flex items-center gap-2"><input type="checkbox" name="Service" value={s} defaultChecked={i < 3} className="h-4 w-4 accent-green-500" /> {s}</label>
              ))}
            </div>
          </fieldset>
          <button className="btn btn-green w-full">Request quote</button>
        </form>
      </Modal>

      <Modal open={modal === "consult"} onClose={close} icon="fa-solid fa-user-tie" title="Book a CA consultation" sub="A 1-on-1 session with senior Chartered Accountants & Compliance Officers.">
        <form onSubmit={mailForm("CA consultation request", close)} className="space-y-4">
          <label className="block"><span className="label">Your Full Name *</span>
            <input name="Name" required placeholder="John Doe" className="field" /></label>
          <label className="block"><span className="label">Official Work Email *</span>
            <input name="Email" type="email" required placeholder="john@company.com" className="field" /></label>
          <label className="block"><span className="label">Consultation Date & Time *</span>
            <input name="Preferred slot" type="datetime-local" required className="field" /></label>
          <button className="btn btn-green w-full">Request consultation</button>
        </form>
      </Modal>
    </MotionConfig>
  );
}
