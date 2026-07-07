<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HarvestResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'commodity' => strtoupper($this->commodity_name), // Mengubah nama komoditas menjadi huruf besar [cite: 49]
            'weight' => $this->weight_kg . ' kg',             // Menambahkan satuan kg [cite: 49]
            'harvested_at' => $this->harvest_date,            // Menampilkan tanggal panen [cite: 49]
            'created_format' => $this->created_at->format('Y-m-d H:i:s'), // Format waktu pembuatan data [cite: 49]
        ];
    }
}