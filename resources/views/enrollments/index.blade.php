@extends('layouts.app')

@section('title', 'Laporan Pendaftaran - KursusKu')

@section('content')
<style>
    .report-container {
        max-width: 1100px;
        margin: 40px auto;
        padding: 25px;
    }

    .report-header {
        background: #800020;
        color: white;
        padding: 28px;
        border-radius: 15px;
        margin-bottom: 25px;
    }

    .report-header h2 {
        margin: 0 0 8px;
        font-weight: 700;
    }

    .report-header p {
        margin: 0;
        color: #f3dfe6;
    }

    .report-card {
        background: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 4px 18px rgba(0,0,0,.07);
    }

    .report-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }

    .report-info h4 {
        color: #800020;
        margin: 0;
        font-weight: 700;
    }

    .total-badge {
        background: #f8edf0;
        color: #800020;
        padding: 9px 15px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }

    .report-table {
        width: 100%;
        border-collapse: collapse;
    }

    .report-table th {
        background: #800020;
        color: white;
        padding: 14px;
        text-align: left;
        white-space: nowrap;
    }

    .report-table td {
        padding: 14px;
        border-bottom: 1px solid #ead5dc;
        color: #38232a;
    }

    .report-table tr:hover {
        background: #fff7fa;
    }

    .status-badge {
        display: inline-block;
        background: #f5e2e9;
        color: #800020;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .empty-data {
        text-align: center;
        padding: 35px !important;
        color: #806e75 !important;
    }

    .btn-back {
        display: inline-block;
        margin-top: 20px;
        background: #800020;
        color: white;
        padding: 10px 18px;
        border-radius: 8px;
        text-decoration: none;
    }

    .btn-back:hover {
        background: #590018;
        color: white;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .pagination {
        margin-top: 20px;
    }

    @media (max-width: 768px) {
        .report-container {
            padding: 15px;
        }

        .report-card {
            padding: 15px;
        }
    }
</style>

<div class="report-container">

    <div class="report-header">
        <h2>Laporan Pendaftaran Kursus</h2>
        <p>Daftar peserta yang telah terdaftar pada kursus KursusKu.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="report-card">

        <div class="report-info">
            <h4>Data Enrollment</h4>

            <span class="total-badge">
                Total Pendaftaran:
                {{ method_exists($enrollments, 'total') ? $enrollments->total() : $enrollments->count() }}
            </span>
        </div>

        <div class="table-responsive">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Peserta</th>
                        <th>Email</th>
                        <th>Nama Kursus</th>
                        <th>Tanggal Mulai</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($enrollments as $enrollment)
                        <tr>
                            <td>
                                {{ method_exists($enrollments, 'firstItem')
                                    ? $enrollments->firstItem() + $loop->index
                                    : $loop->iteration }}
                            </td>

                            <td>
                                {{ $enrollment->participant?->name
                                    ?? $enrollment->name
                                    ?? 'Peserta lama' }}
                            </td>

                            <td>
                                {{ $enrollment->participant?->email
                                    ?? $enrollment->email
                                    ?? '-' }}
                            </td>

                            <td>
                                {{ $enrollment->course?->name ?? '-' }}
                            </td>

                            <td>
                                {{ $enrollment->course?->start_date
                                    ? $enrollment->course->start_date->format('d M Y')
                                    : '-' }}
                            </td>

                            <td>
                                <span class="status-badge">
                                    {{ ucfirst($enrollment->status ?? 'registered') }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-data">
                                Belum ada data pendaftaran kursus.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($enrollments, 'links'))
            <div>
                {{ $enrollments->links() }}
            </div>
        @endif

        <a href="{{ url('/pendaftaran') }}" class="btn-back">
            ← Kembali ke Pendaftaran
        </a>

    </div>
</div>
@endsection