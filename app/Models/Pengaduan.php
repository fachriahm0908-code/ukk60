<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'judul',
        'deskripsi',
        'kategori',
        'lokasi',
        'prioritas',
        'status',
        'foto',
        'respon_admin',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeFilter($query, array $filters)
    {
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['prioritas'])) {
            $query->where('prioritas', $filters['prioritas']);
        }
        if (!empty($filters['kategori'])) {
            $query->where('kategori', $filters['kategori']);
        }
        if (!empty($filters['cari'])) {
            $query->where(function($q) use ($filters) {
                $q->where('judul', 'like', '%'.$filters['cari'].'%')
                  ->orWhere('deskripsi', 'like', '%'.$filters['cari'].'%')
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', '%'.$filters['cari'].'%'));
            });
        }
        return $query;
    }
}
