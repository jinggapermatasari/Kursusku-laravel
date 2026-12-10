@extends('layouts.app')

@section('title', 'Daftar Kursus - KursusKu')

@section('content')

<style>
.course-page {
    background: #fffafa;
    min-height: 80vh;
    padding: 35px 0 50px;
    color: #49343b;
    font-family: Arial, sans-serif;
}

.course-container {
    width: 100%;
    max-width: 1450px;
    margin: auto;
    padding: 0 32px;
    box-sizing: border-box;
}

/* HEADER */

.course-header {
    background: linear-gradient(120deg, #590018, #801b38);
    color: white;
    padding: 35px;
    border-radius: 15px;
    margin-bottom: 28px;
    box-shadow: 0 5px 16px rgba(89, 0, 24, .12);
}

.course-header h2 {
    font-size: 30px !important;
    font-weight: 700;
    margin: 0 0 10px;
    color: white;
}

.course-header p {
    font-size: 17px !important;
    margin: 0;
    color: #f5dfe5;
}

.btn-add {
    display: inline-block;
    background: white;
    color: #701c35;
    padding: 15px 24px;
    border-radius: 9px;
    text-decoration: none;
    font-size: 16px !important;
    font-weight: 700;
    transition: .2s;
    white-space: nowrap;
}

.btn-add:hover {
    background: #f7e8ed;
    color: #590018;
    transform: translateY(-2px);
}

/* KARTU DATA */

.course-card {
    background: white;
    border: 1px solid #eadde1;
    border-radius: 15px;
    padding: 32px;
    box-shadow: 0 5px 20px rgba(80, 20, 40, .06);
}

.course-card h3 {
    color: #701c35;
    margin: 0 0 10px;
    font-size: 23px !important;
    font-weight: 700;
}

.course-description {
    color: #806c73;
    font-size: 16px !important;
    margin: 0 0 25px;
    line-height: 1.6;
}

/* PESAN */

.alert-success,
.alert-error {
    padding: 16px 20px;
    border-radius: 9px;
    margin-bottom: 20px;
    font-size: 16px !important;
}

.alert-success {
    background: #e8f5ed;
    color: #247345;
}

.alert-error {
    background: #fde8e8;
    color: #b42318;
}

/* FILTER */

.filter-form {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    align-items: end;
    background: #fffafa;
    border: 1px solid #eadde1;
    border-radius: 12px;
    padding: 24px;
    margin: 25px 0 20px;
}

.filter-group {
    flex: 1;
    min-width: 220px;
}

.filter-group label {
    display: block;
    color: #701c35;
    font-size: 16px !important;
    font-weight: 700;
    margin-bottom: 10px;
}

.filter-control {
    width: 100%;
    box-sizing: border-box;
    border: 1px solid #d9c4cc;
    border-radius: 9px;
    padding: 15px 16px;
    font-size: 16px !important;
    color: #49343b;
    background: white;
    outline: none;
    min-height: 54px;
}

.filter-control:focus {
    border-color: #701c35;
    box-shadow: 0 0 0 3px rgba(112, 28, 53, .10);
}

.btn-search {
    background: #701c35;
    color: white;
    border: none;
    padding: 15px 25px;
    min-height: 54px;
    border-radius: 9px;
    font-size: 16px !important;
    font-weight: 700;
    cursor: pointer;
    transition: .2s;
}

.btn-search:hover {
    background: #551329;
}

.btn-reset {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    background: white;
    color: #701c35;
    border: 1px solid #701c35;
    padding: 14px 24px;
    min-height: 54px;
    box-sizing: border-box;
    border-radius: 9px;
    font-size: 16px !important;
    font-weight: 700;
    text-decoration: none;
}

.btn-reset:hover {
    background: #f7e8ed;
    color: #701c35;
}

/* EXPORT */

.export-actions {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin: 0 0 25px;
}

.btn-export {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    padding: 13px 20px;
    border-radius: 9px;
    text-decoration: none;
    font-size: 15px !important;
    font-weight: 700;
    transition: .2s;
    border: 1px solid transparent;
}

.btn-export-csv {
    background: #e8f5ed;
    color: #247345;
    border-color: #c8e6d2;
}

.btn-export-csv:hover {
    background: #d8ecdf;
    color: #185b35;
}

.btn-export-pdf {
    background: #800020;
    color: white;
}

.btn-export-pdf:hover {
    background: #590018;
    color: white;
    transform: translateY(-2px);
}

/* TABEL */

.table-responsive {
    width: 100%;
    overflow-x: auto;
    border-radius: 9px;
}

.course-table {
    width: 100%;
    min-width: 1300px;
    border-collapse: collapse;
    margin-top: 5px;
    table-layout: auto;
}

.course-table th {
    background: #701c35;
    color: white;
    padding: 17px 15px;
    text-align: left;
    font-size: 15px !important;
    font-weight: 700;
    white-space: nowrap;
}

.course-table th:first-child {
    border-radius: 8px 0 0 0;
}

.course-table th:last-child {
    border-radius: 0 8px 0 0;
}

.course-table td {
    padding: 19px 15px;
    border-bottom: 1px solid #eee3e7;
    color: #49343b;
    font-size: 16px !important;
    line-height: 1.5;
    vertical-align: middle;
}

.course-table tbody tr:nth-child(even) {
    background: #fffafa;
}

.course-table tbody tr:hover {
    background: #fff1f5;
}

.course-table td:first-child {
    font-size: 16px !important;
    font-weight: 600;
    color: #6c5960;
}

.course-code {
    color: #701c35;
    font-size: 16px !important;
    font-weight: 700;
    white-space: nowrap;
    letter-spacing: .4px;
}

.course-table td strong {
    display: inline-block;
    font-size: 17px !important;
    font-weight: 700;
    color: #49343b;
    margin-bottom: 5px;
}

.course-table small {
    display: inline-block;
    font-size: 14px !important;
    line-height: 1.6;
    color: #806c73;
    margin-top: 3px;
}

/* FOTO COVER DAN ICON */

.course-cover {
    width: 125px;
    height: 78px;
    object-fit: cover;
    border-radius: 9px;
    border: 1px solid #eadde1;
    display: block;
    background: #fffafa;
}

.course-icon {
    width: 55px;
    height: 55px;
    object-fit: cover;
    border-radius: 10px;
    border: 1px solid #eadde1;
    display: block;
    background: #fffafa;
}

.image-placeholder {
    width: 125px;
    height: 78px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    background: #f7e8ed;
    color: #701c35;
    font-size: 12px;
    text-align: center;
}

.icon-placeholder {
    width: 55px;
    height: 55px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #f7e8ed;
    color: #701c35;
    font-size: 23px;
}

/* STATUS */

.course-status {
    display: inline-block;
    background: #e8f5ed;
    color: #247345;
    padding: 8px 14px;
    border-radius: 20px;
    font-size: 15px !important;
    font-weight: 700;
    white-space: nowrap;
}

.status-draft {
    background: #fff3d6;
    color: #946200;
}

.status-closed {
    background: #fde8e8;
    color: #b42318;
}

/* TOMBOL AKSI */

.btn-detail,
.btn-edit,
.btn-delete {
    display: inline-block;
    border: none;
    padding: 10px 14px;
    border-radius: 7px;
    text-decoration: none;
    font-size: 15px !important;
    font-weight: 700;
    cursor: pointer;
    margin: 3px 2px;
    transition: .2s;
}

.btn-detail {
    background: #f5e5eb;
    color: #701c35;
}

.btn-detail:hover {
    background: #ead0da;
    color: #590018;
}

.btn-edit {
    background: #e9edf8;
    color: #344b87;
}

.btn-edit:hover {
    background: #d8e0f3;
}

.btn-delete {
    background: #fde8e8;
    color: #b42318;
}

.btn-delete:hover {
    background: #f8d1d1;
}

/* DATA KOSONG */

.empty-data {
    text-align: center;
    padding: 45px 20px !important;
    color: #8a737b;
    font-size: 16px !important;
}

/* PAGINATION */

.pagination-info {
    color: #806c73;
    font-size: 15px !important;
    margin-top: 22px;
}

.pagination-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    gap: 9px;
    margin-top: 25px;
    width: 100%;
}

