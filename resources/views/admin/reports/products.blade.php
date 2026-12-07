<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Produk</title>
<style>
  body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #2A1A20; }
  h1 { font-size: 18px; margin: 0; color: #8C2F4B; }
  .sub { color: #666; margin: 2px 0 14px; }
  table { width: 100%; border-collapse: collapse; }
  th { background: #8C2F4B; color: #fff; text-align: left; padding: 6px; }
  td { border-bottom: 1px solid #ddd; padding: 6px; vertical-align: middle; }
  .r { text-align: right; white-space: nowrap; }
  .thumb { max-width: 44px; max-height: 44px; border-radius: 4px; display: block; }
  .muted { color: #999; }
  .foot { margin-top: 14px; font-size: 10px; color: #666; }
</style>
</head>
<body>
  <h1>{{ $profile->name ?? 'Toko Kue' }}</h1>
  <p class="sub">Laporan Daftar Produk &mdash; dicetak {{ now()->format('d/m/Y H:i') }}</p>

  <table>
    <thead>
      <tr><th>No</th><th>Foto</th><th>Nama produk</th><th>Kategori</th><th class="r">Harga</th><th>Status</th></tr>
    </thead>
    <tbody>
      @forelse ($products as $i => $p)
        @php $imageSrc = \App\Support\MediaStorage::dataUri($p->image); @endphp
        <tr>
          <td>{{ $i + 1 }}</td>
          <td>
            @if ($imageSrc)
              <img src="{{ $imageSrc }}" alt="{{ $p->name }}" class="thumb">
            @else
              <span class="muted">-</span>
            @endif
          </td>
          <td>{{ $p->name }}</td>
          <td>{{ $p->category }}</td>
          <td class="r">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
          <td>{{ $p->is_available ? 'Tersedia' : 'Habis' }}</td>
        </tr>
      @empty
        <tr><td colspan="6">Belum ada data produk.</td></tr>
      @endforelse
    </tbody>
  </table>

  <p class="foot">Total produk: {{ $products->count() }} &bull; Tersedia: {{ $products->where('is_available', true)->count() }}</p>
</body>
</html>
