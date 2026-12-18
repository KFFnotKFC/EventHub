@extends('layouts.app')

@section('title', 'Sertifikat Saya')

@section('content')

<div class="container py-5">

    <a href="{{ route('participant.dashboard') }}"
       class="text-decoration-none text-secondary">

        <i class="bi bi-arrow-left"></i>
        Kembali ke Dashboard

    </a>

    <h1 class="fw-bold mt-4">Sertifikat Saya</h1>

    <p class="text-secondary mb-4">
        Lihat dan unduh sertifikat kegiatan yang telah Anda ikuti.
    </p>

    <div class="row g-4">

        @forelse ($certificates as $certificate)

            <div class="col-md-6 col-lg-4">

                <div class="card border-0 shadow-sm rounded-4
                            overflow-hidden h-100">

                    <div class="text-center p-5"
                         style="background: linear-gradient(135deg, #fff8e1, #f5deb3);">

                        <i class="bi bi-award-fill"
                           style="font-size: 72px; color: #b8860b;"></i>

                        <h5 class="fw-bold mt-3">
                            Certificate of Participation
                        </h5>

                    </div>

                    <div class="card-body p-4">

                        <span class="badge bg-success mb-3">
                            <i class="bi bi-patch-check"></i>
                            Tersedia
                        </span>

                        <h5 class="fw-bold">
                            {{ $certificate->registration->event->title }}
                        </h5>

                        <p class="text-secondary mt-3 mb-1">
                            Nomor Sertifikat
                        </p>

                        <p class="fw-semibold">
                            {{ $certificate->certificate_number }}
                        </p>

                        <p class="text-secondary">
                            <i class="bi bi-calendar-check"></i>
                            Diterbitkan:
                            {{ $certificate->issued_at->format('d/m/Y') }}
                        </p>

                        <hr>

                        <a href="{{ route('participant.certificates.download', $certificate->id) }}"
                           class="btn btn-success w-100">

                            <i class="bi bi-download"></i>
                            Unduh Sertifikat PDF

                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="empty-event-state text-center py-5">

                    <i class="bi bi-award text-primary"
                       style="font-size: 72px;"></i>

                    <h3 class="fw-bold mt-3">
                        Belum Ada Sertifikat
                    </h3>

                    <p class="text-secondary">
                        Sertifikat tersedia setelah Anda menghadiri
                        kegiatan yang menyediakan sertifikat dan
                        kegiatan tersebut telah diselesaikan.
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