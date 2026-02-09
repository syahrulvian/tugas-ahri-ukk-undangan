<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Tamu;

class TamuController extends Controller
{
    /* =========================
        FORM TAMBAH TAMU
    ==========================*/
    public function create()
    {
        $kategoriAcara = DB::table('kategori_undangan')->get();
        return view('dashboard.admin.createtamu', compact('kategoriAcara'));
    }

    /* =========================
        LOGIN
    ==========================*/
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        // ADMIN / STAF
        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect()->route('dashboard.admin');
            }

            if (Auth::user()->role === 'staf') {
                return redirect()->route('dashboard.staf');
            }
        }

        // TAMU
        $tamu = Tamu::where('email', $request->email)->first();

        if ($tamu && Hash::check($request->password, $tamu->password)) {
            session([
                'tamu_login' => true,
                'tamu_id'    => $tamu->id
            ]);

            return redirect()->route('dashboard.tamu');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah'
        ]);
    }

    /* =========================
        LOGOUT
    ==========================*/
    public function logout(Request $request)
    {
        Auth::logout();
        session()->forget(['tamu_login', 'tamu_id']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    /* =========================
        SCAN QR
    ==========================*/
    public function scanForm()
    {
        return view('dashboard.admin.scanqr');
    }

    public function scanProcess(Request $request)
    {
        $request->validate([
            'barcode' => 'required'
        ]);

        $tamu = Tamu::where('barcode', $request->barcode)->first();

        if (!$tamu) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Tamu tidak ditemukan'
            ]);
        }

        if ($tamu->status_datang == 1) {
            return response()->json([
                'status'  => 'info',
                'message' => 'Tamu sudah hadir',
                'nama'    => $tamu->nama
            ]);
        }

        $tamu->update([
            'status_datang' => 1,
            'waktu_hadir'   => now()
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Tamu berhasil hadir',
            'nama'    => $tamu->nama,
            'waktu'   => now()->format('H:i:s')
        ]);
    }

    public function scan(Request $request)
    {
        $request->validate([
            'barcode' => 'required|string'
        ]);

        $tamu = Tamu::where('barcode', $request->barcode)->first();

        if (!$tamu) {
            return response()->json([
                'success' => false,
                'message' => 'QR Code tidak terdaftar dalam sistem.'
            ], 404);
        }

        if ($tamu->status_datang == 1) {
            return response()->json([
                'success' => false,
                'message' => 'Tamu atas nama ' . $tamu->nama . ' sudah Check-in sebelumnya.'
            ]);
        }

        $tamu->status_datang = 1;
        $tamu->waktu_hadir = now();
        $tamu->save();

        return response()->json([
            'success' => true,
            'message' => 'Selamat Datang, ' . $tamu->nama . '!'
        ]);
    }

    /* =========================
        SIMPAN TAMU
    ==========================*/
    public function store(Request $request)
    {
        $request->validate([
            'nama'        => 'required|string|max:255',
            'email'       => 'required|email|unique:tamu,email',
            'no_telp'     => 'required|string|max:20',
            'jumlah_tamu' => 'required|integer|min:1',
            'id_kategori' => 'required|exists:kategori_undangan,id_kategori'
        ]);

        Tamu::create([
            'nama'          => $request->nama,
            'email'         => $request->email,
            'no_telp'       => $request->no_telp,
            'jumlah_tamu'   => $request->jumlah_tamu,
            'id_kategori'   => $request->id_kategori,
            'barcode'       => strtoupper(Str::random(10)),
            'status_datang' => 0
        ]);

        return redirect()
            ->route('dashboard.daftartamu')
            ->with('success', 'Tamu berhasil ditambahkan');
    }

    /* =========================
        SIMPAN TAMU (PUBLIC)
    =========================*/
    public function storePublic(Request $request, $id)
    {
        $request->validate([
            'nama'        => 'required|string|max:255',
            'email'       => 'required|email|unique:tamu,email',
            'no_telp'     => 'required|string|max:20',
            'jumlah_tamu' => 'required|integer|min:1',
        ]);

        $kategori = DB::table('kategori_undangan')->where('id_kategori', $id)->first();

        if (!$kategori) {
            return redirect()->back()->withErrors(['id_kategori' => 'Kategori tidak ditemukan']);
        }

        $barcode = strtoupper(Str::random(10));

        Tamu::create([
            'nama'          => $request->nama,
            'email'         => $request->email,
            'no_telp'       => $request->no_telp,
            'jumlah_tamu'   => $request->jumlah_tamu,
            'id_kategori'   => $id,
            'barcode'       => $barcode,
            'status_datang' => 0
        ]);

        $qrUrl = 'https://chart.googleapis.com/chart?cht=qr&chs=400x400&chl=' . urlencode($barcode) . '&choe=UTF-8';
        $qrPath = null;

        try {
            $imageData = @file_get_contents($qrUrl);
            if ($imageData !== false) {
                $dir = storage_path('app/public/qr');
                if (!file_exists($dir)) {
                    mkdir($dir, 0755, true);
                }
                $filename = 'qr_' . $barcode . '.png';
                $fullPath = $dir . DIRECTORY_SEPARATOR . $filename;
                file_put_contents($fullPath, $imageData);
                $qrPath = asset('storage/qr/' . $filename);
            }
        } catch (\Exception $e) {
            $qrPath = null;
        }

        $flash = [
            'tamu_barcode' => $barcode,
            'tamu_nama'    => $request->nama,
            'tamu_success' => 'Konfirmasi berhasil. Simpan QR Code Anda saat datang.'
        ];

        if ($qrPath) {
            $flash['tamu_qr'] = $qrPath;
            $flash['tamu_qr_filename'] = 'tiket-' . $barcode . '.png';
        }

        return redirect()->route('undangan.detail', $id)->with($flash);
    }

    /* =========================
        DAFTAR TAMU (INDEX)
    ==========================*/
    public function index(Request $request)
    {
        $kategoriAcara = DB::table('kategori_undangan')->get();

        $tamu = Tamu::when($request->id_kategori, function ($q) use ($request) {
                    $q->where('id_kategori', $request->id_kategori);
                })
                ->when($request->search, function ($q) use ($request) {
                    $q->where('nama', 'like', '%' . $request->search . '%');
                })
                ->when($request->status, function ($q) use ($request) {
                    if ($request->status === 'hadir') {
                        $q->where('status_datang', true);
                    } elseif ($request->status === 'belum') {
                        $q->where('status_datang', false);
                    }
                })
                ->orderBy('created_at', 'DESC')
                ->paginate(6)
                ->withQueryString();

        return view('dashboard.admin.daftartamu', compact('tamu', 'kategoriAcara'));
    }

    public function edit($id)
    {
        $tamu = Tamu::findOrFail($id);
        $kategoriAcara = DB::table('kategori_undangan')->get();
        return view('dashboard.admin.edittamu', compact('tamu', 'kategoriAcara'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:tamu,email,' . $id,
            'no_telp' => 'required|string|max:20',
            'jumlah_tamu' => 'required|integer|min:1',
            'id_kategori' => 'required|exists:kategori_undangan,id_kategori',
        ]);

        $tamu = Tamu::findOrFail($id);

        $tamu->update([
            'nama' => $request->nama,
            'email' => $request->email,
            'no_telp' => $request->no_telp,
            'jumlah_tamu' => $request->jumlah_tamu,
            'id_kategori' => $request->id_kategori,
            'status_datang' => $request->has('status_datang') ? 1 : 0,
            'waktu_hadir' => ($request->has('status_datang') && !$tamu->waktu_hadir) ? now() : $tamu->waktu_hadir
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Data tamu berhasil diperbarui!',
                'tamu' => $tamu
            ]);
        }

        return redirect()->route('dashboard.daftartamu')->with('success', 'Data tamu berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $tamu = Tamu::findOrFail($id);
        $tamu->delete();

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Data tamu berhasil dihapus!'
            ]);
        }

        return redirect()->route('dashboard.daftartamu')->with('success', 'Data tamu berhasil dihapus!');
    }
}
