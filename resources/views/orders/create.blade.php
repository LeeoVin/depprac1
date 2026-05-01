<!DOCTYPE html>
<html>
<head>
    <title>Create Order</title>

    <style>
        body { font-family: Arial; background:#f4f6f9; padding:20px; }
        .container { background:white; padding:20px; border-radius:10px; max-width:600px; margin:auto; }

        select, input {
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

    <h1>🧾 Create Order</h1>

    <form method="POST" action="{{ route('orders.store') }}">
        @csrf

        <label>Select Rice</label>
        <select name="rice_id">
            @foreach($rices as $rice)
                <option value="{{ $rice->id }}">
                    {{ $rice->name }} (₱{{ $rice->price }}/kg)
                </option>
            @endforeach
        </select>

        <label>Quantity (kg)</label>
        <input type="number" step="0.1" name="quantity" required>

        <button type="submit">Create Order</button>
    </form>

</div>

</body>
</html>