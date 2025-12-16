<div>
    <!-- Report Button -->
    <button 
        wire:click="openModal"
        class="flex items-center space-x-1 hover:text-yellow-500 transition-colors duration-200 {{ $isReported ? 'text-yellow-500' : 'text-gray-600' }}"
        wire:loading.attr="disabled"
    >
        <svg 
            class="w-5 h-5 {{ $isReported ? 'fill-yellow-500' : 'fill-none' }}" 
            stroke="currentColor" 
            viewBox="0 0 24 24"
            xmlns="http://www.w3.org/2000/svg"
        >
            <path 
                stroke-linecap="round" 
                stroke-linejoin="round" 
                stroke-width="2" 
                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" 
            />
        </svg>
        @if($isReported)
            <span class="text-xs font-semibold text-yellow-500">Reported</span>
        @endif
    </button>

    
    <!-- Modal -->
    @if($showModal)
    <div 
        class="fixed inset-0 z-50 overflow-y-auto" 
        x-data="{ show: @entangle('showModal') }"
        x-show="show"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
    >
        <!-- Backdrop -->
        <div 
            class="fixed inset-0 bg-black bg-opacity-50 transition-opacity"
            wire:click="closeModal"
        ></div>

        <!-- Modal Content -->
        <div class="flex items-center justify-center min-h-screen p-4">
            <div 
                class="relative bg-white rounded-lg shadow-xl w-full max-w-lg"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 transform scale-95"
                x-transition:enter-end="opacity-100 transform scale-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 transform scale-100"
                x-transition:leave-end="opacity-0 transform scale-95"
                @click.stop
            >
                <!-- Header -->
                <div class="flex items-center justify-between p-4 border-b">
                    <div class="flex items-center space-x-2">
                        <svg class="w-6 h-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <h3 class="text-lg font-semibold text-gray-900">
                            Report Post
                        </h3>
                    </div>
                    <button 
                        wire:click="closeModal"
                        class="text-gray-400 hover:text-gray-600 transition-colors"
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Form -->
                <form wire:submit.prevent="submitReport" class="p-6 space-y-4">
                    <!-- Info -->
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                        <p class="text-sm text-yellow-800">
                            <strong>Why are you reporting this post?</strong><br>
                            Your report is anonymous. If someone is in immediate danger, call local emergency services.
                        </p>
                    </div>

                    <!-- Predefined Reasons -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Select a reason
                        </label>
                        <div class="space-y-2">
                            @foreach($predefinedReasons as $predefinedReason)
                                <button
                                    type="button"
                                    wire:click="selectReason('{{ $predefinedReason }}')"
                                    class="w-full text-left px-4 py-3 border rounded-lg transition-all duration-200 {{ $selectedReason === $predefinedReason ? 'border-yellow-500 bg-yellow-50 text-yellow-900' : 'border-gray-300 hover:border-gray-400 text-gray-700' }}"
                                >
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-medium">{{ $predefinedReason }}</span>
                                        @if($selectedReason === $predefinedReason)
                                            <svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                            </svg>
                                        @endif
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Custom Reason (if "Other" selected) -->
                    @if($selectedReason === 'Other' || $selectedReason === '')
                        <div>
                            <label for="reason" class="block text-sm font-medium text-gray-700 mb-2">
                                Additional details {{ $selectedReason === '' ? '(Required)' : '(Optional)' }}
                            </label>
                            <textarea 
                                id="reason"
                                wire:model="reason"
                                rows="4"
                                placeholder="Please describe why you're reporting this post..."
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent resize-none @error('reason') border-red-500 @enderror"
                            ></textarea>
                            
                            @error('reason')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror

                            <div class="flex items-center justify-between mt-1">
                                <span class="text-xs text-gray-500">
                                    Minimum 10 characters
                                </span>
                                <span class="text-xs text-gray-500">
                                    {{ strlen($reason) }}/500
                                </span>
                            </div>
                        </div>
                    @endif

                    <!-- Actions -->
                    <div class="flex items-center justify-end space-x-3 pt-4 border-t">
                        <button 
                            type="button"
                            wire:click="closeModal"
                            class="px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors"
                        >
                            Cancel
                        </button>
                        <button 
                            type="submit"
                            wire:loading.attr="disabled"
                            wire:loading.class="opacity-50 cursor-not-allowed"
                            class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            <span wire:loading.remove wire:target="submitReport">Submit Report</span>
                            <span wire:loading wire:target="submitReport" class="flex items-center">
                                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Submitting...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>