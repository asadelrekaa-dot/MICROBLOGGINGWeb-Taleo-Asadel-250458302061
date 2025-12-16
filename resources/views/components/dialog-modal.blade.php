@props(['id' => null, 'maxWidth' => null])

<x-modal :id="$id" :maxWidth="$maxWidth" {{ $attributes }}>
    <div class="bg-white rounded-xl overflow-hidden">

        {{-- HEADER --}}
        <div class="flex items-center justify-between px-6 py-4 border-b">
            <h2 class="text-lg font-semibold text-gray-800">
                {{ $title }}
            </h2>

            {{-- Close --}}
            <button
                x-on:click="$dispatch('close')"
                class="text-gray-400 hover:text-gray-600 transition"
            >
                ✕
            </button>
        </div>

        {{-- CONTENT --}}
        <div class="px-6 py-5 text-sm text-gray-600 leading-relaxed">
            {{ $content }}
        </div>

        {{-- FOOTER --}}
        <div class="flex justify-end gap-3 px-6 py-4 bg-gray-50 border-t">
            {{ $footer }}
        </div>

    </div>
</x-modal>

