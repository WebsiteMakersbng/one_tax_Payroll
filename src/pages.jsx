import { useState } from "react";
import { motion } from "motion/react";
import { tdsMasterChart2027 } from "./data";
import { computeTax, inr } from "./tax";
import { Breadcrumb, Eyebrow, Reveal, TaxBars, wrap } from "./ui";

/* ---------- Service detail ---------- */

function Tick() {
  return (
    <span aria-hidden="true" className="grid h-[1lh] shrink-0 place-items-center">
      <span className="grid h-3.5 w-3.5 translate-y-px place-items-center rounded-full bg-green-500 text-white">
        <i className="fa-solid fa-check text-[7px]" />
      </span>
    </span>
  );
}

function InfoBlocks({ blocks }) {
  return blocks.map((block) => (
    <section key={block.title} className="mt-8">
      <h3 className="mb-4 flex items-start gap-2 text-xs font-black tracking-widest text-green-600 uppercase">
        <i className={`${block.icon} mt-0.5`} />
        {block.title}
      </h3>
      <ol>
        {block.items.map((item, i) => (
          <Reveal key={item} delay={i * 0.05}>
            <li className="relative flex items-start gap-3 pb-3 sm:gap-4 sm:pb-4">
              {i < block.items.length - 1 && <span className="absolute top-9 bottom-0 left-[1.125rem] w-1 -translate-x-1/2 rounded bg-green-200 sm:top-10 sm:left-[1.25rem]" />}
              <span className="relative z-10 grid h-9 w-9 shrink-0 place-items-center rounded-full bg-green-500 text-sm font-black text-white shadow-[0_3px_0_var(--color-green-700)] sm:h-10 sm:w-10 sm:text-base">{i + 1}</span>
              <p className="card min-w-0 flex-1 p-3.5 text-sm leading-relaxed font-semibold sm:p-4 sm:text-base">{item}</p>
            </li>
          </Reveal>
        ))}
      </ol>
    </section>
  ));
}

