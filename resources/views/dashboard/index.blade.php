@extends('layouts.app')

@section('title', 'Dashboard — EventHub')

@section('content')

<div class="container py-5">

    {{-- BANNER DASHBOARD --}}

    <div class="dashboard-banner mb-4"
         style="background: {{ $banner['color'] }};">

        @if ($user->role === 'participant')

            <span class="badge bg-light text-dark mb-3 fs-6">
                {{ ucfirst($user->participant_type ?? 'umum') }}
            </span>

        @endif

        <h1 class="text-white fw-bold">
            {{ $banner['title'] }}
        </h1>

        <p class="text-white">
            Selamat datang, {{ $user->name }}.
        </p>

        <p class="text-white mb-0">
            {{ $banner['description'] }}
        </p>

    </div>

    {{-- DASHBOARD ADMINISTRATOR --}}

    @if ($user->role === 'admin')

        <div class="d-flex flex-wrap gap-2 mb-4">

            <a href="{{ route('admin.organizers.index') }}"
               class="btn btn-primary">

                <i class="bi bi-people-fill"></i>
                Kelola Penyelenggara

                @if ($pendingOrganizers > 0)

                    <span class="badge bg-light text-dark ms-1">
                        {{ $pendingOrganizers }}
                    </span>

                @endif

            </a>

            <a href="{{ route('admin.events.index') }}"
               class="btn btn-primary">

                <i class="bi bi-calendar-check"></i>
                Pengajuan Event

            </a>

        </div>

    {{-- DASHBOARD PENYELENGGARA --}}

    @elseif ($user->role === 'organizer')

        @php
            $profile = $user->organizerProfile;
            $status = $profile?->verification_status ?? 'pending';
        @endphp

        <div class="card border-0 shadow-sm rounded-4 mb-4">

            <div class="card-body p-4">

                <h4 class="fw-bold">
                    <i class="bi bi-building text-primary"></i>
                    Informasi Organisasi
                </h4>

                <p class="fs-5 fw-semibold">
                    {{ $profile?->organization_name ?? 'Profil belum tersedia' }}
                </p>

                @if ($status === 'verified')

                    <div class="alert alert-success mb-0">

                        <i class="bi bi-check-circle-fill"></i>
                        <strong>Organisasi Terverifikasi</strong>

                        <p class="mb-0 mt-2">
                            Anda dapat mengajukan dan mengelola kegiatan.
                        </p>

                    </div>

                @elseif ($status === 'rejected')

                    <div class="alert alert-danger mb-0">

                        <i class="bi bi-x-circle-fill"></i>
                        <strong>Verifikasi Ditolak</strong>

                        <p class="mb-0 mt-2">
                            Silakan hubungi administrator.
                        </p>

                    </div>

                @else

                    <div class="alert alert-warning mb-0">

                        <i class="bi bi-hourglass-split"></i>
                        <strong>Menunggu Verifikasi</strong>

                        <p class="mb-0 mt-2">
                            Organisasi Anda sedang diperiksa administrator.
                        </p>

                    </div>

                @endif

            </div>

        </div>

        @if ($status === 'verified')

            <div class="d-flex flex-wrap gap-2 mb-4">

                <a href="{{ route('organizer.events.index') }}"
                   class="btn btn-primary organizer-button">

                    <i class="bi bi-calendar-event"></i>
                    Event Saya

                </a>

                <a href="{{ route('organizer.payments.index') }}"
                   class="btn btn-primary organizer-button">

                    <i class="bi bi-wallet2"></i>
                    Kelola Pembayaran

                    @if ($pendingPayments > 0)

                        <span class="badge bg-light text-dark ms-1">
                            {{ $pendingPayments }}
                        </span>

                    @endif

                </a>

                <a href="{{ route('organizer.events.create') }}"
                   class="btn btn-success">

                    <i class="bi bi-plus-circle"></i>
                    Buat Event

                </a>

            </div>

        @endif

    {{-- DASHBOARD PESERTA --}}

    @else

        <div class="d-flex flex-wrap gap-2 mb-4">

            <a href="{{ route('participant.events.index') }}"
               class="btn btn-primary">

                <i class="bi bi-compass"></i>
                Jelajahi Event

            </a>

            <a href="{{ route('participant.registrations.index') }}"
               class="btn btn-primary">

                <i class="bi bi-ticket-perforated"></i>
                Tiket Saya

            </a>

            <a href="{{ route('participant.certificates.index') }}"
               class="btn btn-success">

                <i class="bi bi-award"></i>
                Sertifikat Saya

            </a>

        </div>

    @endif

    {{-- STATISTIK DINAMIS --}}

    <h3 class="fw-bold mb-4">
        Ringkasan Aktivitas
    </h3>

    <div class="row g-4 mb-5">

        @foreach ($stats as $stat)

            <div class="col-6 col-lg-3">

                <div class="stat-card h-100">

                    <i class="bi {{ $stat[1] }}"
                       style="color: {{ $banner['color'] }};"></i>

                    <h2 class="fw-bold">
                        {{ number_format($stat[2], 0, ',', '.') }}
                    </h2>

                    <p class="mb-0">
                        {{ $stat[0] }}
                    </p>

                </div>

            </div>

        @endforeach

    </div>

    {{-- REKOMENDASI EVENT PESERTA --}}

    @if ($user->role === 'participant')

        <div class="d-flex flex-wrap gap-2
                    justify-content-between
                    align-items-center mb-4">

            <h3 class="fw-bold mb-0">
                {{ $banner['recommendation_title'] }}
            </h3>

            <a href="{{ route('participant.events.index') }}"
               class="btn btn-outline-secondary">

                Lihat Semua Event
                <i class="bi bi-arrow-right"></i>

            </a>

        </div>

        <div class="row g-4 mb-5">

            @forelse ($recommendedEvents as $event)

                <div class="col-md-6 col-lg-4">

                    <div class="card border-0 shadow-sm
                                rounded-4 overflow-hidden h-100">

                        @if ($event->poster)

                            <img
                                src="{{ asset('storage/' . $event->poster) }}"
                                alt="{{ $event->title }}"
                                class="card-img-top"
                                style="height:220px; object-fit:contain;
                                       background:#eef2f7;">

                        @else

                            <div class="text-center p-5 text-white"
                                 style="background:{{ $banner['color'] }};">

                                <i class="bi bi-calendar-event"
                                   style="font-size:56px;"></i>

                            </div>

                        @endif

                        <div class="card-body p-4">

                            <span class="badge bg-secondary mb-3">
                                {{ $event->category?->name ?? 'Event' }}
                            </span>

                            <h5 class="fw-bold">
                                {{ $event->title }}
                            </h5>

                            <p class="text-secondary mt-3">

                                <i class="bi bi-calendar-event"></i>

                                {{ $event->start_date->format('d/m/Y H:i') }}

                            </p>

                            <p class="text-secondary">

                                <i class="bi bi-geo-alt"></i>
                                {{ $event->location }}

                            </p>

                            <p class="text-success fw-bold">

                                {{ $event->price > 0
                                    ? 'Rp ' . number_format($event->price, 0, ',', '.')
                                    : 'Gratis' }}

                            </p>

                            <hr>

                            <a href="{{ route('participant.events.show', $event->id) }}"
                               class="btn btn-primary w-100">

                                Lihat Detail Event
                                <i class="bi bi-arrow-right"></i>

                            </a>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="empty-event-state text-center py-5">

                        <i class="bi bi-calendar-check text-primary"
                           style="font-size:56px;"></i>

                        <h4 class="fw-bold mt-3">
                            Belum Ada Event Baru
                        </h4>

                        <p class="text-secondary">
                            Nantikan kegiatan berikutnya yang sesuai
                            dengan kategori peserta Anda.
                        </p>

                        <a href="{{ route('participant.events.index') }}"
                           class="btn btn-primary">

                            Jelajahi Event

                        </a>

                    </div>

                </div>

            @endforelse

        </div>

    @endif

    {{-- INFORMASI AKUN --}}

    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body p-4">

            <h4 class="fw-bold">

                <i class="bi bi-person-circle text-primary"></i>
                Informasi Akun

            </h4>

            <hr>

            <div class="row g-3">

                <div class="col-md-6">

                    <strong>Nama</strong>

                    <p class="text-secondary mb-0">
                        {{ $user->name }}
                    </p>

                </div>

                <div class="col-md-6">

                    <strong>Email</strong>

                    <p class="text-secondary mb-0">
                        {{ $user->email }}
                    </p>

                </div>

                <div class="col-md-6">

                    <strong>Role</strong>

                    <p class="text-secondary mb-0">
                        {{ ucfirst($user->role) }}
                    </p>

                </div>

                @if ($user->role === 'participant')

                    <div class="col-md-6">

                        <strong>Kategori Peserta</strong>

                        <p class="text-secondary mb-0">
                            {{ ucfirst($user->participant_type ?? 'umum') }}
                        </p>

                    </div>

                @endif

            </div>

        </div>

    </div>

</div>

@endsection