<x-app-layout>

    <!-- Main container -->
    <div class="p-6">

        {{-- Page title --}}
        <h1 class="text-2xl font-bold mb-4">
            Welcome to Babat's Website! Nice to meet you here fam :P
        </h1>

        {{-- Short desc. --}}
        <p class="mb-4">
            This is my custom welcome page.
        </p>

        {{-- Link to Contact Us --}}
        <a href="{{ route('contact') }}" class="text-pink-500 underline">
            Go to Contact Us
        </a>

        <br><br>

        {{-- Link to About Us --}}
        <a href="{{ route('about') }}" class="text-pink-500 underline">
            Go to About Us
        </a>

    </div>

</x-app-layout>