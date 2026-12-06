@extends('layouts.admin')
@section('title', 'Profil Usaha')
@section('heading', 'Profil usaha')

@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ route('admin.profile.update') }}" class="max-w-3xl space-y-4 rounded-2xl bg-white p-6">
  @csrf @method('PUT')
  @php $f = fn ($k) => old($k, $profile->$k ?? ''); @endphp

  <div class="grid gap-4 sm:grid-cols-2">
    <div>
      <label class="block text-sm font-medium" for="name">Nama usaha</label>
      <input id="name" name="name" value="{{ $f('name') }}" required class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2">
    </div>
    <div>
      <label class="block text-sm font-medium" for="tagline">Slogan</label>
      <input id="tagline" name="tagline" value="{{ $f('tagline') }}" class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2">
    </div>
  </div>
  <div>
    <label class="block text-sm font-medium" for="about">Tentang usaha</label>
    <textarea id="about" name="about" rows="4" required class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2">{{ $f('about') }}</textarea>
  </div>
  <div>
    <label class="block text-sm font-medium" for="vision">Visi</label>
    <textarea id="vision" name="vision" rows="2" class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2">{{ $f('vision') }}</textarea>
  </div>
  <div>
    <label class="block text-sm font-medium" for="address">Alamat</label>
    <input id="address" name="address" value="{{ $f('address') }}" required class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2">
  </div>
  <div class="grid gap-4 sm:grid-cols-2">
    <div>
      <label class="block text-sm font-medium" for="phone">Telepon / WhatsApp</label>
      <input id="phone" name="phone" value="{{ $f('phone') }}" required class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2">
    </div>
    <div>
      <label class="block text-sm font-medium" for="email">Email</label>
      <input id="email" type="email" name="email" value="{{ $f('email') }}" required class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2">
    </div>
    <div>
      <label class="block text-sm font-medium" for="instagram">Instagram</label>
      <input id="instagram" name="instagram" value="{{ $f('instagram') }}" class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2">
    </div>
    <div>
      <label class="block text-sm font-medium" for="opening_hours">Jam buka</label>
      <input id="opening_hours" name="opening_hours" value="{{ $f('opening_hours') }}" class="mt-1 w-full rounded-lg border border-ink/20 px-3 py-2">
    </div>
  </div>
  <div>
    <label class="block text-sm font-medium" for="logo">Logo (opsional)</label>
    @if ($profile->logo)<img src="{{ asset('storage/'.$profile->logo) }}" alt="" class="mt-2 h-16">@endif
    <input id="logo" type="file" name="logo" accept="image/*" class="mt-2 block w-full text-sm">
  </div>
  <button class="rounded-lg bg-berry px-5 py-2 font-semibold text-white hover:bg-berry-dark">Simpan profil</button>
</form>
@endsection
