<x-app-layout>

    <div class="p-6"> 
        <!-- p-6 is used utk bagi padding/spacing on ALL sides 
        py-6 with a "y" bagi spacing dkat TOP and BOTTOM only -->

        <!-- Title page -->
        <h1 class="text-2xl font-semibold mb-3 text-gray-800">
            About Us
        </h1>

        <!-- Text punya desc. -->
        <p class="mb-4 text-gray-600">
            You can learn more about our team here.
        </p>

        <!-- nak link to Contact page guna "route" -->
        <a href="{{ route('contact') }}"
            class="text-pink-500 underline hover:text-pink-700">
             Go to Contact Us
        </a>
    
    </div>
    
</x-app-layout>
