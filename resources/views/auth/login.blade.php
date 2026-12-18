@extends('layouts.app')

@php
    $settings = [
        'participant' => [
            'title' => 'Peserta',
            'icon' => 'bi-mortarboard-fill',
            'color' => '#dc2626',
            'description' => 'Masuk untuk menemukan kegiatan kampus.',
        ],
        'organizer' => [
            'title' => 'Penyelenggara',
            'icon' => 'bi-calendar-check-fill',
            'color' => '#2563eb',
            'description' => 'Masuk untuk mengelola kegiatan Anda.',
        ],
        'admin' => [
            'title' => 'Administrator',
            'icon' => 'bi-shield-lock-fill',
            'color' => '#334155',
            'description' => 'Akses khusus administrator kampus.',
        ],
    ];

    $config = $settings[$role];
@endphp

@section('title', 'Login ' . $config['title'] . ' — EventHub')

@section('content')

<div class="login-wrapper">

    <div class="login-card"
         style="border-top: 6px solid {{ $config['color'] }};">

        <a href="{{ route('home') }}"
           class="text-decoration-none text-secondary">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

        <div class="text-center my-4">

            <div class="role-icon icon-{{ $role }}">
                <i class="bi {{ $config['icon'] }}"></i>
            </div>

            <h2>Login {{ $config['title'] }}</h2>

            <p>{{ $config['description'] }}</p>

        </div>

        @if (session('success'))
    <div class="alert alert-success">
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

        <form action="{{ route('role.login.submit', $role) }}"
              method="POST">

            @csrf

            <div class="mb-3">

                <label for="email" class="form-label">
                    Alamat Email
                </label>

                <input type="email"
                       id="email"
                       name="email"
                       class="form-control"
                       placeholder="Masukkan email Anda"
                       value="{{ old('email') }}"
                       autocomplete="email"
                       required>

            </div>

            <div class="mb-4">

                <label for="password" class="form-label">
                    Password
                </label>

                <div class="input-group">

                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control"
                           placeholder="Masukkan password"
                           autocomplete="current-password"
                           required>

                    <button type="button"
                            class="btn btn-outline-secondary"
                            id="togglePassword"
                            aria-label="Tampilkan password">

                        <i class="bi bi-eye" id="eyeIcon"></i>

                    </button>

                </div>

            </div>

            <button type="submit"
                    class="btn w-100 text-white"
                    style="background: {{ $config['color'] }};">

                Masuk
                <i class="bi bi-arrow-right"></i>

            </button>

        </form>
       @if ($role === 'participant')

    <p class="text-center mt-4 mb-0">
        Belum memiliki akun?

        <a href="{{ route('register.participant') }}"
           class="text-danger fw-semibold text-decoration-none">
            Daftar Sekarang
        </a>
    </p>

@elseif ($role === 'organizer')

    <p class="text-center mt-4 mb-0">
        Belum memiliki akun?

        <a href="{{ route('register.organizer') }}"
           class="text-primary fw-semibold text-decoration-none">
            Daftar Penyelenggara
        </a>
    </p>

@endif

    </div>

</div>

@endsection

@push('scripts')
<script>
    const toggle = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');

    toggle.addEventListener('click', function () {

        const hidden = password.type === 'password';

        password.type = hidden ? 'text' : 'password';

        icon.className = hidden
            ? 'bi bi-eye-slash'
            : 'bi bi-eye';

        toggle.setAttribute(
            'aria-label',
            hidden ? 'Sembunyikan password' : 'Tampilkan password'
        );

    });
</script>
@endpush
