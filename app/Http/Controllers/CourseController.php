<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    // Menampilkan daftar kursus
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = trim((string) $request->query('status'));

        $allowedStatuses = ['open', 'closed', 'draft'];

        $courses = Course::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                      ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->when(
                in_array($status, $allowedStatuses, true),
                function ($query) use ($status) {
                    $query->where('status', $status);
                }
            )
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('courses.index', compact(
            'courses',
            'search',
            'status'
        ));
    }

    // Form tambah kursus
    public function create()
    {
        return view('courses.create');
    }

    // Menyimpan kursus beserta gambar
    public function store(StoreCourseRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')
                ->store('courses/covers', 'public');
        }

        if ($request->hasFile('icon')) {
            $data['icon'] = $request->file('icon')
                ->store('courses/icons', 'public');
        }

        Course::create($data);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Kursus berhasil ditambahkan!');
    }

    // Detail kursus
    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }

    // Form edit kursus
    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    // Memperbarui kursus beserta gambar
    public function update(
        UpdateCourseRequest $request,
        Course $course
    ) {
        $data = $request->validated();

        if ($request->hasFile('cover')) {
            if ($course->cover) {
                Storage::disk('public')->delete($course->cover);
            }

            $data['cover'] = $request->file('cover')
                ->store('courses/covers', 'public');
        }

        if ($request->hasFile('icon')) {
            if ($course->icon) {
                Storage::disk('public')->delete($course->icon);
            }

            $data['icon'] = $request->file('icon')
                ->store('courses/icons', 'public');
        }

        $course->update($data);

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Kursus berhasil diperbarui!');
    }

    // Menghapus kursus (KHUSUS ADMIN)
    public function destroy(Course $course)
    {
        abort_unless(
            auth()->user()?->isAdmin(),
            403,
            'Hanya Admin yang boleh menghapus kursus.'
        );

        if ($course->enrollments()->exists()) {
            return redirect()
                ->route('courses.index')
                ->with(
                    'error',
                    'Kursus tidak dapat dihapus karena sudah memiliki pendaftar.'
                );
        }

        if ($course->cover) {
            Storage::disk('public')->delete($course->cover);
        }

        if ($course->icon) {
            Storage::disk('public')->delete($course->icon);
        }

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Kursus berhasil dihapus!');
    }
}
