<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Pendaftaran - KursusKu</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333333;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #800020;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }

        .brand {
            color: #800020;
            font-size: 22px;
            font-weight: bold;
            margin: 0 0 5px;
        }

        .subtitle {
            color: #590018;
            font-size: 15px;
            font-weight: bold;
            margin: 0 0 7px;
        }

        .date {
            color: #666666;
            font-size: 9px;
        }

        .summary {
            margin-bottom: 12px;
            padding: 9px;
            background-color: #f8edf0;
            border-left: 4px solid #800020;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #800020;
            color: #ffffff;
            padding: 10px 7px;
            text-align: center;
            font-size: 9px;
            border: 1px solid #800020;
        }

        td {
            padding: 9px 7px;
            border: 1px solid #dddddd;
            text-align: center;
            word-wrap: break-word;
        }

        tbody tr:nth-child(even) {
            background-color: #faf2f4;
        }

        .name {
            text-align: left;
        }

        .footer {
            margin-top: 22px;
            padding-top: 8px;
            border-top: 1px solid #dddddd;
            text-align: center;
            color: #777777;
            font-size: 8px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1 class="brand">KursusKu</h1>
        <h2 class="subtitle">Laporan Data Pendaftaran</h2>
        <div class="date">
            Tanggal Cetak: {{ $printedAt->format('d-m-Y H:i') }}
        </div>
    </div>

    <div class="summary">
        <strong>Total Data Pendaftaran:</strong>
        {{ $enrollments->count() }} pendaftaran
    </div>

    <table>
        <thead>
            <tr>
                <th width="6%">No</th>
                <th width="23%">Nama Peserta</th>
                <th width="25%">Email</th>
                <th width="22%">Nama Kursus</th>
                <th width="14%">Tanggal Mulai</th>
                <th width="10%">Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($enrollments as $index => $enrollment)
                <tr>
                    <td>{{ $index + 1 }}</td>

                    <td class="name">
                        {{ $enrollment->participant->name ?? $enrollment->name ?? '-' }}
                    </td>

                    <td>
                        {{ $enrollment->participant->email ?? $enrollment->email ?? '-' }}
                    </td>

                    <td class="name">
                        {{ $enrollment->course->name ?? '-' }}
                    </td>

                    <td>
                        {{ $enrollment->course && $enrollment->course->start_date
                            ? \Carbon\Carbon::parse($enrollment->course->start_date)->format('d-m-Y')
                            : '-' }}
                    </td>

                    <td>
                        {{ ucfirst($enrollment->status ?? '-') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada data pendaftaran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini dibuat secara otomatis oleh sistem KursusKu.
    </div>

</body>
</html>
