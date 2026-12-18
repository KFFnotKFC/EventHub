
@extends('layouts.app')

@section('title', 'Registrasi Penyelenggara — EventHub')

@section('content')

<div class="register-wrapper">

    <div class="register-card organizer-register">

        <a href="{{ route('role.login', 'organizer') }}"
           class="text-decoration-none text-secondary">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Login
        </a>

        <div class="text-center my-4">

            <div class="role-icon icon-organizer">
                <i class="bi bi-calendar-check-fill"></i>
            </div>

            <h2>Daftar Penyelenggara</h2>

            <p>Ajukan dan kelola kegiatan kampus bersama EventHub.</p>

        </div>

        <div class="alert alert-info">
            <i class="bi bi-info-circle-fill"></i>
            Akun penyelenggara harus diverifikasi oleh administrator
            sebelum dapat mengajukan kegiatan.
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.organizer.submit') }}"
              method="POST">

            @csrf

            <h5 class="section-heading">
                Informasi Organisasi
            </h5>

            <div class="mb-3">

                <label for="organization_name" class="form-label">
                    Nama Organisasi
                </label>

                <input type="text"
                       id="organization_name"
                       name="organization_name"
                       class="form-control"
                       value="{{ old('organization_name') }}"
                       placeholder="Nama UKM, komunitas, atau perusahaan"
                       required>

            </div>

            <div class="mb-3">

                <label for="organization_type" class="form-label">
                    Jenis Penyelenggara
                </label>

                <select name="organization_type"
                        id="organization_type"
                        class="form-select"
                        required>

                    <option value="">Pilih jenis organisasi</option>

                    <option value="internal"
                        @selected(old('organization_type') === 'internal')>
                        Internal Kampus
                    </option>

                    <option value="external"
                        @selected(old('organization_type') === 'external')>
                        Eksternal Kampus
                    </option>

                </select>

            </div>

            <div class="mb-4">

                <label for="description" class="form-label">
                    Deskripsi Organisasi
                </label>

                <textarea id="description"
                          name="description"
                          class="form-control"
                          rows="4"
                          placeholder="Jelaskan organisasi Anda"
                          required>{{ old('description') }}</textarea>

            </div>

            <h5 class="section-heading">
                Informasi Penanggung Jawab
            </h5>

            <div class="mb-3">

                <label for="name" class="form-label">
                    Nama Penanggung Jawab
                </label>

                <input type="text"
                       id="name"
                       name="name"
                       class="form-control"
                       value="{{ old('name') }}"
                       placeholder="Masukkan nama lengkap"
                       required>

            </div>

            <div class="mb-3">

                <label for="email" class="form-label">
                    Alamat Email
                </label>

                <input type="email"
                       id="email"
                       name="email"
                       class="form-control"
                       value="{{ old('email') }}"
                       placeholder="nama@email.com"
                       required>

            </div>

            <div class="mb-4">

                <label for="phone" class="form-label">
                    Nomor Telepon
                </label>

                <input type="tel"
                       id="phone"
                       name="phone"
                       class="form-control"
                       value="{{ old('phone') }}"
                       placeholder="08xxxxxxxxxx"
                       required>

            </div>

            <h5 class="section-heading">
                Keamanan Akun
            </h5>

            <div class="mb-3">

                <label for="password" class="form-label">
                    Password
                </label>

                <input type="password"
                       id="password"
                       name="password"
                       class="form-control"
                       placeholder="Minimal 8 karakter"
                       minlength="8"
                       autocomplete="new-password"
                       required>

            </div>

            <div class="mb-4">

                <label for="password_confirmation" class="form-label">
                    Konfirmasi Password
                </label>

                <input type="password"
                       id="password_confirmation"
                       name="password_confirmation"
                       class="form-control"
                       placeholder="Masukkan ulang password"
                       autocomplete="new-password"
                       required>

            </div>

            <button type="submit"
                    class="btn btn-primary w-100 organizer-button">

                Daftar sebagai Penyelenggara
                <i class="bi bi-arrow-right"></i>

            </button>

        </form>

        <p class="text-center mt-4 mb-0">

            Sudah memiliki akun?

            <a href="{{ route('role.login', 'organizer') }}"
               class="text-primary fw-semibold text-decoration-none">
                Masuk
            </a>

        </p>

    </div>

</div>

@endsection
