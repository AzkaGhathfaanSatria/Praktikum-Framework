<?php

namespace App\Http\Controllers;

use App\Models\Harvest;
use App\Http\Requests\StoreHarvestRequest;
use App\Http\Resources\HarvestResource;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class HarvestController extends Controller
{
    // 1. GET ALL + Filtering & Pagination [cite: 56]
    public function index(Request $request) {
        $query = Harvest::query();
        if ($request->has('commodity')) {
            $query->where('commodity_name', 'like', '%' . $request->commodity . '%');
        }
        $harvests = $query->paginate(10);
        return HarvestResource::collection($harvests);
    }

    // 2. POST (Create) [cite: 56]
    public function store(StoreHarvestRequest $request) {
        $harvest = Harvest::create($request->validated());
        return (new HarvestResource($harvest))
            ->additional(['message' => 'Data panen berhasil dicatat'])
            ->response()->setStatusCode(201);
    }

    // 3. GET BY ID [cite: 56]
    public function show($id) {
        try {
            $harvest = Harvest::findOrFail($id);
            return new HarvestResource($harvest);
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Data tidak ditemukan'], 404);
        }
    }

    // 4. UPDATE (Tugas Mandiri) [cite: 79, 82]
    public function update(StoreHarvestRequest $request, $id) {
        try {
            $harvest = Harvest::findOrFail($id);
            $harvest->update($request->validated());
            return (new HarvestResource($harvest))
                ->additional(['message' => 'Data berhasil diperbarui']);
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Data tidak ditemukan'], 404);
        }
    }

    // 5. DESTROY (Tugas Mandiri) [cite: 85, 87]
    public function destroy($id) {
        try {
            $harvest = Harvest::findOrFail($id);
            $harvest->delete();
            return response()->json(['message' => 'Data berhasil dihapus'], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Data tidak ditemukan'], 404);
        }
    }
}