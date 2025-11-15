<?php

namespace App\Livewire\Owner;

use App\Models\Event;
use App\Models\Invoice;
use App\Models\Payment;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Exports\RevenueExport;
use Maatwebsite\Excel\Facades\Excel;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\Storage;

class DashboardOverview extends Component
{
    public $totalEvents;
    public $upcomingEvents;
    public $totalRevenue;
    public $pendingInvoicesCount;
    public $recentEvents;
    public $recentInvoices;

    // For Chart
    public $revenueChartLabels = [];
    public $revenueChartData = [];

    // For Activity Log
    public $activityLog = [];

    // For Quick Stats with Percentage Change
    public $previousMonthRevenue;
    public $revenueChangePercentage;

    // For Event Status Breakdown
    public $eventStatusBreakdown = [];

    // For Top Revenue Events
    public $topRevenueEvents = [];

    // For Invoice Status Breakdown
    public $invoiceStatusBreakdown = [];

    // For Overdue Invoices Alert
    public $overdueInvoicesCount = 0;

    // For Revenue Trend Comparison (YTD)
    public $ytdRevenue = 0;

    // For Dashboard Filters
    public $filterPeriod = 'month'; // Default filter period
    public $startDate;
    public $endDate;

    public function mount()
    {
        $this->applyFilters();
    }

    public function applyFilters()
    {
        $ownerId = Auth::id();

        // Define date range based on filterPeriod
        $startDate = null;
        $endDate = now();

        switch ($this->filterPeriod) {
            case 'month':
                $startDate = now()->startOfMonth();
                break;
            case 'quarter':
                $startDate = now()->startOfQuarter();
                break;
            case 'year':
                $startDate = now()->startOfYear();
                break;
            case 'custom':
                if ($this->startDate && $this->endDate) {
                    $startDate = \Carbon\Carbon::parse($this->startDate);
                    $endDate = \Carbon\Carbon::parse($this->endDate);
                } else {
                    $startDate = now()->startOfMonth();
                }
                break;
        }

        // --- Basic Stats ---
        $this->totalEvents = Event::where('user_id', $ownerId)
            ->when($startDate, fn($query) => $query->where('created_at', '>=', $startDate))
            ->when($endDate, fn($query) => $query->where('created_at', '<=', $endDate))
            ->count();

        $this->upcomingEvents = Event::where('user_id', $ownerId)
            ->where('start_time', '>=', now())
            ->when($startDate, fn($query) => $query->where('created_at', '>=', $startDate))
            ->when($endDate, fn($query) => $query->where('created_at', '<=', $endDate))
            ->count();

        // Current Period Revenue (based on filterPeriod)
        $currentPeriodRevenue = Payment::whereHas('invoice.event', function ($query) use ($ownerId) {
            $query->where('user_id', $ownerId);
        })
            ->when($startDate, fn($query) => $query->where('payment_date', '>=', $startDate))
            ->when($endDate, fn($query) => $query->where('payment_date', '<=', $endDate))
            ->sum('amount');
        $this->totalRevenue = $currentPeriodRevenue;

        // Previous Period Revenue (for percentage change)
        $previousStartDate = null;
        $previousEndDate = null;

        switch ($this->filterPeriod) {
            case 'month':
                $previousStartDate = now()->subMonth()->startOfMonth();
                $previousEndDate = now()->subMonth()->endOfMonth();
                break;
            case 'quarter':
                $previousStartDate = now()->subQuarter()->startOfQuarter();
                $previousEndDate = now()->subQuarter()->endOfQuarter();
                break;
            case 'year':
                $previousStartDate = now()->subYear()->startOfYear();
                $previousEndDate = now()->subYear()->endOfYear();
                break;
            case 'custom':
                // For custom, we'd need to calculate previous range based on selected custom range
                // For simplicity, we'll just use previous month if custom is selected
                if ($this->startDate && $this->endDate) {
                    $start = \Carbon\Carbon::parse($this->startDate);
                    $end = \Carbon\Carbon::parse($this->endDate);
                    $diff = $end->diffInDays($start);
                    $previousStartDate = $start->copy()->subDays($diff + 1);
                    $previousEndDate = $end->copy()->subDays($diff + 1);
                } else {
                    $previousStartDate = now()->subMonth()->startOfMonth();
                    $previousEndDate = now()->subMonth()->endOfMonth();
                }
                break;
        }

        $this->previousMonthRevenue = Payment::whereHas('invoice.event', function ($query) use ($ownerId) {
            $query->where('user_id', $ownerId);
        })
            ->when($previousStartDate, fn($query) => $query->where('payment_date', '>=', $previousStartDate))
            ->when($previousEndDate, fn($query) => $query->where('payment_date', '<=', $previousEndDate))
            ->sum('amount');

        // Revenue Change Percentage
        if ($this->previousMonthRevenue > 0) {
            $this->revenueChangePercentage = (($this->totalRevenue - $this->previousMonthRevenue) / $this->previousMonthRevenue) * 100;
        } else if ($this->totalRevenue > 0) {
            $this->revenueChangePercentage = 100; // If previous was 0 and current is > 0, it's 100% increase
        } else {
            $this->revenueChangePercentage = 0; // No change
        }

        $this->pendingInvoicesCount = Invoice::whereHas('event', function ($query) use ($ownerId) {
            $query->where('user_id', $ownerId);
        })
            ->where('status', 'pending')
            ->when($startDate, fn($query) => $query->where('created_at', '>=', $startDate))
            ->when($endDate, fn($query) => $query->where('created_at', '<=', $endDate))
            ->count();

        // --- Event Status Breakdown ---
        $this->eventStatusBreakdown = Event::where('user_id', $ownerId)
            ->when($startDate, fn($query) => $query->where('created_at', '>=', $startDate))
            ->when($endDate, fn($query) => $query->where('created_at', '<=', $endDate))
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        // --- Top Revenue Events ---
        $this->topRevenueEvents = Event::where('user_id', $ownerId)
            ->when($startDate, fn($query) => $query->where('created_at', '>=', $startDate))
            ->when($endDate, fn($query) => $query->where('created_at', '<=', $endDate))
            ->withSum(['invoices' => function ($query) {
                $query->where('status', 'paid');
            }], 'total_amount')
            ->orderByDesc('invoices_sum_total_amount')
            ->limit(5)
            ->get() ?? collect(); // Ensure it's always a collection

        // --- Invoice Status Breakdown ---
        $this->invoiceStatusBreakdown = Invoice::whereHas('event', function ($query) use ($ownerId) {
            $query->where('user_id', $ownerId);
        })
            ->when($startDate, fn($query) => $query->where('created_at', '>=', $startDate))
            ->when($endDate, fn($query) => $query->where('created_at', '<=', $endDate))
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        // --- Overdue Invoices Count ---
        $this->overdueInvoicesCount = Invoice::whereHas('event', function ($query) use ($ownerId) {
            $query->where('user_id', $ownerId);
        })
            ->where('status', 'pending')
            ->where('due_date', '<', now())
            ->when($startDate, fn($query) => $query->where('created_at', '>=', $startDate))
            ->when($endDate, fn($query) => $query->where('created_at', '<=', $endDate))
            ->count();

        // --- Year-to-Date Revenue ---
        $this->ytdRevenue = Payment::whereHas('invoice.event', function ($query) use ($ownerId) {
            $query->where('user_id', $ownerId);
        })
            ->whereYear('payment_date', now()->year)
            ->where('payment_date', '<=', now()) // Ensure only up to current date
            ->sum('amount');

        // --- Revenue Chart Data (Last 6 Months) ---
        $months = collect([]);
        $revenues = collect([]);
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months->push($date->format('M Y'));

            $monthlyRevenue = Payment::whereHas('invoice.event', function ($query) use ($ownerId) {
                $query->where('user_id', $ownerId);
            })
                ->whereMonth('payment_date', $date->month)
                ->whereYear('payment_date', $date->year)
                ->sum('amount');
            $revenues->push($monthlyRevenue);
        }
        $this->revenueChartLabels = $months->toArray();
        $this->revenueChartData = $revenues->toArray();

