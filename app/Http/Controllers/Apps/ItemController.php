<?php

namespace App\Http\Controllers\Apps;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Item::paginate(10);
        return view('apps.item.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('apps.item.create.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'code'           => 'required|string|unique:items,code',
                'name'           => 'required|string|max:255',
                'stock'          => 'nullable|integer|min:0',
                'shelf_location' => 'required|string|max:255',
            ]);

            $item = new Item();
            $item->code           = $request->code;
            $item->name           = $request->name;
            $item->stock          = $request->stock ?? 0;
            $item->shelf_location = $request->shelf_location;
            $item->save();

            return redirect()->route('item.index')->with('success', 'Create item successful');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', $th->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $item = Item::findOrFail($id);
        return view('apps.item.show.index', compact('item'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item = Item::findOrFail($id);
        return view('apps.item.edit.index', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $item = Item::findOrFail($id);

            $request->validate([
                'code'           => 'required|string|unique:items,code,' . $item->id,
                'name'           => 'required|string|max:255',
                'stock'          => 'nullable|integer|min:0',
                'shelf_location' => 'required|string|max:255',
            ]);

            $item->code           = $request->code;
            $item->name           = $request->name;
            $item->stock          = $request->stock ?? 0;
            $item->shelf_location = $request->shelf_location;
            $item->save();

            return redirect()->route('item.index')->with('success', 'Update item successful');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', $th->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = Item::findOrFail($id);
        $item->delete();
        return redirect()->route('item.index')->with('success', 'Delete item successful');
    }
}
