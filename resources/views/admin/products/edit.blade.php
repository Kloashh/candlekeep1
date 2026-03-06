@extends('admin.layouts.app')

@section('title', 'Edit Product - Candlekeep')

@section('content')
    <h1 class="h3 mb-3">Edit Product</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $product->title) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select" required>
                    <option value="">Select category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Brand</label>
                <select name="brand_id" class="form-select">
                    <option value="">No brand</option>
                    @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}" @selected(old('brand_id', $product->brand_id) == $brand->id)>
                            {{ $brand->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Price</label>
                <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $product->price) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Stock</label>
                <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="active" @selected(old('status', $product->status) === 'active')>Active</option>
                    <option value="archived" @selected(old('status', $product->status) === 'archived')>Archived</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" rows="4" class="form-control">{{ old('description', $product->description) }}</textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">Cover image (single)</label>
                <input type="file" name="cover_image" class="form-control" accept="image/*">
                @php
                    $cover = $product->photos->firstWhere('is_cover', true);
                @endphp
                @if ($cover)
                    <div class="mt-2">
                        <small class="text-muted d-block">Current cover:</small>
                        <img src="{{ asset('storage/'.$cover->path) }}" alt="Cover" class="img-thumbnail" style="max-width: 150px;">
                    </div>
                @endif
            </div>
            <div class="col-md-8">
                <label class="form-label">Additional photos (multiple)</label>
                <input type="file" name="photos[]" class="form-control" accept="image/*" multiple>
                @if ($product->photos->where('is_cover', false)->isNotEmpty())
                    <div class="mt-2">
                        <small class="text-muted d-block">Existing photos:</small>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($product->photos->where('is_cover', false) as $photo)
                                <img src="{{ asset('storage/'.$photo->path) }}" alt="Photo" class="img-thumbnail" style="max-width: 100px;">
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
@endsection

