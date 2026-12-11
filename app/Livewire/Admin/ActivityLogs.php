<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Activitylog\Models\Activity;

class ActivityLogs extends Component
{
    use WithPagination;

    public function render()
    {
        $activityLogs = Activity::latest()->paginate(20);

        return view('livewire.admin.activity-logs', ['activityLogs' => $activityLogs])
            ->title(__('Activity Logs'))
            ->layout('layouts.admin');
    }
}
