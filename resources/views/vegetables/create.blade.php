@extends('layouts.app')

@section('content')

<!-- Add Page -->
 
<h2 class="mb-3">➕ Add Vegetable</h2>

<form action="{{ route('vegetables.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" placeholder="Enter vegetable name">
    </div>

    <div class="mb-3">
        <label>Price</label>
        <input type="text" name="price" class="form-control" placeholder="Enter price">
    </div>

    <div class="mb-3">
        <label>Quantity</label>
        <input type="number" name="quantity" class="form-control" placeholder="Enter quantity">
    </div>

    <!-- IMAGE UPLOAD -->
    <div class="mb-3">
        <label>Image</label>
        <input type="file" name="image" class="form-control" onchange="previewImage(event)">
    </div>

    <!-- IMAGE PREVIEW -->
    <div class="mb-3">
        <img id="preview" width="120" style="display:none; border-radius:10px;">
    </div>

    <button class="btn btn-success">Save</button>
</form>

@endsection

<!-- SIMPLE JS FOR PREVIEW -->
<script>
function previewImage(event) {
    let reader = new FileReader();
    reader.onload = function () {
        let output = document.getElementById('preview');
        output.src = reader.result;
        output.style.display = 'block';
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>