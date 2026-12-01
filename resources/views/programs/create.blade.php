@extends('layouts.app')

@section('title', 'Inisiasi Program Ekspedisi Baru | VIP Bespoke Travel')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

  <div>
    <a href="{{ route('programs.index') }}" class="inline-flex items-center gap-2 min-h-[44px] text-xs font-semibold tracking-wider uppercase text-outline hover:text-primary transition-colors">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
      </svg>
      <span>Kembali ke Programs Ledger</span>
    </a>
  </div>

  <div class="bg-surface rounded-2xl border border-outline-variant/30 overflow-hidden">
    <div class="p-6 sm:p-8 border-b border-outline-variant/25 bg-surface-low">
      <h1 class="font-serif-luxury text-2xl sm:text-3xl text-on-surface font-normal">
        Inisiasi Program Ekspedisi Baru
      </h1>
      <p class="text-xs text-on-surface-variant mt-2 leading-relaxed">
        Lengkapi nama, deskripsi, serta unggah gambar program melalui request <code class="text-primary font-mono">multipart/form-data</code>. Validasi server menerapkan <code class="text-primary font-mono">nama: required|max:100</code>, <code class="text-primary font-mono">deskripsi: required</code>, dan <code class="text-primary font-mono">image: required|image|max:2048</code>.
      </p>
    </div>

    <form action="{{ route('programs.store') }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-6" novalidate>
      @csrf

      <div>
        <div class="flex items-center justify-between mb-2">
          <label for="nama" class="block text-xs font-semibold text-on-surface-variant">
            Nama Program Ekspedisi <span class="text-primary">*</span>
          </label>
          <span class="text-[11px] font-mono text-outline">Maksimal 100 karakter</span>
        </div>
        <input
          type="text"
          id="nama"
          name="nama"
          required
          maxlength="120"
          value="{{ old('nama') }}"
          placeholder="Contoh: Swiss Alpine Winter Sanctuary & Heli-Chalet"
          class="w-full px-4 py-3 text-sm bg-surface-container border {{ $errors->has('nama') ? 'border-red-500' : 'border-outline-variant/40 focus:border-primary' }} rounded-xl text-on-surface placeholder:text-outline/60 transition-colors">
        @error('nama')
          <p class="text-xs text-red-300 mt-2 font-medium">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label for="deskripsi" class="block text-xs font-semibold text-on-surface-variant mb-2">
          Deskripsi Layanan Concierge <span class="text-primary">*</span>
        </label>
        <textarea
          id="deskripsi"
          name="deskripsi"
          rows="5"
          required
          placeholder="Jelaskan kurasi perjalanan, transfer privat, akomodasi, dan layanan concierge..."
          class="w-full px-4 py-3 text-sm bg-surface-container border {{ $errors->has('deskripsi') ? 'border-red-500' : 'border-outline-variant/40 focus:border-primary' }} rounded-xl text-on-surface placeholder:text-outline/60 transition-colors leading-relaxed">{{ old('deskripsi') }}</textarea>
        @error('deskripsi')
          <p class="text-xs text-red-300 mt-2 font-medium">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <div class="flex items-center justify-between mb-2">
          <label for="image" class="block text-xs font-semibold text-on-surface-variant">
            Gambar Program <span class="text-primary">*</span>
          </label>
          <span class="text-[11px] font-mono text-outline">Format gambar &bull; Maks. 2048 KB (2 MB)</span>
        </div>

        <input
          type="file"
          id="image"
          name="image"
          accept="image/*"
          onchange="previewCreateImage(this)"
          class="w-full text-xs text-on-surface-variant bg-surface-container border {{ $errors->has('image') ? 'border-red-500' : 'border-outline-variant/40 focus:border-primary' }} rounded-xl p-3 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-black hover:file:bg-primary-container transition-colors">

        <p id="create-image-meta" class="text-xs font-mono text-outline mt-2 hidden"></p>

        <div id="create-image-preview" class="hidden mt-3 rounded-xl overflow-hidden border border-outline-variant/40 bg-surface-low">
          <img src="" alt="Pratinjau gambar program" width="720" height="360" class="w-full h-56 object-cover">
        </div>

        @error('image')
          <p class="text-xs text-red-300 mt-2 font-medium">{{ $message }}</p>
        @enderror
      </div>

      <div class="pt-6 border-t border-outline-variant/25 flex flex-wrap items-center justify-end gap-3">
        <a
          href="{{ route('programs.index') }}"
          class="px-5 py-2.5 min-h-[44px] inline-flex items-center rounded-lg text-xs font-semibold text-outline hover:text-on-surface transition-colors">
          Batal
        </a>
        <button
          type="submit"
          class="px-6 py-2.5 min-h-[44px] rounded-lg text-xs font-bold text-black bg-primary hover:bg-primary-container transition-colors">
          Simpan Program Ekspedisi
        </button>
      </div>
    </form>
  </div>

</div>
@endsection

@push('scripts')
<script>
  function previewCreateImage(input) {
    const previewBox = document.getElementById('create-image-preview');
    const metaEl = document.getElementById('create-image-meta');
    if (!previewBox || !metaEl) return;

    const file = input.files && input.files[0];
    if (!file) {
      previewBox.classList.add('hidden');
      metaEl.classList.add('hidden');
      return;
    }

    const sizeKb = Math.round(file.size / 1024);
    const isTooLarge = sizeKb > 2048;
    const isImage = file.type.startsWith('image/');

    metaEl.classList.remove('hidden');
    metaEl.className = 'text-xs font-mono mt-2 ' + (isTooLarge || !isImage ? 'text-red-300' : 'text-primary');
    metaEl.textContent = `${file.name} (${sizeKb} KB)` + (isTooLarge ? ' - ukuran melebihi 2048 KB' : (!isImage ? ' - format bukan gambar' : ''));

    if (isImage) {
      const reader = new FileReader();
      reader.onload = function (ev) {
        const img = previewBox.querySelector('img');
        if (img && ev.target?.result) {
          img.src = ev.target.result;
          previewBox.classList.remove('hidden');
        }
      };
      reader.readAsDataURL(file);
    } else {
      previewBox.classList.add('hidden');
    }
  }
</script>
@endpush
