@extends('admin.layouts.app')

@section('content')
<style>
    .qt { max-width: 980px; margin: 0 auto; color: #1f2937; }
    .qt h1 { font-size: 1.6rem; margin: 0 0 16px; }
    .qt .card { background: #fff; border: 1px solid #e5e7eb; border-radius: 10px; padding: 18px 20px; margin-bottom: 18px; box-shadow: 0 1px 2px rgba(0,0,0,.04); }
    .qt .card h3 { margin: 0 0 12px; font-size: 1.05rem; }
    .qt .section-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
    .qt .grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px 16px; }
    .qt .span-2 { grid-column: 1 / -1; }
    .qt label { display: flex; flex-direction: column; gap: 4px; font-size: .85rem; font-weight: 600; }
    .qt .hint { font-weight: 400; color: #6b7280; font-size: .78rem; }
    .qt input, .qt textarea { border: 1px solid #d1d5db; border-radius: 6px; padding: 8px 10px; font: inherit; font-weight: 400; width: 100%; box-sizing: border-box; background: #fff; }
    .qt input:focus, .qt textarea:focus { outline: 2px solid #93c5fd; border-color: #3b82f6; }
    .qt input[disabled] { background: #f3f4f6; color: #6b7280; }
    .qt textarea { font-family: ui-monospace, Menlo, Consolas, monospace; font-size: .82rem; }
    .qt .item { border: 1px dashed #cbd5e1; border-radius: 8px; padding: 14px; margin-bottom: 14px; background: #fafafa; }
    .qt .item-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
    .qt .item-amount { text-align: right; margin-top: 10px; font-size: .95rem; }
    .qt .totals { display: flex; justify-content: flex-end; align-items: baseline; gap: 12px; font-size: 1.1rem; margin-top: 4px; }
    .qt .btn { display: inline-block; padding: 9px 16px; border-radius: 6px; border: 1px solid #d1d5db; background: #fff; color: #1f2937; cursor: pointer; font: inherit; font-size: .9rem; text-decoration: none; }
    .qt .btn-primary { background: #2563eb; border-color: #2563eb; color: #fff; }
    .qt .btn-primary:hover { background: #1d4ed8; }
    .qt .btn-link { background: none; border: none; color: #dc2626; cursor: pointer; font: inherit; font-size: .85rem; padding: 0; }
    .qt .alert-danger { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; padding: 12px 14px; border-radius: 8px; margin-bottom: 16px; }
    .qt .actions { display: flex; justify-content: flex-end; gap: 10px; margin: 8px 0 30px; }
    @media (max-width: 640px) { .qt .grid { grid-template-columns: 1fr; } }
</style>

<div class="qt">
    <h1>New Quotation</h1>

    @if ($errors->any())
        <div class="alert-danger">
            <strong>Please fix the following:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.quotations.store') }}" id="quotation-form">
        @csrf

        {{-- Quotation basic --}}
        <section class="card">
            <h3>Quotation</h3>
            <div class="grid">
                <label>Quotation date
                    <input type="date" name="quotation_date" value="{{ old('quotation_date', now()->format('Y-m-d')) }}" required>
                </label>
                <label>Ref. No.
                    <input value="Generated automatically on save" disabled>
                </label>
            </div>
        </section>
        
        {{-- Buyer (Bill to) --}}
        <section class="card">
            <h3>Buyer (Bill to)</h3>
            <div class="grid">
                <label>Customer name (M/S) *
                    <input name="customer_name" value="{{ old('customer_name') }}" required>
                </label>
                <label>Contact Phone
                    <input name="customer_contact" maxlength="10" value="{{ old('customer_contact') }}">
                </label>
                <label>Email
                    <input type="email" name="customer_email" value="{{ old('customer_email') }}">
                </label>
                <label class="span-2">Address
                    <textarea name="customer_address" rows="2">{{ old('customer_address') }}</textarea>
                </label>
                <label>GSTIN No
                    <input name="buyer_gstin" maxlength="15" style="text-transform:uppercase" value="{{ old('buyer_gstin') }}">
                </label>
                <label>State *
                    <select name="buyer_state_code" required style="border:1px solid #d1d5db;border-radius:6px;padding:8px 10px;">
                        <option value="">-- Select state --</option>
                        @foreach (config('quotation.states') as $code => $name)
                            <option value="{{ $code }}" @selected(old('buyer_state_code') == $code)>{{ $name }} ({{ $code }})</option>
                        @endforeach
                    </select>
                </label>
            </div>
        </section>
        
        {{-- Consignee (Ship to) --}}
        <section class="card">
            <h3>Consignee (Ship to)</h3>
            <div class="grid">
                <label>Name
                    <input name="consignee_name" value="{{ old('consignee_name') }}">
                </label>
                <label>GSTIN
                    <input name="consignee_gstin" maxlength="15" style="text-transform:uppercase" value="{{ old('consignee_gstin') }}">
                </label>
                <label class="span-2">Address
                    <textarea name="consignee_address" rows="2">{{ old('consignee_address') }}</textarea>
                </label>
                <label>State
                    <select name="consignee_state_code" style="border:1px solid #d1d5db;border-radius:6px;padding:8px 10px;">
                        <option value="">-- Same as buyer --</option>
                        @foreach (config('quotation.states') as $code => $name)
                            <option value="{{ $code }}" @selected(old('consignee_state_code') == $code)>{{ $name }} ({{ $code }})</option>
                        @endforeach
                    </select>
                </label>
            </div>
        </section>

        {{-- Machines --}}
        <section class="card">
            <div class="section-head">
                <h3>Product</h3>
                <button type="button" class="btn" id="add-item">+ Add Product</button>
            </div>

            <div id="items"></div>

            <div class="totals">
                <span>Taxable</span> <strong id="taxable-total">0</strong>
                <span>GST</span> <strong id="gst-total">0</strong>
                <span>Total (INR)</span> <strong id="grand-total">0</strong>
            </div>
        </section>

        <section class="card">
            <h3>Terms & Conditions</h3>
            <div class="grid">
                <label class="span-2">Terms preset
                    <select id="terms-preset" class="form-select" style="border:1px solid #d1d5db;border-radius:6px;padding:8px 10px;">
                        @foreach (config('quotation.terms_presets') as $key => $preset)
                            <option value="{{ $key }}" @selected($key === 'machine')>{{ $preset['label'] }}</option>
                        @endforeach
                    </select>
                    <span class="hint">Preset chunne par neeche ki terms aur exclusions badal jayengi. Aap edit bhi kar sakte ho.</span>
                </label>
        
                <label class="span-2">Terms <span class="hint">one per line as LABEL: text</span>
                    <textarea name="terms" id="terms-text" rows="12">{{ old('terms', config('quotation.terms_presets.machine.terms')) }}</textarea>
                </label>
        
                <label class="span-2">Machine will be supplied WITHOUT the following <span class="hint">one per line</span>
                    <textarea name="exclusions" id="exclusions-text" rows="4">{{ old('exclusions', config('quotation.terms_presets.machine.exclusions')) }}</textarea>
                </label>
            </div>
        </section>

        <div class="actions">
            <a href="{{ route('admin.quotations.index') }}" class="btn">Cancel</a>
            <button type="submit" class="btn btn-primary">Save & Preview</button>
        </div>
    </form>
</div>

{{-- One machine row, cloned by JavaScript. __I__ is replaced with the row index. --}}
<template id="item-template">
    <div class="item" data-item>
        <div class="item-head">
            <strong>Product <span data-number></span></strong>
            <button type="button" class="btn-link" data-remove>Remove</button>
        </div>
        <div class="grid">
            <label>Product name
                <input name="items[__I__][machine_name]" data-field="machine_name" required>
            </label>
            <label>Model
                <input name="items[__I__][model]" data-field="model">
            </label>
            <label>Quantity
                <input type="number" min="1" name="items[__I__][quantity]" data-field="quantity" value="1" required>
            </label>
            <label>Unit price (INR)
                <input type="number" step="0.01" min="0" name="items[__I__][unit_price]" data-field="unit_price" required>
            </label>
            <label>HSN code *
                <input name="items[__I__][hsn_code]" data-field="hsn_code" maxlength="10" required>
            </label>
            <label>GST %
                <input type="number" step="0.01" min="0" max="100" name="items[__I__][gst_rate]" data-field="gst_rate" value="18" required>
            </label>
            <label class="span-2">Highlights <span class="hint">one per line</span>
                <textarea name="items[__I__][highlights]" data-field="highlights" rows="3"></textarea>
            </label>
            <label class="span-2">Machine details <span class="hint">one per line as Component: Make</span>
                <textarea name="items[__I__][components]" data-field="components" rows="5"></textarea>
            </label>
            <label class="span-2">Technical specifications <span class="hint"># starts a section heading, then Label: Value per line</span>
                <textarea name="items[__I__][specifications]" data-field="specifications" rows="8"></textarea>
            </label>
        </div>
        <div class="item-amount">Amount: <strong data-amount>0</strong></div>
    </div>
</template>

<script>
(function () {
    const itemsWrap = document.getElementById('items');
    const template = document.getElementById('item-template').innerHTML;
    const grandTotal = document.getElementById('grand-total');
    let nextIndex = 0;

    // Indian digit grouping: 4650000 -> 46,50,000
    function inr(value) {
        let [whole, paise] = (Math.round(value * 100) / 100).toFixed(2).split('.');
        const negative = whole.startsWith('-');
        if (negative) whole = whole.slice(1);
        let last = whole.slice(-3);
        let rest = whole.slice(0, -3);
        if (rest) last = ',' + last;
        rest = rest.replace(/\B(?=(\d{2})+(?!\d))/g, ',');
        return (negative ? '-' : '') + rest + last + (paise !== '00' ? '.' + paise : '');
    }

    function renumber() {
        itemsWrap.querySelectorAll('[data-item]').forEach((row, i) => {
            row.querySelector('[data-number]').textContent = i + 1;
        });
    }

    const taxableTotal = document.getElementById('taxable-total');
    const gstTotal = document.getElementById('gst-total');
    
    function recalc() {
        let taxable = 0;
        let tax = 0;
    
        itemsWrap.querySelectorAll('[data-item]').forEach(row => {
            const qty = parseFloat(row.querySelector('[data-field="quantity"]').value) || 0;
            const price = parseFloat(row.querySelector('[data-field="unit_price"]').value) || 0;
            const gst = parseFloat(row.querySelector('[data-field="gst_rate"]').value) || 0;
    
            const amount = qty * price;
            taxable += amount;
            tax += amount * gst / 100;
    
            row.querySelector('[data-amount]').textContent = inr(amount);
        });
    
        taxableTotal.textContent = inr(taxable);
        gstTotal.textContent = inr(tax);
        grandTotal.textContent = inr(taxable + tax);
    }

    function addRow(data = {}) {
        const index = nextIndex++;
        const holder = document.createElement('div');
        holder.innerHTML = template.replaceAll('__I__', index);
        const row = holder.firstElementChild;

        row.querySelectorAll('[data-field]').forEach(el => {
            const value = data[el.dataset.field];
            if (value !== undefined && value !== null) el.value = value;
        });

        itemsWrap.appendChild(row);
        renumber();
        recalc();
    }

    document.getElementById('add-item').addEventListener('click', () => addRow());

    itemsWrap.addEventListener('input', recalc);

    itemsWrap.addEventListener('click', e => {
        const btn = e.target.closest('[data-remove]');
        if (!btn) return;
        if (itemsWrap.querySelectorAll('[data-item]').length === 1) {
            alert('A quotation needs at least one machine.');
            return;
        }
        btn.closest('[data-item]').remove();
        renumber();
        recalc();
    });

    // Restore rows after a failed validation, or start with one empty row
    Object.values(@json(old('items', [[]]))).forEach(item => addRow(item));
})();
</script>
<script>
(function () {
    const presets = @json(config('quotation.terms_presets'));
    const select = document.getElementById('terms-preset');
    const terms = document.getElementById('terms-text');
    const exclusions = document.getElementById('exclusions-text');

    select.addEventListener('change', function () {
        const preset = presets[this.value];
        if (!preset) return;
        terms.value = preset.terms;
        exclusions.value = preset.exclusions;
    });
})();
</script>
@endsection