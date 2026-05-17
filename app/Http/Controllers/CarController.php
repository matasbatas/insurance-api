<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Owner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CarController extends Controller
{
    public function index()
    {
        $cars = Car::with('owner')->get();
        return view('cars.index', compact('cars'));
    }

    public function create()
    {
        $owners = Owner::all();
        return view('cars.create', compact('owners'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'reg_number' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'owner_id' => 'required|exists:owners,id',
            'photos.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $car = Car::create([
            'reg_number' => $data['reg_number'],
            'brand' => $data['brand'],
            'model' => $data['model'],
            'owner_id' => $data['owner_id'],
        ]);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('cars', 'public');

                $car->photos()->create([
                    'photo' => $path,
                ]);
            }
        }

        return redirect()->route('cars.index')->with('success', 'Car created successfully.');
    }

    public function show(Car $car)
    {
        //
    }

    public function edit(Car $car)
    {
        $owners = Owner::all();
        $car->load('photos');

        return view('cars.edit', compact('car', 'owners'));
    }

    public function update(Request $request, Car $car)
    {
        $data = $request->validate([
            'reg_number' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'owner_id' => 'required|exists:owners,id',
            'photos.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'delete_photos' => 'nullable|array',
            'delete_photos.*' => 'exists:car_photos,id',
        ]);

        $car->update([
            'reg_number' => $data['reg_number'],
            'brand' => $data['brand'],
            'model' => $data['model'],
            'owner_id' => $data['owner_id'],
        ]);

        if ($request->filled('delete_photos')) {
            $photosToDelete = $car->photos()->whereIn('id', $request->delete_photos)->get();

            foreach ($photosToDelete as $photo) {
                Storage::disk('public')->delete($photo->photo);
                $photo->delete();
            }
        }

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('cars', 'public');

                $car->photos()->create([
                    'photo' => $path,
                ]);
            }
        }

        return redirect()->route('cars.index')->with('success', 'Car updated successfully.');
    }

    public function destroy(Car $car)
    {
        foreach ($car->photos as $photo) {
            Storage::disk('public')->delete($photo->photo);
        }

        $car->delete();

        return redirect()->route('cars.index')->with('success', 'Car deleted successfully.');
    }
}
