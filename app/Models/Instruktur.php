<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Instruktur extends Model
{
    protected $table = 'instruktur';

    protected $fillable = [
        'nama_instruktur',
        'nomor_lisensi',
        'cabang_olahraga',
        'tarif_per_jam',
        'mitra_venue',
        'no_hp',
        'status',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'instruktur_id');
    }

    // Coach hanya boleh dipilih untuk lapangan dengan cabang olahraga yang sama
    public function cocokUntuk(Court $court): bool
    {
        return strcasecmp(trim($this->cabang_olahraga), trim($court->jenis_olahraga)) === 0;
    }

    // Apakah coach sudah punya jadwal melatih di tanggal & jam itu
    public function sedangMelatih(string $tanggal, string $mulai, string $selesai): bool
    {
        return Booking::where('instruktur_id', $this->id)
            ->aktifPadaJam($tanggal, $mulai, $selesai)
            ->exists();
    }
}