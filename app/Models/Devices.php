<?php

namespace App\Models;

use App\Models\Campaigns;
use App\Models\Message;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToCabang;
use Illuminate\Database\Eloquent\SoftDeletes;

class Devices extends Model
{
    use BelongsToCabang;
    protected $fillable = [
        'name','device_number',
       'webhook_status','token',
        'status',
        'quota','expired','package',
       
    ];




    // Cek apakah QR expired (misal 10 menit)
    public function qrExpired(): bool {
        if (!$this->qr_generated_at) return true;
        return Carbon::now()->diffInMinutes($this->qr_generated_at) > 10;
    }

    // Cek apakah device online / heartbeat timeout (misal 1 menit)
    public function isOnline(): bool {
        if ($this->status !== 'connect') return false;
        if (!$this->last_heartbeat_at) return false;
        return Carbon::now()->diffInSeconds($this->last_heartbeat_at) <= 60;
    }

      public function groups()
    {
        return $this->hasMany(WhatsappGroup::class);
    }

    public function contacts()
    {
        return $this->hasMany(ContactsHp::class);
    }

    public function whatsappMessages()
{
    return $this->hasMany(WhatsappMessage::class, 'device_id');
}

}
