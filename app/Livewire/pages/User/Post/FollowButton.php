<?php

namespace App\Livewire\Pages\User\Post;

use App\Models\User;
use App\Models\FollowedUser;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class FollowButton extends Component
{
    public $userId;
    public $followersCount = 0;
    public $isFollowing = false;

    public function mount($userId)
    {
        $this->userId = $userId;
        $this->loadFollowStatus();
    }

    public function loadFollowStatus()
    {
        $user = User::find($this->userId);
        
        // Hitung jumlah followers (berapa orang yang follow user ini)
        $this->followersCount = $user->followers()->count();
        
        // Cek apakah user yang login sudah follow user ini
        $this->isFollowing = FollowedUser::where('followed_user_id', $this->userId)
            ->where('user_id', Auth::id())
            ->exists();
    }

    public function toggleFollow()
    {
        // Tidak bisa follow diri sendiri
        if ($this->userId == Auth::id()) {
            session()->flash('sweet-alert', [
                'icon' => 'error',
                'title' => 'You cannot follow yourself'
            ]);
            return;
        }

        $existingFollow = FollowedUser::where('followed_user_id', $this->userId)
            ->where('user_id', Auth::id())
            ->first();

        if ($existingFollow) {
            // Unfollow
            $existingFollow->delete();
            $this->isFollowing = false;
            $this->followersCount--;
            
            session()->flash('sweet-alert', [
                'icon' => 'success',
                'title' => 'Unfollowed successfully'
            ]);
        } else {
            // Follow
            FollowedUser::create([
                'followed_user_id' => $this->userId,
                'user_id' => Auth::id(),
            ]);
            $this->isFollowing = true;
            $this->followersCount++;
            
            session()->flash('sweet-alert', [
                'icon' => 'success',
                'title' => 'Followed successfully'
            ]);
        }

        // Dispatch event ke parent untuk refresh jika perlu
        $this->dispatch('user-followed', userId: $this->userId);
    }

    public function render()
    {
        return view('livewire.pages.user.post.follow-button');
    }
}