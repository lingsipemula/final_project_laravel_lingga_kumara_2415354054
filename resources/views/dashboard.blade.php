<!DOCTYPE html>
<html>
<head>
    <title>ERP Dashboard</title>
</head>
<body>
    <h1>ERP Starter Dashboard</h1>
    
    <h2>Daftar Produk</h2>
    <ul>
        @foreach($products as $product)
            <li>
                {{ $product['name'] }} - Stock: {{ $product['stock'] }}
            </li>
        @endforeach
    </ul>

    <hr>

    <h2>Daftar Customer</h2>
    <ul>
        @foreach($customers as $customer)
            <li>
                {{ $customer['name'] }} - city: {{ $customer['city'] }}
            </li>
        @endforeach
    </ul>

    <h2>Daftar Transaksi Terbaru</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <thead>
            <tr>
                <th>No. Invoice</th>
                <th>Nama Pelanggan</th>
                <th>Total Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $transaction)
                <tr>
                    <td>{{ $transaction['invoice'] }}</td>
                    <td>{{ $transaction['customer'] }}</td>
                    <td>Rp {{ number_format($transaction['total'], 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>