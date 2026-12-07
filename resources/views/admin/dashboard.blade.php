@extends('layouts.admin')
@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
  @foreach ([
    ['Produk', $totalProducts, 'admin.products.index', 'bg-butter'],
    ['Artikel', $totalArticles, 'admin.articles.index', 'bg-pistachio'],
    ['Foto galeri', $totalGalleries, 'admin.galleries.index', 'bg-berry text-white'],
    ['Produk habis', $unavailable, 'admin.products.index', 'bg-white border border-ink/10'],
  ] as [$label, $count, $route, $style])
    <a href="{{ route($route) }}" class="rounded-2xl p-5 {{ $style }}">
      <p class="text-sm font-medium opacity-80">{{ $label }}</p>
      <p class="mt-1 font-display text-4xl font-extrabold">{{ $count }}</p>
    </a>
  @endforeach
</div>

<div class="mt-8 grid gap-6 lg:grid-cols-3">
  <section class="rounded-2xl bg-white p-5 lg:col-span-2">
    <h2 class="font-display text-lg font-bold">Produk terbaru</h2>
    <table class="mt-3 w-full text-sm">
      <tbody class="divide-y divide-ink/10">
        @forelse ($latestProducts as $p)
          <tr>
            <td class="py-2 font-medium">{{ $p->name }}</td>
            <td class="py-2 text-ink/60">{{ $p->category }}</td>
            <td class="py-2 text-right">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
          </tr>
        @empty
          <tr><td class="py-4 text-ink/60">Belum ada produk. Tambahkan produk pertama Anda.</td></tr>
        @endforelse
      </tbody>
    </table>
  </section>

  <section class="rounded-2xl bg-white p-5">
    <h2 class="font-display text-lg font-bold">Menu pengelolaan</h2>
    <ul class="mt-3 space-y-2 text-sm">
      <li><a class="text-berry hover:underline" href="{{ route('admin.profile.edit') }}">Ubah profil usaha</a></li>
      <li><a class="text-berry hover:underline" href="{{ route('admin.products.create') }}">Tambah produk</a></li>
      <li><a class="text-berry hover:underline" href="{{ route('admin.articles.create') }}">Tulis artikel</a></li>
      <!-- <li><a class="text-berry hover:underline" href="{{ route('admin.galleries.create') }}">Unggah foto galeri</a></li> -->
      <li><a class="text-berry hover:underline" target="_blank" href="{{ route('admin.reports.products') }}">Cetak laporan produk (PDF)</a></li>
    </ul>
  </section>
</div>
@endsection
