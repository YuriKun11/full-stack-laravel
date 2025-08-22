<!--
    File: layouts/navbar.blade.php
    Description: This is the reusable navbar component.
    It is styled with Tailwind CSS to be responsive.
-->
<nav class="bg-white shadow-md w-full px-4 md:px-6 lg:px-8 py-3 rounded-b-xl transition-all duration-300 ease-in-out">
    <div class="max-w-7xl mx-auto flex items-center justify-between">
        <!-- Logo or brand name -->
        <a href="#" class="flex items-center space-x-2">
           
            <span class="text-2xl font-bold text-gray-800 tracking-wide">
                Laravel Crud App
            </span>
        </a>

        <!-- Desktop Navigation Links -->
        <div class="hidden md:flex items-center space-x-6">
            <a href="#" class="text-gray-600 hover:text-blue-600 font-medium transition duration-200 ease-in-out">Home</a>
            <a href="#" class="px-5 py-2 text-white bg-blue-600 rounded-full hover:bg-blue-700 transition duration-300 ease-in-out transform hover:scale-105 shadow-lg">Sign Up</a>
        </div>

        <!-- Mobile Menu Button (Hamburger) -->
        <div class="md:hidden">
            <button id="mobile-menu-btn" class="text-gray-500 hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded-md">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation Links (Hidden by default) -->
    <div id="mobile-menu" class="hidden md:hidden mt-4 bg-white rounded-lg shadow-md py-2 transition-all duration-300 ease-in-out transform scale-y-0 origin-top">
        <a href="#" class="block px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-md transition duration-200 ease-in-out">Home</a>
        <a href="#" class="block px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-md transition duration-200 ease-in-out">About</a>
        <a href="#" class="block px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-md transition duration-200 ease-in-out">Services</a>
        <a href="#" class="block px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-md transition duration-200 ease-in-out">Contact</a>
        <a href="#" class="block px-4 py-2 mt-2 text-center text-white bg-blue-600 rounded-full hover:bg-blue-700 transition duration-300 ease-in-out shadow-lg">Sign Up</a>
    </div>
</nav>
