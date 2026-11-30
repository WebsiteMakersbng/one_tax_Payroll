import test from "node:test";
import assert from "node:assert/strict";
import { computeTax } from "../assets/tax.js";

const round = ({ newTax, oldTax }) => [Math.round(newTax), Math.round(oldTax)];

test("default inputs match the original calculator", () => {
  assert.deepEqual(round(computeTax({ income: 1200000, deductions: 200000, hra: 100000 })), [54600, 85800]);
});

test("rebate zeroes tax at the threshold, top slab applies above 24L", () => {
  assert.deepEqual(round(computeTax({ income: 775000, deductions: 0, hra: 0 })), [0, 59800]);
  // new: 3,00,000 on first 24L + 30% of 5,25,000, plus 4% cess
  assert.equal(round(computeTax({ income: 3000000, deductions: 0, hra: 0 }))[0], 475800);
});

test("empty or negative input is treated as zero", () => {
  assert.deepEqual(round(computeTax({ income: "", deductions: -5, hra: "x" })), [0, 0]);
});
