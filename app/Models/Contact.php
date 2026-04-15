<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'contact_type',
        'contact_value',
        'is_public',
    ];

    protected $casts = [
        'is_public' => 'boolean',
    ];

    /**
     * Relasi ke User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Accessor: format value (opsional)
     */
    public function getFormattedValueAttribute()
    {
        return match ($this->contact_type) {
            'email' => $this->contact_value,
            'phone', 'whatsapp' => '+62' . ltrim($this->contact_value, '0'),
            default => $this->contact_value,
        };
    }

    /**
     * Accessor: link (opsional, bagus untuk frontend)
     */
    public function getUrlAttribute()
    {
        return match ($this->contact_type) {
            'email' => 'mailto:' . $this->contact_value,
            'phone' => 'tel:' . $this->contact_value,
            'whatsapp' => 'https://wa.me/' . preg_replace('/^0/', '62', $this->contact_value),
            'linkedin', 'github' => $this->contact_value,
            default => null,
        };
    }
}