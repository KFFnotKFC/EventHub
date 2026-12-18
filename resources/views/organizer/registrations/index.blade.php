@extends('layouts.app')

@section('title', 'Kelola Peserta')

@section('content')

<div class="container py-5">

    <a href="{{ route('organizer.events.show', $event->id) }}"
       class="text-decoration-none text-secondary">
        <i class="bi bi-arrow-left"></i>
        Kembali ke Detail Event
    </a>

    <h1 class="fw-bold mt-4">Kelola Peserta</h1>

    <p class="text-secondary fs-5 mb-4">
        {{ $event->title }}
    </p>

    @if (session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @php
        $attendanceOpen = $event->status === 'published'
            && now()->gte($event->start_date);

        $eventEnded = now()->gte($event->end_date);
    @endphp

    <div class="row g-3 mb-4">

        <div class="col-6 col-lg-3">
            <div class="stat-card h-100">
                <p>Total Peserta</p>
                <h2>{{ $registrations->count() }}</h2>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stat-card h-100">
                <p>Hadir</p>
                <h2 class="text-success">
                    {{ $registrations->where('attendance_status', 'present')->count() }}
                </h2>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stat-card h-100">
                <p>Belum Dipresensi</p>
                <h2 class="text-warning">
                    {{ $registrations->where('attendance_status', 'pending')->count() }}
                </h2>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stat-card h-100">
                <p>Tidak Hadir</p>
                <h2 class="text-danger">
                    {{ $registrations->where('attendance_status', 'absent')->count() }}
                </h2>
            </div>
        </div>

    </div>

    @if ($event->status === 'completed')

        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill"></i>
            Event telah selesai. Data kehadiran tidak dapat diubah.
        </div>

    @elseif (!$attendanceOpen)

        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i>
            Presensi hanya dapat dilakukan pada event yang
            dipublikasikan dan sudah dimulai.
        </div>

    @else

        <div class="alert alert-success">
            <i class="bi bi-check-circle"></i>
            Presensi dibuka. Silakan periksa kehadiran peserta.
        </div>

    @endif

    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body p-4">

        @if ($event->status === 'published' && $eventEnded)

    <div class="alert alert-warning mb-4">

        <h5 class="fw-bold">
            <i class="bi bi-award"></i>
            Penyelesaian Event
        </h5>

        <p>
            Pastikan seluruh kehadiran peserta sudah diperiksa.
            Pendaftaran yang belum membayar akan dibatalkan.
        </p>

        @if ($event->has_certificate)

            <p>
                Sertifikat akan diterbitkan secara otomatis
                untuk peserta yang berstatus hadir.
            </p>

        @endif

        <form action="{{ route('organizer.events.complete', $event->id) }}"
              method="POST"
              onsubmit="return confirm('Selesaikan event ini? Presensi tidak dapat diubah setelah event selesai.')">

            @csrf
            @method('PATCH')

            <button type="submit"
                    class="btn btn-success btn-lg">

                <i class="bi bi-check-circle-fill"></i>

                {{ $event->has_certificate
                    ? 'Selesaikan Event & Terbitkan Sertifikat'
                    : 'Selesaikan Event' }}

            </button>

        </form>

    </div>

@endif
            <h3 class="fw-bold mb-4">
                Daftar Peserta Terkonfirmasi
            </h3>

            @if ($registrations->isEmpty())

                <div class="text-center py-5">

                    <i class="bi bi-people text-primary"
                       style="font-size: 64px;"></i>

                    <h4 class="fw-bold mt-3">
                        Belum Ada Peserta
                    </h4>

                    <p class="text-secondary">
                        Peserta yang telah terkonfirmasi
                        akan ditampilkan di sini.
                    </p>

                </div>

            @else

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>No.</th>
                                <th>Nama Peserta</th>
                                <th>Jenis Peserta</th>
                                <th>Kode Tiket</th>
                                <th>Kehadiran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($registrations as $registration)

                                <tr>

                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <strong>
                                            {{ $registration->user->name }}
                                        </strong>

                                        <div class="text-secondary small">
                                            {{ $registration->user->email }}
                                        </div>
                                    </td>

                                    <td>
                                        {{ ucfirst($registration->user->participant_type) }}
                                    </td>

                                    <td>
                                        <span class="fw-semibold"
                                              style="overflow-wrap: anywhere;">
                                            {{ $registration->registration_code }}
                                        </span>
                                    </td>

                                    <td>

                                        @if ($registration->attendance_status === 'present')

                                            <span class="badge bg-success">
                                                Hadir
                                            </span>

                                        @elseif ($registration->attendance_status === 'absent')

                                            <span class="badge bg-danger">
                                                Tidak Hadir
                                            </span>

                                        @else

                                            <span class="badge bg-warning text-dark">
                                                Belum Dipresensi
                                            </span>

                                        @endif

                                    </td>

                                    <td>

                                        @if ($attendanceOpen)

                                            <form
                                                action="{{ route('organizer.registrations.attendance', $registration->id) }}"
                                                method="POST"
                                                class="d-flex flex-wrap gap-2">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        name="attendance_status"
                                                        value="present"
                                                        class="btn btn-success">

                                                    <i class="bi bi-check-circle"></i>
                                                    Hadir

                                                </button>

                                                @if ($eventEnded)

                                                    <button type="submit"
                                                            name="attendance_status"
                                                            value="absent"
                                                            class="btn btn-danger">

                                                        <i class="bi bi-x-circle"></i>
                                                        Tidak Hadir

                                                    </button>

                                                @endif

                                                @if ($registration->attendance_status !== 'pending')

                                                    <button type="submit"
                                                            name="attendance_status"
                                                            value="pending"
                                                            class="btn btn-outline-secondary">

                                                        Reset

                                                    </button>

                                                @endif

                                            </form>

                                        @else

                                            <span class="text-secondary">
                                                Presensi ditutup
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

        </div>

    </div>

</div>

@endsection