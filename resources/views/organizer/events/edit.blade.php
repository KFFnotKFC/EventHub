
@extends('layouts.app')

@section('title', 'Edit Event — EventHub')

@section('content')

<div class="container py-5">

    <a href="{{ route('organizer.events.index') }}"
       class="text-decoration-none text-secondary">

        <i class="bi bi-arrow-left"></i>
        Kembali ke Event Saya

    </a>

    <div class="my-4">

        <h1>Edit Event</h1>

        <p>Perbarui informasi kegiatan {{ $event->title }}.</p>

    </div>

    @if ($event->admin_notes)

        <div class="alert alert-warning">

            <strong>Catatan Administrator</strong>

            <p class="mb-0 mt-2">
                {{ $event->admin_notes }}
            </p>

        </div>

    @endif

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

    <form action="{{ route('organizer.events.update', $event->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        @include('organizer.events.form')

        <div class="d-flex flex-wrap gap-3 mt-4">

            <button type="submit"
                    class="btn btn-primary organizer-button">

                <i class="bi bi-floppy"></i>
                Simpan Perubahan

            </button>

            <a href="{{ route('organizer.events.index') }}"
               class="btn btn-outline-secondary">

                Batal

            </a>

        </div>

    </form>

</div>

@endsection
