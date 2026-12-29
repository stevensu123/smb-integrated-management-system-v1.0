<?php

namespace App\Models;

use App\Models\Guru;
use App\Models\Siswa;
use App\Models\AdminSuperadmin;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = ['name', 'username', 'email', 'password'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }

    public function keanggotaanCabang(): HasOne
    {
        return $this->hasOne(\App\Models\Pusat\KeanggotaanPengguna::class, 'user_id');
    }

    public function cabangAktif(): HasOneThrough
    {
        return $this->hasOneThrough(
            \App\Models\Pusat\Cabang::class,
            \App\Models\Pusat\KeanggotaanPengguna::class,
            'user_id', 'id', 'id', 'cabang_id'
        );
    }

    public function admin() { return $this->hasOne(AdminSuperadmin::class); }
    public function adminProfile() { return $this->hasOne(AdminSuperadmin::class, 'user_id', 'id'); }
    public function siswa() { return $this->hasOne(Siswa::class); }
    public function guru() { return $this->hasOne(Guru::class); }

    public function rejectedGurus()
    {
        return $this->belongsToMany(Guru::class, 'guru_user_rejections')
            ->withPivot('rejected_at')->withTimestamps();
    }
}
