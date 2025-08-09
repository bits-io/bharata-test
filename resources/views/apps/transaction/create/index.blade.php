@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="h3 text-gray-800">New Transaction</h1>
</div>

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="card shadow">
    <div class="card-body">
        <form action="{{ route('transaction.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="item_id" class="form-label">Item</label>
                <select name="item_id" id="item_id" class="form-control" required>
                    <option value="">-- Select Item --</option>
                    @foreach($items as $item)
                        <option value="{{ $item->id }}">{{ $item->name }} (Stock: {{ $item->stock }})</option>
                    @endforeach
                </select>
                @error('item_id') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="type" class="form-label">Transaction Type</label>
                <select name="type" id="type" class="form-control" required>
                    <option value="">-- Select Type --</option>
                    <option value="in">IN (Add Stock)</option>
                    <option value="out">OUT (Reduce Stock)</option>
                </select>
                @error('type') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="quantity" class="form-label">Quantity</label>
                <input type="number" name="quantity" id="quantity" class="form-control" required min="1">
                @error('quantity') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Save Transaction</button>
                <a href="{{ route('transaction.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
