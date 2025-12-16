<x-guest-layout>
    <div class="bg-[#f4f7f5] min-h-screen">
        <div class="max-w-4xl mx-auto px-6 py-12">

            <!-- Header -->
            <div class="mb-8 text-center">
                <h1 class="text-3xl md:text-4xl font-semibold text-[#2f4f46]">
                    Learn More
                </h1>
                <p class="text-sm text-gray-500 mt-2">
                    Mengenal TALEO lebih dekat
                </p>
            </div>

            <!-- Content Card -->
            <div class="bg-white rounded-2xl shadow-sm p-6 md:p-10">
                <article class="prose prose-slate max-w-none">
                    {!! $content !!}
                </article>
            </div>

        </div>
    </div>
</x-guest-layout>
