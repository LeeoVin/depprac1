<!DOCTYPE html>
<html>
<head>
    <title>Add Rice</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        h1 {
            text-align: center;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        a {
            display: inline-block;
            margin-bottom: 10px;
            text-decoration: none;
            color: #2196F3;
        }
    </style>
</head>
<body>

<div class="container">

    <a href="{{ route('rices.index') }}">← Back</a>

    <h1>🍚 Add Rice</h1>

    <form action="{{ route('rices.store') }}" method="POST">
        @csrf

        <label>Rice Name</label>
        <input type="text" name="name" required>

        <label>Price per kg</label>
        <input type="number" step="0.01" name="price" required>

        <label>Stock</label>
        <input type="number" name="stock" required>

        <label>Description</label>
        <textarea name="description"></textarea>

        <button type="submit">Save Rice</button>
    </form>

</div>

</body>
</html>