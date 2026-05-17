<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Owner;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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
        $data = $request->validate(
            [
                'reg_number' => [
                    'required',
                    'string',
                    'max:20',
                    'regex:/^[A-Z0-9-]+$/',
                    'unique:cars,reg_number',
                ],
                'brand' => 'required|string|max:100',
                'model' => 'required|string|max:100',
                'owner_id' => 'required|exists:owners,id',
            ],
            [
                'reg_number.required' => 'Valstybinis numeris yra privalomas.',
                'reg_number.string' => 'Valstybinis numeris turi būti tekstas.',
                'reg_number.max' => 'Valstybinis numeris negali būti ilgesnis nei 20 simbolių.',
                'reg_number.regex' => 'Valstybinis numeris gali turėti tik didžiąsias raides, skaičius ir brūkšnelį.',
                'reg_number.unique' => 'Toks valstybinis numeris jau egzistuoja.',

                'brand.required' => 'Markė yra privaloma.',
                'brand.string' => 'Markė turi būti tekstas.',
                'brand.max' => 'Markė negali būti ilgesnė nei 100 simbolių.',

                'model.required' => 'Modelis yra privalomas.',
                'model.string' => 'Modelis turi būti tekstas.',
                'model.max' => 'Modelis negali būti ilgesnis nei 100 simbolių.',

                'owner_id.required' => 'Savininką pasirinkti privaloma.',
                'owner_id.exists' => 'Pasirinktas savininkas neegzistuoja.',
            ]
        );

        Car::create($data);

        return redirect()->route('cars.index')->with('success', 'Car created successfully.');
    }

    public function show(Car $car)
    {
        //
    }

    public function edit(Car $car)
    {
        $owners = Owner::all();
        return view('cars.edit', compact('car', 'owners'));
    }

    public function update(Request $request, Car $car)
    {
        $data = $request->validate(
            [
                'reg_number' => [
                    'required',
                    'string',
                    'max:20',
                    'regex:/^[A-Z0-9-]+$/',
                    Rule::unique('cars', 'reg_number')->ignore($car->id),
                ],
                'brand' => 'required|string|max:100',
                'model' => 'required|string|max:100',
                'owner_id' => 'required|exists:owners,id',
            ],
            [
                'reg_number.required' => 'Valstybinis numeris yra privalomas.',
                'reg_number.string' => 'Valstybinis numeris turi būti tekstas.',
                'reg_number.max' => 'Valstybinis numeris negali būti ilgesnis nei 20 simbolių.',
                'reg_number.regex' => 'Valstybinis numeris gali turėti tik didžiąsias raides, skaičius ir brūkšnelį.',
                'reg_number.unique' => 'Toks valstybinis numeris jau egzistuoja.',

                'brand.required' => 'Markė yra privaloma.',
                'brand.string' => 'Markė turi būti tekstas.',
                'brand.max' => 'Markė negali būti ilgesnė nei 100 simbolių.',

                'model.required' => 'Modelis yra privalomas.',
                'model.string' => 'Modelis turi būti tekstas.',
                'model.max' => 'Modelis negali būti ilgesnis nei 100 simbolių.',

                'owner_id.required' => 'Savininką pasirinkti privaloma.',
                'owner_id.exists' => 'Pasirinktas savininkas neegzistuoja.',
            ]
        );

        $car->update($data);

        return redirect()->route('cars.index')->with('success', 'Car updated successfully.');
    }

    public function destroy(Car $car)
    {
        $car->delete();

        return redirect()->route('cars.index')->with('success', 'Car deleted successfully.');
    }
}
