
@extends('layouts.app')

@section('title', 'Buat Event — EventHub')

@section('content')

<div class="container py-5">

    <a href="{{ route('organizer.events.index') }}"
       class="text-decoration-none text-secondary">

        <i class="bi bi-arrow-left"></i>
        Kembali ke Event Saya

    </a>

    <div class="my-4">

        <h1>Buat Event Baru</h1>

        <p>
            Lengkapi informasi kegiatan sebelum diajukan
            kepada administrator.
        </p>

    </div>

    <div class="alert alert-info">

        <i class="bi bi-info-circle-fill"></i>

        Event baru akan disimpan sebagai draft.
        Anda dapat memeriksa dan mengeditnya sebelum mengajukan event.

    </div>

    @if ($errors->any())

        <div class="alert alert-danger">

            <strong>Periksa kembali formulir Anda.</strong>

            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>

    @endif

    <form action="{{ route('organizer.events.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        @include('organizer.events.form')

        <div class="d-flex flex-wrap gap-3 mt-4">

            <button type="submit"
                    class="btn btn-primary organizer-button">

                <i class="bi bi-floppy"></i>
                Simpan Draft

            </button>

            <a href="{{ route('organizer.events.index') }}"
               class="btn btn-outline-secondary">

                Batal

            </a>

        </div>

    </form>

</div>

@endsection
