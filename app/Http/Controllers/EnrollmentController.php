<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class EnrollmentController extends Controller
{
    /**
     * Menampilkan formulir pendaftaran.
     */
    public function create()
    {
        $participants = Participant::orderBy('name')->get();
        $courses = Course::orderBy('name')->get();
        $availability = $this->getAvailability();

        return view('enrollments.create', compact(
            'participants',
            'courses',
            'availability'
        ));
    }

    /**
     * Menampilkan laporan enrollment.
     * Mendukung pencarian, filter status, dan pagination.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = trim((string) $request->query('status'));

        $allowedStatuses = [
            'registered',
        ];

        $enrollments = Enrollment::with([
            'participant',
            'course',
        ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {

                    // Pencarian nama dan email enrollment.
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")

                        // Pencarian data peserta.
                        ->orWhereHas('participant', function ($participant) use ($search) {
                            $participant->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        })

                        // Pencarian nama kursus.
                        ->orWhereHas('course', function ($course) use ($search) {
                            $course->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when(
                in_array($status, $allowedStatuses, true),
                function ($query) use ($status) {
                    $query->where('status', $status);
                }
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('enrollments.index', compact(
            'enrollments',
            'search',
            'status'
        ));
    }

    /**
     * Memvalidasi dan menampilkan preview pendaftaran.
     */
    public function preview(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'course_id' => 'required|integer|exists:courses,id',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'course_id.required' => 'Silakan pilih kursus.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $course = Course::findOrFail($validated['course_id']);

        if ($course->status !== 'open') {
            throw ValidationException::withMessages([
                'course_id' => 'Maaf, kursus ini sedang tidak dibuka.',
            ]);
        }

        $enrolled = Enrollment::where(
            'course_id',
            $course->id
        )->count();

        if ($enrolled >= (int) $course->quota) {
            throw ValidationException::withMessages([
                'course_id' => 'Maaf, kursus ini sudah penuh.',
            ]);
        }

        $participant = Participant::where(
            'email',
            $validated['email']
        )->first();

        if ($participant && Enrollment::where(
            'participant_id',
            $participant->id
        )->where('course_id', $course->id)->exists()) {
            throw ValidationException::withMessages([
                'email' => 'Email ini sudah terdaftar pada kursus tersebut.',
            ]);
        }

        // Simpan foto sementara agar tidak hilang saat preview.
        if ($request->hasFile('photo')) {
            $oldTempPhoto = session('registration_temp_photo');

            if ($oldTempPhoto) {
                Storage::disk('public')->delete($oldTempPhoto);
            }

            $tempPhoto = $request->file('photo')
                ->store('temp/participants', 'public');

            session(['registration_temp_photo' => $tempPhoto]);
        }

        $tempPhoto = session('registration_temp_photo');

        $photoName = $tempPhoto
            ? basename($tempPhoto)
            : null;

        return view('enrollments.preview', [
            'course' => $course,
            'formData' => $validated,
            'photoName' => $photoName,
            'tempPhoto' => $tempPhoto,
        ]);
    }

    /**
     * Menyimpan pendaftaran internal maupun pengunjung.
     */
    public function store(Request $request)
    {
        /*
         * PENDAFTARAN INTERNAL
         * Menggunakan peserta yang sudah tersimpan.
         */
        if ($request->filled('participant_id')) {
            $data = $request->validate([
                'participant_id' => [
                    'required',
                    'integer',
                    'exists:participants,id',
                ],
                'course_id' => [
                    'required',
                    'integer',
                    'exists:courses,id',
                ],
            ]);

            DB::transaction(function () use ($data) {
                $course = Course::whereKey($data['course_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($course->status !== 'open') {
                    throw ValidationException::withMessages([
                        'course_id' => 'Kursus ini sedang tidak dibuka.',
                    ]);
                }

                $participant = Participant::findOrFail(
                    $data['participant_id']
                );

                $duplicate = Enrollment::where(
                    'participant_id',
                    $participant->id
                )->where('course_id', $course->id)->exists();

                if ($duplicate) {
                    throw ValidationException::withMessages([
                        'course_id' =>
                            'Peserta ini sudah terdaftar pada kursus tersebut.',
                    ]);
                }

                $enrolled = Enrollment::where(
                    'course_id',
                    $course->id
                )->count();

                if ($enrolled >= (int) $course->quota) {
                    throw ValidationException::withMessages([
                        'course_id' =>
                            'Kursus sudah penuh. Silakan pilih kursus lain.',
                    ]);
                }

                Enrollment::create([
                    'participant_id' => $participant->id,
                    'course_id' => $course->id,
                    'name' => $participant->name,
                    'email' => $participant->email,
                    'status' => 'registered',
                ]);
            });

            return redirect()
                ->route('enrollments.index')
                ->with('success', 'Enrollment berhasil disimpan.');
        }

        /*
         * PENDAFTARAN PENGUNJUNG
         */
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'course_id' => 'required|integer|exists:courses,id',
        ]);

        $tempPhoto = session('registration_temp_photo');

        if ($tempPhoto && !str_starts_with($tempPhoto, 'temp/participants/')) {
            $tempPhoto = null;
        }

        $oldPhoto = null;
        $newPhoto = null;

        DB::transaction(function () use (
            $validated,
            $tempPhoto,
            &$oldPhoto,
            &$newPhoto
        ) {
            $course = Course::whereKey($validated['course_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($course->status !== 'open') {
                throw ValidationException::withMessages([
                    'course_id' => 'Kursus ini sedang tidak dibuka.',
                ]);
            }

            $enrolled = Enrollment::where(
                'course_id',
                $course->id
            )->count();

            if ($enrolled >= (int) $course->quota) {
                throw ValidationException::withMessages([
                    'course_id' => 'Kursus sudah penuh.',
                ]);
            }

            // Cari peserta berdasarkan email.
            $participant = Participant::where(
                'email',
                $validated['email']
            )->first();

            // Buat peserta jika email belum terdaftar.
            if (!$participant) {
                $participant = Participant::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'phone' => $validated['phone'] ?? null,
                ]);
            } elseif (!empty($validated['phone'])) {
                $participant->update([
                    'phone' => $validated['phone'],
                ]);
            }

            // Cegah peserta mendaftar dua kali pada kursus yang sama.
            $duplicate = Enrollment::where(
                'participant_id',
                $participant->id
            )->where('course_id', $course->id)->exists();

            if ($duplicate) {
                throw ValidationException::withMessages([
                    'email' =>
                        'Email ini sudah terdaftar pada kursus tersebut.',
                ]);
            }

            // Pindahkan foto sementara ke folder foto peserta.
            if (
                $tempPhoto &&
                Storage::disk('public')->exists($tempPhoto)
            ) {
                $oldPhoto = $participant->photo;

                $newPhoto = 'participants/' . basename($tempPhoto);

                Storage::disk('public')->copy(
                    $tempPhoto,
                    $newPhoto
                );

                $participant->update([
                    'photo' => $newPhoto,
                ]);
            }

            // Simpan data enrollment.
            Enrollment::create([
                'participant_id' => $participant->id,
                'course_id' => $course->id,
                'name' => $participant->name,
                'email' => $participant->email,
                'status' => 'registered',
            ]);
        });

        // Bersihkan foto sementara setelah berhasil.
        if ($tempPhoto) {
            Storage::disk('public')->delete($tempPhoto);
        }

        // Hapus foto lama jika peserta menggantinya.
        if ($oldPhoto && $oldPhoto !== $newPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        $request->session()->forget('registration_temp_photo');

        return redirect()
            ->route('enrollments.create')
            ->with('success', 'Pendaftaran kursus berhasil disimpan!');
    }

    /**
     * Menghitung ketersediaan kursi.
     */
    private function getAvailability()
    {
        $courses = Course::orderBy('id')->get();

        $enrollmentCounts = Enrollment::selectRaw(
            'course_id, COUNT(*) as total'
        )
            ->groupBy('course_id')
            ->pluck('total', 'course_id');

        return $courses->mapWithKeys(function ($course) use (
            $enrollmentCounts
        ) {
            $enrolled = (int) (
                $enrollmentCounts[$course->id] ?? 0
            );

            $capacity = (int) $course->quota;

            return [
                $course->id => [
                    'name' => $course->name,
                    'capacity' => $capacity,
                    'enrolled' => $enrolled,
                    'remaining' => max(0, $capacity - $enrolled),
                    'status' => $course->status,
                ],
            ];
        });
    }

    /**
     * Mengecek ketersediaan kursi melalui Ajax.
     */
    public function availability($course)
    {
        $course = Course::findOrFail($course);

        $enrolled = Enrollment::where(
            'course_id',
            $course->id
        )->count();

        $capacity = (int) $course->quota;
        $remaining = max(0, $capacity - $enrolled);

        return response()->json([
            'id' => $course->id,
            'course' => $course->name,
            'capacity' => $capacity,
            'enrolled' => $enrolled,
            'remaining' => $remaining,
            'is_full' => $remaining === 0,
            'is_open' => $course->status === 'open',
        ]);
    }
}
