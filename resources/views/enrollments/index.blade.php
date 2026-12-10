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

    /* Pencarian dan filter */
    .filter-form {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .filter-input,
    .filter-select {
        border: 1px solid #ead5dc;
        border-radius: 9px;
        padding: 10px 13px;
        color: #38232a;
        background: white;
        min-height: 42px;
    }

    .filter-input {
        flex: 1;
        min-width: 200px;
    }

    .filter-select {
        min-width: 150px;
    }

    .btn-search {
        background: #800020;
        color: white;
        border: none;
        border-radius: 9px;
        padding: 10px 17px;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-search:hover {
        background: #590018;
        color: white;
    }

    .btn-reset {
        display: inline-flex;
        align-items: center;
        background: #f4f0f1;
        color: #59464d;
        border: 1px solid #e5dadd;
        border-radius: 9px;
        padding: 10px 15px;
        text-decoration: none;
    }

    .btn-reset:hover {
        background: #eae1e4;
        color: #38232a;
    }

    /* Tombol Export */
    .export-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .btn-export {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 15px;
        border-radius: 9px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        transition: .2s ease;
    }

    .btn-export-csv {
        background: #edf7ef;
        color: #24743a;
        border: 1px solid #cce8d2;
    }

    .btn-export-csv:hover {
        background: #dcefe0;
        color: #185b2b;
    }

    .btn-export-pdf {
        background: #fff0f0;
        color: #a3212b;
        border: 1px solid #f0cfd2;
    }

    .btn-export-pdf:hover {
        background: #fce0e2;
        color: #80151e;
    }

    @media (max-width: 768px) {
        .report-container {
            padding: 15px;
        }

        .report-card {
            padding: 15px;
        }

        .export-actions {
            justify-content: flex-start;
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

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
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

        {{-- Form pencarian dan filter --}}
        <form action="{{ route('enrollments.index') }}"
              method="GET"
              class="filter-form">

            <input
                type="text"
                name="q"
                class="filter-input"
                placeholder="Cari nama peserta, email, atau kursus..."
                value="{{ $search ?? request('q') }}"
            >

            <select name="status" class="filter-select">
                <option value="">Semua Status</option>
                <option value="registered"
                    {{ ($status ?? request('status')) === 'registered' ? 'selected' : '' }}>
                    Terdaftar
                </option>
            </select>

            <button type="submit" class="btn-search">
                Cari
            </button>

            <a href="{{ route('enrollments.index') }}" class="btn-reset">
                Reset
            </a>
        </form>

        {{-- Tombol Export --}}
        <div class="export-actions">
            <a href="{{ route('enrollments.export.csv', request()->query()) }}"
               class="btn-export btn-export-csv">
                <span>↓</span>
                Export CSV
            </a>

            <a href="{{ route('enrollments.export.pdf', request()->query()) }}"
               class="btn-export btn-export-pdf"
               target="_blank">
                <span>▤</span>
                Export PDF
            </a>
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
