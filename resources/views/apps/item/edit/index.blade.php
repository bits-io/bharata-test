@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="h3 text-gray-800">Edit Item</h1>
</div>

@if($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> Please fix the following errors:
    <ul class="mb-0">
        @foreach ($errors->all() as $err)
            <li>{{ $err }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="{{ route('item.update', $item->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="code">Item Code</label>
                <input type="text" name="code" class="form-control" value="{{ old('code', $item->code) }}" required>
            </div>
            <div class="form-group">
                <label for="name">Item Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $item->name) }}" required>
            </div>
            <div class="form-group">
                <label for="stock">Stock</label>
                <input type="number" name="stock" class="form-control" value="{{ old('stock', $item->stock) }}">
            </div>
            <div class="form-group">
                <label for="shelf_location">Shelf Location</label>
                <input type="text" name="shelf_location" class="form-control" value="{{ old('shelf_location', $item->shelf_location) }}" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Item</button>
            <a href="{{ route('item.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
