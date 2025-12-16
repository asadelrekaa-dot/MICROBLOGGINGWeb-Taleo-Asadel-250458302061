<div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">


        <!-- LEFT : Illustration -->
        {{-- <div class="hidden md:flex items-center justify-center bg-[#a9c0a0] p-10">
            <img
                src=""
                alt="Illustration"
                class="max-w-xs rounded-2xl"
            />
        </div> --}}

        <!-- RIGHT : Form -->
        <div class="flex flex-col justify-center px-8 py-10 text-white">

            <!-- Logo -->
            <div class="mb-6">
                {{ $logo }}
            </div>

            <!-- Form Slot -->
            <div class="bg-white/20 backdrop-blur-md rounded-2xl p-6 text-gray-900">
                {{ $slot }}
            </div>

</div>
