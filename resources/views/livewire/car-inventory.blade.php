<div class="p-6 bg-gray-50 min-h-screen">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .table-auto { border-collapse: collapse; }
        .table-auto th, .table-auto td { padding: 12px 16px; text-align: left; }
    </style>

    <div class="max-w-4xl mx-auto shadow-xl rounded-xl overflow-hidden bg-white">
        <header class="p-6 bg-indigo-600 text-white flex justify-between items-center">
            <h1 class="text-3xl font-extrabold">Rental Fleet Inventory</h1>
            <button class="bg-indigo-400 hover:bg-indigo-300 text-white font-semibold py-2 px-4 rounded-lg transition duration-150 shadow-md">
                + Add New Car
            </button>
        </header>

        <div class="p-6">
            @if ($cars->isEmpty())
                <div class="text-center py-10 text-gray-500">
                    <p class="text-lg">No cars currently in the inventory.</p>
                    <p class="text-sm">Click the "Add New Car" button to begin populating your fleet.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full table-auto border-separate border-spacing-0">
                        <thead class="bg-gray-100 sticky top-0">
                            <tr class="text-gray-600 uppercase text-sm leading-normal">
                                <th class="py-3 px-6 text-left rounded-tl-lg">ID</th>
                                <th class="py-3 px-6 text-left">Car</th>
                                <th class="py-3 px-6 text-left">License Plate</th>
                                <th class="py-3 px-6 text-center">Rate / Day</th>
                                <th class="py-3 px-6 text-center">Status</th>
                                <th class="py-3 px-6 text-center rounded-tr-lg">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700 text-sm font-light">
                            @foreach ($cars as $car)
                                <tr class="border-b border-gray-200 hover:bg-gray-50">
                                    <td class="py-3 px-6 font-medium">{{ $car->id }}</td>
                                    <td class="py-3 px-6">{{ $car->year }} {{ $car->make }} {{ $car->model }}</td>
                                    <td class="py-3 px-6">{{ $car->license_plate }}</td>
                                    <td class="py-3 px-6 text-center text-green-600 font-semibold">${{ number_format($car->daily_rate, 2) }}</td>
                                    <td class="py-3 px-6 text-center">
                                        <span class="py-1 px-3 rounded-full text-xs font-semibold
                                            {{ $car->status == 'available' ? 'bg-green-200 text-green-700' : '' }}
                                            {{ $car->status == 'rented' ? 'bg-yellow-200 text-yellow-700' : '' }}
                                            {{ $car->status == 'maintenance' ? 'bg-red-200 text-red-700' : '' }}">
                                            {{ ucwords($car->status) }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-6 text-center">
                                        <div class="flex item-center justify-center space-x-2">
                                            <button class="text-indigo-600 hover:text-indigo-900 transition duration-150 text-base" title="Edit">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-7-3l2-2m0 0L17 4m-4 4l-4 4m0 0l-4 4"/></svg>
                                            </button>
                                            <!-- wire:click calls the PHP method on the component class -->
                                            <button wire:click="confirmCarDeletion({{ $car->id }})" class="text-red-600 hover:text-red-900 transition duration-150 text-base" title="Delete">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- Confirmation Modal (This appears only if carIdToDelete is set) -->
    @if ($carIdToDelete)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-75 flex items-center justify-center z-50">
            <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-sm">
                <h3 class="text-lg font-bold text-red-600 mb-4">Confirm Deletion</h3>
                <p class="mb-6 text-gray-700">Are you sure you want to delete Car #{{ $carIdToDelete }}?</p>

                <div class="flex justify-end space-x-3">
                    <!-- wire:click.prevent is a safety measure, and .live makes the deletion quick -->
                    <button wire:click.prevent="$set('carIdToDelete', null)" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                        Cancel
                    </button>
                    <!-- Calls the deleteCar() method which performs the deletion -->
                    <button wire:click.prevent="deleteCar" class="px-4 py-2 text-white bg-red-600 rounded-lg hover:bg-red-700 transition">
                        Delete
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
