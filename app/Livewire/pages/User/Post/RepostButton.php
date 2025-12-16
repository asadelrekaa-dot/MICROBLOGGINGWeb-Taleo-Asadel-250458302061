<?php

namespace App\Livewire\Pages\User\Post;

use App\Models\Post;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class RepostButton extends Component
{
    public $postId; // ← UBAH dari Post $post ke $postId
    public bool $isReposted = false;
    public int $repostsCount = 0;

    public function mount($postId) // ← UBAH parameter
    {
        $this->postId = $postId;
        $this->loadRepostStatus();
    }

    public function loadRepostStatus()
    {
        // Hitung berapa kali post ini di-repost
        $this->repostsCount = Post::where('repost_from', $this->postId)->count();
        
        // Cek apakah user ini sudah repost
        if (Auth::check()) {
            $this->isReposted = Post::where('repost_from', $this->postId)
                ->where('user_id', Auth::id())
                ->exists();
        }
    }

    public function toggleRepost()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $originalPost = Post::find($this->postId);
        
        // Jangan repost post sendiri
        if($originalPost->user_id === Auth::id()) { // ← FIX: user_id bukan id
            session()->flash('repost-error', 'You cannot repost your own post.');
            return;
        }

        if ($this->isReposted) {
            // Hapus repost
            Post::where('repost_from', $this->postId)
                ->where('user_id', Auth::id())
                ->delete();
            
            $this->repostsCount--;
            $this->isReposted = false;
            
            session()->flash('repost-success', 'Repost removed successfully');
        } else {
            // Buat repost baru
            Post::create([
                'user_id' => Auth::id(),
                'content' => $originalPost->content, // ← FIX: hapus '- reposted' yang salah format
                'repost_from' => $this->postId,
            ]);
            
            $this->repostsCount++;
            $this->isReposted = true;
            
            session()->flash('repost-success', 'Post reposted successfully');
        }

        $this->dispatch('post-reposted', postId: $this->postId);
    }

    public function render()
    {
        return view('livewire.pages.user.post.repost-button');
    }
}