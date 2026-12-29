<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Mapel extends Model
{
       use Notifiable;
      protected $fillable = ['nama_mapel', 'status'];
}
