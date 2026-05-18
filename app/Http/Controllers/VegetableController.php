<?php

namespace App\Http\Controllers;

use App\Models\Vegetable;
use Illuminate\Http\Request;

class VegetableController extends Controller
{
    public function index()
    {
        $vegetables = Vegetable::all();
        return view('vegetables.index', compact('vegetables'));
    }

    public function create()
    {
        return view('vegetables.create');
    }

    public function store(Request $request)
    {
        Vegetable::create($request->all());
        return redirect()->route('vegetables.index');
    }

    public function edit($id)
    {
        $vegetable = Vegetable::find($id);
        return view('vegetables.edit', compact('vegetable'));
    }

    public function update(Request $request, $id)
    {
        $vegetable = Vegetable::find($id);
        $vegetable->update($request->all());

        return redirect()->route('vegetables.index');
    }

    public function destroy($id)
    {
        Vegetable::destroy($id);
        return redirect()->route('vegetables.index');
    }
}