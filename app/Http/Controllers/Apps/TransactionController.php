<?php

namespace App\Http\Controllers\Apps;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransactionController extends Controller
{
    /**
     * Display a listing of the transactions.
     */
    public function index()
    {
        $transactions = Transaction::with(['item', 'user'])->latest()->paginate(10);
        return view('apps.transaction.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new transaction.
     */
    public function create()
    {
        $items = Item::all();
        return view('apps.transaction.create.index', compact('items'));
    }

    /**
     * Store a newly created transaction in storage with race condition prevention.
     */
    public function store(Request $request)
    {
        $request->validate([
            'item_id'  => 'required|exists:items,id',
            'type'     => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($request) {
                // Ambil dan lock baris item
                $item = Item::where('id', $request->item_id)
                            ->lockForUpdate()
                            ->firstOrFail();

                // Validasi stok saat transaksi OUT
                if ($request->type === 'out' && $item->stock < $request->quantity) {
                    throw new \Exception("Insufficient stock for item: {$item->name}");
                }

                // Update stok
                $newStock = $request->type === 'in'
                            ? $item->stock + $request->quantity
                            : $item->stock - $request->quantity;

                // Pastikan stok tidak negatif
                if ($newStock < 0) {
                    throw new \Exception("Stock cannot be negative");
                }

                $item->update(['stock' => $newStock]);

                // Simpan transaksi
                Transaction::create([
                    'date'     => Carbon::now(),
                    'type'     => $request->type,
                    'quantity' => $request->quantity,
                    'item_id'  => $item->id,
                    'user_id'  => Auth::id(),
                ]);
            }, 5); // 5 kali retry jika deadlock

            return redirect()->route('transaction.index')->with('success', 'Transaction successful');
        } catch (\Throwable $th) {
            return redirect()->back()->withInput()->with('error', $th->getMessage());
        }
    }


    /**
     * Display a single transaction.
     */
    public function show(string $id)
    {
        $transaction = Transaction::with(['item', 'user'])->findOrFail($id);
        return view('apps.transaction.show.index', compact('transaction'));
    }

    /**
     * Delete a transaction.
     */
    public function destroy(string $id)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->delete();
        return redirect()->route('transaction.index')->with('success', 'Transaction deleted');
    }
}
