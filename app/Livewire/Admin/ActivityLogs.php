<?php

namespace App\Livewire\Admin;

use Livewire\Component;

class ActivityLogs extends Component
{
    public function render()
    {
        return view('livewire.admin.activity-logs')
            ->title(__('Activity Logs'))
            ->layout('layouts.admin');
    }
}
