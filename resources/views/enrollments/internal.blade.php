@extends('layouts.app')

@section('title', 'Pendaftaran Internal - KursusKu')

@section('content')
<section class="container py-5">

    <div class="section-heading mb-5">
        <span class="eyebrow">INTERNAL REGISTRATION</span>
        <h2>Pendaftaran Internal.</h2>
        <p>
            Daftarkan peserta yang sudah tersimpan
            ke program kursus yang tersedia.
        </p>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali formulir.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">

                    <span class="eyebrow">MEETING 12</span>

                    <h3 class="fw-bold mb-2" style="color:#800020;">
                        Pendaftaran Peserta
                    </h3>

                    <p class="text-muted mb-4">
                        Pilih peserta yang sudah tersimpan
                        dan tentukan program kursusnya.
                    </p>

                    <form method="POST"
                          action="{{ route('enrollments.internal.store') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="participant_id"
                                   class="form-label fw-semibold">
                                Pilih Peserta *
                            </label>

                            <select name="participant_id"
                                    id="participant_id"
                                    class="form-select"
                                    required>
                                <option value="">-- Pilih Peserta --</option>

                                @foreach ($participants as $participant)
                                    <option value="{{ $participant->id }}"
                                        @selected((string) old('participant_id') === (string) $participant->id)>
                                        {{ $participant->name }}
                                        ({{ $participant->email }})
                                    </option>
                                @endforeach
                            </select>

                            @if ($participants->isEmpty())
                                <small class="text-danger">
                                    Belum ada peserta yang tersimpan.
                                </small>
                            @endif
                        </div>

                        <div class="mb-4">
                            <label for="course_id"
                                   class="form-label fw-semibold">
                                Pilih Program Kursus *
                            </label>

                            <select name="course_id"
                                    id="course_id"
                                    class="form-select"
                                    required>
                                <option value="">-- Pilih Kursus --</option>

                                @foreach ($courses as $course)
                                    @php
                                        $info = $availability[$course->id] ?? [];
                                        $quota = (int) ($info['capacity'] ?? $course->quota);
                                        $remaining = (int) ($info['remaining'] ?? 0);
                                        $isOpen = $course->status === 'open';
                                    @endphp

                                    <option value="{{ $course->id }}"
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

                        <div id="internal-availability"
                             class="alert alert-secondary">
                            Pilih kursus untuk melihat ketersediaan kursi.
                        </div>

                        <div class="d-grid">
                            <button type="submit"
                                    class="btn-primary-custom"
                                    {{ $participants->isEmpty() || $courses->isEmpty() ? 'disabled' : '' }}>
                                ✓ Simpan Enrollment
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const select = document.getElementById('course_id');
    const info = document.getElementById('internal-availability');

    if (!select || !info) return;

    async function checkAvailability() {
        const courseId = select.value;

        if (!courseId) {
            info.className = 'alert alert-secondary';
            info.textContent =
                'Pilih kursus untuk melihat ketersediaan kursi.';
            return;
        }

        const option = select.options[select.selectedIndex];

        if (option.dataset.open === '0') {
            info.className = 'alert alert-warning';
            info.textContent = 'Kursus ini sedang tidak dibuka.';
            return;
        }

        info.className = 'alert alert-info';
        info.textContent = 'Memeriksa ketersediaan kursi...';

        try {
            const response = await fetch(
                `/courses/${encodeURIComponent(courseId)}/availability`,
                {
                    headers: { 'Accept': 'application/json' }
                }
            );

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Gagal memeriksa kursi.');
            }

            if (!data.is_open) {
                info.className = 'alert alert-warning';
                info.textContent = 'Kursus ini sedang tidak dibuka.';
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
