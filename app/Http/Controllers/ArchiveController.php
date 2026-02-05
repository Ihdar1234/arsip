<?php
namespace App\Http\Controllers;

use App\Models\Archive;
use Illuminate\Http\Request;

class ArchiveController extends Controller
{
 public function index()
    {
        return response()->json(Archive::orderBy('date', 'desc')->get());
    }

    // CREATE: Simpan ke DB
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'date'     => 'required|date',
                'title'    => 'required|string|max:255',
                'link'     => 'nullable|string',
                'status'   => 'required|string',
                'category' => 'required|string',
            ]);

            $archive = Archive::create($validated);

            return response()->json([
                'status'  => 'success',
                'message' => 'Data berhasil masuk database',
                'data'    => $archive
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // DELETE: Hapus dari DB
    public function destroy($id)
    {
        $archive = Archive::find($id);
        if ($archive) {
            $archive->delete();
            return response()->json(['message' => 'Berhasil dihapus']);
        }
        return response()->json(['message' => 'Data tidak ditemukan'], 404);
    }
}