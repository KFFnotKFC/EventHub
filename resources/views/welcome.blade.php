@extends('layouts.app')

@section('title', 'EventHub — Campus Event Platform')

@section('content')

<section class="hero">

    <div class="hero-label">
        <i class="bi bi-stars"></i>
        YOUR CAMPUS, YOUR OPPORTUNITY
    </div>

    <h1>
        Discover. Connect.
        <span class="text-danger">Grow.</span>
    </h1>

    <p>
        Temukan berbagai kegiatan kampus, kembangkan
        potensi diri, dan ciptakan pengalaman baru
        bersama EventHub.
    </p>

</section>

<section class="container pb-5">

    @auth

        <div class="text-center">
            <a href="{{ route('dashboard') }}"
               class="btn btn-primary">
                Kembali ke Dashboard
            </a>
        </div>

    @else

        <div class="text-center mb-4">
            <h2>Pilih Akses Masuk</h2>
            <p>Masuk sesuai dengan jenis akun Anda.</p>
        </div>

        <div class="row g-4">

            <div class="col-lg-4 col-md-6">
                <div class="role-card">

                    <div class="role-icon icon-participant">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>

                    <h3>Peserta</h3>

                    <p>
                        Temukan, daftar, dan ikuti kegiatan
                        kampus sebagai mahasiswa, dosen,
                        staff, atau masyarakat umum.
                    </p>

                    <a href="{{ route('role.login', 'participant') }}"
                       class="btn btn-primary w-100">
                        Masuk sebagai Peserta
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="role-card">

                    <div class="role-icon icon-organizer">
                        <i class="bi bi-calendar-check-fill"></i>
                    </div>

                    <h3>Penyelenggara</h3>

                    <p>
                        Ajukan kegiatan, kelola peserta,
                        verifikasi pembayaran, dan
                        terbitkan sertifikat.
                    </p>

                    <a href="{{ route('role.login', 'organizer') }}"
                       class="btn btn-primary w-100"
                       style="background:#2563eb; border-color:#2563eb;">
                        Masuk sebagai Penyelenggara
                    </a>

                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="role-card">

                    <div class="role-icon icon-admin">
                        <i class="bi bi-shield-lock-fill"></i>
                    </div>

                    <h3>Administrator</h3>

                    <p>
                        Validasi pengajuan kegiatan,
                        kelola pengguna, dan pantau
                        aktivitas EventHub.
                    </p>

                    <a href="{{ route('role.login', 'admin') }}"
                       class="btn btn-dark w-100">
                        Masuk sebagai Admin
                    </a>

                </div>
            </div>

        </div>

    @endauth

</section>

@endsection
