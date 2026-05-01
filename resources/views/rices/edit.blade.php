<!DOCTYPE html>
<html>
<head>
    <title>Edit Rice</title>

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

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #2196F3;
            color: white;
            border: none;
            border-radius: 5px;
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

    <h1>✏️ Edit Rice</h1>

    <form action="{{ route('rices.update', $rice->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Rice Name</label>
        <input type="text" name="name" value="{{ $rice->name }}" required>

        <label>Price per kg</label>
        <input type="number" step="0.01" name="price" value="{{ $rice->price }}" required>

        <label>Stock</label>
        <input type="number" name="stock" value="{{ $rice->stock }}" required>

        <label>Description</label>
        <textarea name="description">{{ $rice->description }}</textarea>

        <button type="submit">Update Rice</button>
    </form>

</div>

</body>
</html>