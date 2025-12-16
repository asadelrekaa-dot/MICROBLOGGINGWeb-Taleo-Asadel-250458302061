<?php

namespace App\Livewire\Pages\User;

use App\Models\Post;
use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Auth;

class MyPost extends Component
{
    public $posts = [];
    public $perPage = 3;
    public $page = 1;
    public $search = '';

    // 🔥 EDIT STATE (WAJIB)
    public $editingPostId = null;
    public $editContent = '';
    public $showEditModal = false;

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
        $this->posts = Post::query()
            ->with([
                'user:id,name,profile_photo_path',
                'postLikes' => fn ($q) => $q->where('user_id', Auth::id()),
                'postBookmarks' => fn ($q) => $q->where('user_id', Auth::id()),
                'postComments' => fn ($q) => $q->latest()->take(3),
                'postComments.user:id,name,profile_photo_path',
                'originalPost.user:id,name',
            ])
            ->withCount([
                'postLikes as likes_count',
                'postComments as comments_count',
            ])
            ->selectRaw('posts.*, 
                (SELECT COUNT(*) FROM posts AS reposts WHERE reposts.repost_from = posts.id) AS reposts_count
            ')
            ->where('is_deleted', false)
            ->where('user_id', Auth::id())
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('content', 'LIKE', "%{$this->search}%");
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

    /* ======================
     | ✏️ EDIT POST
     ====================== */
    public function editPost($postId)
    {
        $post = Post::where('id', $postId)
            ->where('user_id', Auth::id())
            ->first();

        if (! $post) {
            session()->flash('error', 'Post not found.');
            return;
        }

        $this->editingPostId = $postId;
        $this->editContent = $post->content;
        $this->showEditModal = true;
    }

    public function cancelEdit()
    {
        $this->editingPostId = null;
        $this->editContent = '';
        $this->showEditModal = false;
    }

    public function updatePost()
    {
        $this->validate([
            'editContent' => 'required|string|max:1000',
        ]);

        $post = Post::where('id', $this->editingPostId)
            ->where('user_id', Auth::id())
            ->first();

        if (! $post) {
            session()->flash('error', 'Post not found.');
            return;
        }

        $post->update([
            'content' => $this->editContent,
        ]);

        session()->flash('flash.banner', 'Post updated successfully!');
        session()->flash('flash.bannerStyle', 'success');

        $this->cancelEdit();
        $this->loadPosts();
    }

    /* ======================
     | 🗑️ DELETE POST
     ====================== */
    public function deletePost($postId)
    {
        $post = Post::where('id', $postId)
            ->where('user_id', Auth::id())
            ->first();

        if (! $post) {
            session()->flash('error', 'Post not found.');
            return;
        }

        $post->update(['is_deleted' => true]);

        session()->flash('flash.banner', 'Post deleted successfully!');
        session()->flash('flash.bannerStyle', 'success');

        $this->loadPosts();
    }

    #[On('post-liked')]
    #[On('post-bookmarked')]
    #[On('post-reposted')]
    #[On('post-created')]
    public function refreshPosts()
    {
        $this->loadPosts();
    }

    public function viewAllComments($postId)
    {
        $this->dispatch('open-comments-modal', postId: $postId);
    }

    public function render()
    {
        return view('livewire.pages.user.mypost');
    }
}
