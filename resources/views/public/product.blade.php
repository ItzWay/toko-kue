<!DOCTYPE html>
<html lang="id">
<head>
  @include('layouts._head')
  <title>{{ $product->name }} - {{ $profile->name ?? 'Toko Kue' }}</title>
</head>
<body class="bg-blush font-sans text-ink antialiased">
<header class="bg-berry">
  <nav class="mx-auto flex max-w-3xl items-center justify-between px-5 py-4 text-white">
    <a href="{{ route('home') }}" class="font-display text-lg font-extrabold text-butter">{{ $profile->name ?? 'Toko Kue' }}</a>
    <a href="{{ route('home') }}#produk" class="text-sm hover:text-butter">Semua menu</a>
  </nav>
</header>
<article class="mx-auto max-w-3xl px-5 py-12">
  <div class="flex flex-wrap items-center gap-3">
    <span class="text-sm font-medium text-berry">{{ $product->category }}</span>
    <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $product->is_available ? 'bg-pistachio/30 text-ink' : 'bg-ink/10 text-ink/60' }}">
      {{ $product->is_available ? 'Tersedia' : 'Sedang habis' }}
    </span>
  </div>
  <h1 class="mt-2 font-display text-4xl font-extrabold leading-tight">{{ $product->name }}</h1>
  <p class="mt-3 font-display text-2xl font-bold text-berry">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
  @if ($product->image)
    <div class="skeleton-box mt-6 min-h-[16rem] w-full overflow-hidden rounded-2xl">
      <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" decoding="async"
           onload="this.closest('.skeleton-box').classList.add('is-loaded')"
           onerror="this.closest('.skeleton-box').classList.add('is-error')"
           class="skeleton-img w-full rounded-2xl object-cover transition duration-500">
    </div>
  @else
    <div class="mt-6 flex h-64 items-center justify-center rounded-2xl bg-butter/50 font-display text-2xl font-bold text-berry">
      {{ $product->category }}
    </div>
  @endif
  @if ($product->description)
    <div class="mt-6 space-y-4 text-lg leading-relaxed">
      @foreach (preg_split('/\n\s*\n/', $product->description) as $para)
        <p>{{ $para }}</p>
      @endforeach
    </div>
  @endif
  @if ($profile && ($profile->phone || $profile->address))
    <div class="mt-10 rounded-2xl bg-white p-6">
      <h2 class="font-display text-lg font-bold">Tertarik memesan?</h2>
      <p class="mt-1 text-sm text-ink/70">Hubungi kami untuk pemesanan atau ketersediaan hari ini.</p>
      <div class="mt-3 space-y-1 text-sm text-ink/80">
        @if ($profile->phone)<p>Telepon / WhatsApp: <span class="font-semibold">{{ $profile->phone }}</span></p>@endif
        @if ($profile->address)<p>Alamat: {{ $profile->address }}</p>@endif
        @if ($profile->opening_hours)<p>Jam buka: {{ $profile->opening_hours }}</p>@endif
      </div>
    </div>
  @endif
</article>
</body>
</html>
