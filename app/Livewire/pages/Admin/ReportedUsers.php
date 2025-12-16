<?php
namespace App\Livewire\Pages\Admin;

use Livewire\Component;
use App\Models\PostReport;

class ReportedUsers extends Component
{
    public $reportedUsers = [];

    public function mount()
    {
        $this->fetchReportedUsers();
    }

    public function fetchReportedUsers()
    {
        try {
            $this->reportedUsers = PostReport::with([
                'reporter',
            ])->latest()->get();
        } catch (\Throwable $e) {
            $this->reportedUsers = [];
        }
    }

    public function viewReport($id)
    {
        // Logic to view a specific report
    }

    public function confirmDeletePost($id)
    {
        try {
            $report = PostReport::findOrFail($id);
            $report->delete();

             $this->fetchReportedUsers();

             session()->flash('sweet-alert', [
                'icon' => 'success',
                'title' => 'Reported Post deleted successfully'
            ]);

            $this->dispatch('reportedUserDeleted', $id);

        } catch (\Throwable $e) {
            session()->flash('sweet-alert', [
                'icon' => 'error',
                'title' => 'Failed to delete Reported Post'
            ]);

            $this->dispatch('reportedUserDeleteFailed', $id);
        }
    }

    public function render()
    {
        return view('livewire.pages.admin.reported-users')
            ->name('admin.reported-users');
    }
}
