<?php

namespace App\Livewire\Pages\User\Post;

use App\Models\Post;
use App\Models\PostLike;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class LikeButton extends Component
{
    public $postId;
    public $likesCount = 0;
    public $isLiked = false;

    public function mount($postId)
    {
        $this->postId = $postId;
        $this->loadLikeStatus();
    }

    public function loadLikeStatus()
    {
        $post = Post::find($this->postId);
        $this->likesCount = $post->postLikes()->count();
        $this->isLiked = $post->postLikes()
            ->where('user_id',Auth::id())
            ->exists();
    }

    public function toggleLike()
    {
        $existingLike = PostLike::where('post_id', $this->postId)
            ->where('user_id',Auth::id())
            ->first();

        if ($existingLike) {
            // Unlike
            $existingLike->delete();
            $this->isLiked = false;
            $this->likesCount--;
        } else {
            // Like
            PostLike::create([
                'post_id' => $this->postId,
                'user_id' =>Auth::id(),
            ]);
            $this->isLiked = true;
            $this->likesCount++;
        }

        // Dispatch event ke parent untuk refresh jika perlu
        $this->dispatch('post-liked', postId: $this->postId);

       session()->flash('sweet-alert', [
                'icon' => 'success',
                'title' => 'Post liked successfully'
            ]);
    }

    public function render()
    {
        return view('livewire.pages.user.post.like-button');
    }
}