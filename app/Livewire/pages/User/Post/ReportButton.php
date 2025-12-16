<?php

namespace App\Livewire\Pages\User\Post;

use App\Models\Post;
use App\Models\PostReport;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class ReportButton extends Component
{
    public $postId;
    public $showModal = false;
    public $isReported = false;
    
    // Form field
    public $reason = '';
    
    // Predefined reasons
    public $predefinedReasons = [
        'Spam or misleading',
        'Harassment or hate speech',
        'Violence or dangerous content',
        'Adult content',
        'Intellectual property violation',
        'False information',
        'Other',
    ];
    
    public $selectedReason = '';

    public function mount($postId)
    {
        $this->postId = $postId;
        $this->checkReportStatus();
    }

    public function checkReportStatus()
    {
        $this->isReported = PostReport::where('post_id', $this->postId)
            ->where('reported_by', Auth::id()) // ← UBAH dari 'user_id' ke 'reported_by'
            ->exists();
    }

    public function openModal()
    {
        if ($this->isReported) {
            session()->flash('report-error', 'You have already reported this post.');
            return;
        }
        
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function selectReason($reason)
    {
        $this->selectedReason = $reason;
        
        if ($reason !== 'Other') {
            $this->reason = $reason;
        } else {
            $this->reason = '';
        }
    }

    public function submitReport()
    {
        // Check if already reported
        if ($this->isReported) {
            session()->flash('report-error', 'You have already reported this post.');
            $this->closeModal();
            return;
        }

        $this->validate([
            'reason' => 'required|string|min:10|max:500',
        ], [
            'reason.required' => 'Please provide a reason for reporting.',
            'reason.min' => 'Reason must be at least 10 characters.',
            'reason.max' => 'Reason is too long (max 500 characters).',
        ]);

        PostReport::create([
            'post_id' => $this->postId,
            'reported_by' => Auth::id(), // ← UBAH dari 'user_id' ke 'reported_by'
            'reason' => $this->reason,
            'status' => 'pending', // ← TAMBAHKAN status default (opsional, tergantung kebutuhan)
        ]);

        $this->isReported = true;
        $this->closeModal();
        
        // Dispatch event ke parent
        $this->dispatch('post-reported', postId: $this->postId);
        
         session()->flash('sweet-alert', [
                'icon' => 'success',
                'title' => 'Post reported successfully'
            ]);
    }

    public function resetForm()
    {
        $this->reason = '';
        $this->selectedReason = '';
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.pages.user.post.report-button');
    }
}