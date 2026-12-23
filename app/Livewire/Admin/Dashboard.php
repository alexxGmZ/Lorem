<?php

namespace App\Livewire\Admin;

use Carbon\CarbonInterface;
use App\Models\Post;
use App\Models\User;
use Livewire\Component;
use Spatie\Activitylog\Models\Activity;

class Dashboard extends Component
{
    public int $postCount = 0;
    public int $clientCount = 0;
    public int $staffCount = 0;

    public int $loginAttemptsDays = 7;

    // Day range for the dashboard post metrics chart.
    public int $postMetricsDays = 14;

    public function mount()
    {
        $this->postCount = Post::count();
        $this->clientCount = User::where('role_id', 3)->count();
        $this->staffCount = User::where('role_id', 2)->count();
    }

    public function render()
    {
        return view('livewire.admin.dashboard', [
            'loginAttemptsChart' => $this->loginAttemptsChart(),
            'postMetricsChart'   => $this->postMetricsChart(),
        ])
            ->title(__('Dashboard'))
            ->layout('layouts.admin');
    }

    /**
     * Push fresh chart data to the browser when the day range changes.
     *
     * @return void
     */
    public function updatedLoginAttemptsDays(): void
    {
        $this->dispatch('login-attempts-chart-updated', chart: $this->loginAttemptsChart());
    }

    /**
     * Push fresh post metrics chart data to the browser when the day range changes.
     */
    public function updatedPostMetricsDays(): void
    {
        $this->dispatch('post-metrics-chart-updated', chart: $this->postMetricsChart());
    }

    /**
     * Build the daily posts and unique posters chart data for the selected range.
     *
     * @return array{labels: array<int, string>, datasets: array<int, array<string, mixed>>}
     */
    public function postMetricsChart(): array
    {
        $start = now()->subDays($this->postMetricsDays - 1)->startOfDay();

        $counts = Post::query()
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as posts, COUNT(DISTINCT poster_id) as posters')
            ->groupByRaw('DATE(created_at)')
            ->get()
            ->keyBy(fn ($row) => (string) $row->day);

        $labels = [];
        $posts = [];
        $posters = [];

        foreach (range($this->postMetricsDays - 1, 0) as $daysAgo) {
            $date = now()->subDays($daysAgo);
            $row  = $counts->get($date->toDateString());

            $labels[]  = $date->format('M j');
            $posts[]   = (int) ($row->posts ?? 0);
            $posters[] = (int) ($row->posters ?? 0);
        }

        return [
            'labels'   => $labels,
            'datasets' => [
                [
                    'label'           => 'Posts',
                    'data'            => $posts,
                    'borderColor'     => '#0d6efd',
                    'backgroundColor' => '#0d6efd',
                    'tension'         => 0,
                    'borderWidth'     => 2,
                    'pointRadius'     => 3,
                ],
                [
                    'label'           => 'Posters',
                    'data'            => $posters,
                    'borderColor'     => '#198754',
                    'backgroundColor' => '#198754',
                    'tension'         => 0,
                    'borderWidth'     => 2,
                    'pointRadius'     => 3,
                ],
            ],
        ];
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
            ->groupBy(fn(Activity $activity) => $activity->created_at->toDateString())
            ->map(fn($day) => [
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
}
