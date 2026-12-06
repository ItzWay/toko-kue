@extends('layouts.admin')
@section('title', 'Produk')
@section('heading', 'Produk')
@section('actions')
  <div class="flex gap-2">
    <a href="{{ route('admin.reports.products') }}" target="_blank" class="rounded-lg border border-berry px-4 py-2 text-sm font-semibold text-berry hover:bg-berry hover:text-white">Cetak PDF</a>
    <a href="{{ route('admin.products.create') }}" class="rounded-lg bg-berry px-4 py-2 text-sm font-semibold text-white hover:bg-berry-dark">Tambah produk</a>
  </div>
@endsection

@section('content')
<form method="GET" class="mb-4 flex gap-2">
  <input name="q" value="{{ request('q') }}" placeholder="Cari nama produk" class="w-full max-w-xs rounded-lg border border-ink/20 px-3 py-2 text-sm">
  <button class="rounded-lg bg-ink px-4 py-2 text-sm text-white">Cari</button>
</form>

<div class="overflow-x-auto rounded-2xl bg-white">
  <table class="w-full text-left text-sm">
    <thead class="border-b border-ink/10 text-ink/60">
      <tr><th class="p-3">Foto</th><th class="p-3">Nama</th><th class="p-3">Kategori</th><th class="p-3">Harga</th><th class="p-3">Status</th><th class="p-3 text-right">Aksi</th></tr>
    </thead>
    <tbody class="divide-y divide-ink/10">
      @forelse ($products as $p)
        <tr>
          <td class="p-3">
            @if ($p->image)<img src="{{ asset('storage/'.$p->image) }}" class="h-12 w-12 rounded-lg object-cover" alt="">
            @else<div class="h-12 w-12 rounded-lg bg-butter/50"></div>@endif
          </td>
          <td class="p-3 font-medium">{{ $p->name }}</td>
          <td class="p-3">{{ $p->category }}</td>
          <td class="p-3">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
          <td class="p-3">{{ $p->is_available ? 'Tersedia' : 'Habis' }}</td>
          <td class="p-3">
            <div class="flex justify-end gap-3">
              <a class="text-berry hover:underline" href="{{ route('admin.products.edit', $p) }}">Ubah</a>
              <form method="POST" action="{{ route('admin.products.destroy', $p) }}" onsubmit="return confirm('Hapus produk ini?')">
                @csrf @method('DELETE')
                <button class="text-red-600 hover:underline">Hapus</button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="6" class="p-6 text-center text-ink/60">Belum ada produk. Klik "Tambah produk" untuk memulai.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
