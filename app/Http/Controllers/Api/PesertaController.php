<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Peserta;
use Illuminate\Http\Request;

class PesertaController extends Controller
{
    /**
     * Get all peserta (Admin only)
     */
    public function index(Request $request)
    {
        // Check if user is admin
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized. Admin access required.',
            ], 403);
        }

        $query = Peserta::query();

        // Filter by tahun
        if ($request->has('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        // Filter by gelombang
        if ($request->has('gelombang')) {
            $query->where('gelombang', $request->gelombang);
        }

        // Filter by kelulusan
        if ($request->has('kelulusan')) {
            $query->where('kelulusan', $request->kelulusan);
        }

        // Search by nama or no_peserta
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('no_peserta', 'like', "%{$search}%");
            });
        }

        $peserta = $query->paginate($request->get('per_page', 15));

        return response()->json($peserta);
    }

    /**
     * Get single peserta
     */
    public function show(Request $request, $id)
    {
        $peserta = Peserta::findOrFail($id);

        // If user is siswa, only allow viewing own data
        if ($request->user()->isSiswa()) {
            if ($peserta->user_id !== $request->user()->id) {
                return response()->json([
                    'message' => 'Unauthorized. You can only view your own data.',
                ], 403);
            }
        }

        return response()->json([
            'peserta' => $peserta,
        ]);
    }

    /**
     * Get peserta by user (for siswa)
     */
    public function myData(Request $request)
    {
        $peserta = $request->user()->peserta;

        if (!$peserta) {
            return response()->json([
                'message' => 'No peserta data found for this user.',
            ], 404);
        }

        return response()->json([
            'peserta' => $peserta,
        ]);
    }

    /**
     * Get statistics (Admin only)
     */
    public function statistics(Request $request)
    {
        // Check if user is admin
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized. Admin access required.',
            ], 403);
        }

        $tahun = $request->get('tahun', date('Y'));

        $stats = [
            'total_peserta' => Peserta::where('tahun', $tahun)->count(),
            'total_lulus' => Peserta::where('tahun', $tahun)->where('kelulusan', 'lulus')->count(),
            'total_tidak_lulus' => Peserta::where('tahun', $tahun)->where('kelulusan', 'tidak_lulus')->count(),
            'per_gelombang' => Peserta::where('tahun', $tahun)
                ->selectRaw('gelombang, count(*) as total')
                ->groupBy('gelombang')
                ->get(),
        ];

        return response()->json($stats);
    }
}
