// Slabs as [lower bound, rate]; figures come from the original site content (Tax Year 2026-27).
const NEW_SLABS = [[0, 0], [4e5, 0.05], [8e5, 0.1], [12e5, 0.15], [16e5, 0.2], [20e5, 0.25], [24e5, 0.3]];
const OLD_SLABS = [[0, 0], [2.5e5, 0.05], [5e5, 0.2], [10e5, 0.3]];
const CESS = 1.04;

const slabTax = (net, slabs) =>
  slabs.reduce((tax, [from, rate], i) => tax + Math.max(0, Math.min(net, slabs[i + 1]?.[0] ?? Infinity) - from) * rate, 0);

export function computeTax({ income, deductions, hra }) {
  const n = (v) => Math.max(0, Number(v) || 0);
  const newNet = Math.max(0, n(income) - 75000);
  const oldNet = Math.max(0, n(income) - 50000 - n(deductions) - n(hra));
  return {
    // Sec 87A rebate: zero tax up to 7L (new) / 5L (old) net income, as in the original content
    newTax: newNet <= 7e5 ? 0 : slabTax(newNet, NEW_SLABS) * CESS,
    oldTax: oldNet <= 5e5 ? 0 : slabTax(oldNet, OLD_SLABS) * CESS,
  };
}

export const inr = (n) => "₹" + Math.round(n).toLocaleString("en-IN");
