<div class="max-w-4xl mx-auto my-10 p-6 bg-white shadow-xl rounded-xl">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        /* Custom styles for the wizard */
        #map { height: 400px; border-radius: 0.5rem; }
        .step-indicator { transition: all 0.3s ease; }
        .active-step { background-color: #3b82f6; color: white; border-color: #3b82f6; }
        .inactive-step { background-color: #e5e7eb; color: #6b7280; border-color: #9ca3af; }
    </style>

    <h2 class="text-3xl font-extrabold text-gray-800 mb-6 border-b pb-2">
        Easy Car Rental Booking
    </h2>

    <!-- STEP INDICATORS -->
    <div class="flex justify-between items-center mb-8">
        @php
            $steps = [1 => 'Details', 2 => 'Car Listings', 3 => 'Extras', 4 => 'Review'];
        @endphp
        @foreach ($steps as $number => $label)
            <div class="flex-1 text-center">
                <div @class([
                    'step-indicator w-10 h-10 mx-auto rounded-full flex items-center justify-center text-lg font-bold border-4',
                    'active-step' => $currentStep >= $number,
                    'inactive-step' => $currentStep < $number,
                ])>
                    {{ $number }}
                </div>
                <p class="text-sm mt-1 @if($currentStep >= $number) font-semibold text-blue-600 @else text-gray-500 @endif">{{ $label }}</p>
            </div>
            @if ($number < 4)
                <div class="flex-1 border-t-4 mx-2 @if($currentStep > $number) border-blue-400 @else border-gray-300 @endif transition-colors duration-300"></div>
            @endif
        @endforeach
    </div>
    
    @if (session()->has('success_message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success_message') }}</span>
        </div>
    @endif

    <!-- --- STEP 1: INITIAL BOOKING DETAILS (LANDING PAGE) --- -->
    @if ($currentStep === 1)
        <div class="space-y-6 p-4 border rounded-lg bg-gray-50">
            <h3 class="text-xl font-bold text-gray-700 mb-4">Step 1: When & Who</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Pickup Date -->
                <div>
                    <label for="pickupDate" class="block text-sm font-medium text-gray-700">Pickup Date</label>
                    <input type="date" id="pickupDate" wire:model.live="pickupDate" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('pickupDate') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <!-- Pickup Time -->
                <div>
                    <label for="pickupTime" class="block text-sm font-medium text-gray-700">Pickup Time</label>
                    <input type="time" id="pickupTime" wire:model.live="pickupTime" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('pickupTime') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <!-- Return Date -->
                <div>
                    <label for="returnDate" class="block text-sm font-medium text-gray-700">Return Date</label>
                    <input type="date" id="returnDate" wire:model.live="returnDate" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('returnDate') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <!-- Return Time -->
                <div>
                    <label for="returnTime" class="block text-sm font-medium text-gray-700">Return Time</label>
                    <input type="time" id="returnTime" wire:model.live="returnTime" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('returnTime') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Driver Age -->
            <div class="pt-4">
                <label for="driverAge" class="block text-sm font-medium text-gray-700">Driver's Age</label>
                <input type="number" id="driverAge" wire:model.live="driverAge" placeholder="Must be 21 or older" min="21" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500">
                @error('driverAge') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>
            
        </div>
    @endif

    <!-- --- STEP 2: CAR SELECTION --- -->
    @if ($currentStep === 2)
        <div class="space-y-6 p-4 border rounded-lg bg-gray-50">
            <h3 class="text-xl font-bold text-gray-700 mb-4">Step 2: Vehicle Selection (Rental Days: {{ $rentalDays }})</h3>

            <!-- Car List -->
            <h4 class="text-lg font-semibold text-gray-700">Available Vehicles:</h4>
            @if ($availableCars->isEmpty())
                <p class="text-red-500">No cars are currently available for this time period.</p>
            @else
                <div class="space-y-3">
                    @foreach ($availableCars as $car)
                        <div wire:key="car-{{ $car->id }}" 
                             wire:click="$set('selectedCarId', {{ $car->id }})"
                             @class([
                                 'p-4 rounded-lg shadow-md cursor-pointer transition-all duration-200',
                                 'bg-blue-100 border-2 border-blue-500' => $selectedCarId == $car->id,
                                 'bg-white border border-gray-200 hover:bg-gray-50' => $selectedCarId != $car->id,
                             ])>
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="text-lg font-bold text-gray-800">{{ $car->make }} {{ $car->model }} ({{ $car->year }})</p>
                                    <p class="text-sm text-gray-500">{{ $car->carType->name ?? 'N/A' }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-2xl font-extrabold text-green-600">P{{ number_format($car->daily_rate * ($car->carType->base_daily_multiplier ?? 1.00), 2) }}</p>
                                    <p class="text-xs text-gray-500">per day</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
            @error('selectedCarId') <span class="text-red-500 text-xs mt-1 block">Please select a car before proceeding.</span> @enderror
        </div>
    @endif

    <!-- --- STEP 3: EXTRAS SELECTION --- -->
    @if ($currentStep === 3)
        <div class="space-y-6 p-4 border rounded-lg bg-gray-50">
            <h3 class="text-xl font-bold text-gray-700 mb-4">Step 3: Add-ons & Extras</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse ($allExtras as $extra)
                    <label wire:key="extra-{{ $extra->id }}" class="flex items-start p-4 bg-white rounded-lg shadow-md cursor-pointer hover:bg-gray-50 transition-all duration-150">
                        <input 
                            type="checkbox" 
                            wire:model.live="selectedExtras.{{ $extra->id }}" 
                            value="1" 
                            class="mt-1 w-5 h-5 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500"
                        >
                        <div class="ml-4 flex-1">
                            <p class="text-lg font-semibold text-gray-800">{{ $extra->name }}</p>
                            <p class="text-sm text-gray-500">{{ $extra->description }}</p>
                        </div>
                        <p class="text-md font-bold text-gray-700 whitespace-nowrap">
                            +P{{ number_format($extra->daily_rate, 2) }} / day
                        </p>
                    </label>
                @empty
                    <p class="col-span-2 text-gray-500">No additional extras available at this time.</p>
                @endforelse
            </div>
        </div>
    @endif

    <!-- --- STEP 4: REVIEW & PAYMENT FINALIZATION --- -->
    @if ($currentStep === 4)
        <div class="space-y-6 p-4 border rounded-lg bg-gray-50">
            <h3 class="text-xl font-bold text-gray-700 mb-6">Step 4: Final Review & Checkout</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Customer Details -->
                <div class="md:col-span-2 border-b pb-4 mb-4">
                    <h4 class="font-semibold text-gray-700 mb-2">Your Information</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="customerName" class="block text-sm font-medium text-gray-700">Full Name</label>
                            <input type="text" id="customerName" wire:model.live="customerName" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('customerName') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="customerEmail" class="block text-sm font-medium text-gray-700">Email Address</label>
                            <input type="email" id="customerEmail" wire:model.live="customerEmail" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('customerEmail') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <!-- Summary Panel -->
                <div class="md:col-span-2">
                    <h4 class="font-semibold text-gray-700 mb-2">Order Summary ({{ $rentalDays }} Days)</h4>
                    <div class="bg-white p-4 rounded-lg shadow-inner border">
                        <dl class="divide-y divide-gray-200">
                            <div class="flex justify-between py-2">
                                <dt class="text-gray-600">Car Rental Subtotal</dt>
                                <dd class="font-medium text-gray-800">P{{ number_format($carSubtotal, 2) }}</dd>
                            </div>
                            <div class="flex justify-between py-2">
                                <dt class="text-gray-600">Add-ons/Extras Cost</dt>
                                <dd class="font-medium text-gray-800">P{{ number_format($extrasSubtotal, 2) }}</dd>
                            </div>
                            <div class="flex justify-between py-2 font-bold text-xl text-blue-600">
                                <dt>Total Due Upon Verification</dt>
                                <dd>P{{ number_format($totalAmount, 2) }}</dd>
                            </div>
                        </dl>
                        <p class="text-xs text-gray-500 mt-3 p-2 border-t pt-2">
                            Note: Your booking will be marked as **Pending** until an admin verifies vehicle availability and usage area. No actual payment will be processed at this stage, but a pending payment record will be created.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- --- FINAL SUBMISSION CONFIRMATION (STEP 5) --- -->
    @if ($currentStep === 5)
        <div class="text-center p-8 bg-green-50 rounded-lg border-2 border-green-300">
            <svg class="mx-auto h-12 w-12 text-green-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <h3 class="mt-2 text-xl font-semibold text-gray-900">Booking Submitted!</h3>
            <p class="mt-1 text-gray-500">Thank you for your reservation. Your request has been sent to our administration team for final verification. You will receive an email confirmation shortly.</p>
            <div class="mt-6">
                <a href="/" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Return to Home
                </a>
            </div>
        </div>
    @endif

    <!-- --- NAVIGATION BUTTONS --- -->
    @if ($currentStep !== 5)
        <div class="flex justify-between mt-6 pt-4 border-t">
            <button type="button" wire:click="previousStep" @if($currentStep === 1) disabled @endif
                class="px-4 py-2 border border-gray-300 text-sm font-medium rounded-md shadow-sm text-gray-700 bg-white hover:bg-gray-50 disabled:opacity-50 transition-colors">
                &larr; Previous
            </button>
            
            @if ($currentStep < 4)
                <button type="button" wire:click="nextStep"
                    class="px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    Next Step &rarr;
                </button>
            @elseif ($currentStep === 4)
                <button type="button" wire:click="submitBooking"
                    class="px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors">
                    Confirm & Submit Booking
                </button>
            @endif
        </div>
    @endif
</div>

<!-- Scroll to top listener for validation errors -->
<script>
    document.addEventListener('livewire:initialized', () => {
        Livewire.on('scroll-to-top', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    });
</script>
