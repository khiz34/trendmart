<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Cart — TrendMart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>My Shopping Cart</h1>
        <a href="{{ route('shop') }}" class="btn btn-secondary">
            ← Continue Shopping
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($cartItems->count() > 0)

        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Image</th>
                    <th>Product</th>
                    <th>Vendor</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @php $grandTotal = 0; @endphp

                @foreach($cartItems as $item)
                    @php $subtotal = $item->price * $item->quantity; @endphp
                    @php $grandTotal += $subtotal; @endphp

                    <tr>
                        <td>
                            @if($item->product->image)
                                <img src="{{ asset('storage/' . $item->product->image) }}"
                                     width="60" height="60"
                                     style="object-fit: cover; border-radius: 5px;">
                            @else
                                <span class="text-muted">No image</span>
                            @endif
                        </td>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ $item->product->vendor->name }}</td>
                        <td>Rs. {{ number_format($item->price, 2) }}</td>
                        <td>
                            <form action="{{ route('cart.update', $item->id) }}"
                                  method="POST" class="d-flex">
                                @csrf
                                @method('PUT')
                                <input type="number"
                                       name="quantity"
                                       value="{{ $item->quantity }}"
                                       min="1"
                                       class="form-control"
                                       style="width: 80px;">
                                <button type="submit" class="btn btn-sm btn-outline-primary ms-2">
                                    Update
                                </button>
                            </form>
                        </td>
                        <td>Rs. {{ number_format($subtotal, 2) }}</td>
                        <td>
                            <form action="{{ route('cart.remove', $item->id) }}"
                                  method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Remove this item?')">
                                    Remove
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-end">
            <div class="card" style="width: 300px;">
                <div class="card-body">
                    <h5>Grand Total: Rs. {{ number_format($grandTotal, 2) }}</h5>
                    <button class="btn btn-success w-100 mt-2">
                        Proceed to Checkout
                    </button>
                </div>
            </div>
        </div>

    @else
        <div class="text-center py-5">
            <h3 class="text-muted">Your cart is empty!</h3>
            <a href="{{ route('shop') }}" class="btn btn-primary mt-3">
                Start Shopping
            </a>
        </div>
    @endif

</body>
</html>