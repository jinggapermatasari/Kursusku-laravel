@extends('layouts.app')

@section('title', 'Tambah Peserta - KursusKu')

@section('content')
<style>
    .participant-form-page {
        max-width: 850px;
        margin: 35px auto;
        padding: 0 20px;
    }

    .form-card {
        background: #fffafb;
        border: 1px solid #ead5dc;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(80, 0, 25, .05);
    }

    .form-title {
        color: #800020;
        font-weight: 800;
    }

    .form-subtitle {
        color: #806e75;
    }

    .form-label {
        color: #38232a;
        font-weight: 600;
        margin-bottom: 7px;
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
    }

    .btn-wine:hover {
        background: #590018;
        color: white;
    }

    .photo-preview {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #ead5dc;
        display: none;
        margin-top: 15px;
    }
</style>

<div class="participant-form-page">

    <div class="mb-4">
        <h2 class="form-title">Tambah Peserta</h2>
        <p class="form-subtitle">
            Masukkan informasi peserta baru KursusKu.
        </p>
    </div>

    <div class="form-card">

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data berikut:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('participants.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama peserta"
                    maxlength="100"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    placeholder="contoh@email.com"
                    maxlength="120"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor Telepon</label>
                <input
                    type="text"
                    name="phone"
                    class="form-control"
                    value="{{ old('phone') }}"
                    placeholder="Masukkan nomor telepon"
                    maxlength="20"
                >
            </div>

            <div class="mb-4">
                <label class="form-label">Foto Peserta</label>
                <input
                    type="file"
                    name="photo"
                    id="photo"
                    class="form-control"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <small class="text-muted">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </small>

                <div>
                    <img
                        id="preview"
                        class="photo-preview"
                        alt="Preview foto peserta"
                    >
                </div>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <button type="submit" class="btn-wine">
                    Simpan Peserta
                </button>

                <a href="{{ route('participants.index') }}"
                   class="btn btn-outline-secondary"
                   style="border-radius:9px; padding:11px 20px;">
                    Kembali
                </a>
            </div>

        </form>
    </div>
</div>

<script>
    document.getElementById('photo').addEventListener('change', function (event) {
        const file = event.target.files[0];
        const preview = document.getElementById('preview');

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.removeAttribute('src');
            preview.style.display = 'none';
        }
    });
</script>
@endsection
