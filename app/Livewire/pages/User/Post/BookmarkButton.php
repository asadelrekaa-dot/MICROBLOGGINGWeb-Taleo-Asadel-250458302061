<?php

namespace App\Livewire\Pages\User\Post;

use App\Models\Post;
use App\Models\PostBookmark;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class BookmarkButton extends Component
{
    public $postId;
    public $isBookmarked = false;

    public function mount($postId)
    {
        $this->postId = $postId;
        $this->loadBookmarkStatus();
    }

    public function loadBookmarkStatus()
    {
        $this->isBookmarked = PostBookmark::where('post_id', $this->postId)
            ->where('user_id',Auth::id())
            ->exists();
    }

    public function toggleBookmark()
    {
        $existingBookmark = PostBookmark::where('post_id', $this->postId)
            ->where('user_id',Auth::id())
            ->first();

        if ($existingBookmark) {
            // Remove bookmark
            $existingBookmark->delete();
            $this->isBookmarked = false;
            session()->flash('sweet-alert', [
                'icon' => 'success',
                'title' => 'Post removed from bookmarks successfully'
            ]);
        } else {
            // Add bookmark
            PostBookmark::create([
                'post_id' => $this->postId,
                'user_id' =>Auth::id(),
            ]);
            $this->isBookmarked = true;
             session()->flash('sweet-alert', [
                'icon' => 'success',
                'title' => 'Post added to bookmarks successfully'
            ]);
        }

        // Dispatch event
        $this->dispatch('post-bookmarked', postId: $this->postId);

    }

    public function render()
    {
        return view('livewire.pages.user.post.bookmark-button');
    }
}