@extends('layouts.app')

@section('title', 'Detail Peserta - KursusKu')

@section('content')
<style>
    .participant-detail {
        max-width: 1000px;
        margin: 35px auto;
        padding: 0 15px;
    }

    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .detail-header h2 {
        color: #800020;
        font-weight: 700;
        margin: 0;
    }

    .detail-card {
        background: #fff;
        border: 1px solid #ead5dc;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 4px 15px rgba(128, 0, 32, .06);
        margin-bottom: 25px;
    }

    .profile-section {
        display: flex;
        align-items: center;
        gap: 25px;
        flex-wrap: wrap;
    }

    .profile-photo {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #f8edf0;
    }

    .profile-placeholder {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        background: #800020;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        font-weight: bold;
    }

    .profile-info h3 {
        color: #38232a;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .profile-info p {
        color: #806e75;
        margin-bottom: 7px;
    }

    .section-title {
        color: #800020;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .table thead th {
        background: #800020;
        color: white;
        border: none;
        white-space: nowrap;
    }

    .table td {
        vertical-align: middle;
    }

    .btn-wine {
        background: #800020;
        color: white;
        border: none;
        padding: 9px 17px;
        border-radius: 8px;
        text-decoration: none;
    }

    .btn-wine:hover {
        background: #590018;
        color: white;
    }

    .btn-outline-wine {
        color: #800020;
        border: 1px solid #800020;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
    }

    .btn-outline-wine:hover {
        background: #800020;
        color: white;
    }

    .empty-history {
        text-align: center;
        padding: 25px;
        color: #806e75;
        background: #fffafb;
        border-radius: 10px;
    }
</style>

<div class="participant-detail">

    <div class="detail-header">
        <div>
            <h2>Detail Peserta</h2>
            <p class="text-muted mb-0">Informasi lengkap peserta KursusKu</p>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('participants.index') }}" class="btn-outline-wine">
                Kembali
            </a>

            <a href="{{ route('participants.edit', $participant) }}" class="btn-wine">
                Edit Peserta
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="detail-card">
        <div class="profile-section">

            @if($participant->photo)
                <img
                    src="{{ asset('storage/' . $participant->photo) }}"
                    alt="Foto {{ $participant->name }}"
                    class="profile-photo"
                >
            @else
                <div class="profile-placeholder">
                    {{ strtoupper(substr($participant->name, 0, 1)) }}
                </div>
            @endif

            <div class="profile-info">
                <h3>{{ $participant->name }}</h3>
                <p><strong>Email:</strong> {{ $participant->email }}</p>
                <p><strong>No. Telepon:</strong> {{ $participant->phone ?: '-' }}</p>
                <p>
                    <strong>Terdaftar:</strong>
                    {{ $participant->created_at?->format('d-m-Y') ?? '-' }}
                </p>
            </div>

        </div>
    </div>

    <div class="detail-card">
        <h5 class="section-title">Riwayat Pendaftaran Kursus</h5>

        @if($participant->enrollments->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Kursus</th>
                            <th>Nama Kursus</th>
                            <th>Status Kursus</th>
                            <th>Status Pendaftaran</th>
                            <th>Tanggal Daftar</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($participant->enrollments as $index => $enrollment)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $enrollment->course->code ?? '-' }}</td>
                                <td>{{ $enrollment->course->name ?? 'Kursus dihapus' }}</td>
                                <td>{{ ucfirst($enrollment->course->status ?? '-') }}</td>
                                <td>{{ ucfirst($enrollment->status ?? 'registered') }}</td>
                                <td>{{ $enrollment->created_at?->format('d-m-Y') ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-history">
                Peserta ini belum memiliki riwayat pendaftaran kursus.
            </div>
        @endif
    </div>

</div>
@endsection
