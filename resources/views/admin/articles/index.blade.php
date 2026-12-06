@extends('layouts.admin')
@section('title', 'Artikel')
@section('heading', 'Artikel')
@section('actions')
  <a href="{{ route('admin.articles.create') }}" class="rounded-lg bg-berry px-4 py-2 text-sm font-semibold text-white hover:bg-berry-dark">Tulis artikel</a>
@endsection

@section('content')
<div class="overflow-x-auto rounded-2xl bg-white">
  <table class="w-full text-left text-sm">
    <thead class="border-b border-ink/10 text-ink/60">
      <tr><th class="p-3">Gambar</th><th class="p-3">Judul</th><th class="p-3">Tanggal</th><th class="p-3 text-right">Aksi</th></tr>
    </thead>
    <tbody class="divide-y divide-ink/10">
      @forelse ($articles as $a)
        <tr>
          <td class="p-3">
            @if ($a->image)<img src="{{ asset('storage/'.$a->image) }}" class="h-12 w-16 rounded-lg object-cover" alt="">
            @else<div class="h-12 w-16 rounded-lg bg-pistachio/40"></div>@endif
          </td>
          <td class="p-3 font-medium">{{ $a->title }}</td>
          <td class="p-3">{{ $a->created_at->translatedFormat('d M Y') }}</td>
          <td class="p-3">
            <div class="flex justify-end gap-3">
              <a class="text-berry hover:underline" href="{{ route('admin.articles.edit', $a) }}">Ubah</a>
              <form method="POST" action="{{ route('admin.articles.destroy', $a) }}" onsubmit="return confirm('Hapus artikel ini?')">
                @csrf @method('DELETE')
                <button class="text-red-600 hover:underline">Hapus</button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="4" class="p-6 text-center text-ink/60">Belum ada artikel. Tulis artikel pertama Anda.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
<div class="mt-4">{{ $articles->links() }}</div>
@endsection
