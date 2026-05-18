<!DOCTYPE html>
<html>
<body>

<h1>Edit Vegetable</h1>

<form action="{{ route('vegetables.update', $vegetable->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $vegetable->name }}"><br><br>
    <input type="text" name="price" value="{{ $vegetable->price }}"><br><br>
    <input type="text" name="quantity" value="{{ $vegetable->quantity }}"><br><br>

    <button type="submit">Update</button>
</form>

</body>
</html>