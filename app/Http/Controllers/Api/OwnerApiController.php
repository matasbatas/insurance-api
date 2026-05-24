<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Owner;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OwnerApiController extends Controller
{
    public function index()
    {
        $owners = Owner::latest()->get();

        return response()->json($owners);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'surname' => 'required|string|max:100',
            'phone' => 'required|string|min:6|max:20',
            'email' => 'required|email|max:255|unique:owners,email',
            'address' => 'required|string|max:255',
            'user_id' => 'nullable|exists:users,id',
        ]);

        $owner = Owner::create($data);

        return response()->json([
            'message' => 'Owner created successfully.',
            'owner' => $owner,
        ], 201);
    }

    public function show(Owner $owner)
    {
        return response()->json($owner);
    }

    public function update(Request $request, Owner $owner)
    {
        $data = $request->validate([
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
            'user_id' => 'nullable|exists:users,id',
        ]);

        $owner->update($data);

        return response()->json([
            'message' => 'Owner updated successfully.',
            'owner' => $owner,
        ]);
    }

    public function destroy(Owner $owner)
    {
        $owner->delete();

        return response()->json([
            'message' => 'Owner deleted successfully.',
        ]);
    }
}
