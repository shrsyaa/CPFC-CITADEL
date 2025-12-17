<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;



class dashboardController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user(); // editor & Laravel aman
        return view('dashboard.index', compact('user'));
    }
    public function data(Request $request)
    {
        $start    = $request->start_date;
        $end      = $request->end_date;
        $kategori = $request->kategori;
        $daop     = $request->daop;

        // BASE QUERY (dipakai semua chart + summary)
        $base = DB::table('lkp');

        // filter tanggal (pakai whereDate biar aman)
        if ($start && $end) {
            $base->whereBetween(DB::raw('DATE(tanggal_kasus)'), [$start, $end]);
        } elseif ($start) {
            $base->whereDate('tanggal_kasus', '>=', $start);
        } elseif ($end) {
            $base->whereDate('tanggal_kasus', '<=', $end);
        }

        if ($kategori) {
            $base->where('kategori', $kategori);
        }

        if ($daop) {
            $base->where('daop_divre', $daop);
        }

        // SUMMARY CARD
        $summary = [
            'total' => (clone $base)->count(),

            'diterima' => (clone $base)->where('status', 'OPEN')->count(),
            'selesai' => (clone $base)->where('status', 'CLOSED')->count(),
            'verification' => (clone $base)->where('status', 'VERIFICATION')->count(),

            // NOTE: ini sekarang sama persis dengan diterima (OPEN)
            // kalau definisinya beda, ganti statusnya di sini
            'dalam_proses' => (clone $base)->where('status', 'OPEN')->count(),

            'ditunda' => (clone $base)->where('status', 'DITUNDA')->count(),
        ];

        // ✅ LINE CHART: wajib pakai base yang sudah difilter (sebelumnya kamu pakai DB::table('lkp') lagi)
        $line = (clone $base)
            ->whereNotNull('tanggal_kasus')
            ->selectRaw("
                EXTRACT(YEAR FROM tanggal_kasus) as tahun,
                EXTRACT(MONTH FROM tanggal_kasus) as bulan,
                COUNT(*) as total
            ")
            ->groupBy('tahun', 'bulan')
            ->orderBy('tahun')
            ->orderBy('bulan')
            ->get();

        // UNIT
        $unit = (clone $base)
            ->select('unit_pic', DB::raw('COUNT(*) as total'))
            ->whereNotNull('unit_pic')
            ->groupBy('unit_pic')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // ✅ DIRESPON: normalisasi "Ya/Tidak" biar chart kebaca walau isi data beda-beda
        $direspon = (clone $base)
            ->selectRaw("
                CASE
                    WHEN LOWER(TRIM(COALESCE(direspon,''))) IN ('ya','y','yes','1','true','iya') THEN 'Ya'
                    WHEN LOWER(TRIM(COALESCE(direspon,''))) IN ('tidak','t','no','0','false') THEN 'Tidak'
                    ELSE NULL
                END as direspon,
                COUNT(*) as total
            ")
            ->whereNotNull('direspon')
            ->groupBy('direspon')
            ->get();

        // FILTER DROPDOWN (opsional: bisa pakai base juga kalau mau ikut filter)
        $filters = [
            'kategori' => DB::table('lkp')
                ->select('kategori')
                ->whereNotNull('kategori')
                ->distinct()
                ->orderBy('kategori')
                ->pluck('kategori'),

            'daop' => DB::table('lkp')
                ->select('daop_divre')
                ->whereNotNull('daop_divre')
                ->distinct()
                ->orderBy('daop_divre')
                ->pluck('daop_divre'),
        ];

        return response()->json([
            'summary'  => $summary,
            'line'     => $line,
            'unit'     => $unit,
            'direspon' => $direspon,
            'filters'  => $filters,
        ]);
    }


   private function onlySuperadmin()
    {
        if (
            !Auth::check() ||
            Auth::user()->role->role_name !== 'superadmin'
        ) {
            abort(403, 'Unauthorized');
        }
    }


    public function user()
    {
        $this->onlySuperadmin();

        $users = DB::table('users')
            ->join('roles', 'users.role_id', '=', 'roles.id')
            ->select(
                'users.user_id',
                'users.full_name',
                'users.email',
                'users.created_at',
                'users.access_status',
                'roles.role_name'
        )
        ->get();

        return view('dashboard.user', compact('users'));
    }

    public function updateUser(Request $request, $id)
    {
        $request->validate([
            'full_name'     => 'required|string|max:255',
            'email'         => 'required|email',
            'access_status' => 'required|string',
            'role_id'       => 'required|exists:roles,id',
        ]);

    // ⚠️ PAKAI user_id, BUKAN id
        $user = User::where('user_id', $id)->firstOrFail();

        $user->full_name     = $request->full_name;
        $user->email         = $request->email;
        $user->access_status = $request->access_status;
        $user->role_id       = $request->role_id;

        $user->save();

        return response()->json(['success' => true]);
    }

    public function inputData()
    {
        return view('dashboard.input-data');
    }

    public function kpi()
    {
        $this->onlySuperadmin();
        return view('dashboard.kpi');
    }

    public function logAktivitas()
    {
        $logs = ActivityLog::with('user')
            ->latest()
            ->limit(100)
            ->get();

        return view('dashboard.log-aktivitas', compact('logs'));
    }

    public function profile() 
    {
        return view('dashboard.profil');
    }
    
    public function updateProfile(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')
                    ->ignore($user->user_id, 'user_id'),
            ],

            'phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // ⬇️ SESUAIKAN DENGAN DATABASE
        $user->full_name = $request->full_name;
        $user->email     = strtolower($request->email);
        $user->phone     = $request->phone;

        if ($request->hasFile('photo')) {
            if ($user->photo) {
                Storage::disk('public')->delete($user->photo);
            }

            $user->photo = $request->file('photo')->store('profile', 'public');
        }

    // ⬅️ INI WAJIB ADA
        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui');
    }

    public function changePassword()
    {
        return view('dashboard.ganti-pw');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Password lama tidak sesuai'
            ]);
        }

        DB::table('users')
            ->where('user_id', $user->user_id)
            ->update([
                'password' => Hash::make($request->password),
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('dashboard.profile')
            ->with('success', 'Password berhasil diperbarui');

    }
    

    
}