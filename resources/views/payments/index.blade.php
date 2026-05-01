<!DOCTYPE html>
<html>
<head>
    <title>Payments</title>

    <style>
        body { font-family: Arial; background:#f4f6f9; padding:20px; }
        .container { background:white; padding:20px; border-radius:10px; max-width:900px; margin:auto; }

        table { width:100%; border-collapse: collapse; margin-top:15px; }
        th, td { padding:10px; border-bottom:1px solid #ddd; text-align:center; }
        th { background:#eee; }

        .btn { padding:8px 12px; background:#4CAF50; color:white; text-decoration:none; border-radius:5px; }
    </style>
</head>
<body>

<div class="container">

    <h1>💳 Payments</h1>

    <a class="btn" href="{{ route('payments.create') }}">+ Add Payment</a>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <table>
        <tr>
            <th>Rice</th>
            <th>Total Amount</th>
            <th>Status</th>
        </tr>

        @foreach($payments as $payment)
        <tr>
            <td>{{ $payment->order->rice->name }}</td>
            <td>₱{{ $payment->amount }}</td>
            <td>
                @if($payment->status == 'Paid')
                    <span style="color:green">Paid</span>
                @else
                    <span style="color:red">Unpaid</span>
                @endif
            </td>
        </tr>
        @endforeach
    </table>

</div>

</body>
</html>