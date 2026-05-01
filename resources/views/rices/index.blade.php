
<!DOCTYPE html>

<html>

<head>
    <title>Rice Management</title>

    <style>
        
        body {
            font-family: Arial;
            background: #f4f6f9;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        h1 {
            text-align: center;
        }

        .btn {
            padding: 8px 12px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #f0f0f0;
        }

        .edit {
            background: #2196F3;
            color: white;
            padding: 5px 8px;
            border-radius: 5px;
            text-decoration: none;
        }

        .delete {
            background: #f44336;
            color: white;
            padding: 5px 8px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
        }

        form {
            display: inline;
        }
    </style>
</head>
<body>
 @extends('layouts.app')

        @section('content')
<div class="container">
       

    <h1>🍚 Rice Management System</h1>

    <a href="{{ route('rices.create') }}" class="btn">+ Add Rice</a>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <table>
        <tr>
            <th>Name</th>
            <th>Price/kg</th>
            <th>Stock</th>
            <th>Description</th>
            <th>Actions</th>
        </tr>

        @foreach($rices as $rice)
        <tr>
            <td>{{ $rice->name }}</td>
            <td>₱{{ $rice->price }}</td>
            <td>{{ $rice->stock }}</td>
            <td>{{ $rice->description }}</td>
            <td>
                <a href="{{ route('rices.edit', $rice->id) }}" class="edit">Edit</a>

                <form action="{{ route('rices.destroy', $rice->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="delete" onclick="return confirm('Delete this rice?')">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach

    </table>
@endsection
</div>

</body>
</html>