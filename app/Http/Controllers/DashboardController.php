<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Tamu;
use App\Models\Kategori;

class DashboardController extends Controller
{




public function daftartamu()
{
    $tamu = Tamu::all(); // ambil semua tamu
    return view('dashboard.admin.daftartamu', compact('tamu'));
}


    /**
     * Halaman Dashboard utama (Admin)
     */
    public function dashboard()
    {
        // Total Tamu
        $totalTamu = \App\Models\Tamu::count();
        $tamuHadir = \App\Models\Tamu::where('status_datang', 1)->count();
        $tamuBelumHadir = $totalTamu - $tamuHadir;

        // Total Pax
        $totalPax = \App\Models\Tamu::sum('jumlah_tamu');
        $paxHadir = \App\Models\Tamu::where('status_datang', 1)->sum('jumlah_tamu');

        // Persentase
        $persenKehadiran = $totalTamu > 0 ? round(($tamuHadir / $totalTamu) * 100, 1) : 0;

        // Kategori dengan tamu terbanyak
        $kategoriTerbanyak = \App\Models\Tamu::selectRaw('id_kategori, COUNT(*) as total')
                                             ->groupBy('id_kategori')
                                             ->orderByRaw('COUNT(*) DESC')
                                             ->limit(1)
                                             ->with('kategori')
                                             ->first();

        // Tamu baru hari ini
        $tamuHariIni = \App\Models\Tamu::whereDate('created_at', \Carbon\Carbon::today())->count();

        // Tamu hadir hari ini
        $tamuHadirHariIni = \App\Models\Tamu::where('status_datang', 1)
                                            ->whereDate('updated_at', \Carbon\Carbon::today())
                                            ->count();

        // Recent tamu (5 terbaru)
        $recentTamu = \App\Models\Tamu::orderBy('created_at', 'desc')
                                      ->limit(5)
                                      ->get();

        // Recent check-in (5 terbaru yang hadir)
        $recentCheckIn = \App\Models\Tamu::where('status_datang', 1)
                                         ->orderBy('updated_at', 'desc')
                                         ->limit(5)
                                         ->get();

        // Statistik per kategori
        $kategoriAcara = \DB::table('kategori_undangan')->get();
        $statistikKategori = \App\Models\Tamu::selectRaw('id_kategori, COUNT(*) as total, SUM(CASE WHEN status_datang = 1 THEN 1 ELSE 0 END) as hadir')
                                             ->groupBy('id_kategori')
                                             ->with('kategori')
                                             ->get();

        // Waktu check-in earliest dan latest
        $waktCheckIn = \App\Models\Tamu::where('status_datang', 1)
                                       ->selectRaw('MIN(updated_at) as waktu_pertama, MAX(updated_at) as waktu_terakhir')
                                       ->first();

        // Data chart per jam (Hari ini)
        $chartDataHarian = \App\Models\Tamu::where('status_datang', 1)
                                           ->whereDate('updated_at', \Carbon\Carbon::today())
                                           ->selectRaw('HOUR(updated_at) as jam, COUNT(*) as total')
                                           ->groupBy('jam')
                                           ->orderBy('jam', 'asc')
                                           ->get();

        // Format data untuk chart
        $jam_labels = [];
        $jam_data = [];
        for ($i = 9; $i <= 18; $i++) {
            $jam_labels[] = str_pad($i, 2, '0', STR_PAD_LEFT) . ':00';
            $total = $chartDataHarian->where('jam', $i)->first()?->total ?? 0;
            $jam_data[] = $total;
        }

        return view('dashboard.admin.dashboard', compact(
            'totalTamu', 'tamuHadir', 'tamuBelumHadir', 'totalPax', 'paxHadir',
            'persenKehadiran', 'kategoriTerbanyak', 'tamuHariIni', 'tamuHadirHariIni',
            'recentTamu', 'recentCheckIn', 'kategoriAcara', 'statistikKategori',
            'jam_labels', 'jam_data', 'waktCheckIn'
        ));
    }

    /**
     * Data Tamu
     */
    // public function daftartamu()
    // {
    //     return view('dashboard.admin.daftartamu');
    // }
public function storeTamu(Request $request)
{
    $request->validate([
        'nama' => 'required|string|max:255',
        'email' => 'required|email|unique:tamu,email',
        'no_telp' => 'required|string|max:20',
    ]);

    $barcode = 'TAMU' . strtoupper(Str::random(6)); // generate kode unik

    Tamu::create([
        'nama' => $request->nama,
        'email' => $request->email,
        'no_telp' => $request->no_telp,
        'status_datang' => false,
        'barcode' => $barcode,
    ]);

    return redirect()->route('dashboard.daftartamu')->with('success', 'Tamu berhasil ditambahkan!');
}
    /**
     * Data Akun
     */
    public function dataakun()
    {
        return view('dashboard.admin.dataakun');
    }

