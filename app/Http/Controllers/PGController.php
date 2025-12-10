<?php

namespace App\Http\Controllers;

use App\Models\PG;
use Illuminate\Http\Request;

class PGController extends Controller
{
    public function index()
    {
        $pgs = PG::all();
        return view('pgs.index', compact('pgs'));
    }

    public function create()
    {
        return view('pgs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'address' => 'required',
            'city' => 'required',
            'owner_name' => 'required',
            'owner_phone' => 'required',
        ]);

        PG::create($request->all());
        return redirect()->route('pgs.index')->with('success', 'PG added successfully.');
    }

    public function edit(PG $pg)
    {
        return view('pgs.edit', compact('pg'));
    }

    public function update(Request $request, PG $pg)
    {
        $request->validate([
            'name' => 'required',
            'address' => 'required',
            'city' => 'required',
            'owner_name' => 'required',
            'owner_phone' => 'required',
        ]);

        $pg->update($request->all());
        return redirect()->route('pgs.index')->with('success', 'PG updated successfully.');
    }

    public function destroy(PG $pg)
    {
        $pg->delete();
        return redirect()->route('pgs.index')->with('success', 'PG deleted successfully.');
    }
}
