@extends('layouts.admin')
@section('title', 'Galeri')
@section('heading', 'Galeri')
@section('actions')
  <a href="{{ route('admin.galleries.create') }}" class="rounded-lg bg-berry px-4 py-2 text-sm font-semibold text-white hover:bg-berry-dark">Tambah foto</a>
@endsection

@section('content')
@if ($galleries->isEmpty())
  <p class="rounded-2xl bg-white p-6 text-center text-ink/60">Galeri masih kosong. Unggah foto kue pertama Anda.</p>
@else
  <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    @foreach ($galleries as $g)
      <div class="overflow-hidden rounded-2xl bg-white">
        <img src="{{ asset('storage/'.$g->image) }}" alt="{{ $g->title }}" class="h-40 w-full object-cover">
        <div class="p-3">
          <p class="font-medium">{{ $g->title }}</p>
          <p class="text-xs text-ink/60">{{ $g->caption }}</p>
          <div class="mt-2 flex gap-3 text-sm">
            <a class="text-berry hover:underline" href="{{ route('admin.galleries.edit', $g) }}">Ubah</a>
            <form method="POST" action="{{ route('admin.galleries.destroy', $g) }}" onsubmit="return confirm('Hapus foto ini?')">
              @csrf @method('DELETE')
              <button class="text-red-600 hover:underline">Hapus</button>
            </form>
          </div>
        </div>
      </div>
    @endforeach
  </div>
  <div class="mt-4">{{ $galleries->links() }}</div>
@endif
@endsection
