@extends('layouts.app')

@section('content')

<!-- Home page -->
<h2 class="mb-3">🥕 </h2>

<table class="table table-bordered table-hover">
    <thead class="table-success">
        <tr>
            <th>Image</th>
            <th>Name</th>
            <th>Price ($)</th>
            <th>Quantity (Kg)</th>
            <th width="200">Action</th>
        </tr>
    </thead>

    <tbody>
        @foreach($vegetables as $veg)
        <tr>

            <!-- IMAGE COLUMN -->
            <td>
                @if($veg->image)
                <img src="{{ asset('images/' . $veg->image) }}" width="60" height="60" style="object-fit: cover; border-radius: 8px;">
                @else
                No Image
                @endif
            </td>

            <td>{{ $veg->name }}</td>
            <td>{{ $veg->price }}</td>
            <td>{{ $veg->quantity }}</td>

            <td>
                <a href="{{ route('vegetables.edit', $veg->id) }}" style="background-color: #2ecc71;" class="btn btn-sm">Edit</a>

                <form action="{{ route('vegetables.destroy', $veg->id) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Are you sure you want to delete this vegetable?');">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>

        </tr>
        @endforeach
    </tbody>
</table>

@endsection