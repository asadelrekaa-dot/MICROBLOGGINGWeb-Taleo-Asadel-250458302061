<?php

namespace App\Livewire\Pages\User\Post;

use App\Models\Post;
use App\Models\PostComment;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class CommentButton extends Component
{
    public $postId;
    public $commentsCount = 0;
    public $showModal = false;
    
    // Form fields
    public $commentText = '';
    
    // Comments list
    public $comments = [];
    public $loadingComments = false;

    public function mount($postId)
    {
        $this->postId = $postId;
        $this->loadCommentStatus();
    }

    public function loadCommentStatus()
    {
        $post = Post::find($this->postId);
        $this->commentsCount = $post->postComments()->count();
    }

    public function openModal()
    {
        $this->showModal = true;
        $this->loadComments();
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function loadComments()
    {
        $this->loadingComments = true;
        
        $this->comments = PostComment::where('post_id', $this->postId)
            ->with('user:id,name,profile_photo_path')
            ->latest()
            ->get()
            ->map(function ($comment) {
                return [
                    'id' => $comment->id,
                    'content' => $comment->comment, // ← UBAH INI dari 'content' ke 'comment'
                    'created_at' => $comment->created_at->diffForHumans(),
                    'user' => [
                        'name' => $comment->user->name,
                        'profile_photo' => $comment->user->profile_photo_path 
                            ? asset('storage/' . $comment->user->profile_photo_path)
                            : 'https://ui-avatars.com/api/?name=' . urlencode($comment->user->name),
                    ],
                    'is_owner' => $comment->user_id === Auth::id(),
                ];
            })
            ->toArray();
        
        $this->loadingComments = false;
    }

    public function submitComment()
    {
        $this->validate([
            'commentText' => 'required|string|max:500',
        ], [
            'commentText.required' => 'Comment cannot be empty.',
            'commentText.max' => 'Comment is too long (max 500 characters).',
        ]);

        PostComment::create([
            'post_id' => $this->postId,
            'user_id' => Auth::id(),
            'comment' => $this->commentText, // ← UBAH INI dari 'content' ke 'comment'
        ]);

        $this->commentsCount++;
        $this->resetForm();
        $this->loadComments();
        
        // Dispatch event ke parent
        $this->dispatch('post-commented', postId: $this->postId);
        
        session()->flash('comment-success', 'Comment posted successfully!');

         session()->flash('sweet-alert', [
                'icon' => 'success',
                'title' => 'Comment posted successfully'
            ]);
    }

    public function deleteComment($commentId)
    {
        $comment = PostComment::find($commentId);
        
        if ($comment && $comment->user_id === Auth::id()) {
            $comment->delete();
            $this->commentsCount--;
            $this->loadComments();
            
            $this->dispatch('post-commented', postId: $this->postId);
            
            session()->flash('comment-success', 'Comment deleted successfully!');
             session()->flash('sweet-alert', [
                'icon' => 'success',
                'title' => 'Comment removed successfully'
            ]);
        }
    }

    public function resetForm()
    {
        $this->commentText = '';
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.pages.user.post.comment-button');
    }
}