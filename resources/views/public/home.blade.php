<!DOCTYPE html>
<html lang="id">
<head>
  @include('layouts._head')
  <title>{{ $profile->name ?? 'Toko Kue' }}</title>
  <meta name="description" content="{{ $profile->tagline ?? '' }}">
</head>
<body class="bg-blush font-sans text-ink antialiased">

<header class="bg-berry text-white">
  <nav class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4">
    <a href="#" class="font-display text-lg font-extrabold text-butter">{{ $profile->name ?? 'Toko Kue' }}</a>
    <div class="flex items-center gap-5 text-sm">
      <a href="#produk" class="hover:text-butter">Produk</a>
      <a href="#artikel" class="hover:text-butter">Artikel</a>
      <a href="#kontak" class="hover:text-butter">Kontak</a>
      <a href="{{ route('login') }}" class="rounded-lg bg-butter px-3 py-1.5 font-semibold text-ink">Admin</a>
    </div>
  </nav>
  <div class="mx-auto max-w-6xl px-5 pb-20 pt-14 md:pb-28 md:pt-20">
    <h1 class="max-w-3xl font-display text-5xl font-extrabold leading-[1.05] md:text-7xl">{{ $profile->tagline ?? 'Kue segar, dipanggang setiap pagi.' }}</h1>
    <p class="mt-6 max-w-xl text-lg text-white/85">{{ $profile->about ?? '' }}</p>
    <a href="#produk" class="mt-8 inline-block rounded-lg bg-butter px-6 py-3 font-semibold text-ink hover:bg-white">Lihat menu kue</a>
  </div>
</header>

<main>
  <section id="produk" class="mx-auto max-w-6xl px-5 py-16">
    <h2 class="font-display text-3xl font-bold">Menu hari ini</h2>
    @if ($products->isEmpty())
      <p class="mt-6 text-ink/60">Menu sedang disiapkan. Kunjungi kami lagi segera.</p>
    @else
      <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($products as $p)
          <a href="{{ route('product.show', $p) }}" class="group block overflow-hidden rounded-2xl bg-white transition hover:shadow-lg">
            @if ($p->image)
              <div class="skeleton-box h-52 w-full overflow-hidden">
                <img src="{{ asset('storage/'.$p->image) }}" alt="{{ $p->name }}" loading="lazy" decoding="async"
                     onload="this.closest('.skeleton-box').classList.add('is-loaded')"
                     onerror="this.closest('.skeleton-box').classList.add('is-error')"
                     class="skeleton-img h-full w-full object-cover transition duration-500 group-hover:scale-105">
              </div>
            @else
              <div class="flex h-52 items-center justify-center bg-butter/50 font-display text-xl font-bold text-berry">{{ $p->category }}</div>
            @endif
            <div class="p-5">
              <p class="text-sm text-berry">{{ $p->category }}</p>
              <h3 class="font-display text-xl font-bold">{{ $p->name }}</h3>
              <p class="mt-1 text-sm text-ink/70">{{ $p->description }}</p>
              <p class="mt-3 font-semibold">Rp {{ number_format($p->price, 0, ',', '.') }}</p>
            </div>
          </a>
        @endforeach
      </div>
    @endif
  </section>

  @if ($galleries->isNotEmpty())
  <section id="galeri" class="bg-pistachio/25 py-16">
    <div class="mx-auto max-w-6xl px-5">
      <h2 class="font-display text-3xl font-bold">Galeri</h2>
      <div class="mt-8 grid grid-cols-2 gap-4 md:grid-cols-4">
        @foreach ($galleries as $g)
          <figure>
            <div class="skeleton-box aspect-square w-full overflow-hidden rounded-xl">
              <img src="{{ asset('storage/'.$g->image) }}" alt="{{ $g->title }}" loading="lazy" decoding="async"
                   onload="this.closest('.skeleton-box').classList.add('is-loaded')"
                   onerror="this.closest('.skeleton-box').classList.add('is-error')"
                   class="skeleton-img h-full w-full object-cover transition duration-500">
            </div>
            <figcaption class="mt-1 text-sm">{{ $g->title }}</figcaption>
          </figure>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  @if ($articles->isNotEmpty())
  <section id="artikel" class="mx-auto max-w-6xl px-5 py-16">
    <h2 class="font-display text-3xl font-bold">Dari dapur kami</h2>
    <div class="mt-8 grid gap-6 md:grid-cols-3">
      @foreach ($articles as $a)
        <a href="{{ route('article.show', $a->slug) }}" class="block rounded-2xl bg-white p-5 transition hover:shadow-lg">
          @if ($a->image)
            <div class="skeleton-box mb-3 h-36 w-full overflow-hidden rounded-lg">
              <img src="{{ asset('storage/'.$a->image) }}" alt="{{ $a->title }}" loading="lazy" decoding="async"
                   onload="this.closest('.skeleton-box').classList.add('is-loaded')"
                   onerror="this.closest('.skeleton-box').classList.add('is-error')"
                   class="skeleton-img h-full w-full object-cover transition duration-500">
            </div>
          @endif
          <p class="text-xs text-ink/50">{{ $a->created_at->translatedFormat('d F Y') }}</p>
          <h3 class="mt-1 font-display text-lg font-bold">{{ $a->title }}</h3>
          <p class="mt-2 text-sm text-ink/70">{{ $a->excerpt }}</p>
        </a>
      @endforeach
    </div>
  </section>
  @endif
</main>

<footer id="kontak" class="bg-ink text-white">
  <div class="mx-auto grid max-w-6xl gap-8 px-5 py-12 md:grid-cols-3">
    <div>
      <p class="font-display text-xl font-bold text-butter">{{ $profile->name ?? '' }}</p>
      <p class="mt-2 text-sm text-white/70">{{ $profile->vision ?? '' }}</p>
    </div>
    <div class="text-sm text-white/80">
      <p>{{ $profile->address ?? '' }}</p>
      <p class="mt-1">{{ $profile->opening_hours ?? '' }}</p>
    </div>
    <div class="text-sm text-white/80">
      <p>{{ $profile->phone ?? '' }}</p>
      <p class="mt-1">{{ $profile->email ?? '' }}</p>
      <p class="mt-1">{{ $profile->instagram ?? '' }}</p>
    </div>
  </div>
</footer>
</body>
</html>
