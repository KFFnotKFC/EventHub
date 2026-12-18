
@extends('layouts.app')

@section('title', 'Kelola Penyelenggara — EventHub')

@section('content')

<div class="container py-5">

    <a href="{{ route('admin.dashboard') }}"
       class="text-decoration-none text-secondary">

        <i class="bi bi-arrow-left"></i>
        Kembali ke Dashboard

    </a>

    <div class="mt-4 mb-4">

        <h1>Kelola Penyelenggara</h1>

        <p>Periksa dan verifikasi organisasi yang terdaftar di EventHub.</p>

    </div>

    @if (session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="row g-3 mb-4">

        <div class="col-md-3 col-6">
            <div class="stat-card">
                <p>Total Penyelenggara</p>
                <h2>{{ $organizers->count() }}</h2>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="stat-card">
                <p>Menunggu Verifikasi</p>
                <h2 class="text-warning">
                    {{ $organizers->where('verification_status', 'pending')->count() }}
                </h2>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="stat-card">
                <p>Terverifikasi</p>
                <h2 class="text-success">
                    {{ $organizers->where('verification_status', 'verified')->count() }}
                </h2>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="stat-card">
                <p>Ditolak</p>
                <h2 class="text-danger">
                    {{ $organizers->where('verification_status', 'rejected')->count() }}
                </h2>
            </div>
        </div>

    </div>

    <h3 class="mb-3">Daftar Penyelenggara</h3>

    <div class="row g-4">

        @forelse ($organizers as $organizer)

            <div class="col-lg-6">

                <div class="stat-card">

                    <div class="d-flex justify-content-between
                                align-items-start gap-3 flex-wrap mb-3">

                        <h4 class="mb-0">
                            {{ $organizer->organization_name }}
                        </h4>

                        @if ($organizer->verification_status === 'pending')

                            <span class="badge bg-warning text-dark">
                                Menunggu Verifikasi
                            </span>

                        @elseif ($organizer->verification_status === 'verified')

                            <span class="badge bg-success">
                                Terverifikasi
                            </span>

                        @else

                            <span class="badge bg-danger">
                                Ditolak
                            </span>

                        @endif

                    </div>

                    <p>

                        <i class="bi bi-building"></i>

                        {{ $organizer->organization_type === 'internal'
                            ? 'Internal Kampus'
                            : 'Eksternal Kampus' }}

                    </p>

                    <hr>

                    <p>
                        <strong>Penanggung Jawab:</strong><br>
                        {{ $organizer->contact_person }}
                    </p>

                    <p>
                        <strong>Email:</strong><br>
                        {{ $organizer->email }}
                    </p>

                    <p>
                        <strong>Nomor Telepon:</strong><br>
                        {{ $organizer->contact_phone }}
                    </p>

                    <p>
                        <strong>Deskripsi Organisasi:</strong><br>
                        {{ $organizer->description }}
                    </p>

                    @if ($organizer->verification_status === 'pending')

                        <div class="d-flex flex-wrap gap-2 mt-4">

                            <form action="{{ route('admin.organizers.verify', $organizer->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Setujui penyelenggara ini?')">

                                @csrf
                                @method('PATCH')

                                <input type="hidden"
                                       name="status"
                                       value="verified">

                                <button type="submit"
                                        class="btn btn-success">

                                    <i class="bi bi-check-lg"></i>
                                    Setujui

                                </button>

                            </form>

                            <form action="{{ route('admin.organizers.verify', $organizer->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Tolak penyelenggara ini?')">

                                @csrf
                                @method('PATCH')

                                <input type="hidden"
                                       name="status"
                                       value="rejected">

                                <button type="submit"
                                        class="btn btn-danger">

                                    <i class="bi bi-x-lg"></i>
                                    Tolak

                                </button>

                            </form>

                        </div>

                    @else

                        <div class="alert alert-secondary mb-0 mt-3">
                            Pengajuan sudah diproses.
                        </div>

                    @endif

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="stat-card text-center">

                    <h4>Belum Ada Penyelenggara</h4>

                    <p>Organisasi yang mendaftar akan muncul di sini.</p>

                </div>

            </div>

        @endforelse

    </div>

</div>

@endsection