.pagination-wrapper a,
.pagination-wrapper span {
    box-sizing: border-box;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    min-width: 43px;
    height: 43px;
    padding: 0 13px;
    border: 1px solid #eadde1;
    border-radius: 8px;
    background: white;
    color: #701c35;
    font-size: 16px !important;
    text-decoration: none;
}

.pagination-wrapper a:hover {
    background: #f7e8ed;
    border-color: #701c35;
}

.pagination-wrapper .pagination-active {
    background: #701c35;
    color: white;
    border-color: #701c35;
    font-weight: 700;
}

.pagination-wrapper .pagination-disabled {
    background: #f5f0f2;
    color: #b7a5ac;
    border-color: #eadde1;
    cursor: not-allowed;
}

/* RESPONSIVE */

@media (max-width: 768px) {
    .course-page {
        padding: 22px 0;
    }

    .course-container {
        padding: 0 15px;
    }

    .course-header {
        padding: 24px;
    }

    .course-header h2 {
        font-size: 25px !important;
    }

    .course-header p {
        font-size: 15px !important;
    }

    .course-card {
        padding: 20px;
    }

    .course-card h3 {
        font-size: 21px !important;
    }

    .filter-form {
        flex-direction: column;
        align-items: stretch;
        padding: 18px;
    }

    .filter-group {
        width: 100%;
        min-width: 100%;
    }

    .btn-search,
    .btn-reset {
        width: 100%;
    }

    .export-actions {
        justify-content: stretch;
    }

    .btn-export {
        flex: 1;
    }

    .course-table th {
        font-size: 14px !important;
    }

    .course-table td {
        font-size: 15px !important;
    }

    .course-table td strong {
        font-size: 16px !important;
    }

    .course-table small {
        font-size: 14px !important;
    }
}
</style>

