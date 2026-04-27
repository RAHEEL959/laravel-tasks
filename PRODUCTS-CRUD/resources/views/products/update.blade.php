<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
</head>
<body>
    <h1>Edit Product</h1>

    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label>Name</label><br>
            <input type="text" name="name" value="{{ $product->name }}">
            @error('name')<div>{{ $message }}</div>@enderror
        </div>
        <div>
            <label>Price</label><br>
            <input type="number" step="0.01" name="price" value="{{ $product->price }}">
            @error('price')<div>{{ $message }}</div>@enderror
        </div>
        <div>
            <label>Description</label><br>
            <textarea name="description">{{ $product->description }}</textarea>
            @error('description')<div>{{ $message }}</div>@enderror
        </div>
        <button type="submit">Update Product</button>
    </form>

    <a href="{{ route('products.index') }}">Back to Products</a>
</body>
</html>
