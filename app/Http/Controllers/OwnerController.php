<?php

namespace App\Http\Controllers;

use App\Models\Owner;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OwnerController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin() || $user->isReader()) {
            $owners = Owner::latest()->get();
        } else {
            $owners = Owner::where('user_id', $user->id)->latest()->get();
        }

        return view('owners.index', compact('owners'));
    }

    public function create()
    {
        $this->authorize('create', Owner::class);

        return view('owners.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Owner::class);

        $data = $request->validate(
            [
                'name' => 'required|string|max:100',
                'surname' => 'required|string|max:100',
                'phone' => 'required|string|min:6|max:20',
                'email' => 'required|email|max:255|unique:owners,email',
                'address' => 'required|string|max:255',
            ],
            [
                'name.required' => 'Vardas yra privalomas.',
                'name.string' => 'Vardas turi būti tekstas.',
                'name.max' => 'Vardas negali būti ilgesnis nei 100 simbolių.',

                'surname.required' => 'Pavardė yra privaloma.',
                'surname.string' => 'Pavardė turi būti tekstas.',
                'surname.max' => 'Pavardė negali būti ilgesnė nei 100 simbolių.',

                'phone.required' => 'Telefono numeris yra privalomas.',
                'phone.string' => 'Telefono numeris turi būti tekstas.',
                'phone.min' => 'Telefono numeris per trumpas.',
                'phone.max' => 'Telefono numeris negali būti ilgesnis nei 20 simbolių.',

                'email.required' => 'El. paštas yra privalomas.',
                'email.email' => 'Įveskite teisingą el. pašto adresą.',
                'email.max' => 'El. paštas negali būti ilgesnis nei 255 simboliai.',
                'email.unique' => 'Toks el. paštas jau egzistuoja.',

                'address.required' => 'Adresas yra privalomas.',
                'address.string' => 'Adresas turi būti tekstas.',
                'address.max' => 'Adresas negali būti ilgesnis nei 255 simboliai.',
            ]
        );

        $data['user_id'] = auth()->id();

        Owner::create($data);

        return redirect()->route('owners.index')->with('success', 'Owner created successfully.');
    }

    public function show(Owner $owner)
    {
        //
    }

    public function edit(Owner $owner)
    {
        $this->authorize('update', $owner);

        return view('owners.edit', compact('owner'));
    }

    public function update(Request $request, Owner $owner)
    {
        $this->authorize('update', $owner);

        $data = $request->validate(
            [
                'name' => 'required|string|max:100',
                'surname' => 'required|string|max:100',
                'phone' => 'required|string|min:6|max:20',
                'email' => [
                    'required',
                    'email',
                    'max:255',
                    Rule::unique('owners', 'email')->ignore($owner->id),
                ],
                'address' => 'required|string|max:255',
            ],
            [
                'name.required' => 'Vardas yra privalomas.',
                'name.string' => 'Vardas turi būti tekstas.',
                'name.max' => 'Vardas negali būti ilgesnis nei 100 simbolių.',

                'surname.required' => 'Pavardė yra privaloma.',
                'surname.string' => 'Pavardė turi būti tekstas.',
                'surname.max' => 'Pavardė negali būti ilgesnė nei 100 simbolių.',

                'phone.required' => 'Telefono numeris yra privalomas.',
                'phone.string' => 'Telefono numeris turi būti tekstas.',
                'phone.min' => 'Telefono numeris per trumpas.',
                'phone.max' => 'Telefono numeris negali būti ilgesnis nei 20 simbolių.',

                'email.required' => 'El. paštas yra privalomas.',
                'email.email' => 'Įveskite teisingą el. pašto adresą.',
                'email.max' => 'El. paštas negali būti ilgesnis nei 255 simboliai.',
                'email.unique' => 'Toks el. paštas jau egzistuoja.',

                'address.required' => 'Adresas yra privalomas.',
                'address.string' => 'Adresas turi būti tekstas.',
                'address.max' => 'Adresas negali būti ilgesnis nei 255 simboliai.',
            ]
        );

        $owner->update($data);

        return redirect()->route('owners.index')->with('success', 'Owner updated successfully.');
    }

    public function destroy(Owner $owner)
    {
        $this->authorize('delete', $owner);

        $owner->delete();

        return redirect()->route('owners.index')->with('success', 'Owner deleted successfully.');
    }
}
