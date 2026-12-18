
@extends('layouts.app')

@section('title', 'Registrasi Peserta — EventHub')

@section('content')

<div class="register-wrapper">

    <div class="register-card">

        <a href="{{ route('role.login', 'participant') }}"
           class="text-decoration-none text-secondary">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Login
        </a>

        <div class="text-center my-4">

            <div class="role-icon icon-participant">
                <i class="bi bi-mortarboard-fill"></i>
            </div>

            <h2>Buat Akun EventHub</h2>

            <p>Temukan dan ikuti berbagai kegiatan kampus.</p>

        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Registrasi belum berhasil.</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.participant.submit') }}"
              method="POST">

            @csrf

            <div class="mb-4">

                <label for="participant_type" class="form-label">
                    Daftar Sebagai
                </label>

                <select name="participant_type"
                        id="participant_type"
                        class="form-select"
                        required>

                    <option value="">Pilih kategori peserta</option>

                    @foreach ([
                        'mahasiswa' => 'Mahasiswa',
                        'dosen' => 'Dosen',
                        'staff' => 'Staff Kampus',
                        'umum' => 'Masyarakat Umum'
                    ] as $value => $label)

                        <option value="{{ $value }}"
                            @selected(old('participant_type') === $value)>
                            {{ $label }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-3">

                <label for="name" class="form-label">
                    Nama Lengkap
                </label>

                <input type="text"
                       id="name"
                       name="name"
                       class="form-control"
                       value="{{ old('name') }}"
                       placeholder="Masukkan nama lengkap"
                       required>

            </div>

            <div class="mb-3" id="identityGroup">

                <label for="identity_number"
                       id="identityLabel"
                       class="form-label">
                    Nomor Identitas
                </label>

                <input type="text"
                       id="identity_number"
                       name="identity_number"
                       class="form-control"
                       value="{{ old('identity_number') }}"
                       placeholder="Masukkan nomor identitas">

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

            <div class="mb-3">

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

                <label for="password_confirmation"
                       class="form-label">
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
                    class="btn btn-primary w-100">

                Daftar Sekarang
                <i class="bi bi-arrow-right"></i>

            </button>

        </form>

        <p class="text-center mt-4 mb-0">

            Sudah memiliki akun?

            <a href="{{ route('role.login', 'participant') }}"
               class="text-danger fw-semibold text-decoration-none">
                Masuk
            </a>

        </p>

    </div>

</div>

@endsection

@push('scripts')

<script>
    const participantType = document.getElementById('participant_type');
    const identityGroup = document.getElementById('identityGroup');
    const identityLabel = document.getElementById('identityLabel');
    const identityInput = document.getElementById('identity_number');

    function updateIdentity() {

        const type = participantType.value;

        const labels = {
            mahasiswa: 'Nomor Induk Mahasiswa (NIM)',
            dosen: 'Nomor Identitas Dosen',
            staff: 'Nomor Identitas Pegawai'
        };

        if (!type || type === 'umum') {

            identityGroup.style.display = 'none';
            identityInput.required = false;
            identityInput.disabled = true;

        } else {

            identityGroup.style.display = 'block';
            identityLabel.textContent = labels[type];
            identityInput.required = true;
            identityInput.disabled = false;

        }
    }

    participantType.addEventListener('change', updateIdentity);

    updateIdentity();
</script>

@endpush
