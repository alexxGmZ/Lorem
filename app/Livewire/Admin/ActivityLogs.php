<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Activitylog\Models\Activity;

class ActivityLogs extends Component
{
    use WithPagination;

    public int $paginationCount = 20;

    public function render()
    {
        $activityLogs = Activity::with('causer', 'subject')
            ->latest()
            ->paginate($this->paginationCount);

        return view('livewire.admin.activity-logs', ['activityLogs' => $activityLogs])
            ->title(__('Activity Logs'))
            ->layout('layouts.admin');
    }

    public function loadLogDetails(int $logId)
    {
        $this->dispatch('open-log-modal');
    }
}
