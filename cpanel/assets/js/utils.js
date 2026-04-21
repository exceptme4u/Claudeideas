/**
 * Shared utility functions across all calculators.
 */

/**
 * Format a number as currency with the given symbol and locale.
 * e.g. formatCurrency(125000, 'PKR', '₨') → "₨ 125,000"
 */
function formatCurrency(amount, currencyCode, symbol) {
  const formatted = Math.round(amount).toLocaleString('en-US');
  return symbol + ' ' + formatted;
}

/**
 * Parse a string input to a clean float (removes commas, spaces).
 */
function parseAmount(value) {
  return parseFloat(String(value).replace(/[^0-9.]/g, '')) || 0;
}

/**
 * Toggle FAQ answer visibility.
 */
function initFaqs() {
  document.querySelectorAll('.faq-question').forEach(function(btn) {
    btn.addEventListener('click', function() {
      const answer = this.nextElementSibling;
      const isOpen = answer.classList.contains('open');
      // Close all
      document.querySelectorAll('.faq-answer').forEach(a => a.classList.remove('open'));
      document.querySelectorAll('.faq-question').forEach(b => b.classList.remove('open'));
      // Open clicked (if it was closed)
      if (!isOpen) {
        answer.classList.add('open');
        this.classList.add('open');
      }
    });
  });
}

/**
 * Toggle monthly/annual input mode.
 * Expects buttons with data-period="monthly" or data-period="annual".
 */
function initPeriodToggle(onToggle) {
  document.querySelectorAll('.toggle-group button').forEach(function(btn) {
    btn.addEventListener('click', function() {
      document.querySelectorAll('.toggle-group button').forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      if (typeof onToggle === 'function') onToggle(this.dataset.period);
    });
  });
}

// Run FAQ init on DOM ready
document.addEventListener('DOMContentLoaded', initFaqs);
