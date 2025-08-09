@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="h3 text-gray-800">Transaction Details</h1>
</div>

<div class="card shadow">
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th>Date</th>
                <td>{{ $transaction->date }}</td>
            </tr>
            <tr>
                <th>Type</th>
                <td>
                    @if($transaction->type === 'in')
                        <span class="badge bg-success text-white">IN</span>
                    @else
                        <span class="badge bg-danger text-white">OUT</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th>Item</th>
                <td>{{ $transaction->item?->name ?? '-' }}</td>
            </tr>
            <tr>
                <th>Quantity</th>
                <td>{{ $transaction->quantity }}</td>
            </tr>
            <tr>
                <th>User</th>
                <td>{{ $transaction->user?->name ?? '-' }}</td>
            </tr>
            <tr>
                <th>Created At</th>
                <td>{{ $transaction->created_at->format('d M Y H:i') }}</td>
            </tr>
            <tr>
                <th>Updated At</th>
                <td>{{ $transaction->updated_at->format('d M Y H:i') }}</td>
            </tr>
        </table>

        <a href="{{ route('transaction.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>
@endsection
