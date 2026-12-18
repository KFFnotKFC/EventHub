
@extends('layouts.app')

@section('title', $event->title . ' — EventHub')

@section('content')

<div class="container py-5">

    <a href="{{ route('participant.events.index') }}"
       class="text-decoration-none text-secondary">

        <i class="bi bi-arrow-left"></i>
        Kembali ke Jelajahi Event

    </a>

    <div class="my-4">

        <span class="badge bg-success fs-6 mb-3">

            Pendaftaran Dibuka

        </span>

        <h1>{{ $event->title }}</h1>

        <p>{{ $event->category->name ?? 'Event' }}</p>

    </div>

    <div class="row g-4">

        <div class="col-lg-7">

            <div class="event-form-card mb-4">

                @if ($event->poster)

                    <img src="{{ asset('storage/' . $event->poster) }}"
                         alt="Poster {{ $event->title }}"
                         class="event-detail-poster mb-4">

                @endif

                <h4>Tentang Event</h4>

                <p class="event-description mb-0">{{ $event->description }}</p>

            </div>

            <div class="event-form-card">

                <h4 class="mb-3">Penyelenggara</h4>

                <p>

                    {{ $event->organizer?->organizerProfile?->organization_name
                        ?? $event->organizer?->name }}

                </p>

                <h4 class="mt-4 mb-3">Target Peserta</h4>

                <div class="d-flex flex-wrap gap-2">

                    @foreach ($event->audiences as $audience)

                        <span class="badge bg-secondary fs-6">

                            {{ ucfirst($audience->participant_type) }}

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
                        <strong>Kuota Peserta</strong>
                        <p>{{ $event->quota }} peserta</p>
                    </div>

                </div>

                <div class="event-info-item">

                    <i class="bi bi-award"></i>

                    <div>
                        <strong>Sertifikat</strong>
                        <p>

                            {{ $event->has_certificate
                                ? 'Tersedia'
                                : 'Tidak tersedia' }}

                        </p>
                    </div>

                </div>

                <hr>

                <p class="mb-1">Harga Tiket</p>

                <h2 class="text-success mb-4">

                    {{ $event->price == 0
                        ? 'Gratis'
                        : 'Rp ' . number_format($event->price, 0, ',', '.') }}

                </h2>

                @error('registration')
    <div class="alert alert-danger">
        {{ $message }}
    </div>
@enderror

<div class="mb-3">
    <i class="bi bi-people-fill text-primary"></i>
    Sisa kuota:
    <strong>{{ $remaining }} peserta</strong>
</div>

@if ($registration)

    <div class="alert alert-info">
        Anda sudah memiliki pendaftaran untuk event ini.
    </div>

    <a href="{{ route('participant.registrations.show', $registration->id) }}"
       class="btn btn-primary btn-lg w-100">
        <i class="bi bi-ticket-perforated"></i>
        Lihat Pendaftaran Saya
    </a>

@elseif ($remaining > 0)

    @if ($event->price > 0)
        <div class="alert alert-warning">
            Event ini membutuhkan pembayaran sebelum tiket
            dapat diterbitkan.
        </div>
    @endif

    <form action="{{ route('participant.events.register', $event->id) }}"
          method="POST"
          onsubmit="return confirm('Apakah Anda yakin ingin mendaftar event ini?')">

        @csrf

        <button type="submit"
                class="btn btn-success btn-lg w-100">
            <i class="bi bi-check-circle"></i>
            Daftar Sekarang
        </button>

    </form>

@else

    <button class="btn btn-secondary btn-lg w-100" disabled>
        Kuota Event Penuh
    </button>

@endif

            </div>

        </div>

    </div>

</div>

@endsection
