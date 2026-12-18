
@php
    $event = $event ?? null;

    $selectedAudiences = old(
        'audiences',
        $event ? $event->audiences->pluck('participant_type')->toArray() : []
    );
@endphp

<div class="row g-4">

    <div class="col-lg-8">

        <!-- Informasi utama -->

        <div class="event-form-card mb-4">

            <h4 class="mb-4">
                <i class="bi bi-info-circle text-primary"></i>
                Informasi Kegiatan
            </h4>

            <div class="mb-3">

                <label for="title" class="form-label">
                    Nama Event
                </label>

                <input type="text"
                       id="title"
                       name="title"
                       class="form-control"
                       value="{{ old('title', $event?->title) }}"
                       placeholder="Contoh: UI/UX Design Workshop"
                       required>

            </div>

            <div class="mb-3">

                <label for="category_id" class="form-label">
                    Kategori Event
                </label>

                <select id="category_id"
                        name="category_id"
                        class="form-select"
                        required>

                    <option value="">Pilih kategori event</option>

                    @foreach ($categories as $category)

                        <option value="{{ $category->id }}"
                            @selected(old('category_id', $event?->category_id) == $category->id)>

                            {{ $category->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-3">

                <label for="description" class="form-label">
                    Deskripsi Event
                </label>

                <textarea id="description"
                          name="description"
                          class="form-control"
                          rows="6"
                          placeholder="Jelaskan tujuan, materi, manfaat, dan informasi kegiatan"
                          required>{{ old('description', $event?->description) }}</textarea>

            </div>

            <div>

                <label for="location" class="form-label">
                    Lokasi Event
                </label>

                <input type="text"
                       id="location"
                       name="location"
                       class="form-control"
                       value="{{ old('location', $event?->location) }}"
                       placeholder="Contoh: Aula Telkom University Jakarta"
                       required>

            </div>

        </div>

        <!-- Jadwal -->

        <div class="event-form-card mb-4">

            <h4 class="mb-4">
                <i class="bi bi-calendar3 text-primary"></i>
                Jadwal Kegiatan
            </h4>

            <div class="row g-3">

                <div class="col-md-6">

                    <label for="start_date" class="form-label">
                        Tanggal dan Waktu Mulai
                    </label>

                    <input type="datetime-local"
                           id="start_date"
                           name="start_date"
                           class="form-control"
                           value="{{ old('start_date', $event?->start_date?->format('Y-m-d\TH:i')) }}"
                           required>

                </div>

                <div class="col-md-6">

                    <label for="end_date" class="form-label">
                        Tanggal dan Waktu Selesai
                    </label>

                    <input type="datetime-local"
                           id="end_date"
                           name="end_date"
                           class="form-control"
                           value="{{ old('end_date', $event?->end_date?->format('Y-m-d\TH:i')) }}"
                           required>

                </div>

                <div class="col-12">

                    <label for="registration_deadline"
                           class="form-label">

                        Batas Pendaftaran

                    </label>

                    <input type="datetime-local"
                           id="registration_deadline"
                           name="registration_deadline"
                           class="form-control"
                           value="{{ old('registration_deadline', $event?->registration_deadline?->format('Y-m-d\TH:i')) }}"
                           required>

                </div>

            </div>

        </div>

        <!-- Target peserta -->

        <div class="event-form-card">

            <h4 class="mb-3">
                <i class="bi bi-people text-primary"></i>
                Target Peserta
            </h4>

            <p>Pilih kategori peserta yang diperbolehkan mendaftar.</p>

            <div class="row g-3">

                @foreach ([
                    'mahasiswa' => 'Mahasiswa',
                    'dosen' => 'Dosen',
                    'staff' => 'Staff Kampus',
                    'umum' => 'Masyarakat Umum'
                ] as $value => $label)

                    <div class="col-md-6">

                        <label class="audience-option">

                            <input type="checkbox"
                                   class="form-check-input"
                                   name="audiences[]"
                                   value="{{ $value }}"
                                   @checked(in_array($value, $selectedAudiences))>

                            {{ $label }}

                        </label>

                    </div>

                @endforeach

            </div>

        </div>

    </div>

    <div class="col-lg-4">

        <!-- Poster -->

        <div class="event-form-card mb-4">

            <h4 class="mb-3">
                <i class="bi bi-image text-primary"></i>
                Poster Event
            </h4>

            <div class="poster-preview" id="posterPreview">

                @if ($event?->poster)

                    <img src="{{ asset('storage/' . $event->poster) }}"
                         alt="Poster event">

                @else

                    <i class="bi bi-image"></i>
                    <span>Preview poster</span>

                @endif

            </div>

            <input type="file"
                   id="poster"
                   name="poster"
                   class="form-control mt-3"
                   accept="image/jpeg,image/png,image/webp"
                   aria-label="Upload poster event">

            <p class="mt-2 mb-0">
                JPG, PNG, atau WEBP. Maksimal 2 MB.
            </p>

        </div>

        <!-- Tiket dan harga -->

        <div class="event-form-card">

            <h4 class="mb-4">
                <i class="bi bi-ticket-perforated text-primary"></i>
                Tiket & Kuota
            </h4>

            <div class="mb-3">

                <label for="quota" class="form-label">
                    Kuota Peserta
                </label>

                <input type="number"
                       id="quota"
                       name="quota"
                       class="form-control"
                       min="1"
                       max="100000"
                       value="{{ old('quota', $event?->quota ?? 100) }}"
                       required>

            </div>

            <div class="mb-3">

                <label for="price" class="form-label">
                    Harga Tiket
                </label>

                <div class="input-group">

                    <span class="input-group-text">Rp</span>

                    <input type="number"
                           id="price"
                           name="price"
                           class="form-control"
                           min="0"
                           step="1"
                           value="{{ old('price', $event?->price ?? 0) }}"
                           required>

                </div>

                <p class="mt-2 mb-0">
                    Masukkan 0 jika event gratis.
                </p>

            </div>

            <hr>

            <input type="hidden"
                   name="has_certificate"
                   value="0">

            <div class="form-check form-switch">

                <input type="checkbox"
                       class="form-check-input"
                       id="has_certificate"
                       name="has_certificate"
                       value="1"
                       @checked(old('has_certificate', $event?->has_certificate ?? true))>

                <label class="form-check-label"
                       for="has_certificate">

                    Sediakan Sertifikat

                </label>

            </div>

        </div>

    </div>

</div>

@push('scripts')

<script>
    const posterInput = document.getElementById('poster');
    const posterPreview = document.getElementById('posterPreview');

    posterInput.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) return;

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Format poster harus JPG, PNG, atau WEBP.');
            this.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran poster maksimal 2 MB.');
            this.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (e) {

            const image = document.createElement('img');

            image.src = e.target.result;
            image.alt = 'Preview poster event';

            posterPreview.replaceChildren(image);

        };

        reader.readAsDataURL(file);

    });
</script>

@endpush
