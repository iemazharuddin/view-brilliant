@extends('layouts.app')

@section('title', 'Edit Product')
@section('page_title', 'Edit Product')
@section('page_subtitle', 'Update product information and inventory.')

@push('styles')
<style>
       html{
        scrollbar-width:none;
    }
    .lbl { display:block; margin-bottom:6px; font-size:12px; font-weight:700; }
    .lbl i { color:#ef4444; font-style:normal; }
    .inp { width:100%; border:1px solid var(--line); background:var(--card); color:var(--txt); border-radius:12px; padding:10px 14px; font-size:13px; transition:border-color .15s, box-shadow .15s; }
    .inp::placeholder { color:var(--mut); opacity:.7; }
    .inp:focus { outline:none; border-color:#3d5afe; box-shadow:0 0 0 4px rgba(61,90,254,.14); }
    select.inp { appearance:none; background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='3'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E"); background-repeat:no-repeat; background-position:right 14px center; padding-right:36px; }
    .err { margin-top:5px; font-size:12px; font-weight:600; color:#dc2626; }
    .prefix { position:relative; }
    .prefix span { position:absolute; left:14px; top:50%; transform:translateY(-50%); font-size:12px; font-weight:700; color:var(--mut); pointer-events:none; }
    .prefix .inp { padding-left:44px; }
    .drop { display:flex; flex-direction:column; align-items:center; justify-content:center; gap:6px; min-height:170px; border:1.5px dashed var(--line); border-radius:16px; background:var(--soft); text-align:center; cursor:pointer; overflow:hidden; transition:border-color .15s, background .15s; }
    .drop:hover { border-color:#3d5afe; }
    .drop img { width:100%; height:170px; object-fit:cover; }
    .switch { position:relative; width:42px; height:24px; flex:none; border-radius:999px; background:var(--line); transition:background .2s; }
    .switch::after { content:""; position:absolute; left:3px; top:3px; width:18px; height:18px; border-radius:50%; background:#fff; box-shadow:0 1px 3px rgba(0,0,0,.25); transition:transform .2s; }
    input:checked + .switch { background:#3d5afe; }
    input:checked + .switch::after { transform:translateX(18px); }
</style>
@endpush

@section('content')
<form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="mx-auto max-w-5xl space-y-5">
    @csrf
    @method('PUT')

    <div class="grid gap-5 lg:grid-cols-[1fr_300px]">

        <!-- Product information -->
        <section class="card p-5 sm:p-6">
            <div class="mb-5 flex items-center gap-3">
                <span class="chipi h-10 w-10 text-sm" style="--a:#3d5afe"><i class="fa-solid fa-box"></i></span>
                <div>
                    <h2 class="text-sm font-extrabold">Update product details</h2>
                    <p class="muted max-w-[260px] truncate text-xs sm:max-w-md">Editing: {{ $product->name }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="lbl" for="name">Product name <i>*</i></label>
                    <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" required placeholder="Enter product name" class="inp">
                    @error('name') <p class="err">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="lbl" for="category_id">Category <i>*</i></label>
                    <select id="category_id" name="category_id" required class="inp">
                        <option value="">Select category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="err">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="lbl" for="sku">SKU</label>
                    <input id="sku" type="text" name="sku" value="{{ old('sku', $product->sku) }}" placeholder="Example: LAP-001" class="inp">
                    @error('sku') <p class="err">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="lbl" for="price">Price (PKR) <i>*</i></label>
                    <div class="prefix">
                        <span>Rs.</span>
                        <input id="price" type="number" name="price" value="{{ old('price', $product->price) }}" min="0" step="0.01" required placeholder="0.00" class="inp">
                    </div>
                    @error('price') <p class="err">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="lbl" for="stock">Stock quantity <i>*</i></label>
                    <input id="stock" type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required placeholder="Available quantity" class="inp">
                    @error('stock') <p class="err">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="lbl" for="description">Description</label>
                    <textarea id="description" name="description" rows="5" placeholder="Write product details..." class="inp">{{ old('description', $product->description) }}</textarea>
                    @error('description') <p class="err">{{ $message }}</p> @enderror
                </div>
            </div>
        </section>

        <!-- Side column: image + status -->
        <div class="space-y-5">
            <section class="card p-5">
                <label class="lbl" for="image">Product image</label>
                <label for="image" class="drop group relative" id="drop">
                    @if($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
                        <span class="absolute inset-x-0 bottom-0 bg-black/55 py-2 text-[11px] font-bold text-white opacity-0 transition group-hover:opacity-100">Click to change image</span>
                    @else
                        <span class="chipi h-11 w-11 text-base" style="--a:#3d5afe"><i class="fa-solid fa-cloud-arrow-up"></i></span>
                        <span class="text-xs font-bold">Click to upload</span>
                        <span class="muted text-[11px]">PNG, JPG or WebP</span>
                    @endif
                </label>
                <p class="muted mt-2 text-[11px]">{{ $product->image ? 'Leave empty to keep the current image.' : 'No image uploaded yet.' }}</p>
                <input id="image" type="file" name="image" accept="image/*" class="sr-only">
                @error('image') <p class="err">{{ $message }}</p> @enderror
            </section>

            <section class="card p-5">
                <input type="hidden" name="is_active" value="0">
                <label class="flex cursor-pointer items-center justify-between gap-4">
                    <span>
                        <span class="block text-sm font-extrabold">Active product</span>
                        <span class="muted text-xs">Show this product to customers.</span>
                    </span>
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="peer sr-only">
                    <span class="switch"></span>
                </label>
            </section>
        </div>
    </div>

    <!-- Actions -->
    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
        <a href="{{ route('admin.products.index') }}" class="btn-soft rounded-xl px-6 py-2.5 text-center text-[13px] font-bold">Cancel</a>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl px-6 py-2.5 text-[13px] font-bold text-white transition hover:-translate-y-px" style="background:linear-gradient(135deg,#3d5afe,#2539b8);box-shadow:0 8px 20px -8px rgba(61,90,254,.7)">
            <i class="fa-solid fa-check text-[11px]"></i> Update product
        </button>
    </div>
</form>
@endsection

@push('scripts')
<script>
    // Show a preview of the chosen image
    document.getElementById('image')?.addEventListener('change', e => {
        const f = e.target.files[0], drop = document.getElementById('drop');
        if (!f) return;
        const url = URL.createObjectURL(f);
        drop.innerHTML = '<img src="' + url + '" alt="Preview">';
    });
</script>
@endpush