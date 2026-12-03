@extends('layouts.app')

@section('title', 'Pendaftaran Kursus - KursusKu')

@section('content')

<section class="container py-5">

    <div class="section-heading mb-5">
        <span class="eyebrow">JOIN OUR LEARNING COMMUNITY</span>

        <h2>Mulai Perjalanan Belajarmu.</h2>

        <p>
            Daftarkan dirimu dan pilih program kursus
            yang ingin diikuti bersama KursusKu.
        </p>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            <strong>✓ Pendaftaran Berhasil!</strong>
            <p class="mb-0">{{ session('success') }}</p>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    {{-- PESAN ERROR --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali formulir kamu.</strong>

            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM PENDAFTARAN BARU --}}
    <div class="row justify-content-center">
        <div class="col-lg-9">

            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">

                    <span class="eyebrow">REGISTRATION FORM</span>

                    <h3 class="fw-bold mb-2"
                        style="color: #800020;">
                        Pendaftaran Kursus
                    </h3>

                    <p class="text-muted mb-4">
                        Isi data diri untuk mendaftar kursus.
                        Kamu tidak perlu login untuk melakukan pendaftaran.
                    </p>

                    <form method="POST"
                          action="{{ route('enrollments.preview') }}"
                          enctype="multipart/form-data">

                        @csrf

                        {{-- NAMA --}}
                        <div class="mb-4">
                            <label for="name"
                                   class="form-label fw-semibold">
                                Nama Lengkap *
                            </label>

                            <input type="text"
                                   name="name"
                                   id="name"
                                   value="{{ old('name') }}"
                                   class="form-control"
                                   placeholder="Masukkan nama lengkap"
                                   minlength="3"
                                   maxlength="255"
                                   required>
                        </div>

                        {{-- EMAIL --}}
                        <div class="mb-4">
                            <label for="email"
                                   class="form-label fw-semibold">
                                Alamat Email *
                            </label>

                            <input type="email"
                                   name="email"
                                   id="email"
                                   value="{{ old('email') }}"
                                   class="form-control"
                                   placeholder="nama@email.com"
                                   maxlength="255"
                                   required>
                        </div>

                        {{-- TELEPON --}}
                        <div class="mb-4">
                            <label for="phone"
                                   class="form-label fw-semibold">
                                Nomor Telepon
                            </label>

                            <input type="text"
                                   name="phone"
                                   id="phone"
                                   value="{{ old('phone') }}"
                                   class="form-control"
                                   placeholder="Masukkan nomor telepon"
                                   maxlength="20">
                        </div>

                        {{-- FOTO --}}
                        <div class="mb-4">
                            <label for="photo"
                                   class="form-label fw-semibold">
                                Foto Peserta
                            </label>

                            <input type="file"
                                   name="photo"
                                   id="photo"
                                   class="form-control"
                                   accept=".jpg,.jpeg,.png,.webp">

                            <small class="text-muted">
                                Format JPG, JPEG, PNG, atau WEBP.
                                Maksimal 2 MB. Foto bersifat opsional.
                            </small>
                        </div>

                        {{-- PILIH KURSUS --}}
                        <div class="mb-4">
                            <label for="legacy_course_id"
                                   class="form-label fw-semibold">
                                Pilih Program Kursus *
                            </label>

                            <select name="course_id"
                                    id="legacy_course_id"
                                    class="form-select"
                                    required>

                                <option value="">
                                    -- Pilih Kursus --
                                </option>

                                @foreach ($courses as $course)

                                    @php
                                        $info = $availability[$course->id] ?? [];

                                        $quota = (int) ($info['capacity'] ?? $course->quota);

                                        $remaining = (int) ($info['remaining'] ?? 0);

                                        $isOpen = $course->status === 'open';
                                    @endphp

                                    <option value="{{ $course->id }}"
                                            data-remaining="{{ $remaining }}"
                                            data-open="{{ $isOpen ? '1' : '0' }}"
                                            @selected((string) old('course_id') === (string) $course->id)
                                            {{ (!$isOpen || $remaining <= 0) ? 'disabled' : '' }}>

                                        {{ $course->name }}

                                        - Sisa {{ $remaining }} dari {{ $quota }} kursi

                                        {{ !$isOpen ? '(TIDAK DIBUKA)' : ($remaining <= 0 ? '(PENUH)' : '') }}

                                    </option>

                                @endforeach

                            </select>
                        </div>

                        {{-- KETERSEDIAAN KURSI --}}
                        <div id="legacy-availability"
                             class="alert alert-secondary">

                            Pilih kursus untuk melihat ketersediaan kursi.

                        </div>

                        {{-- TOMBOL --}}
                        <div class="d-grid">
                            <button type="submit"
                                    class="btn-primary-custom">

                                Lanjutkan ke Preview ↗

                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

    <div class="text-center mt-5">
        <p class="text-muted">
            Terima kasih telah memilih

            <strong style="color: #800020;">
                KursusKu
            </strong>

            sebagai teman belajarmu.
        </p>
    </div>

</section>

{{-- JAVASCRIPT CEK KETERSEDIAAN --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const select = document.getElementById('legacy_course_id');

    const info = document.getElementById('legacy-availability');

    if (!select || !info) return;

    async function checkAvailability() {

        const courseId = select.value;

        if (!courseId) {
            info.className = 'alert alert-secondary';

            info.textContent =
                'Pilih kursus untuk melihat ketersediaan kursi.';

            return;
        }

        const selectedOption = select.options[select.selectedIndex];

        if (selectedOption.dataset.open === '0') {

            info.className = 'alert alert-warning';

            info.textContent =
                'Kursus ini sedang tidak dibuka.';

            return;
        }

        info.className = 'alert alert-info';

        info.textContent = 'Memeriksa ketersediaan kursi...';

        try {

            const response = await fetch(
                `/courses/${encodeURIComponent(courseId)}/availability`,
                {
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

            const data = await response.json();

            if (!response.ok) {
                throw new Error(
                    data.message || 'Gagal memeriksa kursi.'
                );
            }

            if (!data.is_open) {

                info.className = 'alert alert-warning';

                info.textContent =
                    'Kursus ini sedang tidak dibuka.';

            } else if (Number(data.remaining) > 0) {

                info.className = 'alert alert-success';

                info.textContent =
                    `✓ ${data.course}: tersedia ${data.remaining} dari ${data.capacity} kursi.`;

            } else {

                info.className = 'alert alert-warning';

                info.textContent =
                    'Kursus sudah penuh. Silakan pilih kursus lain.';

            }

        } catch (error) {

            info.className = 'alert alert-danger';

            info.textContent = error.message;

        }
    }

    select.addEventListener('change', checkAvailability);

    if (select.value) {
        checkAvailability();
    }

});
</script>

@endsection