<div class="course-page">
    <div class="course-container">

        {{-- HEADER --}}
        <div class="course-header">
            <div style="display:flex; justify-content:space-between;
                align-items:center; gap:15px; flex-wrap:wrap;">

                <div>
                    <h2>Daftar Kursus</h2>
                    <p>Kelola dan lihat seluruh data kursus KursusKu.</p>
                </div>

                <a href="{{ route('courses.create') }}" class="btn-add">
                    + Tambah Kursus
                </a>
            </div>
        </div>

        {{-- PESAN SUKSES --}}
        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- PESAN ERROR --}}
        @if(session('error'))
            <div class="alert-error">
                {{ session('error') }}
            </div>
        @endif

        {{-- KARTU DATA KURSUS --}}
        <div class="course-card">

            <h3>Data Kursus</h3>

            <p class="course-description">
                Informasi foto, icon, kode, nama kursus, biaya, kuota,
                jadwal, dan status kursus.
            </p>

            {{-- PENCARIAN DAN FILTER --}}
            <form action="{{ route('courses.index') }}"
                  method="GET"
                  class="filter-form">

                <div class="filter-group">
                    <label for="search">Cari Kursus</label>

                    <input
                        type="text"
                        id="search"
                        name="q"
                        class="filter-control"
                        placeholder="Masukkan kode atau nama kursus..."
                        value="{{ $search ?? '' }}">
                </div>

                <div class="filter-group">
                    <label for="status">Filter Status</label>

                    <select name="status"
                            id="status"
                            class="filter-control">

                        <option value="">Semua Status</option>

                        <option value="open"
                            {{ ($status ?? '') == 'open' ? 'selected' : '' }}>
                            Open
                        </option>

                        <option value="closed"
                            {{ ($status ?? '') == 'closed' ? 'selected' : '' }}>
                            Closed
                        </option>

                        <option value="draft"
                            {{ ($status ?? '') == 'draft' ? 'selected' : '' }}>
                            Draft
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn-search">
                    Cari
                </button>

                <a href="{{ route('courses.index') }}" class="btn-reset">
                    Reset
                </a>
            </form>

            {{-- EXPORT --}}
            <div class="export-actions">

                <a href="{{ route('courses.export.csv', request()->query()) }}"
                   class="btn-export btn-export-csv">
                    <span>↓</span> Export CSV
                </a>

                <a href="{{ route('courses.export.pdf', request()->query()) }}"
                   class="btn-export btn-export-pdf"
                   target="_blank">
                    <span>▤</span> Export PDF
                </a>

            </div>

            {{-- HASIL KURSUS --}}
            <div id="course-results">

                <div class="table-responsive">

                    <table class="course-table">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Cover</th>
                                <th>Icon</th>
                                <th>Kode</th>
                                <th>Nama Kursus</th>
                                <th>Biaya</th>
                                <th>Kuota</th>
                                <th>Tanggal Mulai</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($courses as $course)

                                <tr>

                                    <td>
                                        {{ $courses->firstItem() + $loop->index }}
                                    </td>

                                    {{-- FOTO COVER --}}
                                    <td>
                                        @if($course->cover)
                                            <img
                                                src="{{ asset('storage/' . $course->cover) }}"
                                                alt="Cover {{ $course->name }}"
                                                class="course-cover">
                                        @else
                                            <div class="image-placeholder">
                                                Belum ada cover
                                            </div>
                                        @endif
                                    </td>

                                    {{-- ICON KURSUS --}}
                                    <td>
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
                                    </td>

                                    {{-- KODE --}}
                                    <td class="course-code">
                                        {{ $course->code }}
                                    </td>

                                    {{-- NAMA DAN DESKRIPSI --}}
                                    <td>
                                        <strong>
                                            {{ $course->name }}
                                        </strong>

                                        <br>

                                        <small>
                                            {{ $course->description }}
                                        </small>
                                    </td>

                                    {{-- BIAYA --}}
                                    <td style="white-space:nowrap;">
                                        Rp {{ number_format($course->fee, 0, ',', '.') }}
                                    </td>

                                    {{-- KUOTA --}}
                                    <td style="white-space:nowrap;">
                                        {{ $course->quota }} peserta
                                    </td>

                                    {{-- TANGGAL --}}
                                    <td style="white-space:nowrap;">
                                        {{ $course->start_date
                                            ? $course->start_date->format('d-m-Y')
                                            : '-' }}
                                    </td>

                                    {{-- STATUS --}}
                                    <td>
                                        <span class="course-status
                                            {{ $course->status == 'draft' ? 'status-draft' : '' }}
                                            {{ $course->status == 'closed' ? 'status-closed' : '' }}">

                                            {{ ucfirst($course->status) }}

                                        </span>
                                    </td>

                                    {{-- AKSI --}}
                                    <td style="white-space:nowrap;">

                                        <a href="{{ route('courses.show', $course->id) }}"
                                           class="btn-detail">
                                            Detail
                                        </a>

                                        <a href="{{ route('courses.edit', $course->id) }}"
                                           class="btn-edit">
                                            Edit
                                        </a>

                                        @if(auth()->check() && auth()->user()->isAdmin())

                                            <form
                                                action="{{ route('courses.destroy', $course->id) }}"
                                                method="POST"
                                                style="display:inline;"
                                                onsubmit="return confirm('Yakin ingin menghapus kursus ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn-delete">
                                                    Hapus
                                                </button>

                                            </form>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="10" class="empty-data">
                                        <strong>Data kursus tidak ditemukan.</strong>
                                        <br>
                                        Coba ubah kata pencarian atau filter status.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                {{-- INFORMASI PAGINATION --}}
                @if($courses->total() > 0)

                    <div class="pagination-info">
                        Menampilkan {{ $courses->firstItem() }}
                        sampai {{ $courses->lastItem() }}
                        dari {{ $courses->total() }} kursus.
                    </div>

                @endif

                {{-- PAGINATION --}}
                @if($courses->hasPages())

                    <div class="pagination-wrapper">

                        @if($courses->onFirstPage())

                            <span class="pagination-disabled">
                                &laquo;
                            </span>

                        @else

                            <a href="{{ $courses->previousPageUrl() }}">
                                &laquo;
                            </a>

                        @endif

                        @foreach($courses->getUrlRange(1, $courses->lastPage()) as $page => $url)

                            @if($page == $courses->currentPage())

                                <span class="pagination-active">
                                    {{ $page }}
                                </span>

                            @else

                                <a href="{{ $url }}">
                                    {{ $page }}
                                </a>

                            @endif

                        @endforeach

                        @if($courses->hasMorePages())

                            <a href="{{ $courses->nextPageUrl() }}">
                                &raquo;
                            </a>

                        @else

                            <span class="pagination-disabled">
                                &raquo;
                            </span>

                        @endif

                    </div>

                @endif

            </div>

        </div>

    </div>
