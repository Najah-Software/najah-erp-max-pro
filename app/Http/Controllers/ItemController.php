<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemGroup;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::with('itemGroup')->latest()->paginate(20);
        return view('items.index', compact('items'));
    }

    public function create()
    {
        $itemGroups = ItemGroup::where('is_active', true)->get();
        return view('items.create', compact('itemGroups'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_code' => 'required|unique:items,item_code',
            'name' => 'required|string|max:255',
            'item_group_id' => 'nullable|exists:item_groups,id',
            'standard_rate' => 'required|numeric|min:0',
            'unit_of_measure' => 'required|string',
        ]);

        Item::create($validated);

        return redirect()->route('items.index')->with('success', 'Item created successfully.');
    }

    public function show(Item $item)
    {
        $item->load('itemGroup', 'stockLedger');
        return view('items.show', compact('item'));
    }

    public function edit(Item $item)
    {
        $itemGroups = ItemGroup::where('is_active', true)->get();
        return view('items.edit', compact('item', 'itemGroups'));
    }

    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'item_code' => 'required|unique:items,item_code,' . $item->id,
            'name' => 'required|string|max:255',
            'item_group_id' => 'nullable|exists:item_groups,id',
            'standard_rate' => 'required|numeric|min:0',
            'unit_of_measure' => 'required|string',
        ]);

        $item->update($validated);

        return redirect()->route('items.index')->with('success', 'Item updated successfully.');
    }

    public function destroy(Item $item)
    {
        $item->delete();
        return redirect()->route('items.index')->with('success', 'Item deleted successfully.');
    }
}
