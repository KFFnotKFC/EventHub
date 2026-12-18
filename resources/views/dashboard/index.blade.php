@extends('layouts.app')

@section('title', 'Dashboard — EventHub')

@section('content')

@php
    $user = auth()->user();
@endphp

<div class="container py-5">

    @if ($user->role === 'admin')

        <div class="dashboard-banner mb-4"
             style="background:#991b1b;">

            <h1>Dashboard Administrator</h1>

            <p>
                Selamat datang, {{ $user->name }}.
                Kelola kegiatan dan aktivitas EventHub.
            </p>

        </div>

        @php
            $stats = [
                ['Total Event', 'bi-calendar-event'],
                ['Pengajuan Event', 'bi-hourglass-split'],
                ['Total Pengguna', 'bi-people'],
                ['Transaksi', 'bi-wallet2'],
            ];
        @endphp

    @elseif ($user->role === 'organizer')

        <div class="dashboard-banner mb-4"
             style="background:#1d4ed8;">

            <h1>Dashboard Penyelenggara</h1>

            <p>
                Selamat datang, {{ $user->name }}.
                Kelola kegiatan dan peserta Anda.
            </p>

        </div>

        @php
            $stats = [
                ['Event Saya', 'bi-calendar-check'],
                ['Menunggu Persetujuan', 'bi-hourglass'],
                ['Total Peserta', 'bi-people'],
                ['Event Selesai', 'bi-check-circle'],
            ];
        @endphp

    @else

        <div class="dashboard-banner mb-4"
             style="background:#b91c1c;">

            <span class="badge bg-light text-dark mb-3">
                {{ ucfirst($user->participant_type ?? 'umum') }}
            </span>

            <h1>Halo, {{ $user->name }}!</h1>

            <p>
                Temukan kesempatan dan pengalaman baru
                melalui berbagai kegiatan kampus.
            </p>

        </div>

        @php
            $stats = [
                ['Event Terdaftar', 'bi-calendar-event'],
                ['Tiket Saya', 'bi-ticket-perforated'],
                ['Sertifikat Saya', 'bi-award'],
            ];

            if ($user->participant_type === 'dosen') {
                $stats[] = [
                    'Pengembangan Profesional',
                    'bi-journal-bookmark'
                ];
            }
        @endphp

    @endif

    @if ($user->role === 'admin')

    <div class="mb-4">

        <a href="{{ route('admin.organizers.index') }}"
           class="btn btn-primary">

            <i class="bi bi-people-fill"></i>
            Kelola Penyelenggara

        </a>

    </div>

@endif

    <h3 class="mb-4">Ringkasan Aktivitas</h3>

    <div class="row g-4">

        @foreach ($stats as $stat)

            <div class="col-lg-3 col-md-6">

                <div class="stat-card">

                    <i class="bi {{ $stat[1] }}"></i>

                    <h2>—</h2>

                    <p class="mb-0">{{ $stat[0] }}</p>

                </div>

            </div>

        @endforeach

    </div>

    <div class="stat-card mt-4">

        <h4>Informasi Akun</h4>

        <hr>

        <p>
            <strong>Nama:</strong>
            {{ $user->name }}
        </p>

        <p>
            <strong>Email:</strong>
            {{ $user->email }}
        </p>

        <p>
            <strong>Role:</strong>
            {{ ucfirst($user->role) }}
        </p>

        @if ($user->role === 'participant')

            <p>
                <strong>Kategori Peserta:</strong>
                {{ ucfirst($user->participant_type ?? 'umum') }}
            </p>

        @endif

    </div>

</div>

@endsection
