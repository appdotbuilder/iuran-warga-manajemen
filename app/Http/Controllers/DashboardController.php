<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\CashFlow;
use App\Models\CashFlowCategory;
use App\Models\Payment;
use App\Models\PaymentCategory;
use App\Models\Resident;
use App\Models\ResidentType;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        $currentPeriod = now()->format('Y-m');
        
        // Base statistics that all roles can see
        $stats = [
            'total_residents' => Resident::active()->count(),
            'total_payments_this_month' => Payment::forPeriod($currentPeriod)->count(),
            'total_income_this_month' => CashFlow::whereHas('cashFlowCategory', function ($query) {
                $query->where('type', 'income');
            })->whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)
            ->sum('amount'),
            'total_expense_this_month' => CashFlow::whereHas('cashFlowCategory', function ($query) {
                $query->where('type', 'expense');
            })->whereMonth('transaction_date', now()->month)
            ->whereYear('transaction_date', now()->year)
            ->sum('amount'),
        ];

        // Recent activities for admin and treasurer
        $recentPayments = [];
        $recentCashFlows = [];
        
        if ($user->isAdmin() || $user->isTreasurer()) {
            $recentPayments = Payment::with(['resident', 'paymentCategory'])
                ->latest()
                ->take(5)
                ->get();
                
            $recentCashFlows = CashFlow::with(['cashFlowCategory'])
                ->latest()
                ->take(5)
                ->get();
        }

        // Personal data for residents
        $personalData = null;
        if ($user->isResident() && $user->resident) {
            $resident = $user->resident->load('residentType');
            $personalData = [
                'resident' => $resident,
                'recent_payments' => $resident->payments()
                    ->with('paymentCategory')
                    ->latest()
                    ->take(10)
                    ->get(),
                'unpaid_categories' => PaymentCategory::active()
                    ->whereNotExists(function ($query) use ($resident, $currentPeriod) {
                        $query->select('id')
                            ->from('payments')
                            ->whereColumn('payment_category_id', 'payment_categories.id')
                            ->where('resident_id', $resident->id)
                            ->where('period', $currentPeriod);
                    })
                    ->get(),
            ];
        }

        return Inertia::render('dashboard', [
            'stats' => $stats,
            'recentPayments' => $recentPayments,
            'recentCashFlows' => $recentCashFlows,
            'personalData' => $personalData,
            'userRole' => $user->role,
        ]);
    }
}