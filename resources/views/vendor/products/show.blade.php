<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Detail — TrendMart Vendor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>{{ $product->name }}</h1>
        <div>
            <a href="{{ route('vendor.products.edit', $product->id) }}"
               class="btn btn-warning">Edit</a>
            <a href="{{ route('vendor.products.index') }}"
               class="btn btn-secondary">← Back</a>
        </div>
    </div>

    <div class="row">

    {{-- Product Image --}}
    <div class="col-md-4">
    <div class="card">
        <div class="card-body text-center">
        @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}"
                    class="img-fluid"
                    style="max-height: 300px; object-fit: cover; border-radius: 10px;">
        @else
            <div class="bg-light p-5 text-muted">
                No Image
            </div>
            @endif
        </div>
    </div>
    </div>

    {{-- Product Details --}}
    <div class="col-md-8">
        <div class="card">
<div class="card-body">
    <table class="table table-bordered">
        <tr>
            <th width="150">ID</th>
            <td>{{ $product->id }}</td>
        </tr>
        <tr>
            <th>Name</th>
            <td>{{ $product->name }}</td>
        </tr>
        <tr>
            <th>Category</th>
            <td>{{ $product->category->name }}</td>
        </tr>
        <tr>
            <th>Price</th>
            <td>Rs. {{ number_format($product->price, 2) }}</td>
        </tr>
        <tr>
            <th>Sale Price</th>
            <td>
                @if($product->sale_price)
                    <span class="text-danger fw-bold">
                        Rs. {{ number_format($product->sale_price, 2) }}
                    </span>
                    <span class="badge bg-danger ms-2">ON SALE!</span>
                @else
                    <span class="text-muted">No sale</span>
                @endif
            </td>
        </tr>
        <tr>
            <th>Stock</th>
            <td>
                <span class="{{ $product->stock < 10 ? 'text-danger fw-bold' : 'text-success' }}">
                    {{ $product->stock }} units
                    @if($product->stock < 10)
                                    ⚠️ Low Stock!
                                @endif
                            </span>
                        </td>
                    </tr>
        <tr>
            <th>Status</th>
            <td>
                @if($product->is_active)
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-danger">Inactive</span>
                @endif
            </td>
        </tr>
        <tr>
            <th>Description</th>
            <td>{{ $product->description ?? 'No description' }}</td>
        </tr>
        <tr>
            <th>Added On</th>
            <td>{{ $product->created_at->format('d M Y, h:i A') }}</td>
        </tr>
        </table>
    </div>
</div>
</div>

    </div>

</body>
</html>