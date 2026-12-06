@php $a = $article ?? null; @endphp
<form method="POST" enctype="multipart/form-data" action="{{ $action }}" class="max-w-3xl space-y-4 rounded-2xl bg-white p-6">
  @csrf
  @if ($a) @method('PUT') @endif

  <div>
    <label class="block text-sm font-medium" for="title">Judul</label>
    <input id="title" name="title" value="{{ old('title', $a->title ?? '') }}" required class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2">
  </div>
  <div>
    <label class="block text-sm font-medium" for="excerpt">Ringkasan (maks. 300 karakter)</label>
    <textarea id="excerpt" name="excerpt" rows="2" required class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2">{{ old('excerpt', $a->excerpt ?? '') }}</textarea>
  </div>
  <div>
    <label class="block text-sm font-medium" for="content">Isi artikel</label>
    <textarea id="content" name="content" rows="10" required class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2">{{ old('content', $a->content ?? '') }}</textarea>
  </div>
  <div>
    <label class="block text-sm font-medium" for="image">Gambar sampul (JPG/PNG/WEBP, maks. 2 MB)</label>
    @if ($a && $a->image)<img src="{{ asset('storage/'.$a->image) }}" alt="" class="mt-2 h-24 rounded-lg object-cover">@endif
    <input id="image" type="file" name="image" accept="image/*" class="mt-2 block w-full text-sm">
  </div>
  <div class="flex gap-3 pt-2">
    <button class="rounded-lg bg-berry px-5 py-2 font-semibold text-white hover:bg-berry-dark">Simpan artikel</button>
    <a href="{{ route('admin.articles.index') }}" class="rounded-lg border border-ink/20 px-5 py-2">Batal</a>
  </div>
</form>
