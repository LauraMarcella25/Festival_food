<?php

namespace App\Http\Controllers;

use App\Models\Festival;
use App\Models\FoodOrder;
use App\Models\FoodOrderDetail;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class FoodOrderController extends Controller
{
    /**
     * Menampilkan form pre-order makanan
     */
    public function showPreOrder(Festival $festival)
    {
        $festival->load('tenants.menus');
        return view('food.pre-order', compact('festival'));
    }

    /**
     * Proses checkout makanan
     */
    public function checkout(Request $request, Festival $festival)
    {
        $user = Auth::guard('web')->user();
        $totalPrice = 0;
        $orderDetails = [];

        // Filter hanya menu dengan quantity > 0
        $selectedMenus = collect($request->menus ?? [])->filter(function ($menuData) {
            return isset($menuData['menu_id']) && isset($menuData['quantity']) && (int)$menuData['quantity'] > 0;
        });

        if ($selectedMenus->isEmpty()) {
            return back()->with('error', 'Pilih minimal satu menu dengan quantity > 0!');
        }

        // Validasi dan hitung total
        foreach ($selectedMenus as $menuData) {
            $menu = Menu::find($menuData['menu_id']);
            if (!$menu) {
                return back()->with('error', 'Menu tidak ditemukan!');
            }

            if (!$menu->is_available) {
                return back()->with('error', "Menu {$menu->menu_name} tidak tersedia!");
            }

            $quantity = (int) $menuData['quantity'];
            if ($quantity <= 0) {
                continue;
            }

            $subtotal = $menu->price * $quantity;
            $totalPrice += $subtotal;

            $orderDetails[] = [
                'menu' => $menu,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
            ];
        }

        if ($totalPrice <= 0) {
            return back()->with('error', 'Total harga tidak valid!');
        }

        DB::beginTransaction();
        try {
            // Buat food order
            $foodOrder = FoodOrder::create([
                'user_id' => $user->user_id,
                'festival_id' => $festival->festival_id,
                'total_price' => $totalPrice,
                'status' => 'pending',
                'created_at' => now(),
            ]);

            // Buat food order details
            foreach ($orderDetails as $detail) {
                FoodOrderDetail::create([
                    'food_order_id' => $foodOrder->food_order_id,
                    'menu_id' => $detail['menu']->menu_id,
                    'quantity' => $detail['quantity'],
                ]);
            }

            DB::commit();

            return redirect()->route('invoices.food', $foodOrder->food_order_id)
                ->with('success', 'Pesanan makanan berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat memproses pesanan!');
        }
    }

    /**
     * Menampilkan history pesanan makanan
     */
    public function history()
    {
        $user = Auth::guard('web')->user();
        $foodOrders = FoodOrder::where('user_id', $user->user_id)
            ->with('festival', 'foodOrderDetails.menu')
            ->orderBy('created_at', 'desc')
            ->orderBy('food_order_id', 'desc')
            ->get();

        return view('food.history', compact('foodOrders'));
    }
}
