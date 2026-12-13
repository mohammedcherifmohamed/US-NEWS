<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Delivery;
use App\Models\DeliveryHistory;
use App\Models\FieldReport;
use App\Models\Hotel;
use App\Models\HotelReminder;
use App\Models\Invoice;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $this->syncAutomaticAlerts();

        $activeHotelsCount = Hotel::where('status', Hotel::STATUS_ACTIF)->count();
        $totalDeliveriesCount = Delivery::count();
        $pendingDeliveriesCount = Delivery::whereIn('status', [
            Delivery::STATUS_EN_ATTENTE,
            Delivery::STATUS_ASSIGNEE,
            Delivery::STATUS_EN_COURS,
        ])->count();
        $reportsToValidateCount = FieldReport::where('status', FieldReport::STATUS_A_VALIDER)->count();
        $unpaidInvoicesCount = Invoice::where('status', Invoice::STATUS_NON_REGLEE)->count();
        $failedDeliveriesCount = Delivery::where('status', Delivery::STATUS_ECHEC)->count();

        // 6-month deliveries chart (always 0 for empty months)
        $monthlyDeliveries = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $count = Delivery::whereYear('planned_date', $month->year)
                ->whereMonth('planned_date', $month->month)
                ->count();
            $monthlyDeliveries[] = [
                'label' => $month->translatedFormat('M Y'),
                'count' => $count,
            ];
        }
        $maxMonthly = max(1, collect($monthlyDeliveries)->max('count'));

        // Deliveries per employee
        $deliveriesPerEmployee = User::where('role', User::ROLE_LIVREUR)
            ->orderBy('name')
            ->get()
            ->map(function (User $emp) {
                $emp->deliveries_count = Delivery::where('assigned_employee_id', $emp->id)->count();
                return $emp;
            });

        // Recent activity
        $recentActivity = DeliveryHistory::with(['user', 'delivery'])
            ->orderByDesc('created_at')
            ->take(6)
            ->get();

        // Due reminders (not done, remind_at <= today)
        $dueReminders = HotelReminder::with('hotel')
            ->where('is_done', false)
            ->whereDate('remind_at', '<=', now()->toDateString())
            ->orderBy('remind_at')
            ->get();

        // Reorder suggestions: active hotels with no purchase in the last 6 months
        $sixMonthsAgo = now()->subMonths(6)->toDateString();
        $reorderSuggestions = Hotel::where('status', Hotel::STATUS_ACTIF)
            ->withMax('purchases as last_purchase_at', 'purchased_at')
            ->get()
            ->filter(fn (Hotel $h) => $h->last_purchase_at === null || $h->last_purchase_at <= $sixMonthsAgo)
            ->take(10);

        return view('index', compact(
            'activeHotelsCount',
            'totalDeliveriesCount',
            'pendingDeliveriesCount',
            'reportsToValidateCount',
            'unpaidInvoicesCount',
            'failedDeliveriesCount',
            'monthlyDeliveries',
            'maxMonthly',
            'deliveriesPerEmployee',
            'recentActivity',
            'dueReminders',
            'reorderSuggestions'
        ));
    }

    private function syncAutomaticAlerts(): void
    {
        $recipients = User::whereIn('role', [User::ROLE_ADMIN, User::ROLE_COMMERCIALE])
            ->where('status', User::STATUS_ACTIVE)
            ->pluck('id');

        if ($recipients->isEmpty()) {
            return;
        }

        // 1. Deliveries stuck for > 3 days
        $stuckDeliveries = Delivery::whereIn('status', [
            Delivery::STATUS_EN_ATTENTE,
            Delivery::STATUS_ASSIGNEE,
            Delivery::STATUS_EN_COURS,
        ])->where('updated_at', '<=', now()->subDays(3))->get();

        foreach ($stuckDeliveries as $d) {
            $this->notifyOnce($recipients, "stuck_delivery_{$d->id}", "Livraison {$d->number} sans mise à jour depuis 3 jours.", route('deliveries.show', $d));
        }

        // 2. Unpaid invoices older than 30 days
        $overdueInvoices = Invoice::where('status', Invoice::STATUS_NON_REGLEE)
            ->where('created_at', '<=', now()->subDays(30))
            ->get();

        foreach ($overdueInvoices as $inv) {
            $this->notifyOnce($recipients, "overdue_invoice_{$inv->id}", "Facture {$inv->code} non réglée depuis plus de 30 jours.", route('invoices.index'));
        }

        // 3. Due hotel reminders
        $dueReminders = HotelReminder::with('hotel')
            ->where('is_done', false)
            ->whereDate('remind_at', '<=', now()->toDateString())
            ->get();

        foreach ($dueReminders as $rem) {
            $this->notifyOnce($recipients, "hotel_reminder_{$rem->id}", "Relance {$rem->hotel->name} : {$rem->note}", route('hotels.show', $rem->hotel_id));
        }
    }

    private function notifyOnce($recipients, string $eventKey, string $message, string $link): void
    {
        foreach ($recipients as $userId) {
            AppNotification::firstOrCreate(
                ['user_id' => $userId, 'event_key' => $eventKey],
                ['message' => $message, 'link' => $link]
            );
        }
    }
}
