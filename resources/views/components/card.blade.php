<div class="p-6 lg:p-8 bg-white border-b border-gray-200">
    <x-slot name="title">
        <h1 class="mt-6 text-2xl font-semibold text-gray-900">
            {{ $title ?? 'Card Title' }}
        </h1>
    </x-slot>
    <div class="mt-6 text-gray-500">
        {{ $slot }}
    </div>
</div>
