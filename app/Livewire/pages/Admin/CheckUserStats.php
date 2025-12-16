<?php

namespace App\Livewire\Pages\Admin;

use App\Models\User;
use App\Models\Post;
use Livewire\Component;

class CheckUserStats extends Component
{
    public $search = '';
    public $selectedUser = null;
    public $userPosts = [];
    public $likedPosts = [];
    public $bookmarkedPosts = [];
    public $commentedPosts = [];
    public $followers = [];
    public $following = [];
    public $activeTab = 'posts'; // posts, likes, bookmarks, comments, followers, following

    public function updatedSearch()
    {
        // Jangan reset selectedUser jika search kosong
        // Biarkan data tetap ditampilkan
    }

    public function selectUser($userId)
    {
        $this->selectedUser = User::with([
            'posts' => function ($query) {
                $query->where('is_deleted', false);
            },
            'postLikes',
            'postBookmarks',
            'postComments',
            'followingUsers',
            'followerUsers'
        ])->find($userId);

        if ($this->selectedUser) {
            $this->loadUserData();
            // Clear search after selecting user
            $this->search = '';
        }
    }

    public function loadUserData()
    {
        if (!$this->selectedUser) return;

        // Load User's Posts
        $this->userPosts = Post::query()
            ->with([
                'user:id,name,profile_photo_path',
                'postComments.user:id,name,profile_photo_path'
            ])
            ->withCount([
                'postLikes as likes_count',
                'postComments as comments_count',
            ])
            ->selectRaw('posts.*, 
                (SELECT COUNT(*) FROM posts as reposts WHERE reposts.repost_from = posts.id) as reposts_count')
            ->where('user_id', $this->selectedUser->id)
            ->where('is_deleted', false)
            ->latest()
            ->get();

        // Load Posts that User Liked
        $likedPostIds = $this->selectedUser->postLikes()->pluck('post_id');
        $this->likedPosts = Post::query()
            ->with([
                'user:id,name,profile_photo_path',
            ])
            ->withCount([
                'postLikes as likes_count',
                'postComments as comments_count',
            ])
            ->selectRaw('posts.*, 
                (SELECT COUNT(*) FROM posts as reposts WHERE reposts.repost_from = posts.id) as reposts_count')
            ->whereIn('id', $likedPostIds)
            ->where('is_deleted', false)
            ->latest()
            ->get();

        // Load Posts that User Bookmarked
        $bookmarkedPostIds = $this->selectedUser->postBookmarks()->pluck('post_id');
        $this->bookmarkedPosts = Post::query()
            ->with([
                'user:id,name,profile_photo_path',
            ])
            ->withCount([
                'postLikes as likes_count',
                'postComments as comments_count',
            ])
            ->selectRaw('posts.*, 
                (SELECT COUNT(*) FROM posts as reposts WHERE reposts.repost_from = posts.id) as reposts_count')
            ->whereIn('id', $bookmarkedPostIds)
            ->where('is_deleted', false)
            ->latest()
            ->get();

        // Load Posts where User Commented
        $commentedPostIds = $this->selectedUser->postComments()
            ->pluck('post_id')
            ->unique();
        
        $this->commentedPosts = Post::query()
            ->with([
                'user:id,name,profile_photo_path',
                'postComments' => function ($query) {
                    $query->where('user_id', $this->selectedUser->id)
                          ->with('user:id,name,profile_photo_path')
                          ->latest();
                }
            ])
            ->withCount([
                'postLikes as likes_count',
                'postComments as comments_count',
            ])
            ->selectRaw('posts.*, 
                (SELECT COUNT(*) FROM posts as reposts WHERE reposts.repost_from = posts.id) as reposts_count')
            ->whereIn('id', $commentedPostIds)
            ->where('is_deleted', false)
            ->latest()
            ->get();
        
        // Load Followers (Users who follow this user)
        $this->followers = $this->selectedUser->followerUsers()
            ->withCount(['posts'])
            ->withCount(['followingUsers as following_count'])
            ->withCount(['followerUsers as followers_count'])
            ->get();

        // Load Following (Users that this user follows)
        $this->following = $this->selectedUser->followingUsers()
            ->withCount(['posts'])
            ->withCount(['followingUsers as following_count'])
            ->withCount(['followerUsers as followers_count'])
            ->get();
    }

    public function resetData()
    {
        $this->userPosts = [];
        $this->likedPosts = [];
        $this->bookmarkedPosts = [];
        $this->commentedPosts = [];
        $this->followers = [];
        $this->following = [];
        $this->activeTab = 'posts';
    }

    public function clearSelection()
    {
        $this->selectedUser = null;
        $this->search = '';
        $this->resetData();
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function getSearchResults()
    {
        if (strlen($this->search) < 2) {
            return [];
        }

        return User::where('name', 'LIKE', '%' . $this->search . '%')
            ->orWhere('email', 'LIKE', '%' . $this->search . '%')
            ->limit(10)
            ->get();
    }

    public function render()
    {
        return view('livewire.pages.admin.check-user-stats', [
            'searchResults' => $this->getSearchResults()
        ]);
    }
}