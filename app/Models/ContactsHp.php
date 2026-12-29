<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactsHp extends Model
{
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
