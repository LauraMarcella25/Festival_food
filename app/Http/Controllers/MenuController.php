<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MenuController extends Controller
{
    /**
     * Display a listing of menus for a tenant
     */
    public function index(Tenant $tenant)
    {
        $menus = $tenant->menus;
        return view('admin.menus.index', compact('tenant', 'menus'));
    }

    /**
     * Show the form for creating a new menu
     */
    public function create(Tenant $tenant)
    {
        return view('admin.menus.create', compact('tenant'));
    }

    /**
     * Store a newly created menu
     */
    public function store(Request $request, Tenant $tenant)
    {
        $validator = Validator::make($request->all(), [
            'menu_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'is_available' => 'boolean',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        Menu::create([
            'tenant_id' => $tenant->tenant_id,
            'menu_name' => $request->menu_name,
            'price' => $request->price,
            'is_available' => $request->has('is_available'),
        ]);

        return redirect()->route('admin.tenants.menus.index', $tenant->tenant_id)
            ->with('success', 'Menu berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified menu
     */
    public function edit(Tenant $tenant, Menu $menu)
    {
        return view('admin.menus.edit', compact('tenant', 'menu'));
    }

    /**
     * Update the specified menu
     */
    public function update(Request $request, Tenant $tenant, Menu $menu)
    {
        $validator = Validator::make($request->all(), [
            'menu_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'is_available' => 'boolean',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $menu->update([
            'menu_name' => $request->menu_name,
            'price' => $request->price,
            'is_available' => $request->has('is_available'),
        ]);

        return redirect()->route('admin.tenants.menus.index', $tenant->tenant_id)
            ->with('success', 'Menu berhasil diperbarui!');
    }

    /**
     * Remove the specified menu
     */
    public function destroy(Tenant $tenant, Menu $menu)
    {
        $menu->delete();
        return redirect()->route('admin.tenants.menus.index', $tenant->tenant_id)
            ->with('success', 'Menu berhasil dihapus!');
    }
}
