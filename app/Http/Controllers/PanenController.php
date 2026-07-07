<?php

namespace App\Http\Controllers;

use App\Models\HasilPanen;
use App\Http\Requests\StoreHasilPanenRequest;
use App\Http\Resources\HasilPanenResource;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class PanenController extends Controller
{
    // 1. GET ALL + Filtering & Pagination
    public function index(Request $request)
    {
        $query = HasilPanen::query();

        if ($request->has('commodity')) {
            $query->where('nama_komoditas', 'like', '%' . $request->commodity . '%');
        }

        // Filter rentang tanggal (poin d di Laporan Praktikum)
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('tanggal_panen', [$request->start_date, $request->end_date]);
        }

        $data = $query->paginate(10);
        return HasilPanenResource::collection($data);
    }

    // 2. POST (Create)
    public function store(StoreHasilPanenRequest $request)
    {
        $panen = HasilPanen::create($request->validated());

        return (new HasilPanenResource($panen))
            ->additional(['message' => 'Data panen berhasil dicatat'])
            ->response()
            ->setStatusCode(201);
    }

    // 3. GET BY ID
    public function show($id)
    {
        try {
            $panen = HasilPanen::findOrFail($id);
            return new HasilPanenResource($panen);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'error'   => 'Resource tidak ditemukan',
                'message' => 'Data panen dengan ID ' . $id . ' tidak ada di sistem.',
            ], 404);
        }
    }

    // 4. UPDATE (Tugas Mandiri)
    public function update(StoreHasilPanenRequest $request, $id)
    {
        try {
            $panen = HasilPanen::findOrFail($id);
            $panen->update($request->validated());

            return (new HasilPanenResource($panen))
                ->additional(['message' => 'Data berhasil diperbarui']);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'error'   => 'Resource tidak ditemukan',
                'message' => 'Data panen dengan ID ' . $id . ' tidak ada di sistem.',
            ], 404);
        }
    }

    // 5. DESTROY (Tugas Mandiri)
    public function destroy($id)
    {
        try {
            $panen = HasilPanen::findOrFail($id);
            $panen->delete();

            return response()->json(['message' => 'Data berhasil dihapus'], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'error'   => 'Resource tidak ditemukan',
                'message' => 'Data panen dengan ID ' . $id . ' tidak ada di sistem.',
            ], 404);
        }
    }
}