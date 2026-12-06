<!DOCTYPE html>
<html lang="id">
<head>
  @include('layouts._head')
  <title>{{ $article->title }} - {{ $profile->name ?? 'Toko Kue' }}</title>
</head>
<body class="bg-blush font-sans text-ink antialiased">
<header class="bg-berry">
  <nav class="mx-auto flex max-w-3xl items-center justify-between px-5 py-4 text-white">
    <a href="{{ route('home') }}" class="font-display text-lg font-extrabold text-butter">{{ $profile->name ?? 'Toko Kue' }}</a>
    <a href="{{ route('home') }}#artikel" class="text-sm hover:text-butter">Semua artikel</a>
  </nav>
</header>
<article class="mx-auto max-w-3xl px-5 py-12">
  <p class="text-sm text-ink/50">{{ $article->created_at->translatedFormat('d F Y') }}</p>
  <h1 class="mt-2 font-display text-4xl font-extrabold leading-tight">{{ $article->title }}</h1>
  @if ($article->image)
    <img src="{{ asset('storage/'.$article->image) }}" alt="" class="mt-6 w-full rounded-2xl object-cover">
  @endif
  <div class="mt-6 space-y-4 text-lg leading-relaxed">
    @foreach (preg_split('/\n\s*\n/', $article->content) as $para)
      <p>{{ $para }}</p>
    @endforeach
  </div>
</article>
</body>
</html>
