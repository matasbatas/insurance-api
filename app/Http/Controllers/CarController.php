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
        $user = auth()->user();

        if ($user->isAdmin() || $user->isReader()) {
            $cars = Car::with('owner')->get();
        } else {
            $cars = Car::with('owner')
                ->whereHas('owner', function ($query) use ($user) {
                    $query->where('user_id', $user->id);
                })
                ->get();
        }

        return view('cars.index', compact('cars'));
    }

    public function create()
    {
        $this->authorize('create', Car::class);

        $user = auth()->user();

        if ($user->isAdmin()) {
            $owners = Owner::all();
        } else {
            $owners = Owner::where('user_id', $user->id)->get();
        }

        return view('cars.create', compact('owners'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Car::class);

        $data = $request->validate([
            'reg_number' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'owner_id' => 'required|exists:owners,id',
            'photos.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $owner = Owner::findOrFail($data['owner_id']);
        $user = auth()->user();

        if (!$user->isAdmin() && $owner->user_id !== $user->id) {
            abort(403);
        }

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
        $this->authorize('update', $car);

        $user = auth()->user();

        if ($user->isAdmin()) {
            $owners = Owner::all();
        } else {
            $owners = Owner::where('user_id', $user->id)->get();
        }

        $car->load('photos');

        return view('cars.edit', compact('car', 'owners'));
    }

    public function update(Request $request, Car $car)
    {
        $this->authorize('update', $car);

        $data = $request->validate([
            'reg_number' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'owner_id' => 'required|exists:owners,id',
            'photos.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'delete_photos' => 'nullable|array',
            'delete_photos.*' => 'exists:car_photos,id',
        ]);

        $owner = Owner::findOrFail($data['owner_id']);
        $user = auth()->user();

        if (!$user->isAdmin() && $owner->user_id !== $user->id) {
            abort(403);
        }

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
        $this->authorize('delete', $car);

        $car->load('photos');

        foreach ($car->photos as $photo) {
            Storage::disk('public')->delete($photo->photo);
        }

        $car->delete();

        return redirect()->route('cars.index')->with('success', 'Car deleted successfully.');
    }
}