export function ServicePage({ service, onQuote, onConsult }) {
  return (
    <div className={`${wrap} py-8`}>
      <Breadcrumb current={service.title} />
      <div className="rounded-[2rem] bg-navy-900 p-6 text-white sm:p-10">
        <motion.span className="grid h-16 w-16 place-items-center rounded-2xl bg-green-500 text-3xl shadow-[0_5px_0_var(--color-green-700)]" initial={{ opacity: 0 }} animate={{ opacity: 1 }}>
          <i className={service.icon} />
        </motion.span>
        <p className="mt-5 text-xs font-black tracking-widest text-green-400 uppercase">{service.category} · {service.badge}</p>
        <h1 className="mt-1 text-3xl leading-tight font-black sm:text-4xl">{service.title}</h1>
        <p className="mt-3 max-w-3xl leading-relaxed text-navy-200">{service.overview}</p>
        <div className="mt-6 flex flex-col gap-3 sm:flex-row">
          <button className="btn btn-green" onClick={onQuote}>Request Proposal</button>
          <button className="btn btn-white" onClick={onConsult}>Speak to CA Specialist</button>
        </div>
      </div>

      {service.blocks && <InfoBlocks blocks={service.blocks} />}

      {service.subservices.map((sub) => (
        <section key={sub.id} className="mt-12">
          <Reveal>
            <span className="chip">{sub.badge}</span>
            <h2 className="mt-3 text-2xl leading-tight font-black sm:text-3xl">{sub.title}</h2>
            <p className="mt-2 max-w-3xl leading-relaxed text-navy-600">{sub.description}</p>
          </Reveal>
          {sub.blocks && <InfoBlocks blocks={sub.blocks} />}
          <div className="mt-6 grid gap-6 lg:grid-cols-[2fr_1fr]">
            <div>
              <h3 className="mb-4 text-xs font-black tracking-widest text-green-600 uppercase"><i className="fa-solid fa-list-check mr-1" /> Standard Operating Procedure & Workflow</h3>
              <ol>
                {sub.workflow.map((step, i) => (
                  <Reveal key={i} delay={i * 0.05}>
                    <li className="relative flex gap-4 pb-4">
                      {i < sub.workflow.length - 1 && <span className="absolute top-10 bottom-0 left-[1.2rem] w-1 -translate-x-1/2 rounded bg-green-200" />}
                      <span className="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-green-500 font-black text-white shadow-[0_3px_0_var(--color-green-700)]">{i + 1}</span>
                      <p className="card flex-1 p-4 text-sm leading-relaxed font-semibold sm:text-base">{step}</p>
                    </li>
                  </Reveal>
                ))}
              </ol>
            </div>
            <Reveal delay={0.1} className="space-y-5">
              <div className="card p-5">
                <h3 className="mb-3 text-xs font-black tracking-widest text-navy-700 uppercase"><i className="fa-solid fa-folder-open mr-1 text-green-500" /> Required Documents Checklist</h3>
                <ul className="space-y-2 text-sm font-semibold">
                  {sub.docs.map((doc) => (
                    <li key={doc.title ?? doc} className="flex items-start gap-2">
                      <Tick />
                      {typeof doc === "string" ? doc : (
                        <div>
                          <span className="font-bold">{doc.title}</span>
                          <ul className="mt-2 space-y-2">
                            {doc.items.map((item) => (
                              <li key={item} className="flex items-start gap-2">
                                <Tick />
                                {item}
                              </li>
                            ))}
                          </ul>
                        </div>
                      )}
                    </li>
                  ))}
                </ul>
              </div>
              <div className="rounded-3xl border-2 border-green-200 bg-green-50 p-5">
                <h3 className="mb-2 text-xs font-black tracking-widest text-green-700 uppercase"><i className="fa-solid fa-gavel mr-1" /> Statutory Framework</h3>
                <p className="text-sm leading-relaxed font-semibold">{sub.statute}</p>
              </div>
            </Reveal>
          </div>
        </section>
      ))}
      {service.closingBlocks && <InfoBlocks blocks={service.closingBlocks} />}
    </div>
  );
}

/* ---------- TDS / TCS chart ---------- */

