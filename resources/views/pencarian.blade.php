@extends('layouts.app')

@section('content')
    <header class="brand-header">
        <div class="brand-logo-wrap">
            <img
                src="{{ asset('images/mpk.png') }}"
                alt="Logo Resmi UKM MAPAKTI UPS Tegal"
                class="brand-logo"
                width="96"
                height="96"
            >
        </div>
        <p class="brand-eyebrow">
            <span>{{ config('pengumuman.organisasi') }}</span><br>
            <span>{{ strtoupper(config('pengumuman.institusi')) }}</span>
        </p>
        <h1 id="judul-pengumuman" class="page-title">
            Hasil Seleksi<br>
            DIKLATSAR Ke-XXVII UKM MAPAKTI
        </h1>
        <p class="page-instruction">
            Masukkan Nomor Pokok Mahasiswa (NPM) Anda pada kolom di bawah ini untuk melihat status kelolosan seleksi.
        </p>
    </header>

    <form method="POST" action="{{ route('pencarian.cari') }}" class="search-form" novalidate>
        @csrf

        <div class="form-group">
            <label for="npm" class="form-label">Nomor Pokok Mahasiswa (NPM)</label>
            <input
                id="npm"
                name="npm"
                type="text"
                inputmode="numeric"
                maxlength="{{ config('pengumuman.npm_max_length', 30) }}"
                autocomplete="off"
                value="{{ old('npm') }}"
                placeholder="Contoh: 240101001"
                class="form-input @error('npm') is-invalid @enderror"
                aria-describedby="npm-hint @if($errors->has('npm') || isset($rateLimitMessage) || session('system_error') || session('session_expired')) pesan-status @endif"
                @if($errors->has('npm')) aria-invalid="true" @endif
                autofocus
            >
            <p id="npm-hint" class="form-hint">
                Hanya angka 0&ndash;9, maksimal {{ config('pengumuman.npm_max_length', 30) }} digit.
            </p>
        </div>

        <button type="submit" class="btn btn-primary">
            CARI HASIL
        </button>
    </form>

    @if(isset($rateLimitMessage))
        <div id="pesan-status" class="alert alert-error" role="alert" aria-live="polite">
            <svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <span>{{ $rateLimitMessage }}</span>
        </div>
    @elseif(session('system_error'))
        <div id="pesan-status" class="alert alert-error" role="alert" aria-live="polite">
            <svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <span>{{ session('system_error') }}</span>
        </div>
    @elseif($errors->has('npm'))
        <div id="pesan-status" class="alert alert-error" role="alert" aria-live="polite">
            <svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <span>{{ $errors->first('npm') }}</span>
        </div>
    @elseif(session('session_expired'))
        <div id="pesan-status" class="alert alert-warning" role="alert" aria-live="polite">
            <svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/>
                <polyline points="12 6 12 12 16 14"/>
            </svg>
            <span>{{ session('session_expired') }}</span>
        </div>
    @endif
@endsection
