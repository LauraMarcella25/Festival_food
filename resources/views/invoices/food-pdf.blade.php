<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice Makanan #{{ $foodOrder->food_order_id }}</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h1 { color: #dc2626; margin: 0; }
        .info { display: flex; justify-content: space-between; margin-bottom: 30px; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .table th { background-color: #dc2626; color: white; padding: 10px; text-align: left; }
        .table td { padding: 10px; border-bottom: 1px solid #ddd; }
        .total { text-align: right; font-weight: bold; color: #dc2626; }
        .footer { text-align: center; margin-top: 30px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h1>INVOICE MAKANAN</h1>
        <p>Carnival Makanan</p>
    </div>

    <div class="info">
        <div>
            <h3>Informasi Pelanggan</h3>
            <p>{{ $foodOrder->user->name }}</p>
            <p>{{ $foodOrder->user->email }}</p>
        </div>
        <div>
            <h3>Informasi Invoice</h3>
            <p>No. Order: #{{ $foodOrder->food_order_id }}</p>
            <p>Tanggal: {{ $foodOrder->created_at ? (\Carbon\Carbon::parse($foodOrder->created_at)->format('d M Y H:i')) : 'N/A' }}</p>
        </div>
    </div>

    <div>
        <h3>Detail Festival</h3>
        <p><strong>{{ $foodOrder->festival->title }}</strong></p>
        <p>{{ $foodOrder->festival->location }}</p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Item</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($foodOrder->foodOrderDetails as $detail)
                <tr>
                    <td>{{ $detail->menu->menu_name }}</td>
                    <td>{{ $detail->quantity }}</td>
                    <td>Rp {{ number_format($detail->menu->price, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($detail->menu->price * $detail->quantity, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="total">Total:</td>
                <td class="total">Rp {{ number_format($foodOrder->total_price, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Terima kasih telah menggunakan layanan kami!</p>
    </div>
</body>
</html>