export function TdsPage() {
  const [query, setQuery] = useState("");
  const q = query.toLowerCase().trim();
  const rows = tdsMasterChart2027.filter((t) => [t.code, t.oldSec, t.newSec, t.nature].some((v) => v.toLowerCase().includes(q)));
  return (
    <div className={`${wrap} py-8`}>
      <Breadcrumb current="TDS & TCS Rate Chart" />
      <Eyebrow>IT Act 2025 Master Compliance Chart</Eyebrow>
      <h1 className="mt-1 text-3xl leading-tight font-black sm:text-4xl">TDS & TCS Rate Search (Tax Year 2026-27)</h1>
      <p className="mt-2 text-navy-600">Filter by Return Codes (1001-1092), Old Sections, or New IT Act 2025 Sections (Sec 392, 393, 394, 397).</p>
      <div className="mt-5 flex flex-wrap items-center gap-3">
        <label className="relative w-full max-w-md">
          <span className="sr-only">Search the rate chart</span>
          <i className="fa-solid fa-magnifying-glass absolute top-1/2 left-4 -translate-y-1/2 text-navy-300" />
          <input type="search" value={query} onChange={(e) => setQuery(e.target.value)} placeholder="Search code (1027), old sec (194C) or new sec (393)..." className="field pl-11" />
        </label>
        <span className="chip" aria-live="polite">{rows.length} of {tdsMasterChart2027.length} entries</span>
      </div>
      <div className="card mt-6 overflow-hidden">
        <div className="overflow-x-auto">
          <table className="w-full min-w-[720px] text-left text-sm">
            <thead className="bg-navy-900 text-xs tracking-wider text-white uppercase">
              <tr>
                {["Return Code", "Old Sec", "Nature of Payment", "New Section (IT Act 2025)", "Rate", "Threshold (₹)"].map((h) => <th key={h} className="p-3.5">{h}</th>)}
              </tr>
            </thead>
            <tbody className="font-semibold">
              {rows.map((t) => (
                <tr key={t.code} className="border-t-2 border-navy-100 transition-colors hover:bg-green-50">
                  <td className="p-3.5 font-mono font-bold text-green-700">{t.code}</td>
                  <td className="p-3.5 font-mono text-navy-500">{t.oldSec}</td>
                  <td className="p-3.5">{t.nature}</td>
                  <td className="p-3.5 font-mono text-navy-700">{t.newSec}</td>
                  <td className="p-3.5 font-black whitespace-nowrap">{t.rate}</td>
                  <td className="p-3.5 text-navy-600">{t.threshold}</td>
                </tr>
              ))}
              {!rows.length && <tr><td colSpan={6} className="p-8 text-center text-navy-500">No matching return code, section or nature of payment found.</td></tr>}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
}

/* ---------- Tax calculator ---------- */

const CALC_FIELDS = [
  ["income", "Gross Annual Salary / Income CTC (₹)"],
  ["deductions", "Chapter VI-A Deductions (80C, 80D - Old Regime)"],
  ["hra", "HRA & LTA Exemptions (Old Regime)"],
];

export function CalculatorPage({ onConsult }) {
  const [values, setValues] = useState({ income: 1200000, deductions: 200000, hra: 100000 });
  const { newTax, oldTax } = computeTax(values);
  const diff = Math.round(oldTax) - Math.round(newTax);
  return (
    <div className={`${wrap} py-8`}>
      <Breadcrumb current="Tax Calculator" />
      <Eyebrow>Tax Year 2026-27 (AY 2027-28) Calculator</Eyebrow>
      <h1 className="mt-1 text-3xl leading-tight font-black sm:text-4xl">Sec 115BAC New Regime vs Old Tax Regime</h1>
      <p className="mt-2 max-w-3xl text-navy-600">Compare tax outflows incorporating the ₹75,000 Standard Deduction and ₹7 Lakh Zero-Tax Rebate under Sec 87A for Tax Year 2026-27.</p>
      <div className="mt-6 grid gap-6 lg:grid-cols-2">
        <div className="card space-y-4 p-6">
          <h2 className="text-lg font-black">Financial Income Inputs</h2>
          {CALC_FIELDS.map(([name, label]) => (
            <label key={name} className="block">
              <span className="label">{label}</span>
              <input type="number" min="0" inputMode="numeric" value={values[name]} onChange={(e) => setValues({ ...values, [name]: e.target.value })} className="field font-mono" />
            </label>
          ))}
        </div>
        <div className="card flex flex-col gap-4 p-6">
          <h2 className="text-lg font-black">Tax Year 2026-27 Outflow Comparison</h2>
          <TaxBars newTax={newTax} oldTax={oldTax} />
          <p className="rounded-2xl border-2 border-green-200 bg-green-50 p-4 text-sm font-semibold" aria-live="polite">
            {diff > 0 && <><strong className="text-green-700">New Regime saves {inr(diff)}!</strong> Ideal choice for Tax Year 2026-27 without investment proofs.</>}
            {diff < 0 && <><strong className="text-navy-700">Old Regime saves {inr(-diff)}!</strong> Submitting 80C & HRA proof reduces tax outflow.</>}
            {diff === 0 && "Both tax regimes result in identical tax liability for Tax Year 2026-27."}
          </p>
          <p className="text-xs text-navy-500">Indicative estimate including 4% cess; surcharge and marginal relief are not applied.</p>
          <button className="btn btn-green mt-auto" onClick={onConsult}>Get Corporate Tax Declaration Audit</button>
        </div>
      </div>
    </div>
  );
}
