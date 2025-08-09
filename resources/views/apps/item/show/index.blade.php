@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="h3 text-gray-800">Item Details</h1>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th style="width: 200px;">Item Code</th>
                <td>{{ $item->code }}</td>
            </tr>
            <tr>
                <th>Item Name</th>
                <td>{{ $item->name }}</td>
            </tr>
            <tr>
                <th>Stock</th>
                <td>{{ $item->stock }}</td>
            </tr>
            <tr>
                <th>Shelf Location</th>
                <td>{{ $item->shelf_location }}</td>
            </tr>
            <tr>
                <th>Created At</th>
                <td>{{ $item->created_at->format('d M Y H:i') }}</td>
            </tr>
            <tr>
                <th>Updated At</th>
                <td>{{ $item->updated_at->format('d M Y H:i') }}</td>
            </tr>
        </table>

        <a href="{{ route('item.edit', $item->id) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('item.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>
@endsection
