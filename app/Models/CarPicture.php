<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarPicture extends Model
{
    use HasFactory;

    protected $fillable = [
        'car_id',
        'url',
        'is_main',
        'order',
    ];

    /**
     * Relationship: A CarPicture belongs to one Car.
     */
    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }
}
