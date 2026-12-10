<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Log | KursusKu</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #800020;
            --dark: #590018;
            --light: #fff3f5;
            --background: #fffafb;
            --text: #30252a;
            --muted: #88777e;
            --border: #eee1e5;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--background);
            color: var(--text);
            font-size: 14px;
        }

        /* =========================
           NAVBAR
        ========================= */

        .navbar {
            width: 100%;
            min-height: 80px;
            background: var(--primary);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 13px 5%;
            gap: 25px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 5px 18px rgba(89, 0, 24, .12);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
            flex-shrink: 0;
        }

        .brand-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: white;
            color: var(--primary);
            display: grid;
            place-items: center;
            font-size: 27px;
            font-weight: 800;
        }

        .brand-name {
            color: white;
            font-size: 22px;
            font-weight: 800;
        }

        .nav-links {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 22px;
            flex-wrap: wrap;
        }

        .nav-links form {
            margin: 0;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 600;
            white-space: nowrap;
            transition: .2s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: #ffdce5;
        }

        .nav-links .nav-button {
            padding: 14px 21px;
            border: 1px solid rgba(255,255,255,.65);
            border-radius: 30px;
        }

        .nav-links .nav-button:hover,
        .nav-links .nav-button.active {
            background: white;
            color: var(--primary);
        }

        .nav-links .nav-cta {
            background: white;
            color: var(--primary);
            padding: 14px 22px;
            border-radius: 30px;
        }

        .nav-links .nav-cta:hover {
            background: #ffe9ef;
        }

        .nav-logout {
            border: 1px solid rgba(255,255,255,.7);
            background: transparent;
            color: white;
            padding: 14px 21px;
            border-radius: 30px;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .nav-logout:hover {
            background: white;
            color: var(--primary);
        }

        /* =========================
           MAIN CONTENT
        ========================= */

        .main {
            width: min(1440px, 92%);
            margin: 0 auto;
            padding: 43px 0 65px;
            min-height: calc(100vh - 80px);
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 31px;
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 11px;
            font-weight: 500;
        }

        .page-title {
            font-size: 34px;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: -.7px;
        }

        .page-subtitle {
            font-size: 15.5px;
            color: var(--muted);
            margin-top: 9px;
            line-height: 1.6;
        }

        .date-label {
            background: white;
            border: 1px solid var(--border);
            padding: 14px 19px;
            border-radius: 11px;
            font-size: 13.5px;
            font-weight: 600;
            color: #76666d;
            white-space: nowrap;
            box-shadow: 0 3px 12px rgba(75, 25, 40, .025);
        }

        .date-label i {
            margin-right: 6px;
            color: var(--primary);
        }

        /* =========================
           STATISTICS
        ========================= */

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 19px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 17px;
            padding: 25px 24px;
            min-height: 145px;
            box-shadow: 0 4px 15px rgba(75, 25, 40, .035);
            transition: .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(75, 25, 40, .07);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .stat-caption {
            font-size: 14px;
            color: var(--muted);
            font-weight: 600;
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-size: 20px;
        }

        .icon-total {
            background: #fff0f3;
            color: #800020;
        }

        .icon-create {
            background: #eaf8ef;
            color: #269653;
        }

        .icon-update {
            background: #fff6e8;
            color: #d28a24;
        }

        .icon-delete {
            background: #fff0f0;
            color: #d34d4d;
        }

        .stat-number {
            font-size: 33px;
            font-weight: 800;
            color: var(--dark);
            line-height: 1.2;
        }

        /* =========================
           CONTENT CARD
        ========================= */

        .content-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 29px;
            box-shadow: 0 4px 15px rgba(75, 25, 40, .035);
        }

        .card-heading {
            margin-bottom: 24px;
        }

        .card-heading h2 {
            font-size: 22px;
            color: var(--dark);
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .card-heading h2 i {
            font-size: 22px;
        }

        .card-heading p {
            font-size: 14px;
            color: var(--muted);
            margin-top: 8px;
            line-height: 1.6;
        }

        /* =========================
           FILTER
        ========================= */

        .filter-form {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr 1fr auto auto;
            gap: 11px;
            margin-bottom: 25px;
        }

        .filter-form input,
        .filter-form select {
            width: 100%;
            min-width: 0;
            min-height: 48px;
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: 10px;
            outline: none;
            font-family: inherit;
            font-size: 13.5px;
            background: white;
            color: var(--text);
            transition: .2s;
        }

        .filter-form input:focus,
        .filter-form select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(128, 0, 32, .07);
        }

        .filter-form input::placeholder {
            color: #a09298;
        }

        .btn {
            min-height: 48px;
            padding: 12px 19px;
            border: none;
            border-radius: 10px;
            background: var(--primary);
            color: white;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            transition: .2s;
            white-space: nowrap;
        }

        .btn:hover {
            background: var(--dark);
            transform: translateY(-1px);
        }

        .btn-reset {
            background: #f5f0f2;
            color: #76666d;
        }

        .btn-reset:hover {
            background: #eee3e7;
            color: var(--dark);
        }

        /* =========================
           TABLE
        ========================= */

        .table-wrap {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #f0e7ea;
            border-radius: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1050px;
        }

        thead {
            background: #fff1f4;
        }

        th {
            padding: 17px 15px;
            text-align: left;
            font-size: 12px;
            color: var(--dark);
            font-weight: 800;
            white-space: nowrap;
            letter-spacing: .2px;
        }

        td {
            padding: 19px 15px;
            border-bottom: 1px solid #f1eaed;
            font-size: 13.5px;
            color: #65565d;
            vertical-align: middle;
            line-height: 1.6;
        }

        tbody tr {
            transition: .2s;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #fffbfc;
        }

        .user-name {
            color: #38272e;
            font-weight: 700;
            font-size: 13.5px;
        }

        .role-text {
            color: var(--muted);
            font-size: 12px;
            margin-top: 5px;
        }

        .badge {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .2px;
        }

        .badge-create {
            background: #e9f8ee;
            color: #238447;
        }

        .badge-update {
            background: #fff4df;
            color: #b87817;
        }

        .badge-delete {
            background: #ffeded;
            color: #c33e3e;
        }

        .badge-other {
            background: #f0edf8;
            color: #7256a4;
        }

        .module-badge {
            display: inline-block;
            background: #f6f0f2;
            color: var(--primary);
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .description {
            min-width: 210px;
            max-width: 330px;
            line-height: 1.7;
        }

        .time-text {
            white-space: nowrap;
            line-height: 1.8;
            font-size: 13px;
        }

        .empty {
            text-align: center;
            padding: 55px 15px;
            color: var(--muted);
        }

        .empty i {
            font-size: 45px;
            color: #c8b5bd;
            display: block;
            margin-bottom: 14px;
        }

        .empty strong {
            font-size: 16px;
            color: var(--dark);
        }

        .empty p {
            font-size: 13px;
            margin-top: 8px;
        }

        /* =========================
           PAGINATION
        ========================= */

        .pagination {
            margin-top: 25px;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .pagination p {
            font-size: 13px;
            color: var(--muted);
        }

        .pagination a,
        .pagination span {
            display: inline-block;
            padding: 9px 13px;
            margin: 2px;
            border: 1px solid var(--border);
            border-radius: 8px;
            text-decoration: none;
            color: var(--primary);
            font-size: 13px;
        }

        .pagination span[aria-current="page"] {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        /* =========================
           FOOTER
        ========================= */

        .footer {
            text-align: center;
            padding: 25px 10px;
            color: #a18f96;
            font-size: 13px;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 1200px) {
            .navbar {
                flex-wrap: wrap;
            }

            .nav-links {
                justify-content: flex-start;
                gap: 15px;
            }

            .filter-form {
                grid-template-columns: repeat(3, 1fr);
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 700px) {
            .navbar {
                padding: 14px 4%;
            }

            .brand-name {
                font-size: 19px;
            }

            .nav-links {
                width: 100%;
                overflow-x: auto;
                flex-wrap: nowrap;
                padding: 5px 0;
                justify-content: flex-start;
            }

            .nav-links a {
                font-size: 12px;
            }

            .main {
                width: 92%;
                padding-top: 28px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-title {
                font-size: 29px;
            }

            .page-subtitle {
                font-size: 14px;
                line-height: 1.7;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .stat-card {
                padding: 17px;
                min-height: 125px;
            }

            .stat-caption {
                font-size: 12px;
            }

            .stat-number {
                font-size: 27px;
            }

            .content-card {
                padding: 19px 14px;
            }

            .card-heading h2 {
                font-size: 19px;
            }

            .filter-form {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 420px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .filter-form {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR KURSUSKU -->

<header class="navbar">

    <a href="{{ route('home') }}" class="brand">
        <div class="brand-icon">K</div>
        <div class="brand-name">KursusKu</div>
    </a>

    <nav class="nav-links">

        <a href="{{ route('home') }}">Beranda</a>

        <a href="{{ route('courses.index') }}">Kursus</a>

        <a href="{{ route('home') }}#tentang">Tentang</a>

        <a href="{{ route('home') }}#keunggulan">Keunggulan</a>

        <a href="{{ route('enrollments.create') }}">Pendaftaran</a>

        <a href="{{ route('belajar') }}" class="nav-cta">
            Mulai Belajar ↗
        </a>

        <a href="{{ route('profile') }}" class="nav-button">
            Profil
        </a>

        <a href="{{ route('participants.index') }}" class="nav-button">
            Data Peserta
        </a>

        <a href="{{ route('audit-logs.index') }}" class="nav-button active">
            Audit Log
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-logout">
                Logout
            </button>
        </form>

    </nav>

</header>


<!-- KONTEN UTAMA -->

<main class="main">

    <div class="page-heading">

        <div>
            <div class="breadcrumb">
                Beranda / Pengelolaan / Audit Log
            </div>

            <h1 class="page-title">Audit Log</h1>

            <p class="page-subtitle">
                Pantau dan periksa seluruh aktivitas pengguna dalam sistem KursusKu.
            </p>
        </div>

        <div class="date-label">
            <i class="bi bi-calendar3"></i>
            {{ now()->translatedFormat('d F Y') }}
        </div>

    </div>


    <!-- STATISTIK -->

    <section class="stats">

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-caption">Total Aktivitas</span>
                <div class="stat-icon icon-total">
                    <i class="bi bi-activity"></i>
                </div>
            </div>
            <div class="stat-number">{{ $totalLogs }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-caption">Data Ditambahkan</span>
                <div class="stat-icon icon-create">
                    <i class="bi bi-plus-circle"></i>
                </div>
            </div>
            <div class="stat-number">{{ $totalCreate }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-caption">Data Diperbarui</span>
                <div class="stat-icon icon-update">
                    <i class="bi bi-pencil-square"></i>
                </div>
            </div>
            <div class="stat-number">{{ $totalUpdate }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-caption">Data Dihapus</span>
                <div class="stat-icon icon-delete">
                    <i class="bi bi-trash"></i>
                </div>
            </div>
            <div class="stat-number">{{ $totalDelete }}</div>
        </div>

    </section>


    <!-- RIWAYAT AKTIVITAS -->

    <section class="content-card">

        <div class="card-heading">
            <h2>
                <i class="bi bi-clock-history"></i>
                Riwayat Aktivitas
            </h2>

            <p>
                Daftar aktivitas yang tercatat secara otomatis oleh sistem KursusKu.
            </p>
        </div>


        <!-- FILTER DAN PENCARIAN -->

        <form action="{{ route('audit-logs.index') }}"
              method="GET"
              class="filter-form">

            <input
                type="text"
                name="search"
                placeholder="Cari pengguna atau deskripsi..."
                value="{{ request('search') }}"
            >

            <select name="action">
                <option value="">Semua Aktivitas</option>
                <option value="CREATE" {{ request('action') == 'CREATE' ? 'selected' : '' }}>
                    CREATE
                </option>
                <option value="UPDATE" {{ request('action') == 'UPDATE' ? 'selected' : '' }}>
                    UPDATE
                </option>
                <option value="DELETE" {{ request('action') == 'DELETE' ? 'selected' : '' }}>
                    DELETE
                </option>
            </select>

            <select name="module">
                <option value="">Semua Modul</option>
                <option value="Course" {{ request('module') == 'Course' ? 'selected' : '' }}>
                    Course
                </option>
                <option value="Participant" {{ request('module') == 'Participant' ? 'selected' : '' }}>
                    Participant
                </option>
                <option value="Enrollment" {{ request('module') == 'Enrollment' ? 'selected' : '' }}>
                    Enrollment
                </option>
            </select>

            <input
                type="date"
                name="date"
                value="{{ request('date') }}"
            >

            <button type="submit" class="btn">
                <i class="bi bi-search"></i>
                Filter
            </button>

            <a href="{{ route('audit-logs.index') }}" class="btn btn-reset">
                Reset
            </a>

        </form>


        <!-- TABEL DATA -->

        <div class="table-wrap">

            <table>

                <thead>
                    <tr>
                        <th>NO</th>
                        <th>PENGGUNA</th>
                        <th>AKTIVITAS</th>
                        <th>MODUL</th>
                        <th>ID DATA</th>
                        <th>DESKRIPSI</th>
                        <th>IP ADDRESS</th>
                        <th>WAKTU</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($logs as $index => $log)

                        <tr>

                            <td>
                                {{ $logs->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="user-name">
                                    {{ $log->user_name ?? 'Pengguna' }}
                                </div>

                                <div class="role-text">
                                    {{ ucfirst($log->role ?? '-') }}
                                </div>
                            </td>

                            <td>
                                @if($log->action == 'CREATE')
                                    <span class="badge badge-create">CREATE</span>
                                @elseif($log->action == 'UPDATE')
                                    <span class="badge badge-update">UPDATE</span>
                                @elseif($log->action == 'DELETE')
                                    <span class="badge badge-delete">DELETE</span>
                                @else
                                    <span class="badge badge-other">
                                        {{ $log->action }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <span class="module-badge">
                                    {{ $log->module ?? '-' }}
                                </span>
                            </td>

                            <td>
                                #{{ $log->record_id ?? '-' }}
                            </td>

                            <td class="description">
                                {{ $log->description ?? '-' }}
                            </td>

                            <td>
                                {{ $log->ip_address ?? '-' }}
                            </td>

                            <td class="time-text">
                                {{ $log->created_at?->format('d/m/Y') }}

                                <br>

                                <span style="color:#9b8b92;">
                                    {{ $log->created_at?->format('H:i:s') }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8">

                                <div class="empty">
                                    <i class="bi bi-inbox"></i>

                                    <strong>Belum Ada Aktivitas</strong>

                                    <p>
                                        Aktivitas pengguna akan muncul di halaman ini.
                                    </p>
                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <!-- PAGINATION -->

        <div class="pagination">
            {{ $logs->links() }}
        </div>

    </section>

    <div class="footer">
        © {{ date('Y') }} KursusKu. Semua Hak Dilindungi.
    </div>

</main>

</body>
</html>
