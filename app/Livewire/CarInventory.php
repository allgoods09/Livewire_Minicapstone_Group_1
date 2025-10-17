<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Car;
use Livewire\Attributes\Title;

#[Title('Car Inventory')]
class CarInventory extends Component
{
    // A public property to hold the ID of the car being deleted (used by the view)
    public $carIdToDelete = null;

    // Method to fetch the data and pass it to the view
    public function render()
    {
        // Fetch all cars. In a real system, we'd add pagination and filtering here.
        $cars = Car::orderBy('make')->get();

        return view('livewire.car-inventory', [
            'cars' => $cars,
        ]);
    }

    /**
     * Sets the ID of the car to delete (often used before showing a confirmation modal).
     * @param int $carId
     */
    public function confirmCarDeletion($carId)
    {
        $this->carIdToDelete = $carId;
    }

    /**
     * Deletes the car and resets the ID.
     */
    public function deleteCar()
    {
        if ($this->carIdToDelete) {
            Car::find($this->carIdToDelete)->delete();
            $this->carIdToDelete = null; // Clear the state
        }
    }
}
