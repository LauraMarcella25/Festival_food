<?php

namespace App\Http\Controllers;

use App\Models\FoodOrder;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    /**
     * Menampilkan invoice tiket (HTML)
     */
    public function ticketInvoice(Order $order)
    {
        $order->load('user', 'festival', 'orderDetails.ticket');
        return view('invoices.ticket', compact('order'));
    }

    /**
     * Download invoice tiket (PDF)
     */
    public function downloadTicketInvoice(Order $order)
    {
        $order->load('user', 'festival', 'orderDetails.ticket');
        $pdf = Pdf::loadView('invoices.ticket-pdf', compact('order'));
        return $pdf->download('invoice-tiket-' . $order->order_id . '.pdf');
    }

    /**
     * Menampilkan invoice makanan (HTML)
     */
    public function foodInvoice(FoodOrder $foodOrder)
    {
        $foodOrder->load('user', 'festival', 'foodOrderDetails.menu');
        return view('invoices.food', compact('foodOrder'));
    }

    /**
     * Download invoice makanan (PDF)
     */
    public function downloadFoodInvoice(FoodOrder $foodOrder)
    {
        $foodOrder->load('user', 'festival', 'foodOrderDetails.menu');
        $pdf = Pdf::loadView('invoices.food-pdf', compact('foodOrder'));
        return $pdf->download('invoice-makanan-' . $foodOrder->food_order_id . '.pdf');
    }
}
