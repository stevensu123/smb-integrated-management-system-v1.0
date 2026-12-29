<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToCabang;

class ContactsHp extends Model
{
    use BelongsToCabang;
    use HasFactory;

    protected $fillable = [
        'device_id',
        'name',
        'number',
        'student_name',
        'type'
    ];

    public function device()
    {
        return $this->belongsTo(Devices::class);
    }

    public function student()
{
    return $this->belongsTo(Siswa::class);
}
}
