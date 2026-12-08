@extends('layouts.dashboard')

@section('title', 'Edit Product – BizSupply')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('supplier.products.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">← Back to Products</a>
            <h1 class="text-2xl font-extrabold text-[#0b1f3a] mt-1">Edit: {{ $product->name }}</h1>
        </div>
        <x-status-badge :status="$product->approval_status" />
    </div>

    <!-- AJAX Image Uploader with Progress Indicator -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-4">
        <h2 class="text-base font-bold text-[#0b1f3a]">Product Gallery</h2>
        <div id="product-gallery-grid" class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            @foreach ($product->images as $img)
                <div class="relative rounded-xl overflow-hidden border border-slate-200 aspect-[4/3]" data-image-card="{{ $img->id }}">
                    <img src="{{ $img->url }}" alt="{{ $img->alt_text }}" class="w-full h-full object-cover">
                    <button type="button" onclick="deleteProductImage({{ $img->id }})" class="absolute top-1.5 right-1.5 bg-rose-600 text-white rounded-lg px-2 py-0.5 text-[11px] font-bold cursor-pointer">Remove</button>
                </div>
            @endforeach
        </div>

        <div class="flex flex-wrap items-center gap-3 pt-2">
            <input id="ajax-image-input" type="file" multiple accept="image/*" class="text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 file:font-semibold">
            <button type="button" id="ajax-upload-btn" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold cursor-pointer">
                Upload Selected Images
            </button>
        </div>

        <div id="upload-progress-wrap" class="hidden space-y-1">
            <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                <div id="upload-progress-bar" class="bg-blue-600 h-2 transition-all duration-150" style="width: 0%"></div>
            </div>
            <p id="upload-progress-text" class="text-xs text-slate-500">Uploading: 0%</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6">
        <form action="{{ route('supplier.products.update', $product) }}" method="POST" enctype="multipart/form-data" data-ajax-form data-no-redirect="true" class="space-y-6">
            @csrf
            @method('PUT')
            @include('supplier.products._form', ['product' => $product])
            <div class="flex justify-end gap-3 pt-4 border-t border-slate-200">
                <x-button :href="route('supplier.products.index')" variant="secondary">Back</x-button>
                <x-button type="submit" variant="navy">Save Changes</x-button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

document.getElementById('ajax-upload-btn')?.addEventListener('click', () => {
    const input = document.getElementById('ajax-image-input');
    if (!input.files.length) {
        window.showToast('Please select at least one image file.', 'error');
        return;
    }

    const formData = new FormData();
    Array.from(input.files).forEach((file) => formData.append('images[]', file));

    const wrap = document.getElementById('upload-progress-wrap');
    const bar = document.getElementById('upload-progress-bar');
    const txt = document.getElementById('upload-progress-text');
    wrap.classList.remove('hidden');

    const xhr = new XMLHttpRequest();
    xhr.open('POST', `{{ route('supplier.products.images.upload', $product) }}`);
    xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
    xhr.setRequestHeader('Accept', 'application/json');

    xhr.upload.addEventListener('progress', (e) => {
        if (e.lengthComputable) {
            const pct = Math.round((e.loaded / e.total) * 100);
            bar.style.width = `${pct}%`;
            txt.textContent = `Uploading: ${pct}%`;
        }
    });

    xhr.onload = () => {
        wrap.classList.add('hidden');
        bar.style.width = '0%';
        const res = JSON.parse(xhr.responseText || '{}');
        if (xhr.status >= 200 && xhr.status < 300 && res.success) {
            const grid = document.getElementById('product-gallery-grid');
            res.data.images.forEach((img) => {
                const div = document.createElement('div');
                div.className = 'relative rounded-xl overflow-hidden border border-slate-200 aspect-[4/3]';
                div.dataset.imageCard = img.id;
                div.innerHTML = `
                    <img src="${img.url}" class="w-full h-full object-cover">
                    <button type="button" onclick="deleteProductImage(${img.id})" class="absolute top-1.5 right-1.5 bg-rose-600 text-white rounded-lg px-2 py-0.5 text-[11px] font-bold cursor-pointer">Remove</button>
                `;
                grid.appendChild(div);
            });
            input.value = '';
            window.showToast(res.message, 'success');
        } else {
            window.showToast(res.message || 'Image upload failed.', 'error');
        }
    };

    xhr.send(formData);
});

async function deleteProductImage(imageId) {
    try {
        const res = await window.bizAjax(`/supplier/products/{{ $product->id }}/images/${imageId}`, { method: 'DELETE' });
        document.querySelector(`[data-image-card="${imageId}"]`)?.remove();
        window.showToast(res.message, 'success');
    } catch (err) {
        window.showToast(err.message, 'error');
    }
}
</script>
@endpush