    /**
     * Data Staf
     */
    public function datastaf(Request $request)
    {
        $search = $request->get('search');
        $role = $request->get('role');

        $query = \App\Models\User::query();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        if ($role) {
            $query->where('role', $role);
        }

        $users = $query->paginate(12);
        $totalUsers = \App\Models\User::count();
        $adminCount = \App\Models\User::where('role', 'admin')->count();
        $staffCount = \App\Models\User::where('role', 'staff')->count();
        $tamuCount = \App\Models\User::where('role', 'tamu')->count();

        return view('dashboard.admin.datastaf', compact(
            'users',
            'totalUsers',
            'adminCount',
            'staffCount',
            'tamuCount',
            'search',
            'role'
        ));
    }

    /**
     * Tamu Belum Datang
     */
    public function datatamubelumdatang(Request $request)
    {
        $search = $request->get('search');
        $id_kategori = $request->get('id_kategori');

        $query = \App\Models\Tamu::where('status_datang', 0);

        if ($search) {
            $query->where('nama', 'like', '%' . $search . '%');
        }

        if ($id_kategori) {
            $query->where('id_kategori', $id_kategori);
        }

        $tamu = $query->paginate(12);
        $kategoriAcara = \DB::table('kategori_undangan')->get();

        return view('dashboard.admin.datatamubelumdatang', compact('tamu', 'kategoriAcara'));
    }

    /**
     * Tamu Datang
     */
    public function datatamudatang(Request $request)
    {
        $search = $request->get('search');
        $id_kategori = $request->get('id_kategori');

        $query = \App\Models\Tamu::where('status_datang', 1);

        if ($search) {
            $query->where('nama', 'like', '%' . $search . '%');
        }

        if ($id_kategori) {
            $query->where('id_kategori', $id_kategori);
        }

        $tamu = $query->paginate(12);
        $kategoriAcara = \DB::table('kategori_undangan')->get();

        return view('dashboard.admin.datatamudatang', compact('tamu', 'kategoriAcara'));
    }

    /**
     * Generate QR (GET & POST)
     */
    public function qrcode(Request $request)
    {
        $kategoriUndangan = \DB::table('kategori_undangan')->get();

        if ($request->isMethod('post')) {
            // logic generate QR Code
        }
        return view('dashboard.admin.qrcode', compact('kategoriUndangan'));
    }

    /**
     * Scan QR (GET & POST)
     */
  public function scanqr(Request $request)
    {
        if ($request->isMethod('post')) {
            // logic generate QR Code
        }
        return view('dashboard.admin.scanqr');
    }

    /**
     * Laporan (GET & POST)
     */
    public function laporan(Request $request)
    {
        $id_kategori = $request->get('id_kategori');

        // Query dasar
        $query = \App\Models\Tamu::query();

        // Filter kategori jika ada
        if ($id_kategori) {
            $query->where('id_kategori', $id_kategori);
        }

        // Ambil data - gunakan clone untuk statistik agar tidak mengubah query utama
        $queryClone = clone $query;
        $totalTamu = $queryClone->count();

        $queryClone2 = clone $query;
        $tamuHadir = $queryClone2->where('status_datang', 1)->count();

        $tamuBelumHadir = $totalTamu - $tamuHadir;

        $queryClone3 = clone $query;
        $totalPax = $queryClone3->sum('jumlah_tamu');

        $queryClone4 = clone $query;
        $paxHadir = $queryClone4->where('status_datang', 1)->sum('jumlah_tamu');

        $paxBelum = $totalPax - $paxHadir;

        // Data detail tamu - SEMUA tamu (hadir dan belum hadir)
        $tamu = $query->orderBy('status_datang', 'desc')
                      ->orderBy('nama', 'asc')
                      ->paginate(15);

        // Kategori untuk filter
        $kategoriAcara = \DB::table('kategori_undangan')->get();

        // Statistik per kategori
        $statistikKategori = \App\Models\Tamu::selectRaw('id_kategori, COUNT(*) as total, SUM(CASE WHEN status_datang = 1 THEN 1 ELSE 0 END) as hadir, SUM(jumlah_tamu) as total_pax, SUM(CASE WHEN status_datang = 1 THEN jumlah_tamu ELSE 0 END) as pax_hadir')
                                              ->groupBy('id_kategori')
                                              ->with('kategori')
                                              ->get();

        // Timeline kehadiran
        $timelineKehadiran = \App\Models\Tamu::where('status_datang', 1)
                                              ->selectRaw('DATE(updated_at) as tanggal, COUNT(*) as jumlah, SUM(jumlah_tamu) as total_pax')
                                              ->groupBy('tanggal')
                                              ->orderBy('tanggal', 'asc')
                                              ->get();

        // Waktu check-in earliest dan latest
        $waktUpDown = \App\Models\Tamu::where('status_datang', 1)
                                      ->selectRaw('MIN(updated_at) as waktu_pertama, MAX(updated_at) as waktu_terakhir')
                                      ->first();

        // Top kategori
        $topKategori = \App\Models\Tamu::selectRaw('id_kategori, COUNT(*) as total')
                                       ->where('status_datang', 1)
                                       ->groupBy('id_kategori')
                                       ->orderByRaw('COUNT(*) DESC')
                                       ->limit(1)
                                       ->with('kategori')
                                       ->first();

        if ($request->isMethod('post')) {
            // logic laporan
        }

        return view('dashboard.admin.laporan', compact(
            'tamu', 'kategoriAcara', 'totalTamu', 'tamuHadir', 'tamuBelumHadir',
            'totalPax', 'paxHadir', 'paxBelum', 'statistikKategori', 'timelineKehadiran',
            'waktUpDown', 'topKategori'
        ));
    }

