@extends('layouts.app')

@section('content')

<!-- Edit Page -->

<h2 class="mb-3"> Edit Vegetable</h2>

<form action="{{ route('vegetables.update', $vegetable->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="{{ $vegetable->name }}">
    </div>

    <div class="mb-3">
        <label>Price</label>
        <input type="text" name="price" class="form-control" value="{{ $vegetable->price }}">
    </div>

    <div class="mb-3">
        <label>Quantity</label>
        <input type="number" name="quantity" class="form-control" value="{{ $vegetable->quantity }}">
    </div>

    <!-- CURRENT IMAGE -->
    <div class="mb-3">
        <label>Current Image</label><br>

        @if($vegetable->image)
            <img src="{{ asset('images/' . $vegetable->image) }}"
                 width="100"
                 style="border-radius:10px; margin-bottom:10px;">
        @else
            <p>No image</p>
        @endif
    </div>

    <!-- NEW IMAGE UPLOAD -->
    <div class="mb-3">
        <label>Change Image</label>
        <input type="file" name="image" class="form-control">
    </div>

    <button class="btn btn-primary">Update</button>
</form>

@endsection