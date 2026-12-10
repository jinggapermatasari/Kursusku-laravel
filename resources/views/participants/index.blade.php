@extends('layouts.app')

@section('title', 'Data Peserta - KursusKu')

@section('content')
<style>
    .participant-page {
        max-width: 1150px;
        margin: 35px auto;
        padding: 0 20px;
    }

    .participant-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .participant-title {
        color: #800020;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .participant-subtitle {
        color: #806e75;
        margin: 0;
    }

    .participant-card {
        background: #fffafb;
        border: 1px solid #ead5dc;
        border-radius: 16px;
        padding: 22px;
        box-shadow: 0 5px 20px rgba(80, 0, 25, .05);
    }

    .btn-wine {
        background: #800020;
        color: white;
        border: none;
        border-radius: 9px;
        padding: 10px 17px;
        text-decoration: none;
        display: inline-block;
    }

    .btn-wine:hover {
        background: #590018;
        color: white;
    }

    .search-input {
        border: 1px solid #ead5dc;
        border-radius: 9px;
        padding: 10px 13px;
        width: 100%;
    }

    .participant-table th {
        background: #800020;
        color: white;
        font-weight: 600;
        white-space: nowrap;
    }

    .participant-table td,
    .participant-table th {
        padding: 13px;
        vertical-align: middle;
    }

    .participant-table tbody tr:hover {
        background: #fff3f6;
    }

    .participant-photo {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #ead5dc;
    }

    .photo-placeholder {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: #f8edf0;
        color: #800020;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
    }

    .action-link {
        color: #800020;
        text-decoration: none;
        font-weight: 600;
        margin-right: 9px;
    }

    .action-link:hover {
        color: #590018;
        text-decoration: underline;
    }

    .btn-delete {
        background: none;
        border: none;
        color: #b42318;
        font-weight: 600;
        padding: 0;
    }

    .btn-delete:hover {
        text-decoration: underline;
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

    @media (max-width: 576px) {
        .participant-card {
            padding: 15px;
        }

        .export-actions {
            justify-content: flex-start;
        }
    }
</style>

<div class="participant-page">

    <div class="participant-header">
        <div>
            <h2 class="participant-title">Data Peserta</h2>
            <p class="participant-subtitle">
                Kelola informasi dan data peserta KursusKu.
            </p>
        </div>

        <a href="{{ route('participants.create') }}" class="btn-wine">
            + Tambah Peserta
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="participant-card">

        <form action="{{ route('participants.index') }}"
              method="GET"
              class="mb-4">

            <div class="row g-2">
                <div class="col-md-9">
                    <input
                        type="text"
                        name="q"
                        class="search-input"
                        placeholder="Cari nama, email, atau nomor telepon..."
                        value="{{ $search }}"
                    >
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn-wine">
                        Cari
                    </button>

                    <a href="{{ route('participants.index') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        {{-- Tombol Export --}}
        <div class="export-actions">
            <a href="{{ route('participants.export.csv', request()->query()) }}"
               class="btn-export btn-export-csv">
                <span>↓</span>
                Export CSV
            </a>

            <a href="{{ route('participants.export.pdf', request()->query()) }}"
               class="btn-export btn-export-pdf"
               target="_blank">
                <span>▤</span>
                Export PDF
            </a>
        </div>

        <div class="table-responsive">
            <table class="table participant-table align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Foto</th>
                        <th>Nama Peserta</th>
                        <th>Email</th>
                        <th>No. Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($participants as $participant)
                        <tr>
                            <td>
                                {{ $participants->firstItem() + $loop->index }}
                            </td>

                            <td>
                                @if($participant->photo)
                                    <img
                                        src="{{ asset('storage/' . $participant->photo) }}"
                                        alt="Foto {{ $participant->name }}"
                                        class="participant-photo"
                                    >
                                @else
                                    <span class="photo-placeholder">
                                        {{ strtoupper(substr($participant->name, 0, 1)) }}
                                    </span>
                                @endif
                            </td>

                            <td class="fw-semibold">
                                {{ $participant->name }}
                            </td>

                            <td>{{ $participant->email }}</td>

                            <td>{{ $participant->phone ?? '-' }}</td>

                            <td>
                                <a href="{{ route('participants.show', $participant) }}"
                                   class="action-link">
                                    Detail
                                </a>

                                <a href="{{ route('participants.edit', $participant) }}"
                                   class="action-link">
                                    Edit
                                </a>

                                @if(auth()->user()->isAdmin())
                                    <form
                                        action="{{ route('participants.destroy', $participant) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus peserta ini?')"
                                    >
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
                            <td colspan="6" class="text-center py-4 text-muted">
                                Belum ada data peserta.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $participants->links() }}
        </div>

    </div>
</div>
@endsection
