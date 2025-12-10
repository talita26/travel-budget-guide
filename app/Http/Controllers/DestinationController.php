<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DestinationController extends Controller
{
    public function index()
    {
        $destinations = Destination::paginate(10);
        return view('admin.destinations.index', compact('destinations'));
    }

    public function create()
    {
        $categories = ['Beach', 'Mountain', 'City', 'Cultural', 'Adventure'];
        return view('admin.destinations.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:200',
            'location' => 'required|max:200',
            'category' => 'required|in:Beach,Mountain,City,Cultural,Adventure',
            'estimated_cost' => 'required|numeric|min:0',
            'description' => 'nullable',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:3000'
        ]);

        $imagePath = $request->file('image')->store('destinations', 'public');

        Destination::create([
            'name' => $request->name,
            'location' => $request->location,
            'category' => $request->category,
            'estimated_cost' => $request->estimated_cost,
            'description' => $request->description,
            'image' => $imagePath
        ]);

        return redirect()->route('admin.destinations.index')
            ->with('success', 'Destination added successfully!');
    }

    public function edit(Destination $destination)
    {
        $categories = ['Beach', 'Mountain', 'City', 'Cultural', 'Adventure'];
        return view('admin.destinations.edit', compact('destination', 'categories'));
    }

    public function update(Request $request, Destination $destination)
    {
        $request->validate([
            'name' => 'required|max:200',
            'location' => 'required|max:200',
            'category' => 'required|in:Beach,Mountain,City,Cultural,Adventure',
            'estimated_cost' => 'required|numeric|min:0',
            'description' => 'nullable',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:3000'
        ]);

        // If replacing image
        if ($request->hasFile('image')) {
            if ($destination->image) {
                Storage::disk('public')->delete($destination->image);
            }
            $destination->image = $request->file('image')->store('destinations', 'public');
        }

        $destination->update([
            'name' => $request->name,
            'location' => $request->location,
            'category' => $request->category,
            'estimated_cost' => $request->estimated_cost,
            'description' => $request->description,
            'image' => $destination->image
        ]);

        return redirect()->route('admin.destinations.index')
            ->with('success', 'Destination updated successfully!');
    }

    public function destroy(Destination $destination)
    {
        // Remove image first
        if ($destination->image) {
            Storage::disk('public')->delete($destination->image);
        }

        $destination->delete();

        return redirect()->route('admin.destinations.index')
            ->with('success', 'Destination deleted successfully!');
    }
}
