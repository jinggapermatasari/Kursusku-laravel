<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | QUERY DATA KURSUS
    |--------------------------------------------------------------------------
    */

    private function courseQuery(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = trim((string) $request->query('status'));

        $allowedStatuses = ['open', 'closed', 'draft'];

        return Course::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                      ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->when(
                in_array($status, $allowedStatuses, true),
                fn ($query) => $query->where('status', $status)
            )
            ->orderBy('name');
    }

    /*
    |--------------------------------------------------------------------------
    | QUERY DATA PESERTA
    |--------------------------------------------------------------------------
    */

    private function participantQuery(Request $request)
    {
        $search = trim((string) $request->query('q'));

        return Participant::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest();
    }

    /*
    |--------------------------------------------------------------------------
    | QUERY DATA PENDAFTARAN
    |--------------------------------------------------------------------------
    */

    private function enrollmentQuery(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = trim((string) $request->query('status'));

        return Enrollment::with(['participant', 'course'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhereHas('participant', function ($participant) use ($search) {
                          $participant->where('name', 'like', "%{$search}%")
                              ->orWhere('email', 'like', "%{$search}%");
                      })
                      ->orWhereHas('course', function ($course) use ($search) {
                          $course->where('name', 'like', "%{$search}%");
                      });
                });
            })
            ->when($status !== '', function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest();
    }

    /*
    |--------------------------------------------------------------------------
    | DOWNLOAD CSV
    |--------------------------------------------------------------------------
    */

    private function csvDownload($filename, $headers, $rows)
    {
        return response()->streamDownload(function () use ($headers, $rows) {
            $file = fopen('php://output', 'w');

            // BOM agar karakter Indonesia terbaca dengan baik di Excel.
            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, $headers, ';');

            foreach ($rows as $row) {
                fputcsv($file, $row, ';');
            }

            fclose($file);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT KURSUS CSV
    |--------------------------------------------------------------------------
    */

    public function coursesCsv(Request $request)
    {
        $courses = $this->courseQuery($request)->get();

        $rows = $courses->map(function ($course) {
            return [
                $course->code,
                $course->name,
                $course->fee,
                $course->quota,
                $course->start_date
                    ? Carbon::parse($course->start_date)->format('d-m-Y')
                    : '-',
                ucfirst($course->status),
            ];
        });

        return $this->csvDownload(
            'data-kursus-' . date('Y-m-d') . '.csv',
            [
                'Kode Kursus',
                'Nama Kursus',
                'Biaya',
                'Kuota',
                'Tanggal Mulai',
                'Status',
            ],
            $rows
        );
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT KURSUS PDF
    |--------------------------------------------------------------------------
    */

    public function coursesPdf(Request $request)
    {
        $courses = $this->courseQuery($request)->get();

        $pdf = Pdf::loadView('exports.courses-pdf', [
            'courses' => $courses,
            'printedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('data-kursus-' . date('Y-m-d') . '.pdf');
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT PESERTA CSV
    |--------------------------------------------------------------------------
    */

    public function participantsCsv(Request $request)
    {
        $participants = $this->participantQuery($request)->get();

        $rows = $participants->map(function ($participant) {
            return [
                $participant->name,
                $participant->email,
                $participant->phone ?? '-',
            ];
        });

        return $this->csvDownload(
            'data-peserta-' . date('Y-m-d') . '.csv',
            [
                'Nama Peserta',
                'Email',
                'Nomor Telepon',
            ],
            $rows
        );
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT PESERTA PDF
    |--------------------------------------------------------------------------
    */

    public function participantsPdf(Request $request)
    {
        $participants = $this->participantQuery($request)->get();

        $pdf = Pdf::loadView('exports.participants-pdf', [
            'participants' => $participants,
            'printedAt' => now(),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('data-peserta-' . date('Y-m-d') . '.pdf');
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT PENDAFTARAN CSV
    |--------------------------------------------------------------------------
    */

    public function enrollmentsCsv(Request $request)
    {
        $enrollments = $this->enrollmentQuery($request)->get();

        $rows = $enrollments->map(function ($enrollment) {
            return [
                $enrollment->participant->name
                    ?? $enrollment->name
                    ?? '-',

                $enrollment->participant->email
                    ?? $enrollment->email
                    ?? '-',

                $enrollment->course->name ?? '-',

                $enrollment->course && $enrollment->course->start_date
                    ? Carbon::parse($enrollment->course->start_date)->format('d-m-Y')
                    : '-',

                ucfirst($enrollment->status),
            ];
        });

        return $this->csvDownload(
            'data-pendaftaran-' . date('Y-m-d') . '.csv',
            [
                'Nama Peserta',
                'Email',
                'Nama Kursus',
                'Tanggal Mulai',
                'Status',
            ],
            $rows
        );
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT PENDAFTARAN PDF
    |--------------------------------------------------------------------------
    */

    public function enrollmentsPdf(Request $request)
    {
        $enrollments = $this->enrollmentQuery($request)->get();

        $pdf = Pdf::loadView('exports.enrollments-pdf', [
            'enrollments' => $enrollments,
            'printedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('data-pendaftaran-' . date('Y-m-d') . '.pdf');
    }
}
