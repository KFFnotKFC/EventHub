@extends('layouts.app')

@section('title', 'Kelola Pembayaran')

@section('content')

<div class="container py-5">

    <a href="{{ route('organizer.dashboard') }}"
       class="text-decoration-none text-secondary">
        <i class="bi bi-arrow-left"></i>
        Kembali ke Dashboard
    </a>

    <h1 class="fw-bold mt-4">
        Kelola Pembayaran
    </h1>

    <p class="text-secondary mb-4">
        Periksa dan verifikasi pembayaran peserta event Anda.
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

    <div class="row g-3 mb-4">

        <div class="col-6 col-lg-3">
            <div class="stat-card h-100">
                <p>Total Pembayaran</p>
                <h2>{{ $registrations->count() }}</h2>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stat-card h-100">
                <p>Menunggu Verifikasi</p>
                <h2 class="text-warning">
                    {{ $registrations->where('status', 'pending_verification')->count() }}
                </h2>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stat-card h-100">
                <p>Terverifikasi</p>
                <h2 class="text-success">
                    {{ $registrations->where('payment.status', 'verified')->count() }}
                </h2>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="stat-card h-100">
                <p>Ditolak</p>
                <h2 class="text-danger">
                    {{ $registrations->where('payment.status', 'rejected')->count() }}
                </h2>
            </div>
        </div>

    </div>

    <h3 class="fw-bold mb-4">
        Daftar Pembayaran Peserta
    </h3>

    @forelse ($registrations as $registration)

        <div class="card rounded-4 border-0 shadow-sm mb-4">

            <div class="card-body p-4">

                <div class="d-flex flex-wrap justify-content-between gap-3">

                    <h4 class="fw-bold">
                        {{ $registration->event->title }}
                    </h4>

                    @if ($registration->payment->status === 'verified')

                        <span class="badge bg-success align-self-start">
                            Terverifikasi
                        </span>

                    @elseif ($registration->payment->status === 'rejected')

                        <span class="badge bg-danger align-self-start">
                            Ditolak
                        </span>

                    @elseif ($registration->status === 'pending_verification')

                        <span class="badge bg-warning text-dark align-self-start">
                            Menunggu Verifikasi
                        </span>

                    @else

                        <span class="badge bg-secondary align-self-start">
                            Belum Membayar
                        </span>

                    @endif

                </div>

                <hr>

                <div class="row g-3 mb-4">

                    <div class="col-md-6">
                        <strong>Nama Peserta</strong>
                        <p class="text-secondary">
                            {{ $registration->user->name }}
                        </p>
                    </div>

                    <div class="col-md-6">
                        <strong>Jenis Peserta</strong>
                        <p class="text-secondary">
                            {{ ucfirst($registration->user->participant_type) }}
                        </p>
                    </div>

                    <div class="col-md-6">
                        <strong>Email</strong>
                        <p class="text-secondary">
                            {{ $registration->user->email }}
                        </p>
                    </div>

                    <div class="col-md-6">
                        <strong>Nominal Pembayaran</strong>
                        <p class="fw-bold text-success fs-5">
                            Rp {{ number_format($registration->payment->amount, 0, ',', '.') }}
                        </p>
                    </div>

                </div>

                @if ($registration->payment->payment_proof)

                    <a href="{{ route('organizer.payments.proof', $registration->id) }}"
                       class="btn btn-primary mb-4">

                        <i class="bi bi-download"></i>
                        Unduh Bukti Pembayaran

                    </a>

                @endif

                @if ($registration->status === 'pending_verification')

                    <form action="{{ route('organizer.payments.review', $registration->id) }}"
                          method="POST">

                        @csrf
                        @method('PATCH')

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Catatan Verifikasi
                            </label>

                            <textarea
                                name="verification_notes"
                                class="form-control"
                                rows="3"
                                placeholder="Wajib diisi jika pembayaran ditolak"></textarea>

                        </div>

                        <div class="d-flex flex-wrap gap-2">

                            <button type="submit"
                                    name="status"
                                    value="verified"
                                    class="btn btn-success"
                                    onclick="return confirm('Setujui pembayaran ini?')">

                                <i class="bi bi-check-circle"></i>
                                Setujui Pembayaran

                            </button>

                            <button type="submit"
                                    name="status"
                                    value="rejected"
                                    class="btn btn-danger"
                                    onclick="return confirm('Tolak pembayaran ini?')">

                                <i class="bi bi-x-circle"></i>
                                Tolak Pembayaran

                            </button>

                        </div>

                    </form>

                @elseif ($registration->payment->verification_notes)

                    <div class="alert alert-info mb-0">
                        <strong>Catatan Verifikasi:</strong>
                        {{ $registration->payment->verification_notes }}
                    </div>

                @endif

            </div>

        </div>

    @empty

        <div class="empty-event-state text-center py-5">

            <i class="bi bi-wallet2 text-primary"
               style="font-size: 64px;"></i>

            <h3 class="fw-bold mt-3">
                Belum Ada Pembayaran
            </h3>

            <p class="text-secondary">
                Pembayaran peserta akan ditampilkan di sini.
            </p>

        </div>

    @endforelse

</div>

@endsection