@extends('layouts.app')

@section('title', 'Perbarui Program Ekspedisi | ' . $program->nama)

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
    <div class="p-6 sm:p-8 border-b border-outline-variant/25 bg-surface-low flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="font-serif-luxury text-2xl sm:text-3xl text-on-surface font-normal">
          Perbarui Program Ekspedisi
        </h1>
        <p class="text-xs text-on-surface-variant mt-1.5 leading-relaxed">
          Perbarui informasi program atau ganti file gambar. Kosongkan input gambar jika ingin mempertahankan gambar yang sudah tersimpan.
        </p>
      </div>

      <span class="px-3 py-1.5 rounded-lg text-xs font-mono font-semibold text-primary bg-primary/10 border border-primary/25 w-fit">
        ID #{{ $program->id }}
      </span>
    </div>

    <form action="{{ route('programs.update', $program->id) }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-6" novalidate>
      @csrf
      @method('PUT')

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
          value="{{ old('nama', $program->nama) }}"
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
          class="w-full px-4 py-3 text-sm bg-surface-container border {{ $errors->has('deskripsi') ? 'border-red-500' : 'border-outline-variant/40 focus:border-primary' }} rounded-xl text-on-surface placeholder:text-outline/60 transition-colors leading-relaxed">{{ old('deskripsi', $program->deskripsi) }}</textarea>
        @error('deskripsi')
          <p class="text-xs text-red-300 mt-2 font-medium">{{ $message }}</p>
        @enderror
      </div>

      <div class="space-y-3">
        <div class="flex items-center justify-between">
          <label for="image" class="block text-xs font-semibold text-on-surface-variant">
            Gambar Program (Opsional saat edit)
          </label>
          <span class="text-[11px] font-mono text-outline">Format gambar &bull; Maks. 2048 KB</span>
        </div>

        @if($program->image)
          <div class="rounded-xl overflow-hidden border border-outline-variant/40 bg-surface-low p-3 space-y-2">
            <div class="flex items-center justify-between text-[11px] font-mono text-outline">
              <span>Gambar saat ini</span>
              <span class="text-primary truncate max-w-[260px]" title="{{ $program->image }}">{{ $program->image }}</span>
            </div>
            <img
              src="{{ asset('storage/' . $program->image) }}"
              alt="{{ $program->nama }}"
              width="720"
              height="360"
              class="w-full h-52 object-cover rounded-lg">
          </div>
        @else
          <div class="rounded-xl border border-dashed border-outline-variant/50 bg-surface-low p-4 text-xs text-outline">
            Program ini belum memiliki gambar tersimpan. Pilih file gambar di bawah untuk melengkapinya.
          </div>
        @endif

        <input
          type="file"
          id="image"
          name="image"
          accept="image/*"
          onchange="previewEditImage(this)"
          class="w-full text-xs text-on-surface-variant bg-surface-container border {{ $errors->has('image') ? 'border-red-500' : 'border-outline-variant/40 focus:border-primary' }} rounded-xl p-3 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-black hover:file:bg-primary-container transition-colors">

        <p id="edit-image-meta" class="text-xs font-mono text-outline hidden"></p>

        <div id="edit-image-preview" class="hidden rounded-xl overflow-hidden border border-primary/40 bg-surface-low p-3 space-y-2">
          <span class="text-[11px] font-mono text-primary">Pratinjau gambar pengganti</span>
          <img src="" alt="Pratinjau gambar pengganti" width="720" height="360" class="w-full h-52 object-cover rounded-lg">
        </div>

        @error('image')
          <p class="text-xs text-red-300 font-medium">{{ $message }}</p>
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
          Perbarui Program Ekspedisi
        </button>
      </div>
    </form>
  </div>

</div>
@endsection

@push('scripts')
<script>
  function previewEditImage(input) {
    const previewBox = document.getElementById('edit-image-preview');
    const metaEl = document.getElementById('edit-image-meta');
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
    metaEl.className = 'text-xs font-mono ' + (isTooLarge || !isImage ? 'text-red-300' : 'text-primary');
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
