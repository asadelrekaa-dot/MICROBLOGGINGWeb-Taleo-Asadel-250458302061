<div>
<div class="py-12 min-h-screen bg-cover bg-center bg-no-repeat relative" style="background-image: url('https://i.pinimg.com/736x/22/91/86/2291862508b5aebdede0db465fbef997.jpg');">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Left Sidebar - User Info & Stats -->

<div class="lg:col-span-1 space-y-6">
    
    <!-- Sticky Wrapper -->
    <div class="sticky top-24">
        
        <!-- User Profile Card -->
        <div class="bg-white/80 backdrop-blur-md
                    overflow-hidden shadow-sm
                    rounded-xl border border-[#cdded6]">

            <div class="p-6">
                <div class="flex flex-col items-center">

                    {{-- PROFILE (DIPERTAHANKAN) --}}
                    <img src="{{ auth()->user()->profile_photo_url ?? '' }}"
                        alt="{{ auth()->user()->name ?? 'User' }}"
                        class="w-24 h-24 rounded-full
                               border-4 border-[#4f6f64]
                               mb-4 object-cover">

                    <h3 class="text-xl font-bold text-[#2f4f46]">
                        {{ auth()->user()->name ?? 'Unknown' }}
                    </h3>

                    <p class="text-gray-500 text-sm">
                        {{ auth()->user()->email ?? '' }}
                    </p>

                    <p class="text-gray-500 text-sm mt-2 text-center">
                        {{ auth()->user()->bio ?? '' }}
                    </p>

                    {{-- SIMPLE STATS BAR --}}
                    <div class="mt-4 text-sm text-[#4f6f64]
                                flex items-center justify-center gap-3 flex-wrap">

                        <span class="font-medium">
                            Posts
                            <strong class="text-[#2f4f46]">
                                {{ $posts->count() ?? 0 }}
                            </strong>
                        </span>

                        <span class="opacity-40">|</span>

                        <span class="font-medium">
                            Followers
                            <strong class="text-[#2f4f46]">
                                {{ auth()->user()->followers()->count() ?? 0 }}
                            </strong>
                        </span>

                        <span class="opacity-40">|</span>

                        <span class="font-medium">
                            Following
                            <strong class="text-[#2f4f46]">
                                {{ auth()->user()->following()->count() ?? 0 }}
                            </strong>
                        </span>
                    </div>

                    {{-- EDIT PROFILE BUTTON --}}
                    <div class="mt-6 w-full">
                        <a href="{{ route('profile.show') }}"
                           class="block w-full text-center
                                  bg-[#4f6f64] hover:bg-[#3f5f55]
                                  text-white py-2 rounded-lg transition">
                            Edit Profile
                        </a>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>


                <!-- Main Content - Posts Feed -->
    <div class="lg:col-span-2 space-y-6">
                    <!-- Create Post Section -->
                    {{-- <livewire:pages.user.post.create-post /> --}}

                    {{-- Search Bar --}}
<div class="sbg-gray-50 pb-3">
    <input
        type="text"
        wire:model.live.debounce.300ms="search"
        placeholder="Search posts by name or content..."
        class="w-full p-2 border border-gray-300 rounded-lg"
    />
</div>

                    <!-- Posts Feed -->
                    @forelse($posts ?? [] as $post)
                        <div
                            class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition-shadow duration-200">
                            <div class="p-6">
                                <!-- Post Header -->
                                <div class="flex items-start justify-between mb-4">
                                    <div class="flex items-center space-x-3">
                                        <img src="{{ $post->user->profile_photo_url ?? '' }}"
                                            alt="{{ $post->user->name ?? 'User' }}"
                                            class="w-12 h-12 rounded-full border-2 border-gray-200 object-cover">
                                        <div>
                                            <h4 class="font-semibold text-gray-900 hover:text-blue-600 cursor-pointer">
                                                {{ $post->user->name ?? 'Unknown' }}
                                            </h4>
                                            <p class="text-sm text-gray-500 flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                {{ $post->created_at->diffForHumans() ?? 'Unknown' }}
                                            </p>
                                        </div>
                                    </div>

                                    @if ($post->user_id !== Auth::id())
                                        <div class="ml-4">
                                            <livewire:pages.user.post.follow-button :userId="$post->user_id"
                                                :key="'follow-' . $post->user_id" />
                                        </div>
                                    @endif

                                    <!-- Post Menu (for user) -->
                                    
                                    @if ($post->user_id === Auth::id())
                                        <div class="relative" x-data="{ open: false }">

                                            <button @click="open = !open" class="text-gray-400 hover:text-gray-600">
                                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                                    <path
                                                        d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z" />
                                                </svg>
                                            </button>

                                            <div x-show="open" @click.away="open = false" x-transition
                                                class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg z-10 py-1 border border-gray-200">

                                                <!-- Edit Button -->
                                                <button wire:click="editPost({{ $post->id }})"
                                                    @click="open = false"
                                                    class="w-full text-left px-4 py-2 hover:bg-gray-100 flex items-center space-x-2 text-gray-700">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                    <span>Edit Post</span>
                                                </button>

                                                <!-- Delete Button -->
                                                <button wire:click="deletePost({{ $post->id }})"
                                                    wire:confirm="Are you sure you want to delete this post?"
                                                    @click="open = false"
                                                    class="w-full text-left px-4 py-2 hover:bg-red-50 text-red-600 flex items-center space-x-2">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                    <span>Delete Post</span>
                                                </button>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                <!-- Repost-->
                                @if ($post->repost_from ?? false)
                                    <div
                                        class="mb-3 flex items-center text-sm text-gray-500 bg-gray-50 p-2 rounded-lg">
                                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        <span>Reposted from
                                            <strong>{{ $post->originalPost->user->name ?? 'Unknown' }}</strong></span>
                                    </div>
                                @endif

                                <!-- Post Content -->
                                <div class="mb-4">
                                    <p class="text-gray-800">
                                        {{ $post->content ?? '' }}</p>

                                    @if ($post->image ?? false)
                                        <div class="mt-4 rounded-lg overflow-hidden border border-gray-200">
                                            <img src="{{ Storage::url($post->image) }}" alt="Post image"
                                                class="w-full max-h-96 object-cover cursor-pointer hover:opacity-95 transition">
                                        </div>
                                    @endif
                                </div>

                                <!-- Post Stats -->
                                <div class="flex items-center space-x-6 text-sm text-gray-500 py-3 border-t border-b">
                                    <span>{{ $post->likes_count ?? 0 }} likes</span>
                                    <span>{{ $post->comments_count ?? 0 }} comments</span>
                                    <span>{{ $post->reposts_count ?? 0 }} reposts</span>
                                </div>

                                <!-- Post Actions -->
                                <div class="flex items-center justify-between pt-3">
                                    <div class="flex items-center space-x-4">
                                        <livewire:pages.user.post.like-button :postId="$post->id" :key="'like-' . $post->id" />
                                        <livewire:pages.user.post.comment-button :postId="$post->id" :key="'comment-' . $post->id" />
                                        @if ($post->user_id !== Auth::id())
                                            <livewire:pages.user.post.repost-button :postId="$post->id"
                                                :key="'repost-' . $post->id" />
                                        @endif
                                    </div>

                                    <div class="flex items-center space-x-4">
                                        <livewire:pages.user.post.bookmark-button :postId="$post->id" :key="'bookmark-' . $post->id" />
                                        @if ($post->user_id !== Auth::id())
                                            <livewire:pages.user.post.report-button :postId="$post->id"
                                                :key="'report-' . $post->id" />
                                        @endif
                                    </div>
                                </div>

                                <!-- Comments Preview -->
                                @if (isset($post->postComments) && $post->postComments->count() > 0)
                                    <div class="mt-4 space-y-3 pt-4 border-t">
                                        @foreach ($post->postComments->take(2) as $comment)
                                            <div class="flex space-x-2">
                                                <img src="{{ $comment->user->profile_photo_url ?? '' }}"
                                                    alt="{{ $comment->user->name ?? 'User' }}"
                                                    class="w-8 h-8 rounded-full object-cover">
                                                <div class="flex-1 bg-gray-50 rounded-lg p-3">
                                                    <div class="flex items-center justify-between mb-1">
                                                        <span
                                                            class="font-semibold text-sm">{{ $comment->user->name ?? 'Unknown' }}</span>
                                                        <span
                                                            class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() ?? '' }}</span>
                                                    </div>
                                                    <p class="text-sm text-gray-800">{{ $comment->comment ?? '' }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-12 text-center">
                                <div
                                    class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-700 mb-2">No posts yet</h3>
                                <p class="text-gray-500 mb-4">Be the first to share something!</p>
                            </div>
                        </div>
                    @endforelse

                    <!-- Load More Button -->
                    @if ($posts->count() >= $perPage * $page)
                        <div class="text-center py-6">
                            <button wire:click="loadMore"
                                class="bg-white hover:bg-gray-50 text-gray-700 font-medium px-8 py-3 rounded-lg shadow-sm border border-gray-200 transition inline-flex items-center space-x-2">
                                <span wire:loading.remove wire:target="loadMore">Load More Posts</span>
                                <span wire:loading wire:target="loadMore" class="flex items-center">
                                    <svg class="animate-spin h-5 w-5 mr-2" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10"
                                            stroke="currentColor" stroke-width="4" fill="none"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                        </path>
                                    </svg>
                                    Loading...
                                </span>
                                <svg wire:loading.remove wire:target="loadMore" class="w-5 h-5" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    

    <!-- Edit Post Modal - Add before closing </div> -->
    @if ($showEditModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" wire:key="edit-modal">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <!-- Background overlay -->
                <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" wire:click="cancelEdit"></div>

                <!-- Modal panel -->
                <div
                    class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                                    Edit Post
                                </h3>

                                <div class="mt-2">
                                    <textarea wire:model="editContent" rows="5"
                                        class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                        placeholder="What's on your mind?"></textarea>

                                    @error('editContent')
                                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse gap-2">
                        <button wire:click="updatePost" type="button"
                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                            <span wire:loading.remove wire:target="updatePost">Update Post</span>
                            <span wire:loading wire:target="updatePost">Updating...</span>
                        </button>

                        <button wire:click="cancelEdit" type="button"
                            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:w-auto sm:text-sm">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

</div>
