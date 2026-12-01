export function estimatePayment({ price, deposit, rate, months }) {
    if (![price, deposit, rate, months].every(Number.isFinite)
        || price <= 0 || deposit < 0 || deposit > price || rate < 0
        || !Number.isSafeInteger(months) || months < 1) {
        return null;
    }

    const principal = price - deposit;
    const monthlyRate = rate / 1200;
    const monthly = principal === 0 || monthlyRate === 0
        ? principal / months
        : principal * (monthlyRate / -Math.expm1(-months * Math.log1p(monthlyRate)));
    const interest = Math.max(0, monthly * months - principal);
    const total = price + interest;

    return Number.isFinite(total) ? { monthly, deposit, principal, interest, total } : null;
}

if (typeof document !== 'undefined') {
    const format = new Intl.NumberFormat('en-KE', { maximumFractionDigits: 0 });
    const percent = new Intl.NumberFormat('en-KE', { style: 'percent', maximumFractionDigits: 1 });

    document.querySelectorAll('[data-finance-calculator]').forEach((form) => {
        const price = form.elements.namedItem('price');
        const deposit = form.elements.namedItem('deposit');
        const rate = form.elements.namedItem('rate');
        const months = form.elements.namedItem('months');
        const results = form.querySelector('[data-finance-results]');

        form.addEventListener('input', () => {
            results.hidden = true;
            deposit.setCustomValidity('');
            rate.setCustomValidity('');
            months.setCustomValidity('');
        });

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            results.hidden = true;
            if (deposit.valueAsNumber > price.valueAsNumber) {
                deposit.setCustomValidity('Enter a deposit no greater than the vehicle price.');
                deposit.reportValidity();
                return;
            }
            if (!Number.isSafeInteger(months.valueAsNumber)) {
                months.setCustomValidity('Enter a valid whole number of months.');
                months.reportValidity();
                return;
            }

            const estimate = estimatePayment({
                price: price.valueAsNumber,
                deposit: deposit.valueAsNumber,
                rate: rate.valueAsNumber,
                months: months.valueAsNumber,
            });

            if (!estimate) {
                rate.setCustomValidity('Enter a rate that produces a valid payment estimate.');
                rate.reportValidity();
                return;
            }

            for (const [key, amount] of Object.entries(estimate)) {
                const share = key === 'deposit' ? ` (${percent.format(amount / price.valueAsNumber)})` : '';
                results.querySelector(`[data-result="${key}"]`).textContent = `KSh ${format.format(amount)}${share}`;
            }
            results.hidden = false;
        });

        form.querySelector('button[type="submit"]').disabled = false;
    });
}
