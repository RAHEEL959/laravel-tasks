<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
</head>
<body>
    <h1>Add Product</h1>

    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <div>
            <label>Name</label><br>
            <input type="text" name="name" value="{{ old('name') }}">
            @error('name')<div>{{ $message }}</div>@enderror
        </div>
        <div>
            <label>Price</label><br>
            <input type="number" step="0.01" name="price" value="{{ old('price') }}">
            @error('price')<div>{{ $message }}</div>@enderror
        </div>
        <div>
            <label>Description</label><br>
            <textarea name="description">{{ old('description') }}</textarea>
            @error('description')<div>{{ $message }}</div>@enderror
        </div>
        <button type="submit">Add Product</button>
    </form>

    <a href="{{ route('products.index') }}">Back to Products</a>
</body>
</html>
