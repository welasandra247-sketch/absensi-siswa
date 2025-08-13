<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Kehadiran extends Model
{
    use HasFactory;

    // Konstanta keterangan supaya tidak typo
    public const HADIR = 'Hadir';
    public const IZIN = 'Izin';
    public const SAKIT = 'Sakit';
    public const ALPA = 'Alpa';

    protected $fillable = [
        'siswa_id',
        'tanggal',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    // Scope helper
    public function scopeHadir($query)
    {
        return $query->where('keterangan', self::HADIR);
    }

    public function scopeIzin($query)
    {
        return $query->where('keterangan', self::IZIN);
    }

    public function scopeSakit($query)
    {
        return $query->where('keterangan', self::SAKIT);
    }

    public function scopeAlpa($query)
    {
        return $query->where('keterangan', self::ALPA);
    }

    public function scopeTanggal($query, $date)
    {
        return $query->whereDate('tanggal', $date);
    }

    public function scopeBulan($query, $month = null)
    {
        $dt = $month ? Carbon::createFromFormat('Y-m', $month) : Carbon::now();
        return $query->whereYear('tanggal', $dt->year)
                     ->whereMonth('tanggal', $dt->month);
    }

    // Accessor contoh: format tanggal
    public function getTanggalFormattedAttribute()
    {
        return $this->tanggal->format('d F Y');
    }
}
