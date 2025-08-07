<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentRequest;
use App\Http\Requests\UpdatePaymentRequest;
use App\Models\Payment;
use App\Models\PaymentCategory;
use App\Models\Resident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Payment::with(['resident', 'paymentCategory', 'createdBy']);
        
        // Filter by period if provided
        if ($request->filled('period')) {
            $query->where('period', $request->period);
        } else {
            $query->where('period', now()->format('Y-m'));
        }
        
        // Filter by resident if provided
        if ($request->filled('resident_id')) {
            $query->where('resident_id', $request->resident_id);
        }
        
        // Filter by payment category if provided
        if ($request->filled('payment_category_id')) {
            $query->where('payment_category_id', $request->payment_category_id);
        }
        
        $payments = $query->latest()->paginate(10)->withQueryString();
        
        $residents = Resident::active()->orderBy('name')->get();
        $paymentCategories = PaymentCategory::active()->orderBy('name')->get();
        
        return Inertia::render('payments/index', [
            'payments' => $payments,
            'residents' => $residents,
            'paymentCategories' => $paymentCategories,
            'filters' => $request->only(['period', 'resident_id', 'payment_category_id'])
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $residents = Resident::active()->orderBy('name')->get();
        $paymentCategories = PaymentCategory::active()->orderBy('name')->get();
        
        return Inertia::render('payments/create', [
            'residents' => $residents,
            'paymentCategories' => $paymentCategories
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePaymentRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = Auth::id();
        
        $payment = Payment::create($data);

        return redirect()->route('payments.show', $payment)
            ->with('success', 'Pembayaran iuran berhasil dicatat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Payment $payment)
    {
        $payment->load(['resident', 'paymentCategory', 'createdBy']);
        
        return Inertia::render('payments/show', [
            'payment' => $payment
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Payment $payment)
    {
        $residents = Resident::active()->orderBy('name')->get();
        $paymentCategories = PaymentCategory::active()->orderBy('name')->get();
        
        return Inertia::render('payments/edit', [
            'payment' => $payment,
            'residents' => $residents,
            'paymentCategories' => $paymentCategories
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePaymentRequest $request, Payment $payment)
    {
        $payment->update($request->validated());

        return redirect()->route('payments.show', $payment)
            ->with('success', 'Data pembayaran berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('payments.index')
            ->with('success', 'Data pembayaran berhasil dihapus.');
    }
}