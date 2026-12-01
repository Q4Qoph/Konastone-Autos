<form class="quote-form" data-finance-calculator>
    <div class="row">
        @foreach ([
            'price' => ['Vehicle price (KES)', $price ?? '', '0.01', '0.01'],
            'rate' => ['Annual interest rate (%)', '', '0', 'any'],
            'months' => ['Repayment period (months)', '', '1', '1'],
            'deposit' => ['Deposit (KES)', '0', '0', '0.01'],
        ] as $name => [$label, $value, $min, $step])
            <div class="form-group col-md-6">
                <label for="finance-{{ $name }}">{{ $label }}</label>
                <input id="finance-{{ $name }}" type="number" name="{{ $name }}" class="form-control {{ $inputClass }}" value="{{ $value }}" min="{{ $min }}" step="{{ $step }}" required>
            </div>
        @endforeach
        <div class="form-btn col-12">
            <button type="submit" class="th-btn w-100 {{ $buttonClass }}" disabled>Calculate payment</button>
        </div>
        <div class="col-12 mt-3" role="status" aria-atomic="true">
            <ul class="contact-form__bottom" data-finance-results hidden>
                @foreach (['monthly' => 'Estimated monthly payment', 'deposit' => 'Deposit', 'principal' => 'Amount financed', 'interest' => 'Total interest', 'total' => 'Total payable including deposit'] as $key => $label)
                    <li><p>{{ $label }}</p><p data-result="{{ $key }}"></p></li>
                @endforeach
            </ul>
        </div>
    </div>
    <p>Estimate uses reducing-balance interest and excludes insurance, tracking, valuation, and lender fees.</p>
    <noscript>Enable JavaScript to calculate a payment.</noscript>
</form>
<script type="module" src="{{ asset('assets/js/finance-calculator.js') }}"></script>
