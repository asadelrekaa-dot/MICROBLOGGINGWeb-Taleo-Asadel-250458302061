<div>
   <button 
    wire:click="toggleLike"
    class="flex items-center space-x-1 hover:text-red-500 transition-colors duration-200"
    wire:loading.attr="disabled"
>
    <svg 
        class="w-5 h-5 transition-all duration-200 {{ $isLiked ? 'fill-red-500 text-red-500' : 'fill-none' }}" 
        stroke="currentColor" 
        viewBox="0 0 24 24"
        xmlns="http://www.w3.org/2000/svg"
    >
        <path 
            stroke-linecap="round" 
            stroke-linejoin="round" 
            stroke-width="2" 
            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" 
        />
    </svg>
    <span class="{{ $isLiked ? 'text-red-500 font-semibold' : 'text-gray-600' }}">
        {{ $likesCount }}
    </span>
    
    <!-- Loading indicator -->
    <span wire:loading wire:target="toggleLike" class="text-xs text-gray-400">
        ...
    </span>
</button>
</div>
