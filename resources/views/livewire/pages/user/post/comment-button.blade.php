<div>
    <!-- Comment Button -->
    <button 
        wire:click="openModal"
        class="flex items-center space-x-1 hover:text-blue-500 transition-colors duration-200"
    >
        <svg 
            class="w-5 h-5" 
            fill="none"
            stroke="currentColor" 
            viewBox="0 0 24 24"
            xmlns="http://www.w3.org/2000/svg"
        >
            <path 
                stroke-linecap="round" 
                stroke-linejoin="round" 
                stroke-width="2" 
                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" 
            />
        </svg>
        <span class="text-gray-600">
            {{ $commentsCount }}
        </span>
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
                class="relative bg-white rounded-lg shadow-xl w-full max-w-2xl max-h-[80vh] flex flex-col"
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
                    <h3 class="text-lg font-semibold text-gray-900">
                        Comments ({{ $commentsCount }})
                    </h3>
                    <button 
                        wire:click="closeModal"
                        class="text-gray-400 hover:text-gray-600 transition-colors"
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Comment Form -->
                <div class="p-4 border-b bg-gray-50">
                    @if (session()->has('comment-success'))
                        <div class="mb-3 p-3 bg-green-100 text-green-700 rounded-lg text-sm">
                            {{ session('comment-success') }}
                        </div>
                    @endif

                    <form wire:submit.prevent="submitComment">
                        <div class="flex space-x-3">
                            <img 
                                src="{{ Auth::user()->profile_photo_path 
                                    ? asset('storage/' . Auth::user()->profile_photo_path)
                                    : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) }}" 
                                alt="{{ Auth::user()->name }}"
                                class="w-10 h-10 rounded-full object-cover flex-shrink-0"
                            >
                            <div class="flex-1">
                                <textarea 
                                    wire:model="commentText"
                                    placeholder="Write a comment..."
                                    rows="3"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none @error('commentText') border-red-500 @enderror"
                                ></textarea>
                                
                                @error('commentText')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror

                                <div class="flex items-center justify-between mt-2">
                                    <span class="text-xs text-gray-500">
                                        {{ strlen($commentText) }}/500
                                    </span>
                                    <button 
                                        type="submit"
                                        wire:loading.attr="disabled"
                                        class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                                    >
                                        <span wire:loading.remove wire:target="submitComment">Post</span>
                                        <span wire:loading wire:target="submitComment">Posting...</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Comments List -->
                <div class="flex-1 overflow-y-auto p-4 space-y-4">
                    @if($loadingComments)
                        <div class="text-center py-8">
                            <svg class="animate-spin h-8 w-8 text-blue-500 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <p class="mt-2 text-gray-500">Loading comments...</p>
                        </div>
                    @elseif(empty($comments))
                        <div class="text-center py-8">
                            <svg class="w-16 h-16 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                            <p class="text-gray-500">No comments yet</p>
                            <p class="text-sm text-gray-400">Be the first to comment!</p>
                        </div>
                    @else
                        @foreach($comments as $comment)
                            <div class="flex space-x-3 group">
                                <img 
                                    src="{{ $comment['user']['profile_photo'] }}" 
                                    alt="{{ $comment['user']['name'] }}"
                                    class="w-10 h-10 rounded-full object-cover flex-shrink-0"
                                >
                                <div class="flex-1 min-w-0">
                                    <div class="bg-gray-100 rounded-lg p-3">
                                        <div class="flex items-center justify-between mb-1">
                                            <span class="font-semibold text-sm text-gray-900">
                                                {{ $comment['user']['name'] }}
                                            </span>
                                            @if($comment['is_owner'])
                                                <button 
                                                    wire:click="deleteComment({{ $comment['id'] }})"
                                                    wire:confirm="Are you sure you want to delete this comment?"
                                                    class="opacity-0 group-hover:opacity-100 text-red-500 hover:text-red-700 transition-all"
                                                >
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            @endif
                                        </div>
                                        <p class="text-gray-800 text-sm">
                                            {{ $comment['content'] }}
                                        </p>
                                    </div>
                                    <p class="text-xs text-black mt-1 ml-3">
                                        {{ $comment['created_at'] }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif
</div>