    /**
     * Undangan (GET & POST)
     */


    /**
     * Dashboard Admin
     */
    public function admin()
    {
        $this->authorizeRole('admin');
        return view('dashboard.admin.dashboard');
    }

    /**
     * Dashboard Staf
     */
    public function staf()
    {
        $this->authorizeRole('staf');
        return view('dashboard.staf.dashboard'); // tetap di folder staf
    }

    /**
     * Dashboard Tamu
     */
    public function tamu()
    {
        $this->authorizeRole('tamu');
        return view('dashboard.tamu.dashboard'); // tetap di folder tamu
    }

    /**
     * Fungsi private untuk memeriksa role
     */
    private function authorizeRole($role)
    {
        if (!Auth::check() || Auth::user()->role !== $role) {
            abort(403, 'Akses ditolak');
        }
    }
     public function undangan(Request $request)
    {
        if ($request->isMethod('post')) {
            // logic undangan
        }

        $undangan = DB::table('kategori_undangan')->get();

        return view('undangan', compact('undangan'));
    }

    /**
     * Detail undangan
     */
    public function detailUndangan($id)
    {
        $undangan = DB::table('kategori_undangan')->where('id_kategori', $id)->first();

        if (!$undangan) {
            abort(404);
        }

        $kategoriAcara = DB::table('kategori_undangan')->get();

        return view('dashboard.detail_undangan', compact('undangan', 'kategoriAcara'));
    }

    /**
     * List semua undangan (admin)
     */
    public function indexundangan()
    {
        $data = DB::table('kategori_undangan')->get();
        $batikStyles = [
            ['pattern' => 'batik-1', 'accent' => '#b88a44', 'label' => 'Tradisional'],
            ['pattern' => 'batik-2', 'accent' => '#c5a059', 'label' => 'Modern'],
            ['pattern' => 'batik-3', 'accent' => '#8a6225', 'label' => 'Elegan'],
        ];
        return view('dashboard.admin.createundangan', compact('data', 'batikStyles'));
    }

    /**
     * Tampil form create undangan
     */
    public function createundangan()
    {
        return view('dashboard.admin.createundangan-form');
    }

