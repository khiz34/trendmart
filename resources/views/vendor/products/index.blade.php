<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Products — TrendMart Vendor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>My Products</h1>
        <a href="{{ route('vendor.products.create') }}" class="btn btn-primary">
            + Add New Product
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Products Table --}}
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Sale Price</th>
                <th>Stock</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                             width="50" height="50"
                             style="object-fit: cover; border-radius: 5px;">
                    @else
                        <span class="text-muted">No image</span>
                    @endif
                </td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->category->name }}</td>
                <td>Rs. {{ number_format($product->price, 2) }}</td>
                <td>
                    @if($product->sale_price)
                        <span class="text-danger">
                            Rs. {{ number_format($product->sale_price, 2) }}
                        </span>
                    @else
                        <span class="text-muted">No sale</span>
                    @endif
                </td>
                <td>
                    <span class="{{ $product->stock < 10 ? 'text-danger' : 'text-success' }}">
                        {{ $product->stock }}
                    </span>
                </td>
                <td>
                    @if($product->is_active)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-danger">Inactive</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('vendor.products.show', $product->id) }}"
                       class="btn btn-info btn-sm">View</a>

                    <a href="{{ route('vendor.products.edit', $product->id) }}"
                       class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('vendor.products.destroy', $product->id) }}"
                          method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center text-muted">
                        No products yet. Add your first product!
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>