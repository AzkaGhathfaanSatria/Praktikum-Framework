<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HasilPanenResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'komoditas'      => strtoupper($this->nama_komoditas),
            'jumlah'         => $this->jumlah_kg . ' kg',
            'tanggal_panen'  => $this->tanggal_panen,
            'dibuat_pada'    => $this->created_at?->format('Y-m-d H:i:s'), // <-- tambahkan tanda ? di sini
        ];
    }
}