<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\Room;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = Tenant::with('room.pg')->get();
        return view('tenants.index', compact('tenants'));
    }

    public function create()
    {
        $rooms = Room::with('pg')->get();
        return view('tenants.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'email' => 'nullable|email',
            'id_proof' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
            'join_date' => 'required|date',
        ]);

        if ($request->hasFile('id_proof')) {
            $fileName = time().'_'.$request->id_proof->getClientOriginalName();
            $request->id_proof->storeAs('id_proofs', $fileName, 'public');
            $request->merge(['id_proof' => $fileName]);
        }

        Tenant::create($request->all());
        return redirect()->route('tenants.index')->with('success', 'Tenant added successfully.');
    }

    public function edit(Tenant $tenant)
    {
        $rooms = Room::with('pg')->get();
        return view('tenants.edit', compact('tenant','rooms'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'email' => 'nullable|email',
            'id_proof' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
            'join_date' => 'required|date',
        ]);

        if ($request->hasFile('id_proof')) {
            $fileName = time().'_'.$request->id_proof->getClientOriginalName();
            $request->id_proof->storeAs('id_proofs', $fileName, 'public');
            $request->merge(['id_proof' => $fileName]);
        }

        $tenant->update($request->all());
        return redirect()->route('tenants.index')->with('success', 'Tenant updated successfully.');
    }

    public function destroy(Tenant $tenant)
    {
        $tenant->delete();
        return redirect()->route('tenants.index')->with('success', 'Tenant deleted successfully.');
    }
}
