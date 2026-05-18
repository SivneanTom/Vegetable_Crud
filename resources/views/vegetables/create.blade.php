<!DOCTYPE html>
<html>
<body>

<h1>Add Vegetable</h1>

<form action="{{ route('vegetables.store') }}" method="POST">
    @csrf

    <input type="text" name="name" placeholder="Name"><br><br>
    <input type="text" name="price" placeholder="Price"><br><br>
    <input type="text" name="quantity" placeholder="Quantity"><br><br>

    <button type="submit">Save</button>
</form>

</body>
</html>