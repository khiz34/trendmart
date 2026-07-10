<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Category — TrendMart Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Create New Category</h1>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
            ← Back to Categories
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
            <form action="{{ route('admin.categories.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                {{-- enctype → required for file/image upload --}}
                @csrf

                {{-- Name --}}
                <div class="mb-3">
                    <label class="form-label">Category Name *</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name') }}"
                           placeholder="e.g. Bags, Shoes, Handcrafts">
                </div>

                {{-- Description --}}
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description"
                              class="form-control"
                              rows="3"
                              placeholder="Category description...">{{ old('description') }}</textarea>
                </div>

                {{-- Image --}}
                <div class="mb-3">
                    <label class="form-label">Category Image</label>
                    <input type="file"
                           name="image"
                           class="form-control"
                           accept="image/*">
                    <small class="text-muted">Max 2MB. Formats: JPG, PNG</small>
                </div>

                <button type="submit" class="btn btn-primary">
                    Create Category
                </button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
            </form>
        </div>
    </div>

</body>
</html>