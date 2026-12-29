<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\BelongsToCabang;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Galleries extends Model
{
    use BelongsToCabang;
    use HasFactory;
    protected $fillable = [
        'image',
        'link',
        'color_type',
        'single_color',
        'gradient_from',
        'gradient_to',
        'animation_delay',
        'order_no',
        'is_active',
    ];

    /**
     * Cek apakah gallery pakai single color
     */
    public function isSingle(): bool
    {
        return $this->color_type === 'single';
    }

    /**
     * Cek apakah gallery pakai gradient
     */
    public function isGradient(): bool
    {
        return $this->color_type === 'gradient';
    }

    /**
     * Ambil class CSS untuk warna
     */
    public function colorClass(): string
    {
        if ($this->isSingle()) {
            return 'photo-' . $this->single_color;
        }

        return 'photo-gradient';
    }

    /**
     * Style inline untuk gradient (optional)
     */
    public function gradientStyle(): ?string
    {
        if ($this->isGradient()) {
            return "background: linear-gradient(45deg, {$this->gradient_from}, {$this->gradient_to});";
        }

        return null;
    }
}
