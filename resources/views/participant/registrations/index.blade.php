@extends('layouts.app')

@section('title', 'Tiket Saya')

@section('content')

<div class="container py-5">

    <a href="{{ url('/dashboard') }}"
       class="text-decoration-none text-secondary">
        <i class="bi bi-arrow-left"></i>
        Kembali ke Dashboard
    </a>

    <div class="d-flex flex-wrap justify-content-between align-items-center my-4 gap-3">

        <div>
            <h1 class="fw-bold">Tiket Saya</h1>
            <p class="text-secondary mb-0">
                Kelola pendaftaran dan tiket kegiatan Anda.
            </p>
        </div>

        <a href="{{ route('participant.events.index') }}"
           class="btn btn-primary">
            <i class="bi bi-search"></i>
            Jelajahi Event
        </a>

    </div>

    @if (session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif

    @php
        $statuses = [
            'confirmed' => ['Terkonfirmasi', 'success'],
            'pending_payment' => ['Menunggu Pembayaran', 'warning'],
            'pending_verification' => ['Menunggu Verifikasi', 'info'],
            'cancelled' => ['Dibatalkan', 'danger'],
        ];
    @endphp

    <div class="row g-4">

        @forelse ($registrations as $registration)

            @php
                $status = $statuses[$registration->status]
                    ?? [$registration->status, 'secondary'];
            @endphp

            <div class="col-md-6 col-lg-4">

                <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">

                    @if ($registration->event->poster)
                        <img
                            src="{{ asset('storage/' . $registration->event->poster) }}"
                            class="card-img-top"
                            style="height: 230px; object-fit: contain; background: #eef2f7;"
                            alt="Poster Event">
                    @endif

                    <div class="card-body p-4">

                        <span class="badge bg-{{ $status[1] }} mb-3">
                            {{ $status[0] }}
                        </span>

                        <h5 class="fw-bold mb-3">
                            {{ $registration->event->title }}
                        </h5>

                        <p class="text-secondary">
                            <i class="bi bi-calendar-event"></i>
                            {{ $registration->event->start_date->format('d/m/Y H:i') }}
                        </p>

                        <p class="text-secondary">
                            <i class="bi bi-geo-alt"></i>
                            {{ $registration->event->location }}
                        </p>

                        <hr>

                        <a href="{{ route('participant.registrations.show', $registration->id) }}"
                           class="btn btn-primary w-100">

                            <i class="bi bi-ticket-perforated"></i>

                            {{ $registration->status === 'confirmed'
                                ? 'Lihat Tiket'
                                : 'Lihat Pendaftaran' }}

                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="empty-event-state text-center py-5">

                    <i class="bi bi-ticket-perforated text-primary"
                       style="font-size: 64px;"></i>

                    <h3 class="fw-bold mt-3">
                        Belum Ada Tiket
                    </h3>

                    <p class="text-secondary">
                        Daftarkan diri Anda pada kegiatan yang tersedia.
                    </p>

                    <a href="{{ route('participant.events.index') }}"
                       class="btn btn-primary">
                        Jelajahi Event
                    </a>

                </div>

            </div>

        @endforelse

    </div>

</div>

@endsection