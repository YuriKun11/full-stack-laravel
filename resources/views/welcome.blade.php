<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to My App</title>
    <!-- Tailwind CSS CDN for quick setup THIS WORKS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        /* Custom styles for the mobile menu animation */
        #mobile-menu.active {
            display: block;
            transform: scale-y(1);
        }
    </style>
</head>
<body class="bg-gray-100 font-sans antialiased">

    <!-- Include the navbar from the layouts folder -->
    @include('layouts.navbar')

    <!-- Main content of the page -->
    <main class="container mx-auto mt-2 p-4 md:p-6">
        <h1 class="text-4xl font-bold text-center text-gray-800">Welcome to My App</h1>
        <p class="mt-4 text-lg text-center text-gray-600"></p>
    </main>
    
    <section class="container mx-auto mt-10 p-4 md:p-8">
        @include('products.create')
    </section>
    
    <section class="container mx-auto mt-10 p-4 md:p-8">
        @include('products.index')
    </section>
    
  
    <!-- Simple JavaScript to toggle the mobile menu -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');

            mobileMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('active');
            });
        });
    </script>

</body>
</html>