<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Details</title>
</head>
<body>
    <h1>Product Details</h1>

    <p><h1>ID:</h1> {{ $product->id }}</p>
    <p><h1>Name:</h1> {{ $product->name }}</p>
    <p><h1>Price:</h1> {{ $product->price }}</p>
    <p><h1>Description:</h1> {{ $product->description }}</p>

    <a href="{{ route('products.edit', $product->id) }}">Edit</a>
    <a href="{{ route('products.index') }}">Back to Products</a>
</body>
</html>
