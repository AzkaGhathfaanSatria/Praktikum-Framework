<?php

namespace App\Http\Controllers;

use App\Models\HasilPanen;
use App\Http\Requests\StoreHasilPanenRequest;
use App\Http\Resources\HasilPanenResource;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class HasilPanenController extends Controller
{
    // 1. GET ALL
    public function index(Request $request) {
        $query = HasilPanen::query();
        
        // Fitur Filter
        if ($request->has('commodity')) {
            $query->where('commodity_name', 'like', '%' . $request->commodity . '%');
        }
        
        $harvests = $query->paginate(10);
        return HasilPanenResource::collection($harvests);
    }

    // 2. POST (Create)
    public function store(StoreHasilPanenRequest $request) {
        $harvest = HasilPanen::create($request->validated());
        return (new HasilPanenResource($harvest))
            ->additional(['message' => 'Data panen berhasil dicatat'])
            ->response()->setStatusCode(201);
    }

    // 3. GET BY ID
    public function show($id) {
        try {
            $harvest = HasilPanen::findOrFail($id);
            return new HasilPanenResource($harvest);
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Data tidak ditemukan'], 404);
        }
    }

    // 4. UPDATE
    public function update(StoreHasilPanenRequest $request, $id) {
        try {
            $harvest = HasilPanen::findOrFail($id);
            $harvest->update($request->validated());
            return (new HasilPanenResource($harvest))
                ->additional(['message' => 'Data berhasil diperbarui']);
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Data tidak ditemukan'], 404);
        }
    }

    // 5. DESTROY
    public function destroy($id) {
        try {
            $harvest = HasilPanen::findOrFail($id);
            $harvest->delete();
            return response()->json(['message' => 'Data berhasil dihapus'], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Data tidak ditemukan'], 404);
        }
    }
}