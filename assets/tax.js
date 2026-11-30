// Slabs as [lower bound, rate]; figures come from the original site content (Tax Year 2026-27).
// Mirrors src/tax.php, which renders the first paint server-side.
const NEW_SLABS = [[0, 0], [400000, 0.05], [800000, 0.1], [1200000, 0.15], [1600000, 0.2], [2000000, 0.25], [2400000, 0.3]];
const OLD_SLABS = [[0, 0], [250000, 0.05], [500000, 0.2], [1000000, 0.3]];
const CESS = 1.04;

const slabTax = (net, slabs) =>
  slabs.reduce((tax, [from, rate], i) => tax + Math.max(0, Math.min(net, slabs[i + 1]?.[0] ?? Infinity) - from) * rate, 0);

export function computeTax({ income, deductions, hra }) {
  const n = (v) => Math.max(0, Number(v) || 0);
  const newNet = Math.max(0, n(income) - 75000);
  const oldNet = Math.max(0, n(income) - 50000 - n(deductions) - n(hra));
  return {
    // Sec 87A rebate: zero tax up to 7L (new) / 5L (old) net income, as in the original content
    newTax: newNet <= 700000 ? 0 : slabTax(newNet, NEW_SLABS) * CESS,
    oldTax: oldNet <= 500000 ? 0 : slabTax(oldNet, OLD_SLABS) * CESS,
  };
}

export const inr = (n) => "₹" + Math.round(n).toLocaleString("en-IN");
