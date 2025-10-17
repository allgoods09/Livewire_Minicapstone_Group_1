<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Extra extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'daily_rate'];

    /**
     * An Extra can belong to many Bookings.
     */
    public function bookings(): BelongsToMany
    {
        // Define the many-to-many relationship using the pivot table
        return $this->belongsToMany(Booking::class)
                    ->withPivot('extra_daily_rate'); // Ensure we pull the rate snapshot
    }
}
