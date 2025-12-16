<div>
   <button 
    wire:click="toggleBookmark"
    class="flex items-center space-x-1 hover:text-yellow-500 transition-colors duration-200"
    wire:loading.attr="disabled"
    title="{{ $isBookmarked ? 'Remove bookmark' : 'Add bookmark' }}"
>
    <svg 
        class="w-5 h-5 transition-all duration-200 {{ $isBookmarked ? 'fill-yellow-500 text-yellow-500' : 'fill-none' }}" 
        stroke="currentColor" 
        viewBox="0 0 24 24"
        xmlns="http://www.w3.org/2000/svg"
    >
        <path 
            stroke-linecap="round" 
            stroke-linejoin="round" 
            stroke-width="2" 
            d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" 
        />
    </svg>
    
    <span class="text-xs {{ $isBookmarked ? 'text-yellow-500' : 'text-gray-600' }}">
        {{ $isBookmarked ? 'Saved' : 'Save' }}
    </span>
    
    <!-- Loading indicator -->
    <span wire:loading wire:target="toggleBookmark" class="text-xs text-gray-400">
        ...
    </span>
</button>
</div>