</div>

{{-- AJAX SEARCH, FILTER, DAN PAGINATION --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.querySelector('.filter-form');
    const results = document.getElementById('course-results');

    if (!form || !results) {
        return;
    }

    const searchInput = form.querySelector('[name="q"]');
    const statusInput = form.querySelector('[name="status"]');
    const resetButton = form.querySelector('.btn-reset');

    let timer;

    function loadCourses(url, updateHistory = true) {

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })

        .then(response => {

            if (!response.ok) {
                throw new Error('Gagal mengambil data kursus.');
            }

            return response.text();

        })

        .then(html => {

            const parser = new DOMParser();

            const ajaxDocument = parser.parseFromString(
                html,
                'text/html'
            );

            const newResults = ajaxDocument.querySelector(
                '#course-results'
            );

            if (!newResults) {
                throw new Error('Bagian hasil kursus tidak ditemukan.');
            }

            results.innerHTML = newResults.innerHTML;

            if (updateHistory) {
                window.history.pushState({}, '', url);
            }

        })

        .catch(error => {

            console.error('AJAX Error:', error);

            window.location.href = url;

        });

    }

    function getSearchUrl() {

        const params = new URLSearchParams();

        const keyword = searchInput.value.trim();
        const status = statusInput.value;

        if (keyword !== '') {
            params.set('q', keyword);
        }

        if (status !== '') {
            params.set('status', status);
        }

        return form.action + '?' + params.toString();

    }

    // PENCARIAN
    form.addEventListener('submit', function (event) {

        event.preventDefault();

        clearTimeout(timer);

        loadCourses(getSearchUrl());

    });

    // PENCARIAN OTOMATIS
    searchInput.addEventListener('input', function () {

        clearTimeout(timer);

        timer = setTimeout(function () {

            loadCourses(getSearchUrl());

        }, 300);

    });

    // FILTER STATUS
    statusInput.addEventListener('change', function () {

        clearTimeout(timer);

        loadCourses(getSearchUrl());

    });

    // PAGINATION
    results.addEventListener('click', function (event) {

        const link = event.target.closest('.pagination-wrapper a');

        if (link) {

            event.preventDefault();

            clearTimeout(timer);

            loadCourses(link.href);

        }

    });

    // RESET FILTER
    if (resetButton) {

        resetButton.addEventListener('click', function (event) {

            event.preventDefault();

            clearTimeout(timer);

            searchInput.value = '';
            statusInput.value = '';

            loadCourses(resetButton.href);

        });

    }

    // TOMBOL KEMBALI DAN MAJU BROWSER
    window.addEventListener('popstate', function () {

        const params = new URLSearchParams(
            window.location.search
        );

        searchInput.value = params.get('q') || '';
        statusInput.value = params.get('status') || '';

        loadCourses(window.location.href, false);

    });

});
</script>

@endsection
