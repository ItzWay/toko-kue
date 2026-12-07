<!DOCTYPE html>
<html lang="id">
<head>
  @include('layouts._head')
  <title>@yield('title', 'Admin') - Admin Toko Kue</title>
</head>
<body class="bg-blush font-sans text-ink antialiased">
@php
  $menu = [
    ['admin.dashboard', 'Dashboard', 'admin.dashboard'],
    ['admin.profile.edit', 'Profil Usaha', 'admin.profile.*'],
    ['admin.products.index', 'Produk', 'admin.products.*'],
    ['admin.articles.index', 'Artikel', 'admin.articles.*'],
  ];
@endphp
<div class="min-h-screen md:flex">
        <!-- ['admin.galleries.index', 'Galeri', 'admin.galleries.*'], -->
  <aside class="bg-ink text-white md:w-60 md:min-h-screen md:shrink-0">
    <div class="flex items-center justify-between px-5 py-4 md:block">
      <a href="{{ route('admin.dashboard') }}" class="font-display text-xl font-extrabold text-butter">Manis Admin</a>
      <p class="hidden pt-1 text-xs text-white/60 md:block">Halo, {{ session('admin_name') }}</p>
    </div>
    <nav class="flex gap-1 overflow-x-auto px-3 pb-3 md:block md:space-y-1 md:pb-0">
      @foreach ($menu as [$route, $label, $pattern])
        <a href="{{ route($route) }}"
           class="block whitespace-nowrap rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs($pattern) ? 'bg-butter text-ink' : 'text-white/80 hover:bg-white/10' }}">{{ $label }}</a>
      @endforeach
      <a href="{{ route('home') }}" target="_blank" class="block whitespace-nowrap rounded-lg px-3 py-2 text-sm text-white/80 hover:bg-white/10">Lihat website</a>
      <form method="POST" action="{{ route('logout') }}" class="md:pt-4">
        @csrf
        <button class="w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-butter hover:bg-white/10">Logout</button>
      </form>
    </nav>
  </aside>

  <main class="flex-1 p-5 md:p-8">
    <header class="mb-6 flex flex-wrap items-center justify-between gap-3">
      <h1 class="font-display text-2xl font-bold">@yield('heading')</h1>
      @yield('actions')
    </header>
    @include('layouts._alerts')
    @yield('content')
  </main>
</div>
</body>
</html>
