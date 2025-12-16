<!-- BACKGROUND WRAPPER -->
<div
    class="min-h-screen bg-cover bg-center bg-no-repeat relative"
    style="background-image: url('https://i.pinimg.com/736x/22/91/86/2291862508b5aebdede0db465fbef997.jpg');"
>

    <!-- OVERLAY (opsional, biar teks kebaca) -->
    <div class="absolute inset-0 bg-white/80"></div>

    <!-- CONTENT -->
    <div class="relative py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="space-y-6">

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

                                <div class="ml-4">
                                    <livewire:pages.user.post.follow-button :userId="$post->user_id"
                                        :key="'follow-' . $post->user_id" />
                                </div>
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
                                    <livewire:pages.user.post.repost-button :postId="$post->id"
                                        :key="'repost-' . $post->id" />
                                </div>

                                <div class="flex items-center space-x-4">
                                    <livewire:pages.user.post.bookmark-button :postId="$post->id" :key="'bookmark-' . $post->id" />
                                    <livewire:pages.user.post.report-button :postId="$post->id"
                                        :key="'report-' . $post->id" />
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
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-700 mb-2">No posts from people you follow</h3>
                            <p class="text-gray-500 mb-4">Follow users to see their posts here</p>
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
