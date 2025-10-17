<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    use HasFactory;

    protected $guarded = ['id']; // Everything is fillable except ID

    protected $casts = [
        'pickup_datetime' => 'datetime',
        'return_datetime' => 'datetime',
        'usage_area_data' => 'array', // Automatically cast the JSON column to a PHP array
    ];

    /**
     * A Booking belongs to a single User (Customer).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * A Booking belongs to a single Car.
     */
    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    /**
     * A Booking can have many Extras (Many-to-Many).
     */
    public function extras(): BelongsToMany
    {
        return $this->belongsToMany(Extra::class)
            ->withPivot('extra_daily_rate'); // Access the rate snapshot from the pivot table
    }

    /**
     * A Booking has one Payment record.
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }
}
