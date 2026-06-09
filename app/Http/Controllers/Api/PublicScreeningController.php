<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JawabanSkrining;
use App\Models\Penduduk;
use App\Models\PertanyaanSkrining;
use App\Models\Skrining;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class PublicScreeningController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();
            $penduduk = Penduduk::where('user_id', $user->id)->first();
            return response()->json([
                'success' => true,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ],
                'penduduk' => $penduduk,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Email atau kata sandi salah.',
        ], 401);
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20|unique:users',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ]);
    }

    public function user(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $penduduk = Penduduk::where('user_id', $user->id)->first();
            return response()->json([
                'success' => true,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ],
                'penduduk' => $penduduk,
            ]);
        }
        return response()->json(['success' => false, 'user' => null]);
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return response()->json(['success' => true]);
    }

    public function pertanyaan()
    {
        $pertanyaan = PertanyaanSkrining::where('is_active', true)
            ->orderBy('no_pertanyaan')
            ->get(['id', 'no_pertanyaan', 'kategori', 'pertanyaan', 'bobot']);

        return response()->json([
            'success' => true,
            'data' => $pertanyaan,
        ]);
    }

    public function storePenduduk(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nik' => 'required|string|size:16',
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'kabupaten' => 'nullable|string|max:255',
            'kecamatan' => 'nullable|string|max:255',
            'desa' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $penduduk = Penduduk::where('nik', $request->nik)->first();

        if (!$penduduk) {
            $penduduk = Penduduk::create([
                'user_id' => Auth::id(),
                'nik' => $request->nik,
                'nama' => $request->nama,
                'jenis_kelamin' => $request->jenis_kelamin,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat' => $request->alamat,
                'kabupaten' => $request->kabupaten ?? '',
                'kecamatan' => $request->kecamatan ?? '',
                'desa' => $request->desa ?? '',
            ]);
        } elseif (Auth::check() && !$penduduk->user_id) {
            $penduduk->update(['user_id' => Auth::id()]);
        }

        return response()->json([
            'success' => true,
            'data' => $penduduk,
        ]);
    }

    public function storeSkrining(Request $request)
    {
        $rules = [
            'input_mode' => 'required|in:mandiri,nakes',
            'berat_badan' => 'required|numeric|min:20|max:300',
            'result_status' => 'required|in:low,medium,high',
            'jawaban' => 'required|array',
            'jawaban.*.pertanyaan_skrining_id' => 'required|exists:pertanyaan_skrining,id',
            'jawaban.*.jawaban' => 'required|boolean',
            'nik' => 'required|string|size:16',
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'kabupaten' => 'nullable|string|max:255',
            'kecamatan' => 'nullable|string|max:255',
            'desa' => 'nullable|string|max:255',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $penduduk = Penduduk::where('nik', $request->nik)->first();
        if (!$penduduk) {
            $penduduk = Penduduk::create([
                'user_id' => Auth::check() ? Auth::id() : null,
                'nik' => $request->nik,
                'nama' => $request->nama,
                'jenis_kelamin' => $request->jenis_kelamin,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat' => $request->alamat,
                'kabupaten' => $request->kabupaten ?? '',
                'kecamatan' => $request->kecamatan ?? '',
                'desa' => $request->desa ?? '',
            ]);
        } elseif (Auth::check() && !$penduduk->user_id) {
            $penduduk->update(['user_id' => Auth::id()]);
        }

        $skrining = Skrining::create([
            'penduduk_id' => $penduduk->id,
            'created_by' => Auth::check() ? Auth::id() : null,
            'input_mode' => $request->input_mode,
            'berat_badan' => $request->berat_badan,
            'result_status' => $request->result_status,
        ]);

        foreach ($request->jawaban as $j) {
            JawabanSkrining::create([
                'skrining_id' => $skrining->id,
                'pertanyaan_skrining_id' => $j['pertanyaan_skrining_id'],
                'jawaban' => $j['jawaban'],
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $skrining->load(['penduduk', 'jawabanSkrinings.pertanyaanSkrining']),
        ]);
    }

    public function riwayat()
    {
        $skrinings = Skrining::whereHas('penduduk', function ($q) {
            $q->where('user_id', Auth::id());
        })
            ->with(['penduduk', 'jawabanSkrinings.pertanyaanSkrining'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $skrinings,
        ]);
    }
}
