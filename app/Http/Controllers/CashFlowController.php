<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCashFlowRequest;
use App\Http\Requests\UpdateCashFlowRequest;
use App\Models\CashFlow;
use App\Models\CashFlowCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class CashFlowController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = CashFlow::with(['cashFlowCategory', 'createdBy']);
        
        // Filter by date range if provided
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('transaction_date', [$request->start_date, $request->end_date]);
        } else {
            // Default to current month
            $query->whereMonth('transaction_date', now()->month)
                  ->whereYear('transaction_date', now()->year);
        }
        
        // Filter by category if provided
        if ($request->filled('cash_flow_category_id')) {
            $query->where('cash_flow_category_id', $request->cash_flow_category_id);
        }
        
        // Filter by type if provided
        if ($request->filled('type')) {
            $query->whereHas('cashFlowCategory', function ($q) use ($request) {
                $q->where('type', $request->type);
            });
        }
        
        $cashFlows = $query->latest('transaction_date')->paginate(10)->withQueryString();
        
        $categories = CashFlowCategory::active()->orderBy('name')->get();
        
        // Calculate totals for current filter
        $totals = CashFlow::with('cashFlowCategory')
            ->when($request->filled('start_date') && $request->filled('end_date'), function ($q) use ($request) {
                $q->whereBetween('transaction_date', [$request->start_date, $request->end_date]);
            }, function ($q) {
                $q->whereMonth('transaction_date', now()->month)
                  ->whereYear('transaction_date', now()->year);
            })
            ->when($request->filled('cash_flow_category_id'), function ($q) use ($request) {
                $q->where('cash_flow_category_id', $request->cash_flow_category_id);
            })
            ->when($request->filled('type'), function ($q) use ($request) {
                $q->whereHas('cashFlowCategory', function ($subQ) use ($request) {
                    $subQ->where('type', $request->type);
                });
            })
            ->get()
            ->groupBy('cashFlowCategory.type')
            ->map(function ($flows) {
                return $flows->sum('amount');
            });
        
        return Inertia::render('cash-flows/index', [
            'cashFlows' => $cashFlows,
            'categories' => $categories,
            'filters' => $request->only(['start_date', 'end_date', 'cash_flow_category_id', 'type']),
            'totals' => [
                'income' => $totals->get('income', 0),
                'expense' => $totals->get('expense', 0),
                'net' => ($totals->get('income', 0) - $totals->get('expense', 0)),
            ]
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = CashFlowCategory::active()->orderBy('name')->get();
        
        return Inertia::render('cash-flows/create', [
            'categories' => $categories
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCashFlowRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = Auth::id();
        
        $cashFlow = CashFlow::create($data);

        return redirect()->route('cash-flows.show', $cashFlow)
            ->with('success', 'Transaksi arus kas berhasil dicatat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(CashFlow $cashFlow)
    {
        $cashFlow->load(['cashFlowCategory', 'createdBy']);
        
        return Inertia::render('cash-flows/show', [
            'cashFlow' => $cashFlow
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CashFlow $cashFlow)
    {
        $categories = CashFlowCategory::active()->orderBy('name')->get();
        
        return Inertia::render('cash-flows/edit', [
            'cashFlow' => $cashFlow,
            'categories' => $categories
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCashFlowRequest $request, CashFlow $cashFlow)
    {
        $cashFlow->update($request->validated());

        return redirect()->route('cash-flows.show', $cashFlow)
            ->with('success', 'Data arus kas berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CashFlow $cashFlow)
    {
        $cashFlow->delete();

        return redirect()->route('cash-flows.index')
            ->with('success', 'Data arus kas berhasil dihapus.');
    }
}