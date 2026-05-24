<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Http\Request;

class CarApiController extends Controller
{
    public function index()
    {
        $cars = Car::with('owner')->get();

        return response()->json($cars);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'reg_number' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'owner_id' => 'required|exists:owners,id',
        ]);

        $car = Car::create($data);

        return response()->json([
            'message' => 'Car created successfully.',
            'car' => $car->load('owner'),
        ], 201);
    }

    public function show(Car $car)
    {
        return response()->json($car->load('owner'));
    }

    public function update(Request $request, Car $car)
    {
        $data = $request->validate([
            'reg_number' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'owner_id' => 'required|exists:owners,id',
        ]);

        $car->update($data);

        return response()->json([
            'message' => 'Car updated successfully.',
            'car' => $car->load('owner'),
        ]);
    }

    public function destroy(Car $car)
    {
        $car->delete();

        return response()->json([
            'message' => 'Car deleted successfully.',
        ]);
    }
}
