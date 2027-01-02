<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\AdminSuperadmin;
use App\Models\ProfilAdministrator;
use App\Models\Pusat\KeanggotaanPengguna;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function admin()
    {
        return $this->hasOne(AdminSuperadmin::class);
    }

    public function adminProfile()
    {
        return $this->hasOne(AdminSuperadmin::class, 'user_id', 'id');
    }

    public function profilAdministrator(): HasOne
    {
        return $this->hasOne(ProfilAdministrator::class, 'user_id');
    }

    public function siswa()
    {
        return $this->hasOne(Siswa::class);
    }

    public function guru()
    {
        return $this->hasOne(Guru::class);
    }

    public function rejectedGurus()
    {
        return $this->belongsToMany(Guru::class, 'guru_user_rejections')
            ->withPivot('rejected_at')
            ->withTimestamps();
    }

    /**
     * Keanggotaan cabang tunggal untuk akun ini.
     * Batas satu cabang dijaga juga oleh unique index pada migration.
     */
    public function keanggotaanCabang(): HasOne
    {
        return $this->hasOne(KeanggotaanPengguna::class, 'user_id');
    }
}
