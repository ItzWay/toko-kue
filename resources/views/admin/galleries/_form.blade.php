@php $g = $gallery ?? null; @endphp
<form method="POST" enctype="multipart/form-data" action="{{ $action }}" class="max-w-xl space-y-4 rounded-2xl bg-white p-6">
  @csrf
  @if ($g) @method('PUT') @endif

  <div>
    <label class="block text-sm font-medium" for="title">Judul foto</label>
    <input id="title" name="title" value="{{ old('title', $g->title ?? '') }}" required class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2">
  </div>
  <div>
    <label class="block text-sm font-medium" for="caption">Keterangan</label>
    <input id="caption" name="caption" value="{{ old('caption', $g->caption ?? '') }}" class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2">
  </div>
  <div>
    <label class="block text-sm font-medium" for="image">Foto (JPG/PNG/WEBP, maks. 2 MB)</label>
    @if ($g)<img src="{{ asset('storage/'.$g->image) }}" alt="" class="mt-2 h-28 rounded-lg object-cover">@endif
    <input id="image" type="file" name="image" accept="image/*" @required(! $g) class="mt-2 block w-full text-sm">
  </div>
  <div class="flex gap-3 pt-2">
    <button class="rounded-lg bg-berry px-5 py-2 font-semibold text-white hover:bg-berry-dark">Simpan foto</button>
    <a href="{{ route('admin.galleries.index') }}" class="rounded-lg border border-ink/20 px-5 py-2">Batal</a>
  </div>
</form>
