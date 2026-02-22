<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Area;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    public function index()
    {
        $areas = Area::withCount(['users', 'orders'])->latest()->paginate(15);
        return view('super.areas.index', compact('areas'));
    }

    public function create()
    {
        return view('super.areas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:areas,code',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        Area::create($data);
        return redirect()->route('super.areas.index')->with('success', 'Area created.');
    }

    public function edit(Area $area)
    {
        return view('super.areas.edit', compact('area'));
    }

    public function update(Request $request, Area $area)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:areas,code,' . $area->id,
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $area->update($data);
        return redirect()->route('super.areas.index')->with('success', 'Area updated.');
    }

    public function destroy(Area $area)
    {
        if ($area->orders()->exists() || $area->users()->exists()) {
            return back()->with('error', 'Cannot delete area with existing orders or users.');
        }
        $area->delete();
        return redirect()->route('super.areas.index')->with('success', 'Area deleted.');
    }
}
