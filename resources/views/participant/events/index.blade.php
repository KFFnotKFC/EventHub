
@extends('layouts.app')

@section('title', 'Jelajahi Event — EventHub')

@section('content')

<div class="container py-5">

    <a href="{{ route('participant.dashboard') }}"
       class="text-decoration-none text-secondary">

        <i class="bi bi-arrow-left"></i>
        Kembali ke Dashboard

    </a>

    <div class="participant-hero my-4">

        <span class="badge bg-light text-dark mb-3 fs-6">

            {{ ucfirst(auth()->user()->participant_type) }}

        </span>

        <h1>Discover. Connect. Grow.</h1>

        <p>

            Temukan kegiatan kampus yang sesuai
            dengan minat dan potensi Anda.

        </p>

    </div>

    <h2 class="mb-4">Jelajahi Event</h2>

    <!-- Pencarian dan filter -->

    <div class="event-form-card mb-4">

        <div class="row g-3">

            <div class="col-lg-6">

                <label for="search" class="form-label">
                    Cari Event
                </label>

                <div class="input-group">

                    <span class="input-group-text bg-white">

                        <i class="bi bi-search"></i>

                    </span>

                    <input type="search"
                           id="search"
                           class="form-control"
                           placeholder="Cari nama atau lokasi event..."
                           maxlength="255">

                </div>

            </div>

            <div class="col-lg-3 col-md-6">

                <label for="category" class="form-label">
                    Kategori
                </label>

                <select id="category" class="form-select">

                    <option value="">Semua Kategori</option>

                    @foreach ($categories as $category)

                        <option value="{{ $category->id }}">

                            {{ $category->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="col-lg-3 col-md-6">

                <label for="price" class="form-label">
                    Harga
                </label>

                <select id="price" class="form-select">

                    <option value="">Semua Harga</option>
                    <option value="free">Gratis</option>
                    <option value="paid">Berbayar</option>

                </select>

            </div>

        </div>

        <button type="button"
                id="resetFilter"
                class="btn btn-outline-secondary mt-3">

            <i class="bi bi-arrow-counterclockwise"></i>
            Reset Filter

        </button>

    </div>

    <!-- Status pencarian -->

    <div class="d-flex justify-content-between
                align-items-center mb-3">

        <h4 class="mb-0">Event Mendatang</h4>

        <span id="eventCount"
              class="text-secondary"
              aria-live="polite">

            Memuat event...

        </span>

    </div>

    <!-- Hasil AJAX -->

    <div id="eventList"
         class="row g-4"
         aria-busy="true">

    </div>

</div>

<!-- Template kartu event -->

<template id="eventTemplate">

    <div class="col-lg-4 col-md-6">

        <div class="event-management-card">

            <div class="catalog-cover">

                <img class="catalog-image d-none"
                     alt="Poster event">

                <div class="catalog-placeholder">

                    <i class="bi bi-calendar-event"></i>

                </div>

            </div>

            <div class="event-card-body">

                <div class="d-flex flex-wrap gap-2 mb-3">

                    <span class="badge bg-secondary event-category"></span>

                    <span class="badge bg-success event-price"></span>

                    <span class="badge bg-info text-dark
                                 event-certificate d-none">

                        E-Sertifikat

                    </span>

                </div>

                <h4 class="event-title"></h4>

                <p class="mb-2">

                    <i class="bi bi-calendar3"></i>

                    <span class="event-date"></span>

                </p>

                <p class="mb-2">

                    <i class="bi bi-geo-alt"></i>

                    <span class="event-location"></span>

                </p>

                <p class="mb-3">

                    <i class="bi bi-people"></i>

                    <span class="event-quota"></span>

                </p>

                <hr>

                <a class="btn btn-primary w-100 event-detail">

                    Lihat Detail
                    <i class="bi bi-arrow-right"></i>

                </a>

            </div>

        </div>

    </div>

</template>

@endsection

@push('scripts')

<script>

    const search = document.getElementById('search');
    const category = document.getElementById('category');
    const price = document.getElementById('price');

    const eventList = document.getElementById('eventList');
    const eventCount = document.getElementById('eventCount');
    const template = document.getElementById('eventTemplate');

    const endpoint = @json(route('participant.events.data'));

    let debounceTimer;
    let activeRequest;

    function showMessage(message, iconName) {

        const column = document.createElement('div');
        column.className = 'col-12';

        const wrapper = document.createElement('div');
        wrapper.className = 'empty-event-state';

        const icon = document.createElement('i');
        icon.className = 'bi ' + iconName;

        const heading = document.createElement('h4');
        heading.textContent = message;

        wrapper.append(icon, heading);
        column.appendChild(wrapper);

        eventList.replaceChildren(column);
    }

    async function loadEvents() {

        // Membatalkan request sebelumnya jika masih berjalan
        if (activeRequest) {
            activeRequest.abort();
        }

        const controller = new AbortController();
        activeRequest = controller;

        const params = new URLSearchParams({
            search: search.value.trim(),
            category: category.value,
            price: price.value
        });

        eventCount.textContent = 'Memuat event...';

        eventList.setAttribute('aria-busy', 'true');

        try {

            // AJAX request ke Laravel
            const response = await fetch(
                endpoint + '?' + params.toString(),
                {
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: controller.signal
                }
            );

            if (!response.ok || response.redirected) {
                throw new Error('Gagal mengambil data event');
            }

            // Mengubah respons menjadi objek JSON
            const data = await response.json();

            if (activeRequest !== controller) return;

            eventList.replaceChildren();

            eventCount.textContent =
                data.total + ' event ditemukan';

            if (data.events.length === 0) {

                showMessage(
                    'Tidak ada event yang ditemukan',
                    'bi-calendar-x'
                );

                return;
            }

            data.events.forEach(event => {

                const card = template.content.cloneNode(true);

                card.querySelector('.event-title').textContent =
                    event.title;

                card.querySelector('.event-category').textContent =
                    event.category;

                card.querySelector('.event-price').textContent =
                    event.price_label;

                card.querySelector('.event-date').textContent =
                    event.start_date;

                card.querySelector('.event-location').textContent =
                    event.location;

                card.querySelector('.event-quota').textContent =
                    'Kuota: ' + event.quota + ' peserta';

                card.querySelector('.event-detail').href =
                    event.detail_url;

                if (event.has_certificate) {

                    card.querySelector('.event-certificate')
                        .classList.remove('d-none');

                }

                if (event.poster) {

                    const image =
                        card.querySelector('.catalog-image');

                    const placeholder =
                        card.querySelector('.catalog-placeholder');

                    image.src = event.poster;
                    image.alt = 'Poster ' + event.title;

                    image.classList.remove('d-none');

                    placeholder.classList.add('d-none');

                    image.addEventListener('error', function () {

                        image.classList.add('d-none');

                        placeholder.classList.remove('d-none');

                    }, { once: true });
                }

                eventList.appendChild(card);

            });

        } catch (error) {

            if (error.name === 'AbortError') return;

            if (activeRequest !== controller) return;

            eventCount.textContent = 'Gagal memuat event';

            showMessage(
                'Gagal mengambil data event. Silakan refresh halaman.',
                'bi-exclamation-circle'
            );

            console.error(error);

        } finally {

            if (activeRequest === controller) {

                eventList.setAttribute('aria-busy', 'false');

            }
        }
    }

    // Pencarian dinamis dengan jeda 350 milidetik
    search.addEventListener('input', function () {

        clearTimeout(debounceTimer);

        if (activeRequest) {
            activeRequest.abort();
        }

        debounceTimer = setTimeout(loadEvents, 350);

    });

    // Filter kategori dan harga
    category.addEventListener('change', function () {

        clearTimeout(debounceTimer);

        loadEvents();

    });

    price.addEventListener('change', function () {

        clearTimeout(debounceTimer);

        loadEvents();

    });

    // Reset pencarian dan filter
    document.getElementById('resetFilter')
        .addEventListener('click', function () {

            clearTimeout(debounceTimer);

            search.value = '';
            category.value = '';
            price.value = '';

            loadEvents();

        });

    // Mengambil data saat halaman pertama dibuka
    loadEvents();

</script>

@endpush
