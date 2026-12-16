<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\ClientReminder;
use App\Models\FieldReport;
use App\Models\ReportMeeting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $activeClientsCount = Client::where('status', Client::STATUS_ACTIF)->count();
        $totalReportsCount = FieldReport::count();
        $reportsToValidateCount = FieldReport::where('status', FieldReport::STATUS_A_VALIDER)->count();
        $totalMeetingsCount = ReportMeeting::count();
        $totalIncome = ReportMeeting::sum('total_income');

        $monthlyMeetings = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $count = ReportMeeting::whereYear('meeting_at', $month->year)
                ->whereMonth('meeting_at', $month->month)
                ->count();
            $monthlyMeetings[] = [
                'label' => $month->translatedFormat('M Y'),
                'count' => $count,
            ];
        }
        $maxMonthly = max(1, collect($monthlyMeetings)->max('count'));

        $reportsPerEmployee = User::where('role', User::ROLE_COMMERCIALE)
            ->orderBy('name')
            ->get()
            ->map(function (User $emp) {
                $emp->reports_count = FieldReport::where('employee_id', $emp->id)->count();
                return $emp;
            });

        $dueReminders = ClientReminder::with('client')
            ->where('is_done', false)
            ->whereDate('remind_at', '<=', now()->toDateString())
            ->orderBy('remind_at')
            ->get();

        $recentMeetings = ReportMeeting::with(['client', 'report.employee'])
            ->orderByDesc('meeting_at')
            ->take(6)
            ->get();

        return view('index', compact(
            'activeClientsCount',
            'totalReportsCount',
            'reportsToValidateCount',
            'totalMeetingsCount',
            'totalIncome',
            'monthlyMeetings',
            'maxMonthly',
            'reportsPerEmployee',
            'dueReminders',
            'recentMeetings'
        ));
    }
}
