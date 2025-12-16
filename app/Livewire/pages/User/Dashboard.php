<?php

namespace App\Livewire\Pages\User;

use App\Models\Post;
use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class Dashboard extends Component
{
    public $posts = [];
    public $perPage = 3;
    public $page = 1;
    public $search = '';
    
    // Properties untuk edit modal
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

    // Method untuk membuka edit modal
    public function editPost($postId)
    {
        $post = Post::where('id', $postId)
            ->where('user_id', Auth::id())
            ->first();

        if ($post) {
            $this->editingPostId = $postId;
            $this->editContent = $post->content;
            $this->showEditModal = true;
        } else {
            session()->flash('error', 'Post not found or you do not have permission to edit.');
        }
    }

    // Method untuk cancel edit
    public function cancelEdit()
    {
        $this->editingPostId = null;
        $this->editContent = '';
        $this->showEditModal = false;
    }

    // Method untuk update post
    public function updatePost()
    {
        $this->validate([
            'editContent' => 'required|string|max:1000',
        ]);

        $post = Post::where('id', $this->editingPostId)
            ->where('user_id', Auth::id())
            ->first();

        if ($post) {
            $post->update([
                'content' => $this->editContent,
            ]);

            session()->flash('success', 'Post updated successfully!');
            $this->cancelEdit();
            $this->loadPosts();
        }
    }

    // Method untuk delete post
    public function deletePost($postId)
    {
        $post = Post::where('id', $postId)
            ->where('user_id', Auth::id())
            ->first();

        if ($post) {
            // Soft delete
            $post->update(['is_deleted' => true]);
            
            // Atau hard delete jika mau hapus sepenuhnya:
            // if ($post->image) {
            //     Storage::disk('public')->delete($post->image);
            // }
            // $post->delete();

            session()->flash('success', 'Post deleted successfully!');
            $this->loadPosts();
        } else {
            session()->flash('error', 'Post not found or you do not have permission to delete.');
        }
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
        return view('livewire.pages.user.dashboard');
    }
}