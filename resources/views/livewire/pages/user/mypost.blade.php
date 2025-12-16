<!-- BACKGROUND WRAPPER -->
<div
    class="min-h-screen bg-cover bg-center bg-no-repeat relative"
    style="background-image: url('https://i.pinimg.com/736x/22/91/86/2291862508b5aebdede0db465fbef997.jpg');"
>

    <!-- OVERLAY (optional biar teks kebaca) -->
    <div class="absolute inset-0 bg-white/80"></div>

    <!-- CONTENT -->
    <div class="relative py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="space-y-6">

                <livewire:pages.user.post.create-post />

                <input type="text"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Search posts..."
                    class="w-full p-2 border border-gray-300 rounded-lg"
                />

                {{-- POSTS --}}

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

                                <!-- Post Menu (for owner) -->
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

                            <!-- Repost Badge -->
                            @if ($post->repost_from ?? false)
                                <div class="mb-3 flex items-center text-sm text-gray-500 bg-gray-50 p-2 rounded-lg">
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
                                <p class="text-gray-800">{{ $post->content ?? '' }}</p>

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
