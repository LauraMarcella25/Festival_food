<?php

namespace App\Http\Controllers;

use App\Models\Festival;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TenantController extends Controller
{
    /**
     * Display a listing of tenants for a festival
     */
    public function index(Festival $festival)
    {
        $tenants = $festival->tenants;
        return view('admin.tenants.index', compact('festival', 'tenants'));
    }

    /**
     * Show the form for creating a new tenant
     */
    public function create(Festival $festival)
    {
        return view('admin.tenants.create', compact('festival'));
    }

    /**
     * Store a newly created tenant
     */
    public function store(Request $request, Festival $festival)
    {
        $validator = Validator::make($request->all(), [
            'tenant_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'booth_number' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        Tenant::create([
            'festival_id' => $festival->festival_id,
            'tenant_name' => $request->tenant_name,
            'description' => $request->description,
            'booth_number' => $request->booth_number,
        ]);

        return redirect()->route('admin.festivals.tenants.index', $festival->festival_id)
            ->with('success', 'Tenant berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified tenant
     */
    public function edit(Festival $festival, Tenant $tenant)
    {
        return view('admin.tenants.edit', compact('festival', 'tenant'));
    }

    /**
     * Update the specified tenant
     */
    public function update(Request $request, Festival $festival, Tenant $tenant)
    {
        $validator = Validator::make($request->all(), [
            'tenant_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'booth_number' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $tenant->update([
            'tenant_name' => $request->tenant_name,
            'description' => $request->description,
            'booth_number' => $request->booth_number,
        ]);

        return redirect()->route('admin.festivals.tenants.index', $festival->festival_id)
            ->with('success', 'Tenant berhasil diperbarui!');
    }

    /**
     * Remove the specified tenant
     */
    public function destroy(Festival $festival, Tenant $tenant)
    {
        $tenant->delete();
        return redirect()->route('admin.festivals.tenants.index', $festival->festival_id)
            ->with('success', 'Tenant berhasil dihapus!');
    }
}
