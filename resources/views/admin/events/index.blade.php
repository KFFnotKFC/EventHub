
@extends('layouts.app')

@section('title', 'Pengajuan Event — EventHub')

@section('content')

<div class="container py-5">

    <a href="{{ route('admin.dashboard') }}"
       class="text-decoration-none text-secondary">

        <i class="bi bi-arrow-left"></i>
        Kembali ke Dashboard

    </a>

    <div class="my-4">

        <h1>Pengajuan Event</h1>

        <p>Periksa, tinjau, dan publikasikan kegiatan kampus.</p>

    </div>

    @if (session('success'))

        <div class="alert alert-success">

            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}

        </div>

    @endif

    @if ($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <!-- Statistik -->

    <div class="row g-3 mb-4">

        <div class="col-md-3 col-6">

            <div class="stat-card">

                <p>Menunggu Persetujuan</p>

                <h2 class="text-warning">

                    {{ $events->where('status', 'pending')->count() }}

                </h2>

            </div>

        </div>

        <div class="col-md-3 col-6">

            <div class="stat-card">

                <p>Disetujui</p>

                <h2 class="text-success">

                    {{ $events->where('status', 'approved')->count() }}

                </h2>

            </div>

        </div>

        <div class="col-md-3 col-6">

            <div class="stat-card">

                <p>Dipublikasikan</p>

                <h2 class="text-primary">

                    {{ $events->where('status', 'published')->count() }}

                </h2>

            </div>

        </div>

        <div class="col-md-3 col-6">

            <div class="stat-card">

                <p>Ditolak</p>

                <h2 class="text-danger">

                    {{ $events->where('status', 'rejected')->count() }}

                </h2>

            </div>

        </div>

    </div>

    @php
        $statuses = [
            'pending' => ['Menunggu Persetujuan', 'warning'],
            'revision' => ['Perlu Revisi', 'info'],
            'approved' => ['Disetujui', 'success'],
            'rejected' => ['Ditolak', 'danger'],
            'published' => ['Dipublikasikan', 'primary'],
            'completed' => ['Selesai', 'success'],
            'cancelled' => ['Dibatalkan', 'dark'],
        ];
    @endphp

    <h3 class="mb-4">Daftar Pengajuan Event</h3>

    @forelse ($events as $event)

        @php
            $status = $statuses[$event->status]
                ?? ['Tidak Diketahui', 'secondary'];
        @endphp

        <div class="event-form-card mb-4">

            <div class="row g-4">

                <!-- Poster -->

                <div class="col-lg-4">

                    @if ($event->poster)

                        <img src="{{ asset('storage/' . $event->poster) }}"
                             class="event-detail-poster"
                             alt="Poster {{ $event->title }}">

                    @else

                        <div class="poster-preview">

                            <i class="bi bi-image"></i>

                            <span>Tidak ada poster</span>

                        </div>

                    @endif

                </div>

                <!-- Informasi Event -->

                <div class="col-lg-8">

                    <span class="badge bg-{{ $status[1] }}
                        {{ in_array($status[1], ['warning', 'info']) ? 'text-dark' : '' }}
                        mb-3 fs-6">

                        {{ $status[0] }}

                    </span>

                    <h2>{{ $event->title }}</h2>

                    <p>

                        {{ $event->category->name ?? 'Event' }}

                    </p>

                    <hr>

                    <div class="row g-3">

                        <div class="col-md-6">

                            <strong>Penyelenggara</strong>

                            <p>

                                {{ $event->organizer?->organizerProfile?->organization_name
                                    ?? $event->organizer?->name }}

                            </p>

                        </div>

                        <div class="col-md-6">

                            <strong>Lokasi</strong>

                            <p>{{ $event->location }}</p>

                        </div>

                        <div class="col-md-6">

                            <strong>Waktu Mulai</strong>

                            <p>{{ $event->start_date->format('d/m/Y H:i') }}</p>

                        </div>

                        <div class="col-md-6">

                            <strong>Waktu Selesai</strong>

                            <p>{{ $event->end_date->format('d/m/Y H:i') }}</p>

                        </div>

                        <div class="col-md-6">

                            <strong>Batas Pendaftaran</strong>

                            <p>{{ $event->registration_deadline->format('d/m/Y H:i') }}</p>

                        </div>

                        <div class="col-md-6">

                            <strong>Kuota</strong>

                            <p>{{ $event->quota }} peserta</p>

                        </div>

                        <div class="col-md-6">

                            <strong>Harga Tiket</strong>

                            <p class="text-success fw-semibold">

                                {{ $event->price == 0
                                    ? 'Gratis'
                                    : 'Rp ' . number_format($event->price, 0, ',', '.') }}

                            </p>

                        </div>

                        <div class="col-md-6">

                            <strong>Sertifikat</strong>

                            <p>

                                {{ $event->has_certificate
                                    ? 'Tersedia'
                                    : 'Tidak tersedia' }}

                            </p>

                        </div>

                    </div>

                    <strong>Target Peserta</strong>

                    <div class="d-flex flex-wrap gap-2 mt-2 mb-4">

                        @foreach ($event->audiences as $audience)

                            <span class="badge bg-secondary fs-6">

                                {{ ucfirst($audience->participant_type) }}

                            </span>

                        @endforeach

                    </div>

                    <strong>Deskripsi Event</strong>

                    <p class="event-description mt-2">{{ $event->description }}</p>

                    <hr>

                    <!-- Catatan admin -->

                    @if ($event->admin_notes)

                        <div class="alert alert-info">

                            <strong>Catatan Administrator</strong>

                            <p class="mb-0">

                                {{ $event->admin_notes }}

                            </p>

                        </div>

                    @endif

                    <!-- Review Event -->

                    @if ($event->status === 'pending')

                        <form action="{{ route('admin.events.review', $event->id) }}"
                              method="POST">

                            @csrf
                            @method('PATCH')

                            <div class="mb-3">

                                <label for="notes-{{ $event->id }}"
                                       class="form-label">

                                    Catatan Administrator

                                </label>

                                <textarea name="admin_notes"
                                          id="notes-{{ $event->id }}"
                                          class="form-control"
                                          rows="3"
                                          maxlength="2000"
                                          placeholder="Wajib diisi jika meminta revisi atau menolak event"></textarea>

                            </div>

                            <div class="d-flex flex-wrap gap-2">

                                <button type="submit"
                                        name="status"
                                        value="approved"
                                        class="btn btn-success"
                                        onclick="return confirm('Setujui event ini?')">

                                    <i class="bi bi-check-lg"></i>
                                    Setujui

                                </button>

                                <button type="submit"
                                        name="status"
                                        value="revision"
                                        class="btn btn-warning"
                                        onclick="return confirm('Kembalikan event untuk revisi?')">

                                    <i class="bi bi-pencil"></i>
                                    Minta Revisi

                                </button>

                                <button type="submit"
                                        name="status"
                                        value="rejected"
                                        class="btn btn-danger"
                                        onclick="return confirm('Tolak event ini?')">

                                    <i class="bi bi-x-lg"></i>
                                    Tolak

                                </button>

                            </div>

                        </form>

                    @elseif ($event->status === 'approved')

                        <div class="alert alert-success">

                            Event telah disetujui dan siap dipublikasikan.

                        </div>

                        <form action="{{ route('admin.events.publish', $event->id) }}"
                              method="POST"
                              onsubmit="return confirm('Publikasikan event ini?')">

                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                    class="btn btn-primary">

                                <i class="bi bi-megaphone-fill"></i>
                                Publikasikan Event

                            </button>

                        </form>

                    @elseif ($event->status === 'published')

                        <div class="alert alert-success mb-0">

                            <i class="bi bi-check-circle-fill"></i>

                            Event telah dipublikasikan.

                        </div>

                    @else

                        <div class="alert alert-secondary mb-0">

                            Pengajuan sudah diproses.

                        </div>

                    @endif

                </div>

            </div>

        </div>

    @empty

        <div class="empty-event-state">

            <i class="bi bi-calendar2-check"></i>

            <h3>Belum Ada Pengajuan Event</h3>

            <p>Event yang diajukan penyelenggara akan muncul di sini.</p>

        </div>

    @endforelse

</div>

@endsection
