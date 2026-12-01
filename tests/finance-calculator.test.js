import assert from 'node:assert/strict';
import test from 'node:test';
import { estimatePayment } from '../public/assets/js/finance-calculator.js';

const inputs = { price: 1500000, deposit: 300000, rate: 15, months: 48 };

test('estimates a reducing-balance loan', () => {
    const estimate = estimatePayment(inputs);
    assert.equal(Math.round(estimate.monthly), 33397);
    assert.equal(Math.round(estimate.total), 1903051);
    assert.equal(Math.round(estimate.interest), 403051);
});

test('handles zero interest and a full deposit', () => {
    assert.equal(estimatePayment({ ...inputs, rate: 0 }).monthly, 25000);
    const paidInFull = estimatePayment({ ...inputs, deposit: inputs.price });
    assert.equal(paidInFull.monthly, 0);
    assert.equal(paidInFull.total, inputs.price);
});

test('rejects invalid amounts, rates, and terms', () => {
    for (const change of [{ price: 0 }, { deposit: -1 }, { deposit: 1500001 }, { rate: -1 }, { rate: Infinity }, { months: 0 }, { months: 1.5 }]) {
        assert.equal(estimatePayment({ ...inputs, ...change }), null);
    }
});
