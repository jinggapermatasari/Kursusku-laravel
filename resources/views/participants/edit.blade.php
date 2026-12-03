@extends('layouts.app')

@section('title', 'Edit Peserta - KursusKu')

@section('content')
<style>
    .participant-form-container {
        max-width: 750px;
        margin: 40px auto;
        padding: 0 20px;
    }

    .form-card {
        background: #fffafb;
        border: 1px solid #ead5dc;
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 5px 20px rgba(80, 0, 25, .05);
    }

    .form-title {
        color: #800020;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .form-subtitle {
        color: #806e75;
        margin-bottom: 25px;
    }

    .form-label {
        color: #38232a;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-control {
        border: 1px solid #ead5dc;
        border-radius: 9px;
        padding: 11px 13px;
    }

    .form-control:focus {
        border-color: #800020;
        box-shadow: 0 0 0 3px rgba(128, 0, 32, .1);
    }

    .btn-wine {
        background: #800020;
        color: white;
        border: none;
        border-radius: 9px;
        padding: 11px 20px;
        text-decoration: none;
    }

    .btn-wine:hover {
        background: #590018;
        color: white;
    }

    .current-photo,
    .preview-photo {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #ead5dc;
    }

    .photo-placeholder {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: #f8edf0;
        color: #800020;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        font-weight: bold;
    }

    .photo-note {
        color: #806e75;
        font-size: 13px;
    }
</style>

<div class="participant-form-container">

    <div class="form-card">

        <h2 class="form-title">Edit Data Peserta</h2>

        <p class="form-subtitle">
            Perbarui informasi dan foto peserta KursusKu.
        </p>

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form
            action="{{ route('participants.update', $participant) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Peserta</label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name', $participant->name) }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email', $participant->email) }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor Telepon</label>

                <input
                    type="text"
                    name="phone"
                    class="form-control"
                    value="{{ old('phone', $participant->phone) }}"
                >
            </div>

            <div class="mb-4">
                <label class="form-label d-block">Foto Peserta Saat Ini</label>

                @if($participant->photo)
                    <img
                        src="{{ asset('storage/' . $participant->photo) }}"
                        alt="Foto {{ $participant->name }}"
                        class="current-photo mb-2"
                        id="photoPreview"
                    >
                @else
                    <div class="photo-placeholder mb-2" id="photoPlaceholder">
                        {{ strtoupper(substr($participant->name, 0, 1)) }}
                    </div>

                    <img
                        src=""
                        alt="Preview foto baru"
                        class="preview-photo mb-2"
                        id="photoPreview"
                        style="display:none;"
                    >
                @endif

                <input
                    type="file"
                    name="photo"
                    id="photoInput"
                    class="form-control mt-3"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <p class="photo-note mt-2">
                    Pilih foto baru jika ingin mengganti foto saat ini.
                    Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                </p>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <button type="submit" class="btn-wine">
                    Simpan Perubahan
                </button>

                <a
                    href="{{ route('participants.show', $participant) }}"
                    class="btn btn-outline-secondary"
                >
                    Batal
                </a>
            </div>

        </form>
    </div>
</div>

<script>
    document.getElementById('photoInput').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('photoPreview');
        const placeholder = document.getElementById('photoPlaceholder');

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'inline-block';

            if (placeholder) {
                placeholder.style.display = 'none';
            }
        }
    });
</script>
@endsection
