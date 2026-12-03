<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ParticipantController extends Controller
{
    // ==========================================
    // DAFTAR PESERTA
    // ==========================================

    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));

        $participants = Participant::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('participants.index', compact(
            'participants',
            'search'
        ));
    }

    // ==========================================
    // FORM TAMBAH PESERTA
    // ==========================================

    public function create()
    {
        return view('participants.create');
    }

    // ==========================================
    // SIMPAN PESERTA
    // ==========================================

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:120|unique:participants,email',
            'phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'name.required' => 'Nama peserta wajib diisi.',
            'email.required' => 'Email peserta wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email peserta sudah terdaftar.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('participants', 'public');
        }

        Participant::create($validated);

        return redirect()
            ->route('participants.index')
            ->with('success', 'Peserta berhasil ditambahkan!');
    }

    // ==========================================
    // DETAIL PESERTA
    // ==========================================

    public function show(Participant $participant)
    {
        $participant->load('enrollments.course');

        return view('participants.show', compact('participant'));
    }

    // ==========================================
    // FORM EDIT PESERTA
    // ==========================================

    public function edit(Participant $participant)
    {
        return view('participants.edit', compact('participant'));
    }

    // ==========================================
    // UPDATE PESERTA
    // ==========================================

    public function update(Request $request, Participant $participant)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => [
                'required',
                'email',
                'max:120',
                Rule::unique('participants', 'email')->ignore($participant->id),
            ],
            'phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'name.required' => 'Nama peserta wajib diisi.',
            'email.required' => 'Email peserta wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan peserta lain.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        if ($request->hasFile('photo')) {
            $oldPhoto = $participant->photo;

            $validated['photo'] = $request->file('photo')
                ->store('participants', 'public');

            $participant->update($validated);

            if ($oldPhoto && Storage::disk('public')->exists($oldPhoto)) {
                Storage::disk('public')->delete($oldPhoto);
            }
        } else {
            unset($validated['photo']);
            $participant->update($validated);
        }

        return redirect()
            ->route('participants.show', $participant)
            ->with('success', 'Data peserta berhasil diperbarui!');
    }

    // ==========================================
    // HAPUS PESERTA (KHUSUS ADMIN)
    // ==========================================

    public function destroy(Participant $participant)
    {
        abort_unless(
            auth()->user()?->isAdmin(),
            403,
            'Hanya Admin yang boleh menghapus peserta.'
        );

        // Peserta yang memiliki riwayat pendaftaran tidak boleh dihapus.
        if ($participant->enrollments()->exists()) {
            return redirect()
                ->route('participants.index')
                ->with(
                    'error',
                    'Peserta tidak dapat dihapus karena memiliki riwayat pendaftaran.'
                );
        }

        if ($participant->photo &&
            Storage::disk('public')->exists($participant->photo)) {
            Storage::disk('public')->delete($participant->photo);
        }

        $participant->delete();

        return redirect()
            ->route('participants.index')
            ->with('success', 'Peserta berhasil dihapus!');
    }
}
