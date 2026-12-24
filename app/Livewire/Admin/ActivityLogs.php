<?php

namespace App\Livewire\Admin;

use App\Models\Post;
use Carbon\CarbonInterface;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Activitylog\Models\Activity;

class ActivityLogs extends Component
{
    use WithPagination;

    public int $paginationCount = 20;
    public int $loginAttemptsDays = 7;

    // Ordering of the activity logs table by the Created column.
    public string $createdSortDirection = 'desc';

    public function render()
    {
        $activityLogs = Activity::with('causer', 'subject')
            ->orderBy('created_at', $this->createdSortDirection)
            ->paginate($this->paginationCount);

        return view('livewire.admin.activity-logs', [
            'activityLogs'      => $activityLogs,
            'loginAttemptsChart' => $this->loginAttemptsChart(),
        ])
            ->title(__('Activity Logs'))
            ->layout('layouts.admin');
    }

    /**
     * Toggle the activity logs table ordering by the Created column.
     */
    public function sortByCreated(): void
    {
        $this->createdSortDirection = $this->createdSortDirection === 'asc' ? 'desc' : 'asc';

        $this->resetPage();
    }

    /**
     * Push fresh chart data to the browser when the day range changes.
     *
     * @return void
     */
    public function updatedLoginAttemptsDays(): void
    {
        $this->dispatch('activity-logs-chart-updated', chart: $this->loginAttemptsChart());
    }

    /**
     * Build the daily login attempt chart data for the last seven days.
     *
     * @return array{labels: array<int, string>, datasets: array<int, array<string, mixed>>}
     */
    public function loginAttemptsChart(): array
    {
        $start = now()->subDays($this->loginAttemptsDays - 1)->startOfDay();

        $counts = Activity::query()
            ->where('log_name', 'auth')
            ->whereIn('event', ['login', 'failed_login'])
            ->where('created_at', '>=', $start)
            ->get(['event', 'causer_id', 'created_at'])
            ->groupBy(fn (Activity $activity) => $activity->created_at->toDateString())
            ->map(fn ($day) => [
                'successful' => $day->where('event', 'login')->count(),
                'failed'     => $day->where('event', 'failed_login')->count(),
                'unique'     => $day->where('event', 'login')->pluck('causer_id')->filter()->unique()->count(),
            ]);

        $labels = [];
        $successful = [];
        $failed = [];
        $unique = [];

        foreach (range($this->loginAttemptsDays - 1, 0) as $daysAgo) {
            /** @var CarbonInterface $date */
            $date = now()->subDays($daysAgo);

            $labels[] = $date->format('M j');
            $successful[] = $counts->get($date->toDateString())['successful'] ?? 0;
            $failed[] = $counts->get($date->toDateString())['failed'] ?? 0;
            $unique[] = $counts->get($date->toDateString())['unique'] ?? 0;
        }

        return [
            'labels'   => $labels,
            'datasets' => [
                [
                    'label'           => 'Successful',
                    'data'            => $successful,
                    'borderColor'     => '#198754',
                    'backgroundColor' => '#198754',
                    'tension'         => 0,
                    'borderWidth'     => 2,
                    'pointRadius'     => 3,
                ],
                [
                    'label'           => 'Failed',
                    'data'            => $failed,
                    'borderColor'     => '#dc3545',
                    'backgroundColor' => '#dc3545',
                    'tension'         => 0,
                    'borderWidth'     => 2,
                    'pointRadius'     => 3,
                ],
                [
                    'label'           => 'Unique Users',
                    'data'            => $unique,
                    'borderColor'     => '#0d6efd',
                    'backgroundColor' => '#0d6efd',
                    'tension'         => 0,
                    'borderWidth'     => 2,
                    'pointRadius'     => 3,
                ],
            ],
        ];
    }

    /**
     * Build a short label for the log's subject.
     *
     * Posts show a truncated caption, other subjects fall back to their name.
     *
     * @param  Activity  $log
     * @return string
     */
    public function subjectLabel(Activity $log): string
    {
        $caption = $log->subject?->caption
            ?? $log->getExtraProperty('old.caption')
            ?? $log->getExtraProperty('attributes.caption');

        if ($log->subject_type === Post::class && $caption) {
            return Str::words(strip_tags($caption), 5, '...');
        }

        return $log->subject?->name
            ?? $log->getExtraProperty('old.name')
            ?? $log->getExtraProperty('attributes.name')
            ?? '';
    }

    /**
     * Open the log details modal.
     *
     * @param  int  $logId
     * @return void
     */
    public function loadLogDetails(int $logId)
    {
        $this->dispatch('open-log-modal');
    }
}
