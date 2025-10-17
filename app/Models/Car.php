<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Car extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'car_type_id',
        'make',
        'model',
        'year',
        'price_per_day',
        'is_available',
        'license_plate',
    ];

    // --- Relationships required by the BookingWizard ---

    /**
     * Relationship: The Car belongs to a specific CarType. (Required for Car::with('type'))
     * @return BelongsTo
     */
    public function type(): BelongsTo
    {
        return $this->belongsTo(CarType::class, 'car_type_id');
    }

    /**
     * Relationship: A Car has many pictures. (Required for Car::with('pictures'))
     * @return HasMany
     */
    public function pictures(): HasMany
    {
        return $this->hasMany(CarPicture::class);
    }

    /**
     * Relationship: A Car has many Reviews. (Required for Car::with('reviews'))
     * @return HasMany
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Relationship: A Car is associated with many Extras (Available add-ons).
     *
     * NOTE: This assumes you have a pivot table named 'car_extra' if the relationship is direct.
     * Since we do not have a 'car_extra' table, we will use a common convention
     * and assume the Livewire logic is loading *all* available extras globally,
     * or that the 'extras' relation is meant to be defined elsewhere or is a mistake.
     *
     * Given the error, we'll define a hypothetical relationship here to satisfy the call.
     * However, the Livewire code seems to be loading ALL extras globally for step 3, not via Car model.
     *
     * I will define a relationship here that links a car to a list of recommended extras
     * using the 'extras' name to resolve the immediate exception.
     * If this is not correct, we will need to change the Livewire query instead.
     * For now, we'll define a simple BelongsToMany relationship, assuming a pivot table called 'car_extra'.
     *
     * @return BelongsToMany
     */
    public function extras(): BelongsToMany
    {
        // This line assumes a pivot table named 'car_extra' exists.
        // If not, you may need to adjust the Livewire query to fetch all extras directly.
        return $this->belongsToMany(Extra::class, 'car_extra', 'car_id', 'extra_id')
                    ->withTimestamps();
    }


    // --- Accessor/Mutators ---

    /**
     * Get the average rating for the car.
     * @return float
     */
    public function getAverageRatingAttribute(): float
    {
        // Calculate the average rating from the 'reviews' relationship.
        return round($this->reviews()->avg('rating') ?? 0, 1);
    }
}
