@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h1 class="h3 text-gray-800">Transaction List</h1>
    <a href="{{ route('transaction.create') }}" class="btn btn-primary">New Transaction</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card shadow">
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Item</th>
                    <th>Quantity</th>
                    <th>User</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $trx)
                    <tr>
                        <td>{{ $trx->date }}</td>
                        <td>
                            @if($trx->type === 'in')
                                <span class="badge bg-success text-white">IN</span>
                            @else
                                <span class="badge bg-danger text-white">OUT</span>
                            @endif
                        </td>
                        <td>{{ $trx->item?->name ?? '-' }}</td>
                        <td>{{ $trx->quantity }}</td>
                        <td>{{ $trx->user?->name ?? '-' }}</td>
                        <td>
                            <a href="{{ route('transaction.show', $trx->id) }}" class="btn btn-info btn-sm">View</a>
                            <form action="{{ route('transaction.destroy', $trx->id) }}" method="POST" style="display:inline-block">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Delete this transaction?')" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No transactions found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-3">
            {{ $transactions->links() }}
        </div>
    </div>
</div>
@endsection