    /**
     * Store undangan baru
     */
    public function storeundangan(Request $request)
    {
        $request->validate([
            'qr_code' => 'required|string|max:255|unique:kategori_undangan,qr_code',
            'nama_kategori' => 'required|string|max:255',
            'nama_mempelai' => 'required|string|max:255',
            'tanggal_acara' => 'required|date',
            'jam_acara' => 'required|date_format:H:i',
            'lokasi_acara' => 'required|string|max:255',
            'ucapan_harapan' => 'required|string',
        ]);

        // Insert the invitation
        DB::table('kategori_undangan')->insert([
            'qr_code' => $request->qr_code,
            'nama_kategori' => $request->nama_kategori,
            'nama_mempelai' => $request->nama_mempelai,
            'tanggal_acara' => $request->tanggal_acara,
            'jam_acara' => $request->jam_acara,
            'lokasi_acara' => $request->lokasi_acara,
            'ucapan_harapan' => $request->ucapan_harapan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('dashboard.dataakun')->with('success', 'Undangan berhasil ditambahkan!');
    }

    /**
     * Edit undangan
     */
    public function editundangan($id)
    {
        $data = DB::table('kategori_undangan')->where('id_kategori', $id)->first();
        if (!$data) {
            abort(404);
        }
        $batikStyles = [
            ['pattern' => 'batik-1', 'accent' => '#b88a44', 'label' => 'Tradisional'],
            ['pattern' => 'batik-2', 'accent' => '#c5a059', 'label' => 'Modern'],
            ['pattern' => 'batik-3', 'accent' => '#8a6225', 'label' => 'Elegan'],
        ];
        return view('dashboard.admin.editundangan', compact('data', 'batikStyles'));
    }

    /**
     * Update undangan
     */
    public function updateundangan(Request $request, $id)
    {
        $request->validate([
            'qr_code' => 'nullable|string|max:255|unique:kategori_undangan,qr_code,' . $id . ',id_kategori',
            'nama_kategori' => 'required|string|max:255',
            'nama_mempelai' => 'required|string|max:255',
            'tanggal_acara' => 'required|date',
            'jam_acara' => 'nullable|date_format:H:i',
            'detik' => 'nullable|numeric|min:0|max:59',
            'lokasi_acara' => 'required|string|max:255',
            'ucapan_harapan' => 'required|string',
        ]);

        $data = DB::table('kategori_undangan')->where('id_kategori', $id)->first();

        $updateData = [
            'nama_kategori' => $request->nama_kategori,
            'nama_mempelai' => $request->nama_mempelai,
            'tanggal_acara' => $request->tanggal_acara,
            'lokasi_acara' => $request->lokasi_acara,
            'ucapan_harapan' => $request->ucapan_harapan,
            'updated_at' => now(),
        ];

        if ($request->qr_code) {
            $updateData['qr_code'] = $request->qr_code;
        }

        // Hanya update jam_acara jika ada nilai baru
        if ($request->jam_acara) {
            // Normalize format: convert dots to colons if needed
            $jamAcara = str_replace('.', ':', $request->jam_acara);
            // Add detik if provided
            if ($request->detik) {
                $detik = str_pad($request->detik, 2, '0', STR_PAD_LEFT);
                $jamAcara = $jamAcara . ':' . $detik;
            } else {
                $jamAcara = $jamAcara . ':00';
            }
            $updateData['jam_acara'] = $jamAcara;
        }

        DB::table('kategori_undangan')->where('id_kategori', $id)->update($updateData);

        return redirect()->route('dashboard.dataakun')->with('success', 'Undangan berhasil diperbarui!');
    }

    /**
     * Delete undangan
     */
    public function destroyundangan($id)
    {
        DB::table('kategori_undangan')->where('id_kategori', $id)->delete();
        return redirect()->route('dashboard.dataakun')->with('success', 'Undangan berhasil dihapus!');
    }

    /**
     * Edit User
     */
    public function editUser($id)
    {
        $user = \App\Models\User::findOrFail($id);
        return view('dashboard.admin.edituser', compact('user'));
    }

    /**
     * Update User
     */
    public function updateUser(Request $request, $id)
    {
        // Validate input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:admin,staff,tamu'
        ]);

        $user = \App\Models\User::findOrFail($id);

        // Prepare data for update
        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role']
        ];

        if ($request->filled('password')) {
            $data['password'] = bcrypt($validated['password']);
        }

        // Update user
        $user->update($data);

        // Refresh user to get latest data
        $user->refresh();

        // Check if request wants JSON (AJAX request)
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Data user berhasil diperbarui!',
                'user' => $user,
                'updated_role' => $user->role
            ]);
        }

        return redirect()->route('dashboard.datastaf')->with('success', 'Data user berhasil diperbarui!');
    }

    /**
     * Delete User
     */
    public function destroyUser($id)
    {
        $user = \App\Models\User::findOrFail($id);

        if (request()->wantsJson()) {
            $user->delete();
            return response()->json(['success' => true, 'message' => 'User berhasil dihapus!']);
        }

        $user->delete();
        return redirect()->route('dashboard.datastaf')->with('success', 'User berhasil dihapus!');
    }

    /**
     * Impersonate User - Admin login sebagai user lain
     */
    public function impersonateUser($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $adminUser = auth()->user();

        // Simpan info admin asli di session untuk exit impersonate
        session([
            'impersonate' => [
                'admin_id' => $adminUser->id,
                'admin_name' => $adminUser->name,
                'admin_email' => $adminUser->email,
                'original_role' => $adminUser->role
            ]
        ]);

        // Login sebagai user yang ditunjuk
        auth()->login($user);

        return redirect('/dashboard')->with('info', "Anda sekarang login sebagai <strong>{$user->name}</strong>. <a href='" . route('dashboard.impersonate.exit') . "' class='text-decoration-underline'>Keluar dari impersonate</a>");
    }

    /**
     * Exit Impersonate - Kembali ke akun admin asli
     */
    public function exitImpersonate()
    {
        if (!session('impersonate')) {
            return redirect('/dashboard');
        }

        $adminId = session('impersonate.admin_id');
        $adminUser = \App\Models\User::find($adminId);

        if ($adminUser) {
            auth()->login($adminUser);
            session()->forget('impersonate');
            return redirect('/dashboard')->with('success', 'Anda telah kembali ke akun admin asli.');
        }

        auth()->logout();
        session()->forget('impersonate');
        return redirect('/login');
    }

}

