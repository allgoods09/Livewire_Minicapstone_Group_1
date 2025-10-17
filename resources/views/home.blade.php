<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Rental System - Book Now</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Livewire Styles -->
    @livewireStyles
</head>
<body class="bg-gray-100 min-h-screen antialiased">

    <div class="container mx-auto p-4 sm:p-6 lg:p-8">
        <header class="text-center py-6 mb-6">
            <h1 class="text-4xl font-extrabold text-gray-900">
                AAAA Car Booking
            </h1>
            <p class="text-gray-600 mt-2">Start your reservation below.</p>
        </header>

        <!-- LIVEWIRE COMPONENT -->
        <livewire:booking-wizard />
    </div>

    @livewireScripts
</body>
</html>
