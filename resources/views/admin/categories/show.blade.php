<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Category Detail — TrendMart Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Category Detail</h1>
        <div>
            <a href="{{ route('admin.categories.edit', $category->id) }}"
               class="btn btn-warning">Edit</a>
            <a href="{{ route('admin.categories.index') }}"
               class="btn btn-secondary">← Back</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">

            {{-- Category Image --}}
            @if($category->image)
                <div class="mb-3">
                    <img src="{{ asset('storage/' . $category->image) }}"
                         width="200" height="200"
                         style="object-fit: cover; border-radius: 10px;">
                </div>
            @endif

            <table class="table table-bordered">
                <tr>
                    <th width="200">ID</th>
                    <td>{{ $category->id }}</td>
                </tr>
                <tr>
                    <th>Name</th>
                    <td>{{ $category->name }}</td>
                </tr>
                <tr>
                    <th>Slug</th>
                    <td>{{ $category->slug }}</td>
                </tr>
                <tr>
                    <th>Description</th>
                    <td>{{ $category->description ?? 'No description' }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        @if($category->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Created At</th>
                    <td>{{ $category->created_at->format('d M Y, h:i A') }}</td>
                </tr>
            </table>

        </div>
    </div>

</body>
</html>