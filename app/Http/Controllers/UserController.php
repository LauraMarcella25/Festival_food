<?php

namespace App\Http\Controllers;

use App\Models\Festival;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Menampilkan daftar festival (home)
     */
    public function index()
    {
        $festivals = Festival::orderBy('created_at', 'desc')->get();
        return view('festivals.index', compact('festivals'));
    }

    /**
     * Menampilkan detail festival
     */
    public function showFestival(Festival $festival)
    {
        $festival->load('tickets', 'tenants.menus');
        return view('festivals.show', compact('festival'));
    }

    /**
     * Proses checkout tiket gratis
     */
    public function claimFreeTicket(Festival $festival)
    {
        if (!$festival->is_free) {
            return back()->with('error', 'Festival ini tidak gratis!');
        }

        $user = Auth::guard('web')->user();

        // Cek apakah user sudah pernah mengambil tiket gratis untuk festival ini
        $existingOrder = Order::where('user_id', $user->user_id)
            ->where('festival_id', $festival->festival_id)
            ->first();

        if ($existingOrder) {
            return back()->with('error', 'Anda sudah mengambil tiket gratis untuk festival ini!');
        }

        // Buat order untuk tiket gratis
        $order = Order::create([
            'user_id' => $user->user_id,
            'festival_id' => $festival->festival_id,
            'total_price' => 0,
            'status' => 'completed',
            'created_at' => now(),
        ]);

        // Buat order detail untuk tiket gratis (tanpa ticket_id)
        OrderDetail::create([
            'order_id' => $order->order_id,
            'ticket_id' => null,
            'quantity' => 1,
        ]);

        return redirect()->route('invoices.ticket', $order->order_id)
            ->with('success', 'Tiket gratis berhasil diambil!');
    }

    /**
     * Menampilkan form checkout tiket berbayar
     */
    public function showCheckout(Festival $festival)
    {
        if ($festival->is_free) {
            return redirect()->route('festivals.show', $festival->festival_id);
        }

        $ticket = $festival->tickets()->first();
        if (!$ticket) {
            return back()->with('error', 'Tiket tidak tersedia!');
        }

        return view('festivals.checkout', compact('festival', 'ticket'));
    }

    /**
     * Proses checkout tiket berbayar
     */
    public function checkout(Request $request, Festival $festival)
    {
        if ($festival->is_free) {
            return redirect()->route('festivals.show', $festival->festival_id);
        }

        $validator = Validator::make($request->all(), [
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $ticket = $festival->tickets()->first();
        if (!$ticket) {
            return back()->with('error', 'Tiket tidak tersedia!');
        }

        if ($request->quantity > $ticket->quota) {
            return back()->with('error', 'Jumlah tiket melebihi kuota yang tersedia!');
        }

        $user = Auth::guard('web')->user();
        $totalPrice = $ticket->price * $request->quantity;

        DB::beginTransaction();
        try {
            // Buat order
            $order = Order::create([
                'user_id' => $user->user_id,
                'festival_id' => $festival->festival_id,
                'total_price' => $totalPrice,
                'status' => 'completed',
                'created_at' => now(),
            ]);

            // Buat order detail
            OrderDetail::create([
                'order_id' => $order->order_id,
                'ticket_id' => $ticket->ticket_id,
                'quantity' => $request->quantity,
            ]);

            // Kurangi quota
            $ticket->decrement('quota', $request->quantity);

            DB::commit();

            return redirect()->route('invoices.ticket', $order->order_id)
                ->with('success', 'Pembelian tiket berhasil!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat memproses pembelian!');
        }
    }

    /**
     * Menampilkan tiket saya (semua tiket yang sudah dibeli)
     */
    public function myTickets()
    {
        $user = Auth::guard('web')->user();
        $orders = Order::where('user_id', $user->user_id)
            ->with('festival', 'orderDetails.ticket')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('tickets.my-tickets', compact('orders'));
    }

    /**
     * Menampilkan order history user
     */
    public function orderHistory()
    {
        $user = Auth::guard('web')->user();
        $orders = Order::where('user_id', $user->user_id)
            ->with('festival', 'orderDetails.ticket')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('orders.history', compact('orders'));
    }
}
