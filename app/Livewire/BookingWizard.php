<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Car;
use App\Models\Extra;
use App\Models\User;
use App\Models\Booking;
use App\Models\Driver;
use Carbon\Carbon;

class BookingWizard extends Component
{
    // --- Step State ---
    public int $currentStep = 1;

    // --- Step 1: Initial Inputs ---
    public $pickupDate;
    public $pickupTime = '09:00';
    public $returnDate;
    public $returnTime = '17:00';
    public $driverAge;

    // --- Step 2: Car Selection ---
    public $availableCars = [];
    public $selectedCarId;
    public $hasAdditionalDrivers = false;

    // --- Step 3: Extras and Driver Info ---
    public $allExtras = [];
    public $selectedExtras = [];
    public $additionalDrivers = [];

    // --- Step 4: Finalization ---
    public $carSubtotal = 0.00;
    public $extrasSubtotal = 0.00;
    public $totalAmount = 0.00;
    public $rentalDays = 0;
    public $paymentMethod = 'credit_card';
    public $customerName;
    public $customerEmail;

    // --- LIFECYCLE HOOKS ---

    public function mount()
    {

        $this->pickupDate = Carbon::today()->format('Y-m-d');
        $this->returnDate = Carbon::tomorrow()->format('Y-m-d');
        $this->pickupTime = '08:00';
        $this->returnTime = '08:00';



        if (empty($this->additionalDrivers)) {
            $this->additionalDrivers = [
                ['name' => '', 'license_number' => '']
            ];
        }

        $this->allExtras = Extra::all();
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['selectedExtras', 'selectedCarId'])) {
            $this->calculateTotals();
        }
    }

    // --- VALIDATION METHODS ---

    public function rules(): array
    {
        switch ($this->currentStep) {
            case 1:
                return [
                    'pickupDate' => ['required', 'date', 'after_or_equal:today'],
                    'pickupTime' => ['required', 'date_format:H:i'],
                    'returnDate' => ['required', 'date', 'after:pickupDate'],
                    'returnTime' => ['required', 'date_format:H:i'],
                    'driverAge' => ['required', 'integer', 'min:21'],
                ];
            case 2:
                return [
                    'selectedCarId' => ['required', 'exists:cars,id'],
                    'hasAdditionalDrivers' => ['required', 'boolean'],
                ];
            case 3:
                $rules = [];
                if ($this->hasAdditionalDrivers) {
                    foreach ($this->additionalDrivers as $index => $driver) {
                        $rules['additionalDrivers.' . $index . '.name'] = 'required|string|max:255';
                        $rules['additionalDrivers.' . $index . '.license_number'] = 'required|string|max:255';
                    }
                }
                return $rules;
            case 4:
                return [
                    'customerName' => ['required', 'string', 'max:255'],
                    'customerEmail' => ['required', 'email', 'max:255'],
                    'paymentMethod' => ['required', 'string'],
                ];
            default:
                return [];
        }
    }

    public function messages(): array
    {
        return [
            'driverAge.min' => 'The driver must be at least 21 years old.',
            'returnDate.after' => 'The return date must be after the pickup date.',
            'selectedCarId.required' => 'Please select a vehicle to proceed.',
            'additionalDrivers.*.name.required' => 'The additional driver\'s name is required.',
            'additionalDrivers.*.license_number.required' => 'The license number for the additional driver is required.',
        ];
    }

    // --- ACTION METHODS ---

    public function nextStep()
    {
        // only validate if there are rules for the current step
        $rules = $this->rules();
        if (!empty($rules)) {
            $this->validate();
        }

        if ($this->currentStep === 1) {
            $this->loadAvailableCars();
        } elseif ($this->currentStep === 2) {
            $this->loadStep2Data();
        } elseif ($this->currentStep === 3) {
            $this->calculateTotals();
        }

        $this->currentStep++;
    }

    public function previousStep()
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function addDriver()
    {
        $this->additionalDrivers[] = ['name' => '', 'license_number' => ''];
    }

    public function removeDriver($index)
    {
        unset($this->additionalDrivers[$index]);
        $this->additionalDrivers = array_values($this->additionalDrivers);
    }

    // --- DATA & CALCULATION HELPERS ---

    protected function calculateRentalDays(): int
{
    // Ensure both dates are valid Carbon objects
    $pickup = Carbon::parse($this->pickupDate . ' ' . $this->pickupTime);
    $return = Carbon::parse($this->returnDate . ' ' . $this->returnTime);

    // 1. Calculate the total duration in hours (must be absolute)
    $totalHours = $return->diffInHours($pickup, true);
    
    // 2. Handle same-day rental (duration is 0 to 24 hours)
    if ($totalHours <= 24) {
        return 1;
    }
    
    // 3. For rentals longer than 24 hours, calculate the total days.
    // We use ceil() because any fraction of a day is charged as a full day.
    // e.g., 25 hours / 24 = 1.04 -> ceil() to 2 days.
    return (int)ceil($totalHours / 24);
}

    protected function loadAvailableCars()
    {
        $this->rentalDays = $this->calculateRentalDays();

        $this->availableCars = Car::with(['type', 'pictures', 'reviews'])
            ->where('status', 'available')
            ->get()
            ->map(function ($car) {
                $car->avg_rating = round($car->reviews->avg('rating'), 1) ?? 0;
                $car->main_picture_url = $car->pictures->where('is_main', true)->first()->url 
                    ?? 'https://placehold.co/400x250/374151/FFFFFF?text=Car+Image';
                return $car;
            });
    }

    protected function calculateTotals()
{
    // 1. Always ensure rental days is calculated first
    $this->rentalDays = $this->calculateRentalDays();

    // 2. Recalculate Car Subtotal (Ensures it uses the correct rentalDays)
    $this->carSubtotal = 0.00;
    $selectedCar = \App\Models\Car::find($this->selectedCarId); // Using the FQCN for clarity

    if ($selectedCar) {
        $this->carSubtotal = $selectedCar->daily_rate * $this->rentalDays;
    }

    // 3. Recalculate Extras Subtotal
    $this->extrasSubtotal = 0.00;

    // Create an efficient lookup map of Extra ID => daily_rate
    $extraRates = $this->allExtras->keyBy('id')->pluck('daily_rate', 'id')->toArray();

    // Loop through the selectedExtras property as provided by Livewire
    foreach ($this->selectedExtras as $extraId => $isSelected) {
        // We only proceed if the extra is checked (true/1) AND we have a rate for it
        if ($isSelected && isset($extraRates[$extraId])) {
            $dailyRate = $extraRates[$extraId];
            
            // Accumulate the subtotal: Rate * Number of Days
            $this->extrasSubtotal += $dailyRate * $this->rentalDays;
        }
    }

    // 4. Calculate Final Total
    $this->totalAmount = $this->carSubtotal + $this->extrasSubtotal;
}

    protected function loadStep2Data()
    {
        // Keep this to load the car object for display/other details
        $this->selectedCar = Car::with('extras')->find($this->selectedCarId);
        
        // IMPORTANT: Calculate all totals immediately when entering Step 3
        // This makes sure $carSubtotal is ready before the user interacts with extras.
        $this->calculateTotals();
    }

    public function submitBooking()
    {
        $this->validate(); // will use Step 4 rules

        $user = User::firstOrCreate(
            ['email' => $this->customerEmail],
            ['name' => $this->customerName, 'password' => bcrypt(uniqid()), 'role' => 'customer']
        );

        $booking = Booking::create([
            'user_id' => $user->id,
            'driver_age' => $this->driverAge,
            'pickup_datetime' => $this->pickupDate . ' ' . $this->pickupTime,
            'return_datetime' => $this->returnDate . ' ' . $this->returnTime,
            'rental_days' => $this->rentalDays,
            'car_id' => $this->selectedCarId,
            'car_subtotal' => $this->carSubtotal,
            'extras_subtotal' => $this->extrasSubtotal,
            'total_amount' => $this->totalAmount,
            'status' => 'pending',
        ]);

        foreach ($this->selectedExtras as $extraId => $selected) {
            if ($selected) {
                $extra = Extra::find($extraId);
                if ($extra) {
                    $booking->extras()->attach($extraId, ['extra_daily_rate' => $extra->daily_rate]);
                }
            }
        }



        if ($this->hasAdditionalDrivers) {
            foreach ($this->additionalDrivers as $driverData) {
                if (!empty($driverData['name'])) {
                    Driver::create([
                        'booking_id' => $booking->id,
                        'name' => $driverData['name'],
                        'license_number' => $driverData['license_number'],
                    ]);
                }
            }
        }

        $booking->payment()->create([
            'amount' => $this->totalAmount,
            'payment_method' => $this->paymentMethod,
            'status' => 'pending',
        ]);

        session()->flash('message', 'Booking successfully submitted! Awaiting admin approval.');
        $this->currentStep = 5;
    }

    public function render()
    {
        return view('livewire.booking-wizard');
    }
}
