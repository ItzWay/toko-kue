@if (session('success'))
  <div class="mb-5 rounded-lg border border-pistachio bg-pistachio/20 px-4 py-3 text-sm text-ink">{{ session('success') }}</div>
@endif
@if ($errors->any())
  <div class="mb-5 rounded-lg border border-berry/40 bg-berry/10 px-4 py-3 text-sm text-berry-dark">
    <p class="font-semibold">Data belum bisa disimpan. Periksa isian berikut:</p>
    <ul class="mt-1 list-disc pl-5">
      @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
    </ul>
  </div>
@endif
