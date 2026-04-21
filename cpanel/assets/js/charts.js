/**
 * Chart legend renderer.
 * Renders a colour-coded legend below the donut chart.
 * Called after renderChart() in calculator.js.
 */

function renderChartLegend(containerId, segments) {
  const container = document.getElementById(containerId);
  if (!container) return;

  container.innerHTML = segments.map(function(seg) {
    return `<div class="legend-item">
      <span class="legend-dot" style="background:${seg.color}"></span>
      <span class="legend-label">${seg.label}</span>
      <span class="legend-value">${seg.formatted}</span>
    </div>`;
  }).join('');
}

/**
 * CSS for legend items — injected once on load.
 * Keeps style.css clean of chart-specific rules.
 */
(function injectLegendStyles() {
  const style = document.createElement('style');
  style.textContent = `
    .chart-legend { display:flex; flex-wrap:wrap; gap:0.5rem 1.5rem; justify-content:center; margin-top:0.75rem; }
    .legend-item  { display:flex; align-items:center; gap:0.35rem; font-size:0.8rem; }
    .legend-dot   { width:10px; height:10px; border-radius:50%; flex-shrink:0; }
    .legend-label { color:#6b7280; }
    .legend-value { font-weight:600; color:#1a1a2e; }
  `;
  document.head.appendChild(style);
})();
