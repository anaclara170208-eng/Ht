<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'hotel_id',
        'name',
        'description',
        'type',
        'capacity',
        'price_per_night',
        'amenities',
        'photos',
        'quantity',
        'active',
    ];

    protected $casts = [
        'amenities' => 'array',
        'photos' => 'array',
        'price_per_night' => 'decimal:2',
        'active' => 'boolean',
    ];

    /**
     * Relacionamentos
     */
    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByCapacity($query, $capacity)
    {
        return $query->where('capacity', '>=', $capacity);
    }
}
