<!DOCTYPE html>
<html lang="id">
<head>
  @include('layouts._head')
  <title>Login Admin - Toko Kue</title>
</head>
<body class="min-h-screen bg-berry font-sans text-ink antialiased">
<div class="mx-auto grid min-h-screen max-w-5xl items-center gap-10 px-5 py-10 md:grid-cols-2">
  <div class="text-white">
    <p class="font-display text-5xl font-extrabold leading-tight text-butter md:text-6xl">Dapur dulu,<br>laporan kemudian.</p>
    <p class="mt-4 max-w-sm text-white/80">Masuk untuk mengelola produk, artikel, dan galeri toko kue Anda.</p>
  </div>

  <form method="POST" action="{{ route('login.process') }}" class="rounded-2xl bg-white p-7 shadow-xl">
    @csrf
    <h1 class="font-display text-2xl font-bold">Login admin</h1>
    <div class="mt-4">@include('layouts._alerts')</div>

    <label class="mt-2 block text-sm font-medium" for="email">Email</label>
    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
           class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 focus:border-berry focus:outline-none focus:ring-2 focus:ring-berry/30">

    <label class="mt-4 block text-sm font-medium" for="password">Password</label>
    <input id="password" type="password" name="password" required
           class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2 focus:border-berry focus:outline-none focus:ring-2 focus:ring-berry/30">

    <button class="mt-6 w-full rounded-lg bg-berry px-4 py-2.5 font-semibold text-white hover:bg-berry-dark">Masuk</button>
    <p class="mt-4 text-sm text-ink/60">Email: admin@tokokue.test</p>
    <p class="text-sm text-ink/60">Password: admin12345</p> 
    <a href="{{ route('home') }}" class="mt-4 block text-center text-sm text-ink/60 hover:text-berry">Kembali ke website</a>
  </form>
</div>
</body>
</html>
