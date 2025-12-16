<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Check User Statistics') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Search User Section -->
            <div class="bg-white overflow-visible shadow-sm sm:rounded-lg mb-6 relative z-50">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold">Search User</h3>
                        {{-- nyari user --}}
                        @if($selectedUser)
                            <button wire:click="clearSelection" 
                                    class="text-sm text-red-600 hover:text-red-800 font-medium">
                                Clear Selection
                            </button>
                        @endif
                    </div>
                    <div class="relative">
                        <input type="text" wire:model.live.debounce.300ms="search"
                            placeholder="Search by name or email..."
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" />
                        
                        <!-- Search hasil kebawahhh-->
                        @if(strlen($search) >= 2 && count($searchResults) > 0)
                            <div class="absolute z-50 w-full mt-2 bg-white border border-gray-300 rounded-lg shadow-xl max-h-60 overflow-y-auto">
                                @foreach($searchResults as $user)
                                    <div wire:click="selectUser({{ $user->id }})" 
                                         class="p-3 hover:bg-gray-100 cursor-pointer flex items-center space-x-3 border-b last:border-b-0">
                                        <img src="{{ $user->profile_photo_url ?? '' }}" 
                                             alt="{{ $user->name }}"
                                             class="w-10 h-10 rounded-full object-cover">
                                        <div>
                                            <p class="font-semibold text-gray-800">{{ $user->name }}</p>
                                            <p class="text-sm text-gray-500">{{ $user->email }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- User Profile & Stats -->
            @if($selectedUser)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6">
                        <div class="flex items-center space-x-4 mb-6">
                            <img src="{{ $selectedUser->profile_photo_url ?? '' }}" 
                                 alt="{{ $selectedUser->name }}"
                                 class="w-20 h-20 rounded-full border-4 border-blue-500 object-cover">
                            <div>
                                <h3 class="text-2xl font-bold text-gray-800">{{ $selectedUser->name }}</h3>
                                <p class="text-gray-500">{{ $selectedUser->email }}</p>
                                <p class="text-gray-600 mt-1">{{ $selectedUser->bio ?? 'No bio' }}</p>
                            </div>
                        </div>

                        <!-- Stats Grid -->
                        <div class="grid grid-cols-2 md:grid-cols-6 gap-4">
                            <div class="bg-blue-50 p-4 rounded-lg text-center">
                                <p class="text-3xl font-bold text-blue-600">{{ count($userPosts) }}</p>
                                <p class="text-sm text-gray-600">Posts</p>
                            </div>
                            <div class="bg-red-50 p-4 rounded-lg text-center">
                                <p class="text-3xl font-bold text-red-600">{{ count($likedPosts) }}</p>
                                <p class="text-sm text-gray-600">Liked</p>
                            </div>
                            <div class="bg-yellow-50 p-4 rounded-lg text-center">
                                <p class="text-3xl font-bold text-yellow-600">{{ count($bookmarkedPosts) }}</p>
                                <p class="text-sm text-gray-600">Bookmarked</p>
                            </div>
                            <div class="bg-green-50 p-4 rounded-lg text-center">
                                <p class="text-3xl font-bold text-green-600">{{ count($commentedPosts) }}</p>
                                <p class="text-sm text-gray-600">Commented</p>
                            </div>
                            <div class="bg-purple-50 p-4 rounded-lg text-center">
                                <p class="text-3xl font-bold text-purple-600">{{ count($followers) }}</p>
                                <p class="text-sm text-gray-600">Followers</p>
                            </div>
            <div class="bg-pink-50 p-4 rounded-lg text-center">
                <p class="text-3xl font-bold text-pink-600">{{ count($following) }}</p>
                <p class="text-sm text-gray-600">Following</p>
            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabs Navigation -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="flex border-b overflow-x-auto">
                        <button wire:click="setActiveTab('posts')" 
                                class="px-6 py-3 font-medium {{ $activeTab === 'posts' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-500 hover:text-gray-700' }}">
                            Posts ({{ count($userPosts) }})
                        </button>
                        <button wire:click="setActiveTab('likes')" 
                                class="px-6 py-3 font-medium {{ $activeTab === 'likes' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-500 hover:text-gray-700' }}">
                            Liked ({{ count($likedPosts) }})
                        </button>
                        <button wire:click="setActiveTab('bookmarks')" 
                                class="px-6 py-3 font-medium {{ $activeTab === 'bookmarks' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-500 hover:text-gray-700' }}">
                            Bookmarked ({{ count($bookmarkedPosts) }})
                        </button>
                        <button wire:click="setActiveTab('comments')" 
                                class="px-6 py-3 font-medium {{ $activeTab === 'comments' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-500 hover:text-gray-700' }}">
                            Comments ({{ count($commentedPosts) }})
                        </button>
                        <button wire:click="setActiveTab('followers')" 
                                class="px-6 py-3 font-medium {{ $activeTab === 'followers' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-500 hover:text-gray-700' }}">
                            Followers ({{ count($followers) }})
                        </button>
                        <button wire:click="setActiveTab('following')" 
                                class="px-6 py-3 font-medium {{ $activeTab === 'following' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-500 hover:text-gray-700' }}">
                            Following ({{ count($following) }})
                        </button>
                    </div>
                </div>

                <!-- Tab Content -->
                <div class="space-y-6">
                    <!-- Posts Tab -->
                    @if($activeTab === 'posts')
                        @forelse($userPosts as $post)
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6">
                                    <div class="flex items-start space-x-3 mb-4">
                                        <img src="{{ $post->user->profile_photo_url ?? '' }}" 
                                             alt="{{ $post->user->name ?? 'User' }}"
                                             class="w-12 h-12 rounded-full object-cover">
                                        <div class="flex-1">
                                            <h4 class="font-semibold">{{ $post->user->name ?? 'Unknown' }}</h4>
                                            <p class="text-sm text-gray-500">{{ $post->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                    <p class="text-gray-800 mb-4">{{ $post->content }}</p>
                                    @if($post->image)
                                        <img src="{{ Storage::url($post->image) }}" 
                                             alt="Post image"
                                             class="w-full max-h-96 object-cover rounded-lg mb-4">
                                    @endif
                                    <div class="flex items-center space-x-6 text-sm text-gray-500 pb-3 border-b">
                                        <span>❤️ {{ $post->likes_count }} likes</span>
                                        <span>💬 {{ $post->comments_count }} comments</span>
                                        <span>🔁 {{ $post->reposts_count }} reposts</span>
                                    </div>

                                    <!-- Post Actions -->
                                    <div class="flex items-center justify-between pt-3">
                                        <div class="flex items-center space-x-4">
                                            <livewire:pages.user.post.like-button :postId="$post->id" :key="'like-posts-' . $post->id" />

                                            <livewire:pages.user.post.comment-button :postId="$post->id" :key="'comment-posts-' . $post->id" />

                                            @if ($post->user_id !== Auth::id())
                                                <livewire:pages.user.post.repost-button :postId="$post->id" :key="'repost-posts-' . $post->id" />
                                            @endif
                                        </div>

                                        <div class="flex items-center space-x-4">
                                            <livewire:pages.user.post.bookmark-button :postId="$post->id" :key="'bookmark-posts-' . $post->id" />
                                            @if ($post->user_id !== Auth::id())
                                                <livewire:pages.user.post.report-button :postId="$post->id" :key="'report-posts-' . $post->id" />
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
                                                            <span class="font-semibold text-sm">{{ $comment->user->name ?? 'Unknown' }}</span>
                                                            <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() ?? '' }}</span>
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
                            <div class="bg-white p-12 text-center rounded-lg">
                                <p class="text-gray-500">No posts yet</p>
                            </div>
                        @endforelse
                    @endif

                    <!-- Liked Posts Tab -->
                    @if($activeTab === 'likes')
                        @forelse($likedPosts as $post)
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6">
                                    <div class="flex items-center mb-2">
                                        <span class="text-sm text-red-500 font-medium">❤️ Liked this post</span>
                                    </div>
                                    <div class="flex items-start space-x-3 mb-4">
                                        <img src="{{ $post->user->profile_photo_url ?? '' }}" 
                                             alt="{{ $post->user->name ?? 'User' }}"
                                             class="w-12 h-12 rounded-full object-cover">
                                        <div class="flex-1">
                                            <h4 class="font-semibold">{{ $post->user->name ?? 'Unknown' }}</h4>
                                            <p class="text-sm text-gray-500">{{ $post->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                    <p class="text-gray-800 mb-4">{{ $post->content }}</p>
                                    @if($post->image)
                                        <img src="{{ Storage::url($post->image) }}" 
                                             alt="Post image"
                                             class="w-full max-h-96 object-cover rounded-lg mb-4">
                                    @endif
                                    <div class="flex items-center space-x-6 text-sm text-gray-500 pb-3 border-b">
                                        <span>❤️ {{ $post->likes_count }} likes</span>
                                        <span>💬 {{ $post->comments_count }} comments</span>
                                        <span>🔁 {{ $post->reposts_count }} reposts</span>
                                    </div>

                                    <!-- Post Actions -->
                                    <div class="flex items-center justify-between pt-3">
                                        <div class="flex items-center space-x-4">
                                            <livewire:pages.user.post.like-button :postId="$post->id" :key="'like-likes-' . $post->id" />
                                            <livewire:pages.user.post.comment-button :postId="$post->id" :key="'comment-likes-' . $post->id" />
                                            @if ($post->user_id !== Auth::id())
                                                <livewire:pages.user.post.repost-button :postId="$post->id" :key="'repost-likes-' . $post->id" />
                                            @endif
                                        </div>

                                        <div class="flex items-center space-x-4">
                                            <livewire:pages.user.post.bookmark-button :postId="$post->id" :key="'bookmark-likes-' . $post->id" />
                                            @if ($post->user_id !== Auth::id())
                                                <livewire:pages.user.post.report-button :postId="$post->id" :key="'report-likes-' . $post->id" />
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
                                                            <span class="font-semibold text-sm">{{ $comment->user->name ?? 'Unknown' }}</span>
                                                            <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() ?? '' }}</span>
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
                            <div class="bg-white p-12 text-center rounded-lg">
                                <p class="text-gray-500">No liked posts</p>
                            </div>
                        @endforelse
                    @endif

                    <!-- Bookmarked Posts Tab -->
                    @if($activeTab === 'bookmarks')
                        @forelse($bookmarkedPosts as $post)
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6">
                                    <div class="flex items-center mb-2">
                                        <span class="text-sm text-yellow-600 font-medium">🔖 Bookmarked this post</span>
                                    </div>
                                    <div class="flex items-start space-x-3 mb-4">
                                        <img src="{{ $post->user->profile_photo_url ?? '' }}" 
                                             alt="{{ $post->user->name ?? 'User' }}"
                                             class="w-12 h-12 rounded-full object-cover">
                                        <div class="flex-1">
                                            <h4 class="font-semibold">{{ $post->user->name ?? 'Unknown' }}</h4>
                                            <p class="text-sm text-gray-500">{{ $post->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                    <p class="text-gray-800 mb-4">{{ $post->content }}</p>
                                    @if($post->image)
                                        <img src="{{ Storage::url($post->image) }}" 
                                             alt="Post image"
                                             class="w-full max-h-96 object-cover rounded-lg mb-4">
                                    @endif
<div class="flex items-center space-x-6 text-sm text-gray-500 pb-3 border-b">

    <span class="flex items-center gap-1">
        <i class="fa-solid fa-heart text-red-500"></i>
        {{ $post->likes_count }} likes
    </span>

    <span class="flex items-center gap-1">
        <i class="fa-regular fa-comment"></i>
        {{ $post->comments_count }} comments
    </span>

    <span class="flex items-center gap-1">
        <i class="fa-solid fa-retweet"></i>
        {{ $post->reposts_count }} reposts
    </span>

</div>

                                    <!-- Post Actions -->
                                    <div class="flex items-center justify-between pt-3">
                                        <div class="flex items-center space-x-4">
                                            <livewire:pages.user.post.like-button :postId="$post->id" :key="'like-bookmarks-' . $post->id" />
                                            <livewire:pages.user.post.comment-button :postId="$post->id" :key="'comment-bookmarks-' . $post->id" />
                                            @if ($post->user_id !== Auth::id())
                                                <livewire:pages.user.post.repost-button :postId="$post->id" :key="'repost-bookmarks-' . $post->id" />
                                            @endif
                                        </div>

                                        <div class="flex items-center space-x-4">
                                            <livewire:pages.user.post.bookmark-button :postId="$post->id" :key="'bookmark-bookmarks-' . $post->id" />
                                            @if ($post->user_id !== Auth::id())
                                                <livewire:pages.user.post.report-button :postId="$post->id" :key="'report-bookmarks-' . $post->id" />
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
                                                            <span class="font-semibold text-sm">{{ $comment->user->name ?? 'Unknown' }}</span>
                                                            <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() ?? '' }}</span>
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
                            <div class="bg-white p-12 text-center rounded-lg">
                                <p class="text-gray-500">No bookmarked posts</p>
                            </div>
                        @endforelse
                    @endif

                    <!-- Commented Posts Tab -->
                    @if($activeTab === 'comments')
                        @forelse($commentedPosts as $post)
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6">
                                    <div class="flex items-start space-x-3 mb-4">
                                        <img src="{{ $post->user->profile_photo_url ?? '' }}" 
                                             alt="{{ $post->user->name ?? 'User' }}"
                                             class="w-12 h-12 rounded-full object-cover">
                                        <div class="flex-1">
                                            <h4 class="font-semibold">{{ $post->user->name ?? 'Unknown' }}</h4>
                                            <p class="text-sm text-gray-500">{{ $post->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                    <p class="text-gray-800 mb-4">{{ $post->content }}</p>
                                    @if($post->image)
                                        <img src="{{ Storage::url($post->image) }}" 
                                             alt="Post image"
                                             class="w-full max-h-96 object-cover rounded-lg mb-4">
                                    @endif
                                    
                                    <!-- User's Comments on this post -->
                                    <div class="mt-4 pt-4 border-t">
                                        <p class="text-sm font-medium text-green-600 mb-3">💬 {{ $selectedUser->name }}'s comments:</p>
                                        @foreach($post->postComments as $comment)
                                            <div class="bg-gray-50 p-3 rounded-lg mb-2">
                                                <div class="flex items-center justify-between mb-1">
                                                    <span class="font-semibold text-sm">{{ $comment->user->name }}</span>
                                                    <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                                                </div>
                                                <p class="text-sm text-gray-800">{{ $comment->comment }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="bg-white p-12 text-center rounded-lg">
                                <p class="text-gray-500">No commented posts</p>
                            </div>
                        @endforelse
                    @endif

                    <!-- Followers Tab -->
                    @if($activeTab === 'followers')
                        @forelse($followers as $follower)
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6">
                                    <div class="flex items-center space-x-4">
                                        <img src="{{ $follower->profile_photo_url ?? '' }}" 
                                             alt="{{ $follower->name }}"
                                             class="w-16 h-16 rounded-full object-cover">
                                        <div class="flex-1">
                                            <h4 class="font-semibold text-lg">{{ $follower->name }}</h4>
                                            <p class="text-sm text-gray-500">{{ $follower->email }}</p>
                                            <p class="text-sm text-gray-600 mt-1">{{ $follower->bio ?? 'No bio' }}</p>
<div class="flex items-center space-x-4 mt-2 text-sm text-gray-500">
    <span>
        <i class="fa-solid fa-pen-to-square mr-1"></i>
        {{ $follower->posts_count }} posts
    </span>

    <span>
        <i class="fa-solid fa-users mr-1"></i>
        {{ $follower->followers_count }} followers
    </span>

    <span>
        <i class="fa-solid fa-user-plus mr-1"></i>
        {{ $follower->following_count }} following
    </span>
</div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="bg-white p-12 text-center rounded-lg">
                                <p class="text-gray-500">No followers</p>
                            </div>
                        @endforelse
                    @endif

                    <!-- Following Tab -->
                    @if($activeTab === 'following')
                        @forelse($following as $followingUser)
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6">
                                    <div class="flex items-center space-x-4">
                                        <img src="{{ $followingUser->profile_photo_url ?? '' }}" 
                                             alt="{{ $followingUser->name }}"
                                             class="w-16 h-16 rounded-full object-cover">
                                        <div class="flex-1">
                                            <h4 class="font-semibold text-lg">{{ $followingUser->name }}</h4>
                                            <p class="text-sm text-gray-500">{{ $followingUser->email }}</p>
                                            <p class="text-sm text-gray-600 mt-1">{{ $followingUser->bio ?? 'No bio' }}</p>
                                            <div class="flex items-center space-x-4 mt-2 text-sm text-gray-500">
                                                <span>📝 {{ $followingUser->posts_count }} posts</span>
                                                <span>👥 {{ $followingUser->followers_count }} followers</span>
                                                <span>➡️ {{ $followingUser->following_count }} following</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="bg-white p-12 text-center rounded-lg">
                                <p class="text-gray-500">Not following anyone</p>
                            </div>
                        @endforelse
                    @endif
                </div>
            @else
                <div class="bg-white p-12 text-center rounded-lg">
                    <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">Search for a user</h3>
                    <p class="text-gray-500">Enter a name or email to view user statistics</p>
                </div>
            @endif
        </div>
    </div>
</div>