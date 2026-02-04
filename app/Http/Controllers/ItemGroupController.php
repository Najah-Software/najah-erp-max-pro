<?php

namespace App\Http\Controllers;

use App\Models\ItemGroup;
use Illuminate\Http\Request;

class ItemGroupController extends Controller
{
    public function index()
    {
        $itemGroups = ItemGroup::withCount('items')->orderBy('name')->paginate(20);
        return view('item-groups.index', compact('itemGroups'));
    }

    public function create()
    {
        $parentGroups = ItemGroup::where('is_group', true)->orderBy('name')->get();
        return view('item-groups.create', compact('parentGroups'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:item_groups,code',
            'parent_id' => 'nullable|exists:item_groups,id',
            'is_group' => 'boolean',
            'description' => 'nullable|string',
        ]);

        $validated['company_id'] = auth()->user()->company_id;
        $validated['is_active'] = true;

        ItemGroup::create($validated);

        return redirect()->route('item-groups.index')->with('success', 'Item Group created successfully.');
    }

    public function show(ItemGroup $itemGroup)
    {
        $itemGroup->load('items', 'parent');
        return view('item-groups.show', compact('itemGroup'));
    }

    public function edit(ItemGroup $itemGroup)
    {
        $parentGroups = ItemGroup::where('is_group', true)
            ->where('id', '!=', $itemGroup->id)
            ->orderBy('name')
            ->get();
        return view('item-groups.edit', compact('itemGroup', 'parentGroups'));
    }

    public function update(Request $request, ItemGroup $itemGroup)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:item_groups,code,' . $itemGroup->id,
            'parent_id' => 'nullable|exists:item_groups,id',
            'is_group' => 'boolean',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $itemGroup->update($validated);

        return redirect()->route('item-groups.index')->with('success', 'Item Group updated successfully.');
    }

    public function destroy(ItemGroup $itemGroup)
    {
        if ($itemGroup->items()->count() > 0) {
            return redirect()->route('item-groups.index')->with('error', 'Cannot delete item group with items.');
        }

        $itemGroup->delete();

        return redirect()->route('item-groups.index')->with('success', 'Item Group deleted successfully.');
    }
}

