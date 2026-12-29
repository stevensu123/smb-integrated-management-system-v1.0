<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCabang;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Mapel extends Model
{
       use BelongsToCabang;
       use Notifiable;
      protected $fillable = ['nama_mapel', 'status'];
}
