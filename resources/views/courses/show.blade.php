@extends('layouts.app')

@section('title', 'Detail Kursus - KursusKu')

@section('content')

<style>
    .detail-page {
        background: #fffafa;
        min-height: 80vh;
        padding: 35px 0 50px;
        color: #49343b;
        font-family: Arial, sans-serif;
    }

    .detail-container {
        max-width: 1150px;
        margin: auto;
        padding: 0 22px;
    }

    .detail-header {
        background: linear-gradient(120deg, #590018, #801b38);
        color: white;
        padding: 32px;
        border-radius: 15px;
        margin-bottom: 25px;
        box-shadow: 0 5px 16px rgba(89, 0, 24, .12);
    }

    .detail-header h2 {
        font-size: 28px !important;
        font-weight: 700;
        margin: 0 0 9px;
        color: white;
    }

    .detail-header p {
        color: #f5dfe5;
        font-size: 16px !important;
        margin: 0;
    }

    .detail-card {
        background: white;
        border: 1px solid #eadde1;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 4px 18px rgba(80, 20, 40, .06);
    }

    /* COVER KURSUS */

    .course-cover {
        width: 100%;
        height: 350px;
        object-fit: cover;
        display: block;
        border-radius: 13px;
        border: 1px solid #eadde1;
        background: #f7e8ed;
        margin-bottom: 25px;
    }

    .cover-placeholder {
        width: 100%;
        height: 250px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: linear-gradient(135deg, #f7e8ed, #f1dce4);
        color: #701c35;
        font-size: 18px !important;
        font-weight: 700;
        margin-bottom: 25px;
    }

    /* IDENTITAS KURSUS */

    .course-identity {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
        padding-bottom: 23px;
        border-bottom: 1px solid #eee3e7;
    }

    .course-icon {
        width: 85px;
        height: 85px;
        object-fit: cover;
        border-radius: 14px;
        border: 1px solid #eadde1;
        background: #fffafa;
        flex-shrink: 0;
    }

    .icon-placeholder {
        width: 85px;
        height: 85px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: #f7e8ed;
        color: #701c35;
        font-size: 35px;
        flex-shrink: 0;
    }

    .course-identity h3 {
        color: #701c35;
        font-size: 27px !important;
        font-weight: 700;
        margin: 0 0 8px;
    }

    .course-identity p {
        color: #806c73;
        font-size: 16px !important;
        margin: 0;
    }

    /* DESKRIPSI */

    .description-section {
        background: #fffafa;
        border: 1px solid #eadde1;
        border-radius: 12px;
        padding: 23px;
        margin-bottom: 27px;
    }

    .description-section h4 {
        color: #701c35;
        font-size: 19px !important;
        font-weight: 700;
        margin: 0 0 12px;
    }

    .description-section p {
        color: #65535a;
        font-size: 16px !important;
        line-height: 1.8;
        margin: 0;
        white-space: pre-line;
    }

    /* INFORMASI KURSUS */

    .section-title {
        color: #701c35;
        font-size: 21px !important;
        font-weight: 700;
        margin: 0 0 18px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 28px;
    }

    .detail-item {
        background: white;
        border: 1px solid #eadde1;
        border-radius: 11px;
        padding: 19px;
    }

    .detail-item span {
        display: block;
        color: #806c73;
        font-size: 14px !important;
        margin-bottom: 9px;
    }

    .detail-item strong {
        display: block;
        color: #49343b;
        font-size: 18px !important;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .detail-status {
        display: inline-block;
        background: #e8f5ed;
        color: #247345;
        padding: 8px 14px;
        border-radius: 20px;
        font-size: 14px !important;
        font-weight: 700;
    }

    .status-draft {
        background: #fff3d6;
        color: #946200;
    }

    .status-closed {
        background: #fde8e8;
        color: #b42318;
    }

    /* TOMBOL */

    .detail-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        padding-top: 22px;
        border-top: 1px solid #eee3e7;
    }

    .btn-back,
    .btn-edit {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 13px 22px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 15px !important;
        font-weight: 700;
        transition: .2s;
    }

    .btn-back {
        background: white;
        color: #701c35;
        border: 1px solid #701c35;
    }

    .btn-edit {
        background: #701c35;
        color: white;
        border: 1px solid #701c35;
    }

    .btn-edit:hover {
        background: #541328;
        color: white;
    }

    .btn-back:hover {
        background: #f7e8ed;
        color: #701c35;
    }

    /* RESPONSIVE */

    @media(max-width: 650px) {
        .detail-page {
            padding: 22px 0;
        }

        .detail-container {
            padding: 0 14px;
        }

        .detail-header {
            padding: 23px;
        }

        .detail-header h2 {
            font-size: 24px !important;
        }

        .detail-card {
            padding: 18px;
        }

        .course-cover {
            height: 220px;
        }

        .course-identity {
            align-items: flex-start;
            gap: 14px;
        }

        .course-icon,
        .icon-placeholder {
            width: 65px;
            height: 65px;
        }

        .course-identity h3 {
            font-size: 21px !important;
        }

        .detail-grid {
            grid-template-columns: 1fr;
        }

        .detail-item {
            padding: 16px;
        }

        .detail-actions {
            flex-direction: column;
        }

        .btn-back,
        .btn-edit {
            width: 100%;
            box-sizing: border-box;
        }
    }
</style>

<div class="detail-page">
    <div class="detail-container">

        {{-- HEADER --}}
        <div class="detail-header">
            <h2>Detail Kursus</h2>
            <p>Informasi lengkap mengenai kursus yang tersedia di KursusKu.</p>
        </div>

        <div class="detail-card">

            {{-- FOTO COVER --}}
            @if($course->cover)
                <img
                    src="{{ asset('storage/' . $course->cover) }}"
                    alt="Cover {{ $course->name }}"
                    class="course-cover">
            @else
                <div class="cover-placeholder">
                    Foto Cover Kursus Belum Tersedia
                </div>
            @endif

            {{-- ICON DAN NAMA KURSUS --}}
            <div class="course-identity">

                @if($course->icon)
                    <img
                        src="{{ asset('storage/' . $course->icon) }}"
                        alt="Icon {{ $course->name }}"
                        class="course-icon">
                @else
                    <div class="icon-placeholder">
                        📚
                    </div>
                @endif

                <div>
                    <h3>{{ $course->name }}</h3>
                    <p>Kode Kursus: {{ $course->code }}</p>
                </div>

            </div>

            {{-- DESKRIPSI --}}
            <div class="description-section">
                <h4>Deskripsi Kursus</h4>

                <p>{{ $course->description ?: 'Belum ada deskripsi untuk kursus ini.' }}</p>
            </div>

            {{-- INFORMASI KURSUS --}}
            <h4 class="section-title">Informasi Kursus</h4>

            <div class="detail-grid">

                <div class="detail-item">
                    <span>Kode Kursus</span>
                    <strong>{{ $course->code }}</strong>
                </div>

                <div class="detail-item">
                    <span>Nama Kursus</span>
                    <strong>{{ $course->name }}</strong>
                </div>

                <div class="detail-item">
                    <span>Biaya Kursus</span>
                    <strong>
                        Rp {{ number_format($course->fee, 0, ',', '.') }}
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Kuota Peserta</span>
                    <strong>{{ $course->quota }} peserta</strong>
                </div>

                <div class="detail-item">
                    <span>Tanggal Mulai</span>
                    <strong>
                        {{ $course->start_date
                            ? $course->start_date->format('d-m-Y')
                            : '-' }}
                    </strong>
                </div>

                <div class="detail-item">
                    <span>Status Kursus</span>
                    <strong>
                        <span class="detail-status
                            {{ $course->status == 'draft' ? 'status-draft' : '' }}
                            {{ $course->status == 'closed' ? 'status-closed' : '' }}">
                            {{ ucfirst($course->status) }}
                        </span>
                    </strong>
                </div>

            </div>

            {{-- TOMBOL AKSI --}}
            <div class="detail-actions">

                <a href="{{ route('courses.index') }}"
                   class="btn-back">
                    ← Kembali ke Daftar Kursus
                </a>

                <a href="{{ route('courses.edit', $course) }}"
                   class="btn-edit">
                    Edit Kursus
                </a>

            </div>

        </div>
    </div>
</div>

@endsection
