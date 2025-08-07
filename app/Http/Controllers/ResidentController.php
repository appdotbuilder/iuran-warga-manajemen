<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreResidentRequest;
use App\Http\Requests\UpdateResidentRequest;
use App\Models\Resident;
use App\Models\ResidentType;
use App\Models\User;
use Inertia\Inertia;

class ResidentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $residents = Resident::with(['residentType', 'user'])
            ->latest()
            ->paginate(10);
        
        return Inertia::render('residents/index', [
            'residents' => $residents
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $residentTypes = ResidentType::active()->get();
        $users = User::where('role', 'resident')
            ->whereDoesntHave('resident')
            ->get();
        
        return Inertia::render('residents/create', [
            'residentTypes' => $residentTypes,
            'users' => $users
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreResidentRequest $request)
    {
        $resident = Resident::create($request->validated());

        return redirect()->route('residents.show', $resident)
            ->with('success', 'Data warga berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Resident $resident)
    {
        $resident->load(['residentType', 'user', 'payments.paymentCategory']);
        
        return Inertia::render('residents/show', [
            'resident' => $resident
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Resident $resident)
    {
        $residentTypes = ResidentType::active()->get();
        $users = User::where('role', 'resident')
            ->where(function ($query) use ($resident) {
                $query->whereDoesntHave('resident')
                    ->orWhere('id', $resident->user_id);
            })
            ->get();
        
        return Inertia::render('residents/edit', [
            'resident' => $resident,
            'residentTypes' => $residentTypes,
            'users' => $users
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateResidentRequest $request, Resident $resident)
    {
        $resident->update($request->validated());

        return redirect()->route('residents.show', $resident)
            ->with('success', 'Data warga berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Resident $resident)
    {
        $resident->delete();

        return redirect()->route('residents.index')
            ->with('success', 'Data warga berhasil dihapus.');
    }
}