<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToCabang;

class Materis extends Model
{
    use BelongsToCabang;
    protected $fillable = ['judul', 'deskripsi', 'file_path', 'mapel_id', 'thumbnail'];

    public function materiAjar()
    {
        return $this->hasMany(MateriAjar::class, 'materi_id');
    }
    public function mapel()
    {
        return $this->belongsTo(Mapel::class, 'mapel_id');
    }

    public function getThumbnailUrlAttribute()
    {
        return $this->thumbnail
            ? asset($this->thumbnail)   // kalau di database kolom thumbnail ada isinya → tampil itu
            : asset('Admin_Dashboard/img/cover-default.jpg'); // kalau null → fallback ke default
    }
}
