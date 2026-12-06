@php $p = $product ?? null; @endphp
<form method="POST" enctype="multipart/form-data" action="{{ $action }}" class="max-w-2xl space-y-4 rounded-2xl bg-white p-6">
  @csrf
  @if ($p) @method('PUT') @endif

  <div>
    <label class="block text-sm font-medium" for="name">Nama produk</label>
    <input id="name" name="name" value="{{ old('name', $p->name ?? '') }}" required class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2">
  </div>
  <div class="grid gap-4 sm:grid-cols-2">
    <div>
      <label class="block text-sm font-medium" for="category">Kategori</label>
      <input id="category" name="category" list="cats" value="{{ old('category', $p->category ?? '') }}" required class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2">
      <datalist id="cats"><option>Kue Ulang Tahun</option><option>Kue Kering</option><option>Roti</option><option>Brownies</option><option>Cake</option></datalist>
    </div>
    <div>
      <label class="block text-sm font-medium" for="price">Harga (Rp)</label>
      <input id="price" type="number" min="0" name="price" value="{{ old('price', $p->price ?? '') }}" required class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2">
    </div>
  </div>
  <div>
    <label class="block text-sm font-medium" for="description">Deskripsi</label>
    <textarea id="description" name="description" rows="4" class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2">{{ old('description', $p->description ?? '') }}</textarea>
  </div>
  <div>
    <label class="block text-sm font-medium" for="image">Foto produk (JPG/PNG/WEBP, maks. 2 MB)</label>
    @if ($p && $p->image)
      <img src="{{ asset('storage/'.$p->image) }}" alt="" class="mt-2 h-24 w-24 rounded-lg object-cover">
    @endif
    <input id="image" type="file" name="image" accept="image/*" class="mt-2 block w-full text-sm">
  </div>
  <label class="flex items-center gap-2 text-sm">
    <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $p->is_available ?? true))>
    Produk tersedia
  </label>

  <div class="flex gap-3 pt-2">
    <button class="rounded-lg bg-berry px-5 py-2 font-semibold text-white hover:bg-berry-dark">Simpan produk</button>
    <a href="{{ route('admin.products.index') }}" class="rounded-lg border border-ink/20 px-5 py-2">Batal</a>
  </div>
</form>
