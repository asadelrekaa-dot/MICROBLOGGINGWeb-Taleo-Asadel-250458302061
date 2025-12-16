<?php

namespace App\Livewire\Pages\User;

use App\Models\Post;
use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Auth;

class FollowingPosts extends Component
{
    public $posts = [];
    public $perPage = 3;
    public $page = 1;
    public $search = '';

    public function mount()
    {
        $this->loadPosts();
    }

    public function updatedSearch()
    {
        $this->page = 1;
        $this->loadPosts();
    }

    public function loadPosts()
    {
        // Get IDs of users that current user follows
        $followingUserIds = Auth::user()
            ->followingUsers()
            ->pluck('users.id'); // Note: 'users.id' karena belongsToMany

        $this->posts = Post::query()
            ->with([
                'user' => function ($query) {
                    $query->select('id', 'name', 'profile_photo_path');
                },
                'postLikes' => function ($query) {
                    $query->where('user_id', Auth::id());
                },
                'postBookmarks' => function ($query) {
                    $query->where('user_id', Auth::id());
                },
                'postComments' => function ($query) {
                    $query->latest()->take(3);
                },
                'postComments.user:id,name,profile_photo_path',
                'originalPost.user:id,name',
            ])
            ->withCount([
                'postLikes as likes_count',
                'postComments as comments_count',
            ])
            ->selectRaw('posts.*, 
                (SELECT COUNT(*) FROM posts as reposts WHERE reposts.repost_from = posts.id) as reposts_count')
            ->where('is_deleted', false)
            ->whereIn('user_id', $followingUserIds) // Filter hanya post dari user yang di-follow
            // Search logic
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('content', 'LIKE', '%' . $this->search . '%')
                        ->orWhereHas('user', function ($userQuery) {
                            $userQuery->where('name', 'LIKE', '%' . $this->search . '%');
                        });
                });
            })
            ->latest()
            ->take($this->perPage * $this->page)
            ->get()
            ->map(function ($post) {
                $post->is_liked = $post->postLikes->isNotEmpty();
                $post->is_bookmarked = $post->postBookmarks->isNotEmpty();
                return $post;
            });
    }

    public function loadMore()
    {
        $this->page++;
        $this->loadPosts();
    }

    #[On('post-liked')]
    public function handlePostLiked()
    {
        $this->loadPosts();
    }

    #[On('post-bookmarked')]
    public function handlePostBookmarked()
    {
        $this->loadPosts();
    }

    #[On('post-reposted')]
    public function handlePostReposted()
    {
        $this->loadPosts();
    }

    #[On('post-created')]
    public function handlePostCreated()
    {
        $this->loadPosts();
    }

    public function viewAllComments($postId)
    {
        $this->dispatch('open-comments-modal', postId: $postId);
    }

    public function render()
    {
        return view('livewire.pages.user.following-posts');
    }
}