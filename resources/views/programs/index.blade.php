@extends('layouts.app')

@section('title', 'Bespoke Programs Ledger | VIP Bespoke Travel')

@section('content')
@php
  $totalPrograms = $programs->count();
  $withImagesCount = $programs->filter(fn ($p) => !empty($p->image))->count();
@endphp

<div class="space-y-8">

  <section class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 pb-6 border-b border-outline-variant/30">
    <div class="space-y-2">
      <h1 class="font-serif-luxury text-3xl sm:text-4xl text-on-surface font-normal tracking-wide">
        Curated Bespoke Programs
      </h1>
      <p class="text-sm text-on-surface-variant max-w-2xl leading-relaxed">
        Katalog program ekspedisi privat VIP Bespoke Travel dengan manajemen file gambar terintegrasi: unggah gambar program, validasi format & ukuran (maks. 2048 KB), penyimpanan di Laravel public storage, serta penayangan langsung dari path database.
      </p>
    </div>

    <div class="flex flex-wrap items-center gap-3 flex-shrink-0">
      <a href="#api-section" class="px-4 py-2.5 min-h-[44px] inline-flex items-center rounded-lg text-xs font-semibold tracking-wide text-on-surface-variant bg-surface-container hover:bg-surface-high border border-outline-variant/40 transition-colors">
        REST API Explorer
      </a>
      <a href="{{ route('programs.create') }}"
         class="px-4 py-2.5 min-h-[44px] inline-flex items-center rounded-lg text-xs font-semibold tracking-wide text-primary bg-primary/10 hover:bg-primary/20 border border-primary/35 transition-colors">
        Form Halaman Penuh
      </a>
      <button
        type="button"
        onclick="openCreateModal()"
        class="inline-flex items-center gap-2 px-5 py-2.5 min-h-[44px] rounded-lg text-xs font-bold tracking-wide text-black bg-primary hover:bg-primary-container transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
        </svg>
        <span>Tambah Program Baru</span>
      </button>
    </div>
  </section>

  <section aria-label="Ringkasan katalog dan file storage" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="p-5 rounded-xl bg-surface-container border border-outline-variant/30">
      <span class="text-xs font-medium text-outline">Total Program</span>
      <div class="font-serif-luxury text-3xl text-primary font-medium mt-1">
        {{ str_pad($totalPrograms, 2, '0', STR_PAD_LEFT) }}
        <span class="text-xs font-sans text-on-surface-variant font-normal">program aktif</span>
      </div>
    </div>

    <div class="p-5 rounded-xl bg-surface-container border border-outline-variant/30">
      <span class="text-xs font-medium text-outline">Program Bergambar</span>
      <div class="font-serif-luxury text-3xl text-on-surface font-medium mt-1">
        {{ str_pad($withImagesCount, 2, '0', STR_PAD_LEFT) }}
        <span class="text-xs font-sans text-on-surface-variant font-normal">dari {{ $totalPrograms }}</span>
      </div>
    </div>

    <div class="p-5 rounded-xl bg-surface-container border border-outline-variant/30">
      <span class="text-xs font-medium text-outline">Aturan Validasi File</span>
      <div class="font-mono text-sm text-primary font-semibold mt-2">
        required|image|max:2048
      </div>
      <p class="text-xs text-outline mt-1">Gambar maksimal 2048 KB</p>
    </div>

    <div class="p-5 rounded-xl bg-surface-container border border-outline-variant/30">
      <span class="text-xs font-medium text-outline">Lokasi Storage Publik</span>
      <div class="font-mono text-sm text-on-surface font-semibold mt-2">
        storage/app/public/programs
      </div>
      <p class="text-xs text-outline mt-1">Akses via <code class="text-primary">asset('storage/...')</code></p>
    </div>
  </section>

  <section aria-label="Daftar program ekspedisi" class="bg-surface rounded-2xl border border-outline-variant/30 overflow-hidden">
    <div class="px-5 sm:px-6 py-4 border-b border-outline-variant/25 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 bg-surface-low">
      <div>
        <h2 class="font-serif-luxury text-xl text-primary font-medium tracking-wide">Registry Program Ekspedisi</h2>
        <p class="text-xs text-outline mt-0.5">Menampilkan data program dan visual gambar yang direferensikan dari kolom <code class="text-on-surface-variant font-mono">programs.image</code>.</p>
      </div>
      <span class="text-xs text-outline font-mono">
        {{ $totalPrograms }} entri di database
      </span>
    </div>

    @if($programs->isEmpty())
      <div class="py-16 px-6 text-center">
        <p class="font-serif-luxury text-xl text-on-surface">Belum ada dossier program ekspedisi di database.</p>
        <p class="text-xs text-outline mt-1.5 max-w-md mx-auto">
          Tambahkan program pertama lengkap dengan gambar visualnya agar tampil di katalog.
        </p>
        <div class="mt-5">
          <a href="{{ route('programs.create') }}" class="inline-flex items-center px-5 py-2.5 min-h-[44px] rounded-lg text-xs font-bold text-black bg-primary hover:bg-primary-container transition-colors">
            Tambah Program Pertama
          </a>
        </div>
      </div>
    @else
      <!-- Mobile card layout -->
      <div class="md:hidden divide-y divide-outline-variant/20">
        @foreach($programs as $index => $program)
          <article class="p-5 space-y-4">
            <div class="flex items-start gap-4">
              <a href="{{ route('programs.show', $program->id) }}" class="flex-shrink-0 block rounded-lg overflow-hidden border border-outline-variant/40 bg-surface-container w-24 h-20">
                @if($program->image)
                  <img
                    src="{{ asset('storage/' . $program->image) }}"
                    alt="{{ $program->nama }}"
                    width="96"
                    height="80"
                    class="w-full h-full object-cover">
                @else
                  <div class="w-full h-full flex items-center justify-center text-[11px] text-outline text-center px-2">
                    Belum ada gambar
                  </div>
                @endif
              </a>

              <div class="min-w-0 flex-1">
                <div class="text-[11px] font-mono text-primary">
                  #{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }} &bull; ID {{ $program->id }}
                </div>
                <a href="{{ route('programs.show', $program->id) }}" class="font-serif-luxury text-lg text-on-surface hover:text-primary transition-colors block leading-snug mt-0.5">
                  {{ $program->nama }}
                </a>
                @if($program->image)
                  <p class="text-[11px] font-mono text-outline truncate mt-1" title="{{ $program->image }}">{{ $program->image }}</p>
                @endif
              </div>
            </div>

            <p class="text-xs text-on-surface-variant leading-relaxed">
              {{ $program->deskripsi }}
            </p>

            <div class="flex flex-wrap items-center gap-2 pt-1">
              <a href="{{ route('programs.show', $program->id) }}" class="inline-flex items-center justify-center px-3.5 py-2 min-h-[44px] rounded-lg text-xs font-semibold text-on-surface bg-surface-container hover:bg-surface-high border border-outline-variant/40 transition-colors">
                Detail
              </a>
              <a href="{{ route('programs.edit', $program->id) }}" class="inline-flex items-center justify-center px-3.5 py-2 min-h-[44px] rounded-lg text-xs font-semibold text-primary bg-primary/10 hover:bg-primary hover:text-black border border-primary/35 transition-colors">
                Edit
              </a>
              <form action="{{ route('programs.destroy', $program->id) }}" method="POST" onsubmit="return confirm('Hapus program {{ addslashes($program->nama) }} beserta gambarnya?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center justify-center px-3.5 py-2 min-h-[44px] rounded-lg text-xs font-semibold text-red-300 hover:text-white bg-red-950/40 hover:bg-red-800 border border-red-900/60 transition-colors">
                  Hapus
                </button>
              </form>
            </div>
          </article>
        @endforeach
      </div>

      <!-- Desktop table layout -->
      <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
          <thead>
            <tr class="bg-surface-container/60 border-b border-outline-variant/30 text-xs font-semibold text-outline">
              <th scope="col" class="py-3.5 px-5 w-14 text-center">No</th>
              <th scope="col" class="py-3.5 px-5 w-36">Gambar</th>
              <th scope="col" class="py-3.5 px-5 w-1/4">Nama Program</th>
              <th scope="col" class="py-3.5 px-5">Deskripsi Layanan</th>
              <th scope="col" class="py-3.5 px-5 w-56 text-center">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-outline-variant/20">
            @foreach($programs as $index => $program)
              <tr class="hover:bg-surface-high/35 transition-colors">
                <td class="py-4 px-5 text-center font-mono text-xs text-primary font-semibold align-middle">
                  {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                </td>

                <td class="py-4 px-5 align-middle">
                  <a href="{{ route('programs.show', $program->id) }}" class="block w-28 h-[76px] rounded-lg overflow-hidden border border-outline-variant/40 bg-surface-container">
                    @if($program->image)
                      <img
                        src="{{ asset('storage/' . $program->image) }}"
                        alt="{{ $program->nama }}"
                        width="112"
                        height="76"
                        class="w-full h-full object-cover">
                    @else
                      <div class="w-full h-full flex flex-col items-center justify-center text-[11px] text-outline px-2 text-center">
                        <span>Belum ada</span>
                        <span>gambar</span>
                      </div>
                    @endif
                  </a>
                </td>

                <td class="py-4 px-5 align-middle">
                  <a href="{{ route('programs.show', $program->id) }}" class="font-serif-luxury text-base text-on-surface hover:text-primary font-medium transition-colors block">
                    {{ $program->nama }}
                  </a>
                  <div class="text-[11px] font-mono text-outline mt-1">
                    ID #{{ $program->id }} &bull; {{ $program->created_at ? $program->created_at->format('d M Y') : 'Aktif' }}
                  </div>
                  @if($program->image)
                    <div class="text-[11px] font-mono text-primary/80 truncate max-w-[220px] mt-0.5" title="{{ $program->image }}">
                      {{ $program->image }}
                    </div>
                  @endif
                </td>

                <td class="py-4 px-5 text-on-surface-variant text-xs leading-relaxed align-middle">
                  {{ $program->deskripsi }}
                </td>

                <td class="py-4 px-5 text-center align-middle">
                  <div class="flex items-center justify-center gap-2">
                    <a href="{{ route('programs.show', $program->id) }}"
                       class="inline-flex items-center justify-center px-3 py-2 min-h-[44px] rounded-lg text-xs font-semibold text-on-surface bg-surface-container hover:bg-surface-high border border-outline-variant/40 transition-colors">
                      Detail
                    </a>
                    <a href="{{ route('programs.edit', $program->id) }}"
                       class="inline-flex items-center justify-center px-3 py-2 min-h-[44px] rounded-lg text-xs font-semibold text-primary hover:text-black bg-primary/10 hover:bg-primary border border-primary/35 transition-colors">
                      Edit
                    </a>
                    <form action="{{ route('programs.destroy', $program->id) }}" method="POST" onsubmit="return confirm('Hapus program {{ addslashes($program->nama) }} beserta file gambarnya?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit"
                              class="inline-flex items-center justify-center px-3 py-2 min-h-[44px] rounded-lg text-xs font-semibold text-red-300 hover:text-white bg-red-950/40 hover:bg-red-800 border border-red-900/60 transition-colors">
                        Hapus
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </section>

  <section id="api-section" class="bg-surface rounded-2xl border border-outline-variant/30 overflow-hidden">
    <div class="px-5 sm:px-6 py-4 border-b border-outline-variant/25 bg-surface-low flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
      <div>
        <h2 class="font-serif-luxury text-xl text-on-surface font-medium">RESTful Program API (Terproteksi JWT)</h2>
        <p class="text-xs text-outline mt-0.5">Endpoint pada <code class="text-primary font-mono">routes/api.php</code> mengembalikan field <code class="text-on-surface-variant font-mono">image</code> dan <code class="text-on-surface-variant font-mono">image_url</code>.</p>
      </div>
      <button
        type="button"
        onclick="testLiveApi()"
        class="inline-flex items-center gap-2 px-4 py-2.5 min-h-[44px] rounded-lg text-xs font-bold text-black bg-primary hover:bg-primary-container transition-colors">
        <span>Cek Respons GET /api/programs</span>
      </button>
    </div>

    <div class="p-5 sm:p-6 space-y-4">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 text-xs font-mono">
        <div class="p-3.5 rounded-xl bg-surface-container border border-outline-variant/30 flex items-center justify-between gap-2">
          <div class="flex items-center gap-2 min-w-0">
            <span class="px-2 py-0.5 rounded bg-emerald-900/60 text-emerald-300 font-bold">GET</span>
            <span class="text-on-surface truncate">/api/programs</span>
          </div>
          <span class="text-[11px] text-outline font-sans">200 / 401</span>
        </div>

        <div class="p-3.5 rounded-xl bg-surface-container border border-outline-variant/30 flex items-center justify-between gap-2">
          <div class="flex items-center gap-2 min-w-0">
            <span class="px-2 py-0.5 rounded bg-sky-900/60 text-sky-300 font-bold">POST</span>
            <span class="text-on-surface truncate">/api/programs</span>
          </div>
          <span class="text-[11px] text-outline font-sans">201 / 422</span>
        </div>

        <div class="p-3.5 rounded-xl bg-surface-container border border-outline-variant/30 flex items-center justify-between gap-2">
          <div class="flex items-center gap-2 min-w-0">
            <span class="px-2 py-0.5 rounded bg-emerald-900/60 text-emerald-300 font-bold">GET</span>
            <span class="text-on-surface truncate">/api/programs/{id}</span>
          </div>
          <span class="text-[11px] text-outline font-sans">200 / 404</span>
        </div>

        <div class="p-3.5 rounded-xl bg-surface-container border border-outline-variant/30 flex items-center justify-between gap-2">
          <div class="flex items-center gap-2 min-w-0">
            <span class="px-2 py-0.5 rounded bg-amber-900/60 text-amber-300 font-bold">PUT</span>
            <span class="text-on-surface truncate">/api/programs/{id}</span>
          </div>
          <span class="text-[11px] text-outline font-sans">200 / 422</span>
        </div>

        <div class="p-3.5 rounded-xl bg-surface-container border border-outline-variant/30 flex items-center justify-between gap-2">
          <div class="flex items-center gap-2 min-w-0">
            <span class="px-2 py-0.5 rounded bg-red-900/60 text-red-300 font-bold">DELETE</span>
            <span class="text-on-surface truncate">/api/programs/{id}</span>
          </div>
          <span class="text-[11px] text-outline font-sans">200 / 404</span>
        </div>

        <div class="p-3.5 rounded-xl bg-surface-container border border-outline-variant/30 flex items-center justify-between gap-2">
          <div class="flex items-center gap-2 min-w-0">
            <span class="px-2 py-0.5 rounded bg-primary/20 text-primary font-bold">POST</span>
            <span class="text-on-surface truncate">/api/login</span>
          </div>
          <span class="text-[11px] text-outline font-sans">JWT Token</span>
        </div>
      </div>

      <div id="live-api-box" class="hidden mt-4 p-4 rounded-xl bg-surface-low border border-outline-variant/40">
        <div class="flex items-center justify-between mb-2">
          <span class="text-xs font-mono text-primary font-semibold">Respons JSON dari server</span>
          <span id="api-status-badge" class="px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-surface-container text-on-surface">Menunggu</span>
        </div>
        <pre id="api-response-content" class="text-xs font-mono text-on-surface-variant overflow-x-auto p-3 rounded-lg bg-black/60 max-h-60"></pre>
      </div>
    </div>
  </section>

</div>

<div id="create-modal" role="dialog" aria-modal="true" aria-labelledby="create-modal-title" class="fixed inset-0 z-50 bg-black/80 backdrop-blur-sm hidden flex items-center justify-center p-4 overflow-y-auto">
  <div class="bg-surface rounded-2xl border border-outline-variant/40 shadow-2xl w-full max-w-lg overflow-hidden my-auto">
    <div class="px-6 py-4 border-b border-outline-variant/25 flex items-center justify-between bg-surface-low">
      <h3 id="create-modal-title" class="font-serif-luxury text-xl font-medium text-on-surface">
        Tambah Program Ekspedisi Baru
      </h3>
      <button type="button" onclick="closeCreateModal()" aria-label="Tutup dialog" class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-outline hover:text-on-surface font-bold text-2xl leading-none rounded-lg">&times;</button>
    </div>

    <form action="{{ route('programs.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5" novalidate>
      @csrf
      <input type="hidden" name="from_modal" value="1">

      <div>
        <div class="flex items-center justify-between mb-1.5">
          <label for="modal-nama" class="block text-xs font-semibold text-on-surface-variant">
            Nama Program Ekspedisi <span class="text-primary">*</span>
          </label>
          <span class="text-[11px] font-mono text-outline">Maks. 100 karakter</span>
        </div>
        <input
          type="text"
          id="modal-nama"
          name="nama"
          required
          maxlength="120"
          value="{{ old('from_modal') ? old('nama') : '' }}"
          placeholder="Contoh: Swiss Alpine Winter Sanctuary"
          class="w-full px-4 py-3 text-sm bg-surface-container border {{ $errors->has('nama') ? 'border-red-500' : 'border-outline-variant/40' }} rounded-xl text-on-surface placeholder:text-outline/60 focus:border-primary transition-colors">
        @error('nama')
          <p class="text-xs text-red-300 mt-1.5">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label for="modal-deskripsi" class="block text-xs font-semibold text-on-surface-variant mb-1.5">
          Deskripsi Layanan Concierge <span class="text-primary">*</span>
        </label>
        <textarea
          id="modal-deskripsi"
          name="deskripsi"
          rows="3"
          required
          placeholder="Rincian perjalanan, transfer privat, akomodasi, dan staf concierge..."
          class="w-full px-4 py-3 text-sm bg-surface-container border {{ $errors->has('deskripsi') ? 'border-red-500' : 'border-outline-variant/40' }} rounded-xl text-on-surface placeholder:text-outline/60 focus:border-primary transition-colors leading-relaxed">{{ old('from_modal') ? old('deskripsi') : '' }}</textarea>
        @error('deskripsi')
          <p class="text-xs text-red-300 mt-1.5">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <div class="flex items-center justify-between mb-1.5">
          <label for="modal-image" class="block text-xs font-semibold text-on-surface-variant">
            Gambar Program <span class="text-primary">*</span>
          </label>
          <span class="text-[11px] font-mono text-outline">JPG, PNG, WEBP &bull; Maks. 2048 KB</span>
        </div>
        <input
          type="file"
          id="modal-image"
          name="image"
          accept="image/*"
          onchange="previewFileInput(this, 'modal-image-preview', 'modal-image-meta')"
          class="w-full text-xs text-on-surface-variant bg-surface-container border {{ $errors->has('image') ? 'border-red-500' : 'border-outline-variant/40' }} rounded-xl p-2.5 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-black hover:file:bg-primary-container transition-colors">
        <p id="modal-image-meta" class="text-[11px] text-outline mt-1.5 hidden"></p>
        <div id="modal-image-preview" class="hidden mt-3 rounded-xl overflow-hidden border border-outline-variant/40 bg-surface-low">
          <img src="" alt="Pratinjau gambar program" width="440" height="220" class="w-full h-40 object-cover">
        </div>
        @error('image')
          <p class="text-xs text-red-300 mt-1.5">{{ $message }}</p>
        @enderror
      </div>

      <div class="pt-4 border-t border-outline-variant/25 flex items-center justify-end gap-3">
        <button
          type="button"
          onclick="closeCreateModal()"
          class="px-4 py-2.5 min-h-[44px] rounded-lg text-xs font-semibold text-outline hover:text-on-surface transition-colors">
          Batal
        </button>
        <button
          type="submit"
          class="px-5 py-2.5 min-h-[44px] rounded-lg text-xs font-bold text-black bg-primary hover:bg-primary-container transition-colors">
          Simpan Program & Unggah
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function openCreateModal() {
    const modal = document.getElementById('create-modal');
    if (modal) {
      modal.classList.remove('hidden');
      document.getElementById('modal-nama')?.focus();
    }
  }

  function closeCreateModal() {
    const modal = document.getElementById('create-modal');
    if (modal) {
      modal.classList.add('hidden');
    }
  }

  window.addEventListener('click', function (e) {
    const modal = document.getElementById('create-modal');
    if (e.target === modal) {
      closeCreateModal();
    }
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      closeCreateModal();
    }
  });

  function previewFileInput(input, previewId, metaId) {
    const previewBox = document.getElementById(previewId);
    const metaEl = document.getElementById(metaId);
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
    metaEl.className = 'text-[11px] mt-1.5 font-mono ' + (isTooLarge || !isImage ? 'text-red-300' : 'text-primary');
    metaEl.textContent = `${file.name} (${sizeKb} KB)` + (isTooLarge ? ' - melebihi batas 2048 KB' : (!isImage ? ' - bukan file gambar' : ''));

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

  async function testLiveApi() {
    const box = document.getElementById('live-api-box');
    const content = document.getElementById('api-response-content');
    const badge = document.getElementById('api-status-badge');
    if (!box || !content || !badge) return;

    box.classList.remove('hidden');
    content.textContent = 'Memuat respons dari /api/programs...';

    try {
      const res = await fetch('/api/programs', {
        headers: { 'Accept': 'application/json' }
      });
      badge.textContent = `${res.status} ${res.statusText}`;
      badge.className = res.ok
        ? 'px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-emerald-900/60 text-emerald-300'
        : 'px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-red-900/60 text-red-300';
      const data = await res.json();
      content.textContent = JSON.stringify(data, null, 2);
    } catch (err) {
      badge.textContent = 'Error';
      badge.className = 'px-2 py-0.5 rounded text-[11px] font-mono font-bold bg-red-900/60 text-red-300';
      content.textContent = 'Gagal menghubungi /api/programs: ' + err.message;
    }
  }

  @if($errors->any() && old('from_modal'))
    openCreateModal();
  @endif
</script>
@endpush
