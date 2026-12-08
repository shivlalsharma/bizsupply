@php
    $isEdit = isset($product);
    $existingSlabs = old('slabs', $isEdit ? $product->bulkPrices->map(fn ($s) => ['min_qty' => $s->min_qty, 'max_qty' => $s->max_qty, 'unit_price' => $s->unit_price])->toArray() : [
        ['min_qty' => 100, 'max_qty' => 499, 'unit_price' => ''],
        ['min_qty' => 500, 'max_qty' => 999, 'unit_price' => ''],
        ['min_qty' => 1000, 'max_qty' => '', 'unit_price' => ''],
    ]);
    $existingSpecs = $isEdit ? ($product->specifications ?? []) : [];
@endphp

<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <x-input label="Product Name" name="name" :value="$isEdit ? $product->name : ''" required placeholder="JK Copier A4 80 GSM Paper" />
        <x-input label="SKU Code" name="sku" :value="$isEdit ? $product->sku : ''" required placeholder="JK-A4-80-500" />
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Category <span class="text-rose-500">*</span></label>
            <select name="category_id" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                <option value="">Select Category</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id', $isEdit ? $product->category_id : '') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
            <p data-field-error="category_id" class="hidden mt-1 text-xs text-rose-600"></p>
        </div>
        <x-input label="Brand" name="brand" :value="$isEdit ? $product->brand : ''" placeholder="JK Paper / Classmate / Reynolds" />
        <x-input label="Regular Unit Price (₹)" name="regular_price" type="number" step="0.01" :value="$isEdit ? $product->regular_price : ''" required />
        <x-input label="Minimum Order Quantity (MOQ)" name="moq" type="number" :value="$isEdit ? $product->moq : 50" required />
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Unit <span class="text-rose-500">*</span></label>
            <select name="unit" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                @foreach (['Piece', 'Pack', 'Box', 'Ream', 'Dozen', 'Carton', 'Set', 'Roll'] as $unit)
                    <option value="{{ $unit }}" {{ old('unit', $isEdit ? $product->unit : 'Box') === $unit ? 'selected' : '' }}>{{ $unit }}</option>
                @endforeach
            </select>
        </div>
        <x-input label="Available Stock" name="stock_quantity" type="number" :value="$isEdit ? $product->stock_quantity : 1000" required />
        <x-input label="HSN Code" name="hsn_code" :value="$isEdit ? $product->hsn_code : ''" placeholder="4802" />
        <x-input label="GST Rate (%)" name="gst_rate" type="number" step="0.01" :value="$isEdit ? $product->gst_rate : 18" required />
        <x-input label="Lead Time (Days)" name="lead_time_days" type="number" :value="$isEdit ? $product->lead_time_days : 3" required />
        <div class="flex items-center pt-6">
            <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-blue-600" {{ old('is_active', $isEdit ? $product->is_active : true) ? 'checked' : '' }}>
                Product Active for Listing
            </label>
        </div>
    </div>

    <x-input label="Short Summary" name="short_description" :value="$isEdit ? $product->short_description : ''" placeholder="High-brightness copier paper ideal for bulk office printing" />

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Full Description <span class="text-rose-500">*</span></label>
        <textarea name="description" rows="4" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">{{ old('description', $isEdit ? $product->description : '') }}</textarea>
        <p data-field-error="description" class="hidden mt-1 text-xs text-rose-600"></p>
    </div>

    <!-- Bulk Pricing Slabs -->
    <div class="bg-slate-50 rounded-2xl border border-slate-200 p-4 space-y-3">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-[#0b1f3a]">Bulk Pricing Slabs</h3>
                <p class="text-xs text-slate-500">Define volume tiers (e.g., 100–499 units = ₹10/unit, 500+ = ₹8/unit)</p>
            </div>
            <button type="button" onclick="addSlabRow()" class="px-3 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-semibold cursor-pointer">+ Add Slab</button>
        </div>

        <div id="slabs-container" class="space-y-2">
            @foreach ($existingSlabs as $idx => $slab)
                <div class="grid grid-cols-12 gap-2 items-center slab-row">
                    <input type="number" name="slabs[{{ $idx }}][min_qty]" value="{{ $slab['min_qty'] ?? '' }}" placeholder="Min Qty" class="col-span-4 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                    <input type="number" name="slabs[{{ $idx }}][max_qty]" value="{{ $slab['max_qty'] ?? '' }}" placeholder="Max Qty (blank = +)" class="col-span-4 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                    <input type="number" step="0.01" name="slabs[{{ $idx }}][unit_price]" value="{{ $slab['unit_price'] ?? '' }}" placeholder="Price ₹" class="col-span-3 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                    <button type="button" onclick="this.closest('.slab-row').remove()" class="col-span-1 text-rose-600 text-xs font-bold cursor-pointer">✕</button>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Technical Specifications -->
    <div class="bg-slate-50 rounded-2xl border border-slate-200 p-4 space-y-3">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-bold text-[#0b1f3a]">Technical Specifications</h3>
            <button type="button" onclick="addSpecRow()" class="px-3 py-1.5 rounded-lg bg-slate-800 text-white text-xs font-semibold cursor-pointer">+ Add Spec</button>
        </div>
        <div id="specs-container" class="space-y-2">
            @forelse ($existingSpecs as $k => $v)
                <div class="grid grid-cols-12 gap-2 items-center spec-row">
                    <input type="text" name="spec_keys[]" value="{{ $k }}" placeholder="Attribute (e.g. GSM)" class="col-span-5 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                    <input type="text" name="spec_values[]" value="{{ $v }}" placeholder="Value (e.g. 80 GSM)" class="col-span-6 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                    <button type="button" onclick="this.closest('.spec-row').remove()" class="col-span-1 text-rose-600 text-xs font-bold cursor-pointer">✕</button>
                </div>
            @empty
                <div class="grid grid-cols-12 gap-2 items-center spec-row">
                    <input type="text" name="spec_keys[]" placeholder="Attribute (e.g. Packaging)" class="col-span-5 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                    <input type="text" name="spec_values[]" placeholder="Value (e.g. Shrink-wrapped Box)" class="col-span-6 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                    <button type="button" onclick="this.closest('.spec-row').remove()" class="col-span-1 text-rose-600 text-xs font-bold cursor-pointer">✕</button>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Product Images (Create form input; Edit page also provides AJAX upload with progress bar) -->
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Upload Product Images (JPG, PNG, WEBP)</label>
        <input type="file" name="images[]" multiple accept="image/*" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 file:font-semibold">
    </div>
</div>

@push('scripts')
<script>
let slabIndex = {{ count($existingSlabs) + 1 }};
function addSlabRow() {
    const container = document.getElementById('slabs-container');
    const row = document.createElement('div');
    row.className = 'grid grid-cols-12 gap-2 items-center slab-row';
    row.innerHTML = `
        <input type="number" name="slabs[${slabIndex}][min_qty]" placeholder="Min Qty" class="col-span-4 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
        <input type="number" name="slabs[${slabIndex}][max_qty]" placeholder="Max Qty (blank = +)" class="col-span-4 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
        <input type="number" step="0.01" name="slabs[${slabIndex}][unit_price]" placeholder="Price ₹" class="col-span-3 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
        <button type="button" onclick="this.closest('.slab-row').remove()" class="col-span-1 text-rose-600 text-xs font-bold cursor-pointer">✕</button>
    `;
    slabIndex++;
    container.appendChild(row);
}

function addSpecRow() {
    const container = document.getElementById('specs-container');
    const row = document.createElement('div');
    row.className = 'grid grid-cols-12 gap-2 items-center spec-row';
    row.innerHTML = `
        <input type="text" name="spec_keys[]" placeholder="Attribute" class="col-span-5 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
        <input type="text" name="spec_values[]" placeholder="Value" class="col-span-6 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
        <button type="button" onclick="this.closest('.spec-row').remove()" class="col-span-1 text-rose-600 text-xs font-bold cursor-pointer">✕</button>
    `;
    container.appendChild(row);
}
</script>
@endpush
