
@extends('layouts.app')

@section('title', $event->title . ' — EventHub')

@section('content')

@php
    $statuses = [
        'draft' => ['Draft', 'secondary'],
        'pending' => ['Menunggu Persetujuan', 'warning'],
        'revision' => ['Perlu Revisi', 'info'],
        'approved' => ['Disetujui', 'success'],
        'rejected' => ['Ditolak', 'danger'],
        'published' => ['Dipublikasikan', 'primary'],
        'completed' => ['Selesai', 'success'],
        'cancelled' => ['Dibatalkan', 'dark'],
    ];

    $status = $statuses[$event->status]
        ?? ['Tidak Diketahui', 'secondary'];
@endphp

<div class="container py-5">

    <a href="{{ route('organizer.events.index') }}"
       class="text-decoration-none text-secondary">

        <i class="bi bi-arrow-left"></i>
        Kembali ke Event Saya

    </a>

    <div class="my-4">

        <span class="badge bg-{{ $status[1] }}
            {{ in_array($status[1], ['warning', 'info']) ? 'text-dark' : '' }}
            mb-3">

            {{ $status[0] }}

        </span>

        <h1>{{ $event->title }}</h1>

        <p>{{ $event->category->name ?? 'Event' }}</p>

    </div>

    @if ($event->admin_notes)

        <div class="alert alert-info">

            <strong>Catatan Administrator:</strong>

            <p class="mb-0">
                {{ $event->admin_notes }}
            </p>

        </div>

    @endif

    <div class="row g-4">

        <div class="col-lg-7">

            <div class="event-form-card mb-4">

                @if ($event->poster)

                    <img src="{{ asset('storage/' . $event->poster) }}"
                         class="event-detail-poster mb-4"
                         alt="Poster {{ $event->title }}">

                @endif

                <h4>Deskripsi Event</h4>

                <p class="event-description mb-0">{{ $event->description }}</p>

            </div>

            <div class="event-form-card">

                <h4 class="mb-3">Target Peserta</h4>

                <div class="d-flex flex-wrap gap-2">

                    @foreach ($event->audiences as $audience)

                        <span class="badge bg-primary fs-6 p-2">

                            {{ $audience->participant_type === 'umum'
                                ? 'Masyarakat Umum'
                                : ucfirst($audience->participant_type) }}

                        </span>

                    @endforeach

                </div>

            </div>

        </div>

        <div class="col-lg-5">

            <div class="event-form-card">

                <h4 class="mb-4">Informasi Kegiatan</h4>

                <div class="event-info-item">

                    <i class="bi bi-geo-alt"></i>

                    <div>
                        <strong>Lokasi</strong>
                        <p>{{ $event->location }}</p>
                    </div>

                </div>

                <div class="event-info-item">

                    <i class="bi bi-calendar-event"></i>

                    <div>
                        <strong>Waktu Mulai</strong>
                        <p>{{ $event->start_date->format('d/m/Y H:i') }}</p>
                    </div>

                </div>

                <div class="event-info-item">

                    <i class="bi bi-calendar-check"></i>

                    <div>
                        <strong>Waktu Selesai</strong>
                        <p>{{ $event->end_date->format('d/m/Y H:i') }}</p>
                    </div>

                </div>

                <div class="event-info-item">

                    <i class="bi bi-hourglass-split"></i>

                    <div>
                        <strong>Batas Pendaftaran</strong>
                        <p>{{ $event->registration_deadline->format('d/m/Y H:i') }}</p>
                    </div>

                </div>

                <div class="event-info-item">

                    <i class="bi bi-people"></i>

                    <div>
                        <strong>Kuota</strong>
                        <p>{{ $event->quota }} peserta</p>
                    </div>

                </div>

                <div class="event-info-item">

                    <i class="bi bi-award"></i>

                    <div>
                        <strong>Sertifikat</strong>
                        <p>{{ $event->has_certificate ? 'Tersedia' : 'Tidak tersedia' }}</p>
                    </div>

                </div>

                <hr>

                <p class="mb-1">Harga Tiket</p>

                <h2 class="text-success mb-4">

                    {{ $event->price == 0
                        ? 'Gratis'
                        : 'Rp ' . number_format($event->price, 0, ',', '.') }}

                </h2>

                @if (in_array($event->status, ['draft', 'revision']))

                    <a href="{{ route('organizer.events.edit', $event->id) }}"
                       class="btn btn-primary organizer-button w-100 mb-3">

                        <i class="bi bi-pencil"></i>
                        Edit Event

                    </a>

                    <form action="{{ route('organizer.events.submit', $event->id) }}"
                          method="POST"
                          onsubmit="return confirm('Ajukan event kepada administrator?')">

                        @csrf
                        @method('PATCH')

                        <button class="btn btn-success w-100">

                            <i class="bi bi-send"></i>
                            Ajukan Event

                        </button>

                    </form>

                @endif

            </div>

        </div>

    </div>

</div>
@if (in_array($event->status, ['published', 'completed']))

    <div class="card border-0 shadow-sm rounded-4 mt-4">

        <div class="card-body p-4">

            <h4 class="fw-bold">
                <i class="bi bi-people-fill text-primary"></i>
                Manajemen Peserta
            </h4>

            <p class="text-secondary">
                Lihat daftar peserta terkonfirmasi dan
                kelola kehadiran kegiatan.
            </p>

            <a href="{{ route('organizer.registrations.index', $event->id) }}"
               class="btn btn-primary">

                <i class="bi bi-people"></i>
                Kelola Peserta

            </a>

        </div>

    </div>

@endif

@endsection
