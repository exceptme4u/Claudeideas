/**
 * Core salary tax calculation engine.
 * Works with any country's TAX_DATA object loaded from assets/data/[country].js
 *
 * Expected TAX_DATA shape:
 * {
 *   country, currency, currencySymbol, taxYear,
 *   slabs: [{ min, max, rate, fixedTax }],
 *   deductions: [{ name, rate, max, label, fixedAmount? }]
 * }
 */

/**
 * Calculate income tax from progressive slabs.
 * @param {number} annualGross
 * @param {Array}  slabs
 * @returns {number} total annual income tax
 */
function calculateIncomeTax(annualGross, slabs) {
  let tax = 0;
  for (let i = 0; i < slabs.length; i++) {
    const slab = slabs[i];
    if (annualGross <= slab.min) break;
    const taxable = Math.min(annualGross, slab.max ?? Infinity) - slab.min;
    tax = slab.fixedTax + (taxable * slab.rate);
  }
  return Math.max(0, tax);
}

/**
 * Calculate all deductions (social security, pension, health, etc.)
 * @param {number} annualGross
 * @param {Array}  deductions
 * @returns {Array} [{ name, label, amount }]
 */
function calculateDeductions(annualGross, deductions) {
  return deductions.map(function(d) {
    let amount;
    if (d.fixedAmount !== undefined) {
      amount = d.fixedAmount;
    } else {
      amount = annualGross * d.rate;
      if (d.max !== null && d.max !== undefined) {
        amount = Math.min(amount, d.max);
      }
    }
    return { name: d.name, label: d.label, amount: Math.round(amount) };
  });
}

/**
 * Main calculation function — called on button click.
 * Reads TAX_DATA from the global scope (loaded per country page).
 */
function calculateSalary() {
  const input = parseAmount(document.getElementById('grossSalary').value);
  if (!input || input <= 0) {
    alert('Please enter a valid salary amount.');
    return;
  }

  const period = document.querySelector('.toggle-group button.active')?.dataset.period || 'monthly';
  const annualGross = period === 'monthly' ? input * 12 : input;
  const monthlyGross = annualGross / 12;

  const incomeTax  = calculateIncomeTax(annualGross, TAX_DATA.slabs);
  const deductions = calculateDeductions(annualGross, TAX_DATA.deductions);
  const totalDeductions = deductions.reduce((sum, d) => sum + d.amount, 0);
  const totalTax = incomeTax + totalDeductions;
  const annualNet = annualGross - totalTax;
  const monthlyNet = annualNet / 12;

  renderResults({
    annualGross, monthlyGross,
    incomeTax, deductions,
    totalTax, annualNet, monthlyNet,
    symbol: TAX_DATA.currencySymbol
  });

  renderChart({ annualNet, incomeTax, totalDeductions });
}

/**
 * Render the results section with calculated values.
 */
function renderResults(data) {
  const s = data.symbol;
  const fmt = (n) => formatCurrency(n, TAX_DATA.currency, s);

  // Net pay highlight
  document.getElementById('netMonthly').textContent  = fmt(data.monthlyNet);
  document.getElementById('netAnnual').textContent   = fmt(data.annualNet);

  // Breakdown table body
  let rows = `
    <tr>
      <td>Gross Salary (Annual)</td>
      <td>${fmt(data.annualGross)}</td>
    </tr>
    <tr class="deduction">
      <td>Income Tax</td>
      <td>− ${fmt(data.incomeTax)}</td>
    </tr>
  `;

  data.deductions.forEach(function(d) {
    rows += `<tr class="deduction">
      <td>${d.label}</td>
      <td>− ${fmt(d.amount)}</td>
    </tr>`;
  });

  rows += `<tr class="total-row">
    <td>Net Annual Pay</td>
    <td>${fmt(data.annualNet)}</td>
  </tr>`;

  document.getElementById('breakdownBody').innerHTML = rows;

  // Show results section
  document.getElementById('resultsSection').classList.add('visible');
  document.getElementById('resultsSection').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

/**
 * Draw the donut chart using Canvas API (no library needed).
 */
function renderChart(data) {
  const canvas = document.getElementById('salaryChart');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');
  const total = data.annualNet + data.incomeTax + data.totalDeductions;

  const segments = [
    { value: data.annualNet,        color: '#16a34a', label: 'Net Pay' },
    { value: data.incomeTax,        color: '#dc2626', label: 'Income Tax' },
    { value: data.totalDeductions,  color: '#f59e0b', label: 'Other Deductions' },
  ].filter(s => s.value > 0);

  const cx = canvas.width / 2;
  const cy = canvas.height / 2;
  const r  = Math.min(cx, cy) - 10;
  const innerR = r * 0.55;

  ctx.clearRect(0, 0, canvas.width, canvas.height);
  let startAngle = -Math.PI / 2;

  segments.forEach(function(seg) {
    const sliceAngle = (seg.value / total) * 2 * Math.PI;
    ctx.beginPath();
    ctx.moveTo(cx, cy);
    ctx.arc(cx, cy, r, startAngle, startAngle + sliceAngle);
    ctx.closePath();
    ctx.fillStyle = seg.color;
    ctx.fill();
    startAngle += sliceAngle;
  });

  // Donut hole
  ctx.beginPath();
  ctx.arc(cx, cy, innerR, 0, 2 * Math.PI);
  ctx.fillStyle = '#fff';
  ctx.fill();
}

// Bind calculate button
document.addEventListener('DOMContentLoaded', function() {
  const btn = document.getElementById('btnCalculate');
  if (btn) btn.addEventListener('click', calculateSalary);

  // Also calculate on Enter key in the input
  const input = document.getElementById('grossSalary');
  if (input) input.addEventListener('keydown', function(e) {
    if (e.key === 'Enter') calculateSalary();
  });

  initPeriodToggle();
});
