
@extends('layouts.app')

@section('title', 'Event Saya — EventHub')

@section('content')

<div class="container py-5">

    <a href="{{ route('organizer.dashboard') }}"
       class="text-decoration-none text-secondary">

        <i class="bi bi-arrow-left"></i>
        Kembali ke Dashboard

    </a>

    <div class="d-flex justify-content-between
                align-items-center flex-wrap gap-3 my-4">

        <div>
            <h1 class="mb-2">Event Saya</h1>
            <p class="mb-0">
                Buat dan kelola seluruh kegiatan organisasi Anda.
            </p>
        </div>

        <a href="{{ route('organizer.events.create') }}"
           class="btn btn-primary organizer-button">

            <i class="bi bi-plus-lg"></i>
            Buat Event

        </a>

    </div>

    @if (session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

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
    @endphp

    <div class="row g-4">

        @forelse ($events as $event)

            @php
                $status = $statuses[$event->status]
                    ?? ['Tidak Diketahui', 'secondary'];
            @endphp

            <div class="col-lg-4 col-md-6">

                <div class="event-management-card">

                    <div class="event-card-cover">

    @if ($event->poster)

        <img src="{{ asset('storage/' . $event->poster) }}"
             alt="Poster {{ $event->title }}"
             class="event-cover-image">

    @else

        <i class="bi bi-calendar-event"></i>

        <span>
            {{ $event->category->name ?? 'Event' }}
        </span>

    @endif

</div>

                    <div class="event-card-body">

                        <span class="badge bg-{{ $status[1] }}
                            {{ in_array($status[1], ['warning', 'info']) ? 'text-dark' : '' }}
                            mb-3">

                            {{ $status[0] }}

                        </span>

                        <h4>{{ $event->title }}</h4>

                        <p class="mb-2">

                            <i class="bi bi-calendar3"></i>

                            {{ $event->start_date->format('d/m/Y H:i') }}

                        </p>

                        <p class="mb-2">

                            <i class="bi bi-geo-alt"></i>

                            {{ $event->location }}

                        </p>

                        <p class="mb-3">

                            <i class="bi bi-people"></i>

                            Kuota: {{ $event->quota }} peserta

                        </p>

                        <strong class="text-success">

                            {{ $event->price == 0
                                ? 'Gratis'
                                : 'Rp ' . number_format($event->price, 0, ',', '.') }}

                        </strong>

                        @if ($event->admin_notes)

                            <div class="alert alert-info mt-3">

                                <strong>Catatan Admin:</strong>

                                <p class="mb-0">
                                    {{ $event->admin_notes }}
                                </p>

                            </div>

                        @endif

                        <hr>

                        <div class="d-flex flex-wrap gap-2">

                            <a href="{{ route('organizer.events.show', $event->id) }}"
                               class="btn btn-outline-secondary">

                                <i class="bi bi-eye"></i>
                                Detail

                            </a>

                            @if (in_array($event->status, ['draft', 'revision']))

                                <a href="{{ route('organizer.events.edit', $event->id) }}"
                                   class="btn btn-primary organizer-button">

                                    <i class="bi bi-pencil"></i>
                                    Edit

                                </a>

                            @endif

                            @if ($event->status === 'draft')

                                <form action="{{ route('organizer.events.destroy', $event->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus draft event ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger">

                                        <i class="bi bi-trash"></i>
                                        Hapus

                                    </button>

                                </form>

                            @endif

                        </div>

                        @if (in_array($event->status, ['draft', 'revision']))

                            <form action="{{ route('organizer.events.submit', $event->id) }}"
                                  method="POST"
                                  class="mt-3"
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

        @empty

            <div class="col-12">

                <div class="empty-event-state">

                    <i class="bi bi-calendar2-plus"></i>

                    <h3>Belum Ada Event</h3>

                    <p>
                        Mulai buat kegiatan pertama organisasi Anda.
                    </p>

                    <a href="{{ route('organizer.events.create') }}"
                       class="btn btn-primary organizer-button">

                        <i class="bi bi-plus-lg"></i>
                        Buat Event Pertama

                    </a>

                </div>

            </div>

        @endforelse

    </div>

    <div class="mt-4">
        {{ $events->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection
