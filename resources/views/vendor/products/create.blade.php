<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product — TrendMart Vendor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Add New Product</h1>
        <a href="{{ route('vendor.products.index') }}" class="btn btn-secondary">
            ← Back to Products
        </a>
    </div>

    {{-- Error Messages --}}
    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="card">
        <div class="card-body">
    <form action="{{ route('vendor.products.store') }}"
            method="POST"
            enctype="multipart/form-data">
        @csrf

        <div class="row">
            {{-- Product Name --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Product Name *</label>
                <input type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="e.g. Ladies Leather Handbag">
            </div>

            {{-- Category --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Category *</label>
                <select name="category_id" class="form-control">
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row">
            {{-- Price --}}
            <div class="col-md-4 mb-3">
                <label class="form-label">Price (Rs.) *</label>
                <input type="number"
                        name="price"
                        class="form-control"
                        value="{{ old('price') }}"
                        placeholder="2500"
                        step="0.01">
            </div>

            {{-- Sale Price --}}
            <div class="col-md-4 mb-3">
                <label class="form-label">Sale Price (Rs.)</label>
                <input type="number"
                        name="sale_price"
                        class="form-control"
                        value="{{ old('sale_price') }}"
                        placeholder="Optional"
                        step="0.01">
            </div>

            {{-- Stock --}}
            <div class="col-md-4 mb-3">
                <label class="form-label">Stock *</label>
                <input type="number"
                        name="stock"
                        class="form-control"
                        value="{{ old('stock') }}"
                        placeholder="50">
            </div>
        </div>

        {{-- Description --}}
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description"
                        class="form-control"
                        rows="4"
                        placeholder="Product description...">{{ old('description') }}</textarea>
        </div>

        {{-- Image --}}
        <div class="mb-3">
            <label class="form-label">Product Image</label>
            <input type="file"
                    name="image"
                    class="form-control"
                    accept="image/*">
            <small class="text-muted">Max 2MB. Formats: JPG, PNG</small>
        </div>

        {{-- Active Status --}}
        <div class="mb-3">
            <div class="form-check">
                <input type="checkbox"
                        name="is_active"
                        class="form-check-input"
                        value="1" checked>
                <label class="form-check-label">
                    Active (visible to customers)
                </label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            Add Product
        </button>
        <a href="{{ route('vendor.products.index') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>
        </div>
    </div>

</body>
</html>