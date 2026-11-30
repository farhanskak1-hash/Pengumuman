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
    </header>

    <div
        class="status-banner {{ $isLulus ? 'status-banner--lulus' : 'status-banner--tidak-lulus' }}"
        role="status"
        aria-live="polite"
    >
        <p class="status-label-caption">Status Kelolosan Peserta</p>
        <div class="status-badge-row">
            @if($isLulus)
                <svg class="status-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
            @else
                <svg class="status-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="15" y1="9" x2="9" y2="15"/>
                    <line x1="9" y1="9" x2="15" y2="15"/>
                </svg>
            @endif
            <h2 class="status-heading">{{ $peserta->status }}</h2>
        </div>
    </div>

    <dl class="participant-details" aria-label="Identitas Peserta">
        <div class="detail-row">
            <dt class="detail-term">Nama Lengkap</dt>
            <dd class="detail-value">{{ $peserta->nama }}</dd>
        </div>
        <div class="detail-row">
            <dt class="detail-term">NPM</dt>
            <dd class="detail-value">{{ $peserta->npm }}</dd>
        </div>
        <div class="detail-row">
            <dt class="detail-term">Program Studi</dt>
            <dd class="detail-value">{{ $peserta->program_studi }}</dd>
        </div>
    </dl>

    <div class="status-message-box {{ $isLulus ? 'status-message-box--lulus' : '' }}">
        <p>{{ $keterangan }}</p>
    </div>

    <form method="POST" action="{{ route('hasil.kembali') }}">
        @csrf
        <button type="submit" class="btn btn-secondary">
            KEMBALI KE PENCARIAN
        </button>
    </form>
@endsection
