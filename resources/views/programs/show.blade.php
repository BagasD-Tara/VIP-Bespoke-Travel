@extends('layouts.app')

@section('title', $program->nama . ' | VIP Bespoke Travel')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

  <div class="flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('programs.index') }}" class="inline-flex items-center gap-2 min-h-[44px] text-xs font-semibold tracking-wider uppercase text-outline hover:text-primary transition-colors">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
      </svg>
      <span>Kembali ke Programs Ledger</span>
    </a>

    <div class="flex items-center gap-2">
      <a href="{{ route('programs.edit', $program->id) }}" class="inline-flex items-center px-4 py-2.5 min-h-[44px] rounded-lg text-xs font-semibold text-black bg-primary hover:bg-primary-container transition-colors">
        Edit Program
      </a>
      <form action="{{ route('programs.destroy', $program->id) }}" method="POST" onsubmit="return confirm('Hapus program {{ addslashes($program->nama) }} beserta gambarnya?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="inline-flex items-center px-4 py-2.5 min-h-[44px] rounded-lg text-xs font-semibold text-red-300 hover:text-white bg-red-950/40 hover:bg-red-800 border border-red-900/60 transition-colors">
          Hapus
        </button>
      </form>
    </div>
  </div>

  <article class="bg-surface rounded-2xl border border-outline-variant/30 overflow-hidden">
    <div class="bg-surface-low border-b border-outline-variant/25">
      @if($program->image)
        <img
          src="{{ asset('storage/' . $program->image) }}"
          alt="{{ $program->nama }}"
          width="960"
          height="540"
          fetchpriority="high"
          class="w-full aspect-video object-cover">
      @else
        <div class="w-full aspect-video flex flex-col items-center justify-center p-8 text-center bg-surface-container/60">
          <p class="font-serif-luxury text-xl text-on-surface">Belum ada gambar untuk program ini</p>
          <p class="text-xs text-outline mt-1.5 max-w-md">
            Unggah gambar melalui halaman Edit Program agar visual ekspedisi tampil di katalog.
          </p>
          <a href="{{ route('programs.edit', $program->id) }}" class="mt-4 inline-flex items-center px-4 py-2.5 min-h-[44px] rounded-lg text-xs font-semibold text-primary bg-primary/10 hover:bg-primary/20 border border-primary/35 transition-colors">
            Unggah Gambar Sekarang
          </a>
        </div>
      @endif
    </div>

    <div class="p-6 sm:p-8 space-y-6">
      <div class="flex flex-wrap items-center justify-between gap-2 text-xs font-mono text-outline">
        <span>Program ID #{{ $program->id }}</span>
        <span>Diperbarui {{ $program->updated_at ? $program->updated_at->format('d M Y, H:i') : '-' }}</span>
      </div>

      <h1 class="font-serif-luxury text-3xl sm:text-4xl text-on-surface font-normal leading-tight">
        {{ $program->nama }}
      </h1>

      <p class="text-sm text-on-surface-variant leading-relaxed">
        {{ $program->deskripsi }}
      </p>

      <div class="p-4 rounded-xl bg-surface-container border border-outline-variant/30 space-y-2 text-xs font-mono">
        <div class="text-outline">Referensi File Storage</div>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
          <span class="text-on-surface-variant">Kolom database (programs.image):</span>
          <span class="text-primary break-all">{{ $program->image ?? 'null' }}</span>
        </div>
        @if($program->image)
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
            <span class="text-on-surface-variant">URL publik (asset):</span>
            <a href="{{ asset('storage/' . $program->image) }}" target="_blank" rel="noopener" class="text-primary hover:underline break-all">
              {{ asset('storage/' . $program->image) }}
            </a>
          </div>
        @endif
      </div>
    </div>
  </article>

</div>
@endsection

