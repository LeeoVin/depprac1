<!DOCTYPE html>
<html>
<head>
    <title>Create Payment</title>

    <style>
        body { font-family: Arial; background:#f4f6f9; padding:20px; }
        .container { background:white; padding:20px; border-radius:10px; max-width:600px; margin:auto; }

        select {
            width:100%;
            padding:10px;
            margin-bottom:15px;
        }

        button {
            width:100%;
            padding:10px;
            background:#2196F3;
            color:white;
            border:none;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>💳 Create Payment</h1>

    <form method="POST" action="{{ route('payments.store') }}">
        @csrf

        <label>Select Order</label>
        <select name="order_id">
            @foreach($orders as $order)
                <option value="{{ $order->id }}">
                    {{ $order->rice->name }} - ₱{{ $order->total }}
                </option>
            @endforeach
        </select>

        <label>Status</label>
        <select name="status">
            <option value="Paid">Paid</option>
            <option value="Unpaid">Unpaid</option>
        </select>

        <button type="submit">Save Payment</button>
    </form>

</div>

</body>
</html>