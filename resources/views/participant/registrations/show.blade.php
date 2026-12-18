@extends('layouts.app')

@section('title', 'Detail Tiket')

@section('content')

<style>
    .ticket-header {
        background: linear-gradient(135deg, #991b1b, #dc2626);
        color: white;
        padding: 30px;
    }

    .ticket-code {
        background: #f1f5f9;
        border: 2px dashed #94a3b8;
        border-radius: 12px;
        padding: 20px;
        overflow-wrap: anywhere;
    }

    @media print {
        body * {
            visibility: hidden;
        }

        #event-ticket,
        #event-ticket * {
            visibility: visible;
        }

        #event-ticket {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            box-shadow: none !important;
        }
    }
</style>

<div class="container py-5" style="max-width: 800px;">

    <a href="{{ route('participant.registrations.index') }}"
       class="text-secondary text-decoration-none">
        <i class="bi bi-arrow-left"></i>
        Kembali ke Tiket Saya
    </a>

    <h1 class="fw-bold my-4">
        Detail Pendaftaran
    </h1>

    @if (session('success'))
    <div class="alert alert-success">
        <i class="bi bi-check-circle-fill"></i>
        {{ session('success') }}
    </div>
@endif

    @if ($registration->status === 'confirmed')

        <div id="event-ticket"
             class="card border-0 rounded-4 shadow-sm overflow-hidden">

            <div class="ticket-header">

                <div class="fw-bold fs-4 mb-3">
                    <i class="bi bi-calendar-event"></i>
                    EventHub.
                </div>

                <span class="badge bg-light text-dark mb-3">
                    E-TICKET
                </span>

                <h2 class="fw-bold">
                    {{ $registration->event->title }}
                </h2>

                <p class="mb-0 text-white">
                    Campus Event Management System
                </p>

            </div>

            <div class="card-body p-4">

                <div class="alert alert-success">
                    <i class="bi bi-check-circle-fill"></i>
                    Pendaftaran Terkonfirmasi
                </div>

                <div class="row g-4">

                    <div class="col-md-6">
                        <small class="text-secondary">
                            Nama Peserta
                        </small>
                        <div class="fw-bold fs-5">
                            {{ $registration->user->name }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-secondary">
                            Jenis Peserta
                        </small>
                        <div class="fw-bold fs-5">
                            {{ ucfirst($registration->user->participant_type) }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-secondary">
                            Tanggal dan Waktu
                        </small>
                        <div class="fw-semibold">
                            {{ $registration->event->start_date->format('d/m/Y H:i') }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-secondary">
                            Lokasi
                        </small>
                        <div class="fw-semibold">
                            {{ $registration->event->location }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-secondary">
                            Penyelenggara
                        </small>
                        <div class="fw-semibold">
                            {{ $registration->event->organizer->organizerProfile->organization_name ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-secondary">
                            Harga Tiket
                        </small>
                        <div class="fw-semibold text-success">
                            {{ $registration->event->price > 0
                                ? 'Rp ' . number_format($registration->event->price, 0, ',', '.')
                                : 'Gratis' }}
                        </div>
                    </div>

                </div>

                <hr class="my-4">

                <div class="ticket-code text-center">

                    <small class="text-secondary">
                        Kode Pendaftaran
                    </small>

                    <h5 class="fw-bold mt-2">
                        {{ $registration->registration_code }}
                    </h5>

                </div>

                <p class="text-secondary text-center mt-4 mb-0">
                    Tunjukkan tiket ini kepada penyelenggara
                    saat menghadiri kegiatan.
                </p>

            </div>

        </div>

        <button onclick="window.print()"
                class="btn btn-primary btn-lg w-100 mt-4">
            <i class="bi bi-printer"></i>
            Cetak / Simpan Tiket PDF
        </button>

    @else

        <div class="card border-0 rounded-4 shadow-sm">

            <div class="card-body p-4">

                <h3 class="fw-bold">
                    {{ $registration->event->title }}
                </h3>

                @if ($registration->status === 'pending_payment')

                    <div class="alert alert-warning mt-3">
    <i class="bi bi-clock-history"></i>
    Pendaftaran berhasil. Silakan selesaikan
    pembayaran untuk mendapatkan tiket.
</div>

@if ($registration->payment->verification_notes)
    <div class="alert alert-danger">
        <strong>Catatan Penyelenggara:</strong>
        <p class="mb-0">
            {{ $registration->payment->verification_notes }}
        </p>
    </div>
@endif

<div class="bg-light rounded-3 p-4 my-4">

    <p class="text-secondary mb-1">
        Total Pembayaran
    </p>

    <h2 class="fw-bold text-success">
        Rp {{ number_format(
            $registration->payment->amount,
            0, ',', '.'
        ) }}
    </h2>

    <hr>

    <h5 class="fw-bold">
        Instruksi Pembayaran
    </h5>

    <div class="alert alert-info mb-0">
        Pembayaran ini merupakan simulasi untuk
        kebutuhan akademik EventHub.
        Tidak perlu melakukan transfer uang sungguhan.
    </div>

</div>

<form action="{{ route('participant.payments.store', $registration->id) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <div class="mb-4">

        <label class="form-label fw-semibold">
            Upload Bukti Pembayaran
        </label>

        <input type="file"
               name="payment_proof"
               class="form-control form-control-lg
               @error('payment_proof') is-invalid @enderror"
               accept=".jpg,.jpeg,.png,.pdf"
               required>

        <div class="form-text">
            Format JPG, JPEG, PNG, atau PDF.
            Maksimal 2 MB.
        </div>

        @error('payment_proof')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>

    <button type="submit"
            class="btn btn-success btn-lg w-100"
            onclick="return confirm('Kirim bukti pembayaran?')">

        <i class="bi bi-cloud-arrow-up"></i>
        Kirim Bukti Pembayaran

    </button>

</form>

<hr>

                @elseif ($registration->status === 'pending_verification')

                    <div class="alert alert-info mt-3">
                        Pembayaran sedang menunggu verifikasi.
                    </div>

                @else

                    <div class="alert alert-danger mt-3">
                        Pendaftaran telah dibatalkan.
                    </div>

                @endif

                <p class="text-secondary mb-0">
                    Tiket hanya tersedia setelah pendaftaran
                    terkonfirmasi.
                </p>

            </div>

        </div>

    @endif

</div>

@endsection