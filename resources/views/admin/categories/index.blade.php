<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Categories — TrendMart Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>All Categories</h1>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
            + Add New Category
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Categories Table --}}
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Slug</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>
                    @if($category->image)
                        <img src="{{ asset('storage/' . $category->image) }}"
                             width="50" height="50"
                             style="object-fit: cover; border-radius: 5px;">
                    @else
                        <span class="text-muted">No image</span>
                    @endif
                </td>
                <td>{{ $category->name }}</td>
                <td>{{ $category->slug }}</td>
                <td>
                    @if($category->is_active)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-danger">Inactive</span>
                    @endif
                </td>
                <td>
                    {{-- View --}}
                    <a href="{{ route('admin.categories.show', $category->id) }}"
                       class="btn btn-info btn-sm">View</a>

                    {{-- Edit --}}
                    <a href="{{ route('admin.categories.edit', $category->id) }}"
                       class="btn btn-warning btn-sm">Edit</a>

                    {{-- Delete --}}
                    <form action="{{ route('admin.categories.destroy', $category->id) }}"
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
                    <td colspan="6" class="text-center text-muted">
                        No categories found. Add your first category!
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>