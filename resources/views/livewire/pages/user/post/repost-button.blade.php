
   <div>
    <button 
        wire:click="toggleRepost"
        class="flex items-center space-x-1 hover:text-green-500 transition-colors duration-200"
        wire:loading.attr="disabled"
    >
        <svg 
            class="w-5 h-5 transition-all duration-200 {{ $isReposted ? 'fill-green-500 text-green-500' : 'fill-none' }}" 
            stroke="currentColor" 
            viewBox="0 0 24 24"
            xmlns="http://www.w3.org/2000/svg"
        >
            <path 
                stroke-linecap="round" 
                stroke-linejoin="round" 
                stroke-width="2" 
                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" 
            />
        </svg>
        <span class="{{ $isReposted ? 'text-green-500 font-semibold' : 'text-gray-600' }}">
            {{ $repostsCount }}
        </span>
        
        <!-- Loading indicator -->
        <span wire:loading wire:target="toggleRepost" class="text-xs text-gray-400">
            ...
        </span>
    </button>
</div>

