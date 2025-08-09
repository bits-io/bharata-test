<?php

namespace App\Http\Controllers\Apps;

use App\Enums\TransactionTypeEnum;
use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Transaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $data['countItem'] = Item::count();
        $data['countTransactionIn'] = Transaction::where('type', TransactionTypeEnum::In)->count();
        $data['countTransactionOut'] = Transaction::where('type', TransactionTypeEnum::Out)->count();
        $data['sumItem'] = Item::sum('stock');

        return view('apps.dashboard.index', $data);
    }
}