        // --- Recent Activities (Logbook) ---
        $recentEvents = Event::where('user_id', $ownerId)
            ->when($startDate, fn($query) => $query->where('created_at', '>=', $startDate))
            ->when($endDate, fn($query) => $query->where('created_at', '<=', $endDate))
            ->latest()
            ->limit(5)
            ->get()
            ->map(function ($event) {
                return [
                    'type' => 'event',
                    'message' => 'Event "' . $event->name . '" created.',
                    'date' => $event->created_at,
                ];
            });

        $recentInvoices = Invoice::whereHas('event', function ($query) use ($ownerId) {
            $query->where('user_id', $ownerId);
        })
            ->when($startDate, fn($query) => $query->where('created_at', '>=', $startDate))
            ->when($endDate, fn($query) => $query->where('created_at', '<=', $endDate))
            ->latest()
            ->limit(5)
            ->get()
            ->map(function ($invoice) {
                return [
                    'type' => 'invoice',
                    'message' => 'Invoice #' . $invoice->invoice_number . ' for event "' . ($invoice->event->name ?? 'N/A') . '" was ' . $invoice->status . '.',
                    'date' => $invoice->created_at,
                ];
            });

        $this->activityLog = $recentEvents->merge($recentInvoices)
            ->sortByDesc('date')
            ->take(10)
            ->values()
            ->toArray();
    }

    public function updatedFilterPeriod()
    {
        $this->applyFilters();
    }

    public function exportRevenueReport($format)
    {
        $ownerId = Auth::id();

        $startDate = null;
        $endDate = now();

        switch ($this->filterPeriod) {
            case 'month':
                $startDate = now()->startOfMonth();
                break;
            case 'quarter':
                $startDate = now()->startOfQuarter();
                break;
            case 'year':
                $startDate = now()->startOfYear();
                break;
            case 'custom':
                if ($this->startDate && $this->endDate) {
                    $startDate = \Carbon\Carbon::parse($this->startDate);
                    $endDate = \Carbon\Carbon::parse($this->endDate);
                } else {
                    $startDate = now()->startOfMonth();
                }
                break;
        }

        $payments = Payment::whereHas('invoice.event', function ($query) use ($ownerId) {
            $query->where('user_id', $ownerId);
        })
            ->when($startDate, fn($query) => $query->where('payment_date', '>=', $startDate))
            ->when($endDate, fn($query) => $query->where('payment_date', '<=', $endDate))
            ->with('invoice.event')
            ->get();

        $data = $payments->map(function ($payment) {
            return [
                'event' => $payment->invoice->event->name,
                'date' => $payment->payment_date->format('Y-m-d'),
                'revenue' => $payment->amount,
            ];
        });

        $fileName = 'revenue-report-' . time();

        if ($format === 'excel') {
            $fileName .= '.xlsx';
            Excel::store(new RevenueExport($data), $fileName, 'local');
            return Storage::disk('local')->download($fileName);
        }

        if ($format === 'pdf') {
            $fileName .= '.pdf';
            $html = view('exports.revenue-pdf', ['data' => $data])->render();

            $dompdf = new Dompdf();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            Storage::disk('local')->put($fileName, $dompdf->output());
            return Storage::disk('local')->download($fileName);
        }
    }

    public function render()
    {
        return view('livewire.owner.dashboard-overview');
    }
}
