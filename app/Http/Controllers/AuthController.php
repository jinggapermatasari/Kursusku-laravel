<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class AuthController extends Controller
{
    // LOGIN
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password yang kamu masukkan salah.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Login berhasil. Selamat datang di KursusKu!');
    }

    // REGISTER
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Akun yang mendaftar sendiri menjadi operator.
        // Role admin diberikan secara manual oleh pengelola.
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'operator',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Akun berhasil dibuat. Selamat datang di KursusKu!');
    }

    // DASHBOARD DAN ADVANCED ANALYTICS
    public function dashboard()
    {
        // =====================================
        // 1. DATA KPI
        // =====================================

        $totalCourses = Course::count();

        $totalParticipants = Participant::count();

        $totalEnrollments = Enrollment::count();


        // =====================================
        // 2. GRAFIK PENDAFTARAN PER KURSUS
        // =====================================

        $enrollmentsPerCourse = Enrollment::query()
            ->join('courses', 'enrollments.course_id', '=', 'courses.id')
            ->select('courses.name as course_name')
            ->selectRaw('COUNT(enrollments.id) as total')
            ->groupBy('courses.id', 'courses.name')
            ->orderByDesc('total')
            ->get();


        // =====================================
        // 3. GRAFIK TREN PENDAFTARAN 6 BULAN
        // =====================================

        $trendLabels = [];
        $trendData = [];

        for ($i = 5; $i >= 0; $i--) {

            $month = Carbon::now()
                ->subMonths($i)
                ->startOfMonth();

            $total = Enrollment::whereYear(
                    'created_at',
                    $month->year
                )
                ->whereMonth(
                    'created_at',
                    $month->month
                )
                ->count();

            $trendLabels[] = $month->translatedFormat('M Y');

            $trendData[] = $total;
        }


        // =====================================
        // 4. KIRIM DATA KE HALAMAN DASHBOARD
        // =====================================

        return view('auth.dashboard', compact(
            'totalCourses',
            'totalParticipants',
            'totalEnrollments',
            'enrollmentsPerCourse',
            'trendLabels',
            'trendData'
        ));
    }

    // PROFIL
    public function profile()
    {
        return view('auth.profile');
    }

    // LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Kamu berhasil logout.');
    }

    // HALAMAN LUPA PASSWORD
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    // PROSES GANTI PASSWORD
    public function sendResetLink(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.exists' => 'Email belum terdaftar.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::where('email', $validated['email'])->firstOrFail();

        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()->route('login')
            ->with('success', 'Password berhasil diubah. Silakan login kembali.');
    }
}
