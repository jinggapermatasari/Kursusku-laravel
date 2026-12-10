@extends('layouts.app')

@section('title', 'Edit Kursus - KursusKu')

@section('content')

<style>
    .form-page {
        background: #fffafa;
        min-height: 85vh;
        padding: 40px 20px;
    }

    .form-container {
        max-width: 750px;
        margin: auto;
    }

    .form-header {
        background: #701c35;
        color: white;
        padding: 28px;
        border-radius: 14px 14px 0 0;
    }

    .form-header h2 {
        margin: 0 0 8px;
        font-weight: 700;
    }

    .form-header p {
        margin: 0;
        color: #f5dfe5;
    }

    .form-card {
        background: white;
        padding: 30px;
        border: 1px solid #eadde1;
        border-radius: 0 0 14px 14px;
        box-shadow: 0 5px 20px rgba(80,20,40,.05);
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-group label {
        display: block;
        color: #701c35;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 12px;
        border: 1px solid #dfcbd2;
        border-radius: 8px;
        outline: none;
        box-sizing: border-box;
        font-family: inherit;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        border-color: #701c35;
        box-shadow: 0 0 0 3px rgba(112,28,53,.1);
    }

    .upload-box {
        border: 2px dashed #d9b9c4;
        border-radius: 12px;
        padding: 22px;
        background: #fffafa;
        text-align: center;
    }

    .upload-icon {
        font-size: 32px;
        color: #701c35;
        margin-bottom: 8px;
    }

    .upload-box p {
        color: #80616c;
        font-size: 13px;
        margin: 7px 0 14px;
    }

    .upload-box input {
        border: none;
        padding: 8px;
        background: white;
    }

    .image-preview {
        display: block;
        margin: 15px auto 0;
        max-width: 100%;
        border-radius: 10px;
        object-fit: cover;
        border: 1px solid #eadde1;
    }

    .cover-preview {
        width: 100%;
        max-height: 220px;
    }

    .icon-preview {
        width: 110px;
        height: 110px;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        margin-top: 28px;
        flex-wrap: wrap;
    }

    .btn-save {
        background: #701c35;
        color: white;
        border: none;
        padding: 12px 22px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
    }

    .btn-save:hover {
        background: #541328;
    }

    .btn-back {
        background: #f5e5eb;
        color: #701c35;
        padding: 12px 22px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
    }

    .btn-back:hover {
        background: #ead2db;
        color: #701c35;
    }

    .error-text {
        color: #b42318;
        font-size: 13px;
        margin-top: 5px;
    }

    .input-error {
        border-color: #b42318 !important;
    }

    @media(max-width: 600px) {
        .form-page {
            padding: 25px 12px;
        }

        .form-header,
        .form-card {
            padding: 20px;
        }
    }
</style>

<div class="form-page">
    <div class="form-container">

        <div class="form-header">
            <h2>Edit Data Kursus</h2>
            <p>Perbarui informasi, foto, dan icon kursus di KursusKu.</p>
        </div>

        <div class="form-card">

            @if($errors->any())
                <div style="background:#fde8e8;color:#b42318;
                    padding:15px;border-radius:8px;margin-bottom:20px;">
                    <strong>Periksa kembali data yang kamu masukkan.</strong>
                    <ul style="margin:8px 0 0;padding-left:20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('courses.update', $course->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="code">Kode Kursus</label>
                    <input type="text" id="code" name="code"
                        value="{{ old('code', $course->code) }}"
                        class="{{ $errors->has('code') ? 'input-error' : '' }}"
                        required>
                    @error('code')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="name">Nama Kursus</label>
                    <input type="text" id="name" name="name"
                        value="{{ old('name', $course->name) }}"
                        class="{{ $errors->has('name') ? 'input-error' : '' }}"
                        required>
                    @error('name')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi Kursus</label>
                    <textarea id="description" name="description" rows="4"
                        class="{{ $errors->has('description') ? 'input-error' : '' }}"
                        required>{{ old('description', $course->description) }}</textarea>
                    @error('description')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="cover">Foto Cover Kursus</label>
                    <div class="upload-box">
                        <div class="upload-icon">🖼️</div>
                        <strong>Ganti Foto Cover</strong>
                        <p>Biarkan kosong jika ingin mempertahankan foto lama.</p>

                        <input type="file" id="cover" name="cover"
                            accept="image/jpeg,image/png,image/webp"
                            onchange="previewImage(this, 'coverPreview')">

                        <img
                            id="coverPreview"
                            class="image-preview cover-preview"
                            src="{{ $course->cover ? asset('storage/' . $course->cover) : '' }}"
                            alt="Preview foto cover"
                            style="{{ $course->cover ? '' : 'display:none;' }}">
                    </div>
                    @error('cover')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="icon">Icon Kursus</label>
                    <div class="upload-box">
                        <div class="upload-icon">✨</div>
                        <strong>Ganti Icon Kursus</strong>
                        <p>Biarkan kosong jika ingin mempertahankan icon lama.</p>

                        <input type="file" id="icon" name="icon"
                            accept="image/jpeg,image/png,image/webp"
                            onchange="previewImage(this, 'iconPreview')">

                        <img
                            id="iconPreview"
                            class="image-preview icon-preview"
                            src="{{ $course->icon ? asset('storage/' . $course->icon) : '' }}"
                            alt="Preview icon kursus"
                            style="{{ $course->icon ? '' : 'display:none;' }}">
                    </div>
                    @error('icon')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="fee">Biaya Kursus (Rp)</label>
                    <input type="number" id="fee" name="fee"
                        value="{{ old('fee', $course->fee) }}"
                        min="0"
                        class="{{ $errors->has('fee') ? 'input-error' : '' }}"
                        required>
                    @error('fee')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="quota">Jumlah Kuota Kursi</label>
                    <input type="number" id="quota" name="quota"
                        value="{{ old('quota', $course->quota) }}"
                        min="1"
                        class="{{ $errors->has('quota') ? 'input-error' : '' }}"
                        required>
                    @error('quota')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="start_date">Tanggal Mulai</label>
                    <input type="date" id="start_date" name="start_date"
                        value="{{ old('start_date', $course->start_date?->format('Y-m-d')) }}"
                        class="{{ $errors->has('start_date') ? 'input-error' : '' }}"
                        required>
                    @error('start_date')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="status">Status Kursus</label>
                    <select id="status" name="status"
                        class="{{ $errors->has('status') ? 'input-error' : '' }}"
                        required>
                        <option value="open" {{ old('status', $course->status) == 'open' ? 'selected' : '' }}>Open</option>
                        <option value="draft" {{ old('status', $course->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="closed" {{ old('status', $course->status) == 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                    @error('status')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-save">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('courses.index') }}" class="btn-back">
                        Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
    function previewImage(input, previewId) {
        const preview = document.getElementById(previewId);

        if (input.files && input.files[0]) {
            const file = input.files[0];

            if (!file.type.startsWith('image/')) {
                alert('Silakan pilih file gambar.');
                input.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };

            reader.readAsDataURL(file);
        }
    }
</script>

@endsection
