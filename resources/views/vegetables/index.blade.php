<!DOCTYPE html>
<html>
<head>
    <title>Vegetables</title>
</head>
<body>

<h1>Vegetable List</h1>

<a href="{{ route('vegetables.create') }}">+ Add Vegetable</a>

<table border="1" cellpadding="10">
    <tr>
        <th>Name</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Action</th>
    </tr>

    @foreach($vegetables as $veg)
    <tr>
        <td>{{ $veg->name }}</td>
        <td>{{ $veg->price }}</td>
        <td>{{ $veg->quantity }}</td>
        <td>
            <a href="{{ route('vegetables.edit', $veg->id) }}">Edit</a>

            <form action="{{ route('vegetables.destroy', $veg->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach

</table>

</body>
</html>